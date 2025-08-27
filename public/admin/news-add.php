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
        // Duplicate Checking
        $statement = $pdo->prepare("SELECT * FROM tbl_news WHERE news_title=?");
        $statement->execute([$_POST['news_title']]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= "O título da notícia já existe<br>";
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
        $publisher = 'Admin';
    } else {
        $publisher = $_POST['publisher'];
    }

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    $videoUrl = strlen($_POST['video_url']) > 0 ? $_POST['video_url'] : null;
    if (str_contains($videoUrl, 'youtube.com') or str_contains($videoUrl, 'youtu.be')) {
        $videoUrl = str_replace(['www.youtube.com/watch?v=', 'youtu.be/'], 'www.youtube.com/embed/', $videoUrl);
    }

    if ($valid == 1) {

        // getting auto increment id for photo renaming
        $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_news'");
        $statement->execute();
        $row = $statement->fetch();
        $ai_id = $row[10] ?? '';

        if ($path == '') {
            // When no photo will be selected
            $statement = $pdo->prepare("INSERT INTO tbl_news (news_title,news_content,news_date,media_type,photo,video_url,category_id,publisher,total_view,meta_title,meta_keyword,meta_description) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $statement->execute([$_POST['news_title'], $_POST['news_content'], $_POST['news_date'], $_POST['media_type'], null, $videoUrl, $_POST['category_id'], $publisher, 0, $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        } else {
            // uploading the photo into the main location and giving it a final name
            $final_name = 'news-' . $ai_id . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            $statement = $pdo->prepare("INSERT INTO tbl_news (news_title,news_content,news_date,media_type,photo,video_url,category_id,publisher,total_view,meta_title,meta_keyword,meta_description) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $statement->execute([$_POST['news_title'], $_POST['news_content'], $_POST['news_date'], $_POST['media_type'], $final_name, $videoUrl, $_POST['category_id'], $publisher, 0, $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }

        $success_message = 'Notícia adicionada com sucesso!';
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_category ORDER BY category_name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar notícia</h1>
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
                                           placeholder="Exemplo: Título da notícia">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="editor1" class="col-sm-2 control-label text-end"><strong>Conteúdo da notícia
                                        <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="news_content" id="editor1"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="datepicker" class="col-sm-2 control-label text-end"><strong>Data de
                                        publicação da notícia <span>*</span></strong></label>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" name="news_date" id="datepicker"
                                           value="<?= date('d-m-Y') ?>">(Formato: dd-mm-yyyy)
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Tipo usado <span>*</span></strong></label>
                                <div class="col-sm-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="media_type"
                                               id="media_type_image" value="Image" checked>
                                        <label class="form-check-label" for="media_type_image">Imagem</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="media_type"
                                               id="media_type_video" value="Video">
                                        <label class="form-check-label" for="media_type_video">Vídeo</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Foto em destaque</strong></label>
                                <div class="col-sm-6" style="padding-top: 6px;">
                                    <input type="file" name="photo">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="video_url" class="col-sm-2 control-label text-end"><strong>URL do vídeo
                                        (YouTube)</strong></label>
                                <div class="col-sm-6" style="padding-top: 6px;">
                                    <input type="text" id="video_url" name="video_url" class="form-control" value="">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="category_id" class="col-sm-2 control-label text-end"><strong>Categoria
                                        <span>*</span></strong></label>
                                <div class="col-sm-3">
                                    <select class="form-select select2" id="category_id" name="category_id">
                                        <option value="">Selecione uma categoria</option>
                                        <?php foreach ($result as $row): ?>
                                            <option value="<?= $row['category_id']; ?>"><?= $row['category_name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="publisher"
                                       class="col-sm-2 control-label text-end"><strong>Editor(a)</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="publisher" name="publisher"> (Se você
                                    deixar este campo em branco, o usuário logado será tratado como o editor)
                                </div>
                            </div>
                            <h3 class="seo-info">Informações de SEO</h3>
                            <div class="form-group row">
                                <label for="meta_title" class="col-sm-2 control-label text-end"><strong>Meta
                                        título</strong></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="meta_title" name="meta_title">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_keyword" class="col-sm-2 control-label text-end"><strong>Meta
                                        palavras-chave</strong></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="meta_keyword" name="meta_keyword">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_description" class="col-sm-2 control-label text-end"><strong>Meta
                                        descrição</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="meta_description" name="meta_description"
                                              style="height: 200px;"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label"></label>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success pull-left" name="form1">Salvar</button>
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