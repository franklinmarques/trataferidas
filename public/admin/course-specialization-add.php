<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['knowledge_area_id'])) {
        $valid = 0;
        $error_message .= "A Área de Conhecimento do Curso não pode estar vazia<br>";
    }

    if (empty($_POST['name'])) {
        $valid = 0;
        $error_message .= "O nome da especialização do curso não pode estar vazio<br>";
    } else {
        // Duplicate Category checking
        $statement = $pdo->prepare("SELECT * FROM tbl_courses_specializations WHERE knowledge_area_id=? AND name=?");
        $statement->execute([$_POST['knowledge_area_id'], $_POST['name']]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= "Nome da especialização do curso já existe<br>";
        }
    }


    if ($valid == 1) {

        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_courses_specializations (knowledge_area_id, name) VALUES (?,?)");
        $statement->execute([$_POST['knowledge_area_id'], $_POST['name']]);

        $success_message = 'Especialização do curso adicionada com sucesso.';
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasList = array_column($result, 'name', 'id');

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar especialização do curso</h1>
        </div>
        <div class="content-header-right">
            <a href="course-specialization.php" class="btn btn-primary btn-sm">Ver todas</a>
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
                                <label for="knowledge_area_id" class="col-sm-3 control-label text-end"><strong>Área de
                                        Conhecimento do Curso <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <select id="knowledge_area_id" name="knowledge_area_id" class="form-select">
                                        <option value="" selected="">Nenhuma</option>
                                        <?php foreach ($coursesKnowledgeAreasList as $knowledgeAreaId => $knowledgeAreaName) : ?>
                                            <option value="<?= $knowledgeAreaId ?>"><?= $knowledgeAreaName ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-sm-3 control-label text-end"><strong>Nome da Especialização
                                        do Curso <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="name" name="name" autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label"></label>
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