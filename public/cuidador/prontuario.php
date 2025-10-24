<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$tab = $_GET['tab'] ?? '1';

$weekdaySearch = $_GET['semana'] ?? '';

if ($isAdmin = ($_SESSION['user']['role'] ?? null) === 'Admin') {
    $userId = $_REQUEST['cuidador_id'] ?? ($_SESSION['user']['id'] ?? '');
} else {
    $userId = ($_SESSION['user']['id'] ?? '');
}
$intervention = $_REQUEST['intervencao'] ?? null;


$menuLabels = [
        '1' => 'Dados do paciente',
        '2' => 'Telefones úteis',
        '3' => 'Antecedentes pessoais',
        '4' => 'Estado físico',
        '5' => 'Estado mental',
        '6' => 'Medicamentos',
        '7' => 'Alimentação',
        '8' => 'Restrições nutricionais',
        '9' => 'Cuidados especiais',
        '10' => 'Alergias',
//        '11' => 'Tratamento de feridas',
];

$statement = $pdo->prepare('SELECT * FROM tbl_patient_interventions WHERE id = ?');
$statement->execute([$_GET['id'] ?? null]);
$intervention = $statement->fetch(PDO::FETCH_ASSOC);
$interventionNumber = $intervention['intervention_number'] ?? '';
$professionalId = $intervention['professional_id'] ?? '';

$statement = $pdo->prepare('SELECT * FROM tbl_patients WHERE id = ?');
$statement->execute([$intervention['patient_id'] ?? null]);
$pacient = $statement->fetch(PDO::FETCH_ASSOC);
$patientId = $pacient['id'] ?? '';
$name = $pacient['name'] ?? '';
$status = $pacient['status'] ?? '';
$cpf = $pacient['cpf'] ?? '';
$birthDate = strlen($pacient['birth_date'] ?? '') ? date('d/m/Y', strtotime($pacient['birth_date'])) : '';
$age = $pacient['age'] ?? '';
$genre = $pacient['genre'] ?? '';
$street = $pacient['street'] ?? '';
$number = $pacient['number'] ?? '';
$complement = $pacient['complement'] ?? '';
$neighborhood = $pacient['neighborhood'] ?? '';
$cityId = $pacient['city_id'] ?? '';
$stateId = $pacient['state_id'] ?? '';
$zipCode = $pacient['zip_code'] ?? '';
$phone = $pacient['phone'] ?? '';


$statement = $pdo->prepare("SELECT id, name FROM tbl_user WHERE role = 'Professional' " .
        ($isAdmin ? '' : ' AND id=' . ($_SESSION['user']['id'] ?? "''")) . " ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$professionals = array_column($result, 'name', 'id');


$statement = $pdo->prepare('SELECT a.state_id, a.state_code
                                     FROM tbl_states a
                                     ORDER BY a.state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_code', 'state_id');


$statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                          FROM tbl_cities a
                                          INNER JOIN tbl_states b ON b.state_id = a.state_id
                                          LEFT JOIN tbl_states c ON c.state_id = b.state_id AND c.state_capital_id = a.city_id
                                          WHERE b.state_id=?
                                          ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$stateId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$cities = array_column($result, 'city_name', 'city_id');


$result = [];
$tables = [
        'useful_phones',
        'health_problems',
        'physical_states',
        'mental_states',
        'medicines',
        'foods',
        'medical_diets',
        'special_care',
        'work_plans',
        'allergies',
        'wound_treatments',
];
foreach ($tables as $table) {
    $statement = $pdo->prepare("SELECT a.* FROM tbl_patient_$table a 
                                   INNER JOIN tbl_patients b ON b.id = a.patient_id 
                                   WHERE b.id = ? AND b.user_id = ?");
    $statement->execute([$patientId, $userId]);
    $result[$table] = $statement->fetchAll(PDO::FETCH_ASSOC);
}

$usefulPhones = [];
foreach ($result['useful_phones'] as $row) {
    $usefulPhones[] = [
            $row['contact_name'],
            $row['type'],
            $row['phone'],
            $row['cellphone'],
            '<button onclick="edit_useful_phones(' . $row['id'] . ', \'' . $row['contact_name'] . '\')" class="btn btn-primary btn-sm" title="Editar telefones úteis"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_useful_phones(' . $row['id'] . ', \'' . $row['contact_name'] . '\')" class="btn btn-danger btn-sm" title="Excluir telefones úteis"><i class="fa fa-trash"></i></button>'
    ];
}

$healthProblems = [];
foreach ($result['health_problems'] as $row) {
    $healthProblems[] = [
            $row['description'],
            '<button onclick="edit_health_problem(' . $row['id'] . ', \'' . $row['description'] . '\')" class="btn btn-primary btn-sm" title="Editar problema de saúde"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_health_problem(' . $row['id'] . ', \'' . $row['description'] . '\')" class="btn btn-danger btn-sm" title="Excluir problema de saúde"><i class="fa fa-trash"></i></button>'
    ];
}


$physycalStates = [];
foreach ($result['physical_states'] as $row) {
    $physycalStates[] = [
            $row['description'],
            '<button onclick="edit_physical_state(' . $row['id'] . ', \'' . $row['description'] . '\')" class="btn btn-primary btn-sm" title="Editar estado físico"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_physical_state(' . $row['id'] . ', \'' . $row['description'] . '\')" class="btn btn-danger btn-sm" title="Excluir estado físico"><i class="fa fa-trash"></i></button>'
    ];
}


$mentalStates = [];
foreach ($result['mental_states'] as $row) {
    $mentalStates[] = [
            $row['description'],
            '<button onclick="edit_mental_state(' . $row['id'] . ', \'' . $row['description'] . '\')" class="btn btn-primary btn-sm" title="Editar estado mental"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_mental_state(' . $row['id'] . ', \'' . $row['description'] . '\')" class="btn btn-danger btn-sm" title="Excluir estado mental"><i class="fa fa-trash"></i></button>'
    ];
}


$medicines = [];
foreach ($result['medicines'] as $row) {
    $medicines[] = [
            $row['name'],
            $row['dosage'],
            $row['time'],
            $row['weekday'],
            '<button onclick="edit_medicine(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-primary btn-sm" title="Editar medicamento"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_medicine(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-danger btn-sm" title="Excluir medicamento"><i class="fa fa-trash"></i></button>'
    ];
}


$foods = [];
foreach ($result['foods'] as $row) {
    $foods[] = [
            $row['name'],
            $row['permitted'],
            $row['not_permitted'],
            '<button onclick="edit_food(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-primary btn-sm" title="Editar alimentação"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_food(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-danger btn-sm" title="Excluir alimentação"><i class="fa fa-trash"></i></button>'
    ];
}


$medicalDiets = [];
foreach ($result['medical_diets'] as $row) {
    $medicalDiets[] = [
            $row['name'],
            $row['weekday'],
            $row['specifications'],
            '<button onclick="edit_medical_diet(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-primary btn-sm" title="Editar dieta médica"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_medical_diet(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-danger btn-sm" title="Excluir dieta médica"><i class="fa fa-trash"></i></button>'
    ];
}


$specialCare = [];
foreach ($result['special_care'] as $row) {
    $specialCare[] = [
            $row['id'],
            $row['description'],
            $row['orientation'],
            '<button onclick="edit_special_care(' . $row['id'] . ')" class="btn btn-primary btn-sm" title="Editar cuidado especial"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_special_care(' . $row['id'] . ')" class="btn btn-danger btn-sm" title="Excluir cuidado especial"><i class="fa fa-trash"></i></button>'
    ];
}


$workPlans = [];
$abbrWeekdays = [
        'Domingo' => 'Dom',
        'Segunda-feira' => 'Seg',
        'Terça-feira' => 'Ter',
        'Quarta-feira' => 'Qua',
        'Quinta-feira' => 'Qui',
        'Sexta-feira' => 'Sex',
        'Sábado' => 'Sáb',
];
foreach ($result['work_plans'] as $row) {
    if ($weekdaySearch && $weekdaySearch !== $row['weekday']) {
        continue;
    }
    $workPlans[] = [
            $row['weekday'],
            $row['time'],
            $row['activities'],
            $row['details'],
            '<button onclick="edit_work_plan(' . $row['id'] . ', \'' . $row['weekday'] . '-' . $row['time'] . '\')" class="btn btn-primary btn-sm" title="Editar plano de trabalho"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_work_plan(' . $row['id'] . ', \'' . $row['weekday'] . '-' . $row['time'] . '\')" class="btn btn-danger btn-sm" title="Excluir plano de trabalho"><i class="fa fa-trash"></i></button>'
    ];
}

$workPlanDefaultActivities = [
        'Acordar',
        'Almoço',
        'Assistir TV',
        'Banho de sol',
        'Banho de sol',
        'Café da manhã',
        'Caminhada',
        'Ceia da noite',
        'Colocar para dormir',
        'Dar banho',
        'Dar remédios',
        'Fazer exercício',
        'Fisioterapia',
        'Jantar',
        'Lanche da manhã',
        'Lanche da tarde',
        'Levar ao médico',
        'Levar fazer exames',
        'Medir batimentos cardíaco',
        'Medir glicemia',
        'Medir pressão',
        'Medir taxa oxigenação',
        'Medir temperatura',
        'Mudar decúbito',
        'Trocar curativos',
        'Trocar fraldas',
];


$allergies = [];
foreach ($result['allergies'] as $k => $row) {
    $allergyIndex = $k + 1;
    $allergies[] = [
            $allergyIndex,
            $row['description'],
            '<button onclick="edit_allergy(' . $row['id'] . ', \'#' . $allergyIndex . '\')" class="btn btn-primary btn-sm" title="Editar alergia"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_allergy(' . $row['id'] . ', \'#' . $allergyIndex . '\')" class="btn btn-danger btn-sm" title="Excluir alergia"><i class="fa fa-trash"></i></button>'
    ];
}


$woundTreatments = [];
foreach ($result['wound_treatments'] as $row) {
    $woundTreatments[] = [
            $row['treatment_date'],
            $row['activity_performed'],
            '<button onclick="edit_wound_treatment(' . $row['id'] . ', \'' . $row['treatment_date'] . '\')" class="btn btn-primary btn-sm" title="Editar tratamento"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_wound_treatment(' . $row['id'] . ', \'' . $row['treatment_date'] . '\')" class="btn btn-danger btn-sm" title="Excluir tratamento"><i class="fa fa-trash"></i></button>'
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
                <?php if (is_null($intervention)): ?>
                    <a href="<?= APP_CUIDADOR_URL . 'index.php' ?>" class="btn btn-sm btn-primary">
                        <i class="fa fa-arrow-left"></i> Pacientes
                    </a>
                <?php else: ?>
                    <a href="<?= APP_CUIDADOR_URL . 'intervencoes.php/?id=' . $patientId ?>"
                       class="btn btn-sm btn-primary">
                        <i class="fa fa-arrow-left"></i> Intervençoes
                    </a>
                <?php endif; ?>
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
                                    <div class="col-auto form-group text-center">
                                        <button class="btn btn-success btn_save_patient" type="button"
                                                onclick="save_patient();">
                                            Salvar
                                        </button>
                                    </div>
                                </div>
                                <hr>
                                <form action="#" id="form_patient" class="form-horizontal" autocomplete="off">
                                    <?php $csrf->echoInputField(); ?>
                                    <input type="hidden" name="id" value="<?= $patientId ?>">
                                    <input type="hidden" name="user_id" value="<?= $userId ?>">
                                    <input type="hidden" name="intervention_id_old" value="<?= $interventionNumber ?>">
                                    <input type="hidden" name="professional_id_old" value="<?= $professionalId ?>">
                                    <div class="row">
                                        <div class="col-12 col-md mb-3">
                                            <label for="form1_intervention_number">Intervenção</label>
                                            <input type="text" id="form1_intervention_number"
                                                   class="form-control" name="intervention_number"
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
                                            <label for="form_patient_name">Nome</label>
                                            <input type="text" id="form_patient_name" class="form-control"
                                                   name="name" value="<?= $name ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md-auto mb-3">
                                            <label for="form_patient_status">Status</label>
                                            <select name="status" id="form_patient_status" class="form-select">
                                                <option value="Primeira avaliação"<?= $status != 'Primeira avaliação' ? '' : ' selected' ?>>
                                                    1ª avaliação
                                                </option>
                                                <option value="Em tratamento"<?= $status == 'Em tratamento' ? ' selected' : '' ?>>
                                                    Em tratamento
                                                </option>
                                                <option value="Alta"<?= $status == 'Alta' ? ' selected' : '' ?>>
                                                    Alta
                                                </option>
                                            </select>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md mb-3">
                                            <label for="form_patient_cpf">CPF</label>
                                            <input type="text" id="form_patient_cpf" class="form-control" name="cpf"
                                                   value="<?= $cpf ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md mb-3">
                                            <label for="form_patient_birth_date">Data de nascimento</label>
                                            <input type="text" id="form_patient_birth_date"
                                                   class="form-control text-center date" name="birth_date"
                                                   value="<?= $birthDate ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col col-md-2 mb-3">
                                            <label for="form_patient_name">Idade</label>
                                            <input type="text" id="form_patient_name" class="form-control"
                                                   name="age" value="<?= $age ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-auto mb-3">
                                            <label for="genre">Sexo</label>
                                            <select name="genre" id="genre" class="form-select">
                                                <option value=""<?= $genre === '' ? ' selected' : '' ?>>selecione...
                                                </option>
                                                <option value="M"<?= $genre === 'M' ? ' selected' : '' ?>>Masculino
                                                </option>
                                                <option value="F"<?= $genre === 'F' ? ' selected' : '' ?>>Feminino
                                                </option>
                                            </select>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="street">Rua/Av.</label>
                                            <input type="text" id="street" name="street" class="form-control"
                                                   value="<?= $street ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md mb-3">
                                            <label for="number">Número</label>
                                            <input type="text" id="number" name="number" class="form-control"
                                                   value="<?= $number ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-4 mb-3">
                                            <label for="complement">Complemento</label>
                                            <input type="text" id="complement" name="complement" class="form-control"
                                                   value="<?= $complement ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md mb-3">
                                            <label for="neighborhood">Bairro</label>
                                            <input type="text" id="neighborhood" name="neighborhood"
                                                   class="form-control" value="<?= $neighborhood ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md-auto mb-3">
                                            <label for="form_patient_state_id">Estado</label>
                                            <select id="form_patient_state_id" name="state_id"
                                                    class="form-select" onchange="search_cities_personal_data();">
                                                <option value=""<?= empty($_SESSION['user']['state_id']) ? ' selected' : '' ?>>
                                                    Estado
                                                </option>
                                                <?php foreach ($states as $id => $stateCode): ?>
                                                    <option value="<?= $id ?>"<?= $id == $stateId ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="form_patient_city_id">Cidade</label>
                                            <select id="form_patient_city_id" name="city_id" class="form-select">
                                                <option value=""<?= empty($_SESSION['user']['city_id']) ? ' selected' : '' ?>>
                                                    Cidade
                                                </option>
                                                <?php foreach ($cities as $id => $cityName): ?>
                                                    <option value="<?= $id ?>"<?= $id == $cityId ? ' selected' : '' ?>><?= $cityName ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col mb-3">
                                            <label for="phone">Telefone/WhatsApp</label>
                                            <input type="text" id="phone" class="form-control phone" name="phone"
                                                   value="<?= $phone ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md mb-3">
                                            <label for="zip_code">CEP (somente números)</label>
                                            <input type="text" id="zip_code" name="zip_code"
                                                   class="form-control zip_code" value="<?= $zipCode ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-auto form-group text-center">
                                            <br>
                                            <button class="btn btn-success btn_save_patient" type="button"
                                                    onclick="save_patient();">
                                                Salvar
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane<?= $tab === '2' ? ' active show' : '' ?>" id="tab_2" role="tabpanel"
                                 aria-labelledby="id_tab_2" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['2'] ?></h4>
                                        <hr>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Telefone"</span> para
                                                    cadastrar telefone útil</h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_useful_phones();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Telefone</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input toggle-vis" type="checkbox"
                                                       id="toggle_vis_type" value="1" checked>
                                                <label class="form-check-label" for="toggle_vis_type">Tipo</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input toggle-vis" type="checkbox"
                                                       id="toggle_vis_phone" value="2" checked>
                                                <label class="form-check-label" for="toggle_vis_phone">Fixo</label>
                                            </div>
                                            <div class="form-check form-check-inline d-md-none">
                                                <input class="form-check-input toggle-vis" type="checkbox"
                                                       id="toggle_vis_cellphone" value="3" checked>
                                                <label class="form-check-label"
                                                       for="toggle_vis_cellphone">Celular</label>
                                            </div>
                                            <table id="table_useful_phones" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">Contato</th>
                                                    <th scope="col">Tipo</th>
                                                    <th scope="col" nowrap>Telefone fixo</th>
                                                    <th scope="col" nowrap>Telefone celular</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_useful_phones" class="modal fade" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4>Adicionar telefones úteis</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_useful_phones" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form1_contact_name">Nome do contato</label>
                                                            <input name="contact_name" id="form1_contact_name"
                                                                   type="text"
                                                                   class="form-control">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form1_type">Tipo</label>
                                                            <select name="type" id="form1_type" class="form-select">
                                                                <option value="">selecione...</option>
                                                                <option value="Familiar">Familiar</option>
                                                                <option value="Hospital">Hospital</option>
                                                                <option value="Ambulance">Ambulância</option>
                                                                <option value="Medical">Médico(a)</option>
                                                                <option value="Health plan">Plano de saúde</option>
                                                                <option value="Clinic">Clínica</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form1_phone">Telefone fixo</label>
                                                            <input name="phone" id="form1_phone" type="text"
                                                                   class="form-control">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form1_cellphone">Telefone celular</label>
                                                            <input name="cellphone" id="form1_cellphone" type="text"
                                                                   class="form-control phone">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_useful_phones" onclick="save_useful_phones();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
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
                                                <h6>Clique no botão <span class="text-nowrap">"+ Saúde"</span> para
                                                    cadastrar aspectos gerais da saúde do seu paciente</h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_health_problem();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Saúde</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="table_health_problems" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">Problemas de saúde relevantes (doenças, cirurgias,
                                                        quedas, sequelas...)
                                                    </th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_health_problem" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4>Adicionar problema de saúde</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_health_problem" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form2_description">Problema de saúde (descreva
                                                                abaixo o problema de saúde)</label>
                                                            <textarea name="description" id="form2_description"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_health_problem"
                                                        onclick="save_health_problem();">Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '4' ? ' active show' : '' ?>" id="tab_4" role="tabpanel"
                                 aria-labelledby="id_tab_4" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['4'] ?></h4>
                                        <hr>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Estado físico"</span>
                                                    para cadastrar aspectos relacionados ao estado físico do paciente
                                                </h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_physical_state();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Estado físico</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="table_physical_states" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">Aspectos físicos relevantes</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_physical_state" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4>Adicionar estado físico</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_physical_state" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form3_description">Aspectos físicos (descreva
                                                                abaixo aspectos físicos do paciente). Dificuldade quanto
                                                                à locomoção, fala, visão, audição, saúde bucal,
                                                                problemas de pele, sobrepeso...</label>
                                                            <textarea name="description" id="form3_description"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_physical_state" onclick="save_physical_state();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '5' ? ' active show' : '' ?>" id="tab_5" role="tabpanel"
                                 aria-labelledby="id_tab_5" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['5'] ?></h4>
                                        <hr>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Estado mental"</span>
                                                    para cadastrar aspectos relacionados ao estado mental do paciente
                                                </h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_mental_state();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Estado mental</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="table_mental_states" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">Aspectos do estado mental</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_mental_state" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4>Adicionar estado mental</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_mental_state" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form4_description">Estado mental (descreva
                                                                abaixo aspectos relacionados ao estado mental do
                                                                paciente).
                                                                Acompanhado: depressivo, agitado, falta de memória,
                                                                baixa cognição, hiper agitado...</label>
                                                            <textarea name="description" id="form4_description"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success" id="btn_save_mental_state"
                                                        onclick="save_mental_state();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '6' ? ' active show' : '' ?>" id="tab_6" role="tabpanel"
                                 aria-labelledby="id_tab_6" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['6'] ?></h4>
                                        <hr>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Medicamento"</span>
                                                    para cadastrar medicamentos os quais o paciente deve receber durante
                                                    suas atividades</h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_medicine();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Medicamento</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input toggle-vis" type="checkbox"
                                                               id="toggle_vis_dosage" value="1" checked>
                                                        <label class="form-check-label"
                                                               for="toggle_vis_dosage">Dosagem</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input toggle-vis" type="checkbox"
                                                               id="toggle_vis_time" value="2" checked>
                                                        <label class="form-check-label"
                                                               for="toggle_vis_time">Horário</label>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="form-check form-check-inline">
                                                        <label class="form-check-label"
                                                               for="toggle_vis_days">Dia</label>
                                                        <select id="toggle_vis_days" class="form-select ml-2">
                                                            <option value="">Todos</option>
                                                            <option value="Domingo">Dom</option>
                                                            <option value="Segunda-feira">Seg</option>
                                                            <option value="Terça-feira">Ter</option>
                                                            <option value="Quarta-feira">Qua</option>
                                                            <option value="Quinta-feira">Qui</option>
                                                            <option value="Sexta-feira">Sex</option>
                                                            <option value="Sábado">Sáb</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <table id="table_medicines" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">Medicamento</th>
                                                    <th scope="col">Dosagem</th>
                                                    <th scope="col">Horário</th>
                                                    <th scope="col">Dia</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_medicine" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4>Adicionar medicamento</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_medicine" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form5_name">Medicamento</label>
                                                            <input name="name" id="form5_name"
                                                                   type="text"
                                                                   class="form-control">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form5_dosage">Dosagem</label>
                                                            <input name="dosage" id="form5_dosage" type="text"
                                                                   class="form-control">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form5_time">Horário</label>
                                                            <input name="time" id="form5_time" type="text"
                                                                   class="form-control">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form5_weekday">Dia</label>
                                                            <select name="weekday" id="form5_weekday"
                                                                    class="form-select">
                                                                <option value="">Todos</option>
                                                                <option value="Domingo">Domingo</option>
                                                                <option value="Segunda-feira">Segunda-feira</option>
                                                                <option value="Terça-feira">Terça-feira</option>
                                                                <option value="Quarta-feira">Quarta-feira</option>
                                                                <option value="Quinta-feira">Quinta-feira</option>
                                                                <option value="Sexta-feira">Sexta-feira</option>
                                                                <option value="Sábado">Sábado</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form5_indication">Indicação (hipertensão,
                                                                calmante, etc.)</label>
                                                            <textarea id="form5_indication" name="indication"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form5_doctor">Médico(a)</label>
                                                            <input name="doctor" id="form5_doctor" type="text"
                                                                   class="form-control">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success" id="btn_save_medicine"
                                                        onclick="save_medicine();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '7' ? ' active show' : '' ?>" id="tab_7" role="tabpanel"
                                 aria-labelledby="id_tab_7" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['7'] ?></h4>
                                        <hr>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Alimentação"</span>
                                                    para cadastrar os alimentos permitidos e não permitidos em cada
                                                    refeição do paciente</h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_food();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Alimentação</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input toggle-vis" type="checkbox"
                                                       id="toggle_vis_permitted" value="1" checked>
                                                <label class="form-check-label"
                                                       for="toggle_vis_permitted">Permitidos</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input toggle-vis" type="checkbox"
                                                       id="toggle_vis_not_permitted" value="2" checked>
                                                <label class="form-check-label" for="toggle_vis_not_permitted">Não
                                                    permitidos</label>
                                            </div>
                                            <table id="table_foods" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">Refeição</th>
                                                    <th scope="col">Permitidas</th>
                                                    <th scope="col" nowrap>Não permitidas</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_food" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4>Adicionar alimentação</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_food" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form6_name">Refeição</label>
                                                            <select name="name" id="form6_name" class="form-select">
                                                                <option value="">selecione...</option>
                                                                <option value="Café da manhã">Café da manhã</option>
                                                                <option value="Lanche">Lanche</option>
                                                                <option value="Almoço">Almoço</option>
                                                                <option value="Lanche da tarde">Lanche da tarde</option>
                                                                <option value="Jantar">Jantar</option>
                                                                <option value="Ceia">Ceia</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form6_permitted">Permitidos</label>
                                                            <textarea id="form6_permitted" name="permitted"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form6_not_permitted">Não permitidos</label>
                                                            <textarea id="form6_not_permitted" name="not_permitted"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success" id="btn_save_food"
                                                        onclick="save_food();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '8' ? ' active show' : '' ?>" id="tab_8" role="tabpanel"
                                 aria-labelledby="id_tab_8" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['8'] ?></h4>
                                        <hr>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão para cadastrar as restrições alimentares</h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_medical_diet();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Dieta</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">


                                            <div class="row">
                                                <div class="col-12 col-md">
                                                    <label class="form-check-label" for="toggle_vis_weekday">Dia</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">
                                                                <label>
                                                                    <input class="form-check-input toggle-vis"
                                                                           type="checkbox" value="1">
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <select id="toggle_vis_weekday" class="form-select filter"
                                                                data-column="1">
                                                            <option value="">Todos</option>
                                                            <option value="Domingo">Dom</option>
                                                            <option value="Segunda-feira">Seg</option>
                                                            <option value="Terça-feira">Ter</option>
                                                            <option value="Quarta-feira">Qua</option>
                                                            <option value="Quinta-feira">Qui</option>
                                                            <option value="Sexta-feira">Sex</option>
                                                            <option value="Sábado">Sáb</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md">
                                                    <label class="form-check-label"
                                                           for="toggle_vis_name">Refeição</label>
                                                    <select id="toggle_vis_name" class="form-select filter ml-2"
                                                            data-column="0">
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
                                            <table id="table_medical_diets" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">Refeição</th>
                                                    <th scope="col">Dia</th>
                                                    <th scope="col">Dieta médica</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_medical_diet" class="modal fade" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4>Adicionar dieta médica</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_medical_diet" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form7_weekday">Dia</label>
                                                            <select name="weekday" id="form7_weekday"
                                                                    class="form-select">
                                                                <option value="">Todos</option>
                                                                <option value="Domingo">Domingo</option>
                                                                <option value="Segunda-feira">Segunda-feira</option>
                                                                <option value="Terça-feira">Terça-feira</option>
                                                                <option value="Quarta-feira">Quarta-feira</option>
                                                                <option value="Quinta-feira">Quinta-feira</option>
                                                                <option value="Sexta-feira">Sexta-feira</option>
                                                                <option value="Sábado">Sábado</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form7_name">Refeição</label>
                                                            <select name="name" id="form7_name" class="form-select">
                                                                <option value="">selecione...</option>
                                                                <option value="Café da manhã">Café da manhã</option>
                                                                <option value="Lanche">Lanche</option>
                                                                <option value="Almoço">Almoço</option>
                                                                <option value="Lanche da tarde">Lanche da tarde</option>
                                                                <option value="Jantar">Jantar</option>
                                                                <option value="Ceia">Ceia</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form7_specifications">Dieta médica
                                                                especificada</label>
                                                            <textarea id="form7_specifications" name="specifications"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success" id="btn_save_medical_diet"
                                                        onclick="save_medical_diet();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '9' ? ' active show' : '' ?>" id="tab_9" role="tabpanel"
                                 aria-labelledby="id_tab_9" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme font-weight-bold"><?= $menuLabels['9'] ?></h4>
                                        <hr>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Cuidado"</span>
                                                    para cadastrar os cuidados especiais que o paciente requer em seu
                                                    dia a dia
                                                </h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_special_care();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Cuidado</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="table_special_care" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">#&emsp;</th>
                                                    <th scope="col" nowrap>Cuidados especiais</th>
                                                    <th scope="col">Orientações</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_special_care" class="modal fade" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4>Adicionar cuidado especial</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_special_care" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <h5>Exemplos</h5>
                                                    <div class="row align-items-end m-3">
                                                        <div class="col-6">
                                                            <ul class="ml-3" style="list-style-type: disc;">
                                                                <li>Aplicar creme hidratante;</li>
                                                                <li>Acionar parente;</li>
                                                                <li>Verificar a necessidade e trocar fraldas;</li>
                                                                <li>Aplicar creme hidratante.</li>
                                                            </ul>
                                                        </div>
                                                        <div class="col-6">
                                                            <ul class="ml-3" style="list-style-type: disc;">
                                                                <li>Se a pele ficar vermelha/irritada;</li>
                                                                <li>Se o paciente começar a ficar agitado;</li>
                                                                <li>Verificar estado do paciente a cada hora.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row mb-3">
                                                        <div class="col-6">
                                                            <label for="form8_description">Cuidado especial</label>
                                                            <textarea id="form8_description" name="description"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-6">
                                                            <label for="form8_orientation">Orientações</label>
                                                            <textarea id="form8_orientation" name="orientation"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success" id="btn_save_special_care"
                                                        onclick="save_special_care();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--<div class="tab-pane<?php /*= $tab === '10' ? ' active show' : '' */ ?>" id="tab_10" role="tabpanel"
                                 aria-labelledby="id_tab_10" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme w-100 font-weight-bold"><?php /*= $menuLabels['10'] */ ?></h4>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio"
                                                style="width: 31px;" onclick="executarAudioPlanoDeTrabalho();">
                                            <i class="fa fa-volume-up text-white"></i></button>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Atividade"</span>
                                                    para cadastrar as atividades que o paciente requer em seu
                                                    dia a dia
                                                </h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php /*if ($patientId): */ ?>onclick="add_work_plan();"
                                                        <?php /*else: */ ?>disabled<?php /*endif; */ ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Atividade</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <div class="row align-items-end">
                                                <div class="col">
                                                    <div class="form-check form-check-inline">
                                                        <label class="form-check-label"
                                                               for="search_day">Dia&emsp;</label>
                                                        <select id="search_day" class="form-select">
                                                            <option value=""<?php /*= $weekdaySearch === '' ? ' selected' : '' */ ?>>
                                                                Todos
                                                            </option>
                                                            <?php /*foreach (array_keys($abbrWeekdays) as $week): */ ?>
                                                                <option value="<?php /*= $week */ ?>"<?php /*= $weekdaySearch === $week ? ' selected' : '' */ ?>><?php /*= $week */ ?></option>
                                                            <?php /*endforeach; */ ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input toggle-vis" type="checkbox"
                                                               id="toggle_vis_hora" value="2" checked>
                                                        <label class="form-check-label"
                                                               for="toggle_vis_hora">Hora</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input toggle-vis" type="checkbox"
                                                               id="toggle_vis_details" value="4" checked>
                                                        <label class="form-check-label"
                                                               for="toggle_vis_details">Detalhes</label>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input toggle-vis" type="checkbox"
                                                               id="toggle_vis_actions" value="4" checked>
                                                        <label class="form-check-label" for="toggle_vis_actions">
                                                            <span class="badge rounded text-bg-primary"><i
                                                                        class="fa fa-pencil"></i></span>
                                                            <span class="badge rounded text-bg-danger"><i
                                                                        class="fa fa-trash"></i></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <table id="table_work_plans" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col" class="d-none d-md-table-cell">Dia</th>
                                                    <th scope="col">Hora</th>
                                                    <th scope="col">Atividade</th>
                                                    <th scope="col">Detalhes</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_work_plan" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="w-100">Adicionar plano de trabalho</h4>
                                                <button type="button"
                                                        class="btn btn-sm btn-primary rounded-circle btnAudio"
                                                        style="width: 31px;"
                                                        onclick="executarAudioAtividade();">
                                                    <i class="fa fa-volume-up text-white"></i></button>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_work_plan" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php /*$csrf->echoInputField(); */ ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?php /*= $patientId */ ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form9_weekday">Dia</label>
                                                            <select name="weekday" id="form9_weekday"
                                                                    class="form-select">
                                                                <option value="">selecione...</option>
                                                                <option value="Domingo">Domingo</option>
                                                                <option value="Segunda-feira">Segunda-feira</option>
                                                                <option value="Terça-feira">Terça-feira</option>
                                                                <option value="Quarta-feira">Quarta-feira</option>
                                                                <option value="Quinta-feira">Quinta-feira</option>
                                                                <option value="Sexta-feira">Sexta-feira</option>
                                                                <option value="Sábado">Sábado</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form9_time">Horário</label>
                                                            <select name="time" id="form9_time" class="form-select">
                                                                <option value="">selecione...</option>
                                                                <?php /*for ($i = 0; $i < 24; $i++): $h = str_pad($i, 2, '0', STR_PAD_LEFT); */ ?>
                                                                    <option value="<?php /*= $h */ ?>:00"><?php /*= $h */ ?>:00</option>
                                                                <?php /*endfor; */ ?>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form9_default_activity">Atividade padrão</label>
                                                            <select name="default_activity" id="form9_default_activity"
                                                                    class="form-select">
                                                                <option value="">selecione...</option>
                                                                <?php /*foreach ($workPlanDefaultActivities as $defaultActivity): */ ?>
                                                                    <option value="<?php /*= $defaultActivity */ ?>"><?php /*= $defaultActivity */ ?></option>
                                                                <?php /*endforeach; */ ?>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form9_activities">Outra atividade diferente das
                                                                padrões</label>
                                                            <textarea id="form9_activities" name="activities"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form9_details">Detalhes da atividade</label>
                                                            <textarea id="form9_details" name="details"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success" id="btn_save_work_plan"
                                                        onclick="save_work_plan();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>-->

                            <div class="tab-pane<?= $tab === '10' ? ' active show' : '' ?>" id="tab_10" role="tabpanel"
                                 aria-labelledby="id_tab_10" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme w-100 font-weight-bold"><?= $menuLabels['10'] ?></h4>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio"
                                                style="width: 31px;" onclick="executarAudioPlanoDeTrabalho();">
                                            <i class="fa fa-volume-up text-white"></i></button>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Alergia"</span>
                                                    para cadastrar nova alergia
                                                </h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if ($patientId): ?>onclick="add_allergy();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Alergia</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="table_allergies" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col" class="text-end">#</th>
                                                    <th scope="col">Alergia do paciente</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_allergy" class="modal fade" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="w-100">Adicionar alergia</h4>
                                                <button type="button"
                                                        class="btn btn-sm btn-primary rounded-circle btnAudio"
                                                        style="width: 31px;"
                                                        onclick="executarAudioAtividade();">
                                                    <i class="fa fa-volume-up text-white"></i></button>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_allergy" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="form10_description">Detalhes da alergia</label>
                                                            <textarea id="form10_description" name="description"
                                                                      class="form-control" rows="5"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success" id="btn_save_allergy"
                                                        onclick="save_allergy();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '11' ? ' active show' : '' ?>" id="tab_11" role="tabpanel"
                                 aria-labelledby="id_tab_11" tabindex="0">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h4 class="color-theme w-100 font-weight-bold"><?= $menuLabels['11'] ?></h4>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio"
                                                style="width: 31px;" onclick="executarAudioPlanoDeTrabalho();">
                                            <i class="fa fa-volume-up text-white"></i></button>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row mb-3 justify-content-between align-items-start">
                                            <div class="col">
                                                <h6>Clique no botão <span class="text-nowrap">"+ Atividade"</span>
                                                    para cadastrar o ocorrido no atendimento
                                                </h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button"
                                                        <?php if (true or $patientId): ?>onclick="add_wound_treatment();"
                                                        <?php else: ?>disabled<?php endif; ?>
                                                        class="btn btn-outline-primary d-flex align-items-center">
                                                    <i class="fa fa-plus"></i>
                                                    <span class="d-none d-sm-block">&nbsp;Atividade</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <div class="row justify-content-end">
                                                <div class="col-auto">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input toggle-vis" type="checkbox"
                                                               id="toggle_vis_actions" value="4" checked>
                                                        <label class="form-check-label" for="toggle_vis_actions">
                                                            <span class="badge rounded text-bg-primary"><i
                                                                        class="fa fa-pencil"></i></span>
                                                            <span class="badge rounded text-bg-danger"><i
                                                                        class="fa fa-trash"></i></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <table id="table_wound_treatments" class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr class="bg-theme">
                                                    <th scope="col">Data</th>
                                                    <th scope="col">Atividade realizada</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_wound_treatment" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="w-100">Adicionar tratamento de feridas</h4>
                                                <button type="button"
                                                        class="btn btn-sm btn-primary rounded-circle btnAudio"
                                                        style="width: 31px;"
                                                        onclick="executarAudioAtividade();">
                                                    <i class="fa fa-volume-up text-white"></i></button>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_wound_treatment" class="form" action="#" method="post"
                                                      enctype="multipart/form-data" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <input type="hidden" name="patient_id" value="<?= $patientId ?>">

                                                    <ul class="nav nav-tabs nav-justified mb-3" id="form11_tab"
                                                        role="tablist">
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link active" id="initial-photo-tab"
                                                                    data-bs-toggle="tab"
                                                                    data-bs-target="#initial-photo-tab-pane"
                                                                    type="button" role="tab"
                                                                    aria-controls="initial-photo-tab-pane"
                                                                    aria-selected="true">Foto início
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="final-photo-tab"
                                                                    data-bs-toggle="tab"
                                                                    data-bs-target="#final-photo-tab-pane" type="button"
                                                                    role="tab" aria-controls="final-photo-tab-pane"
                                                                    aria-selected="false">Foto final
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="activity-tab"
                                                                    data-bs-toggle="tab"
                                                                    data-bs-target="#activity-tab-pane" type="button"
                                                                    role="tab" aria-controls="activity-tab-pane"
                                                                    aria-selected="false">Atividades
                                                            </button>
                                                        </li>
                                                    </ul>
                                                    <div class="tab-content" id="myTabContent">
                                                        <div class="tab-pane fade show active"
                                                             id="initial-photo-tab-pane" role="tabpanel"
                                                             aria-labelledby="initial-photo-tab" tabindex="0">
                                                            <div class="row mb-3">
                                                                <div class="col-12">
                                                                    <input type="file" id="form11_initial_photo"
                                                                           name="initial_photo" accept="image/*"
                                                                           capture="user">
                                                                    <span class="help-block text-danger"></span>
                                                                    <img id="form11_preview_initial_photo" src="#"
                                                                         alt="pré-visualização" class="py-2"
                                                                         style="display:none; max-width: 300px;">
                                                                    <button type="button" class="btn btn-danger"
                                                                            onclick="clear_wound_treatment_initial_photo()">
                                                                        Apagar foto
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="final-photo-tab-pane"
                                                             role="tabpanel" aria-labelledby="final-photo-tab"
                                                             tabindex="0">
                                                            <div class="row mb-3">
                                                                <div class="col-12">
                                                                    <input type="file" id="form11_final_photo"
                                                                           name="final_photo" accept="image/*"
                                                                           capture="user">
                                                                    <span class="help-block text-danger"></span>
                                                                    <img id="form11_preview_final_photo" src="#"
                                                                         alt="pré-visualização" class="py-2"
                                                                         style="display:none; max-width: 300px;">
                                                                    <button type="button" class="btn btn-danger"
                                                                            onclick="clear_wound_treatment_final_photo()">
                                                                        Apagar foto
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="activity-tab-pane"
                                                             role="tabpanel" aria-labelledby="activity-tab"
                                                             tabindex="0">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <label for="form11_activity_performed">Descrição das
                                                                        atividades realizadas</label>
                                                                    <textarea id="form11_activity_performed"
                                                                              name="activity_performed"
                                                                              class="form-control" rows="5"></textarea>
                                                                    <span class="help-block text-danger"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_wound_treatment"
                                                        onclick="save_wound_treatment();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancelar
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

    $('#form11_start_time, #form11_end_time').inputmask({'mask': '99:99', 'greedy': false});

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

    function save_patient() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/savePatient' ?>',
            type: 'POST',
            data: $('#form_patient').serialize(),
            beforeSend: function () {
                $('.btn_save_patient').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + json.id + '&tab=2';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_patient [name="' + key + '"]';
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
                $('.btn_save_patient').prop('disabled', false);
            }
        });
    }


    const table_useful_phones = $('#table_useful_phones').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($usefulPhones) ?>,
        columnDefs: [
            {
                width: '25%',
                targets: [0, 1, 2, 3]
            },
            {
                visible: window.innerWidth > 575,
                targets: [1, 2]
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_useful_phones() {
        $('#form_useful_phones')[0].reset();
        clearErrors('#form_useful_phones');
        $('#modal_useful_phones .modal-header h4').text('Adicionar telefones úteis');
        $('#modal_useful_phones').modal('show');
    }

    function edit_useful_phones(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editUsefulPhones' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_useful_phones')[0].reset();
                clearErrors('#form_useful_phones');
            },
            success: function (json) {
                fillForm('#form_useful_phones', json);
                $('#modal_useful_phones .modal-header h4').text('Editar telefones úteis');
                $('#modal_useful_phones').modal('show');
            },
            error: () => {
                alert('Telefones úteis de "' + label + '"não encontrados.');
            }
        });
    }

    function save_useful_phones() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveUsefulPhones' ?>',
            type: 'POST',
            data: $('#form_useful_phones').serialize(),
            beforeSend: function () {
                $('#btn_save_useful_phones').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_useful_phones').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=2';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_useful_phones [name="' + key + '"]';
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
                $('#btn_save_useful_phones').prop('disabled', false);
            }
        });
    }

    function delete_useful_phones(id, label) {
        if (confirm('Deseja realmente excluir telefones úteis de "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteUsefulPhones' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=2';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir telefones úteis de "' + label + '"');
                }
            });
        }
    }


    const table_health_problems = $('#table_health_problems').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($healthProblems) ?>,
        columnDefs: [
            {
                width: '100%',
                targets: 0
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_health_problem() {
        $('#form_health_problem')[0].reset();
        clearErrors('#form_health_problem');
        $('#modal_health_problem .modal-header h4').text('Adicionar problema de saúde');
        $('#modal_health_problem').modal('show');
    }

    function edit_health_problem(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editHealthProblem' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_health_problem')[0].reset();
                clearErrors('#form_health_problem');
            },
            success: function (json) {
                fillForm('#form_health_problem', json);
                $('#modal_health_problem .modal-header h4').text('Editar problema de saúde');
                $('#modal_health_problem').modal('show');
            },
            error: () => {
                alert('Problema de saúde "' + label + '"não encontrado.');
            }
        });
    }

    function save_health_problem() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveHealthProblem' ?>',
            type: 'POST',
            data: $('#form_health_problem').serialize(),
            beforeSend: function () {
                $('#btn_save_health_problem').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_health_problem').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=3';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_health_problem [name="' + key + '"]';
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
                $('#btn_save_health_problem').prop('disabled', false);
            }
        });
    }

    function delete_health_problems(id, label) {
        if (confirm('Deseja realmente excluir o problema de saúde "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteHealthProblem' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=3';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o problema de saúde "' + label + '"');
                }
            });
        }
    }


    const table_physical_states = $('#table_physical_states').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($physycalStates) ?>,
        columnDefs: [
            {
                width: '100%',
                targets: 0
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_physical_state() {
        $('#form_physical_state')[0].reset();
        clearErrors('#form_physical_state');
        $('#modal_physical_state .modal-header h4').text('Adicionar estado físico');
        $('#modal_physical_state').modal('show');
    }

    function edit_physical_state(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editPhysicalState' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_physical_state')[0].reset();
                clearErrors('#form_physical_state');
            },
            success: function (json) {
                fillForm('#form_physical_state', json);
                $('#modal_physical_state .modal-header h4').text('Editar estado físico');
                $('#modal_physical_state').modal('show');
            },
            error: () => {
                alert('Estado físico "' + label + '"não encontrado.');
            }
        });
    }

    function save_physical_state() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/savePhysicalState' ?>',
            type: 'POST',
            data: $('#form_physical_state').serialize(),
            beforeSend: function () {
                $('#btn_save_physical_state').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_physical_state').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=4';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_physical_state [name="' + key + '"]';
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
                $('#btn_save_physical_state').prop('disabled', false);
            }
        });
    }

    function delete_physical_state(id, label) {
        if (confirm('Deseja realmente excluir o estado físico "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deletePhysicalState' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=4';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o estado físico "' + label + '"');
                }
            });
        }
    }


    const table_mental_states = $('#table_mental_states').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($mentalStates) ?>,
        columnDefs: [
            {
                width: '100%',
                targets: 0
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_mental_state() {
        $('#form_mental_state')[0].reset();
        clearErrors('#form_mental_state');
        $('#modal_mental_state .modal-header h4').text('Adicionar estado mental');
        $('#modal_mental_state').modal('show');
    }

    function edit_mental_state(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editMentalState' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_mental_state')[0].reset();
                clearErrors('#form_mental_state');
            },
            success: function (json) {
                fillForm('#form_mental_state', json);
                $('#modal_mental_state .modal-header h4').text('Editar estado mental');
                $('#modal_mental_state').modal('show');
            },
            error: () => {
                alert('Estado mental "' + label + '"não encontrado.');
            }
        });
    }

    function save_mental_state() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveMentalState' ?>',
            type: 'POST',
            data: $('#form_mental_state').serialize(),
            beforeSend: function () {
                $('#btn_save_mental_state').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_mental_state').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=5';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_mental_state [name="' + key + '"]';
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
                $('#btn_save_mental_state').prop('disabled', false);
            }
        });
    }

    function delete_mental_state(id, label) {
        if (confirm('Deseja realmente excluir o estado mental "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteMentalState' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=5';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o estado mental "' + label + '"');
                }
            });
        }
    }


    const table_medicines = $('#table_medicines').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/listMedicines' ?>',
            type: 'POST',
            data: function (d) {
                d.patient_id = '<?= $patientId ?>';
                d.weekday = $('#toggle_vis_days').val();
                return d;
            },
            // dataSrc: function (json) {
            //     filtro.fillForm(json.dropdown);
            //     return json.data;
            // }
        },
        //data: <?php //= json_encode($medicines) ?>//,
        columnDefs: [
            {
                width: '25%',
                targets: [0, 1, 2, 3]
            },
            {
                className: 'text-center',
                targets: [2, 3]
            },
            {
                visible: false,
                targets: 3
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_medicine() {
        $('#form_medicine')[0].reset();
        clearErrors('#form_medicine');
        $('#modal_medicine .modal-header h4').text('Adicionar medicamento');
        $('#modal_medicine').modal('show');
    }

    function edit_medicine(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editMedicine' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_medicine')[0].reset();
                clearErrors('#form_medicine');
            },
            success: function (json) {
                fillForm('#form_medicine', json);
                $('#modal_medicine .modal-header h4').text('Editar medicamento');
                $('#modal_medicine').modal('show');
            },
            error: () => {
                alert('Medicamento "' + label + '"não encontrado.');
            }
        });
    }

    function save_medicine() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveMedicine' ?>',
            type: 'POST',
            data: $('#form_medicine').serialize(),
            beforeSend: function () {
                $('#btn_save_medicine').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_medicine').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=6';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_medicine [name="' + key + '"]';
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
                $('#btn_save_medicine').prop('disabled', false);
            }
        });
    }

    function delete_medicine(id, label) {
        if (confirm('Deseja realmente excluir o medicamento "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteMedicine' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=6';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o medicamento "' + label + '"');
                }
            });
        }
    }


    const table_foods = $('#table_foods').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($foods) ?>,
        columnDefs: [
            {
                width: '34%',
                targets: 0
            },
            {
                width: '33%',
                targets: [1, 2]
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_food() {
        $('#form_food')[0].reset();
        clearErrors('#form_food');
        $('#modal_food .modal-header h4').text('Adicionar alimentação');
        $('#modal_food').modal('show');
    }

    function edit_food(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editFood' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_food')[0].reset();
                clearErrors('#form_food');
            },
            success: function (json) {
                fillForm('#form_food', json);
                $('#modal_food .modal-header h4').text('Editar alimentação');
                $('#modal_food').modal('show');
            },
            error: () => {
                alert('Alimentação "' + label + '"não encontrada.');
            }
        });
    }

    function save_food() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveFood' ?>',
            type: 'POST',
            data: $('#form_food').serialize(),
            beforeSend: function () {
                $('#btn_save_food').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_food').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=7';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_food [name="' + key + '"]';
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
                $('#btn_save_food').prop('disabled', false);
            }
        });
    }

    function delete_food(id, label) {
        if (confirm('Deseja realmente excluir a alimentação "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteFood' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=7';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir a alimentação "' + label + '"');
                }
            });
        }
    }


    const table_medical_diets = $('#table_medical_diets').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= APP_CUIDADOR_URL . 'Activity.php/listMedicalDiets' ?>',
            type: 'POST',
            data: function (d) {
                d.patient_id = '<?= $patientId ?>';
                d.weekday = $('#toggle_vis_weekday').val();
                d.name = $('#toggle_vis_name').val();
                return d;
            }
        },
        //data: <?php //= json_encode($medicalDiets) ?>//,
        columnDefs: [
            {
                width: '50%',
                targets: [0, 2]
            },
            {
                className: 'text-center text-nowrap',
                visible: false,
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

    function add_medical_diet() {
        $('#form_medical_diet')[0].reset();
        clearErrors('#form_medical_diet');
        $('#modal_medical_diet .modal-header h4').text('Adicionar dieta médica');
        $('#modal_medical_diet').modal('show');
    }

    function edit_medical_diet(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editMedicalDiet' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_medical_diet')[0].reset();
                clearErrors('#form_medical_diet');
            },
            success: function (json) {
                fillForm('#form_medical_diet', json);
                $('#modal_medical_diet .modal-header h4').text('Editar dieta médica');
                $('#modal_medical_diet').modal('show');
            },
            error: () => {
                alert('Dieta médica "' + label + '"não encontrada.');
            }
        });
    }

    function save_medical_diet() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveMedicalDiet' ?>',
            type: 'POST',
            data: $('#form_medical_diet').serialize(),
            beforeSend: function () {
                $('#btn_save_medical_diet').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_medical_diet').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=8';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_medical_diet [name="' + key + '"]';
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
                $('#btn_save_medical_diet').prop('disabled', false);
            }
        });
    }

    function delete_medical_diet(id, label) {
        if (confirm('Deseja realmente excluir a dieta médica "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteMedicalDiet' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=8';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir a dieta médica "' + label + '"');
                }
            });
        }
    }


    const table_special_care = $('#table_special_care').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($specialCare) ?>,
        columnDefs: [
            {
                className: 'text-end',
                targets: 0
            },
            {
                width: '50%',
                targets: [1, 2]
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_special_care() {
        $('#form_special_care')[0].reset();
        clearErrors('#form_special_care');
        $('#modal_special_care .modal-header h4').text('Adicionar cuidado especial');
        $('#modal_special_care').modal('show');
    }

    function edit_special_care(id) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editSpecialCare' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_special_care')[0].reset();
                clearErrors('#form_special_care');
            },
            success: function (json) {
                fillForm('#form_special_care', json);
                $('#modal_special_care .modal-header h4').text('Editar cuidado especial');
                $('#modal_special_care').modal('show');
            },
            error: () => {
                alert('Cuidado especial "#' + id + '"não encontrado.');
            }
        });
    }

    function save_special_care() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveSpecialCare' ?>',
            type: 'POST',
            data: $('#form_special_care').serialize(),
            beforeSend: function () {
                $('#btn_save_special_care').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_special_care').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=9';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_special_care [name="' + key + '"]';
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
                $('#btn_save_special_care').prop('disabled', false);
            }
        });
    }

    function delete_special_care(id) {
        if (confirm('Deseja realmente excluir o cuidado especial "#' + id + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteSpecialCare' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=9';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o cuidado especial "#' + id + '"');
                }
            });
        }
    }

    $('#search_day').on('change', function () {
        const urlParams = new URLSearchParams(window.location.search);
        if (this.value) {
            urlParams.set('semana', this.value);
        } else {
            urlParams.delete('semana');
        }
        urlParams.set('tab', '10');
        window.location.search = urlParams;
    });

    const table_work_plans = $('#table_work_plans').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($workPlans) ?>,
        columnDefs: [
            {
                className: 'd-none d-md-table-cell text-nowrap',
                targets: 0
            },
            {
                className: 'text-center',
                targets: 1
            },
            {
                width: '50%',
                targets: [2, 3]
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_work_plan() {
        $('#form_work_plan')[0].reset();
        clearErrors('#form_work_plan');
        $('#modal_work_plan .modal-header h4').text('Adicionar atividade');
        $('#modal_work_plan').modal('show');
    }

    function edit_work_plan(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editWorkPlan' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_work_plan')[0].reset();
                clearErrors('#form_work_plan');
            },
            success: function (json) {
                fillForm('#form_work_plan', json);
                $('#modal_work_plan .modal-header h4').text('Editar atividade');
                $('#modal_work_plan').modal('show');
            },
            error: () => {
                alert('Plano de trabalho "' + label + '"não encontrado.');
            }
        });
    }

    function save_work_plan() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveWorkPlan' ?>',
            type: 'POST',
            data: $('#form_work_plan').serialize(),
            beforeSend: function () {
                $('#btn_save_work_plan').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_work_plan').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=10';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_work_plan [name="' + key + '"]';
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
                $('#btn_save_work_plan').prop('disabled', false);
            }
        });
    }

    function delete_work_plan(id, label) {
        if (confirm('Deseja realmente excluir o plano de trabalho "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteWorkPlan' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=10';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o plano de trabalho "' + label + '"');
                }
            });
        }
    }

    const table_allergies = $('#table_allergies').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($allergies) ?>,
        columnDefs: [
            {
                name: 'id',
                cellType: 'th',
                createdCell: (th) => {
                    $(th).prop('scope', 'row');
                },
                type: 'num',
                width: '5%',
                className: 'text-end pe-4',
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

    function add_allergy() {
        $('#form_allergy')[0].reset();
        clearErrors('#form_allergy');
        $('#modal_allergy .modal-header h4').text('Adicionar alergia');
        $('#modal_allergy').modal('show');
    }

    function edit_allergy(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editAllergy' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_allergy')[0].reset();
                clearErrors('#form_allergy');
            },
            success: function (json) {
                fillForm('#form_allergy', json);
                $('#modal_allergy .modal-header h4').text('Editar alergia');
                $('#modal_allergy').modal('show');
            },
            error: () => {
                alert('Alergia "' + label + '"não encontrada.');
            }
        });
    }

    function save_allergy() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveAllergy' ?>',
            type: 'POST',
            datatype: 'json',
            data: $('#form_allergy').serialize(),
            beforeSend: function () {
                $('#btn_save_allergy').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_allergy').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=10';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_allergy [name="' + key + '"]';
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
                $('#btn_save_allergy').prop('disabled', false);
            }
        });
    }

    function delete_allergy(id, label) {
        if (confirm('Deseja realmente excluir a alergia "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteAllergy' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=10';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir a alergia "' + label + '"');
                }
            });
        }
    }

    const table_wound_treatments = $('#table_wound_treatments').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        paging: false,
        data: <?= json_encode($woundTreatments) ?>,
        columnDefs: [
            {
                className: 'text-center',
                targets: 0
            },
            {
                width: '100%',
                targets: [1]
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    const initialFileInput = document.getElementById('form11_initial_photo');
    const initialImagePreview = document.getElementById('form11_preview_initial_photo');

    initialFileInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                initialImagePreview.src = e.target.result;
                initialImagePreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

    const finalFileInput = document.getElementById('form11_final_photo');
    const finalImagePreview = document.getElementById('form11_preview_final_photo');

    finalFileInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                finalImagePreview.src = e.target.result;
                finalImagePreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

    function add_wound_treatment() {
        $('#form_wound_treatment')[0].reset();
        clearErrors('#form_wound_treatment');
        clear_wound_treatment_initial_photo();
        clear_wound_treatment_final_photo();
        $('#modal_wound_treatment .modal-header h4').text('Adicionar tratamento');
        $('#modal_wound_treatment').modal('show');
    }

    function edit_wound_treatment(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editWoundTreatment' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_wound_treatment')[0].reset();
                clearErrors('#form_wound_treatment');
            },
            success: function (json) {
                fillForm('#form_wound_treatment', json);
                if (json.initial_photo) {
                    initialImagePreview.src = '<?= BASE_URL ?>assets/uploads/' + json.initial_photo;
                } else {
                    clear_wound_treatment_initial_photo();
                }
                if (json.final_photo) {
                    finalImagePreview.src = '<?= BASE_URL ?>assets/uploads/' + json.final_photo;
                } else {
                    clear_wound_treatment_final_photo();
                }
                initialImagePreview.style.display = 'block';
                finalImagePreview.style.display = 'block';
                $('#modal_wound_treatment .modal-header h4').text('Editar tratamento');
                $('#modal_wound_treatment').modal('show');
            },
            error: () => {
                alert('Tratamento "' + label + '"não encontrado.');
            }
        });
    }

    function clear_wound_treatment_initial_photo() {
        initialImagePreview.src = '<?= BASE_URL ?>assets/uploads/no-photo.jpg';
        initialImagePreview.style.display = 'block';
    }

    function clear_wound_treatment_final_photo() {
        finalImagePreview.src = '<?= BASE_URL ?>assets/uploads/no-photo.jpg';
        finalImagePreview.style.display = 'block';
    }

    function save_wound_treatment() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveWoundTreatment' ?>',
            data: new FormData($('#form_wound_treatment')[0]),
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            cache: false,
            dataType: 'json',
            type: 'POST',
            beforeSend: function () {
                $('#btn_save_wound_treatment').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    alert(json.message);
                    $('#modal_wound_treatment').modal('hide');
                    location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=11';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_wound_treatment [name="' + key + '"]';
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
                $('#btn_save_wound_treatment').prop('disabled', false);
            }
        });
    }

    function delete_wound_treatment(id, label) {
        if (confirm('Deseja realmente excluir o tratamento "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteWoundTreatment' ?>',
                type: 'POST',
                data: {id: id},
                success: json => {
                    if (json.status) {
                        location.href = '<?= APP_CUIDADOR_URL ?>prontuario.php?id=' + <?= $patientId ?> + '&tab=11';
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o tratamento "' + label + '"');
                }
            });
        }
    }

</script>

<?php include('footer.php'); ?>
