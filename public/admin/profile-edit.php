<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {

    $valid = 1;

    if (empty($_POST['email'])) {
        $valid = 0;
        $error_message .= 'O endereço de e-mail não pode estar vazio<br>';
    } else {
        if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) {
            $valid = 0;
            $error_message .= 'O endereço de e-mail deve ser válido<br>';
        }
    }

    if ($valid == 1) {

        $_SESSION['user']['email'] = $_POST['email'];

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_user SET email=? WHERE id=?");
        $statement->execute([$_POST['email'], $_SESSION['user']['id']]);

        $success_message = 'O e-mail do usuário foi atualizado com sucesso.';
    }
}

if (isset($_POST['form2'])) {

    $valid = 1;

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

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

    if ($valid == 1) {

        // removing the existing photo
        if (is_file('../assets/uploads/' . ($_SESSION['user']['photo'] ?? ''))) {
            unlink('../assets/uploads/' . $_SESSION['user']['photo']);
        }

        // updating the data
        $final_name = 'user-' . $_SESSION['user']['id'] . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);
        $_SESSION['user']['photo'] = $final_name;

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_user SET photo=? WHERE id=?");
        $statement->execute([$final_name, $_SESSION['user']['id']]);

        $success_message = 'A foto do usuário foi atualizada com sucesso.';

    }
}

if (isset($_POST['form3'])) {
    $valid = 1;

    if (empty($_POST['password']) || empty($_POST['re_password'])) {
        $valid = 0;
        $error_message .= "A senha não pode estar vazia<br>";
    }

    if (!empty($_POST['password']) && !empty($_POST['re_password'])) {
        if ($_POST['password'] != $_POST['re_password']) {
            $valid = 0;
            $error_message .= "As senhas não correspondem<br>";
        }
    }

    if ($valid == 1) {

        $password = password_hash($_POST['password'], PASSWORD_ARGON2I);
        $_SESSION['user']['password'] = $password; //md5($_POST['password']);

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_user SET password=? WHERE id=?");
        $statement->execute([$password, $_SESSION['user']['id']]);

        $success_message = 'A senha do usuário foi atualizada com sucesso.';
    }
}

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Edição de Perfil</h1>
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

                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <button class="nav-link active" id="tab_1" data-bs-toggle="tab" data-bs-target="#tab_pane_1"
                                    type="button" role="tab" aria-controls="tab_pane_1" aria-selected="true">E-mail
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_2" data-bs-toggle="tab" data-bs-target="#tab_pane_2"
                                    type="button" role="tab" aria-controls="tab_pane_2" aria-selected="false">Foto
                            </button>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_3" data-bs-toggle="tab" data-bs-target="#tab_pane_3"
                                    type="button" role="tab" aria-controls="tab_pane_3" aria-selected="false">Senha
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">

                        <div class="tab-pane show active" id="tab_pane_1" role="tabpanel" aria-labelledby="tab_1"
                             tabindex="0">

                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="email" class="col-sm-2 control-label text-end"><strong>Endereço
                                                    de e-mail <span>*</span></strong></label>
                                            <div class="col-sm-4">
                                                <input type="email" class="form-control" id="email" name="email"
                                                       value="<?= $_SESSION['user']['email'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form1">
                                                    Atualizar e-mail
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_2" role="tabpanel" aria-labelledby="tab_2" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $_SESSION['user']['photo'])): ?>
                                                    <img src="<?= BASE_URL . 'assets/uploads/' . $_SESSION['user']['photo'] ?>"
                                                         class="existing-photo" width="140" alt="">
                                                <?php else: ?>
                                                    <img src="<?= BASE_URL . 'assets/uploads/no-photo.jpg' ?>"
                                                         width="140" alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form2">
                                                    Atualizar foto
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_3" role="tabpanel" aria-labelledby="tab_3" tabindex="0">
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="password"
                                                   class="col-sm-2 control-label text-end"><strong>Senha</strong></label>
                                            <div class="col-sm-4">
                                                <input type="password" class="form-control" id="password"
                                                       name="password">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="re_password" class="col-sm-2 control-label text-end"><strong>Digite
                                                    novamente a senha</strong></label>
                                            <div class="col-sm-4">
                                                <input type="password" class="form-control" id="re_password"
                                                       name="re_password">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form3">
                                                    Atualizar senha
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>