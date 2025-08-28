<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= "O nome da página não pode estar vazio<br>";
    } else {
        // Duplicate Page checking
        // current page name that is in the database
        $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
        $statement->execute([$_REQUEST['id']]);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            $current_page_name = $row['page_name'];
        }

        $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_name=? and page_name!=?");
        $statement->execute([$_POST['page_name'], $current_page_name]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= 'O nome da página já existe<br>';
        }
    }

    $path = $_FILES['banner']['name'];
    $path_tmp = $_FILES['banner']['tmp_name'];
    $ai_id = $ext = '';

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        if ($path == '') {
            // updating into the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?, page_content=?,page_layout=?, status=?, meta_title=?, meta_keyword=?, meta_description=? WHERE page_id=?");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $_POST['page_layout'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description'], $_REQUEST['id']]);
        } else {

            if (is_file('../assets/uploads/' . ($_POST['current_banner'] ?? ''))) {
                unlink('../assets/uploads/' . $_POST['current_banner']);
            }

            $final_name = 'page-banner-' . $_REQUEST['id'] . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating into the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?, page_content=?,page_layout=?, banner=?, status=?, meta_title=?, meta_keyword=?, meta_description=? WHERE page_id=?");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $_POST['page_layout'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description'], $_REQUEST['id']]);
        }

        $success_message = 'Página atualizada com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name = $row['page_name'];
$page_content = $row['page_content'];
$page_layout = $row['page_layout'];
$banner = $row['banner'];
$status = $row['status'];
$meta_title = $row['meta_title'];
$meta_keyword = $row['meta_keyword'];
$meta_description = $row['meta_description'];

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar página</h1>
        </div>
        <div class="content-header-right">
            <a href="page.php" class="btn btn-primary btn-sm">Ver todas</a>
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
                    <input type="hidden" name="current_banner" value="<?= $banner ?>">
                    <div class="box box-info">

                        <div class="box-body">
                            <div class="form-group row">
                                <label for="page_name" class="col-sm-2 control-label text-end"><strong>Nome da página
                                        <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="page_name" name="page_name"
                                           value="<?= $page_name ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="page_layout" class="col-sm-2 control-label text-end"><strong>Page
                                        Layout</strong></label>
                                <div class="col-sm-2">
                                    <select class="form-select select2" id="page_layout" name="page_layout"
                                            style="width: 300px;" onchange="showContentInputArea(this)">
                                        <option value="Full Width Page Layout"<?= $page_layout == 'Full Width Page Layout' ? ' selected' : '' ?>>
                                            Full Width Page Layout
                                        </option>
                                        <option value="FAQ Page Layout"<?= $page_layout == 'FAQ Page Layout' ? ' selected' : '' ?>>
                                            FAQ Page Layout
                                        </option>
                                        <option value="Testimonial Page Layout"<?= $page_layout == 'Testimonial Page Layout' ? ' selected' : '' ?>>
                                            Testimonial Page Layout
                                        </option>
                                        <option value="Blog Page Layout"<?= $page_layout == 'Blog Page Layout' ? ' selected' : '' ?>>
                                            Blog Page Layout
                                        </option>
                                        <option value="Contact Us Page Layout"<?= $page_layout == 'Contact Us Page Layout' ? ' selected' : '' ?>>
                                            Contact Us Page Layout
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row" id="showPageContent"
                                 style="display: <?= $page_layout == 'Full Width Page Layout' ? 'block;' : 'none;' ?>">
                                <label for="page_content" class="col-sm-2 control-label text-end"><strong>Page
                                        Content</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="page_content" name="page_content"
                                              id="editor1"><?= $page_content ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Existing
                                        Banner</strong></label>
                                <div class="col-sm-9" style="padding-top: 5px">
                                    <img src="<?= BASE_URL . 'assets/uploads/' . $banner ?>"
                                         alt="Page Banner" style="width: 200px;">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Banner
                                        <span>*</span></strong></label>
                                <div class="col-sm-9" style="padding-top: 5px">
                                    <input type="file" name="banner">(Only jpg, jpeg, gif and png are allowed)
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Active?</strong></label>
                                <div class="col-sm-6">
                                    <label class="radio-inline">
                                        <input type="radio" name="status"
                                               value="Active"<?= $status == 'Active' ? ' checked' : '' ?>>Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status"
                                               value="Inactive"<?= $status == 'Inactive' ? ' checked' : '' ?>>No
                                    </label>
                                </div>
                            </div>
                            <h3 class="seo-info">SEO Information</h3>
                            <div class="form-group row">
                                <label for="meta_title" class="col-sm-2 control-label text-end"><strong>Meta
                                        Title</strong></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                           value="<?= $meta_title ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_keyword" class="col-sm-2 control-label text-end"><strong>Meta
                                        Keywords</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="meta_keyword" name="meta_keyword"
                                              style="height: 100px;"><?= $meta_keyword ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_description" class="col-sm-2 control-label text-end"><strong>Meta
                                        Description</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="meta_description" name="meta_description"
                                              style="height: 100px;"><?= $meta_description ?></textarea>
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

    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Confirmação de Exclusão</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Tem certeza de que deseja excluir este item?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
                    <a class="btn btn-danger btn-ok">Excluir</a>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>