<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $data = [
            $_SESSION['user']['id'],
            $_POST['knowledge_area_id'],
            $_POST['specialization_id'],
            strlen($_POST['type']) > 0 ? $_POST['type'] : null,
            strlen($_POST['keywords']) > 0 ? $_POST['keywords'] : null,
            strlen($_POST['course_load']) > 0 ? $_POST['course_load'] : null,
            strlen($_POST['email']) > 0 ? $_POST['email'] : null,
            strlen($_POST['description']) > 0 ? $_POST['description'] : null,
            strlen($_POST['educational_institution']) > 0 ? $_POST['educational_institution'] : null,
            strlen($_POST['price']) > 0 ? $_POST['price'] : null,
            strlen($_POST['website']) > 0 ? $_POST['website'] : null,
            $_REQUEST['id'],
    ];
    // updating into the database
    $statement = $pdo->prepare("UPDATE tbl_courses SET company_id=?, knowledge_area_id=?, specialization_id=?, type=?, keywords=?, course_load=?, email=?, description=?, educational_institution=?, price=?, website=? WHERE id=?");
    $statement->execute($data);

    $success_message = 'Curso atualizado com sucesso.';
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_courses WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$result = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$knowledgeAreaId = $result['knowledge_area_id'] ?? '';
$specializationId = $result['specialization_id'] ?? '';
$type = $result['type'] ?? '';
$keywords = $result['keywords'] ?? '';
$courseLoad = $result['course_load'] ?? '';
$email = $result['email'] ?? '';
$description = $result['description'] ?? '';
$educational_institution = $result['educational_institution'] ?? '';
$price = $result['price'] ?? '';
$website = $result['website'] ?? '';


$statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas ORDER BY name ASC");
$statement->execute();
$result2 = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasList = array_column($result2, 'name', 'id');


$statement = $pdo->prepare("SELECT * FROM tbl_courses_specializations 
                                     WHERE knowledge_area_id=?
                                     ORDER BY name ASC");
$statement->execute([$knowledgeAreaId]);
$result3 = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesSpecializationList = array_column($result3, 'name', 'id');

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar curso</h1>
        </div>
        <div class="content-header-right">
            <a href="course-free.php" class="btn btn-primary btn-sm">Ver todos</a>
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
                                <label for="knowledge_area_id" class="col-sm-3 control-label text-end">
                                    <strong>Área de conhecimento</strong>
                                </label>
                                <div class="col-sm-4">
                                    <select id="knowledge_area_id" name="knowledge_area_id" class="form-select"
                                            onchange="filter_course_specialization(this);">
                                        <option value=""<?= strlen($knowledgeAreaId) == 0 ? ' selected' : ''; ?>>
                                            Selecione...
                                        </option>
                                        <?php foreach ($coursesKnowledgeAreasList as $id => $name): ?>
                                            <option value="<?= $id ?>"<?= $knowledgeAreaId == $id ? ' selected' : '' ?>><?= $name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="specialization_id" class="col-sm-3 control-label text-end">
                                    <strong>Especialização/curso</strong>
                                </label>
                                <div class="col-sm-4">
                                    <select id="specialization_id" name="specialization_id" class="form-select">
                                        <option value=""<?= strlen($specializationId) == 0 ? ' selected' : '' ?>>
                                            Selecione...
                                        </option>
                                        <?php foreach ($coursesSpecializationList as $id => $name): ?>
                                            <option value="<?= $id ?>"<?= $specializationId == $id ? ' selected' : '' ?>><?= $name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="type" class="col-sm-3 control-label text-end">
                                    <strong>Tipo</strong>
                                </label>
                                <div class="col-sm-4">
                                    <select id="type" name="type" class="form-select">
                                        <option value="Presencial" <?= $type === 'Presencial' ? 'selected' : '' ?>>
                                            Presencial
                                        </option>
                                        <option value="À distancia (EAD)" <?= $type === 'À distancia (EAD)' ? 'selected' : '' ?>>
                                            À distancia (EAD)
                                        </option>
                                        <option value="Semi-presencial" <?= $type === 'Semi-presencial' ? 'selected' : '' ?>>
                                            Semi-presencial
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="course_keywords"
                                       class="col-sm-3 control-label text-end"><strong>Palavras-chave</strong></label>
                                <div class="col-sm-4">
                                    <input id="course_keywords" type="text" name="keywords"
                                           class="form-control tagsinput" value="<?= $keywords ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="course_load" class="col-sm-3 control-label text-end"><strong>Carga horária
                                        (horas)</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" name="course_load" id="course_load"
                                           class="form-control" value="<?= $courseLoad ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="email"
                                       class="col-sm-3 control-label text-end"><strong>E-mail</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" name="email" id="email" class="form-control"
                                           value="<?= $email ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="description"
                                       class="col-sm-3 control-label text-end"><strong>Descrição</strong></label>
                                <div class="col-sm-4">
                                <textarea name="description" id="description" class="form-control"
                                          rows="5"><?= $description ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="educational_institution" class="col-sm-3 control-label text-end"><strong>Instituição
                                        de ensino</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" name="educational_institution" id="educational_institution"
                                           class="form-control" value="<?= $educational_institution ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="price"
                                       class="col-sm-3 control-label text-end"><strong>Preço</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" name="price" id="price" class="form-control money"
                                           value="<?= $price ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="website"
                                       class="col-sm-3 control-label text-end"><strong>Website</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" name="website" id="website" class="form-control"
                                           value="<?= $website ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label"></label>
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