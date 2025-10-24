<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 * @var string $bg
 */

$uf = $_REQUEST['uf'] ?? '';
$id = $_REQUEST['id'] ?? 0 ?? '';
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

$statement = $pdo->prepare("SELECT name FROM tbl_patients WHERE id = ?");
$statement->execute([$id]);
$patient = $statement->fetch(PDO::FETCH_ASSOC);

$statement = $pdo->prepare("SELECT a.*, b.name AS professional_name,
                                          DATE_FORMAT(a.start_date, '%d/%m/%Y') AS start_date_de,
                                          DATE_FORMAT(a.end_date, '%d/%m/%Y') AS end_date_de
                                  FROM tbl_patient_interventions a
                                  INNER JOIN tbl_patients a2 ON a2.id = a.patient_id
                                  INNER JOIN tbl_user b ON b.id = a.professional_id
                                  LEFT JOIN tbl_states c ON c.state_id = b.state_id
                                  LEFT JOIN tbl_cities d ON d.city_id = b.city_id
                                  WHERE a.patient_id = ? AND (a.status=? OR CHAR_LENGTH('$status') = 0) AND " .
        ($isAdmin ? "(b.name=? OR CHAR_LENGTH('$userName') = 0) AND 
        (c.state_code=? OR CHAR_LENGTH('$uf') = 0) AND 
        (d.city_name=? OR CHAR_LENGTH('$cityName') = 0)" : 'a.professional_id=?'));
$statement->execute($isAdmin ? [$id, $status, $userName, $uf, $cityName] : [$id, $status, $_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$patients = [];
foreach ($result as $row) {

    $patients[] = [
            $row['intervention_number'],
            $row['status'],
            $row['professional_name'],
            $row['start_date_de'],
            $row['end_date_de'],
            ($isAdmin ? ' <button onclick="edit_intervention(' . $row['id'] . ', \'' . $row['intervention_number'] . '\');" class="btn btn-primary btn-sm table_btn" title="Editar intervenção"><i class="fa fa-pencil"></i></button> ' : '') .
            '<a href="' . APP_CUIDADOR_URL . 'prontuario?id=' . $row['id'] . '" class="btn btn-primary btn-sm table_btn" title="Editar cadastro"><span class="d-md-none">P</span><span class="d-none d-md-block">Prontuário</span></a>
             <a href="' . APP_CUIDADOR_URL . 'tratamento?id=' . $row['id'] . '" class="btn btn-success btn-sm table_btn" title="Atendimento"><span class="d-md-none">T</span><span class="d-none d-md-block">Atendimentos</span></a>' .
            ($isAdmin ? ' <button onclick="delete_intervention(' . $row['id'] . ', \'' . $row['intervention_number'] . '\');" class="btn btn-danger btn-sm table_btn" title="Excluir intervenção"><i class="fa fa-trash"></i></button> ' : '') .
            ' <a href="' . APP_CUIDADOR_URL . 'prontuario?id=' . $row['id'] . '" class="btn btn-primary btn-sm table_btn" title="Editar cadastro"><span class="d-md-none">P</span><span class="d-none d-md-block">Imprimir</span></a>'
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
    <div class="row my-4">
        <div class="col">
            <h4 class="color-theme fw-bold">Intervenções de <?= $patient['name'] ?></h4>
        </div>
        <div class="col-auto">
            <a href="<?= APP_CUIDADOR_URL . 'index.php' ?>" class="btn btn-sm btn-primary">
                <i class="fa fa-arrow-left"></i> Pacientes
            </a>
            <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                    onclick="executarAudio();">
                <i class="fa fa-volume-up text-white"></i></button>
            <button type="button" id="btn_new_intervention" onclick="add_intervention()"
                    class="btn btn-sm btn-outline-primary<?= $isAdmin && !$userId ? ' disable' : '' ?>">
                <i class="fa fa-plus"></i> Nova intervenção
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table id="table_pacientes" class="table table-sm w-100">
            <thead>
            <tr class="bg-theme">
                <th scope="col">Nº intervenção</th>
                <th scope="col">Status</th>
                <th scope="col">Profissional</th>
                <th scope="col" nowrap>Data de início</th>
                <th scope="col" nowrap>Data de término</th>
                <th scope="col">Ações</th>
            </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <div id="modal_intervention" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Cadastro de intervenção</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form_intervention" class="form" action="#" method="post" autocomplete="off">
                        <?php $csrf->echoInputField(); ?>
                        <input type="hidden" name="id" id="id" value="">
                        <input type="hidden" name="patient_id" id="patient_id" value="<?= $id ?>">
                        <div class="row">
                            <div class="col-12 col-md">
                                <label for="intervention_number">Número da intervenção</label>
                                <input name="intervention_number" id="intervention_number" type="text"
                                       class="form-control">
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-12 col-md">
                                <label for="intervention_status">Status</label>
                                <select name="status" id="intervention_status" class="form-select">
                                    <option value="">selecione...</option>
                                    <option value="Ativo">Ativo</option>
                                    <option value="Finalizado">Finalizado</option>
                                </select>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md">
                                <label for="professional_id">Profissional alocado</label>
                                <select name="professional_id" id="professional_id" class="form-select">
                                    <option value="">selecione...</option>
                                </select>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md">
                                <label for="start_date">Data de início</label>
                                <input name="start_date" id="start_date" type="text"
                                       class="form-control text-center date">
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-12 col-md">
                                <label for="end_date">Data de término</label>
                                <input name="end_date" id="end_date" type="text" class="form-control text-center date">
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <label for="observations">Observações</label>
                                <textarea class="form-control" name="observations" id="observations"
                                          rows="5"></textarea>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="btn_save_intervention"
                            onclick="save_intervention();">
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
                className: 'text-center',
                targets: 0
            },
            {
                width: '100%',
                targets: 2
            },
            {
                className: 'text-center text-nowrap mx-2',
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('padding', '.25rem 1rem')
                },
                targets: [3, 4]
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function add_intervention() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/newIntervention' ?>',
            type: 'GET',
            beforeSend: () => {
                $('#form_intervention')[0].reset();
                clearErrors('#form_intervention');
            },
            success: function ({professionals}) {
                $('#professional_id').html(professionals);
                $('#modal_intervention .modal-header h4').text('Cadastro de intervenção');
                $('#modal_intervention').modal('show');
            },
            error: () => {
                alert('Intervenção "' + label + '"não encontrada.');
            }
        });
    }

    function edit_intervention(id, label) {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/editIntervention' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: () => {
                $('#form_intervention')[0].reset();
                clearErrors('#form_intervention');
            },
            success: function (json) {
                fillForm('#form_intervention', json);
                $('#professional_id').html(json.professionals);
                $('#modal_intervention .modal-header h4').text('Editar intervenção');
                $('#modal_intervention').modal('show');
            },
            error: () => {
                alert('Intervenção "' + label + '"não encontrada.');
            }
        });
    }

    function save_intervention() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/saveIntervention' ?>',
            type: 'POST',
            data: $('#form_intervention').serialize(),
            success: function (json) {
                if (json.status) {
                    location.reload();
                }
            },
            error: () => {
                alert('Não foi possível salvar a intervenção');
            }
        });
    }

    function delete_intervention(id, label) {
        if (confirm('Deseja realmente excluir a intervenção "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deleteIntervention' ?>',
                type: 'POST',
                data: {id: id},
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    }
                },
                error: () => {
                    alert('Não foi possível excluir a intervenção "' + label + '"');
                }
            });
        }
    }

</script>

<?php include('footer.php'); ?>
