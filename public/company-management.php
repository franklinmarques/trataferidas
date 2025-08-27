<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 */

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$search_photo = $row['search_photo'];
$color_front_end = $row['color_front_end'] ?? '000';

$languageList = [
    'af' => 'Africâner',
    'ar' => 'Arábico',
    'az' => 'Azerbaijano',
    'bg' => 'Búlgaro',
    'bn' => 'Bengali',
    'bs' => 'Bósnio',
    'ca' => 'Catalão',
    'cs' => 'Tcheco',
    'cy' => 'Galês',
    'da' => 'Dinamarquês',
    'de' => 'Alemão',
    'el' => 'Grego',
    'en' => 'Inglês',
    'eo' => 'Esperanto',
    'es' => 'Espanhol',
    'et' => 'Estoniano',
    'eu' => 'Basco',
    'fa' => 'Persa',
    'fi' => 'Finlandês',
    'fo' => 'Faroês',
    'fr' => 'Francês',
    'gl' => 'Galego',
    'gn' => 'Guarani',
    'gu' => 'Guzerate',
    'he' => 'Hebraico',
    'hi' => 'Hindi',
    'hr' => 'Croata',
    'hu' => 'Húngaro',
    'id' => 'Indonésio',
    'is' => 'Islandês',
    'it' => 'Italiano',
    'ja' => 'Japonês',
    'ka' => 'Georgiano',
    'km' => 'Khmer',
    'ko' => 'Coreano',
    'ku' => 'Curdo',
    'la' => 'Latin',
    'lt' => 'Lituano',
    'lv' => 'Letão',
    'mk' => 'Macedônio',
    'mn' => 'Mongol',
    'ms' => 'Malaio',
    'nl' => 'Flamengo',
    'no' => 'Norueguês',
    'oc' => 'Occitano',
    'pl' => 'Polonês',
    'pt' => 'Português',
    'ro' => 'Romeno',
    'ru' => 'Russo',
    'si' => 'Cingalês',
    'sk' => 'Eslovaco',
    'sl' => 'Esloveno',
    'sq' => 'Albanês',
    'sr' => 'Sérvio',
    'sv' => 'Sueco',
    'th' => 'Tailandês',
    'tr' => 'Turco',
    'tt' => 'Tártaro',
    'ug' => 'Uigur',
    'uk' => 'Ucraniano',
    'uz' => 'Uzbeque',
    'vi' => 'Vietnamita',
    'zh' => 'Chinês',
    'cmn' => 'Mandarin'
];
sort($languageList);

$months = [
    '01' => 'Janeiro',
    '02' => 'Fevereiro',
    '03' => 'Março',
    '04' => 'Abril',
    '05' => 'Maio',
    '06' => 'Junho',
    '07' => 'Julho',
    '08' => 'Agosto',
    '09' => 'Setembro',
    '10' => 'Outubro',
    '11' => 'Novembro',
    '12' => 'Dezembro'
];
$optionMonths = '<option value="">Selecione...</option>' . "\n";
foreach ($months as $month => $monthName) {
    $optionMonths .= '<option value="' . $month . '">' . $monthName . '</option>' . "\n";
}


$statement = $pdo->prepare("SELECT * FROM tbl_curriculum_vitae WHERE user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$curriculumVitae = $statement->fetch(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_cv_professional_experience WHERE cv_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$professionalExperience = [];
foreach ($result as $row) {
    $professionalExperience[] = [
        $row['company_name'],
        implode('/', array_filter([$months[$row['start_month']], $row['start_year']])),
        implode('/', array_filter([$months[$row['end_month']] ?? '', $row['end_year']])),
        $row['actual_job'] ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
        $row['hide_for_companies'] ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
        '<button class="btn btn-info btn-sm" onclick="edit_professional_experience(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_experience(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}


$levelAcademicTraining = [
    '0' => 'Fundamental',
    '1' => 'Médio',
    '2' => 'Superior',
    '3' => 'Pós-Graduação',
    '4' => 'Mestrado',
    '5' => 'Doutorado'
];

$statusAcademicTraining = [
    '0' => 'Cursando',
    '1' => 'Concluído',
    '-1' => 'Trancado'
];

$statement = $pdo->prepare("SELECT * FROM tbl_cv_academic_training WHERE cv_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$academicTraining = [];
foreach ($result as $row) {
    $academicTraining[] = [
        $row['institution_name'],
        $levelAcademicTraining[$row['level']] ?? null,
        implode('/', array_filter([$months[$row['start_month']], $row['start_year']])),
        implode('/', array_filter([$months[$row['end_month']] ?? '', $row['end_year']])),
        $statusAcademicTraining[$row['status']] ?? null,
        '<button class="btn btn-info btn-sm" onclick="edit_academic_training(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_academic_training(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}


$levelLanguage = [
    '0' => 'Básico',
    '1' => 'Intermediário',
    '2' => 'Avançado',
    '3' => 'Fluente'
];

$statement = $pdo->prepare("SELECT * FROM tbl_cv_languages WHERE cv_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$language = [];
foreach ($result as $row) {
    $language[] = [
        $languageList[$row['language']] ?? null,
        $levelLanguage[$row['level']] ?? null,
        '<button class="btn btn-info btn-sm" onclick="edit_language(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_language(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}

?>

<style>

    .single-cv {
        border: 1px solid #ddd;
        background: #fff;
        padding: 15px;
        margin-top: 10px;
    }

    .list-group-item {
        padding: .2rem 1.5rem;
        border: 0;
    }

    table.dataTable thead {
        background: <?= '#' . $color_front_end ?>;
        color: #fff;
    }

    .table tbody i.fa {
        font-size: 15px;
    }

    .nav-pills > li.active > a, .nav-pills > li.active > a:focus, .nav-pills > li.active > a:hover {
        color: #fff;
        background-color: <?= '#' . $color_front_end ?>;
        border-radius: 0;
    }

    .nav .nav-pills ul li a:hover {
        color: <?= '#' . $color_front_end ?>;
    }

    form .btn-primary, form .btn-primary:hover {
        color: #fff;
        background-color: <?= '#' . $color_front_end ?>;
        border-radius: 0;
    }

    .checkbox-inline input[type="checkbox"], .radio-inline input[type="radio"] {
        margin: -10px 0 0 -20px;
    }

    .form-group textarea {
        height: auto;
    }

    .btn-default {
        -webkit-transition: all 0.4s ease;
        transition: all 0.4s ease;
        border-radius: 0;
        padding: 10px 20px;
    }

    .input-group-addon:first-child {
        border-radius: 0;
    }

    @media only screen and (max-width: 767px) {

        .list-group-item {
            padding: .2rem 1.5rem;
        }
    }

    .list-group-item.active {
        background-color: <?= '#' . $color_front_end ?>;
        border-color: <?= '#' . $color_front_end ?>;
    }

</style>


<div class="single-blog bg-area">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 col-sm-3">
                <div class="single-cv">
                    <div class="list-group collapse show list-group-flush" id="list-tab" role="tablist">
                        <a class="list-group-item list-group-item-action active" id="tab_1" data-bs-toggle="list"
                           href="#tab_pane_1" role="tab" aria-controls="tab_pane_1">1. Anuncie vagas</a>
                        <a class="list-group-item list-group-item-action" id="tab_2" data-bs-toggle="list"
                           href="#tab_pane_2" role="tab" aria-controls="tab_pane_2">2. Contrate profissionais</a>
                        <a class="list-group-item list-group-item-action" id="tab_3" data-bs-toggle="list"
                           href="#tab_pane_3" role="tab" aria-controls="tab_pane_3">3. Encontre clientes</a>
                        <a class="list-group-item list-group-item-action" id="tab_4" data-bs-toggle="list"
                           href="#tab_pane_4" role="tab" aria-controls="tab_pane_4">4. Cadastre ofertas</a>
                        <a class="list-group-item list-group-item-action" id="tab_5" data-bs-toggle="list"
                           href="#tab_pane_5" role="tab" aria-controls="tab_pane_5">5. Faça orçamentos</a>
                        <a class="list-group-item list-group-item-action" id="tab_6" data-bs-toggle="list"
                           href="#tab_pane_6" role="tab" aria-controls="tab_pane_6">6. Marketing nas redes</a>
                        <a class="list-group-item list-group-item-action" id="tab_7" data-bs-toggle="list"
                           href="#tab_pane_7" role="tab" aria-controls="tab_pane_7">7. Divulgue produtos</a>
                        <a class="list-group-item list-group-item-action" id="tab_8" data-bs-toggle="list"
                           href="#tab_pane_8" role="tab" aria-controls="tab_pane_8">8. Atualize cadastro</a>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-9">
                <div class="single-cv">

                    <div class="tab-content">

                        <div class="tab-pane active show" id="tab_pane_1" role="tabpanel" aria-labelledby="tab_1">
                            <form id="form_identification" class="form" enctype="multipart/form-data">
                                <?php $csrf->echoInputField(); ?>
                                <input type="hidden" name="user_id"
                                       value="<?= $curriculumVitae['user_id'] ?? '' ?>">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-3">
                                        <label for="cpf">CPF*</label>
                                        <input type="text" class="form-control cpf" name="cpf" id="cpf"
                                               placeholder="CPF"
                                               value="<?= $curriculumVitae['cpf'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-5">
                                        <label for="">Foto</label>
                                        <input type="file" name="foto"
                                               value="<?= $curriculumVitae['photo'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-5">
                                        <label for="name">Nome*</label>
                                        <input type="text" class="form-control" name="name" id="name"
                                               placeholder="Nome"
                                               value="<?= $curriculumVitae['name'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-7">
                                        <label for="last_name">Sobrenome*</label>
                                        <input type="text" class="form-control" name="last_name" id="last_name"
                                               placeholder="Sobrenome"
                                               value="<?= $curriculumVitae['last_name'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-3">
                                        <label for="birth_date">Data de nascimento*</label>
                                        <input type="text" class="form-control text-center date" name="birth_date"
                                               id="birth_date" placeholder="dd/mm/aaaa"
                                               value="<?= !empty($curriculumVitae['birth_date']) ? date('d/m/Y', strtotime($curriculumVitae['birth_date'])) : '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-2">
                                        <label for="gender">Sexo*</label>
                                        <select class="form-select" name="gender" id="gender">
                                            <option value="">Selecione...</option>
                                            <option value="M"<?= ($curriculumVitae['gender'] ?? '') === 'M' ? ' selected' : '' ?>>
                                                Masculino
                                            </option>
                                            <option value="F"<?= ($curriculumVitae['gender'] ?? '') === 'F' ? ' selected' : '' ?>>
                                                Feminino
                                            </option>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-3">
                                        <label for="marital_status">Estado civil</label>
                                        <select class="form-select" name="marital_status" id="marital_status">
                                            <option value=""<?= ($curriculumVitae['marital_status'] ?? '') === '' ? ' selected' : '' ?>>
                                                selecione...
                                            </option>
                                            <option value="Solteiro(a)"<?= ($curriculumVitae['marital_status'] ?? '') === 'Solteiro(a)' ? ' selected' : '' ?>>
                                                Solteiro(a)
                                            </option>
                                            <option value="Casado(a)"<?= ($curriculumVitae['marital_status'] ?? '') === 'Casado(a)' ? ' selected' : '' ?>>
                                                Casado(a)
                                            </option>
                                            <option value="Separado(a)"<?= ($curriculumVitae['marital_status'] ?? '') === 'Separado(a)' ? ' selected' : '' ?>>
                                                Separado(a)
                                            </option>
                                            <option value="Divorciado(a)"<?= ($curriculumVitae['marital_status'] ?? '') === 'Divorciado(a)' ? ' selected' : '' ?>>
                                                Divorciado(a)
                                            </option>
                                            <option value="Viúvo(a)"<?= ($curriculumVitae['marital_status'] ?? '') === 'Viúvo(a)' ? ' selected' : '' ?>>
                                                Viúvo(a)
                                            </option>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-3">
                                        <br>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="user_handicapped"
                                                       value="1"<?= !empty($curriculumVitae['user_handicapped']) ? ' checked' : '' ?>>
                                                Portador de deficiência
                                                <span class="help-block text-danger"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <button type="button" class="btn btn-primary"
                                                onclick="save_identification();">
                                            Salvar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_2" role="tabpanel" aria-labelledby="tab_2">
                            <form id="form_localization" class="form" method="post">
                                <input type="hidden" name="user_id"
                                       value="<?= $curriculumVitae['user_id'] ?? '' ?>">
                                <div class="row">
                                    <div class="col-xs-6 col-sm-2">
                                        <label for="zip_code">CEP*</label>
                                        <input type="text" class="form-control zip_code" name="zip_code"
                                               id="zip_code" value="<?= $curriculumVitae['zip_code'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-6 col-sm-2">
                                        <label>&nbsp;</label>
                                        <button id="btn_find_zip_code" type="button"
                                                class="btn btn-sm btn-default text-nowrap"
                                                onclick="find_zip_code()"><i class="fa fa-search"></i> Buscar CEP
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="address">Endereço*</label>
                                        <input type="text" class="form-control" name="address" id="address"
                                               value="<?= $curriculumVitae['address'] ?? '' ?>"
                                               placeholder="Logradouro (rua, avenida, travessa, etc)">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-2">
                                        <label for="number">Número</label>
                                        <input type="text" class="form-control number" name="number" id="number"
                                               value="<?= $curriculumVitae['number'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-4">
                                        <label for="complement">Complemento</label>
                                        <input type="text" class="form-control" name="complement" id="complement"
                                               value="<?= $curriculumVitae['complement'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-6">
                                        <label for="district">Bairro</label>
                                        <input type="text" class="form-control" name="district" id="district"
                                               value="<?= $curriculumVitae['district'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-6">
                                        <label for="city">Cidade*</label>
                                        <input type="text" class="form-control" name="city" id="city"
                                               value="<?= $curriculumVitae['city'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-6">
                                        <label for="state">Estado*</label>
                                        <input type="text" class="form-control" name="state" id="state"
                                               value="<?= $curriculumVitae['state'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-6">
                                        <label for="country">País*</label>
                                        <input type="text" class="form-control" name="country" id="country"
                                               value="<?= $curriculumVitae['country'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-4">
                                        <label for="phone_number">Telefone</label>
                                        <input type="text" class="form-control" name="phone_number"
                                               id="phone_number"
                                               value="<?= $curriculumVitae['phone_number'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-4">
                                        <label for="cell_phone_number">Celular</label>
                                        <input type="text" class="form-control" name="cell_phone_number"
                                               id="cell_phone_number"
                                               value="<?= $curriculumVitae['cell_phone_number'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-4">
                                        <br>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="whatsapp_notifications"
                                                       value="1"<?= !empty($curriculumVitae['whatsapp_notifications']) ? ' checked' : '' ?>>
                                                Notificações via WhatsApp
                                                <span class="help-block text-danger"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <button type="button" class="btn btn-primary"
                                                onclick="save_localization();">Salvar
                                        </button>
                                    </div>
                                </div>

                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_3" role="tabpanel" aria-labelledby="tab_3">
                            <div class="row">
                                <div class="col-xs-12">
                                    <button type="button" class="btn btn-default" data-bs-toggle="modal"
                                            data-bs-target="#modal_professional_experience"><i
                                                class="fa fa-plus"></i>
                                        Adicionar experiência profissional
                                    </button>
                                </div>
                            </div>
                            <br>
                            <table id="table_professional_experience" class="table table-striped table-condensed"
                                   width="100%">
                                <thead>
                                <tr>
                                    <th>Empresa</th>
                                    <th>Entrada</th>
                                    <th>Saída</th>
                                    <th>Atual</th>
                                    <th>Ocultar</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody></tbody>
                            </table>

                            <div id="modal_professional_experience" class="modal fade" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Experiência profissional</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="form_professional_experience" class="form" action="#"
                                                  method="post" autocomplete="off">
                                                <input type="hidden" name="id" value="">
                                                <input type="hidden" name="cv_user_id"
                                                       value="<?= $curriculumVitae['user_id'] ?? '' ?>">
                                                <div class="row">
                                                    <div class="col-xs-12">
                                                        <label for="company_name">Empresa</label>
                                                        <input type="text" class="form-control" name="company_name"
                                                               id="company_name" placeholder="Nome da empresa">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-4">
                                                        <label for="office">Cargo</label>
                                                        <input type="text" class="form-control" name="office"
                                                               id="office" placeholder="Nome do cargo">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <label for="salary">Salário</label>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text" id="basic-addon1">R$</span>
                                                            <input type="text" class="form-control text-end"
                                                                   name="salary" id="salary">
                                                        </div>
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <br>
                                                        <div class="checkbox">
                                                            <label>
                                                                <input type="checkbox" name="hide_for_companies"
                                                                       value="1">
                                                                Ocultar para as empreses
                                                                <span class="help-block text-danger"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-4">
                                                        <label for="hierarchical_level">Hierarquia</label>
                                                        <input type="text" class="form-control"
                                                               name="hierarchical_level" id="hierarchical_level">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <label for="area">Área</label>
                                                        <input type="text" class="form-control" name="area"
                                                               id="area">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <label for="specialization">Especialização</label>
                                                        <input type="text" class="form-control"
                                                               name="specialization" id="specialization">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-4">
                                                        <label for="country">País</label>
                                                        <input type="text" class="form-control" name="country"
                                                               id="country">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <label for="state">Estado</label>
                                                        <input type="text" class="form-control" name="state"
                                                               id="state">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <label for="city">Cidade</label>
                                                        <input type="text" class="form-control" name="city"
                                                               id="city">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-2">
                                                        <label for="start_month">Mês início</label>
                                                        <select class="form-select" name="start_month"
                                                                id="start_month">
                                                            <?= $optionMonths ?>
                                                        </select>
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-2">
                                                        <label for="start_year">Ano início</label>
                                                        <input type="text" class="form-control text-center year"
                                                               name="start_year" id="start_year" placeholder="aaaa">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-2">
                                                        <label for="end_month">Mês Término</label>
                                                        <select class="form-select" name="end_month" id="end_month">
                                                            <?= $optionMonths ?>
                                                        </select>
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-2">
                                                        <label for="end_year">Ano Término</label>
                                                        <input type="text" class="form-control text-center year"
                                                               name="end_year" id="end_year" placeholder="aaaa">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <br>
                                                        <div class="checkbox">
                                                            <label>
                                                                <input type="checkbox" name="actual_job" value="1">
                                                                Emprego atual
                                                                <span class="help-block text-danger"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-12">
                                                        <label for="description_of_activities">Descrição das
                                                            atividades</label>
                                                        <textarea type="text" class="form-control"
                                                                  name="description_of_activities"
                                                                  id="description_of_activities"></textarea>
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary"
                                                    onclick="save_professional_experience();">
                                                Adicionar à lista
                                            </button>
                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">
                                                Cancelar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab_pane_4" role="tabpanel" aria-labelledby="tab_4">
                            <div class="row">
                                <div class="col-xs-12">
                                    <button type="button" class="btn btn-default" data-bs-toggle="modal"
                                            data-bs-target="#modal_academic_training"><i class="fa fa-plus"></i>
                                        Adicionar formação acadêmica
                                    </button>
                                </div>
                            </div>
                            <br>
                            <table id="table_academic_training" class="table table-striped table-condensed"
                                   width="100%">
                                <thead>
                                <tr>
                                    <th>Instituição</th>
                                    <th>Nível</th>
                                    <th>Início</th>
                                    <th>Término</th>
                                    <th>Cursando</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody></tbody>
                            </table>

                            <div id="modal_academic_training" class="modal fade" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Formação acadêmica</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="form_academic_training" class="form" action="#"
                                                  method="post" autocomplete="off">
                                                <input type="hidden" name="id" value="">
                                                <input type="hidden" name="cv_user_id"
                                                       value="<?= $curriculumVitae['user_id'] ?? '' ?>">
                                                <div class="row">
                                                    <div class="col-xs-12">
                                                        <label for="institution_name">Instituição</label>
                                                        <input type="text" class="form-control"
                                                               name="institution_name" id="institution_name"
                                                               placeholder="Nome da instituição">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-6">
                                                        <label for="level">Nível</label>
                                                        <input type="text" class="form-control" name="level"
                                                               id="level" placeholder="Nível">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-6">
                                                        <label for="course">Curso</label>
                                                        <input type="text" class="form-control" name="course"
                                                               id="course" placeholder="Nome do curso">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-4">
                                                        <label for="country2">País</label>
                                                        <input type="text" class="form-control" name="country"
                                                               id="country2">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <label for="state2">Estado</label>
                                                        <input type="text" class="form-control" name="state"
                                                               id="state2">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <label for="city2">Cidade</label>
                                                        <input type="text" class="form-control" name="city"
                                                               id="city2">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-2">
                                                        <label for="start_month2">Mês início</label>
                                                        <select class="form-select" name="start_month"
                                                                id="start_month2">
                                                            <?= $optionMonths ?>
                                                        </select>
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-2">
                                                        <label for="start_year2">Ano início</label>
                                                        <input type="text" class="form-control text-center year"
                                                               name="start_year" id="start_year2"
                                                               placeholder="aaaa">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-2">
                                                        <label for="end_month2">Mês Término</label>
                                                        <select class="form-select" name="end_month"
                                                                id="end_month2">
                                                            <?= $optionMonths ?>
                                                        </select>
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-2">
                                                        <label for="end_year2">Ano Término</label>
                                                        <input type="text" class="form-control text-center year"
                                                               name="end_year" id="end_year2" placeholder="aaaa">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                    <div class="col-xs-2">
                                                        <label for="status2">Status</label>
                                                        <select name="status" id="status2" class="form-select">
                                                            <option value="0">Cursando</option>
                                                            <option value="1">Concluído</option>
                                                            <option value="-1">Trancado</option>
                                                        </select>
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary"
                                                    onclick="save_academic_training();">
                                                Adicionar à lista
                                            </button>
                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">
                                                Cancelar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab_pane_5" role="tabpanel" aria-labelledby="tab_5">
                            <div class="row">
                                <div class="col-xs-12">
                                    <button type="button" class="btn btn-default" data-bs-toggle="modal"
                                            data-bs-target="#modal_language"><i class="fa fa-plus"></i>
                                        Adicionar idioma
                                    </button>
                                </div>
                            </div>
                            <br>
                            <table id="table_language" class="table table-striped table-condensed"
                                   style="width: 100%;">
                                <thead>
                                <tr>
                                    <th>Idioma</th>
                                    <th>Nível</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody></tbody>
                            </table>

                            <div id="modal_language" class="modal fade" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-sm" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Idioma</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="form_language" class="form" action="#" method="post"
                                                  autocomplete="off">
                                                <input type="hidden" name="id" value="">
                                                <input type="hidden" name="cv_user_id"
                                                       value="<?= $curriculumVitae['user_id'] ?? '' ?>">
                                                <div class="row">
                                                    <div class="col-xs-12">
                                                        <label for="language">Idioma</label>
                                                        <select name="language" id="language" class="form-select">
                                                            <option value="">Selecione...</option>
                                                            <?php foreach ($languageList as $code => $languageName): ?>
                                                                <option value="<?= $code ?>"><?= $languageName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-12">
                                                        <label for="level2">Nível</label>
                                                        <select name="level" id="level2" class="form-select">
                                                            <option value="">Selecione...</option>
                                                            <option value="0">Básico</option>
                                                            <option value="1">Intermediário</option>
                                                            <option value="2">Avançado</option>
                                                            <option value="3">Fluente</option>
                                                        </select>
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary"
                                                    onclick="save_language();">
                                                Adicionar à lista
                                            </button>
                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">
                                                Cancelar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab_pane_6" role="tabpanel" aria-labelledby="tab_6">
                            <form id="form_professional_goals" class="form" method="post">
                                <?php $csrf->echoInputField(); ?>
                                <input type="hidden" name="user_id"
                                       value="<?= $curriculumVitae['user_id'] ?? '' ?>">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <label for="summary">Resumo das realizações</label>
                                        <textarea type="text" class="form-control" name="summary"
                                                  id="summary"><?= $curriculumVitae['summary'] ?? '' ?></textarea>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="workday">Jornada de trabalho</label>
                                        <select name="workday" id="workday" class="form-select">
                                            <?php
                                            $workday = [
                                                '' => 'Selecione...',
                                                '1' => 'Integral',
                                                '2' => 'Parcial manhã',
                                                '3' => 'Parcial tarde',
                                                '4' => 'Parcial noite',
                                                '5' => 'Parcial madrugada',
                                                '6' => 'Outro',
                                            ];
                                            foreach ($workday as $value => $label): ?>
                                                <option value="<?= $value ?>"<?= ($curriculumVitae['workday'] ?? '') == $value ? ' selected' : '' ?>><?= $label ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="form_of_hiring">Tipo de contratação</label>
                                        <select name="form_of_hiring" id="form_of_hiring" class="form-select">
                                            <?php
                                            $formOfHiring = [
                                                '' => 'Selecione...',
                                                '1' => 'CLT',
                                                '2' => 'PJ',
                                                '3' => 'Estágio',
                                                '4' => 'Trainee',
                                                '5' => 'Cooperado',
                                                '6' => 'Treinamento',
                                                '7' => 'Autônomo',
                                                '8' => 'Outro'
                                            ];
                                            foreach ($formOfHiring as $value => $label): ?>
                                                <option value="<?= $value ?>"<?= ($curriculumVitae['form_of_hiring'] ?? '') == $value ? ' selected' : '' ?>><?= $label ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="minimum_hierarchical_level">Hierarquia mínima</label>
                                        <select name="minimum_hierarchical_level" id="minimum_hierarchical_level"
                                                class="form-select">
                                            <?php
                                            $hierarchicalLevel = [
                                                '' => 'Selecione...',
                                                '1' => 'Jovem aprendiz',
                                                '2' => 'Estagiário',
                                                '3' => 'Auxiliar',
                                                '4' => 'Operacional',
                                                '5' => 'Assistente',
                                                '6' => 'Trainee',
                                                '7' => 'Encarregado',
                                                '8' => 'Supervisor',
                                                '9' => 'Coordenador',
                                                '10' => 'Analista',
                                                '11' => 'Especialista',
                                                '12' => 'Consultor',
                                                '13' => 'Representante',
                                                '14' => 'Gerente',
                                                '15' => 'Administrador',
                                                '16' => 'Diretor',
                                                '17' => 'Presidente',
                                            ];
                                            foreach ($hierarchicalLevel as $value => $label): ?>
                                                <option value="<?= $value ?>"<?= ($curriculumVitae['minimum_hierarchical_level'] ?? '') == $value ? ' selected' : '' ?>><?= $label ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="maximum_hierarchical_level">Hierarquia máxima</label>
                                        <select name="maximum_hierarchical_level" id="maximum_hierarchical_level"
                                                class="form-select">
                                            <?php foreach ($hierarchicalLevel as $value => $label): ?>
                                                <option value="<?= $value ?>"<?= ($curriculumVitae['maximum_hierarchical_level'] ?? '') == $value ? ' selected' : '' ?>><?= $label ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-3">
                                        <label for="minimum_wage_claim">Pretensão salarial mínima</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" id="basic-addon1">R$</span>
                                            <input type="text" class="form-control text-end money"
                                                   name="minimum_wage_claim" id="minimum_wage_claim"
                                                   value="<?= !empty($curriculumVitae['minimum_wage_claim']) ? number_format($curriculumVitae['minimum_wage_claim'], 2, ',', '.') : '' ?>">
                                        </div>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-4">
                                        <label for="maximum_wage_claim">Pretensão salarial máxima</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" id="basic-addon1">R$</span>
                                            <input type="text" class="form-control text-end money"
                                                   name="maximum_wage_claim" id="maximum_wage_claim"
                                                   value="<?= !empty($curriculumVitae['maximum_wage_claim']) ? number_format($curriculumVitae['maximum_wage_claim'], 2, ',', '.') : '' ?>">
                                        </div>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="meta_keyword">Palavras-chave</label>
                                        <textarea type="text" class="form-control" name="meta_keyword"
                                                  id="meta_keyword"><?= $curriculumVitae['meta_keyword'] ?? '' ?></textarea>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="category_preferences">Áreas de atuação</label>
                                        <textarea type="text" class="form-control" name="category_preferences"
                                                  id="category_preferences"><?= $curriculumVitae['category_preferences'] ?? '' ?></textarea>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>

                                <hr>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <button type="button" class="btn btn-primary"
                                                onclick="save_professional_goals();">
                                            Salvar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_7" role="tabpanel" aria-labelledby="tab_7">
                            <form id="form_social_media" class="form" method="post">
                                <?php $csrf->echoInputField(); ?>
                                <input type="hidden" name="user_id"
                                       value="<?= $curriculumVitae['user_id'] ?? '' ?>">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="linkedin">Linkedin</label>
                                        <input type="text" class="form-control" name="linkedin" id="linkedin"
                                               value="<?= $curriculumVitae['linkedin'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="twitter">Twitter</label>
                                        <input type="text" class="form-control" name="twitter" id="twitter"
                                               value="<?= $curriculumVitae['twitter'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="facebook">Facebook</label>
                                        <input type="text" class="form-control" name="facebook" id="facebook"
                                               value="<?= $curriculumVitae['facebook'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="instagram">Instagram</label>
                                        <input type="text" class="form-control" name="instagram" id="instagram"
                                               value="<?= $curriculumVitae['instagram'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="youtube">YouTube</label>
                                        <input type="text" class="form-control" name="youtube" id="youtube"
                                               value="<?= $curriculumVitae['youtube'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="google_plus">Google+</label>
                                        <input type="text" class="form-control" name="google_plus" id="google_plus"
                                               value="<?= $curriculumVitae['google_plus'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <label for="blog">Blog</label>
                                        <input type="text" class="form-control" name="blog" id="blog"
                                               value="<?= $curriculumVitae['blog'] ?? '' ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>

                                <hr>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <button type="button" class="btn btn-primary"
                                                onclick="save_social_media();">
                                            Salvar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_8" role="tabpanel" aria-labelledby="tab_8">
                            <form id="form_additional_information" class="form-horizontal" method="post">
                                <?php $csrf->echoInputField(); ?>
                                <input type="hidden" name="user_id"
                                       value="<?= $curriculumVitae['user_id'] ?? '' ?>">
                                <div class="row mb-3">
                                    <label class="col-xs-3 control-label" for="abilities">Habilidades</label>
                                    <div class="col-xs-9">
                                            <textarea class="form-control" name="abilities"
                                                      id="abilities"><?= $curriculumVitae['abilities'] ?? '' ?></textarea>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-xs-3 control-label">Carteira de habilitação</label>
                                    <div class="col-xs-9 col-sm-6">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="driving_license_a"
                                                   name="driving_license_a"
                                                   value="1"<?= ($curriculumVitae['driving_license_a'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="driving_license_a">A</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="driving_license_b"
                                                   name="driving_license_b"
                                                   value="1"<?= ($curriculumVitae['driving_license_b'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="driving_license_b">B</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="driving_license_c"
                                                   name="driving_license_c"
                                                   value="1"<?= ($curriculumVitae['driving_license_c'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="driving_license_c">C</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="driving_license_d"
                                                   name="driving_license_d"
                                                   value="1"<?= ($curriculumVitae['driving_license_d'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="driving_license_d">D</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="driving_license_e"
                                                   name="driving_license_e"
                                                   value="1"<?= ($curriculumVitae['driving_license_e'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="driving_license_e">E</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-xs-3 control-label">Veículo próprio</label>
                                    <div class="col-xs-9 col-sm-6">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="own_car" name="own_car"
                                                   value="1"<?= ($curriculumVitae['own_car'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="own_car">Carro</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="own_motorcycle"
                                                   name="own_motorcycle"
                                                   value="1"<?= ($curriculumVitae['own_motorcycle'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="own_motorcycle">Moto</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="own_truck"
                                                   name="own_truck"
                                                   value="1"<?= ($curriculumVitae['own_truck'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="own_truck">Caminhão</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="other_own_vehicle"
                                                   name="other_own_vehicle"
                                                   value="1"<?= ($curriculumVitae['other_own_vehicle'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="other_own_vehicle">Outro</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-xs-3 control-label">Disponibilidade para viagens</label>
                                    <div class="col-xs-9 col-sm-6">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="availability_for_travel"
                                                   id="availability_for_travel"
                                                   value="1"<?= ($curriculumVitae['availability_for_travel'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label" for="availability_for_travel">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="availability_for_travel"
                                                   id="not_availability_for_travel"
                                                   value="0"<?= ($curriculumVitae['availability_for_travel'] ?? '') === '0' ? ' checked' : '' ?>>
                                            <label class="form-check-label"
                                                   for="not_availability_for_travel">Não</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-xs-3 control-label">Disponibilidade para mudanças</label>
                                    <div class="col-xs-12 col-sm-6">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                   name="availability_for_relocation"
                                                   id="availability_for_relocation"
                                                   value="1"<?= ($curriculumVitae['availability_for_relocation'] ?? '') === '1' ? ' checked' : '' ?>>
                                            <label class="form-check-label"
                                                   for="availability_for_relocation">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                   name="availability_for_relocation"
                                                   id="not_availability_for_relocation"
                                                   value="0"<?= ($curriculumVitae['availability_for_relocation'] ?? '') === '0' ? ' checked' : '' ?>>
                                            <label class="form-check-label"
                                                   for="not_availability_for_relocation">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <button type="button" class="btn btn-primary"
                                                onclick="save_additional_information();">
                                            Salvar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_register_lite" class="modal" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header text-center"
                 style="border-bottom: 0; background: #fff; color: <?= '#' . $color_front_end ?>;">
                <a class="btn-close" aria-label="Close"
                   href="<?= $_SERVER['HTTP_REFERER'] ?? (BASE_URL . 'index.php') ?>"></a>
                <h2 class="modal-title hidden-xs" style="font-family: inherit; font-weight: bold;">Profissionais &
                    Negócios - Um mundo de oportunidades</h2>
                <h4 class="modal-title visible-xs" style="font-family: inherit; font-weight: bold;">Profissionais &
                    Negócios</h4>
                <h6 class="modal-title visible-xs" style="font-family: inherit; font-weight: bold;">Um mundo de
                    oportunidades</h6>
            </div>
            <div class="modal-body" style="padding-top: 0;">
                <div class="row" style="background: #fff; padding-bottom: 20px;">
                    <div class="col-xs-12 text-center">
                        <div class="thumbnail" style="border-width: 0; margin-bottom: 0;">
                            <div class="caption" style="padding: 3px 9px;">
                                <ul style="list-style-type: none; font-size: 11px;">
                                    <li>Ótimas oportunidades de trabalho;</li>
                                    <li>Aprimore seu perfil profissional;</li>
                                    <li>Torne-se um empreendedor.</li>
                                </ul>
                            </div>
                        </div>
                        <h4>Antes de cadastrar o seu currículo, crie a sua conta.</h4>
                    </div>
                </div>
                <br>
                <form id="form_register_lite" action="#" method="post">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="user_type" value="Professional">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name2">Nome *</label>
                                    <input type="text" class="form-control" name="name" id="name2"
                                           placeholder="Nome">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="zip_code2">CEP *</label>
                                    <input type="text" class="form-control" name="zip_code" id="zip_code"
                                           placeholder="CEP">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="company_name2">Nome da empresa</label>
                                    <input type="text" class="form-control" name="company_name" id="company_name2"
                                           placeholder="Nome da empresa">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="company_url">Site da empresa</label>
                                    <input type="text" class="form-control" name="company_url" id="company_url"
                                           placeholder="Site da empresa">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="segment">Segmento</label>
                                    <select class="form-select" name="segment" id="segment">
                                        <option value="">selecione...</option>
                                    </select>
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="user_handicapped" value="1"> PCD
                                        <span class="help-block text-danger"></span>
                                    </label>
                                </div>

                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">Telefone (WhatsApp)</label>
                                    <input type="text" class="form-control" name="phone" id="phone"
                                           placeholder="Telefone">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="email">E-mail *</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                           placeholder="E-mail">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="password">Senha *</label>
                                    <input type="password" class="form-control" name="password" id="password"
                                           placeholder="Senha" autocomplete="new-password">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="confirm_password">Confirmar senha *</label>
                                    <input type="password" class="form-control" name="confirm_password"
                                           id="confirm_password" placeholder="Senha" autocomplete="new-password">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="terms_and_conditions"> Concordo com os &nbsp;<a
                                                href="<?= BASE_URL . 'terms-and-conditions.php' ?>"
                                                target="_blank"><u>Termos
                                                de Uso</u> *</a>
                                        <span class="help-block text-danger"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="register_lite();">Cadastrar</button>
                <a class="btn btn-default"
                   href="<?= $_SERVER['HTTP_REFERER'] ?? (BASE_URL . 'index.php') ?>">Cancelar</a>
            </div>
        </div>
    </div>
</div>


<?php require_once('scripts_js.php'); ?>

<script src="<?= BASE_URL ?>js/jquery.inputmask.js"></script>
<script src="<?= BASE_URL ?>js/inputmask.extensions.js"></script>
<script src="<?= BASE_URL ?>js/inputmask.date.extensions.js"></script>

<script>
    $('.cpf').inputmask({mask: '999.999.999-99', greedy: false});
    $('.zip_code').inputmask({mask: '99999-999', clearIncomplete: false});
    $('.date').inputmask({
        alias: 'datetime',
        inputFormat: 'dd/mm/yyyy',
        placeholder: 'dd/mm/aaaa',
        showMaskOnHover: false,
        showMaskOnFocus: false
    });
    $('.year').inputmask({mask: '9999', greedy: false});
    $('.money').inputmask({
        mask: '(.999){+|1},00',
        positionCaretOnClick: 'radixFocus',
        radixPoint: ',',
        _radixDance: true,
        numericInput: true,
        placeholder: '0',
        definitions: {
            '0': {
                validator: '[0-9\uFF11-\uFF19]'
            }
        }
    });


    $(document).ready(function () {
        $('#modal_register_lite').modal('<?= isset($_SESSION['user']) ? 'hide' : 'show' ?>');
    });


    function register_lite() {
        $.ajax({
            url: '<?= BASE_URL . 'User.php/register' ?>',
            data: $('#form_register_lite').serialize(),
            beforeSend: function () {
                $('#form_register_lite .form-group').removeClass('has-error');
                $('#form_register_lite span.help-block').text('');
            },
            success: function (json) {
                if (json.status) {
                    $('#modal_register_lite').modal('hide');
                } else {
                    $.each(json, function (key, value) {
                        $('#form_register_lite [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_register_lite [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function find_zip_code() {
        var zip_code = $('#tab_2 input[name="zip_code"]').val();
        if (zip_code.length === 0) {
            $('#tab_2 form [name="zip_code"]').parent('.form-group').addClass('has-error');
            $('#tab_2 form [name="zip_code"] + span.help-block').html('O CEP é obrigatório');
            return false;
        }
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/findZipCode' ?>',
            data: {zip_code: zip_code},
            type: 'GET',
            beforeSend: function () {
                $('#btn_find_zip_code').html('<i class="fa fa-search"></i> Buscando...').prop('disabled', true);
            },
            success: function (json) {
                if (json.erro) {
                    $('#tab_2 form [name="zip_code"]').parent('.form-group').addClass('has-error');
                    $('#tab_2 form [name="zip_code"] + span.help-block').html(json.erro);
                } else {
                    $('#zip_code_help').html('');
                    $.each(json, function (key, value) {
                        $('#tab_2 form [name="' + key + '"]').parent('.form-group').removeClass('has-error');
                        $('#tab_2 form [name="' + key + '"] ~ span.help-block').text('');
                        $('#tab_2 form [name="' + key + '"]').val(value);
                    });
                }
            },
            complete: function () {
                $('#btn_find_zip_code').html('<i class="fa fa-search"></i> Buscar CEP').prop('disabled', false);
            }
        });
    }


    $('#table_professional_experience').dataTable({
        searching: false,
        data: <?= json_encode($professionalExperience) ?>,
        columnDefs: [
            {
                width: '100%',
                targets: [0]
            },
            {
                className: 'text-center',
                targets: [1, 2, 3, 4]
            },
            {
                className: 'text-end',
                orderable: false,
                targets: [-1]
            }
        ]
    });


    $('#table_academic_training').dataTable({
        searching: false,
        data: <?= json_encode($academicTraining) ?>,
        columnDefs: [
            {
                width: '100%',
                targets: [0]
            },
            {
                className: 'text-center',
                targets: [1, 2, 3, 4]
            },
            {
                className: 'text-end',
                orderable: false,
                targets: [-1]
            }
        ]
    });


    $('#table_language').dataTable({
        searching: false,
        data: <?= json_encode($language) ?>,
        columnDefs: [
            {
                width: '100%',
                targets: [0]
            },
            {
                className: 'text-end',
                orderable: false,
                targets: [-1]
            }
        ]
    });


    function edit_professional_experience(id) {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/getProfessionalExperience' ?>',
            data: {id: id},
            success: function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_professional_experience [name="' + key + '"]').is(':checkbox') === false) {
                            $('#form_professional_experience [name="' + key + '"]').val(value);
                        } else {
                            $('#form_professional_experience [name="' + key + '"]').prop('checked', value === '1');
                        }
                        $('#form_professional_experience [name="' + key + '"] ~ span.help-block').text('');
                    });
                    $('#modal_professional_experience').modal('show');
                }
            }
        });
    }


    function edit_academic_training(id) {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/getAcademicTraining' ?>',
            data: {id: id},
            success: function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_academic_training [name="' + key + '"]').val(value);
                        $('#form_academic_training [name="' + key + '"] ~ span.help-block').text('');
                    });
                    $('#modal_academic_training').modal('show');
                }
            }
        });
    }


    function edit_language(id) {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/getLanguage' ?>',
            data: {id: id},
            success: function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_language [name="' + key + '"]').val(value);
                        $('#form_language [name="' + key + '"] ~ span.help-block').text('');
                    });
                    $('#modal_language').modal('show');
                }
            }
        });
    }


    function save_identification() {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/identification' ?>',
            data: $('#form_identification').serialize(),
            dataType: 'json',
            type: 'POST',
            beforeSend: function () {
                $('#form_identification .form-group').removeClass('has-error');
                $('#form_identification span.help-block').text('');
            },
            success: function (json) {
                if (json.status) {
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        $('#form_identification [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_identification [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function save_localization() {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/localization' ?>',
            data: $('#form_localization').serialize(),
            beforeSend: function () {
                $('#form_localization .form-group').removeClass('has-error');
                $('#form_localization span.help-block').text('');
            },
            success: function (json) {
                if (json.status) {
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        $('#form_localization [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_localization [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function save_professional_experience() {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/professionalExperience' ?>',
            data: $('#form_professional_experience').serialize(),
            beforeSend: function () {
                $('#form_professional_experience .form-group').removeClass('has-error');
                $('#form_professional_experience span.help-block').text('');
            },
            success: function (json) {
                if (json.result) {
                    $('#modal_professional_experience').modal('hide');
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        $('#form_professional_experience [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_professional_experience [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function save_academic_training() {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/academicTraining' ?>',
            data: $('#form_academic_training').serialize(),
            beforeSend: function () {
                $('#form_academic_training .form-group').removeClass('has-error');
                $('#form_academic_training span.help-block').text('');
            },
            success: function (json) {
                if (json.result) {
                    $('#modal_academic_training').modal('hide');
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        $('#form_academic_training [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_academic_training [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function save_language() {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/language' ?>',
            data: $('#form_language').serialize(),
            beforeSend: function () {
                $('#form_language .form-group').removeClass('has-error');
                $('#form_language span.help-block').text('');
            },
            success: function (json) {
                if (json.status) {
                    $('#modal_language').modal('hide');

                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        $('#form_language [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_language [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function save_professional_goals() {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/professionalGoals' ?>',
            data: $('#form_professional_goals').serialize(),
            beforeSend: function () {
                $('#form_professional_goals .form-group').removeClass('has-error');
                $('#form_professional_goals span.help-block').text('');
            },
            success: function (json) {
                if (json.status) {
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        $('#form_professional_goals [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_professional_goals [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function save_social_media() {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/socialMedia' ?>',
            data: $('#form_social_media').serialize(),
            beforeSend: function () {
                $('#form_social_media .form-group').removeClass('has-error');
                $('#form_social_media span.help-block').text('');
            },
            success: function (json) {
                if (json.status) {
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        $('#form_social_media [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_social_media [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function save_additional_information() {
        $.ajax({
            url: '<?= BASE_URL . 'UserCV.php/additionalInformation' ?>',
            data: $('#form_additional_information').serialize(),
            beforeSend: function () {
                $('#form_additional_information .form-group').removeClass('has-error');
                $('#form_additional_information span.help-block').text('');
            },
            success: function (json) {
                if (json.status) {
                    location.reload();
                } else {
                    $.each(json, function (key, value) {
                        $('#form_additional_information [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_additional_information [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function delete_professional_experience(id) {
        if (confirm('Deseja excluir a experiência profissional da lista?')) {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/deleteProfessionalExperience' ?>',
                data: {id: id},
                success: function ({status, erro}) {
                    if (status) {
                        location.reload();
                    } else if (erro) {
                        alert(erro);
                    }
                }
            });
        }
    }


    function delete_academic_training(id) {
        if (confirm('Deseja excluir o nível acadêmico da lista?')) {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/deleteAcademicTraining' ?>',
                data: {id: id},
                success: function ({status, erro}) {
                    if (status) {
                        location.reload();
                    } else if (erro) {
                        alert(erro);
                    }
                }
            });
        }
    }


    function delete_language(id) {
        if (confirm('Deseja excluir o idioma da lista?')) {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/deleteLanguage' ?>',
                data: {id: id},
                success: function ({status, erro}) {
                    if (status) {
                        location.reload();
                    } else if (erro) {
                        alert(erro);
                    }
                }
            });
        }
    }

</script>

<?php require_once('footer.php'); ?>
