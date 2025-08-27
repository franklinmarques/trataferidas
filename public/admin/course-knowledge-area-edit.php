<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['name'])) {
        $valid = 0;
        $error_message .= "O nome da área de conhecimento do curso não pode estar vaziobr>";
    } else {
        // Duplicate checking
        // current name that is in the database
        $statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas WHERE id=?");
        $statement->execute([$_REQUEST['id']]);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $current_name = null;
        foreach ($result as $row) {
            $current_name = $row['name'];
        }

        $statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas WHERE name=? and name!=?");
        $statement->execute([$_POST['name'], $current_name]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= 'O nome da área de conhecimento do curso já existe<br>';
        }
    }

    if ($valid == 1) {

        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_courses_knowledge_areas SET name=? WHERE id=?");
        $statement->execute([$_POST['name'], $_REQUEST['id']]);

        $success_message = 'A Área de Conhecimento do Curso foi atualizada com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}
$name = $row['name'] ?? '';
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar área de conhecimento do curso</h1>
        </div>
        <div class="content-header-right">
            <a href="course-knowledge-area.php" class="btn btn-primary btn-sm">Ver todas</a>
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

                <form class="form-horizontal" action="" method="post">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="name" class="col-sm-4 control-label text-end"><strong>Nome da área de
                                        conhecimento do curso <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="name" name="name" value="<?= $name ?>"
                                           autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-4 control-label"></label>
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