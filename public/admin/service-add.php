<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';
$name = $category = $status = $short_des = $des = '';

if (isset($_POST['form1'])) {
    $valid = 1;
    $category = $_POST['category'];

    if (empty($name = $_POST['name'])) {
        $valid = 0;
        $error_message .= 'O nome não pode estar vazio<br>';
    }

    if (empty($short_des = $_POST['short_des'])) {
        $valid = 0;
        $error_message .= 'Descrição curta não pode estar vazia<br>';
    }

    if (empty($des = $_POST['des'])) {
        $valid = 0;
        $error_message .= 'A descrição não pode estar vazia<br>';
    }

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    $ai_id = $ext = '';

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    } else {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma foto<br>';
    }

    $path2 = $_FILES['modal_image_content']['name'];
    $path_tmp2 = $_FILES['modal_image_content']['tmp_name'];
    $ai_id2 = $ext2 = '';

    if ($path2 != '') {
        $ext2 = pathinfo($path2, PATHINFO_EXTENSION);
        $file_name2 = basename($path2, '.' . $ext2);
        if ($ext2 != 'jpg' && $ext2 != 'png' && $ext2 != 'jpeg' && $ext2 != 'gif' && $ext2 != 'JPG' && $ext2 != 'PNG' && $ext2 != 'JPEG' && $ext2 != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        // getting auto increment id
        $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_service'");
        $statement->execute();
        $result = $statement->fetchAll();
        foreach ($result as $row) {
            $ai_id = $row[10];
        }


        $final_name = 'service-' . $ai_id . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        $final_name2 = 'service-modal-' . $ai_id2 . '.' . $ext2;
        move_uploaded_file($path_tmp2, '../assets/uploads/' . $final_name2);


        $statement = $pdo->prepare("INSERT INTO tbl_service (name,category,family_id,status,short_des,des,photo,modal_image_content) VALUES (?,?,?,?,?,?,?,?)");
        $statement->execute([$_POST['name'], $_POST['category'], $_POST['family_id'] ?: null, $_POST['status'], $_POST['short_des'], $_POST['des'], $final_name, $final_name2]);

        $success_message = 'Profissional adicionado com sucesso!';

        unset($_POST['name']);
        unset($_POST['short_des']);
        unset($_POST['des']);
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_default_service_families ORDER BY name ASC");
$statement->execute();
$services = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar profissional de produto/serviço</h1>
        </div>
        <div class="content-header-right">
            <a href="service.php" class="btn btn-primary btn-sm">Ver todos</a>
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
                                <label for="name" class="col-sm-2 control-label text-end"><strong>Nome
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="name" name="name"
                                           value="<?= $name ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="family_id"
                                       class="col-sm-2 control-label text-end"><strong>Família</strong></label>
                                <div class="col-sm-auto">
                                    <select id="family_id" name="family_id" class="form-select">
                                        <option value="">Nenhum</option>
                                        <?php foreach ($services as $service): ?>
                                            <option value="<?= $service['id'] ?>"><?= $service['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="category" class="col-sm-2 control-label text-end"><strong>Categoria
                                        <span>*</span></strong></label>
                                <div class="col-sm-auto">
                                    <select id="category" name="category" class="form-select">
                                        <option value="Affiliate"<?= $category == 'Affiliate' ? ' selected' : ''; ?>>
                                            Afiliado
                                        </option>
                                        <option value="Product"<?= $category == 'Product' ? ' selected' : ''; ?>>
                                            Produto
                                        </option>
                                        <option value="Professional"<?= $category == 'Professional' ? ' selected' : ''; ?>>
                                            Profissional
                                        </option>
                                        <option value="Service"<?= $category == 'Service' ? ' selected' : ''; ?>>
                                            Serviço
                                        </option>
                                    </select>
                                </div>
                                <label for="status"
                                       class="col-2 col-md-auto control-label text-end"><strong>Status</strong></label>
                                <div class="col-auto">
                                    <select id="status" name="status" class="form-select">
                                        <option value="Active"<?= $status == 'Active' ? ' selected' : '' ?>>
                                            Ativo
                                        </option>
                                        <option value="Inactive"<?= $status == 'Inactive' ? ' selected' : '' ?>>
                                            Inativo
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="short_des" class="col-sm-2 control-label text-end"><strong>Descrição curta
                                        <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="short_des" name="short_des"
                                              style="height: 120px;"><?= $short_des ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="editor1" class="col-sm-2 control-label text-end"><strong>Descrição
                                        <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="des" id="editor1"><?= $des ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                        <span>*</span></strong></label>
                                <div class="col-sm-9" style="padding-top: 5px;">
                                    <input type="file" name="photo">(Somente jpg, jpeg, gif e png são permitidos)
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Modal</strong></label>
                                <div class="col-sm-9" style="padding-top: 5px;">
                                    <input type="file" name="modal_image_content">(Somente jpg, jpeg, gif e png são
                                    permitidos)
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