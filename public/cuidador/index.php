<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 * @var string $bg
 */

$uf = $_REQUEST['uf'] ?? '';
$cityName = $_REQUEST['cidade'] ?? '';
$userName = $_REQUEST['cuidador'] ?? '';
$userId = '';
$status = $_REQUEST['status'] ?? '';
$isAdmin = ($_SESSION['user']['role'] ?? null) === 'Admin';

if ($isAdmin) {

    if ($userName) {
        $statement = $pdo->prepare('SELECT id FROM tbl_user WHERE name=?');
        $statement->execute([$userName]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $userId = $result['id'];
    }

    $statement = $pdo->prepare('SELECT state_code FROM tbl_states ORDER BY state_code');
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $states = array_column($result, 'state_code', 'state_id');

    $statement = $pdo->prepare('SELECT a.city_name FROM tbl_cities a 
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_code=?
                                      ORDER BY c.state_id DESC, a.city_name');
    $statement->execute([$uf]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $cities = array_column($result, 'city_name', 'city_name');

    $statement = $pdo->prepare("SELECT a.name FROM tbl_user a 
                                      LEFT JOIN tbl_states b ON b.state_id = a.state_id 
                                      LEFT JOIN tbl_cities c ON c.city_id = a.city_id 
                                      WHERE a.role='Professional' AND 
                                            (b.state_code=? OR CHAR_LENGTH('$uf') = 0) AND 
                                            (c.city_name=?  OR CHAR_LENGTH('$cityName') = 0)
                                      ORDER BY a.name");
    $statement->execute([$uf, $cityName]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $users = array_column($result, 'name', 'name');
} else {
    $states = $cities = $users = [];
}

$statement = $pdo->prepare("SELECT a.* FROM tbl_patients a
                                  INNER JOIN tbl_patient_interventions ab ON ab.patient_id = a.id
                                  INNER JOIN tbl_user b ON b.id = a.user_id OR b.id = ab.professional_id
                                  LEFT JOIN tbl_states c ON c.state_id = b.state_id
                                  LEFT JOIN tbl_cities d ON d.city_id = b.city_id
                                  WHERE (a.status=? OR CHAR_LENGTH('$status') = 0) AND " .
        ($isAdmin ? "(b.name=? OR CHAR_LENGTH('$userName') = 0) AND 
        (c.state_code=? OR CHAR_LENGTH('$uf') = 0) AND 
        (d.city_name=? OR CHAR_LENGTH('$cityName') = 0)" : 'ab.professional_id=?') . ' GROUP BY a.id');
$statement->execute($isAdmin ? [$status, $userName, $uf, $cityName] : [$status, $_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$patients = [];
foreach ($result as $row) {

    $patients[] = [
            $row['name'],
            '<a href="' . APP_CUIDADOR_URL . 'intervencoes?id=' . $row['id'] . '" class="btn btn-primary btn-sm table_btn" title="Atendimento"><span class="d-md-none">T</span><span class="d-none d-md-block">Intervenções</span></a>' .
            ($isAdmin ? ' <button onclick="delete_patient(' . $row['id'] . ', \'' . $row['name'] . '\');" class="btn btn-danger btn-sm table_btn" title="Excluir cadastro"><i class="fa fa-trash"></i></button> ' : '')
    ];
}

$stockStatus = $_REQUEST['status_lote'] ?? '';
$stockStatusValues = ['ativos' => 'Lote ativo', 'finalizados' => 'Lote finalizado',];

$statement = $pdo->prepare("SELECT id,
                                         name,
                                         FORMAT(unit_price, 2, 'de_DE') AS unit_price, 
                                         FORMAT(quantity_in_stock * unit_price, 2, 'de_DE') AS total_price, 
                                         quantity_in_stock, 
                                         DATE_FORMAT(expiration_date, '%d/%m/%Y') AS expiration_date, 
                                         batch 
                                  FROM tbl_stocks
                                  WHERE (status = ? OR CHAR_LENGTH('$stockStatus') = 0)");
$statement->execute([$stockStatusValues[$stockStatus] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$stocks = [];
foreach ($result as $row) {
    $stocks[] = [
            $row['name'],
            $row['unit_price'],
            $row['total_price'],
            $row['quantity_in_stock'],
            $row['expiration_date'],
            $row['batch'],
            '<button onclick="edit_stock(' . $row['id'] . ', \'' . $row['name'] . '\');" class="btn btn-primary btn-sm table_btn" title="Editar insumo"><i class="fa fa-pencil"></i></button>
             <button onclick="new_stock_issue(' . $row['id'] . ', \'' . $row['name'] . '\');" class="btn btn-warning btn-sm table_btn" title="Nova saída de insumo"><i class="fa fa-times"></i></button>
             <button onclick="delete_stock(' . $row['id'] . ', \'' . $row['name'] . '\');" class="btn btn-danger btn-sm table_btn" title="Excluir insumo"><i class="fa fa-trash"></i></button>'
    ];
}

$statement = $pdo->prepare("SELECT c.name AS professional_name,
                                         b.name AS stock_name
                                  FROM tbl_stock_issues a
                                  INNER JOIN tbl_stocks b ON b.id = a.stock_id
                                  LEFT JOIN tbl_user c ON c.id = a.professional_id");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$issuesProfessionals = array_column($result, 'professional_name', 'professional_name');
ksort($issuesProfessionals);
$issuesStocks = array_column($result, 'stock_name', 'stock_name');
ksort($issuesStocks);

$issueProfessional = $_REQUEST['profissional'] ?? '';
$issueStock = $_REQUEST['insumo'] ?? '';
$dischargeDate = $_REQUEST['data_saida'] ?? '';

$statement = $pdo->prepare("SELECT c.name AS professional_name,
                                         DATE_FORMAT(a.discharge_date, '%d/%m/%Y') AS discharge_date, 
                                         b.name AS stock_name,
                                         a.quantity,
                                         a.batch
                                  FROM tbl_stock_issues a
                                  INNER JOIN tbl_stocks b ON b.id = a.stock_id
                                  LEFT JOIN tbl_user c ON c.id = a.professional_id
                                  WHERE (c.name = ? OR CHAR_LENGTH('$issueProfessional') = 0) AND 
                                        (b.name = ? OR CHAR_LENGTH('$issueStock') = 0) AND
                                        (DATE_FORMAT(a.discharge_date, '%d/%m/%Y') = ? OR CHAR_LENGTH('$dischargeDate') = 0)");
$statement->execute([$issueProfessional, $issueStock, $dischargeDate]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$stockIssues = [];
foreach ($result as $row) {
    $stockIssues[] = [
            $row['professional_name'],
            $row['discharge_date'],
            $row['stock_name'],
            $row['quantity'],
            $row['batch'],
    ];
}

?>

<style>

    #background {
        background-image: url('<?= $bg ?>');
        position: fixed;
        top: 0;
        opacity: .3;
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center top;
    }

    .container {
        position: relative;
    }

    @media only screen and (max-width: 575px) {
        .container h4 {
            font-size: 1.12rem;
        }

        .table_btn {
            padding: var(--bs-btn-padding-y) 1rem;
        }
    }

</style>

<audio id="background_music">
    <source src="<?= BASE_URL . 'media/AgendaDoCuidador.mp3' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<div id="background" class="flex justify-content-center align-items-center w-100 vh-100 pt-5"></div>
<div class="container">


    <!-- Outer Tabs -->
    <?php if ($isAdmin): ?>
        <ul class="nav nav-tabs nav-underline nav-fill my-4" id="outerTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="outer-tab-2-trigger" data-bs-toggle="tab"
                        data-bs-target="#outer-tab-2-content" type="button" role="tab"
                        aria-controls="outer-tab-2-content" aria-selected="false">Gestão de Pacientes
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="outer-tab-1-trigger" data-bs-toggle="tab"
                        data-bs-target="#outer-tab-1-content" type="button" role="tab"
                        aria-controls="outer-tab-1-content" aria-selected="true">Gestão de Materiais
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="outer-tab-3-trigger" data-bs-toggle="tab"
                        data-bs-target="#outer-tab-3-content" type="button" role="tab"
                        aria-controls="outer-tab-3-content" aria-selected="true">Gestão Financeira
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="outer-tab-4-trigger" data-bs-toggle="tab"
                        data-bs-target="#outer-tab-4-content" type="button" role="tab"
                        aria-controls="outer-tab-4-content" aria-selected="true">Gestão de Profissionais
                </button>
            </li>
        </ul>
    <?php endif; ?>

    <div class="tab-content" id="outerTabContent">
        <div class="tab-pane fade show active" id="outer-tab-2-content" role="tabpanel"
             aria-labelledby="outer-tab-2-trigger">
            <div class="row my-4">
                <div class="col">
                    <h4 class="color-theme fw-bold">Relação de Pacientes</h4>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                            onclick="executarAudio();">
                        <i class="fa fa-volume-up text-white"></i></button>
                    <a href="<?= APP_CUIDADOR_URL ?>prontuario.php<?= $userId ? "?cuidador_id=$userId" : '' ?>"
                       id="btn_new_patient"
                       class="btn btn-sm btn-outline-primary<?= $isAdmin && !$userId ? ' disable' : '' ?>">
                        <i class="fa fa-plus"></i> Novo paciente
                    </a>
                </div>
            </div>

            <div class="row my-4">
                <div class="col gap-1 d-inline-flex d-md-none align-self-end">
                    <button type="button" class="btn btn-sm btn-primary p-1">P - Prontuário</button>
                    <button type="button" class="btn btn-sm btn-success p-1">T - Tratamento</button>
                </div>
                <div class="col-auto">
                    <label for="form_patient_status">Status</label>
                    <select id="form_patient_status" name="status"
                            class="form-select form-select-sm form_patient_search rounded-2"
                            onchange="filter_users()">
                        <option value=""<?= $status ? '' : ' selected' ?>>Todos</option>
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

            <?php if ($isAdmin): ?>
                <div class="accordion accordion-flush mb-3" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Filtros
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show"
                             data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="row">
                                    <div class="col-12 col-md-auto mb-3">
                                        <label for="form_patient_state_code">Estado</label>
                                        <select id="form_patient_state_code" name="state_code"
                                                class="form-select form_patient_search"
                                                onchange="filter_users()">
                                            <option value=""<?= $uf ? '' : ' selected' ?>>Todos</option>
                                            <?php foreach ($states as $stateCode): ?>
                                                <option value="<?= $stateCode ?>"<?= $stateCode === $uf ? ' selected' : '' ?>><?= $stateCode ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-12 col-md mb-3">
                                        <label for="form_patient_city_name">Cidade</label>
                                        <select id="form_patient_city_name" name="city_name"
                                                class="form-select form_patient_search"
                                                onchange="filter_users()">
                                            <option value=""<?= $cityName ? '' : ' selected' ?>>Todas</option>
                                            <?php foreach ($cities as $city): ?>
                                                <option value="<?= $city ?>"<?= $city === $cityName ? ' selected' : '' ?>><?= $city ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-12 col-md mb-3">
                                        <label for="form_patient_user_name">Cuidador</label>
                                        <select id="form_patient_user_name" name="user_name"
                                                class="form-select form_patient_search"
                                                onchange="filter_users()">
                                            <option value=""<?= $userName ? '' : ' selected' ?>>Todos</option>
                                            <?php foreach ($users as $user): ?>
                                                <option value="<?= $user ?>"<?= $user === $userName ? ' selected' : '' ?>><?= $user ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-12 col-md-auto mb-3">
                                        <label for="form_patient_status">Status</label>
                                        <select id="form_patient_status" name="status"
                                                class="form-select form_patient_search"
                                                onchange="filter_users()">
                                            <option value=""<?= $status ? '' : ' selected' ?>>Todos</option>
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
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table id="table_pacientes" class="table table-sm w-100">
                    <thead>
                    <tr class="bg-theme">
                        <th scope="col" nowrap>Nome do paciente</th>
                        <th scope="col">Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="outer-tab-1-content" role="tabpanel" aria-labelledby="outer-tab-1-trigger">
            <!-- Inner Tabs -->
            <ul class="nav nav-tabs" id="innerTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="inner-tab-1-trigger" data-bs-toggle="tab"
                            data-bs-target="#inner-tab-1-content" type="button" role="tab"
                            aria-controls="inner-tab-1-content" aria-selected="true">Entradas
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="inner-tab-2-trigger" data-bs-toggle="tab"
                            data-bs-target="#inner-tab-2-content" type="button" role="tab"
                            aria-controls="inner-tab-2-content" aria-selected="false">Saídas
                    </button>
                </li>
            </ul>
            <div class="tab-content" id="innerTabContent">
                <div class="tab-pane fade show active" id="inner-tab-1-content" role="tabpanel"
                     aria-labelledby="inner-tab-1-trigger">
                    <div class="row my-4">
                        <div class="col-12 col-md-auto">
                            <label for="stock_filter_status">Filtrar por status dos lotes</label>
                            <select name="status" id="stock_filter_status" class="form-select"
                                    onchange="filter_stocks()">
                                <option value=""<?= in_array($stockStatus, ['ativos', 'finalizados']) ? '' : ' selected' ?>>
                                    Todos
                                </option>
                                <option value="ativos"<?= $stockStatus === 'ativos' ? ' selected' : '' ?>>Lotes ativos
                                </option>
                                <option value="finalizados"<?= $stockStatus === 'finalizados' ? ' selected' : '' ?>>
                                    Lotes finalizados
                                </option>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                        <div class="col align-self-end">
                            <button type="button" class="btn btn-primary float-end" onclick="add_stock()">Adicionar
                                insumo
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="table_entrance" class="table table-sm w-100">
                            <thead>
                            <tr class="bg-theme">
                                <th scope="col" nowrap>Insumo</th>
                                <th scope="col" nowrap>Custo unitário</th>
                                <th scope="col" nowrap>Custo total</th>
                                <th scope="col" nowrap>Qtde. em estoque</th>
                                <th scope="col" nowrap>Data de validade</th>
                                <th scope="col" nowrap>Lote</th>
                                <th scope="col">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="inner-tab-2-content" role="tabpanel"
                     aria-labelledby="inner-tab-2-trigger">
                    <div class="row my-4">
                        <div class="col">
                            <label for="stock_issue_filter_professional_id">Filtrar por profissional</label>
                            <select name="professional_id" id="stock_issue_filter_professional_id"
                                    class="form-select" onchange="filter_stock_issues()">
                                <option value=""<?= $issueProfessional ? '' : ' selected' ?>>Todos</option>
                                <?php foreach ($issuesProfessionals as $professionalName): ?>
                                    <option value="<?= $professionalName ?>"<?= $professionalName === $issueProfessional ? ' selected' : '' ?>><?= $professionalName ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                        <div class="col">
                            <label for="stock_issue_filter_stock_id">Filtrar por insumo</label>
                            <select name="professional_id" id="stock_issue_filter_stock_id"
                                    class="form-select" onchange="filter_stock_issues()">
                                <option value=""<?= $issueStock ? '' : ' selected' ?>>Todos</option>
                                <?php foreach ($issuesStocks as $stockName): ?>
                                    <option value="<?= $stockName ?>"<?= $stockName === $issueStock ? ' selected' : '' ?>><?= $stockName ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                        <div class="col col-md-auto">
                            <label for="stock_filter_discharge_date">Filtrar por data</label>
                            <input name="expiration_date" id="stock_filter_discharge_date" type="text"
                                   class="form-control text-center date" onchange="filter_stock_issues()"
                                   value="<?= $dischargeDate ?>">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="table_exit" class="table table-sm w-100">
                            <thead>
                            <tr class="bg-theme">
                                <th scope="col" nowrap>Profissional</th>
                                <th scope="col" nowrap>Data</th>
                                <th scope="col" nowrap>Insumo</th>
                                <th scope="col" nowrap>Quantidade</th>
                                <th scope="col" nowrap>Lote</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="modal_stock" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4>Cadastro de insumo/lote</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="form_stock" class="form" action="#" method="post" autocomplete="off">
                                <?php $csrf->echoInputField(); ?>
                                <input type="hidden" name="id" id="id" value="">
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <label for="stock_name">Insumo</label>
                                        <input name="name" id="stock_name" type="text" class="form-control">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-12 col-md">
                                        <label for="stock_status">Status</label>
                                        <select name="status" id="stock_status" class="form-select">
                                            <option value="">selecione...</option>
                                            <option value="Lote ativo">Lote ativo</option>
                                            <option value="Lote finalizado">Lote finalizado</option>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <label for="stock_quantity_in_stock">Quantidade</label>
                                        <input name="quantity_in_stock" id="stock_quantity_in_stock" type="text"
                                               class="form-control">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-12 col-md">
                                        <label for="stock_unit_price">Preço unitário</label>
                                        <input name="unit_price" id="stock_unit_price" type="text" class="form-control">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <label for="stock_expiration_date">Data de validade</label>
                                        <input name="expiration_date" id="stock_expiration_date" type="text"
                                               class="form-control text-center date">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-12 col-md">
                                        <label for="stock_batch">Lote</label>
                                        <input name="batch" id="stock_batch" type="text" class="form-control">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success" id="btn_save_stock"
                                    onclick="save_stock();">
                                Salvar
                            </button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div id="modal_stock_issue" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4>Retirar insumo do estoque</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="form_stock_issue" class="form" action="#" method="post" autocomplete="off">
                                <?php $csrf->echoInputField(); ?>
                                <input type="hidden" name="stock_id" value="">
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <label for="stock_issue_stock_id">Insumo</label>
                                        <input name="name" id="stock_issue_stock_id" type="text" class="form-control"
                                               readonly>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-12 col-md">
                                        <label for="stock_issue_quantity">Quantidade</label>
                                        <input name="quantity" id="stock_issue_quantity" type="text"
                                               class="form-control">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <label for="stock_issue_professional_id">Profissional alocado</label>
                                        <select name="professional_id" id="stock_issue_professional_id"
                                                class="form-select">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md">
                                        <label for="stock_issue_discharge_date">Data</label>
                                        <input name="discharge_date" id="stock_issue_discharge_date" type="text"
                                               class="form-control text-center date">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-12 col-md">
                                        <label for="stock_issue_batch">Lote</label>
                                        <input name="batch" id="stock_issue_batch" type="text" class="form-control">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success" id="btn_save_stock_issue"
                                    onclick="save_stock_issue();">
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
        <div class="tab-pane fade" id="outer-tab-3-content" role="tabpanel" aria-labelledby="outer-tab-3-trigger">
            ...
        </div>
        <div class="tab-pane fade" id="outer-tab-4-content" role="tabpanel" aria-labelledby="outer-tab-4-trigger">
            ...
        </div>
    </div>

</div>

<?php include('scripts_js.php'); ?>

<script>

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

    function filter_users() {
        const uf = $('#form_patient_state_code').val();
        const city = $('#form_patient_city_name').val();
        const user = $('#form_patient_user_name').val();
        const status = $('#form_patient_status').val();
        const q = [];
        let request = '';
        if (uf !== undefined && uf.length > 0) {
            q.push('uf=' + uf.replace(/ /g, '+'));
        }
        if (city !== undefined && city.length > 0) {
            q.push('cidade=' + city.replace(/ /g, '+'));
        }
        if (user !== undefined && user.length > 0) {
            q.push('cuidador=' + user.replace(/ /g, '+'));
        }
        if (status.length > 0) {
            q.push('status=' + status.replace(/ /g, '+'));
        }
        if (q.length > 0) {
            request = '?' + q.join('&');
        }
        window.location = window.location.origin + window.location.pathname + request;
    }

    $('#table_pacientes').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 10,
        paging: <?= count($patients) > 10 ? 'true' : 'false' ?>,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        data: <?= json_encode($patients) ?>,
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

    $('#table_entrance').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 10,
        searching: false,
        paging: false,
        data: <?= json_encode($stocks) ?>,
        columnDefs: [
            {
                width: '50%',
                targets: [0, 5]
            },
            {
                className: 'text-end',
                targets: [1, 2, 3]
            },
            {
                className: 'text-center',
                targets: 4
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    $('#table_exit').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 10,
        searching: false,
        paging: false,
        data: <?= json_encode($stockIssues) ?>,
        columnDefs: [
            {
                width: '40%',
                targets: 0
            },
            {
                width: '30%',
                targets: [2, 4]
            },
            {
                className: 'text-center',
                targets: 1
            },
            {
                className: 'text-end',
                targets: 3
            }
        ]
    });

    function delete_patient(id, label) {
        if (confirm('Deseja realmente excluir o paciente "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deletePatient' ?>',
                type: 'POST',
                data: {id: id},
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o paciente "' + label + '"');
                }
            });
        }
    }

    function add_stock() {
        $('#form_stock')[0].reset();
        clearErrors('#form_stock');
        $('#modal_stock .modal-header h4').text('Cadastrar insumo/lote');
        $('#modal_stock').modal('show');
    }

    function edit_stock(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Stock.php/editStock' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_stock')[0].reset();
                clearErrors('#form_stock');
            },
            success: function (json) {
                fillForm('#form_stock', json);
                $('#modal_stock .modal-header h4').text('Editar insumo/lote');
                $('#modal_stock').modal('show');
            },
            error: () => {
                alert('Insumo "' + label + '"não encontrado.');
            }
        });
    }

    function save_stock() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Stock.php/saveStock' ?>',
            type: 'POST',
            data: $('#form_stock').serialize(),
            success: function (json) {
                if (json.status) {
                    location.reload();
                }
            },
            error: () => {
                alert('Não foi possível salvar o insumo');
            }
        });
    }

    function delete_stock(id, label) {
        if (confirm('Deseja realmente excluir o insumo "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Stock.php/deleteStock' ?>',
                type: 'POST',
                data: {id: id},
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o insumo "' + label + '"');
                }
            });
        }
    }


    function filter_stocks() {
        const status = $('#stock_filter_status').val();
        const q = [];
        let request = '';
        if (status !== undefined && status.length > 0) {
            q.push('status_lote=' + status.replace(/ /g, '+'));
        }
        if (q.length > 0) {
            request = '?' + q.join('&');
        }
        window.location = window.location.origin + window.location.pathname + request;
    }


    function filter_stock_issues() {
        const professional = $('#stock_issue_filter_professional_id').val();
        const stock = $('#stock_issue_filter_stock_id').val();
        const discharge_date = $('#stock_filter_discharge_date').val();
        const q = [];
        let request = '';
        if (professional !== undefined && professional.length > 0) {
            q.push('profissional=' + professional.replace(/ /g, '+'));
        }
        if (stock !== undefined && stock.length > 0) {
            q.push('insumo=' + stock.replace(/ /g, '+'));
        }
        if (discharge_date !== undefined && discharge_date.length > 0) {
            q.push('data_saida=' + discharge_date.replace(/ /g, '+'));
        }
        if (q.length > 0) {
            request = '?' + q.join('&');
        }
        window.location = window.location.origin + window.location.pathname + request;
    }


    function new_stock_issue(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Stock.php/newIssue' ?>',
            type: 'GET',
            data: {stock_id: id},
            beforeSend: () => {
                $('#form_stock_issue')[0].reset();
                clearErrors('#form_stock_issue');
            },
            success: function (json) {
                fillForm('#form_stock_issue', json);
                $('#stock_issue_professional_id').html(json.professionals);
                $('#modal_stock_issue').modal('show');
            },
            error: () => {
                alert('Insumo "' + label + '"não encontrado.');
            }
        });
    }

    function save_stock_issue() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Stock.php/saveIssue' ?>',
            type: 'POST',
            data: $('#form_stock_issue').serialize(),
            success: function (json) {
                if (json.status) {
                    location.reload();
                }
            },
            error: () => {
                alert('Não foi possível salvar a retirada do insumo');
            }
        });
    }

</script>

<?php include('footer.php'); ?>
