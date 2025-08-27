<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

if (is_null($patientId = $_GET['id'] ?? null)) {
    header('location: index.php');
    exit;
}

$statement = $pdo->prepare('SELECT * FROM tbl_patients WHERE id = ?');
$statement->execute([$patientId]);
$patient = $statement->fetch(PDO::FETCH_ASSOC);

if (empty($patient)) {
    header('location: index.php');
    exit;
}

//$serviceTimestamp = strtotime('now');
$serviceTimestamp = strtotime($patient['service_date'] ?? 'now');

$statement = $pdo->prepare('SELECT id FROM tbl_patient_service_dates WHERE patient_id=? AND service_date=?');
$statement->execute([$patientId, date('Y-m-d', $serviceTimestamp)]);
$result = $statement->fetch(PDO::FETCH_ASSOC);
$serviceDateId = $result['id'] ?? null;
//var_dump($statement->debugDumpParams());exit;

$statement = $pdo->prepare("SELECT * FROM tbl_patient_useful_phones WHERE patient_id=?");
$statement->execute([$patientId]);
$usefulPhones = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_patient_medicines WHERE patient_id=?");
$statement->execute([$patientId]);
$medicines = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT GROUP_CONCAT(permitted SEPARATOR '\n') AS permitted, 
                                          GROUP_CONCAT(not_permitted SEPARATOR '\n') AS not_permitted 
                                  FROM tbl_patient_foods WHERE patient_id=?");
$statement->execute([$patientId]);
$foods = $statement->fetch(PDO::FETCH_ASSOC);

$statement = $pdo->prepare("SELECT * FROM tbl_patient_medical_diets WHERE patient_id=?");
$statement->execute([$patientId]);
$medicalDiets = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_patient_special_care WHERE patient_id=?");
$statement->execute([$patientId]);
$specialCares = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare('SELECT a.*, b.service_date FROM tbl_patient_activities a 
                                   INNER JOIN tbl_patient_service_dates b ON b.id = a.service_date_id
                                   WHERE b.patient_id = ? AND b.service_date=?');
$statement->execute([$patientId, date('Y-m-d', $serviceTimestamp)]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$activities = [];
foreach ($result as $row) {
    $btnOccurrenceColor = match ($row['occurrence']) {
        'Nenhuma' => 'success',
        'Média' => 'warning',
        'Grave' => 'danger',
        default => 'default',
    };
    $activities[] = [
        $row['time'] ? date('H:i', strtotime($row['time'])) : '',
        $row['description'],
        '<button onclick="view_details(' . $row['id'] . ', \'' . $row['description'] . '\');" class="btn btn-default rounded-circle btn-sm" title="Visualizar detalhes da atividade ' . lcfirst($row['occurrence'] ?? '') . '"><i class="fa fa-search"></i></button>
         <button onclick="check_occurrence(' . $row['id'] . ', \'' . $row['description'] . '\');" class="btn btn-' . $btnOccurrenceColor . ' rounded-circle btn-sm" title="Checar ocorrência ' . lcfirst($row['occurrence'] ?? '') . '"><i class="fa fa-check"></i></button>',
        '<button onclick="edit_activity(' . $row['id'] . ', \'' . $row['description'] . '\');" class="btn btn-primary btn-sm" title="Editar cadastro"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_activity(' . $row['id'] . ', \'' . $row['description'] . '\');" class="btn btn-danger btn-sm" title="Excluir cadastro"><i class="fa fa-trash"></i></button>'
    ];
}

$fmt = new IntlDateFormatter(
    'pt_BR',
    IntlDateFormatter::FULL,
    IntlDateFormatter::NONE,
    'America/Sao_Paulo',
    IntlDateFormatter::GREGORIAN
);
$fmt2 = new IntlDateFormatter(
    'pt_BR',
    IntlDateFormatter::FULL,
    IntlDateFormatter::NONE,
    'America/Sao_Paulo',
    IntlDateFormatter::GREGORIAN,
    "EE, dd/MM/y"
);

$weekdays = [
    'Domingo',
    'Segunda-feira',
    'Terça-feira',
    'Quarta-feira',
    'Quinta-feira',
    'Sexta-feira',
    'Sábado',
];
?>

<style>

    @media only screen and (max-width: 575px) {
        .container h4 {
            font-size: 1.12rem;
        }
    }

    @media only screen and (min-width: 576px) {
        .divider {
            border-right: var(--bs-border-width) var(--bs-border-style) var(--bs-border-color) !important;
            --bs-border-opacity: 1;
            border-color: rgba(var(--bs-primary-rgb), var(--bs-border-opacity)) !important
        }
    }

</style>

<audio id="background_music">
    <source src="<?= BASE_URL . 'media/AgendaDiaADia.mp3' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<div class="container">
    <div class="row mt-4 mb-1">
        <div class="col">
            <h4 class="color-theme fw-bold"><?= $patient['name'] ?></h4>
        </div>
        <div class="col-auto">
            <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                    onclick="executarAudio();">
                <i class="fa fa-volume-up text-white"></i></button>
            <a href="<?= APP_CUIDADOR_URL ?>index.php" class="btn btn-sm btn-primary">
                <i class="fa fa-arrow-left"></i> Acompanhados
            </a>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col form-inline">
            <label class="d-none d-md-inline-block">Data:&emsp;</label>
            <span class="d-none d-md-inline-block"><?= $fmt->format($serviceTimestamp) ?></span>
            <span class="d-inline-block d-md-none"><?= $fmt2->format($serviceTimestamp) ?></span>
        </div>
        <div class="col-auto d-inline-flex">
            <!--<button type="button" class="btn btn-sm mx-1 btn-outline-primary d-flex align-items-center"
                    onclick="edit_agenda()">
                <i class="fa fa-plus"></i>&nbsp;Dia
            </button>-->
            <button type="button" class="btn btn-sm mx-1 btn-outline-primary d-flex align-items-center"
                    onclick="load_agenda()">Agenda
            </button>
            <button type="button" class="btn btn-sm ml-1 btn-outline-primary d-flex align-items-center"
                    onclick="add_activity()">
                <i class="fa fa-plus"></i>&nbsp;Nova atividade
            </button>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col justify-content-end d-inline-flex">
            <!--            <button type="button" class="btn btn-sm ml-1 btn-outline-primary d-flex align-items-center"-->
            <!--                    onclick="load_agenda()">-->
            <!--                Carregar Agenda-->
            <!--            </button>-->
            <button type="button" class="btn btn-sm ml-1 btn-outline-primary d-flex align-items-center"
                    onclick="load_activities()">
                Carregar atividades
            </button>
        </div>
    </div>
    <hr style="border: 1px solid <?= '#' . $color_front_end ?>;">
    <div class="row justify-content-between">
        <div class="col divider">
            <button type="button" class="btn btn-sm btn-link shadow-none" style="width: 45px;" data-bs-toggle="modal"
                    data-bs-target="#modal_useful_phones"<?= empty($usefulPhones) ? ' disable' : '' ?>>
                <img src="<?= BASE_URL ?>images/IconeTelefone.png" alt="">
            </button>
            <button type="button" class="btn btn-sm btn-link shadow-none" style="width: 45px;" data-bs-toggle="modal"
                    data-bs-target="#modal_medicines"<?= empty($medicines) ? ' disable' : '' ?>>
                <img src="<?= BASE_URL ?>images/IconeMedicamentos.png" alt="">
            </button>
            <button type="button" class="btn btn-sm btn-link shadow-none" style="width: 45px;" data-bs-toggle="modal"
                    data-bs-target="#modal_foods"<?= empty($foods) ? ' disable' : '' ?>>
                <img src="<?= BASE_URL ?>images/IconeAlimentacao.png" alt="">
            </button>
            <button type="button" class="btn btn-sm btn-link shadow-none" style="width: 45px;" data-bs-toggle="modal"
                    data-bs-target="#modal_medical_diets"<?= empty($medicalDiets) ? ' disable' : '' ?>>
                <img src="<?= BASE_URL ?>images/IconeDieta.png" alt="">
            </button>
            <button type="button" class="btn btn-sm btn-link shadow-none" style="width: 45px;" data-bs-toggle="modal"
                    data-bs-target="#modal_special_care"<?= empty($specialCares) ? ' disable' : '' ?>>
                <img src="<?= BASE_URL ?>images/IconeCuidadosEspeciais.png" alt="">
            </button>
        </div>
        <div class="col-auto col-md text-end">
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" type="checkbox" id="toggle_vis_actions" value="3">
                <label class="form-check-label" for="toggle_vis_actions">
                    <span class="badge rounded text-bg-primary"><i class="fa fa-pencil"></i></span>
                    <span class="badge rounded text-bg-danger"><i class="fa fa-trash"></i></span>
                </label>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table id="table_atividades" class="table table-sm w-100">
            <thead>
            <tr class="bg-theme">
                <th scope="col">Hora</th>
                <th scope="col">Atividade</th>
                <th scope="col"></th>
                <th scope="col">Ações</th>
            </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<div id="modal_agenda2" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Carregar dia da semana</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_agenda2" class="form" action="#" method="post" autocomplete="off">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                    <div class="row">
                        <div class="col-12">
                            <label for="service_date2">Data de atendimento</label>
                            <input id="service_date2" name="service_date" type="text"
                                   class="form-control flatpickr text-center">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btn_save_agenda2" onclick="save_agenda2();">
                    Carregar
                </button>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal_agenda" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Editar agenda</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_agenda" class="form" action="#" method="post" autocomplete="off">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                    <div class="row">
                        <div class="col-12">
                            <label for="service_date">Data de atendimento</label>
                            <input name="service_date" id="service_date" type="text"
                                   class="form-control flatpickr text-center">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="import_work_plans"
                                       id="import_work_plans" value="1" checked>
                                <label class="form-check-label" for="import_work_plans">
                                    Carregar plano de trabalho e salvar
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="import_work_plans"
                                       id="not_import_work_plans" value="0">
                                <label class="form-check-label" for="not_import_work_plans">
                                    Carregar plano de trabalho vazio
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btn_save_agenda" onclick="save_agenda();">
                    Salvar
                </button>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal_useful_phones" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Telefones úteis</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_useful_phones" class="form" action="#" method="post" autocomplete="off">
                    <?php foreach ($usefulPhones as $k => $usefulPhone): ?>
                        <?php if ($k > 0): ?>
                            <hr class="bg-theme">
                        <?php endif; ?>
                        <div class="row">
                            <div class="col-12">
                                <label for="useful_phone_contact_name_<?= $k ?>"
                                       class="text-primary fw-bold">Contato <?= $k + 1 ?></label>
                                <input name="contact_name" id="useful_phone_contact_name_<?= $k ?>" type="text"
                                       class="form-control" value="<?= $usefulPhone['contact_name'] ?>" readonly>
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-12">
                                <label for="useful_phone_type_<?= $k ?>">Tipo</label>
                                <input name="type" id="useful_phone_type_<?= $k ?>" type="text" class="form-control"
                                       value="<?= $usefulPhone['type'] ?>" readonly>
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-12">
                                <label for="useful_phone_cellphone_<?= $k ?>">Celular</label>
                                <input name="cellphone" id="useful_phone_cellphone_<?= $k ?>" type="text"
                                       class="form-control" value="<?= $usefulPhone['cellphone'] ?>" readonly>
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-12">
                                <label for="useful_phone_phone_<?= $k ?>">Fixo</label>
                                <input name="phone" id="useful_phone_phone_<?= $k ?>" type="text" class="form-control"
                                       value="<?= $usefulPhone['phone'] ?>" readonly>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modal_medicines" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Medicamentos</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_medicines" class="form" action="#" method="post" autocomplete="off">
                    <div class="row">
                        <div class="col-12">
                            <label for="medicine_weekday">Dia</label>
                            <select name="weekday" id="medicine_weekday" class="form-select"
                                    onchange="filtrar_semanas(this)">
                                <option value="">Todos</option>
                                <?php foreach ($weekdays as $weekday): ?>
                                    <option value="<?= $weekday ?>"<?= $weekday === $weekdays[date('w', $serviceTimestamp)] ? ' selected' : '' ?>>
                                        <?= $weekday ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <hr style="border-width: 4px; color: <?= '#' . $color_front_end ?>; opacity: 1;">
                    <?php foreach ($medicines as $k => $medicine): ?>
                        <div class="medicine_weekday <?= lcfirst($medicine['weekday']) ?>">
                            <div class="row">
                                <div class="col-12">
                                    <label for="medicine_name_<?= $k ?>">Medicamento</label>
                                    <textarea name="name" id="medicine_name_<?= $k ?>" rows="3" class="form-control"
                                              readonly><?= $medicine['name'] ?></textarea>
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="col-12">
                                    <label for="medicine_dosage_<?= $k ?>">Dosagem</label>
                                    <textarea name="dosage" id="medicine_dosage_<?= $k ?>" rows="3" class="form-control"
                                              readonly><?= $medicine['dosage'] ?></textarea>
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="col-12">
                                    <label for="medicine_time_<?= $k ?>">Horário</label>
                                    <input name="time" id="medicine_time_<?= $k ?>" type="text" class="form-control"
                                           value="<?= $medicine['time'] ?>" readonly>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                            <?php if ($k > 0): ?>
                                <hr style="border-width: 2px; color: <?= '#' . $color_front_end ?>; opacity: 1;">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modal_foods" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Alimentação</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_foods" class="form" action="#" method="post" autocomplete="off">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="food_permitted" class="text-primary fw-bold">Alimentos permitidos</label>
                            <textarea name="permitted" id="food_permitted" rows="8" class="form-control"
                                      readonly><?= $foods['permitted'] ?></textarea>
                            <span class="help-block text-danger"></span>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="food_not_permitted" class="text-primary fw-bold">Alimentos não
                                permitidos</label>
                            <textarea name="not_permitted" id="food_not_permitted" rows="8"
                                      class="form-control" readonly><?= $foods['not_permitted'] ?></textarea>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modal_medical_diets" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Dieta do dia</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_medical_diets" class="form" action="#" method="post" autocomplete="off">
                    <div class="row">
                        <div class="col-12">
                            <label for="medical_diet_weekday">Dia</label>
                            <select name="weekday" id="medical_diet_weekday" class="form-select"
                                    onchange="filtrar_dieta()">
                                <option value="">Todos</option>
                                <?php foreach ($weekdays as $weekday): ?>
                                    <option value="<?= $weekday ?>"<?= $weekday === $weekdays[date('w', $serviceTimestamp)] ? ' selected' : '' ?>>
                                        <?= $weekday ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label for="medical_diet_name">Refeição</label>
                            <select name="name" id="medical_diet_name" class="form-select"
                                    onchange="filtrar_dieta()">
                                <option value="">Todas</option>
                                <option value="Café da manhã">Café da manhã</option>
                                <option value="Lanche">Lanche</option>
                                <option value="Almoço">Almoço</option>
                                <option value="Lanche da tarde">Lanche da tarde</option>
                                <option value="Jantar">Jantar</option>
                                <option value="Ceia">Ceia</option>
                            </select>
                        </div>
                    </div>
                    <hr style="border-width: 4px; color: <?= '#' . $color_front_end ?>; opacity: 1;">
                    <?php foreach ($medicalDiets as $k => $medicalDiet): ?>
                        <div class="medical_diet_filter <?= lcfirst($medicalDiet['weekday']) ?> <?= lcfirst(str_replace(' ', '_', $medicalDiet['name'])) ?>">
                            <div class="row">
                                <div class="col-12">
                                    <label for="medical_diet_specifications_<?= $k ?>">Dieta</label>
                                    <textarea name="specifications" id="medical_diet_specifications_<?= $k ?>" rows="8"
                                              class="form-control"
                                              readonly><?= $medicalDiet['specifications'] ?></textarea>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                            <?php if ($k > 0): ?>
                                <hr style="border-width: 2px; color: <?= '#' . $color_front_end ?>; opacity: 1;">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modal_special_care" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Cuidados especiais</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_special_care" class="form" action="#" method="post" autocomplete="off">
                    <?php foreach ($specialCares as $k => $specialCare): ?>
                        <div class="row">
                            <div class="col-12">
                                <label for="special_care_description_<?= $k ?>" class="text-primary fw-bold">Fazer
                                    isso</label>
                                <textarea name="description" id="special_care_description_<?= $k ?>" rows="8"
                                          class="form-control" readonly><?= $specialCare['description'] ?></textarea>
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-12">
                                <label for="special_care_orientation_<?= $k ?>" class="text-primary fw-bold">Se
                                    acontecer isso</label>
                                <textarea name="orientation" id="special_care_orientation_<?= $k ?>" rows="8"
                                          class="form-control" readonly><?= $specialCare['orientation'] ?></textarea>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <?php if ($k > 0): ?>
                            <hr style="border-width: 2px; color: <?= '#' . $color_front_end ?>; opacity: 1;">
                        <?php endif; ?>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modal_details" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header pb-0">
                <h4 class="color-theme fw-bolder">Orientações e detalhes da atividade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <form id="form_details" class="form" action="#" method="post" autocomplete="off">
                    <div class="row">
                        <div class="col-12">
                            <label for="details"></label>
                            <textarea id="details" name="details" class="form-control" rows="5" readonly></textarea>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal_occurrence" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <form id="form_occurrence" class="form" action="#" method="post" autocomplete="off">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="id" value="">
                    <div class="row mb-4">
                        <label class="text-center mb-3">Alguma ocorrência na atividade?</label>
                        <div class="col text-center">
                            <input type="radio" class="btn-check btn_save_occurrence" name="has_occurrence"
                                   id="has_occurrence" autocomplete="off" value="0" onchange="save_occurrence();">
                            <label class="btn btn-success" for="has_occurrence">Não</label>
                        </div>
                        <div class="col text-center">
                            <input type="radio" class="btn-check btn_save_occurrence" name="has_occurrence"
                                   id="not_has_occurrence" autocomplete="off" value="1" onchange="edit_occurrence();">
                            <label class="btn btn-warning" for="not_has_occurrence">Sim</label>
                        </div>
                    </div>
                    <div class="row occurrence">
                        <div class="col text-center">
                            <label for="occurrence2">Tipo de ocorrência</label>
                            <select name="occurrence" id="occurrence2" class="form-select">
                                <option value="Média">Ocorrência média</option>
                                <option value="Grave">Ocorrência grave</option>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="row occurrence">
                        <div class="col text-center">
                            <label for="occurrence_details2">Detalhes da ocorrência</label>
                            <textarea id="occurrence_details2" name="occurrence_details" class="form-control"
                                      rows="3"></textarea>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer text-center occurrence">
                <button type="button" class="btn btn-success" id="btn_save_occurrence" onclick="save_occurrence();">
                    Salvar ocorrência
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal_activity" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Adicionar atividade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_activity" class="form" action="#" method="post" autocomplete="off">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="service_date_id" id="service_date_id" value="<?= $serviceDateId ?>">
                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                    <input type="hidden" name="service_date" value="<?= date('Y-m-d', $serviceTimestamp) ?>">
                    <div class="row">
                        <div class="col-auto">
                            <label for="time">Hora de início</label>
                            <input name="time" id="time" type="text" class="form-control time">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label for="description">Atividade</label>
                            <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label for="details">Detalhes da atividade</label>
                            <textarea id="details" name="details" class="form-control" rows="3"></textarea>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-auto">
                            <label for="occurrence">Ocorrência</label>
                            <select name="occurrence" id="occurrence" class="form-select">
                                <option value="">selecione...</option>
                                <option value="Nenhuma">Sem ocorrência</option>
                                <option value="Média">Ocorrência média</option>
                                <option value="Grave">Ocorrência grave</option>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label for="occurrence_details">Detalhes da ocorrência</label>
                            <textarea id="occurrence_details" name="occurrence_details" class="form-control"
                                      rows="3"></textarea>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btn_save_activity" onclick="save_activity();">
                    Salvar
                </button>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>

<?php include('scripts_js.php'); ?>

<script>

    $(".flatpickr").flatpickr({
        defaultDate: '<?= date('Y-m-d', $serviceTimestamp) ?>',
        altFormat: 'd/m/Y',
        dateFormat: 'Y-m-d',
        altInput: true,
        // static: true,
        locale: 'pt'
    });

    $('.time').inputmask({
        regex: '([0-1][0-9]|[2][0-3]):[0-5][0-9]',
        inputFormat: 'HH:mm',
        outputFormat: 'HH:mm:ss',
        placeholder: 'hh:mm'
    });

    $(document).ready(function () {
        $('input.toggle-vis').on('change', function () {
            const values = $(this).val().split(',');
            values.forEach(value => {
                let column = table_atividades.column(value);
                column.visible(!column.visible());
            });
        });

        const modalMedicine = document.getElementById('modal_medicines')
        modalMedicine.addEventListener('show.bs.modal', event => {
            $('#form_medicines')[0].reset();
            $('#medicine_weekday').trigger('change');
        });

        const modalMedicalDiet = document.getElementById('modal_medical_diets')
        modalMedicalDiet.addEventListener('show.bs.modal', event => {
            $('#form_medical_diets')[0].reset();
            $('#medical_diet_weekday').trigger('change');
        });

        const modalSpecialCare = document.getElementById('modal_special_care')
        modalSpecialCare.addEventListener('show.bs.modal', event => {
            $('#form_special_care textarea').each(function () {
                const height = $(this).css('height');
                const iScrollHeight = $(this).prop('scrollHeight');
                $(this).css('height', iScrollHeight);
            });
        });
    });

    function filtrar_semanas(elem) {
        if (elem.value === '') {
            $('.' + elem.id).css('display', 'block');
        } else {
            $('.' + elem.id).css('display', 'none');
            $('.' + elem.value.toLowerCase()).css('display', 'block');
        }
    }

    function filtrar_dieta() {
        let diaDaSemana = document.getElementById('medical_diet_weekday');
        let refeicao = document.getElementById('medical_diet_name');
        let classNames = [];
        if (diaDaSemana.value !== '') {
            classNames.push('.' + diaDaSemana.value.toLowerCase());
        }
        if (refeicao.value !== '') {
            classNames.push('.' + refeicao.value.toLowerCase().replaceAll(' ', '_'));
        }
        if (diaDaSemana.value === '' && refeicao.value === '') {
            $('.medical_diet_filter').css('display', 'block');
        } else if (classNames) {
            $('.medical_diet_filter').css('display', 'none');
            $(classNames.join('')).css('display', 'block');
        }
    }


    function executarAudio() {
        const background_music = document.getElementById('background_music');
        if (background_music !== null) {
            if (!background_music.paused) {
                background_music.pause();
                $('.btnAudio i').removeClass('fa-volume-off').addClass('fa-volume-up');
            } else {
                background_music.play();
                $('.btnAudio i').removeClass('fa-volume-up').addClass('fa-volume-off');
            }
        }
    }

    const table_atividades = $('#table_atividades').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: -1,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($activities) ?>,
        columnDefs: [
            {
                className: 'text-center',
                targets: 0
            },
            {
                width: '100%',
                targets: 1
            },
            {
                type: 'html',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: 2
            },
            {
                type: 'html',
                width: 'auto',
                className: 'text-center text-nowrap',
                visible: document.getElementById('toggle_vis_actions').checked,
                orderable: false,
                targets: -1
            }
        ]
    });


    function view_details(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/editActivity' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_details')[0].reset();
                clearErrors('#form_details');
            },
            success: function (json) {
                fillForm('#form_details', json);
                $('#modal_details').modal('show');
            },
            error: () => {
                alert('Atividade de "' + label + '"não encontrada.');
            }
        });
    }


    function check_occurrence(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/checkOccurrence' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_occurrence')[0].reset();
                clearErrors('#form_occurrence');
            },
            success: function (json) {
                fillForm('#form_occurrence', json);
                $('.occurrence').css('display', 'none');
                $('#modal_occurrence').modal('show');
            }
        });
    }


    function edit_occurrence() {
        $('.occurrence').css('display', 'block');
    }


    function save_occurrence() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/saveOccurrence' ?>',
            type: 'POST',
            data: $('#form_occurrence').serialize(),
            beforeSend: function () {
                $('.btn_save_occurrence').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    // alert(json.message);
                    $('#modal_occurrence').modal('hide');
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_occurrence [name="' + key + '"]';
                        if (key === 'patient_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('.btn_save_occurrence').prop('disabled', false);
            }
        });
    }


    function load_agenda() {
        $('#form_agenda2')[0].reset();
        clearErrors('#form_agenda2');
        $('#modal_agenda2').modal('show');
    }


    function load_activities() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/loadActivities' ?>',
            type: 'POST',
            data: {
                patient_id: '<?= $patientId ?>',
                service_date_id: '<?= $serviceDateId ?>',
                service_timestamp: '<?= $serviceTimestamp ?>'
            },
            beforeSend: function () {
                $('#btn_load_activities').prop('disabled', true);
            },
            success: function ({status, message}) {
                if (status) {
                    location.reload();
                } else {
                    alert(message);
                }
            },
            complete: function () {
                $('#btn_load_activities').prop('disabled', false);
            }
        });
    }


    function edit_agenda() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/editAgenda' ?>',
            type: 'GET',
            data: {patient_id: <?= $patientId ?>},
            beforeSend: () => {
                $('#form_agenda')[0].reset();
                clearErrors('#form_agenda');
            },
            success: function (json) {
                fillForm('#form_agenda', json);
                $('#modal_agenda').modal('show');
            }
        });
    }

    function save_agenda() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/saveAgenda' ?>',
            type: 'POST',
            data: $('#form_agenda').serialize(),
            beforeSend: function () {
                $('#btn_save_agenda').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_agenda').modal('hide');
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_agenda [name="' + key + '"]';
                        if (key === 'patient_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('#btn_save_agenda').prop('disabled', false);
            }
        });
    }

    function save_agenda2() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/saveAgenda2' ?>',
            type: 'POST',
            data: $('#form_agenda2').serialize(),
            beforeSend: function () {
                $('#btn_save_agenda2').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    $('#modal_agenda2').modal('hide');
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_agenda2 [name="' + key + '"]';
                        if (key === 'patient_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('#btn_save_agenda2').prop('disabled', false);
            }
        });
    }


    function show_useful_phones() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/showUsefulPhones' ?>',
            type: 'GET',
            data: {patient_id: '<?= $patientId ?>'},
            success: function (json) {
                fillForm('#form_useful_phones', json);
                $('#modal_useful_phones').modal('show');
            }
        });
    }


    function show_medicine() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/showMedicine' ?>',
            type: 'GET',
            data: {patient_id: '<?= $patientId ?>'},
            success: function (json) {
                fillForm('#form_medicine', json);
                $('#modal_medicine').modal('show');
            }
        });
    }


    function show_food() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/showFood' ?>',
            type: 'GET',
            data: {patient_id: '<?= $patientId ?>'},
            success: function (json) {
                fillForm('#form_food', json);
                $('#modal_food').modal('show');
            }
        });
    }


    function show_medical_diet() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/showMedicalDiet' ?>',
            type: 'GET',
            data: {patient_id: '<?= $patientId ?>'},
            success: function (json) {
                fillForm('#form_medical_diet', json);
                $('#modal_medical_diet').modal('show');
            }
        });
    }


    function show_special_care() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/showSpecialCare' ?>',
            type: 'GET',
            data: {patient_id: '<?= $patientId ?>'},
            success: function (json) {
                fillForm('#form_special_care', json);
                $('#modal_special_care').modal('show');
            }
        });
    }


    function add_activity() {
        $('#form_activity')[0].reset();
        clearErrors('#form_activity');
        $('#id').val('');
        $('#modal_activity .modal-header h4').text('Adicionar atividade');
        $('#modal_activity').modal('show');
    }

    function edit_activity(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/editActivity' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_activity')[0].reset();
                clearErrors('#form_activity');
            },
            success: function (json) {
                fillForm('#form_activity', json);
                $('#modal_activity .modal-header h4').text('Editar atividade');
                $('#modal_activity').modal('show');
            },
            error: () => {
                alert('Atividade de "' + label + '"não encontrada.');
            }
        });
    }

    function save_activity() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/saveActivity' ?>',
            type: 'POST',
            data: $('#form_activity').serialize(),
            beforeSend: function () {
                $('#btn_save_activity').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_activity').modal('hide');
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_activity [name="' + key + '"]';
                        if (key === 'patient_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('#btn_save_activity').prop('disabled', false);
            }
        });
    }

    function delete_activity(id, label) {
        if (confirm('Deseja realmente excluir a atividade "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Activity.php/deleteActivity' ?>',
                type: 'POST',
                data: {id: id},
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    }
                },
                error: () => {
                    alert('Não foi possível excluir a atividade "' + label + '"');
                }
            });
        }
    }

</script>

<?php include('footer.php'); ?>
