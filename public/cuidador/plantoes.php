<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$kw = $_GET['kw'] ?? '';

$statement = $pdo->prepare('SELECT state_code, state_id FROM tbl_states ORDER BY state_code');
$statement->execute();
$rowsEstados = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaEstados = array_column($rowsEstados, 'state_code', 'state_id');
$st = $_GET['st'] ?? $buscaEstados[$_SESSION['user']['state_id']] ?? '';


$statement = $pdo->prepare('SELECT a.city_name, a.city_id 
                                  FROM tbl_cities a
                                  INNER JOIN tbl_states b ON b.state_id = a.state_id
                                  LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                  WHERE b.state_code=? 
                                  ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$st]);
$rowsCidades = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaCidades = array_column($rowsCidades, 'city_name', 'city_id');
$ct = $_GET['ct'] ?? $buscaCidades[$_SESSION['user']['city_id']] ?? '';


$statement = $pdo->prepare('SELECT a.*, b.city_name FROM tbl_caregiver_duties a 
                                   LEFT JOIN tbl_cities b ON b.city_id = a.city_id 
                                   WHERE a.user_id = ?');
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$duties = [];
foreach ($result as $row) {
    $duties[] = [
        date('d/m/Y', strtotime($row['publication_date'])),
        $row['keywords'],
        $row['city_name'],
        $row['phone'],
        '<button onclick="edit_duty(' . $row['id'] . ');" class="btn btn-success btn-sm" title="Editar plantão"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_duty(' . $row['id'] . ');" class="btn btn-danger btn-sm" title="Excluir plantáo"><i class="fa fa-trash"></i></button>'
    ];
}


$statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_code', 'state_id');

?>

    <style>

        .single-blog {
            padding-top: 0 !important;
            padding-bottom: 60px;
        }

        .form-control,
        .bootstrap-tagsinput {
            border: 1px solid<?= '#' . $color_front_end ?>;
            border-radius: .25rem !important;
        }

        .btn.btn-primary {
            border-radius: .25rem !important;
        }

        #home img {
            max-width: 60% !important;
        }

        .bg-area {
            background-image: url('<?= BASE_URL . 'assets/uploads/empresa2.jpg' ?>');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .headline h4 {
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: 600;
            border-bottom: 1px solid<?= '#' . $color_front_end ?>;
        }

        .single-cv {
            border: 1px solid #ddd;
            background: #fff;
            padding: 5px;
        }

        table.dataTable thead {
            background: <?= '#' . $color_front_end ?>;
            color: #fff;
        }

        .table tbody i.fa {
            font-size: 15px;
        }

        .list-group-item {
            padding: .4rem 1.5rem;
            border: 0;
        }

        .list-group-item.active {
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
        }

        div.list-group a.free.active::before {
            position: absolute;
            content: '\47';
            font-family: Fontawesome, sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: #fff;
            padding: 0 8px;
        }

        div.list-group a.free::before {
            position: absolute;
            content: '\47';
            font-family: Fontawesome, sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: <?= '#' . $color_front_end ?>;
            padding: 0 8px;
        }

        div.list-group a.active::before {
            position: absolute;
            content: '\f155';
            font-family: Fontawesome, sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: #fff;
            padding: 0 8px;
        }

        div.list-group a::before {
            position: absolute;
            content: '\f155';
            font-family: Fontawesome, sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: <?= '#' . $color_front_end ?>;
            padding: 0 8px;
        }

        div.single-cv small {
            font-size: 12px;
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
        }

        .tab-pane h2 {
            margin-top: 10px;
            margin-bottom: 30px;
        }

        .btn-primary,
        .btn-primary:hover {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
            border-radius: 0;
        }

        .checkbox-inline input[type="checkbox"], .radio-inline input[type="radio"] {
            margin: -10px 0 0 -20px;
        }

        .form-group textarea {
            height: auto;
        }

        .input-group-addon:first-child {
            border-radius: 0;
        }

        .table-responsive {
            margin-top: 15px;
            padding: 5px 0 15px;
        }

        #letter_offer label.btn {
            margin-bottom: 4px;
            padding: 0.25rem 0.5rem;
        }

        @media only screen and (max-width: 767px) {
            body {
                font-size: .8rem;
            }

            .card .tab-content .tab-pane h4 {
                font-size: 1.25rem;
            }

            .modal-dialog {
                padding-left: 5px;
                padding-right: 5px;
            }
        }

        .plan, .plan a {
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
        }

        #myTab li a .d-none {
            font-weight: bold;
            font-size: 1.25rem;
        }

        #myTab li a .d-block {
            font-weight: bold;
            font-size: 1.05rem;
        }

        #myTab li a.active {
            border-top: 1px solid;
            border-right: 1px solid;
            border-left: 1px solid;
        }

        #myTab li a:not(.active) {
            border-bottom: 1px solid;
        }

    </style>

    <audio id="background_music">
        <source src="<?= BASE_URL . 'media/OrientacoesCuidador.mp3' ?>" type="audio/mpeg">
        Seu navegador não suporta o elemento de áudio.
    </audio>
    <br>

    <div class="container">
        <div class="row">
            <div class="col">
                <h4 class="patient_name color-theme fw-bold">
                    Central de Plantões
                </h4>
            </div>
            <div class="col-auto align-self-end text-end mb-2">
                <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                        onclick="executarAudio();">
                    <i class="fa fa-volume-up text-white"></i></button>
                <a href="<?= APP_CUIDADOR_URL ?>index.php" class="btn btn-sm btn-primary">
                    <i class="fa fa-arrow-left"></i> Acompanhados
                </a>
            </div>
        </div>
        <br>

        <ul class="nav nav-tabs nav-fill" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button"
                   role="tab" aria-controls="home" aria-selected="true">
                    <span class="d-block d-sm-none">Procurar</span>
                    <span class="d-none d-sm-block">Procurar plantões</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button"
                   role="tab" aria-controls="profile" aria-selected="false">
                    <span class="d-block d-sm-none">Cadastrar</span>
                    <span class="d-none d-sm-block">Cadastrar plantões</span>
                </a>
            </li>
        </ul>

        <br>

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <div class="row">
                    <div class="col-12 col-md">
                        <div class="row">
                            <div class="col">
                                <label for="office">Digite sua atividade (cuidador, enfermeiro, dentista,
                                    médico...)</label>
                                <input autocomplete="off" type="text" id="office"
                                       class="form-control" placeholder="Todas"
                                       value="<?= $kw ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-auto align-self-end">
                                <button type="button" class="btn btn-default" onclick="fill_via_localization();"
                                        title="Clique para preencher os campos com a sua localização atual"
                                        style="border: 1px solid <?= '#' . $color_front_end ?>">
                                    <i class="fa fa-map-marker"></i>
                                </button>
                            </div>
                            <div class="col-auto">
                                <label for="st">Estado</label>
                                <select id="st" class="form-select"
                                        onchange="search_cities_shifts();">
                                    <option value="" <?= strlen($st) == 0 ? 'selected' : '' ?>>Todos</option>
                                    <?php foreach ($buscaEstados as $buscaEstado): ?>
                                        <option value="<?= $buscaEstado ?>" <?= $st === $buscaEstado ? 'selected' : '' ?>><?= $buscaEstado ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col">
                                <label for="ct">Cidade</label>
                                <select id="ct" class="form-select">
                                    <option value="" <?= strlen($ct) == 0 ? 'selected' : '' ?>>Todas</option>
                                    <?php foreach ($buscaCidades as $buscaCidade): ?>
                                        <option value="<?= $buscaCidade ?>" <?= $ct === $buscaCidade ? 'selected' : '' ?>><?= $buscaCidade ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <br>
                                <button type="button" class="btn btn-primary" onclick="search_duties();">
                                    Procurar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 text-center col-md d-none d-md-block">
                        <img src="<?= BASE_URL . 'assets/uploads/Plantoes.jpg' ?>" alt="">
                    </div>
                </div>
            </div>

            <div class="tab-pane" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="row justify-content-between my-3">
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-vis" type="checkbox" id="toggle_vis_city" value="2">
                            <label class="form-check-label" for="toggle_vis_city">
                                Exibir cidade
                            </label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-sm ml-1 btn-primary d-flex float-right align-items-center"
                                onclick="add_duty()">
                            <i class="fa fa-plus"></i>&nbsp;Novo plantão
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="table_plantoes" class="table table-sm w-100">
                        <thead>
                        <tr class="bg-theme">
                            <th scope="col">Publicação</th>
                            <th scope="col">Profissional</th>
                            <th scope="col">Cidade</th>
                            <th scope="col" class="d-none d-md-inline-block" id="col_phone">Telefone</th>
                            <th scope="col">Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <div id="modal_duty" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="col">Adicionar plantão</h4>
                    <div class="align-self-end">
                        <button type="button" class="btn btn-success" id="btn_save_duty" onclick="save_duty();">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Cancelar
                        </button>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form_duty" class="form" action="#" method="post" autocomplete="off">
                        <?php $csrf->echoInputField(); ?>
                        <input type="hidden" name="id" id="id" value="">
                        <input type="hidden" name="type" id="type" value="Texto">
                        <!--<div class="row justify-content-center">
                            <div class="col-auto">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="type_default"
                                           value="Padrão" checked>
                                    <label class="form-check-label" for="type_default">Anúncio formato padrão</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="type_text"
                                           value="Texto">
                                    <label class="form-check-label" for="type_text">Anúncio formato texto</label>
                                </div>
                            </div>
                        </div>
                        <hr>-->
                        <div class="row">
                            <div class="col-12 col-md-auto">
                                <label for="state_id">Estado</label>
                                <select name="state_id" id="state_id" class="form-select"
                                        onchange="search_cities();">
                                    <option value="">selecione...</option>
                                    <?php foreach ($states as $stateId => $stateCode): ?>
                                        <option value="<?= $stateId ?>"><?= $stateCode ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-12 col-md">
                                <label for="city_id">Cidade</label>
                                <select name="city_id" id="city_id" class="form-select">
                                    <option value="">selecione...</option>
                                </select>
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="zip_code">CEP</label>
                                <input name="zip_code" id="zip_code" type="text" class="form-control zip_code">
                                <span class="help-block text-danger"></span>
                            </div>
                            <!--<div class="col">
                                <label for="desired_professional">Profissional desejado(a)</label>
                                <input name="desired_professional" id="desired_professional" type="text"
                                       class="form-control">
                                <span class="help-block text-danger"></span>
                            </div>-->
                            <div class="col-12 col-md-3">
                                <label for="publication_date">Data de publicação</label>
                                <input name="publication_date" id="publication_date" type="text"
                                       class="form-control text-center flatpickr">
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <label for="keywords">Palavras-chave (cuidador, enfermeiro, dentista, médico,
                                    etc.)</label>
                                <input name="keywords" id="keywords" type="text" class="form-control tagsinput">
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <label for="contractor_name">Contratante</label>
                                <input name="contractor_name" id="contractor_name" type="text" class="form-control">
                                <span class="help-block text-danger"></span>
                            </div>
                            <!--<div class="col-auto">
                                <label for="contractor_type">Tipo de contratante</label>
                                <select name="contractor_type" id="contractor_type" class="form-select">
                                    <option value="">selecione...</option>
                                </select>
                                <span class="help-block text-danger"></span>
                            </div>-->
                        </div>
                        <!--<div class="row">
                            <div class="col-auto">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">selecione...</option>
                                </select>
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-auto">
                                <label for="working_day">Jornada de trabalho</label>
                                <select name="working_day" id="working_day" class="form-select">
                                    <option value="">selecione...</option>
                                </select>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>-->
                        <div class="row">
                            <div class="col-12 col-md">
                                <label for="email">E-mail para contato</label>
                                <input name="email" id="email" type="text" class="form-control">
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-12 col-md">
                                <label for="phone">Telefone para contato</label>
                                <input name="phone" id="phone" type="text" class="form-control">
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <!--                        <div id="form_default">-->
                        <!--<div class="row">
                            <div class="col">
                                <label for="contact_people">Pessoas de contato</label>
                                <input name="contact_people" id="contact_people" type="text" class="form-control">
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>-->
                        <!--<div class="row">
                            <div class="col-12">
                                <label for="activities">Descrição das atividades</label>
                                <textarea id="activities" name="activities" class="form-control"
                                          rows="3"></textarea>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>-->
                        <!--<div class="row">
                            <div class="col-12">
                                <label for="experiences">Experiência prática requerida</label>
                                <textarea id="experiences" name="experiences" class="form-control"
                                          rows="3"></textarea>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>-->
                        <!--                        </div>-->
                        <!--                        <div id="form_text">-->
                        <div class="row">
                            <div class="col">
                                <label for="text_description">Copia texto ou imagem no campo abaixo</label>
                                <textarea class="form-control" name="text_description" id="text_description"
                                          rows="20"></textarea>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <!--                        </div>-->
                    </form>
                </div>
                <!--<div class="modal-footer">
                    <button type="button" class="btn btn-success" id="btn_save_duty" onclick="save_duty();">
                        Salvar
                    </button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                </div>-->
            </div>
        </div>
    </div>

<?php include('scripts_js.php'); ?>

    <script>

        $(document).ready(function () {
            $('#text_description').summernote({
                height: 300
            });

            $('input.toggle-vis').on('change', function () {
                const values = $(this).val().split(',');
                values.forEach(value => {
                    let column = table_plantoes.column(value);
                    column.visible(!column.visible());
                });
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

        // $('#form_duty [name="type"]').on('change', function () {
        //     change_type();
        // });

        // $('.zip_code').inputmask({mask: '99999-999', greedy: false});

        // function change_type() {
        //     if ($('#type_text').is(':checked')) {
        //         $('#form_text').show();
        //         $('#form_default').hide();
        //     } else {
        //         $('#form_text').hide();
        //         $('#form_default').show();
        //     }
        // }

        const fp = flatpickr('.flatpickr', {
            altFormat: 'd/m/Y',
            dateFormat: 'Y-m-d',
            altInput: true,
            static: true,
            locale: 'pt'
        });

        let table_plantoes = $('#table_plantoes').DataTable({
            info: false,
            lengthChange: false,
            paging: false,
            iDisplayLength: 50,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($duties) ?>,
            columnDefs: [
                {
                    className: 'text-center',
                    targets: 0
                },
                {
                    width: '80%',
                    targets: [1, 2]
                },
                {
                    visible: document.getElementById('toggle_vis_city').checked,
                    className: 'text-nowrap',
                    targets: 2
                },
                {
                    className: 'd-none d-md-inline-block',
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

        function add_duty() {
            $('#form_duty')[0].reset();
            clearErrors('#form_duty');
            $('#id').val('');
            // change_type();
            search_cities();
            $('#keywords').tagsinput('removeAll');
            $('#text_description').summernote('code', '<p><br></p>');
            $('#modal_duty .modal-header h4').text('Adicionar plantão');
            $('#modal_duty').modal('show');
        }

        function edit_duty(id, label) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Duty.php/editDuty' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: () => {
                    $('#form_duty')[0].reset();
                    clearErrors('#form_duty');
                    $('#id').val('');
                },
                success: function ({cities, data}) {
                    $('#city_id').html(cities);
                    fp.setDate(data.publication_date);
                    fillForm('#form_duty', data);
                    $('#keywords').tagsinput('removeAll');
                    data.keywords.split(',').forEach(function (v) {
                        $('#keywords').tagsinput('add', v);
                    })
                    $('#text_description').summernote('code', data.text_description);
                    // change_type();
                    $('#modal_duty .modal-header h4').text('Editar plantão');
                    $('#modal_duty').modal('show');
                },
                error: () => {
                    alert('Plantão "' + label + '"não encontrado.');
                }
            });
        }

        function search_cities() {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Duty.php/searchCities' ?>',
                type: 'GET',
                data: {state_id: $('#state_id').val()},
                beforeSend: function () {
                    $('#state_id, #city_id').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#city_id').html(cities);
                },
                complete: function () {
                    $('#state_id, #city_id').prop('disabled', false);
                }
            });
        }

        function save_duty() {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Duty.php/saveDuty' ?>',
                type: 'POST',
                data: $('#form_duty').serialize(),
                beforeSend: function () {
                    $('#btn_save_duty').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        alert(json.message);
                        $('#modal_duty').modal('hide');
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_duty [name="' + key + '"]';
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
                    $('#btn_save_duty').prop('disabled', false);
                }
            });
        }

        function delete_duty(id, label) {
            if (confirm('Deseja realmente excluir a atividade "' + label + '"?')) {
                $.ajax({
                    url: '<?= APP_CUIDADOR_URL . 'Duty.php/deleteDuty' ?>',
                    type: 'POST',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        }
                    },
                    error: () => {
                        alert('Não foi possível excluir o plantão "' + label + '"');
                    }
                });
            }
        }

        function search_duties() {
            let kw = $('#office').val();
            let st = $('#st').val();
            let ct = $('#ct').val();
            let lc = $('#lc').val();
            window.location.href = '<?= APP_CUIDADOR_URL ?>' + 'lista-de-plantoes.php?kw=' + kw + '&st=' + st + '&ct=' + ct + '&lc=' + lc + '&p=1';
        }

    </script>

<?php include('footer.php'); ?>