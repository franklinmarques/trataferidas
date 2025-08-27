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
        $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_name=?");
        $statement->execute([$_POST['page_name']]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= "O nome da página já existe<br>";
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
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png para o banner<br>';
        }
    } else {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma foto para o banner<br>';
    }

    if ($valid == 1) {

        // getting auto increment id
        $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_page'");
        $statement->execute();
        $result = $statement->fetchAll();
        foreach ($result as $row) {
            $ai_id = $row[10];
        }

        $final_name = 'page-banner-' . $ai_id . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_page (page_name,page_content,page_layout,banner,status,meta_title,meta_keyword,meta_description) VALUES (?,?,?,?,?,?,?,?)");
        $statement->execute([$_POST['page_name'], $_POST['page_content'], $_POST['page_layout'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        $success_message = 'Página adicionada com sucesso.';
    }
}
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar página</h1>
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

                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="page_name" class="col-sm-2 control-label text-end"><strong>Page Name
                                        <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="page_name" name="page_name"
                                           placeholder="Example: About Us">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="page_layout" class="col-sm-2 control-label text-end"><strong>Page
                                        Layout</strong></label>
                                <div class="col-sm-2">
                                    <select class="form-select select2" id="page_layout" name="page_layout"
                                            style="width: 300px;" onchange="showContentInputArea(this)">
                                        <option value="Full Width Page Layout">Full Width Page Layout</option>
                                        <option value="FAQ Page Layout">FAQ Page Layout</option>
                                        <option value="Testimonial Page Layout">Testimonial Page Layout</option>
                                        <option value="Blog Page Layout">Blog Page Layout</option>
                                        <option value="Contact Us Page Layout">Contact Us Page Layout</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row" id="showPageContent">
                                <label for="editor1" class="col-sm-2 control-label text-end"><strong>Page
                                        Content</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="page_content" id="editor1"></textarea>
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
                                        <input type="radio" name="status" value="Active" checked>Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="Inactive">No
                                    </label>
                                </div>
                            </div>
                            <h3 class="seo-info">SEO Information</h3>
                            <div class="form-group row">
                                <label for="meta_title" class="col-sm-2 control-label text-end"><strong>Meta
                                        Title</strong></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="meta_title" name="meta_title">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_keyword" class="col-sm-2 control-label text-end"><strong>Meta
                                        Keywords</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="meta_keyword" name="meta_keyword"
                                              style="height: 100px;"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_description" class="col-sm-2 control-label text-end"><strong>Meta
                                        Description</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="meta_description" name="meta_description"
                                              style="height: 100px;"></textarea>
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