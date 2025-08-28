<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['news_title'])) {
        $valid = 0;
        $error_message .= 'O título da notícia não pode estar vazio<br>';
    } else {
        // Duplicate Category checking
        // current news title that is in the database
        $statement = $pdo->prepare("SELECT * FROM tbl_news WHERE news_id=?");
        $statement->execute([$_REQUEST['id']]);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            $current_news_title = $row['news_title'];
        }

        $statement = $pdo->prepare("SELECT * FROM tbl_news WHERE news_title=? and news_title!=?");
        $statement->execute([$_POST['news_title'], $current_news_title]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= 'O título da notícia já existe<br>';
        }
    }

    if (empty($_POST['news_content'])) {
        $valid = 0;
        $error_message .= 'O conteúdo das notícias não pode estar vazio<br>';
    }

    if (empty($_POST['news_date'])) {
        $valid = 0;
        $error_message .= 'A data de publicação da notícia não pode estar vazia<br>';
    }

    if (empty($_POST['category_id'])) {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma categoria<br>';
    }

    if ($_POST['publisher'] == '') {
        $publisher = $_SESSION['user']['full_name'];
    } else {
        $publisher = $_POST['publisher'];
    }

    $videoUrl = strlen($_POST['video_url']) > 0 ? $_POST['video_url'] : null;
    if (str_contains($videoUrl, 'youtube.com') or str_contains($videoUrl, 'youtu.be')) {
        $videoUrl = str_replace(['www.youtube.com/watch?v=', 'youtu.be/'], 'www.youtube.com/embed/', $videoUrl);
    }

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

    $previous_photo = $_POST['previous_photo'];

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        // If previous image not found and user do not want to change the photo
        if ($previous_photo == '' && $path == '') {
            $statement = $pdo->prepare("UPDATE tbl_news SET news_title=?, news_content=?, news_date=?, media_type=?, video_url=?, category_id=?, publisher=?, meta_title=?, meta_keyword=?, meta_description=? WHERE news_id=?");
            $statement->execute([$_POST['news_title'], $_POST['news_content'], $_POST['news_date'], $_POST['media_type'], $videoUrl, $_POST['category_id'], $publisher, $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description'], $_REQUEST['id']]);
        }

        // If previous image found and user do not want to change the photo
        if ($previous_photo != '' && $path == '') {
            $statement = $pdo->prepare("UPDATE tbl_news SET news_title=?, news_content=?, news_date=?, media_type=?, video_url=?, category_id=?, publisher=?, meta_title=?, meta_keyword=?, meta_description=? WHERE news_id=?");
            $statement->execute([$_POST['news_title'], $_POST['news_content'], $_POST['news_date'], $_POST['media_type'], $videoUrl, $_POST['category_id'], $publisher, $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description'], $_REQUEST['id']]);
        }

        // If previous image not found and user want to change the photo
        if ($previous_photo == '' && $path != '') {

            $final_name = 'news-' . $_REQUEST['id'] . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            $statement = $pdo->prepare("UPDATE tbl_news SET news_title=?, news_content=?, news_date=?, media_type=?, photo=?, video_url=?, category_id=?, publisher=?, meta_title=?, meta_keyword=?, meta_description=? WHERE news_id=?");
            $statement->execute([$_POST['news_title'], $_POST['news_content'], $_POST['news_date'], $_POST['media_type'], $final_name, $videoUrl, $_POST['category_id'], $publisher, $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description'], $_REQUEST['id']]);
        }

        // If previous image found and user want to change the photo
        if ($previous_photo != '' && $path != '') {

            if (is_file('../assets/uploads/' . $previous_photo)) {
                unlink('../assets/uploads/' . $previous_photo);
            }

            $final_name = 'news-' . $_REQUEST['id'] . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            $statement = $pdo->prepare("UPDATE tbl_news SET news_title=?, news_content=?, news_date=?, media_type=?, photo=?, video_url=?, category_id=?, publisher=?, meta_title=?, meta_keyword=?, meta_description=? WHERE news_id=?");
            $statement->execute([$_POST['news_title'], $_POST['news_content'], $_POST['news_date'], $_POST['media_type'], $final_name, $videoUrl, $_POST['category_id'], $publisher, $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description'], $_REQUEST['id']]);
        }

        $success_message = 'Notícia atualizada com sucesso!';
    }
} elseif (isset($_POST['form_delete_photo'])) {
    $previousPhoto = $_POST['previous_photo'];

    if ($previousPhoto) {
        $statement = $pdo->prepare("UPDATE tbl_news SET photo=null WHERE news_id=?");
        $statement->execute([$_REQUEST['id']]);

        if (is_file('../assets/uploads/' . $previousPhoto)) {
            unlink('../assets/uploads/' . $previousPhoto);
        }
    }

    $success_message = 'Notícia atualizada com sucesso!';
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_news WHERE news_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_news WHERE news_id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$news_title = $row['news_title'] ?? '';
$news_content = $row['news_content'] ?? '';
$news_date = $row['news_date'] ?? '';
$mediaType = $row['media_type'] ?? '';
$photo = $row['photo'] ?? '';
$videoURL = $row['video_url'] ?? '';
$category_id = $row['category_id'] ?? '';
$publisher = $row['publisher'] ?? '';
$meta_title = $row['meta_title'] ?? '';
$meta_keyword = $row['meta_keyword'] ?? '';
$meta_description = $row['meta_description'] ?? '';

$statement = $pdo->prepare("SELECT * FROM tbl_category ORDER BY category_name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar notícia</h1>
        </div>
        <div class="content-header-right">
            <a href="news.php" class="btn btn-primary btn-sm">Ver todas</a>
        </div>
    </section>

    <section class="content">

        <div class="row">
            <div class="col">

                <?php if ($error_message): ?>
                    <div class="callout callout-danger">
                        <p><?= $error_message ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="callout callout-success">
                        <p><?= $success_message ?></p>
                    </div>
                <?php endif; ?>

                <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="news_title" class="col-sm-2 control-label text-end"><strong>Título da
                                        notícia <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="news_title" name="news_title"
                                           value="<?= $news_title ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="editor1" class="col-sm-2 control-label text-end"><strong>Conteúdo da notícia
                                        <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="news_content"
                                              id="editor1"><?= $news_content ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="datepicker" class="col-sm-2 control-label text-end"><strong>Data de
                                        publicação da notícia <span>*</span></strong></label>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" name="news_date" id="datepicker"
                                           value="<?= $news_date ?>">(Formato: dd-mm-yyyy)
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Tipo usado <span>*</span></strong></label>
                                <div class="col-sm-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="media_type"
                                               id="media_type_image"
                                               value="Image"<?= $mediaType === 'Image' ? ' checked' : '' ?>>
                                        <label class="form-check-label" for="media_type_image">Imagem</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="media_type"
                                               id="media_type_video"
                                               value="Video"<?= $mediaType === 'Video' ? ' checked' : '' ?>>
                                        <label class="form-check-label" for="media_type_video">Vídeo</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mb-2">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Foto em destaque
                                        existente</strong></label>
                                <div class="col-sm-6" style="padding-top: 6px;">
                                    <?php if (is_file('../assets/uploads/' . $photo)): ?>
                                        <img src="../assets/uploads/<?= $photo ?>" class="existing-photo"
                                             style="width: 200px;" alt="">
                                    <?php else: ?>
                                        <img src="../assets/uploads/no-photo.jpg" style="width: 200px;" alt="">
                                    <?php endif; ?>
                                    <input type="hidden" name="previous_photo" value="<?= $photo ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col offset-2">
                                    <button type="submit" class="btn btn-sm btn-danger pull-left"
                                            name="form_delete_photo"<?= strlen($photo) > 0 ? '' : ' disabled' ?>>
                                        Excluir foto existente
                                    </button>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Alterar foto em
                                        destaque</strong></label>
                                <div class="col-sm-6" style="padding-top: 6px;">
                                    <input type="file" name="photo">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="video_url" class="col-sm-2 control-label text-end"><strong>Alterar URL do
                                        vídeo (YouTube)</strong></label>
                                <div class="col-sm-6" style="padding-top: 6px;">
                                    <input type="text" id="video_url" name="video_url" class="form-control"
                                           value="<?= $videoURL ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="category_id" class="col-sm-2 control-label text-end"><strong>Categorias
                                        <span>*</span></strong></label>
                                <div class="col-sm-3">
                                    <select class="form-select select2" id="category_id" name="category_id">
                                        <?php foreach ($result as $row): ?>
                                            <option value="<?= $row['category_id'] ?>"<?= $row['category_id'] == $category_id ? ' selected' : '' ?>><?= $row['category_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="publisher"
                                       class="col-sm-2 control-label text-end"><strong>Editor(a)</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="publisher" name="publisher"
                                           value="<?= $publisher ?>"> (Se você deixar este campo em branco, o usuário
                                    logado será tratado como o editor)
                                </div>
                            </div>
                            <h3 class="seo-info">Informações de SEO</h3>
                            <div class="form-group row">
                                <label for="meta_title" class="col-sm-2 control-label text-end"><strong>Meta
                                        título</strong></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                           value="<?= $meta_title ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_keyword" class="col-sm-2 control-label text-end"><strong>Meta
                                        palavras-chave</strong></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="meta_keyword" name="meta_keyword"
                                           value="<?= $meta_keyword ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_description" class="col-sm-2 control-label text-end"><strong>Meta
                                        descrição</strong></label>
                                <div class="col-sm-9">
                                <textarea class="form-control" id="meta_description" name="meta_description"
                                          style="height: 200px;"><?= $meta_description ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label"></label>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success pull-left" name="form1">Atualizar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </section>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>