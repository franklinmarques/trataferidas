<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$tab = $_REQUEST['tab'] ?? '1';

$weekdaySearch = $_REQUEST['semana'] ?? '';

$menuLabels = [
        '1' => 'Atendimento inicial',
        '2' => 'Termos de consentimento',
        '3' => 'Atendimentos',
];

$statement = $pdo->prepare('SELECT * FROM tbl_patient_interventions WHERE id = ?');
$statement->execute([$_REQUEST['id'] ?? null]);
$intervention = $statement->fetch(PDO::FETCH_ASSOC);
$interventionNumber = $intervention['intervention_number'] ?? '';
$professionalId = $intervention['professional_id'] ?? '';

$statement = $pdo->prepare('SELECT * FROM tbl_patients WHERE id = ?');
$statement->execute([$intervention['patient_id'] ?? null]);
$patient = $statement->fetch(PDO::FETCH_ASSOC);
$patientId = $patient['id'] ?? '';
$name = $patient['name'] ?? '';
$age = $patient['age'] ?? '';
$genre = $patient['genre'] ?? '';
$street = $patient['street'] ?? '';
$number = $patient['number'] ?? '';
$neighborhood = $patient['neighborhood'] ?? '';
$cityId = $patient['city_id'] ?? '';
$stateId = $patient['state_id'] ?? '';
$zipCode = $patient['zip_code'] ?? '';
$phone = $patient['phone'] ?? '';

$isAdmin = ($_SESSION['user']['role'] ?? null) === 'Admin';
$statement = $pdo->prepare("SELECT id, name FROM tbl_user WHERE role = 'Professional' " .
        ($isAdmin ? '' : ' AND id=' . ($_SESSION['user']['id'] ?? "''")) . " ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$professionals = array_column($result, 'name', 'id');


$statement = $pdo->prepare('SELECT * FROM tbl_patient_anamnesis WHERE patient_id = ?');
$statement->execute([$_REQUEST['id'] ?? null]);
$anamnesis = $statement->fetch(PDO::FETCH_ASSOC);
$anamnesisId = $anamnesis['patient_id'] ?? $_REQUEST['id'] ?? '';
//$interventionNumber = $anamnesis['patient_id'] ?? $interventionNumber;
//$professionalId = $anamnesis['patient_id'] ?? $professionalId;
$treatmentDate = strlen($anamnesis['treatment_date'] ?? '') ? date('d/m/Y', strtotime($anamnesis['treatment_date'])) : '';
$cid = $anamnesis['cid'] ?? '';
$startTime = $anamnesis['start_time'] ?? '';
$endTime = $anamnesis['end_time'] ?? '';
$bloodPressure = $anamnesis['blood_pressure'] ?? '';
$oxygenationRate = $anamnesis['oxygenation_rate'] ?? '';
$temperature = $anamnesis['temperature'] ?? '';
$heartRate = $anamnesis['heart_rate'] ?? '';
$bloodGlucose = $anamnesis['blood_glucose'] ?? '';
$reportOfAlcoholism = $anamnesis['report_of_alcoholism'] ?? '';
$reportOfHypertension = $anamnesis['report_of_hypertension'] ?? '';
$reportOfSmoking = $anamnesis['report_of_smoking'] ?? '';
$reportOfVascularDiseases = $anamnesis['report_of_vascular_diseases'] ?? '';
$reportOfDiabetes = $anamnesis['report_of_diabetes'] ?? '';
$reportOfOtherDiseases = $anamnesis['report_of_other_diseases'] ?? '';
$mobility = $anamnesis['mobility'] ?? '';
$dietaryAndWaterIntake = $anamnesis['dietary_and_water_intake'] ?? '';
$typeOfCause = $anamnesis['type_of_cause'] ?? '';
$borders = $anamnesis['borders'] ?? '';
$woundColor = $anamnesis['wound_color'] ?? '';
$odor = $anamnesis['odor'] ?? '';
$exudate = $anamnesis['exudate'] ?? '';
$amountOfExudate = $anamnesis['amount_of_exudate'] ?? '';
$skinAround = $anamnesis['skin_around'] ?? '';
$diagnosticHypothesis = $anamnesis['diagnostic_hypothesis'] ?? '';
$conduct = $anamnesis['conduct'] ?? '';


$result = [];
$tables = [
        'anamnesis_photos',
        'consent_terms',
        'treatments',
];

foreach ($tables as $table) {
    $statement = $pdo->prepare("SELECT a.* FROM tbl_patient_$table a 
                                   INNER JOIN tbl_patients b ON b.id = a.patient_id 
                                   WHERE b.id = ?");
    $statement->execute([$patientId]);
    $result[$table] = $statement->fetchAll(PDO::FETCH_ASSOC);
}

$anamnesisPhotos = [];
foreach ($result['anamnesis_photos'] as $row) {
    $anamnesisPhotos[] = [
            '<img src="' . BASE_URL . 'assets/uploads/' . $row['photo'] . '" alt="' . $row['photo'] . '">',
            $row['photo'],
            '<button onclick="show_anamnesis_photo(\'' . $row['photo'] . '\')" class="btn btn-primary btn-sm table_btn" title="Ver foto"><i class="fa fa-eye"></i></button>
             <button onclick="delete_anamnesis_photo(' . $row['id'] . ', \'' . $row['photo'] . '\')" class="btn btn-danger btn-sm table_btn" title="Excluir foto"><i class="fa fa-trash"></i></button>'
    ];
}

$consentTerms = [];
foreach ($result['consent_terms'] as $row) {
    $isPdf = str_contains($row['file'], '.pdf');
    $consentTerms[] = [
            $isPdf ? '<i class="fa fa-file-pdf-o"></i>' : '<img src="' . BASE_URL . 'assets/uploads/' . $row['file'] . '" alt="' . $row['file'] . '">',
            $row['file'],
            '<button onclick="show_consent_term(\'' . $row['file'] . '\', ' . $isPdf . ')" class="btn btn-primary btn-sm table_btn" title="Ver termo de consentimento"><i class="fa fa-eye"></i></button>
             <button onclick="delete_consent_term(' . $row['id'] . ', \'' . $row['file'] . '\')" class="btn btn-danger btn-sm table_btn" title="Excluir termo de consentimento"><i class="fa fa-trash"></i></button>'
    ];
}

$treatments = [];
foreach ($result['treatments'] as $k => $row) {
    $treatmentIndex = $k + 1;
    $treatments[] = [
            date('d/m/y', strtotime($row['treatment_date'])),
            $row['activities_carried_out'],
            '<button onclick="edit_treatment(' . $row['id'] . ', \'' . $treatmentIndex . '\')" class="btn btn-primary btn-sm" title="Editar tratamento"><i class="fa fa-pencil"></i></button>
             <button onclick="delete_treatment(' . $row['id'] . ', \'' . $treatmentIndex . '\')" class="btn btn-danger btn-sm" title="Excluir tratamento"><i class="fa fa-trash"></i></button>
             <button onclick="manage_treatment_photos(' . $row['id'] . ')" class="btn btn-primary btn-sm" title="Gerenciar fotos de tratamento"><i class="fa fa-photo"></i></button>'
    ];
}

?>

<style>

    a.list-group-item.active {
        background-color: <?= '#' . $color_front_end ?>;
    }

    @media only screen and (max-width: 575px) {
        a.list-group-item {
            padding: .5rem;
        }

        h4.patient_name {
            font-size: 1.25rem !important;
        }
    }

    .table_btn {
        padding: var(--bs-btn-padding-y) 1rem;
    }

</style>

<audio id="background_music">
    <source src="<?= BASE_URL . 'media/FichaDoAcompanhado.mp3' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<audio id="background_work_plan">
    <source src="<?= BASE_URL . 'media/PlanoDeTrabalho.mp3' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<audio id="background_activity">
    <source src="<?= BASE_URL . 'media/CadastroDeAtividade.mp3' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<div class="single-blog bg-area">
    <div class="container">
        <div class="row">
            <div class="col">
                <?php if ($patientId): ?>
                    <h4 class="patient_name color-theme fw-bold">
                        <span class="d-none d-md-inline">Prontuário de </span><?= $name ?>
                    </h4>
                <?php else: ?>
                    <h4 class="patient_name color-theme fw-bold">
                        Prontuário<span class="d-none d-md-inline"> de paciente</span>
                    </h4>
                <?php endif; ?>
            </div>
            <div class="col-auto align-self-end text-end mb-2">
                <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                        onclick="executarAudio();">
                    <i class="fa fa-volume-up text-white"></i></button>
                <a href="<?= APP_CUIDADOR_URL . 'intervencoes.php/?id=' . $patientId ?>" class="btn btn-sm btn-primary">
                    <i class="fa fa-arrow-left"></i> Intervenções
                </a>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-12 col-sm-3">
                <div class="single-cv">
                    <div class="d-block d-md-none">
                        <div class="row row-cols-2 justify-content-around" style="font-size: 1.5rem;">
                            <a id="btn_collapse_1" href="#list-tab" data-bs-toggle="collapse" role="button"
                               aria-expanded="false"
                               aria-controls="list-tab"><i class="fa fa-caret-down"></i></a>
                            <a id="btn_collapse_2" href="#list-tab" data-bs-toggle="collapse" role="button"
                               aria-expanded="false"
                               aria-controls="list-tab"><i class="fa fa-caret-up"></i></a>
                        </div>
                    </div>
                    <div class="list-group collapse show list-group-flush" id="list-tab" role="tablist">
                        <?php foreach ($menuLabels as $i => $label): ?>
                            <a id="id_tab_<?= $i ?>" role="tab" aria-controls="tab_<?= $i ?>"
                               class="list-group-item list-group-item-action<?= $tab == $i ? ' active' : '' ?>"
                               href="#tab_<?= $i ?>" data-bs-toggle="list">
                                <?= $i ?>. <?= $label ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <br>
            </div>
            <div class="col-12 col-sm-9">
                <div class="card">
                    <div class="card-body">

                        <div class="tab-content">

                            <div class="tab-pane<?= $tab === '1' ? ' active show' : '' ?>" id="tab_1" role="tabpanel"
                                 aria-labelledby="id_tab_1" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['1'] ?></h4>
                                    </div>
                                    <div class="col-auto form-group">
                                        <button class="btn btn-success btn_save_anamnesis" type="button"
                                                onclick="save_anamnesis();">
                                            Salvar
                                        </button>
                                    </div>
                                </div>
                                <hr>
                                <form action="#" id="form_anamnesis" class="form-horizontal" autocomplete="off">
                                    <?php $csrf->echoInputField(); ?>
                                    <input type="hidden" name="patient_id" value="<?= $anamnesisId ?>">
                                    <div class="row">
                                        <div class="col-12 col-md mb-3">
                                            <label for="form1_intervention_id">Intervenção</label>
                                            <input type="text" id="form1_intervention_id"
                                                   class="form-control" name="intervention_id"
                                                   value="<?= $interventionNumber ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md mb-3">
                                            <label for="form1_professional_id">Profissional</label>
                                            <select name="professional_id" id="form1_professional_id"
                                                    class="form-select">
                                                <?php if ($isAdmin): ?>
                                                    <option value=""<?= strlen($professionalId) > 0 ? '' : ' selected' ?>>
                                                        Selecione
                                                    </option>
                                                <?php endif; ?>
                                                <?php foreach ($professionals as $profId => $profName): ?>
                                                    <option value="<?= $profId ?>"<?= $professionalId == $profId ? ' selected' : '' ?>><?= $profName ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md mb-3">
                                            <label for="form1_treatment_date">Data</label>
                                            <input type="text" id="form1_treatment_date"
                                                   class="form-control text-center flatpickr date"
                                                   name="treatment_date" value="<?= $treatmentDate ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md mb-3">
                                            <label for="form1_cid">CID</label>
                                            <input type="text" id="form1_cid" class="form-control"
                                                   name="cid" value="<?= $cid ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md mb-3">
                                            <label for="form1_start_time">Hora início</label>
                                            <input type="text" id="form1_start_time"
                                                   class="form-control text-center flatpickr short_time"
                                                   name="start_time" value="<?= $startTime ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md mb-3">
                                            <label for="form1_end_time">Hora término</label>
                                            <input type="text" id="form1_end_time"
                                                   class="form-control text-center flatpickr short_time"
                                                   name="end_time" value="<?= $endTime ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <fieldset class="form-group">
                                        <legend class="border-3">Sinais vitais</legend>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <label for="form1_blood_pressure">PA</label>
                                                <input type="text" id="form1_blood_pressure" class="form-control"
                                                       name="blood_pressure" value="<?= $bloodPressure ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md mb-3">
                                                <label for="form1_oxygenation_rate">Sp02</label>
                                                <input type="text" id="form1_oxygenation_rate" class="form-control"
                                                       name="oxygenation_rate" value="<?= $oxygenationRate ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md mb-3">
                                                <label for="form1_temperature">T</label>
                                                <input type="text" id="form1_temperature" class="form-control"
                                                       name="temperature" value="<?= $temperature ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md mb-3">
                                                <label for="form1_heart_rate">FC</label>
                                                <input type="text" id="form1_heart_rate" class="form-control"
                                                       name="heart_rate" value="<?= $heartRate ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md mb-3">
                                                <label for="form1_blood_glucose">Glicemia</label>
                                                <input type="text" id="form1_blood_glucose" class="form-control"
                                                       name="blood_glucose" value="<?= $bloodGlucose ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <legend class="border-3">Doenças e antecedentes</legend>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                           name="report_of_alcoholism"
                                                           id="form1_report_of_alcoholism"<?= $reportOfAlcoholism ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_report_of_alcoholism">
                                                        Alcoolismo
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                           name="report_of_hypertension"
                                                           id="form1_report_of_hypertension"<?= $reportOfHypertension ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_report_of_hypertension">
                                                        Hipertensão
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                           name="report_of_smoking"
                                                           id="form1_report_of_smoking"<?= $reportOfSmoking ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_report_of_smoking">
                                                        Tabagismo
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                           name="report_of_vascular_diseases"
                                                           id="form1_report_of_vascular_diseases"<?= $reportOfVascularDiseases ? ' checked' : '' ?>>
                                                    <label class="form-check-label"
                                                           for="form1_report_of_vascular_diseases">
                                                        Doenças vasculares
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                           name="report_of_diabetes"
                                                           id="form1_report_of_diabetes"<?= $reportOfDiabetes ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_report_of_diabetes">
                                                        Diabetes
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                           name="report_of_other_diseases"
                                                           id="form1_report_of_other_diseases"<?= $reportOfOtherDiseases ? ' checked' : '' ?>>
                                                    <label class="form-check-label"
                                                           for="form1_report_of_other_diseases">
                                                        Outras
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <legend class="border-3">Mobilidade</legend>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="mobility"
                                                           id="form1_mobility1"
                                                           value="Acamado"<?= $mobility === 'Acamado' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_mobility1">
                                                        Acamado
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="mobility"
                                                           id="form1_mobility2"
                                                           value="Deambula c/ auxílio"<?= $mobility === 'Deambula c/ auxílio' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_mobility2">
                                                        Deambula c/ auxílio
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="mobility"
                                                           id="form1_mobility3"
                                                           value="Deambula s/ auxílio"<?= $mobility === 'Deambula s/ auxílio' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_mobility3">
                                                        Deambula s/ auxílio
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <legend class="border-3">Ingestão dietética e hídrica</legend>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="dietary_and_water_intake"
                                                           id="form1_dietary_and_water_intake1"
                                                           value="Pobre"<?= $dietaryAndWaterIntake === 'Pobre' ? ' checked' : '' ?>>
                                                    <label class="form-check-label"
                                                           for="form1_dietary_and_water_intake1">
                                                        Pobre
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="dietary_and_water_intake"
                                                           id="form1_dietary_and_water_intake2"
                                                           value="Boa"<?= $dietaryAndWaterIntake === 'Boa' ? ' checked' : '' ?>>
                                                    <label class="form-check-label"
                                                           for="form1_dietary_and_water_intake2">
                                                        Boa
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="dietary_and_water_intake"
                                                           id="form1_dietary_and_water_intake3"
                                                           value="Excelente"<?= $dietaryAndWaterIntake === 'Excelente' ? ' checked' : '' ?>>
                                                    <label class="form-check-label"
                                                           for="form1_dietary_and_water_intake3">
                                                        Excelente
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <legend class="border-3">Tipo de causa</legend>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="type_of_cause"
                                                           id="form1_type_of_cause1"
                                                           value="Incisão cirúrgica"<?= $typeOfCause === 'Incisão cirúrgica' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_type_of_cause1">
                                                        Incisão cirúrgica
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="type_of_cause"
                                                           id="form1_type_of_cause2"
                                                           value="Abrasão"<?= $typeOfCause === 'Abrasão' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_type_of_cause2">
                                                        Abrasão
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="type_of_cause"
                                                           id="form1_type_of_cause3"
                                                           value="Laceração"<?= $typeOfCause === 'Laceração' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_type_of_cause3">
                                                        Laceração
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="type_of_cause"
                                                           id="form1_type_of_cause4"
                                                           value="Queimadura"<?= $typeOfCause === 'Queimadura' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_type_of_cause4">
                                                        Queimadura
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="type_of_cause"
                                                           id="form1_type_of_cause5"
                                                           value="Fixador externo"<?= $typeOfCause === 'Fixador externo' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_type_of_cause5">
                                                        Fixador externo
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="type_of_cause"
                                                           id="form1_type_of_cause6"
                                                           value="Úlcera de pressão"<?= $typeOfCause === 'Úlcera de pressão' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_type_of_cause6">
                                                        Úlcera de pressão
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="type_of_cause"
                                                           id="form1_type_of_cause7"
                                                           value="Úlcera neuropática"<?= $typeOfCause === 'Úlcera neuropática' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_type_of_cause7">
                                                        Úlcera neuropática
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="type_of_cause"
                                                           id="form1_type_of_cause8"
                                                           value="Úlcera arterial"<?= $typeOfCause === 'Úlcera arterial' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_type_of_cause8">
                                                        Úlcera arterial
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <legend class="border-3">Bordas</legend>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="borders"
                                                           id="form1_borders1"
                                                           value="Indefinidas"<?= $borders === 'Indefinidas' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_borders1">
                                                        Indefinidas
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="borders"
                                                           id="form1_borders2"
                                                           value="Definidas"<?= $borders === 'Definidas' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_borders2">
                                                        Definidas
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="borders"
                                                           id="form1_borders3"
                                                           value="Epíbole"<?= $borders === 'Epíbole' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_borders3">
                                                        Epíbole
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="borders"
                                                           id="form1_borders4"
                                                           value="Hiperqueratose"<?= $borders === 'Hiperqueratose' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_borders4">
                                                        Hiperqueratose
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="borders"
                                                           id="form1_borders5"
                                                           value="Crostas"<?= $borders === 'Crostas' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_borders5">
                                                        Crostas
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="borders"
                                                           id="form1_borders6"
                                                           value="Maceração"<?= $borders === 'Maceração' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_borders6">
                                                        Maceração
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <legend class="border-3">Descrição da ferida</legend>
                                        <h4>Cor da ferida</h4>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="wound_color"
                                                           id="form1_wound_color1"
                                                           value="Rósea"<?= $woundColor === 'Rósea' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_wound_color1">
                                                        Rósea
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="wound_color"
                                                           id="form1_wound_color2"
                                                           value="Amarela"<?= $woundColor === 'Amarela' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_wound_color2">
                                                        Amarela
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="wound_color"
                                                           id="form1_wound_color3"
                                                           value="Cinza"<?= $woundColor === 'Cinza' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_wound_color3">
                                                        Cinza
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="wound_color"
                                                           id="form1_wound_color4"
                                                           value="Preto/necrose"<?= $woundColor === 'Preto/necrose' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_wound_color4">
                                                        Preto/necrose
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="wound_color"
                                                           id="form1_wound_color5"
                                                           value="Vermelha"<?= $woundColor === 'Vermelha' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_wound_color5">
                                                        Vermelha
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <h4>Odor</h4>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="odor"
                                                           id="form1_odor1"
                                                           value="Discreto"<?= $odor === 'Discreto' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_odor1">
                                                        Discreto
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="odor"
                                                           id="form1_odor2"
                                                           value="Moderado"<?= $odor === 'Moderado' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_odor2">
                                                        Moderado
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="odor"
                                                           id="form1_odor3"
                                                           value="Forte"<?= $odor === 'Forte' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_odor3">
                                                        Forte
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <h4>Exsudato</h4>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="exudate"
                                                           id="form1_exudate1"
                                                           value="Seroso"<?= $exudate === 'Seroso' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_exudate1">
                                                        Seroso
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="exudate"
                                                           id="form1_exudate2"
                                                           value="Serosanguinolento"<?= $exudate === 'Serosanguinolento' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_exudate2">
                                                        Serosanguinolento
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="exudate"
                                                           id="form1_exudate3"
                                                           value="Purulento"<?= $exudate === 'Purulento' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_exudate3">
                                                        Purulento
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <legend class="border-3">Quantidade exsudato</legend>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="amount_of_exudate"
                                                           id="form1_amount_of_exudate1"
                                                           value="Nenhum"<?= $amountOfExudate === 'Nenhum' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_amount_of_exudate1">
                                                        Nenhum
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="amount_of_exudate"
                                                           id="form1_amount_of_exudate2"
                                                           value="Pouco"<?= $amountOfExudate === 'Pouco' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_amount_of_exudate2">
                                                        Pouco
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="amount_of_exudate"
                                                           id="form1_amount_of_exudate3"
                                                           value="Médio"<?= $amountOfExudate === 'Médio' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_amount_of_exudate3">
                                                        Médio
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                           name="amount_of_exudate"
                                                           id="form1_amount_of_exudate4"
                                                           value="Grande"<?= $amountOfExudate === 'Grande' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_amount_of_exudate4">
                                                        Grande
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <legend class="border-3">Pele ao redor</legend>
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="skin_around"
                                                           id="form1_skin_around1"
                                                           value="Normal"<?= $skinAround === 'Normal' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_skin_around1">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="skin_around"
                                                           id="form1_skin_around2"
                                                           value="Vermelha"<?= $skinAround === 'Vermelha' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_skin_around2">
                                                        Vermelha
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="skin_around"
                                                           id="form1_skin_around3"
                                                           value="Induração"<?= $skinAround === 'Induração' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_skin_around3">
                                                        Induração
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="skin_around"
                                                           id="form1_skin_around4"
                                                           value="Edema"<?= $skinAround === 'Edema' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_skin_around4">
                                                        Edema
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="skin_around"
                                                           id="form1_skin_around5"
                                                           value="Hematoma"<?= $skinAround === 'Hematoma' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_skin_around5">
                                                        Hematoma
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="skin_around"
                                                           id="form1_skin_around6"
                                                           value="Cianose"<?= $skinAround === 'Cianose' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_skin_around6">
                                                        Cianose
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="skin_around"
                                                           id="form1_skin_around7"
                                                           value="Bolha"<?= $skinAround === 'Bolha' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_skin_around7">
                                                        Bolha
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="skin_around"
                                                           id="form1_skin_around8"
                                                           value="Quente"<?= $skinAround === 'Quente' ? ' checked' : '' ?>>
                                                    <label class="form-check-label" for="form1_skin_around8">
                                                        Quente
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <div class="row">
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <label for="form1_diagnostic_hypothesis">Hipótese diagnóstica</label>
                                                <textarea name="diagnostic_hypothesis" id="form1_diagnostic_hypothesis"
                                                          class="form-control"
                                                          rows="3"><?= $diagnosticHypothesis ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <label for="form1_conduct">Conduta <span class="badge text-bg-secondary"
                                                                                         onclick="toggleSpeech(this, 'form1_conduct')"><i
                                                                class="fa fa-microphone"></i></span></label>
                                                <textarea name="conduct" id="form1_conduct" class="form-control"
                                                          rows="3"><?= $conduct ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col-auto form-group">
                                                <button class="btn btn-success btn_save_anamnesis" type="button"
                                                        onclick="save_anamnesis();">
                                                    Salvar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <hr>
                                <form action="#" id="form_anamnesis_photo" class="form-horizontal"
                                      enctype="multipart/form-data" autocomplete="off">
                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                    <div class="row align-items-center my-3">
                                        <?php if (is_mobile()): ?>
                                            <div class="col-12 col-md-auto form-group">
                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" type="radio" name="from_mobile"
                                                           id="form1_from_mobile_1" value="1" checked>
                                                    <label class="form-check-label" for="form1_from_mobile_1">
                                                        Carregar foto do celular
                                                    </label>
                                                </div>
                                                <div class="form-check mb-4">
                                                    <input class="form-check-input" type="radio" name="from_mobile"
                                                           id="form1_from_mobile_0" value="0">
                                                    <label class="form-check-label" for="form1_from_mobile_0">
                                                        Tirar foto durante o atendimento
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <div class="col-12 col-md form-group">
                                            <div class="input-group mb-3">
                                                <input name="photo" type="file" class="form-control" accept="image/*"
                                                       capture="environment" placeholder="Nova foto"
                                                       aria-label="Nova foto" aria-describedby="form1_photo_addon">
                                                <button class="btn btn-success" type="button" id="form1_photo_addon"
                                                        onclick="save_anamnesis_photo();">
                                                    <i class="fa fa-plus"></i><span class="d-none d-md-inline-block">&nbsp;Adicionar</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="table-responsive">
                                    <table id="table_anamnesis_photos" class="table table-striped table-sm"
                                           style="width: 100%;">
                                        <thead>
                                        <tr class="bg-theme">
                                            <th scope="col">Foto</th>
                                            <th scope="col">Nome</th>
                                            <th scope="col">Ação</th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div id="modal_anamnesis_photo" class="modal fade" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <img src="" alt="">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Fechar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '2' ? ' active show' : '' ?>" id="tab_2" role="tabpanel"
                                 aria-labelledby="id_tab_2" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['2'] ?></h4>
                                        <hr>
                                    </div>
                                </div>
                                <form action="#" id="form_consent_term" class="form-horizontal"
                                      enctype="multipart/form-data" autocomplete="off">
                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                    <div class="row align-items-center my-3">
                                        <?php if (is_mobile()): ?>
                                            <div class="col-12 col-md-auto form-group">
                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" type="radio" name="from_mobile"
                                                           id="form2_from_mobile_1" value="1" checked>
                                                    <label class="form-check-label" for="form2_from_mobile_1">
                                                        Carregar foto do celular
                                                    </label>
                                                </div>
                                                <div class="form-check mb-4">
                                                    <input class="form-check-input" type="radio" name="from_mobile"
                                                           id="form2_from_mobile_0" value="0">
                                                    <label class="form-check-label" for="form2_from_mobile_0">
                                                        Tirar foto durante o atendimento
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <div class="col-12 col-md form-group">
                                            <div class="input-group mb-3">
                                                <input name="file" type="file" class="form-control"
                                                       accept=".pdf,image/*" capture="environment"
                                                       placeholder="Novo arquivo" aria-label="Novo arquivo"
                                                       aria-describedby="form2_file_addon">
                                                <button class="btn btn-success" type="button" id="form2_file_addon"
                                                        onclick="save_consent_term();">
                                                    <i class="fa fa-plus"></i><span class="d-none d-md-inline-block">&nbsp;Adicionar</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="table-responsive">
                                    <table id="table_consent_terms" class="table table-striped table-sm"
                                           style="width: 100%;">
                                        <thead>
                                        <tr class="bg-theme">
                                            <th scope="col">Arquivo</th>
                                            <th scope="col">Nome</th>
                                            <th scope="col">Ação</th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div id="modal_consent_term" class="modal fade" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <iframe style="width: 100%; height: calc(100vh - 250px);" src=""
                                                        title=""></iframe>
                                                <img src="" alt="">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Fechar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '3' ? ' active show' : '' ?>" id="tab_3" role="tabpanel"
                                 aria-labelledby="id_tab_3" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['3'] ?></h4>
                                        <hr>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Atendimento"</span>
                                                </h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_treatment();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Atendimento</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="table_treatments" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">Data</th>
                                                    <th scope="col">Descrição atendimento</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_treatment" class="modal fade" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4>Adicionar atendimento</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_treatment" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12 col-md">
                                                            <label for="form3_treatment_date">Data</label>
                                                            <input name="treatment_date" id="form3_treatment_date"
                                                                   type="text"
                                                                   class="form-control text-center flatpickr date">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md">
                                                            <label for="form3_start_time">Hora início</label>
                                                            <input name="start_time" id="form3_start_time"
                                                                   type="text"
                                                                   class="form-control text-center flatpickr short_time">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md">
                                                            <label for="form3_end_time">Hora término</label>
                                                            <input name="end_time" id="form3_end_time"
                                                                   type="text"
                                                                   class="form-control text-center flatpickr short_time">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <h5>Sinais vitais</h5>
                                                    <div class="row">
                                                        <div class="col-12 col-md mb-3">
                                                            <label for="form3_blood_pressure">PA</label>
                                                            <input type="text" id="form3_blood_pressure"
                                                                   class="form-control" name="blood_pressure" value="">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md mb-3">
                                                            <label for="form3_oxygenation_rate">Sp02</label>
                                                            <input type="text" id="form3_oxygenation_rate"
                                                                   class="form-control" name="oxygenation_rate"
                                                                   value="">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md mb-3">
                                                            <label for="form3_temperature">T</label>
                                                            <input type="text" id="form3_temperature"
                                                                   class="form-control" name="temperature" value="">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md mb-3">
                                                            <label for="form3_heart_rate">FC</label>
                                                            <input type="text" id="form3_heart_rate"
                                                                   class="form-control" name="heart_rate" value="">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md mb-3">
                                                            <label for="form3_blood_glucose">Glicemia</label>
                                                            <input type="text" id="form3_blood_glucose"
                                                                   class="form-control" name="blood_glucose" value="">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form3_activities_carried_out">Atividades
                                                                realizadas <span class="badge text-bg-secondary"
                                                                                 onclick="toggleSpeech(this, 'form3_activities_carried_out')"><i
                                                                            class="fa fa-microphone"></i></span></label>
                                                            <textarea name="activities_carried_out"
                                                                      id="form3_activities_carried_out"
                                                                      class="form-control"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_treatment" onclick="save_treatment();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="modal_treatment_photos" class="modal fade" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <div class="row text-center">
                                                    <div class="col">
                                                        <img src="" alt="" class="img-thumbnail">
                                                    </div>
                                                </div>
                                                <hr>
                                                <form action="#" id="form_treatment_photo" class="form-horizontal"
                                                      enctype="multipart/form-data" autocomplete="off">
                                                    <input type="hidden" name="treatment_id" value="">
                                                    <div class="row align-items-center my-3">
                                                        <?php if (is_mobile()): ?>
                                                            <div class="col-12 col-md-auto form-group">
                                                                <div class="form-check mb-3">
                                                                    <input class="form-check-input" type="radio"
                                                                           name="from_mobile"
                                                                           id="form4_from_mobile_1" value="1" checked>
                                                                    <label class="form-check-label"
                                                                           for="form4_from_mobile_1">
                                                                        Carregar foto do celular
                                                                    </label>
                                                                </div>
                                                                <div class="form-check mb-4">
                                                                    <input class="form-check-input" type="radio"
                                                                           name="from_mobile"
                                                                           id="form4_from_mobile_0" value="0">
                                                                    <label class="form-check-label"
                                                                           for="form4_from_mobile_0">
                                                                        Tirar foto durante o atendimento
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class="col-12 col-md form-group">
                                                            <div class="input-group mb-3">
                                                                <input name="photo" type="file" class="form-control"
                                                                       accept="image/*" capture="environment"
                                                                       placeholder="Nova imagem"
                                                                       aria-label="Nova imagem"
                                                                       aria-describedby="form4_photo_addon">
                                                                <button class="btn btn-success" type="button"
                                                                        id="form4_photo_addon"
                                                                        onclick="save_treatment_photo();">
                                                                    <i class="fa fa-plus"></i><span
                                                                            class="d-none d-md-inline-block">&nbsp;Adicionar</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="table-responsive">
                                                    <table id="table_treatment_photos"
                                                           class="table table-striped table-sm" style="width: 100%;">
                                                        <thead>
                                                        <tr class="bg-theme">
                                                            <th scope="col">Nome</th>
                                                            <th scope="col">Ações</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Fechar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('scripts_js.php'); ?>

<script>

    $('#form11_start_time, #form11_end_time, .short_time').inputmask({'mask': '99:99', 'greedy': false});

    $(document).ready(function () {

        $('#toggle_vis_type, #toggle_vis_phone').prop('checked', window.innerWidth > 575);

        $('.table-responsive input.toggle-vis').on('change', function () {
            const values = $(this).val().split(',');
            const table_name = $(this).parents('.table-responsive').find('.table')[0].id;
            if (table_name === undefined) {
                return;
            }
            const table = eval(table_name);
            values.forEach(value => {
                let column = table.column(value);
                column.visible(!column.visible());
            });
        });
        $('.table-responsive select').on('change', function () {
            const column = $(this).data('column');
            const value = $(this).val();
            const table_name = $(this).parents('.table-responsive').find('.table')[0].id;
            if (table_name === undefined) {
                return;
            }
            const table = eval(table_name);
            table.columns(column).search(d => ['', d].includes(value)).draw();
        });
    });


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


    function executarAudioPlanoDeTrabalho() {
        const background_work_plan = document.getElementById('background_work_plan');
        if (background_work_plan !== null) {
            if (!background_work_plan.paused) {
                background_work_plan.pause();
                $('.btnAudioWorkPlan i').removeClass('fa-volume-off').addClass('fa-volume-up');
            } else {
                background_work_plan.play();
                $('.btnAudioWorkPlan i').removeClass('fa-volume-up').addClass('fa-volume-off');
            }
        }
    }


    function executarAudioAtividade() {
        const background_activity = document.getElementById('background_activity');
        if (background_activity !== null) {
            if (!background_activity.paused) {
                background_activity.pause();
                $('.btnAudioActivity i').removeClass('fa-volume-off').addClass('fa-volume-up');
            } else {
                background_activity.play();
                $('.btnAudioActivity i').removeClass('fa-volume-up').addClass('fa-volume-off');
            }
        }
    }


    function search_cities_personal_data() {
        let id = $('#form_patient [name="state_id"]').val();
        $.ajax({
            url: '<?= BASE_URL . 'User.php/searchCities' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: function () {
                $('#form_patient [name="state_id"], #form_patient [name="city_id"]').prop('disabled', true);
            },
            success: function (json) {
                $('#form_patient [name="city_id"]').html(json.cities);
            },
            complete: function () {
                $('#form_patient [name="state_id"], #form_patient [name="city_id"]').prop('disabled', false);
            }
        });
    }

    function save_anamnesis() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveAnamnesis' ?>',
            type: 'POST',
            data: $('#form_anamnesis').serialize(),
            beforeSend: function () {
                $('#form_anamnesis .form-group').removeClass('has-error');
                $('#form_anamnesis span.help-block').text('');
                $('.btn_save_anamnesis').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    location.href = '<?= APP_CUIDADOR_URL ?>tratamento.php?id=<?= $patientId ?>&tab=1';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_anamnesis [name="' + key + '"]';
                        if (key === 'user_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('.btn_save_anamnesis').prop('disabled', false);
            }
        });
    }


    $('#form_anamnesis_photo [name="from_mobile"]').on('change', function (elem) {
        if (elem.currentTarget.value === '1') {
            $('#form_anamnesis_photo [name="photo"]').attr('capture', 'environment');
        } else {
            $('#form_anamnesis_photo [name="photo"]').removeAttr('capture');
        }
    });

    const table_anamnesis_photos = $('#table_anamnesis_photos').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($anamnesisPhotos) ?>,
        order: [[1, 'asc']],
        columnDefs: [
            {
                orderable: false,
                targets: 0
            },
            {
                width: '100%',
                className: 'text-break',
                targets: 1
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });


    function save_anamnesis_photo() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveAnamnesisPhoto' ?>',
            type: 'POST',
            dataType: 'json',
            data: new FormData($('#form_anamnesis_photo')[0]),
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function () {
                $('#btn_save_anamnesis_photo').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    location.href = '<?= APP_CUIDADOR_URL ?>tratamento.php?id=<?= $patientId ?>&tab=1';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_anamnesis_photo [name="' + key + '"]';
                        if (key === 'user_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('#btn_save_anamnesis_photo').prop('disabled', false);
            }
        });
    }


    function show_anamnesis_photo(photo) {
        const src = '<?= BASE_URL ?>assets/uploads/' + photo;
        $('#modal_anamnesis_photo .modal-body img').prop({src: src, alt: photo});
        $('#modal_anamnesis_photo').modal('show');
    }


    function delete_anamnesis_photo(id, label) {
        if (confirm('Deseja realmente excluir a foto "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteAnamnesisPhoto' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>tratamento.php?id=<?= $patientId ?>&tab=1';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir a foto "' + label + '"');
                }
            });
        }
    }


    const table_consent_terms = $('#table_consent_terms').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($consentTerms) ?>,
        order: [[1, 'asc']],
        columnDefs: [
            {
                className: 'text-center',
                orderable: false,
                targets: 0
            },
            {
                width: '100%',
                className: 'text-break',
                targets: 1
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });


    function save_consent_term() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveConsentTerm' ?>',
            type: 'POST',
            dataType: 'json',
            data: new FormData($('#form_consent_term')[0]),
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function () {
                $('#btn_save_consent_term').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    location.href = '<?= APP_CUIDADOR_URL ?>tratamento.php?id=<?= $patientId ?>&tab=2';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_consent_term [name="' + key + '"]';
                        if (key === 'user_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('#btn_save_consent_term').prop('disabled', false);
            }
        });
    }


    function show_consent_term(file, isPdf) {
        const src = '<?= BASE_URL ?>assets/uploads/' + file;
        if (isPdf) {
            $('#modal_consent_term .modal-body img').prop({src: '', alt: ''}).hide();
            $('#modal_consent_term .modal-body iframe').prop({src: src, title: file}).show();
            $('#modal_consent_term .modal-dialog').addClass('modal-lg');
        } else {
            $('#modal_consent_term .modal-body iframe').prop({src: '', title: ''}).hide();
            $('#modal_consent_term .modal-body img').prop({src: src, alt: file}).show();
            $('#modal_consent_term .modal-dialog').removeClass('modal-lg');
        }
        $('#modal_consent_term').modal('show');
    }

    function delete_consent_term(id, label) {
        if (confirm('Deseja realmente excluir o termo de consentimento "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteConsentTerm' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>tratamento.php?id=<?= $patientId ?>&tab=2';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o termo de consentimento "' + label + '"');
                }
            });
        }
    }


    const table_treatments = $('#table_treatments').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($treatments) ?>,
        columnDefs: [
            {
                width: 'auto',
                className: 'text-center',
                targets: 0
            },
            {
                width: '100%',
                targets: 1
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_treatment() {
        $('#form_treatment')[0].reset();
        clearErrors('#form_treatment');
        $('#modal_treatment .modal-header h4').text('Adicionar atendimento');
        $('#modal_treatment').modal('show');
    }

    function edit_treatment(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editTreatment' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_treatment')[0].reset();
                clearErrors('#form_treatment');
            },
            success: function (json) {
                fillForm('#form_treatment', json);
                $('#modal_treatment .modal-header h4').text('Editar atendimento');
                $('#modal_treatment').modal('show');
            },
            error: () => {
                alert('Atendimento "' + label + '"não encontrados.');
            }
        });
    }

    function save_treatment() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveTreatment' ?>',
            type: 'POST',
            data: $('#form_treatment').serialize(),
            beforeSend: function () {
                $('#btn_save_treatment').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_treatment').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>tratamento.php?id=<?= $patientId ?>&tab=3';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_treatment [name="' + key + '"]';
                        if (key === 'user_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('#btn_save_treatment').prop('disabled', false);
            }
        });
    }

    function delete_treatment(id, label) {
        if (confirm('Deseja realmente excluir o atendimento "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteTreatment' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>tratamento.php?id=<?= $patientId ?>&tab=3';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o atendimento "' + label + '"');
                }
            });
        }
    }


    function save_treatment_photo() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveTreatmentPhoto' ?>',
            type: 'POST',
            dataType: 'json',
            data: new FormData($('#form_treatment_photo')[0]),
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function () {
                $('#btn_save_treatment_photo').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    manage_treatment_photos($('#form_treatment_photo [name="treatment_id"]').val())
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_treatment_photo [name="' + key + '"]';
                        if (key === 'user_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('#btn_save_treatment_photo').prop('disabled', false);
            }
        });
    }


    const table_treatment_photos = $('#table_treatment_photos').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: [],
        order: [[1, 'asc']],
        columnDefs: [
            {
                // width: '100px',
                className: 'text-break',
                targets: 0
            },
            {
                width: '10px',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });


    function manage_treatment_photos(treatment_id) {
        const src = '<?= BASE_URL ?>assets/uploads/no-photo.jpg';
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/getTreatmentPhotos' ?>',
            type: 'GET',
            data: {treatment_id: treatment_id},
            success: json => {
                $('#form_treatment_photo [name="treatment_id"]').val(treatment_id);
                table_treatment_photos.clear().rows.add(json.newDataSet).draw();
                $('#modal_treatment_photos .modal-body img.img-thumbnail').prop({src: src, alt: 'Sem imagem'}).show();
            }
        });
        $('#modal_treatment_photos').modal('show');
    }


    function show_treatment_photo(photo) {
        const src = '<?= BASE_URL ?>assets/uploads/' + photo;
        $('#modal_treatment_photos .modal-body img.img-thumbnail').prop({src: src, alt: photo}).show();
    }


    function delete_treatment_photo(id, label) {
        if (confirm('Deseja realmente excluir a foto "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteTreatmentPhoto' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>tratamento.php?id=<?= $patientId ?>&tab=3';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir a foto "' + label + '"');
                }
            });
        }
    }

</script>

<?php include('footer.php'); ?>
