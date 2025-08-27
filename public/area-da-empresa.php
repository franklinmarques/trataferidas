<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$tab = $_GET['tab'] ?? '1';

$tabAccessData = 2;
$tabPhotoVideo = 3;
$tabProducts = 4;
$tabServices = 5;
$tabCourses = 6;
$tabShifts = 7;
$tabSearchShifts = 8;


$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

switch ($user['role']) {
    case 'Company':
        $userLabel = 'da empresa';
        $userPage = 'area-da-empresa.php';
        break;
    case 'Professional':
        $userLabel = 'do profissional';
        $userPage = 'about.php';
        break;
    case 'Customer':
    case 'Purchaser':
        $userLabel = 'do comprador';
        $userPage = 'disclaimer.php';
        break;
    default:
        $userLabel = '';
        $userPage = '';
}


$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $search_photo = $row['search_photo'];
    $color_front_end = $row['color_front_end'];
}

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
        'cmn' => 'Mandarin',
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
        '12' => 'Dezembro',
];
$optionMonths = '<option value="">Selecione...</option>' . "\n";
foreach ($months as $month => $monthName) {
    $optionMonths .= '<option value="' . $month . '">' . $monthName . '</option>' . "\n";
}


$statement = $pdo->prepare("SELECT a.*, b.city_name FROM tbl_user a LEFT JOIN tbl_cities b ON b.city_id = a.city_id WHERE a.id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

$statement = $pdo->prepare("SELECT a.* FROM tbl_curriculum_vitae a INNER JOIN tbl_user b ON b.id = a.user_id WHERE a.user_id=?");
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


$statement = $pdo->prepare("SELECT a.*, b.state_code, c.city_name,
                                             DATE_FORMAT(a.publication_date, '%d/%m/%Y') AS publication_date_de,
                                             (CASE a.status WHEN 1 THEN 'Aberta'
                                                            WHEN 2 THEN 'Fechada'
                                                            WHEN 3 THEN 'Processo seletivo'
                                                            WHEN 4 THEN 'Inativa'
                                                            END) AS status_label
                                      FROM tbl_job_exchanges a
                                      LEFT JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_cities c ON c.city_id = a.city_id
                                      WHERE a.company_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobExchanges = [];
foreach ($result as $row) {
    $jobExchanges[] = [
            $row['publication_date_de'],
            $row['requested_professional'],
            $row['state_code'],
            $row['city_name'],
            '<button class="btn btn-info btn-sm" onclick="edit_job_exchange(' . $row['exchange_id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_job_exchange(' . $row['exchange_id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>'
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


$statement = $pdo->prepare("SELECT a.name FROM tbl_courses_knowledge_areas a 
                                     LEFT JOIN tbl_courses b ON b.knowledge_area_id = a.id
                                     WHERE CHAR_LENGTH(b.usual_value) > 0 AND b.usual_value > 0
                                     ORDER BY a.name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasList = array_column($result, 'name');

$statement = $pdo->prepare("SELECT a.name FROM tbl_courses_knowledge_areas a 
                                     LEFT JOIN tbl_courses b ON b.knowledge_area_id = a.id
                                     WHERE CHAR_LENGTH(b.usual_value) = 0 OR b.usual_value = 0
                                     ORDER BY a.name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasListFree = array_column($result, 'name');

$cg_value = '';

$kw = $_REQUEST['kw'] ?? null;
$ka = $_REQUEST['ka'] ?? null;
$sp = $_REQUEST['sp'] ?? null;
$tp = $_REQUEST['tp'] ?? null;
$uf = $_REQUEST['uf'] ?? null;
$lc = $_REQUEST['lc'] ?? null;
$type = $_REQUEST['type'] ?? 'f';

$statement = $pdo->prepare("SELECT a.name FROM tbl_courses_specializations a 
                                     INNER JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id
                                     LEFT JOIN tbl_courses c ON c.knowledge_area_id = b.id
                                     WHERE b.name=?  AND (CHAR_LENGTH(c.usual_value) > 0 AND c.usual_value > 0)
                                     ORDER BY a.name ASC");
$statement->execute([$ka]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesSpecializationsList = array_column($result, 'name');

$statement = $pdo->prepare("SELECT a.name FROM tbl_courses_specializations a 
                                     INNER JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id
                                     LEFT JOIN tbl_courses c ON c.knowledge_area_id = b.id
                                     WHERE b.name=? AND (CHAR_LENGTH(c.usual_value) = 0 OR c.usual_value = 0) 
                                     ORDER BY a.name ASC");
$statement->execute([$ka]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesSpecializationsListFree = array_column($result, 'name');

if (!isset($_REQUEST['ka'])) {
    $_REQUEST['ka'] = '';
}
if (!isset($_REQUEST['sp'])) {
    $_REQUEST['sp'] = '';
}
if (!isset($_REQUEST['tp'])) {
    $_REQUEST['tp'] = '';
}
if (!isset($_REQUEST['kw'])) {
    $_REQUEST['kw'] = '';
}
if (!isset($_REQUEST['p'])) {
    $_REQUEST['p'] = 1;
}
$limit = ($_REQUEST['p'] - 1) * 10;
$coursesPage = $type === 'f' ? $_REQUEST['p'] : 1;
$coursesPage2 = $type === 'p' ? $_REQUEST['p'] : 1;


$statement = $pdo->prepare('SELECT a.state_id, a.state_code
                                     FROM tbl_states a
                                     ORDER BY a.state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_code', 'state_id');


if ($uf === '1') {
    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                FROM tbl_cities a
                                INNER JOIN tbl_user b ON b.city_id = a.city_id
                                INNER JOIN tbl_courses c ON c.company_id = b.id
                                ORDER BY a.city_name ASC');
    $statement->execute();
} else {
    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                          FROM tbl_cities a
                                          INNER JOIN tbl_states b ON b.state_id = a.state_id
                                          LEFT JOIN tbl_states c ON c.state_id = b.state_id AND c.state_capital_id = a.city_id
                                          WHERE b.state_id=?
                                          ORDER BY c.state_id DESC, a.city_name ASC');
    $statement->execute([$_SESSION['user']['state_id'] ?? null]);
}
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$cities = array_column($result, 'city_name', 'city_id');


$sql = "SELECT a.*, b.name AS ka, c.name AS sp, d.photo, e.id AS requested,
               DATE_FORMAT(a.course_load, '%H:%i') AS f_course_load
        FROM tbl_courses a 
        INNER JOIN tbl_user d ON d.id = a.company_id
        LEFT JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id 
        LEFT JOIN tbl_courses_specializations c ON c.id = a.specialization_id 
        LEFT JOIN tbl_courses_potential_customers e ON e.course_id = a.id AND e.user_id = '" . ($_SESSION['user']['id'] ?? null) . "'
        LEFT JOIN tbl_states f ON f.state_id = d.state_id
        LEFT JOIN tbl_cities g ON g.city_id = g.city_id
        WHERE a.keywords LIKE ? AND b.name=? 
                AND (c.name=? OR CHAR_LENGTH('$sp') = 0) 
                AND (a.type=? OR CHAR_LENGTH('$tp') = 0)
                AND (f.state_code=? OR CHAR_LENGTH('$uf') = 0)
                AND (g.city_name=? OR CHAR_LENGTH('$lc') = 0)
                AND (CHAR_LENGTH(a.usual_value) = 0 OR a.usual_value = 0) 
        GROUP BY a.id
        ORDER BY b.name ASC, c.name ASC";
$statement = $pdo->prepare($sql);
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$totalCoursesPages = ceil($statement->rowCount() / 10);
$statement = $pdo->prepare($sql . " LIMIT {$limit}, 10");
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$courses = $statement->fetchAll(PDO::FETCH_ASSOC);


$sql = "SELECT a.*, b.name AS ka, c.name AS sp, d.photo, e.id AS requested,
               DATE_FORMAT(a.course_load, '%H:%i') AS f_course_load
        FROM tbl_courses a 
        INNER JOIN tbl_user d ON d.id = a.company_id
        LEFT JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id 
        LEFT JOIN tbl_courses_specializations c ON c.id = a.specialization_id 
        LEFT JOIN tbl_courses_potential_customers e ON e.course_id = a.id AND e.user_id = '" . ($_SESSION['user']['id'] ?? '') . "'
        LEFT JOIN tbl_states f ON f.state_id = d.state_id
        LEFT JOIN tbl_cities g ON g.city_id = g.city_id
        WHERE a.keywords LIKE ? AND b.name=? 
                AND (c.name=? OR CHAR_LENGTH('$sp') = 0) 
                AND (a.type=? OR CHAR_LENGTH('$tp') = 0)
                AND (f.state_code=? OR CHAR_LENGTH('$uf') = 0)
                AND (g.city_name=? OR CHAR_LENGTH('$lc') = 0)
                AND (CHAR_LENGTH(a.usual_value) > 0 AND a.usual_value > 0) 
        GROUP BY a.id
        ORDER BY b.name ASC, c.name ASC";
$statement = $pdo->prepare($sql);
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$totalCoursesPages2 = ceil($statement->rowCount() / 10);
$statement = $pdo->prepare($sql . " LIMIT $limit, 10");
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$courses2 = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_products 
                                  WHERE category = 'Product' AND default_id IS NULL AND company_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$companyProductsResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$companyProducts = [];
foreach ($companyProductsResult as $companyProductResult) {
    $companyProducts[] = [
            $companyProductResult['name'],
            '<button class="btn btn-primary btn-sm" onclick="edit_company_product(' . $companyProductResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_company_product(' . $companyProductResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}

$statement = $pdo->prepare("SELECT * FROM tbl_products 
                                  WHERE category = 'Service' AND default_id IS NULL AND company_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$companyServicesResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$companyServices = [];
foreach ($companyServicesResult as $companyServiceResult) {
    $companyServices[] = [
            $companyServiceResult['name'],
            '<button class="btn btn-primary btn-sm" onclick="edit_company_service(' . $companyServiceResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_company_service(' . $companyServiceResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}


$statement = $pdo->prepare("SELECT * FROM tbl_professional_courses 
                                  WHERE user_id=? 
                                  ORDER BY course ASC");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$professionalCoursesResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalCourses = [];
foreach ($professionalCoursesResult as $professionalCourseResult) {
    $professionalCourses[] = [
            $professionalCourseResult['course'],
            $professionalCourseResult['year'],
            $professionalCourseResult['status'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_course(' . $professionalCourseResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_course(' . $professionalCourseResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}


$statement = $pdo->prepare("SELECT investment_value, investment_value_company  FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch();
$investmentValue = '';
if (strlen($result['investment_value']) > 0) {
    $investmentValue = number_format($result['investment_value'], 2, ',', '.');
}
$investmentValueCompany = '';
if (strlen($result['investment_value_company']) > 0) {
    $investmentValueCompany = number_format($result['investment_value_company'], 2, ',', '.');
}

$statement = $pdo->prepare("SELECT a.id, a.name, c.id AS product_id 
                                   FROM tbl_default_products a 
                                   INNER JOIN tbl_default_service_families b ON b.id = a.family_id AND b.name = ?
                                   LEFT JOIN tbl_products c ON b.name = a.name AND c.company_user_id=? AND c.category = 'Product'
                                    ORDER BY a.name ASC");
$statement->execute([$_SESSION['user']['family_or_service'] ?? null, $_SESSION['user']['id'] ?? null]);
$defaultProductsResults = $statement->fetchAll(PDO::FETCH_ASSOC);
$companyDefaultProducts = [];
foreach ($defaultProductsResults as $dpr) {
    $companyDefaultProducts[] = [
            '<div>
            <input class="form-check-input" type="checkbox" name="product_id[' . $dpr['id'] . ']" id="checkboxNoLabel_' . $dpr['id'] . '" value="' . $dpr['id'] . '" aria-label="..."' . ($dpr['product_id'] ? ' checked' : '') . '>
         </div>',
            '<label for="checkboxNoLabel_' . $dpr['id'] . '">' . $dpr['name'] . '</label>',
    ];
}

$statement = $pdo->prepare("SELECT id, name FROM tbl_default_service_families WHERE role = ? ORDER BY name ASC");
$statement->execute([$_SESSION['user']['role'] ?? null]);
$defaultServiceFamiliesResults = $statement->fetchAll(PDO::FETCH_ASSOC);
$defaultServiceFamilies = array_column($defaultServiceFamiliesResults, 'name', 'id');

$statement = $pdo->prepare("SELECT a.id, a.name, b.name AS family, c.id AS product_id 
                                   FROM tbl_default_services a 
                                   INNER JOIN tbl_default_service_families b ON b.id = a.family_id AND b.name = ?
                                   LEFT JOIN tbl_products c ON c.name = a.name AND c.company_user_id=? AND c.category = 'Service'
                                    ORDER BY a.name ASC");
$statement->execute([$_SESSION['user']['family_or_service'] ?? null, $_SESSION['user']['id'] ?? null]);
$defaultServicesResults = $statement->fetchAll(PDO::FETCH_ASSOC);
$companyDefaultServices = [];
foreach ($defaultServicesResults as $dpr) {
    $companyDefaultServices[] = [
            '<div>
            <input class="form-check-input" type="checkbox" name="product_id[' . $dpr['id'] . ']" id="checkboxNoLabel2_' . $dpr['id'] . '" value="' . $dpr['id'] . '" aria-label="..."' . ($dpr['product_id'] ? ' checked' : '') . '>
         </div>',
            '<label for="checkboxNoLabel2_' . $dpr['id'] . '">' . $dpr['name'] . '</label>',
    ];
}

$categoryName = ['Product Company' => 'produtos', 'Service Company' => 'serviços'];
$categoryName = $categoryName[$_SESSION['user']['role']] ?? '';

$planName = empty($_SESSION['user']['plan'] ?? '') ? 'Gratuito' : $_SESSION['user']['plan'];

/*$inputFileName = __DIR__ . '/assets/Tabela_de_Produtos.xlsx';
$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);
$sheet_count = $spreadsheet->getSheetCount();
$companyProducts = [];
for ($i = 0; $i < $sheet_count; $i++) {
    $sheet = $spreadsheet->getSheet($i);
    foreach ($sheet->getRowIterator(2) as $k => $row) {
        $cellInterator = $row->getCellIterator();
        $cellInterator->setIterateOnlyExistingCells(false);

        //Linha
        foreach ($cellInterator as $cell) {
            if (!is_null($cell)) {
                $value = $cell->getCalculatedValue();
                if (!is_null($value)) {
                    $companyProducts[] = [
                        '<div>
                          <input class="form-check-input" type="checkbox" id="checkboxNoLabel_' . $k . '" value="' . $k . '" aria-label="...">
                        </div>',
                        '<label for="checkboxNoLabel_' . $k . '">' . $value . '</label>',
                    ];
                }
            }
        }
    }
}*/
?>

    <style>

        .bg-area {
            background-image: url('<?= BASE_URL . 'assets/uploads/pessoas2.jpg' ?>');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .headline {
            margin-top: -5px;
            margin-bottom: 20px;
            font-weight: 500;
            border-bottom: 1px solid #c5c5c5;
        }

        .headline h3 {
            margin-top: 5px;
        }

        .headline .btn-primary, form .btn-primary, form .btn-primary:hover {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
            border-radius: 8px;
        }

        .single-cv {
            border: 1px solid #ddd;
            background: #fff;
            padding: 5px;
        }

        table.DataTable thead {
            background: <?= '#' . $color_front_end ?>;
            color: #fff;
        }

        .text_perfil {
            color: <?= '#' . $color_front_end ?> !important;
        }

        .table tbody i.fa {
            font-size: 15px;
        }

        .list-group-item {
            padding: .2rem 1.5rem;
            border: 0;
        }

        .h6, h6 {
            font-size: .9rem;
        }

        @media only screen and (max-width: 767px) {
            body {
                font-size: .8rem;
            }

            .list-group-item {
                padding: .2rem 1.5rem;
            }

            .modal-dialog {
                padding-left: 5px;
                padding-right: 5px;
            }

            .card .tab-content .tab-pane h4 {
                font-size: 1.25rem;
            }

            .h4, h4 {
                font-size: 1.3rem;
            }

            .h6, h6 {
                font-size: .8rem;
            }

            .btn-group-sm > .btn, .btn-sm {
                font-size: .8rem;
            }
        }

        .list-group-item.active {
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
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

        form .btn-primary, form .btn-primary:hover {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
            border-radius: 0;
        }

        #title_plans,
        #title_plano_ouro,
        #individual_return_on_investment {
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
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

        .table-responsive {
            margin-top: 5px;
            padding: 5px 0 15px;
        }

    </style>


    <div class="single-blog bg-area">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h4>Área do fornecedor (<?= $categoryName ?: 'Serviços' ?>)</h4>
                </div>
                <div class="col-auto align-self-start text-end mb-2">
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#modal_planos">Planos
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#modal_plano_ouro">$
                    </button>
                    <button id="btn_delete_user_account" type="button" class="btn btn-sm btn-danger"
                            onclick="delete_user_account();">Excluir conta
                    </button>
                </div>
            </div>
            <div class="row headline">
                <div class="col">
                    <h6>(Complete seu cadastro selecionando as opções 1 a 4 e preenchendo os campos)</h6>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-sm-3">
                    <div class="single-cv">
                        <div class="d-block d-md-none">
                            <div class="row justify-content-around" style="font-size: 1.5rem;">
                                <a class="col" id="btn_collapse_1" href="#list-tab" data-bs-toggle="collapse"
                                   role="button" aria-expanded="false" aria-controls="list-tab"><i
                                            class="fa fa-caret-down"></i></a>
                                <a class="col text-end" id="btn_collapse_2" href="#list-tab" data-bs-toggle="collapse"
                                   role="button" aria-expanded="false" aria-controls="list-tab"><i
                                            class="fa fa-caret-up"></i></a>
                            </div>
                        </div>
                        <div class="list-group collapse show list-group-flush" id="list-tab" role="tablist">
                            <a id="id_tab_1" role="tab" aria-controls="tab_1"
                               class="list-group-item list-group-item-action<?= $tab === '1' ? ' active' : '' ?>"
                               href="#tab_1" data-bs-toggle="list">
                                1. Dados da empresa
                            </a>
                            <a id="id_tab_2" role="tab" aria-controls="tab_2"
                               class="list-group-item list-group-item-action<?= $tab === '2' ? ' active' : '' ?>"
                               href="#tab_2" data-bs-toggle="list">
                                2. Dados de acesso
                            </a>
                            <a id="id_tab_3" role="tab" aria-controls="tab_3"
                               class="list-group-item list-group-item-action<?= $tab === '3' ? ' active' : '' ?>"
                               href="#tab_3" data-bs-toggle="list">
                                3. Logo
                            </a>
                            <?php if (($_SESSION['user']['role'] ?? '') == 'Product Company'): ?>
                                <a id="id_tab_4" role="tab" aria-controls="tab_4"
                                   class="list-group-item list-group-item-action<?= $tab === '4' ? ' active' : '' ?>"
                                   href="#tab_4" data-bs-toggle="list">
                                    4. Produtos
                                </a>
                            <?php elseif (in_array(($_SESSION['user']['role'] ?? ''), ['Service Company', 'Medical Center', 'Medicine Station'])): ?>
                                <a id="id_tab_5" role="tab" aria-controls="tab_5"
                                   class="list-group-item list-group-item-action<?= $tab === '5' ? ' active' : '' ?>"
                                   href="#tab_5" data-bs-toggle="list">
                                    4. Serviços
                                </a>
                            <?php endif; ?>
                            <?php if ($_SESSION['user']['wanna_be_an_affiliate'] ?? ''): ?>
                                <a id="id_tab_6" aria-controls="tab_6"
                                   class="list-group-item list-group-item-action"
                                   href="<?= BASE_URL . 'privacy-policy.php?tab=1' ?>">
                                    5. <u>Meus convidados</u>
                                </a>
                            <?php endif; ?>
                            <!--<a id="id_tab_7" aria-controls="tab_7"
                               class="list-group-item list-group-item-action"
                               href="<?php /*= BASE_URL . 'privacy-policy.php?tab=1' */ ?>">
                                5. <u>Central de plantões</u>
                            </a>
                            <?php /*if (!in_array(($_SESSION['user']['role'] ?? ''), ['Product Company', 'Service Company', 'Medical Center', 'Medicine Station'])): */ ?>
                                <a id="id_tab_8" aria-controls="tab_8"
                                   class="list-group-item list-group-item-action"
                                   href="<?php /*= BASE_URL . 'central-vagas.php?tab=1' */ ?>">
                                    6. <u>Central de vagas</u>
                                </a>
                            --><?php /*endif; */ ?>
                        </div>
                    </div>
                    <br>
                </div>
                <div class="col-12 col-sm-9">
                    <div class="card">
                        <div class="card-body">

                            <div class="tab-content">

                                <div class="tab-pane<?= $tab === '1' ? ' show active' : '' ?>" id="tab_1"
                                     role="tabpanel" aria-labelledby="id_tab_1" tabindex="0">
                                    <div class="row justify-content-between">
                                    </div>
                                    <form action="#" id="form_personal_data" class="form-horizontal" autocomplete="off">
                                        <div class="row">
                                            <div class="col-12 col-md">
                                                <label for="name">Nome</label>
                                                <input type="text" id="name" class="form-control" name="name"
                                                       value="<?= $_SESSION['user']['name'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-auto mb-3">
                                                <label for="form_id">Código do fornecedor</label>
                                                <input type="text" id="form_id" name="id"
                                                       value="<?= $_SESSION['user']['id'] ?? '' ?>"
                                                       class="form-control" readonly>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <?php if (empty($_SESSION['user']['wanna_be_an_affiliate'])): ?>
                                                <div class="col-12 col-md-3 mb-3 align-self-end">
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                            data-bs-toggle="modal" data-bs-target="#modal_afiliado"
                                                            title="Clique e conheça os benefícios de ser um afiliado">
                                                        Conheça o Programa Afiliados
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                            <!--<div class="col-12 col-md-auto mb-3 align-self-end">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="wanna_be_an_affiliate"
                                                           id="form_personal_data_wanna_be_an_affiliate"
                                                           value="<?php /*= $_SESSION['user']['wanna_be_an_affiliate'] ?? '' */ ?>"<?php /*= $_SESSION['user']['wanna_be_an_affiliate'] ?? '' ? ' checked' : '' */ ?>>
                                                    <label class="form-check-label"
                                                           for="form_personal_data_wanna_be_an_affiliate">
                                                        Quero ser afiliado
                                                    </label>
                                                </div>
                                            </div>-->
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md">
                                                <label for="cnpj">CNPJ</label>
                                                <input type="text" id="cnpj" name="cnpj" class="form-control cnpj"
                                                       value="<?= $_SESSION['user']['cnpj'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md">
                                                <label for="phone">Telefone (WhatsApp)</label>
                                                <input type="text" id="phone" name="phone" class="form-control phone"
                                                       placeholder="Telefone (WhatsApp)"
                                                       value="<?= $_SESSION['user']['phone'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md">
                                                <label for="plan">Seu plano</label>
                                                <input type="text" id="plan" name="plan" class="form-control"
                                                       value="<?= $planName ?>" readonly>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <label for="address">Av./rua</label>
                                                <input type="text" id="address" name="address"
                                                       class="form-control"
                                                       value="<?= $_SESSION['user']['address'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="number">Número</label>
                                                <input type="text" id="number" name="number"
                                                       class="form-control number"
                                                       value="<?= $_SESSION['user']['address_number'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-auto">
                                                <label for="state_id">Estado</label>
                                                <select name="state_id" id="state_id" class="form-select"
                                                        onchange="search_cities_personal_data();">
                                                    <option value=""<?= empty($_SESSION['user']['state_id'] ?? null) ? ' selected' : '' ?>>
                                                        Estado
                                                    </option>
                                                    <?php foreach ($states as $stateId => $stateCode): ?>
                                                        <option value="<?= $stateId ?>"<?= ($_SESSION['user']['state_id'] ?? null) == $stateId ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col">
                                                <label for="city_id">Cidade</label>
                                                <select name="city_id" id="city_id" class="form-select">
                                                    <option value=""<?= empty($_SESSION['user']['city_id'] ?? null) ? ' selected' : '' ?>>
                                                        Cidade
                                                    </option>
                                                    <?php foreach ($cities as $cityId => $cityName): ?>
                                                        <option value="<?= $cityId ?>"<?= ($_SESSION['user']['city_id'] ?? null) == $cityId ? ' selected' : '' ?>><?= $cityName ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="zip_code">CEP (somente números)</label>
                                                <input type="text" id="zip_code" name="zip_code"
                                                       class="form-control zip_code"
                                                       value="<?= $_SESSION['user']['zip_code'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md">
                                                <label for="neighborhood">Bairro</label>
                                                <input type="text" id="neighborhood" name="neighborhood"
                                                       class="form-control"
                                                       value="<?= $_SESSION['user']['neighborhood'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md">
                                                <label for="site">Site</label>
                                                <input type="text" id="site" name="company_url"
                                                       class="form-control"
                                                       value="<?= $_SESSION['user']['company_url'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <!--<div class="row">
                                            <div class="col">
                                                <label for="email">E-mail</label>
                                                <input type="text" id="email" name="email"
                                                       class="form-control"
                                                       value="<?php /*= $_SESSION['user']['email'] */ ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>-->
                                        <div class="row">
                                            <div class="col-auto form-group text-center">
                                                <br>
                                                <button id="btn_save_personal_data" class="btn btn-success"
                                                        type="button" onclick="save_personal_data();">
                                                    Salvar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane<?= $tab === '2' ? ' show active' : '' ?>" id="tab_2"
                                     role="tabpanel" aria-labelledby="id_tab_2" tabindex="0">
                                    <div class="row justify-content-between">
                                    </div>
                                    <form action="#" id="form_access_data" class="form-horizontal" autocomplete="off">
                                        <div class="row">
                                            <div class="col">
                                                <label>E-mail *</label>
                                                <input type="email" id="email" class="form-control" name="email"
                                                       value="<?= $_SESSION['user']['email'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <label for="password">Senha</label>
                                                <input type="password" id="password" name="password"
                                                       class="form-control password_access" autocomplete="new-password"
                                                       disabled>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <label for="confirm_password">Confirmar senha</label>
                                                <input type="password" id="confirm_password" name="confirm_password"
                                                       class="form-control password_access" autocomplete="new-password"
                                                       disabled>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row justify-content-between">
                                            <div class="col">
                                                <br>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="edit_password_access"
                                                               name="edit_password">
                                                        Editar senha <span class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-auto form-group text-center">
                                                <br>
                                                <button id="btn_save_access_data" class="btn btn-success"
                                                        type="button" onclick="save_access_data();">
                                                    Salvar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane<?= $tab === '3' ? ' show active' : '' ?>" id="tab_3"
                                     role="tabpanel" aria-labelledby="id_tab_3" tabindex="0">
                                    <div class="row justify-content-between">
                                        <div class="col">
                                            <h6>Insira uma logomarca <i>(120x120 pixels)</i>
                                            </h6>
                                        </div>
                                    </div>
                                    <form action="#" id="form_photo_video" class="form-horizontal"
                                          enctype="multipart/form-data" autocomplete="off">
                                        <div class="row">
                                            <div class="col-12 col-md">
                                                <div class="form-group">
                                                    <label for="" class="col-sm-4 control-label">Logo existente</label>
                                                    <div class="col-sm-8">
                                                        <img src="assets/uploads/<?= $user['photo'] ?: 'no-photo1.jpg' ?>"
                                                             class="existing-photo" style="height: 80px;" alt="">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-1">
                                                    <label for="" class="col-sm-4 control-label">Alterar foto</label>
                                                    <div class="col-sm-8">
                                                        <input type="file" name="photo" accept="image/*">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-auto">
                                                <button id="btn_save_photo_video" class="btn btn-success"
                                                        type="button" onclick="save_photo_video();">
                                                    Salvar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane<?= $tab === '4' ? ' show active' : '' ?>" id="tab_4"
                                     role="tabpanel" aria-labelledby="id_tab_4" tabindex="0">
                                    <div class="col">
                                        <h5>Cadastre os produtos que sua empresa presta (Genéricos e Específicos)</h5>
                                    </div>
                                    <ul class="nav nav-tabs nav-fill" id="myTabProducts" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="default_product_tab"
                                                    data-bs-toggle="tab" data-bs-target="#default_product_tab_pane"
                                                    type="button" role="tab" aria-controls="default_product_tab_pane"
                                                    aria-selected="true">Produtos genéricos
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="product_tab" data-bs-toggle="tab"
                                                    data-bs-target="#product_tab_pane" type="button" role="tab"
                                                    aria-controls="product_tab_pane" aria-selected="false">Produtos
                                                específicos
                                            </button>
                                        </li>
                                    </ul>
                                    <br>
                                    <div class="tab-content" id="myTabProductsContent">
                                        <div class="tab-pane fade show active" id="default_product_tab_pane"
                                             role="tabpanel" aria-labelledby="default_product_tab" tabindex="0">
                                            <div class="row justify-content-end">
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_company_default_products"
                                                            onclick="save_company_default_products();">Salvar
                                                    </button>
                                                    <!--<button type="button" class="btn btn-outline-primary"
                                                            onclick="add_company_product();">
                                                                <span class="d-none d-sm-block">
                                                                    <i class="fa fa-plus"></i> Produto</span>
                                                        <span class="d-block d-sm-none"><i
                                                                    class="fa fa-plus"></i></span>
                                                    </button>-->
                                                </div>
                                            </div>
                                            <form id="form_company_default_products" type="post">
                                                <div class="table-responsive">
                                                    <table id="table_company_default_products"
                                                           class="table table-hover table-sm"
                                                           style="width: 100%;">
                                                        <thead>
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Produto</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                    </table>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="product_tab_pane" role="tabpanel"
                                             aria-labelledby="product_tab" tabindex="0">
                                            <div class="row justify-content-between">
                                                <div class="col">
                                                    <h6>Clique no botão "+ Produto" e informe a seus clientes os
                                                        produtos que sua empresa comercializa</h6>
                                                </div>
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-outline-primary"
                                                            onclick="add_company_product();">
                                                        <span class="d-none d-sm-block">
                                                            <i class="fa fa-plus"></i> Produto</span>
                                                        <span class="d-block d-sm-none"><i
                                                                    class="fa fa-plus"></i></span>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="table_company_products"
                                                       class="table table-striped table-sm"
                                                       style="width: 100%;">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">Produto</th>
                                                        <th scope="col">Ações</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                            <div id="modal_company_product" class="modal fade" tabindex="-1"
                                                 role="dialog">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Produto</h4>
                                                            <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form id="form_company_product"
                                                                  class="form" action="#" method="post"
                                                                  autocomplete="off">
                                                                <input type="hidden" name="id" value="">
                                                                <input type="hidden" name="category" value="Product">
                                                                <div class="col-12 col-md">
                                                                    <label for="product_name">Nome</label>
                                                                    <input type="text" id="product_name" name="name"
                                                                           class="form-control">
                                                                    <span class="help-block text-danger"></span>
                                                                    <!--                                                                    <ul class="list-group list-group-flush">-->
                                                                    <?php /*foreach ($produtosImportados as $k => $produtoImportado): */ ?><!--
                                                                    <li class="list-group-item">
                                                                        <input class="form-check-input me-1"
                                                                               type="checkbox" value="<?php /*= $k */ ?>"
                                                                               id="firstCheckbox_<?php /*= $k */ ?>">
                                                                        <label class="form-check-label"
                                                                               for="firstCheckbox_<?php /*= $k */ ?>"><?php /*= $produtoImportado */ ?></label>
                                                                    </li>
                                                                --><?php /*endforeach; */ ?>
                                                                    <!--                                                                    </ul>-->
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-success"
                                                                    id="btn_save_company_product"
                                                                    onclick="save_company_product();">Salvar
                                                            </button>
                                                            <button type="button" class="btn btn-light"
                                                                    data-bs-dismiss="modal">
                                                                Cancelar
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '5' ? ' show active' : '' ?>" id="tab_5"
                                     role="tabpanel" aria-labelledby="id_tab_5" tabindex="0">
                                    <div class="col">
                                        <h5>Cadastre os serviços que sua empresa presta (Genéricos e Específicos)</h5>
                                    </div>
                                    <ul class="nav nav-tabs nav-fill" id="myTabServices" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="default_service_tab"
                                                    data-bs-toggle="tab" data-bs-target="#default_service_tab_pane"
                                                    type="button" role="tab" aria-controls="default_service_tab_pane"
                                                    aria-selected="true">Serviços genéricos
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="service_tab" data-bs-toggle="tab"
                                                    data-bs-target="#service_tab_pane" type="button" role="tab"
                                                    aria-controls="service_tab_pane" aria-selected="false">Serviços
                                                específicos
                                            </button>
                                        </li>
                                    </ul>
                                    <br>
                                    <div class="tab-content" id="myTabServicesContent">
                                        <div class="tab-pane fade show active" id="default_service_tab_pane"
                                             role="tabpanel" aria-labelledby="default_service_tab" tabindex="0">
                                            <div class="row justify-content-end">
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_company_default_services"
                                                            onclick="save_company_default_services();">Salvar
                                                    </button>
                                                </div>
                                            </div>
                                            <form id="form_company_default_services" type="post">
                                                <div class="table-responsive">
                                                    <table id="table_company_default_services"
                                                           class="table table-hover table-sm" style="width: 100%;">
                                                        <thead>
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Serviço</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                    </table>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="service_tab_pane" role="tabpanel"
                                             aria-labelledby="service_tab" tabindex="0">
                                            <div class="row justify-content-between">
                                                <div class="col">
                                                    <h6>Clique no botão "+ Serviço" e informe a seus clientes os
                                                        produtos que sua empresa comercializa</h6>
                                                </div>
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-outline-primary"
                                                            onclick="add_company_service();">
                                                        <span class="d-none d-sm-block">
                                                            <i class="fa fa-plus"></i> Serviço</span>
                                                        <span class="d-block d-sm-none"><i
                                                                    class="fa fa-plus"></i></span>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="table_company_services"
                                                       class="table table-striped table-sm"
                                                       style="width: 100%;">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">Serviço</th>
                                                        <th scope="col">Ações</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>


                                    <div id="modal_company_service" class="modal fade" tabindex="-1"
                                         role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Serviço</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_company_service" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <input type="hidden" name="id" value="">
                                                        <input type="hidden" name="category" value="Service">
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="service_family_name">Família</label>
                                                                <select name="family_name" id="service_family_name"
                                                                        class="form-select">
                                                                    <option value="">Nenhum</option>
                                                                    <?php foreach ($defaultServiceFamilies as $defaultServiceFamilyId => $defaultServiceFamilyName): ?>
                                                                        <option value="<?= $defaultServiceFamilyId ?>"><?= $defaultServiceFamilyName ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="service_name">Nome</label>
                                                                <input type="text" name="name" id="service_name"
                                                                       class="form-control" value="">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_company_service"
                                                            onclick="save_company_service();">Salvar
                                                    </button>
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '6' ? ' show active' : '' ?>" id="tab_6"
                                     role="tabpanel" aria-labelledby="id_tab_6" tabindex="0">
                                    <div class="row">
                                        <div class="col">
                                            <h6>Clique no botão "+ Curso" e informe a seus clientes os cursos que sua
                                                empresa disponibiliza</h6>
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="add_company_course();">
                                                <span class="d-none d-sm-block">
                                                    <i class="fa fa-plus"></i> Curso</span>
                                                <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_company_courses" class="table table-striped table-sm"
                                               style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th scope="col">Nome</th>
                                                <th scope="col">Ano</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                    <div id="modal_company_course" class="modal fade" tabindex="-1"
                                         role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Curso</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_company_course" class="form"
                                                          action="#" method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="course">Curso</label>
                                                                <input type="text" class="form-control" name="course"
                                                                       id="course">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-3">
                                                                <label for="year">Ano</label>
                                                                <input type="text" class="form-control year" name="year"
                                                                       id="year">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-4">
                                                                <label for="status">Status</label>
                                                                <select name="status" id="status" class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <option value="Cursando">Cursando</option>
                                                                    <option value="Incompleto">Incompleto</option>
                                                                    <option value="Completo">Completo</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_company_course"
                                                            onclick="save_company_course();">Salvar
                                                    </button>
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '7' ? ' show active' : '' ?>" id="tab_7"
                                     role="tabpanel" aria-labelledby="id_tab_7" tabindex="0">
                                    <div class="row justify-content-between">
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="add_job_exchange();">
                                                <span class="d-none d-sm-block"><i
                                                            class="fa fa-plus"></i> Adicionar plantão</span>
                                                <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_job_exchanges" class="table table-striped table-sm"
                                               style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th scope="col">Data de publicação</th>
                                                <th scope="col">Profissional requisitado</th>
                                                <th scope="col">UF</th>
                                                <th scope="col">Cidade</th>
                                                <th scope="col">Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>

                                    <div id="modal_job_exchange" class="modal fade" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Adicionar plantão</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_job_exchange" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="exchange_id" value="">
                                                        <input type="hidden" name="company_id"
                                                               value="<?= $_SESSION['user']['id'] ?? '' ?>">
                                                        <div class="row">
                                                            <div class="col-12 col-md-7">
                                                                <label for="requested_professional">Profissional
                                                                    desejado *</label>
                                                                <input type="text" class="form-control"
                                                                       name="requested_professional"
                                                                       id="requested_professional"
                                                                       placeholder="Profissional desejado">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <label for="publication_date">Data de publicação
                                                                    *</label>
                                                                <input type="text" class="form-control text-center date"
                                                                       name="publication_date" id="publication_date"
                                                                       placeholder="dd/mm/aaaa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="job_exchange_keywords">Palavras-chave
                                                                    (Cuidador, enfermeiro,
                                                                    dentista, médico...)</label>
                                                                <textarea id="job_exchange_keywords" type="text"
                                                                          class="form-control tagsinput"
                                                                          data-role="tagsinput"
                                                                          name="keywords"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-7">
                                                                <label for="contractor_name">Contratante *</label>
                                                                <input type="text" class="form-control"
                                                                       name="contractor_name"
                                                                       id="contractor_name"
                                                                       placeholder="Nome do contratante">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <label for="contractor_type">Tipo de contratante
                                                                    *</label>
                                                                <select name="contractor_type" id="contractor_type"
                                                                        class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <option value="1">Pessoa física</option>
                                                                    <option value="2">Pessoa jurídica</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-2">
                                                                <label for="job_exchange_status">Status *</label>
                                                                <select name="status" id="job_exchange_status"
                                                                        class="form-select">
                                                                    <option value="1">Aberta</option>
                                                                    <option value="2">Fechada</option>
                                                                    <option value="3">Proc. seletivo</option>
                                                                    <option value="4">Inativa</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-2">
                                                                <label for="job_exchange_state_id">Estado</label>
                                                                <select name="state_id" id="job_exchange_state_id"
                                                                        class="form-select"
                                                                        onchange="search_job_exchange_cities();">
                                                                    <option value="">selecione...</option>
                                                                    <?php foreach ($states as $stateId => $stateCode): ?>
                                                                        <option value="<?= $stateId ?>"<?= $stateId == '35' ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-4">
                                                                <label for="job_exchange_city_id">Cidade</label>
                                                                <select name="city_id" id="job_exchange_city_id"
                                                                        class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <?php foreach ($cities as $cityId => $cityName): ?>
                                                                        <option value="<?= $cityId ?>"><?= $cityName ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <label for="workday">Jornada de trabalho</label>
                                                                <select name="workday" id="workday" class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <option value="1">Período integral</option>
                                                                    <option value="2">Meio período</option>
                                                                    <option value="3">Escala</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>

                                                            <div class="col-12 col-md-3">
                                                                <label for="type_of_contract">Tipo de contrato</label>
                                                                <select name="type_of_contract" id="type_of_contract"
                                                                        class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <option value="Autônomo">Autônomo</option>
                                                                    <option value="CLT">CLT</option>
                                                                    <option value="PJ">PJ</option>
                                                                    <option value="MEI">MEI</option>
                                                                    <option value="Temporário">Temporário</option>
                                                                    <option value="Estágio">Estágio</option>
                                                                    <option value="Jovem aprendiz">Jovem aprendiz
                                                                    </option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-6">
                                                                <label for="work_schedule">Horário de trabalho</label>
                                                                <input type="text" class="form-control"
                                                                       name="work_schedule"
                                                                       id="work_schedule"
                                                                       placeholder="Horário de trabalho">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-6">
                                                                <label for="weekdays">Dias da semana</label>
                                                                <input type="text" class="form-control"
                                                                       name="weekdays"
                                                                       id="weekdays"
                                                                       placeholder="Dias da semana">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-6">
                                                                <label for="contact_email">E-mail para contato</label>
                                                                <input type="text" class="form-control"
                                                                       name="contact_email"
                                                                       id="contact_email"
                                                                       placeholder="E-mail para contato">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-6">
                                                                <label for="contact_phone">Telefone para contato</label>
                                                                <input type="text" class="form-control"
                                                                       name="contact_phone"
                                                                       id="contact_phone"
                                                                       placeholder="Telefone para contato">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="contact_name">Pessoas de contato</label>
                                                                <input type="text" class="form-control"
                                                                       name="contact_name"
                                                                       id="contact_name"
                                                                       placeholder="Pessoas de contato">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="description_of_activities">Descrição das
                                                                    atividades</label>
                                                                <textarea type="text" class="form-control"
                                                                          name="description_of_activities"
                                                                          id="description_of_activities"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="required_training">Formação
                                                                    requerida</label>
                                                                <textarea type="text" class="form-control"
                                                                          name="required_training"
                                                                          id="required_training"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-6">
                                                                <label for="minimum_schooling_required">Escolaridade
                                                                    mínima requerida</label>
                                                                <select name="minimum_schooling_required"
                                                                        id="minimum_schooling_required"
                                                                        class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <option value="0">Nenhuma</option>
                                                                    <option value="1">Ensino fundamental completo
                                                                    </option>
                                                                    <option value="2">Ensino médio completo</option>
                                                                    <option value="3">Ensino técnico (nível médio)
                                                                    </option>
                                                                    <option value="4">Ensino superior completo</option>
                                                                    <option value="5">Pós-graduação completa</option>
                                                                    <option value="6">Mestrado</option>
                                                                    <option value="7">Doutorado</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <label for="">Remuneração</label>
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text"
                                                                              id="addon_salary">$</span>
                                                                    </div>
                                                                    <input type="text" name="salary"
                                                                           class="form-control text-end money"
                                                                           maxlength="13"
                                                                           aria-label="Pretensão salarial"
                                                                           aria-describedby="addon_salary">
                                                                    <span class="help-block text-danger"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <label for="compensation_type">Tipo de
                                                                    remuneração</label>
                                                                <select name="compensation_type" id="compensation_type"
                                                                        class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <option value="1">Por mês</option>
                                                                    <option value="2">Por dia</option>
                                                                    <option value="3">Por hora</option>
                                                                    <option value="4">Por job</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="benefits">Benefícios</label>
                                                                <textarea type="text" class="form-control"
                                                                          name="benefits" id="benefits"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="practical_experience_required">Experiência
                                                                    prática requerida</label>
                                                                <textarea type="text" class="form-control"
                                                                          name="practical_experience_required"
                                                                          id="practical_experience_required"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-success"
                                                            onclick="save_job_exchange();">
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

                                <div class="tab-pane<?= $tab === '8' ? ' show active' : '' ?>" id="tab_8"
                                     role="tabpanel" aria-labelledby="id_tab_8" tabindex="0">
                                    <div class="row justify-content-between">
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="search_exchanges();">Procurar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h6 class="col">
                                            <strong>Preencha os campos abaixo e acione o botão "Procurar"</strong>
                                        </h6>
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-12 col-md">
                                            <div class="row">
                                                <div class="col">
                                                    <label for="office2">Sua profissão (Cuidador, enfermeiro, dentista,
                                                        médico...)</label>
                                                    <input autocomplete="off" type="text" id="office2"
                                                           class="form-control" placeholder="Todas"
                                                           value="">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-auto">
                                                    <label for="st2">Estado</label>
                                                    <select id="st2" class="form-select"
                                                            onchange="search_cities_shifts();">
                                                        <option value=""<?= empty($_SESSION['user']['state_code'] ?? null) ? ' selected' : '' ?>>
                                                            Todos
                                                        </option>
                                                        <?php foreach ($states as $stateCode): ?>
                                                            <option value="<?= $stateCode ?>"<?= ($_SESSION['user']['state_code'] ?? null) ?? '' == $stateCode ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                                <div class="col">
                                                    <label for="ct2">Cidade</label>
                                                    <select id="ct2" class="form-select">
                                                        <option value=""<?= empty($_SESSION['user']['city_name'] ?? null) ? ' selected' : '' ?>>
                                                            Todas
                                                        </option>
                                                        <?php foreach ($cities as $cityName): ?>
                                                            <option value="<?= $cityName ?>"<?= ($_SESSION['user']['city_name'] ?? '') == $cityName ? ' selected' : '' ?>><?= $cityName ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <label for="lc2">Bairro</label>
                                                    <input autocomplete="off" type="text" id="lc2" class="form-control"
                                                           value="" placeholder="Todos">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md d-none d-md-block">
                                            <img src="<?= BASE_URL . 'assets/uploads/Vagas1.jpg' ?>" alt="">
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

    <div id="modal_planos" class="modal fade" tabindex="-1" data-backdrop="static" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><span id="title_plans" class="text-primary uppercase">PLANOS</span>
                    </h4>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-bordered">
                        <thead>
                        <tr>
                            <th class="text-primary"><h4>Serviços gratuitos</h4></th>
                            <th class="text-center">Bronze (grátis)</th>
                            <th class="text-center">Ouro (R$ <?= $investmentValueCompany ?>)</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>Divulgação de produtos</td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Divulgação de serviços</td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Divulgação de plantões</td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Divulgação de vagas</td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <th role="row" colspan="3" class="text-primary"><h4>Serviços pagos</h4></th>
                        </tr>
                        <tr>
                            <td>Receber solicitação de orçamento</td>
                            <td></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Divulgar produtos via e-mais</td>
                            <td></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Divulgar serviços via e-mais</td>
                            <td></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Divulgar banner na página inicial</td>
                            <td></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Divulgar empresa na página de busca</td>
                            <td></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td class="text-center" colspan="2">
                                <button id="welcome_role" type="button" class="btn btn-default"
                                        data-bs-dismiss="modal">
                                    Fechar
                                </button>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-primary btn-block text-nowrap"
                                        onclick="contratarPlano();">Contratar
                                </button>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="modal_plano_ouro" class="modal fade" tabindex="-1" data-backdrop="static" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><span id="title_plano_ouro" class="uppercase">PLANO OURO</span>
                    </h4>
                </div>
                <div class="modal-body">
                    <p style="font-size: 18px;" class="text-center">Veja quanto você ganha com esse plano</p>
                    <form id="form_plano_ouro">
                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <label for="average_value" class="form-label">Valor médio de lucro/produto</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text">R$</label>
                                    </div>
                                    <select id="average_value" class="form-select" autocomplete="off">
                                        <option value="">Selecione...</option>
                                        <?php for ($i = 10; $i <= 200; $i += 5): ?>
                                            <option value="<?= $i ?>"><?= $i ?>,00</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <label for="hours_per_month" class="form-label">Produtos vendidos por semana</label>
                                <select id="hours_per_month" class="form-select" autocomplete="off">
                                    <option value="">Selecione...</option>
                                    <?php for ($i = 2; $i <= 20; $i += 2): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-lg-6 offset-lg-3">
                                <label for="monthly_revenue" class="form-label text-nowrap">Você ganha com esses
                                    produtos</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">R$</span>
                                    </div>
                                    <input type="text" class="form-control" id="monthly_revenue"
                                           autocomplete="off" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-lg-6 offset-lg-3">
                                <label for="investment" class="form-label">Você paga por sua divulgação</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">R$</span>
                                    </div>
                                    <input type="text" id="investment" class="form-control money"
                                           value="<?= $investmentValueCompany ?>" autocomplete="off" readonly>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="text-center">
                        <p style="font-size: 22px;">Com o que você ganha com apenas um cliente, você paga sua
                            mensalidade e ainda te sobra</p>
                        <h3><span id="individual_return_on_investment">R$ 0,00</span></h3>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn btn-primary text-nowrap" onclick="ativarPlano();">
                                Ativar plano
                            </button>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">
                                Fechar
                            </button>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modal_afiliado" class="modal fade" tabindex="-1" data-backdrop="static" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><span id="title_plano_ouro" class="uppercase">PROGRAMA "AFILIADOS"</span>
                    </h4>
                </div>
                <div class="modal-body">
                    <h5 style="font-weight: bold; color: <?= '#' . $color_front_end ?>;">O que é ser um afiliado?</h5>
                    <p>Mussum Ipsum, cacilds vidis litro abertis. Morbi viverra placerat justo, vel pharetra turpis.
                        Ainda é segunda-feris e já tô sem paciêncis! Sapien in monti palavris qui num significa nadis i
                        pareci latim. Eu nunca mais boto a boca num copo de cachaça, agora eu só uso canudis!</p>
                    <h5 style="font-weight: bold; color: <?= '#' . $color_front_end ?>;">Benefícios de um afiliado:</h5>
                    <p>Mussum Ipsum, cacilds vidis litro abertis. Casamentiss faiz malandris se pirulitá. Quem num gosta
                        di mim que vai caçá sua turmis! Si num tem leite então bota uma pinga aí cumpadi! Paisis,
                        filhis, espiritis santis.</p>
                    <h5 style="font-weight: bold; color: <?= '#' . $color_front_end ?>;">Custo de ser um afiliado:</h5>
                    <p>Mussum Ipsum, cacilds vidis litro abertis. Quem num gosta di mim que vai caçá sua turmis!
                        Interagi no mé, cursus quis, vehicula ac nisi. In elementis mé pra quem é amistosis quis leo.
                        Ainda é segunda-feris e já tô sem paciêncis!</p>
                    <h5 style="font-weight: bold; color: <?= '#' . $color_front_end ?>;">Como ganhar dinheiro como
                        afiliado?</h5>
                    <p>Mussum Ipsum, cacilds vidis litro abertis. Todo mundo vê os porris que eu tomo, mas ninguém vê os
                        tombis que eu levo! Casamentiss faiz malandris se pirulitá. Mé faiz elementum girarzis, nisi
                        eros vermeio. A ordem dos tratores não altera o pão duris.</p>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn btn-primary text-nowrap" onclick="serUmAfiliado();">
                                Clique aqui para se tornar um afiliado
                            </button>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">
                                Não desejo ser um afiliado por hora
                            </button>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once('scripts_js.php'); ?>

    <script src="<?= BASE_URL ?>js/jquery.inputmask.js"></script>
    <script src="<?= BASE_URL ?>js/inputmask.extensions.js"></script>
    <script src="<?= BASE_URL ?>js/inputmask.date.extensions.js"></script>
    <script src="<?= BASE_URL ?>js/jquery.maskMoney.min.js"></script>

    <script>
        $('.cpf').inputmask({mask: '999.999.999-99', greedy: false});
        $('.zip_code').inputmask({mask: '99999999', clearIncomplete: false});
        $('.date').inputmask({
            alias: 'datetime',
            inputFormat: 'dd/mm/yyyy',
            placeholder: 'dd/mm/aaaa',
            showMaskOnHover: false,
            showMaskOnFocus: false
        });
        $('.number').inputmask({mask: '99999999999', greedy: false});
        $('.year').inputmask({mask: '9999', greedy: false});
        $(".money").maskMoney({
            decimal: ',',
            thousands: '.'
        });


        const table_vacancy_job = $('#table_vacancy_job').DataTable({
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
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        const table_job_exchanges = $('#table_job_exchanges').DataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($jobExchanges) ?>,
            columnDefs: [
                {
                    className: 'text-center',
                    targets: [0, 2]
                },
                {
                    width: '50%',
                    targets: [1, 3]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        const table_job_offer = $('#table_job_offer').DataTable({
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
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        const table_company_default_products = $('#table_company_default_products').DataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            iDisplayLength: -1,
            scrollCollapse: true,
            scrollY: '400px',
            data: <?= json_encode($companyDefaultProducts) ?>,
            columnDefs: [
                {
                    orderable: false,
                    targets: 0
                },
                {
                    width: '100%',
                    className: 'text-nowrap',
                    targets: 1
                }
            ]
        });


        const table_company_products = $('#table_company_products').DataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            iDisplayLength: -1,
            scrollCollapse: true,
            scrollY: '400px',
            data: <?= json_encode($companyProducts) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    orderable: false,
                    className: 'text-nowrap',
                    targets: 1
                }
            ]
        });


        const table_company_default_services = $('#table_company_default_services').DataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            iDisplayLength: -1,
            scrollCollapse: true,
            scrollY: '400px',
            data: <?= json_encode($companyDefaultServices) ?>,
            columnDefs: [
                {
                    orderable: false,
                    targets: 0
                },
                {
                    width: '100%',
                    className: 'text-nowrap',
                    targets: 1
                }
            ]
        });


        const table_company_services = $('#table_company_services').DataTable({
            info: false,
            searching: false,
            lengthChange: false,
            data: <?= json_encode($companyServices) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: [0]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        const table_company_courses = $('#table_company_courses').DataTable({
            info: false,
            searching: false,
            lengthChange: false,
            data: <?= json_encode($professionalCourses) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: [0]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        $(document).on('shown.bs.tab', function () {
            $.fn.DataTable.tables({visible: true, api: true}).columns.adjust();
        });


        function search_cities_personal_data() {
            let id = $('#form_personal_data [name="state_id"]').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: function () {
                    $('#form_personal_data [name="state_id"], #form_personal_data [name="city_id"]').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#form_personal_data [name="city_id"]').html(cities);
                },
                complete: function () {
                    $('#form_personal_data [name="state_id"], #form_personal_data [name="city_id"]').prop('disabled', false);
                }
            });
        }


        function save_personal_data() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/savePersonalData' ?>',
                type: 'POST',
                data: $('#form_personal_data').serialize(),
                beforeSend: function () {
                    $('#btn_save_personal_data').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        alert('Dados salvos com sucesso!');
                        location.href = 'area-da-empresa.php';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_personal_data [name="' + key + '"]';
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
                    $('#btn_save_personal_data').prop('disabled', false);
                }
            });
        }


        function save_access_data() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/saveAccount' ?>',
                type: 'POST',
                data: $('#form_access_data').serialize(),
                beforeSend: function () {
                    $('#btn_save_access_data').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        alert('Dados salvos com sucesso!');
                        location.href = 'area-da-empresa.php?tab=<?= $tabAccessData ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_access_data [name="' + key + '"]';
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
                    $('#btn_save_access_data').prop('disabled', false);
                }
            });
        }


        function save_photo_video() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/savePhotoVideo' ?>',
                type: 'POST',
                dataType: 'json',
                data: new FormData($('#form_photo_video')[0]),
                enctype: 'multipart/form-data',
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function () {
                    $('#btn_save_photo_video').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        alert('Dados salvos com sucesso!');
                        location.href = 'area-da-empresa.php?tab=<?= $tabPhotoVideo ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_photo_video [name="' + key + '"]';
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
                    $('#btn_save_photo_video').prop('disabled', false);
                }
            });
        }


        $('#edit_password_access').on('change', function (e) {
            if (e.target.checked) {
                $('.password_access').attr('disabled', false);
                $('.password_access').parent('div').children('label').append(' *');
            } else {
                setTimeout(function () {
                    $('.password_access').val(' ');
                }, 1);
                setTimeout(function () {
                    $('.password_access').val('');
                }, 1);
                $('.password_access').attr('disabled', true);
                $('.password_access').parent('div').children('label').each(function (i, e) {
                    $(e).html($(e).html().replace(' *', ''));
                });
            }
        });


        function add_company_product() {
            $('#form_company_product')[0].reset();
            $('#company_product_meta_keyword').tagsinput('removeAll');
            $('#form_company_product input[name="id"]').val('');
            $('#form_company_product span.help-block').text('');
            $('#modal_company_product .modal-title').html('Adicionar produto');
            $('#modal_company_product').modal('show');
        }


        function edit_company_product(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/editProduct' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            if ($('#form_company_product [name="' + key + '"]').is(':file')) {
                                $('#product_' + key).prop('src', value);
                                $('#delete_product_' + key).prop('disabled', value === 'assets/uploads/no-photo.jpg');
                            } else {
                                if ($('#form_company_product [name="' + key + '"]').hasClass('tagsinput') && value !== null) {
                                    value.split(',').forEach(function (v) {
                                        $('#form_company_product [name="' + key + '"]').tagsinput('add', v);
                                    })
                                } else {
                                    $('#form_company_product [name="' + key + '"]').val(value);
                                }
                                $('#form_company_product [name="' + key + '"] ~ span.help-block').text('');
                            }
                        });
                        $('#modal_company_product .modal-title').html('Editar produto');
                        $('#modal_company_product').modal('show');
                    }
                }
            });
        }


        function save_company_default_products() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/saveDefaultProducts' ?>',
                // data: new FormData($('#form_company_product')[0]),
                data: $('#form_company_default_products').serialize(),
                type: 'POST',
                datatype: 'json',
                // enctype: 'multipart/form-data',
                // processData: false,
                // contentType: false,
                // cache: false,
                beforeSend: function () {
                    $('#form_company_default_products .form-group').removeClass('has-error');
                    $('#form_company_default_products span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        alert('Dados salvos com sucesso!');
                        $('#modal_company_default_products').modal('hide');
                        location.href = 'area-da-empresa.php?tab=<?= $tabProducts ?>';
                    } else {
                        $.each(json, function (key, value) {
                            if (key === 'company_user_id') {
                                alert(value);
                            } else {
                                $('#form_company_default_products [name="' + key + '"]').parent('.form-group').addClass('has-error');
                                $('#form_company_default_products [name="' + key + '"] ~ span.help-block').text(value);
                            }
                        });
                    }
                }
            });
        }


        function save_company_product() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/saveProduct' ?>',
                // data: new FormData($('#form_company_product')[0]),
                data: $('#form_company_product').serialize(),
                type: 'POST',
                datatype: 'json',
                // enctype: 'multipart/form-data',
                // processData: false,
                // contentType: false,
                // cache: false,
                beforeSend: function () {
                    $('#form_company_product .form-group').removeClass('has-error');
                    $('#form_company_product span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        alert('Dados salvos com sucesso!');
                        $('#modal_company_product').modal('hide');
                        location.href = 'area-da-empresa.php?tab=<?= $tabProducts ?>';
                    } else {
                        $.each(json, function (key, value) {
                            if (key === 'company_user_id') {
                                alert(value);
                            } else {
                                $('#form_company_product [name="' + key + '"]').parent('.form-group').addClass('has-error');
                                $('#form_company_product [name="' + key + '"] ~ span.help-block').text(value);
                            }
                        });
                    }
                }
            });
        }


        function delete_company_product_photo(photoId) {
            if (confirm('Deseja excluir a foto da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteProductPhoto' ?>',
                    data: {
                        id: $('#form_company_product [name="id"]').val(),
                        photo_id: photoId
                    },
                    success: function ({status, erro}) {
                        if (status) {
                            $('#modal_company_product').modal('hide');
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function delete_company_product(id) {
            if (confirm('Deseja excluir o produto da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteProduct' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.href = 'area-da-empresa.php?tab=<?= $tabProducts ?>';
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function add_company_service() {
            $('#form_company_service')[0].reset();
            $('#company_service_meta_keyword').tagsinput('removeAll');
            $('#form_company_service input[name="id"]').val('');
            $('#form_company_service span.help-block').text('');
            $('#modal_company_service .modal-title').html('Adicionar serviço');
            $('#modal_company_service').modal('show');
        }


        function edit_company_service(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/editService' ?>',
                data: {'id': id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            if ($('#form_company_service [name="' + key + '"]').is(':file')) {
                                $('#form_company_service img').prop('src', value);
                            } else {
                                if ($('#form_company_service [name="' + key + '"]').hasClass('tagsinput') && value !== null) {
                                    value.split(',').forEach(function (v) {
                                        $('#form_company_service [name="' + key + '"]').tagsinput('add', v);
                                    })
                                } else {
                                    $('#form_company_service [name="' + key + '"]').val(value);
                                }
                                $('#form_company_service [name="' + key + '"] ~ span.help-block').text('');
                            }
                        });
                        $('#modal_company_service .modal-title').html('Editar serviço');
                        $('#modal_company_service').modal('show');
                    }
                }
            });
        }


        function save_company_default_services() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/saveDefaultServices' ?>',
                // data: new FormData($('#form_company_default_service')[0]),
                data: $('#form_company_default_services').serialize(),
                type: 'POST',
                datatype: 'json',
                // enctype: 'multipart/form-data',
                // processData: false,
                // contentType: false,
                // cache: false,
                beforeSend: function () {
                    $('#form_company_default_services .form-group').removeClass('has-error');
                    $('#form_company_default_services span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        alert('Dados salvos com sucesso!');
                        location.href = 'area-da-empresa.php?tab=<?= $tabServices ?>';
                    } else {
                        $.each(json, function (key, value) {
                            if (key === 'company_user_id') {
                                alert(value);
                            } else {
                                $('#form_company_default_services [name="' + key + '"]').parent('.form-group').addClass('has-error');
                                $('#form_company_default_services [name="' + key + '"] ~ span.help-block').text(value);
                            }
                        });
                    }
                }
            });
        }


        function save_company_service() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/saveService' ?>',
                // data: new FormData($('#form_company_service')[0]),
                data: $('#form_company_service').serialize(),
                type: 'POST',
                datatype: 'json',
                // enctype: 'multipart/form-data',
                // processData: false,
                // contentType: false,
                // cache: false,
                beforeSend: function () {
                    $('#form_company_service .form-group').removeClass('has-error');
                    $('#form_company_service span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_company_service').modal('hide');
                        location.href = 'area-da-empresa.php?tab=<?= $tabServices ?>';
                    } else {
                        $.each(json, function (key, value) {
                            if (key === 'company_user_id') {
                                alert(value);
                            } else {
                                $('#form_company_service [name="' + key + '"]').parent('.form-group').addClass('has-error');
                                $('#form_company_service [name="' + key + '"] ~ span.help-block').text(value);
                            }
                        });
                    }
                }
            });
        }


        function delete_company_service(id) {
            if (confirm('Deseja excluir o serviço da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteService' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.href = 'area-da-empresa.php?tab=<?= $tabServices ?>';
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function save_company_services() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalServices' ?>',
                type: 'POST',
                data: $('#form_company_service').serialize(),
                beforeSend: function () {
                    $('#btn_save_company_services').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'area-da-empresa.php?tab=<?= $tabServices ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_company_service [name="' + key + '"]';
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
                    $('#btn_save_company_services').prop('disabled', false);
                }
            });
        }


        function add_company_service_provided() {
            $('#form_company_service_provided')[0].reset();
            $('#form_company_service_provided input[name="id"]').val('');
            $('#form_company_service_provided span.help-block').text('');
            $('#modal_company_service_provided .modal-title').html('Adicionar serviço prestado');
            $('#modal_company_service_provided').modal('show');
        }


        function edit_professional_service_provided(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalServiceProvided' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_company_service_provided [name="' + key + '"]').val(value);
                            $('#form_company_service_provided [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_company_service_provided .modal-title').html('Editar serviço prestado');
                        $('#modal_company_service_provided').modal('show');
                    }
                }
            });
        }


        function save_company_service_provided() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalServiceProvided' ?>',
                type: 'POST',
                data: $('#form_company_service_provided').serialize(),
                beforeSend: function () {
                    $('#btn_save_company_service_provided').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_company_service_provided').modal('hide');
                        location.href = 'area-da-empresa.php?tab=<?= $tabServices ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_company_service_provided [name="' + key + '"]';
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
                    $('#btn_save_company_service_provided').prop('disabled', false);
                }
            });
        }


        function delete_company_service_provided(id) {
            if (confirm('Deseja excluir o serviço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalServiceProvided' ?>',
                    data: {'id': id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.href = 'area-da-empresa.php?tab=<?= $tabServices ?>';
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function add_company_course() {
            $('#form_company_course')[0].reset();
            $('#form_company_course input[name="id"]').val('');
            $('#form_company_course span.help-block').text('');
            $('#modal_company_course .modal-title').html('Adicionar curso/formação');
            $('#modal_company_course').modal('show');
        }


        function edit_professional_course(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalCourse' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_company_course [name="' + key + '"]').val(value);
                            $('#form_company_course [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_company_course .modal-title').html('Editar curso/formação');
                        $('#modal_company_course').modal('show');
                    }
                }
            });
        }


        function save_company_course() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalCourse' ?>',
                type: 'POST',
                data: $('#form_company_course').serialize(),
                beforeSend: function () {
                    $('#btn_save_company_course').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_company_course').modal('hide');
                        location.href = 'area-da-empresa.php?tab=<?= $tabCourses ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_company_course [name="' + key + '"]';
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
                    $('#btn_save_company_course').prop('disabled', false);
                }
            });
        }


        function delete_company_course(id) {
            if (confirm('Deseja excluir a serviço/preço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalCourse' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.href = 'area-da-empresa.php?tab=<?= $tabCourses ?>';
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function add_job_exchange() {
            $('#form_job_exchange')[0].reset();
            $('#job_exchange_keywords').tagsinput('removeAll');
            $('#form_job_exchange span.help-block').text('');
            $('#form_job_exchange input[name="id"]').val('');
            $('#form_job_exchange input[name="publication_date"]').val('<?= date('d/m/Y') ?>');
            $('#form_job_exchange input[name="state"]').val(35);
            $('#modal_job_exchange .modal-title').html('Adicionar plantão');
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getUser' ?>',
                data: {'user_id': '<?= $_SESSION['user']['id'] ?? null ?>'},
                success: function ({erro, name, state_id, cities, city_id}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#form_job_exchange [name="contractor_name"]').val(name);
                        $('#form_job_exchange [name="state_id"]').val(state_id);
                        $('#form_job_exchange [name="city_id"]').html(cities).val(city_id);
                        $('#modal_job_exchange').modal('show');
                    }
                }
            });
        }


        function edit_job_exchange(exchange_id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getJobExchange' ?>',
                data: {'exchange_id': exchange_id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_job_exchange [name="city_id"]').html(json.cities);
                        $.each(json, function (key, value) {
                            if (key !== 'cities') {
                                $('#form_job_exchange [name="' + key + '"]').val(value);
                                $('#form_job_exchange [name="' + key + '"] ~ span.help-block').text('');
                            }
                        });
                        $('#job_exchange_keywords').tagsinput('removeAll');
                        json.keywords.split(',').forEach(function (v) {
                            $('#job_exchange_keywords').tagsinput('add', v);
                        })
                        $('#modal_job_exchange .modal-title').html('Editar plantão');
                        $('#modal_job_exchange').modal('show');
                    }
                }
            });
        }


        function search_job_exchange_cities() {
            let id = $('#form_job_exchange [name="state_id"]').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                type: 'GET',
                data: {'id': id},
                beforeSend: function () {
                    $('#fform_job_exchange[name="state_id"], #form_job_exchange [name="city_id"]').prop('disabled', true);
                },
                success: function (json) {
                    $('#form_job_exchange [name="city_id"]').html(json.cities);
                },
                complete: function () {
                    $('#form_job_exchange [name="state_id"], #form_job_exchange [name="city_id"]').prop('disabled', false);
                }
            });
        }


        function save_job_exchange() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/jobExchange' ?>',
                data: $('#form_job_exchange').serialize(),
                beforeSend: function () {
                    $('#form_job_exchange .form-group').removeClass('has-error');
                    $('#form_job_exchange span.help-block').text('');
                },
                success: function (json) {
                    if (json.result) {
                        $('#modal_job_exchange').modal('hide');

                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_job_exchange [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_job_exchange [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function delete_job_exchange(exchange_id) {
            if (confirm('Deseja excluir o plantão da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteJobExchange' ?>',
                    data: {'exchange_id': exchange_id},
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


        function search_cities_shifts() {
            let uf = $('#st2').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCitiesByName' ?>',
                type: 'GET',
                data: {uf: uf},
                beforeSend: function () {
                    $('#st2, #ct2').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#ct2').html(cities);
                },
                complete: function () {
                    $('#st2, #ct2').prop('disabled', false);
                }
            });
        }


        function search_exchanges() {
            let kw = $('#office2').val();
            let st = $('#st2').val();
            let ct = $('#ct2').val();
            let lc = $('#lc2').val();
            window.location.href = '<?= BASE_URL ?>' + 'search-exchange.php?kw=' + kw + '&st=' + st + '&ct=' + ct + '&lc=' + lc + '&p=1';
        }


        function contratarPlano() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/hirePlan' ?>',
                type: 'POST',
                data: $('#form_planos').serialize(),
                success: function () {
                    $('#modal_planos').modal('hide')
                }
            });
        }


        $('#average_value, #hours_per_month, #investment').on('change', function () {
            let average_value = parseInt($('#average_value').val());
            let hours_per_month = parseInt($('#hours_per_month').val());
            let monthly_revenue = average_value * hours_per_month;
            if (isNaN(monthly_revenue)) {
                monthly_revenue = null;
                $('#monthly_revenue').val('');
            } else {
                $('#monthly_revenue').val((monthly_revenue).toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }));
            }
            let investment = parseFloat($('#investment').val().replace('.', '').replace(',', '.'));
            let individual_return_on_investment = Math.max(0, monthly_revenue - investment);
            if (isNaN(individual_return_on_investment)) {
                individual_return_on_investment = null;
                $('#individual_return_on_investment').val('');
            } else {
                $('#individual_return_on_investment').html('R$ ' + (individual_return_on_investment).toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }));
            }
        });


        function ativarPlano() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/activatePlan' ?>',
                type: 'POST',
                data: $('#form_plano_ouro').serialize(),
                success: function () {
                    $('#modal_plano_ouro').modal('hide')
                }
            });
        }


        function serUmAfiliado() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/savePersonalData' ?>',
                type: 'POST',
                data: {
                    name: $('#form_personal_data_name').val(),
                    wanna_be_an_affiliate: 1
                },
                success: function () {
                    $('#modal_afiliado').modal('hide');
                    alert('Pedido de afiliação enviado com sucesso!');
                    window.location.reload();
                }
            });
        }

    </script>

<?php require_once('footer.php'); ?>