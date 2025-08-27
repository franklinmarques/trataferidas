<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {

    unset($_POST['form1']);

    $postGroup = [];

    foreach ($_POST as $field => $values) {
        foreach ($values as $id => $value) {
            $postGroup[$id][$field] = $value;
        }
    }

    try {
        $pdo->beginTransaction();

        foreach ($postGroup as $post) {
            $data = [
                    $post['category'],
                    strlen($post['description']) > 0 ? $post['description'] : null,
                    str_replace(['.', ','], ['', '.'], $post['value'] ?? 0),
                    $post['has_view_counter'] ?? null,
            ];

            if (strlen($post['id']) > 0) {
                $data[] = $post['id'];
                $statement = $pdo->prepare("UPDATE tbl_plans 
                                                 SET plan_category=?, 
                                                     plan_description=?,
                                                     plan_value=?,
                                                     plan_has_view_counter=?
                                                 WHERE plan_id=?");
            } else {
                $statement = $pdo->prepare("INSERT INTO tbl_plans 
                                                 (plan_category, 
                                                  plan_description,
                                                  plan_value,
                                                  plan_has_view_counter) VALUES (?,?,?,?)");
            }
            $statement->execute($data);
        }

        $pdo->commit();
        $success_message = 'Os planos foram salvos com sucesso.';

    } catch (Exception $e) {
        $pdo->rollBack();
        $error_message = 'Os planos não podem ser salvos';
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_plans ORDER BY plan_id ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$plan_id = [];
$plan_category = [];
$plan_description = [];
$plan_value = [];
$plan_has_view_counter = [];

foreach ($result as $row) {
    $plan_id[strval($row['plan_id'])] = $row['plan_id'];
    $plan_category[strval($row['plan_id'])] = $row['plan_category'];
    $plan_description[strval($row['plan_id'])] = $row['plan_description'];
    $plan_value[strval($row['plan_id'])] = number_format($row['plan_value'], 2, ',', '.');
    $plan_has_view_counter[strval($row['plan_id'])] = $row['plan_has_view_counter'];
}

$titles = [
        '1' => 'Cadastro de vagas/oportunidades',
        '2' => 'Cadastro de plantões',
        '3' => 'Procura de profissionais',
        '4' => 'Cadastro de cursos',
        '5' => 'Banner homepage (abaixo imagem)',
        '6' => 'Banner homepage (abaixo busca categorias)',
        '7' => 'Banner sessão parceiros',
        '8' => 'Banner página procura por cargo (parte superior)',
        '9' => 'Banner página procura por cargo (parte inferior)',
        '10' => 'Extra 1',
        '11' => 'Extra 2',
        '12' => 'Extra 3',
        '13' => 'Extra 4',
];

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Planos</h1>
        </div>
    </section>

    <section class="content" style="min-height: auto; margin-bottom: -30px;">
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
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col">
                <form class="form-horizontal" action="" method="post">
                    <div class="box box-info">
                        <div class="box-body">

                            <?php foreach ($titles as $id => $title): ?>

                                <h6><?= $plan_id[$id] ?? $id ?> - <?= $title ?></h6>
                                <br>
                                <div class="form-group row">
                                    <input type="hidden" name="id[<?= $id ?>]" value="<?= $plan_id[$id] ?>">
                                    <label for="category_<?= $id ?>" class="col-sm-2 control-label text-end"><strong>Categoria</strong></label>
                                    <div class="col-sm-3">
                                        <select id="category_<?= $id ?>" name="category[<?= $id ?>]"
                                                class="form-select">
                                            <option value="" <?= empty($plan_category[$id]) ? 'selected' : '' ?>>
                                                selecione...
                                            </option>
                                            <option value="Recrutamento - Seleção" <?= $plan_category[$id] == 'Recrutamento - Seleção' ? 'selected' : '' ?>>
                                                Recrutamento - Seleção
                                            </option>
                                            <option value="Publicidade" <?= $plan_category[$id] == 'Publicidade' ? 'selected' : '' ?>>
                                                Publicidade
                                            </option>
                                        </select>
                                    </div>
                                    <label for="value_<?= $id ?>" class="col-sm-1 control-label text-nowrap"><strong>Valor
                                            (R$)</strong></label>
                                    <div class="col-sm-2">
                                        <input id="value_<?= $id ?>" name="value[<?= $id ?>]" type="text"
                                               class="form-control money"
                                               value="<?= $plan_value[$id] ?>">
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="plan_has_view_counter_<?= $id ?>"
                                                   name="has_view_counter[<?= $id ?>]"
                                                   value="1" <?= $plan_has_view_counter[$id] == '1' ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="plan_has_view_counter_<?= $id ?>">Possui
                                                total de visualizações</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="description_<?= $id ?>"
                                           class="col-sm-2 control-label text-end"><strong>Descrição</strong></label>
                                    <div class="col-sm-9">
                                        <input id="description_<?= $id ?>" name="description[<?= $id ?>]" type="text"
                                               class="form-control"
                                               value="<?= $plan_description[$id] ?>">
                                    </div>
                                </div>

                                <hr>

                            <?php endforeach; ?>

                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label"></label>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success pull-left" name="form1">Salvar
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