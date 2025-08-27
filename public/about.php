<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$tab = $_GET['tab'] ?? '1';

$tab_references = 2;
$tab_access_data = 3;
$tab_photo_video = 4;
$tab_area_of_activity = 5;
$tab_specialties = 6;
$tab_course = 7;
$tab_experience = 8;
$tab_preference = 9;
$tab_restriction = 10;

$userId = $_SESSION['user']['id'] ?? null;
$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$userId]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

switch ($user['role'] ?? null) {
    case 'Company':
        $userLabel = 'da empresa';
        $userPage = 'privacy-policy.php';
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
$row = $statement->fetch(PDO::FETCH_ASSOC);
$search_photo = $row['search_photo'];
$color_front_end = $row['color_front_end'];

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
$statement->execute([$userId]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

$statement = $pdo->prepare("SELECT a.* FROM tbl_curriculum_vitae a INNER JOIN tbl_user b ON b.id = a.user_id WHERE a.user_id=?");
$statement->execute([$userId]);
$curriculumVitae = $statement->fetch(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_cv_professional_experience WHERE cv_user_id=?");
$statement->execute([$userId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$professionalExperience = [];
foreach ($result as $row) {
    $professionalExperience[] = [
            $row['company_name'],
            implode('/', array_filter([$months[$row['start_month']], $row['start_year']])),
            implode('/', array_filter([$months[$row['end_month']] ?? '', $row['end_year']])),
            $row['actual_job'] ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
            $row['hide_for_companies'] ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_experience(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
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
$statement->execute([$userId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobExchanges = [];
foreach ($result as $row) {
    $jobExchanges[] = [
            $row['publication_date_de'],
            $row['requested_professional'],
            $row['state_code'],
            $row['city_name'],
            '<button class="btn btn-primary btn-sm" onclick="edit_job_exchange(' . $row['exchange_id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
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
$statement->execute([$userId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$academicTraining = [];
foreach ($result as $row) {
    $academicTraining[] = [
            $row['institution_name'],
            $levelAcademicTraining[$row['level']] ?? null,
            implode('/', array_filter([$months[$row['start_month']], $row['start_year']])),
            implode('/', array_filter([$months[$row['end_month']] ?? '', $row['end_year']])),
            $statusAcademicTraining[$row['status']] ?? null,
            '<button class="btn btn-primary btn-sm" onclick="edit_academic_training(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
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
$statement->execute([$userId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$language = [];
foreach ($result as $row) {
    $language[] = [
            $languageList[$row['language']] ?? null,
            $levelLanguage[$row['level']] ?? null,
            '<button class="btn btn-primary btn-sm" onclick="edit_language(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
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
        LEFT JOIN tbl_courses_potential_customers e ON e.course_id = a.id AND e.user_id = '{$userId}'
        LEFT JOIN tbl_states f ON f.state_id = d.state_id
        LEFT JOIN tbl_cities g ON g.city_id = g.city_id
        WHERE a.keywords LIKE ? AND b.name=? 
                AND (c.name=? OR CHAR_LENGTH('{$sp}') = 0) 
                AND (a.type=? OR CHAR_LENGTH('{$tp}') = 0)
                AND (f.state_code=? OR CHAR_LENGTH('{$uf}') = 0)
                AND (g.city_name=? OR CHAR_LENGTH('{$lc}') = 0)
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
        LEFT JOIN tbl_courses_potential_customers e ON e.course_id = a.id AND e.user_id = '$userId'
        LEFT JOIN tbl_states f ON f.state_id = d.state_id
        LEFT JOIN tbl_cities g ON g.city_id = g.city_id
        WHERE a.keywords LIKE ? AND b.name=? 
                AND (c.name=? OR CHAR_LENGTH('{$sp}') = 0) 
                AND (a.type=? OR CHAR_LENGTH('{$tp}') = 0)
                AND (f.state_code=? OR CHAR_LENGTH('{$uf}') = 0)
                AND (g.city_name=? OR CHAR_LENGTH('{$lc}') = 0)
                AND (CHAR_LENGTH(a.usual_value) > 0 AND a.usual_value > 0) 
        GROUP BY a.id
        ORDER BY b.name ASC, c.name ASC";
$statement = $pdo->prepare($sql);
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$totalCoursesPages2 = ceil($statement->rowCount() / 10);
$statement = $pdo->prepare($sql . " LIMIT {$limit}, 10");
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$courses2 = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_professional_services_provided 
                                  WHERE user_id=?");
$statement->execute([$userId]);
$professionalServicesProvidedResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalServicesProvided = [];
foreach ($professionalServicesProvidedResult as $professionalServiceProvidedResult) {
    $professionalServicesProvided[] = [
            $professionalServiceProvidedResult['description'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_service_provided(' . $professionalServiceProvidedResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_service_provided(' . $professionalServiceProvidedResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}


$statement = $pdo->prepare("SELECT * FROM tbl_professional_courses 
                                  WHERE user_id=? 
                                  ORDER BY course ASC");
$statement->execute([$userId]);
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

$statement = $pdo->prepare("SELECT * FROM tbl_professional_experiences 
                                  WHERE user_id=? 
                                  ORDER BY description ASC");
$statement->execute([$userId]);
$professionalExperiencesResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalExperiences = [];
foreach ($professionalExperiencesResult as $professionalExperienceResult) {
    $professionalExperiences[] = [
            $professionalExperienceResult['description'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_experience(' . $professionalExperienceResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_experience(' . $professionalExperienceResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}

$statement = $pdo->prepare("SELECT * FROM tbl_professional_preferences 
                                  WHERE user_id=? 
                                  ORDER BY description ASC");
$statement->execute([$userId]);
$professionalPreferencesResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalPreferences = [];
foreach ($professionalPreferencesResult as $professionalPreferenceResult) {
    $professionalPreferences[] = [
            $professionalPreferenceResult['description'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_preference(' . $professionalPreferenceResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_preference(' . $professionalPreferenceResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}

$statement = $pdo->prepare("SELECT * FROM tbl_professional_restrictions 
                                  WHERE user_id=? 
                                  ORDER BY description ASC");
$statement->execute([$userId]);
$professionalRestrictionsResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalRestrictions = [];
foreach ($professionalRestrictionsResult as $professionalRestrictionResult) {
    $professionalRestrictions[] = [
            $professionalRestrictionResult['description'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_restriction(' . $professionalRestrictionResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_restriction(' . $professionalRestrictionResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}

$statement = $pdo->prepare("SELECT a.id, a.name, b.service_id, c.family_id
                                  FROM tbl_service a 
                                  LEFT JOIN tbl_professional_services b ON b.service_id = a.id AND b.user_id = ?
                                  LEFT JOIN tbl_service c ON c.id = b.service_id
                                  WHERE a.category = 'Professional' AND a.status = 'Active'
                                  ORDER BY a.name ASC");
$statement->execute([$userId]);
$professionalServices = $statement->fetchAll(PDO::FETCH_ASSOC);
$seriveFamilyIds = array_filter(array_unique(array_column($professionalServices, 'family_id')));


$statement = $pdo->prepare("SELECT a.id, a.description, b.id AS checked 
                                            FROM tbl_specialties a 
                                    LEFT JOIN tbl_professional_specialties b ON b.specialty_id = a.id AND b.user_id = ?
                                    WHERE a.service_family_id IN (?)
                                    GROUP BY a.id, a.description
                                    ORDER BY a.description ASC");
$statement->execute([$userId, implode(', ', $seriveFamilyIds ?: [0])]);
$professionalSpecialties = $statement->fetchAll(PDO::FETCH_ASSOC);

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


$statement = $pdo->prepare("SELECT * FROM tbl_professional_references WHERE user_id=?");
$statement->execute([$userId]);
$references = $statement->fetch();

$planName = empty($_SESSION['user']['plan'] ?? '') ? 'Gratuito' : $_SESSION['user']['plan'];

$statement = $pdo->prepare("SELECT name, 
                                        DATE_FORMAT(created_at, '%d/%m/%Y') as created_at,
                                        IF(plan > 0, plan, 'Gratuito') AS plan 
                                  FROM tbl_user 
                                  WHERE referral_affiliate_code=?
                                  ORDER BY created_at DESC");
$statement->execute([$userId]);
$affiliates = $statement->fetchAll();

?>

    <style>

        .table thead tr th,
        .card .card-body h5,
        .card .card-body h6 {
            color: <?= '#' . $color_front_end ?> !important;
        }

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

        table.dataTable thead {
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

        #title_plans,
        #title_plano_ouro,
        #individual_return_on_investment {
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
            margin-top: 15px;
            padding: 5px 0 15px;
        }

        #btn_collapse_1.collapsed i {
            transition: transform .35s ease;
            transform: rotate(180deg)
        }

        #btn_collapse_1:not(.collapsed) i {
            transition: transform .35s ease;
            transform: rotate(0deg)
        }

    </style>

    <audio id="background_music">
        <source src="<?= BASE_URL . 'assets/uploads/Areadoprofissional.mp3' ?>" type="audio/mpeg">
        Seu navegador não suporta o elemento de áudio.
    </audio>


    <div class="single-blog bg-area">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h4>Área do profissional</h4>
                </div>
                <div class="col-auto align-self-end text-end mb-2">
                    <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                            onclick="executarAudio();">
                        <i class="fa fa-volume-up text-white"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#modal_planos">Planos
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#modal_plano_ouro">$
                    </button>
                    <button id="btn_delete_user_account" type="button"
                            class="btn btn-sm btn-danger"
                            onclick="delete_user_account();">Excluir conta
                    </button>
                </div>
            </div>
            <div class="row headline">
                <div class="col">
                    <h6>(Complete seu cadastro selecionando as opções 1 a 10)</h6>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-sm-3">
                    <div class="single-cv">
                        <div class="d-block d-md-none">
                            <div class="row justify-content-around" style="font-size: 1.5rem;">
                                <a id="btn_collapse_1" href="#list-tab" data-bs-toggle="collapse" role="button"
                                   aria-expanded="false"
                                   aria-controls="list-tab"><i class="fa fa-caret-up"></i> <span
                                            class="fs-6">Menu</span></a>
                                <!--<a id="btn_collapse_2" href="#list-tab" data-bs-toggle="collapse" role="button"
                                   aria-expanded="false"
                                   aria-controls="list-tab"><i class="fa fa-caret-down"></i></a>-->
                            </div>
                        </div>
                        <div class="list-group collapse show list-group-flush" id="list-tab" role="tablist">
                            <a id="id_tab_1" role="tab" aria-controls="tab_1"
                               class="list-group-item list-group-item-action<?= $tab === '1' ? ' active' : '' ?>"
                               href="#tab_1" data-bs-toggle="list">1. Dados pessoais</a>
                            <a id="id_tab_2" role="tab" aria-controls="tab_2"
                               class="list-group-item list-group-item-action<?= $tab === '2' ? ' active' : '' ?>"
                               href="#tab_2" data-bs-toggle="list">2. Referências pessoais</a>
                            <a id="id_tab_3" role="tab" aria-controls="tab_3"
                               class="list-group-item list-group-item-action<?= $tab === '3' ? ' active' : '' ?>"
                               href="#tab_3" data-bs-toggle="list">3. Dados de acesso</a>
                            <a id="id_tab_4" role="tab" aria-controls="tab_4"
                               class="list-group-item list-group-item-action<?= $tab === '4' ? ' active' : '' ?>"
                               href="#tab_4" data-bs-toggle="list">4. Foto</a>
                            <a id="id_tab_5" role="tab" aria-controls="tab_5"
                               class="list-group-item list-group-item-action<?= $tab === '5' ? ' active' : '' ?>"
                               href="#tab_5" data-bs-toggle="list">5. Área de Atuação</a>
                            <a id="id_tab_6" role="tab" aria-controls="tab_6"
                               class="list-group-item list-group-item-action<?= $tab === '6' ? ' active' : '' ?>"
                               href="#tab_6" data-bs-toggle="list">6. Especialidades</a>
                            <a id="id_tab_7" role="tab" aria-controls="tab_7"
                               class="list-group-item list-group-item-action<?= $tab === '7' ? ' active' : '' ?>"
                               href="#tab_7" data-bs-toggle="list">7. Cursos/Formação</a>
                            <a id="id_tab_8" role="tab" aria-controls="tab_8"
                               class="list-group-item list-group-item-action<?= $tab === '8' ? ' active' : '' ?>"
                               href="#tab_8" data-bs-toggle="list">8. Experiências/Vivências</a>
                            <a id="id_tab_9" role="tab" aria-controls="tab_9"
                               class="list-group-item list-group-item-action<?= $tab === '9' ? ' active' : '' ?>"
                               href="#tab_9" data-bs-toggle="list">9. Preferências</a>
                            <a id="id_tab_10" role="tab" aria-controls="tab_10"
                               class="list-group-item list-group-item-action<?= $tab === '10' ? ' active' : '' ?>"
                               href="#tab_10" data-bs-toggle="list">10. Restrições</a>
                            <!--<a id="id_tab_11" aria-controls="tab_11"
                               class="list-group-item list-group-item-action<?php /*= $tab === '11' ? ' active' : '' */ ?>"
                               href="<?php /*= BASE_URL . 'privacy-policy.php?tab=1' */ ?>">11. <u>Central de plantões</u></a>
                            <a id="id_tab_12" aria-controls="tab_12"
                               class="list-group-item list-group-item-action<?php /*= $tab === '12' ? ' active' : '' */ ?>"
                               href="<?php /*= BASE_URL . 'central-vagas.php?tab=1' */ ?>">12. <u>Central de vagas</u></a>-->
                            <?php if ($_SESSION['user']['wanna_be_an_affiliate'] ?? ''): ?>
                                <a id="id_tab_11" role="tab" aria-controls="tab_11"
                                   class="list-group-item list-group-item-action<?= $tab === '11' ? ' active' : '' ?>"
                                   href="#tab_11" data-bs-toggle="list">11. Área do afiliado</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <br>
                </div>
                <div class="col-12 col-sm-9">
                    <div class="card">
                        <div class="card-body">

                            <div class="tab-content">

                                <div class="tab-pane<?= $tab === '1' ? ' show active' : '' ?>" id="tab_1"
                                     role="tabpanel" aria-labelledby="id_tab_1">
                                    <form action="#" id="form_personal_data" class="form-horizontal" autocomplete="off">
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <label for="form_personal_data_name">Nome</label>
                                                <input type="text" id="form_personal_data_name" class="form-control"
                                                       name="name" value="<?= $_SESSION['user']['name'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-auto mb-3">
                                                <label for="form_personal_data_id">Código do profissional</label>
                                                <input type="text" id="form_personal_data_id" name="id"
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
                                                    <!--<div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="wanna_be_an_affiliate"
                                                           id="form_personal_data_wanna_be_an_affiliate"
                                                           value="<?php /*= $_SESSION['user']['wanna_be_an_affiliate'] ?? '' */ ?>"<?php /*= $_SESSION['user']['wanna_be_an_affiliate'] ?? '' ? ' checked' : '' */ ?>>
                                                    <label class="form-check-label"
                                                           for="form_personal_data_wanna_be_an_affiliate">
                                                        Quero ser afiliado
                                                    </label>
                                                </div>-->
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_personal_data_professional_registration">Registro
                                                    profissional</label>
                                                <input type="text" id="form_personal_data_professional_registration"
                                                       name="professional_registration" class="form-control"
                                                       value="<?= $_SESSION['user']['professional_registration'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col mb-3">
                                                <label for="form_personal_data_regulatory_body">Órgão
                                                    regulamentador</label>
                                                <select id="form_personal_data_regulatory_body" name="regulatory_body"
                                                        class="form-select">
                                                    <?php
                                                    $regulartoryBodies = [
                                                            '' => 'selecione...',
                                                            'COREN' => 'COREN',
                                                            'CRP' => 'CRP',
                                                            'CRO' => 'CRO',
                                                            'CRM' => 'CRM',
                                                            'CREFITO' => 'CREFITO',
                                                            'CRF' => 'CRF',
                                                    ];
                                                    foreach ($regulartoryBodies as $value => $name): ?>
                                                        <option value="<?= $value ?>"<?= $value == ($_SESSION['user']['regulatory_body'] ?? '') ? ' selected' : '' ?>><?= $name ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col mb-3">
                                                <label for="form_personal_data_plan">Seu plano</label>
                                                <input type="text" id="form_personal_data_plan" class="form-control"
                                                       name="plan" value="<?= $planName ?>" readonly>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-auto mb-3">
                                                <label for="form_personal_data_state_id">Estado</label>
                                                <select id="form_personal_data_state_id" name="state_id"
                                                        class="form-select" onchange="search_cities_personal_data();">
                                                    <option value=""<?= empty($_SESSION['user']['state_id'] ?? '') ? ' selected' : '' ?>>
                                                        Estado
                                                    </option>
                                                    <?php foreach ($states as $stateId => $stateCode): ?>
                                                        <option value="<?= $stateId ?>"<?= ($_SESSION['user']['state_id'] ?? '') == $stateId ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col mb-3">
                                                <label for="form_personal_data_city_id">Cidade</label>
                                                <select id="form_personal_data_city_id" name="city_id"
                                                        class="form-select">
                                                    <option value=""<?= empty($_SESSION['user']['city_id'] ?? '') ? ' selected' : '' ?>>
                                                        Cidade
                                                    </option>
                                                    <?php foreach ($cities as $cityId => $cityName): ?>
                                                        <option value="<?= $cityId ?>"<?= ($_SESSION['user']['city_id'] ?? '') == $cityId ? ' selected' : '' ?>><?= $cityName ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-auto mb-3">
                                                <label for="form_personal_data_phone">Telefone/WhatsApp</label>
                                                <input type="text" id="form_personal_data_phone"
                                                       class="form-control phone"
                                                       name="phone" value="<?= $_SESSION['user']['phone'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="form_personal_data_neighborhood">Bairro</label>
                                                <input type="text" id="form_personal_data_neighborhood"
                                                       name="neighborhood"
                                                       class="form-control"
                                                       value="<?= $_SESSION['user']['neighborhood'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-4 mb-3">
                                                <label for="form_personal_data_zip_code">CEP (somente números)</label>
                                                <input type="text" id="form_personal_data_zip_code" name="zip_code"
                                                       class="form-control zip_code"
                                                       value="<?= $_SESSION['user']['zip_code'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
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
                                     role="tabpanel" aria-labelledby="id_tab_2">
                                    <div class="row justify-content-between">
                                        <div class="col">
                                            <h6>Contato - Informe os dados de referência profissional</h6>
                                        </div>
                                    </div>
                                    <form action="#" id="form_references" class="form-horizontal" autocomplete="off">
                                        <input type="hidden" name="id" value="<?= $references['id'] ?? '' ?>"/>
                                        <div class="row">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_contact_name">Nome para contato</label>
                                                <input type="text" id="form_references_contact_name" name="contact_name"
                                                       class="form-control"
                                                       value="<?= $references['contact_name'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_phone">Telefone/WhatsApp</label>
                                                <input type="text" id="form_references_phone" name="phone"
                                                       class="form-control phone"
                                                       value="<?= $references['phone'] ?? '' ?>"
                                                       placeholder="(DDD) 9xxxx-xxxx">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_email">E-mail</label>
                                                <input type="text" id="form_references_email" name="email"
                                                       class="form-control" value="<?= $references['email'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_working_period">Período de trabalho</label>
                                                <input type="text" id="form_references_working_period"
                                                       name="working_period" class="form-control"
                                                       value="<?= $references['working_period'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label for="form_references_description_of_activities_carried_out">Descrição
                                                    das atividades realizadas</label>
                                                <textarea id="form_references_description_of_activities_carried_out"
                                                          name="description_of_activities_carried_out"
                                                          class="form-control"
                                                          rows="3"><?= $references['description_of_activities_carried_out'] ?? '' ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <hr style="border-width: .25rem;">
                                        <div class="row">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_reference_contact_name_2">Nome para contato</label>
                                                <input type="text" id="form_reference_contact_name_2"
                                                       name="contact_name_2" class="form-control"
                                                       value="<?= $references['contact_name_2'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_phone_2">Telefone/WhatsApp</label>
                                                <input type="text" id="form_references_phone_2" name="phone_2"
                                                       class="form-control phone"
                                                       value="<?= $references['phone_2'] ?? '' ?>"
                                                       placeholder="(DDD) 9xxxx-xxxx">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_email_2">E-mail</label>
                                                <input type="text" id="form_references_email_2" name="email_2"
                                                       class="form-control" value="<?= $references['email_2'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_working_period_2">Período de
                                                    trabalho</label>
                                                <input type="text" id="form_references_working_period_2"
                                                       name="working_period_2" class="form-control"
                                                       value="<?= $references['working_period_2'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label for="form_references_description_of_activities_carried_out_2">Descrição
                                                    das atividades realizadas</label>
                                                <textarea id="form_references_description_of_activities_carried_out_2"
                                                          name="description_of_activities_carried_out_2"
                                                          class="form-control"
                                                          rows="3"><?= $references['description_of_activities_carried_out_2'] ?? '' ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <hr style="border-width: .25rem;">
                                        <div class="row">
                                            <div class="col-auto form-group text-center">
                                                <button id="btn_save_references" class="btn btn-success"
                                                        type="button" onclick="save_references();">
                                                    Salvar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane<?= $tab === '3' ? ' show active' : '' ?>" id="tab_3"
                                     role="tabpanel" aria-labelledby="id_tab_3">
                                    <form action="#" id="form_access_data" class="form-horizontal" autocomplete="off">
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="form_personal_data_email">E-mail *</label>
                                                <input type="email" id="form_personal_data_email" class="form-control"
                                                       name="email" value="<?= $_SESSION['user']['email'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="form_personal_data_password">Senha</label>
                                                <input type="password" id="form_personal_data_password" name="password"
                                                       class="form-control password_access" autocomplete="new-password"
                                                       disabled>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="form_personal_data_confirm_password">Confirmar senha</label>
                                                <input type="password" id="form_personal_data_confirm_password"
                                                       name="confirm_password" class="form-control password_access"
                                                       autocomplete="new-password" disabled>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row justify-content-between">
                                            <div class="col mb-3">
                                                <div class="form-check">
                                                    <input name="edit_password" class="form-check-input" type="checkbox"
                                                           value="1" id="edit_password_access">
                                                    <label class="form-check-label" for="edit_password_access">
                                                        Editar senha
                                                    </label>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-auto form-group text-center">
                                                <button id="btn_save_access_data" class="btn btn-success"
                                                        type="button" onclick="save_access_data();">
                                                    Salvar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane<?= $tab === '4' ? ' show active' : '' ?>" id="tab_4"
                                     role="tabpanel" aria-labelledby="id_tab_4">
                                    <div class="row justify-content-between">
                                        <div class="col">
                                            <h6>Insira uma foto de apresentação</h6>
                                        </div>
                                    </div>
                                    <form action="#" id="form_photo_video" class="form-horizontal"
                                          enctype="multipart/form-data" autocomplete="off">
                                        <div class="row">
                                            <div class="col-12 col-md">
                                                <div class="form-group">
                                                    <label for="" class="col-sm-4 control-label">Foto Existente</label>
                                                    <div class="col-sm-8">
                                                        <img src="assets/uploads/<?= $user['photo'] ?: 'no-photo1.jpg' ?>"
                                                             class="existing-photo" style="height: 80px;" alt="">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="" class="col-sm-4 control-label">Alterar foto</label>
                                                    <div class="col-sm-8">
                                                        <input type="file" name="photo" accept="image/*">
                                                        <span class="help-block text-danger"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-auto form-group text-center">
                                                <button id="btn_save_photo_video" class="btn btn-success"
                                                        type="button" onclick="save_photo_video();">
                                                    Salvar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane<?= $tab === '5' ? ' show active' : '' ?>" id="tab_5"
                                     role="tabpanel" aria-labelledby="id_tab_5">
                                    <div class="row">
                                        <div class="col-12 col-md">
                                            <div class="row justify-content-between">
                                                <div class="col">
                                                    <h6>Assinale as categorias as quais você deseja atuar (máximo
                                                        3)</h6>
                                                </div>
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_professional_services"
                                                            onclick="save_area_of_activity();">Salvar
                                                    </button>
                                                </div>
                                            </div>
                                            <form id="form_professional_service" class="form" action="#" method="post"
                                                  autocomplete="off">
                                                <?php foreach ($professionalServices as $professionalService): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                               name="service[<?= $professionalService['id'] ?>]"
                                                               id="service_<?= $professionalService['id'] ?>"
                                                               value="<?= $professionalService['id'] ?>"<?= $professionalService['service_id'] ? ' checked' : '' ?>>
                                                        <label class="form-check-label"
                                                               for="service_<?= $professionalService['id'] ?>">
                                                            <?= $professionalService['name'] ?>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </form>
                                            <br>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '6' ? ' show active' : '' ?>" id="tab_6"
                                     role="tabpanel" aria-labelledby="id_tab_6">
                                    <div class="row">
                                        <div class="col-12 col-md">
                                            <div class="row justify-content-between">
                                                <div class="col">
                                                    <h6>Clique no botão <span
                                                                class="text-nowrap">"+ Especialidade"</span> e
                                                        informe a seus clientes suas especialidades ou atividades
                                                        especiais que você está apto a executar</h6>
                                                </div>
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-outline-primary"
                                                            onclick="add_professional_service_provided();">
                                                        <span class="d-none d-sm-block">
                                                            <i class="fa fa-plus"></i> Especialidade</span>
                                                        <span class="d-block d-sm-none"><i
                                                                    class="fa fa-plus"></i></span>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="table_professional_services_provided"
                                                       class="table table-striped table-sm"
                                                       style="width: 100%;">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">Especialidades</th>
                                                        <th scope="col">Ações</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="modal_professional_service_provided" class="modal fade" tabindex="-1"
                                         role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Especialidade</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_professional_service_provided" class="form"
                                                          action="#" method="post" autocomplete="off">
                                                        <input type="hidden" name="id" value="">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="form_professional_service_provided_description">Serviço
                                                                    prestado</label>
                                                                <textarea
                                                                        id="form_professional_service_provided_description"
                                                                        name="description" class="form-control"
                                                                        rows="3"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_professional_service_provided"
                                                            onclick="save_specialties();">Salvar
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
                                     role="tabpanel" aria-labelledby="id_tab_7">
                                    <div class="row">
                                        <div class="col">
                                            <h6>Clique no botão "+ Curso/Formação" e informe a seus clientes sua
                                                capacitação</h6>
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="add_professional_course();">
                                                <span class="d-none d-sm-block">
                                                    <i class="fa fa-plus"></i> Curso/Formação</span>
                                                <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_professional_courses"
                                               class="table table-striped table-sm"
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
                                    <div id="modal_professional_course" class="modal fade" tabindex="-1"
                                         role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Curso/Formação</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_professional_course" class="form"
                                                          action="#" method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="form_professional_course_course">Curso</label>
                                                                <input type="text" class="form-control"
                                                                       id="form_professional_course_course"
                                                                       name="course">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-3">
                                                                <label for="form_professional_course_year">Ano</label>
                                                                <input type="text" class="form-control year"
                                                                       name="year" id="form_professional_course_year">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-4">
                                                                <label for="form_professional_course_status">Status</label>
                                                                <select id="form_professional_course_status"
                                                                        name="status" class="form-select">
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
                                                            id="btn_save_professional_course"
                                                            onclick="save_professional_course();">Salvar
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
                                     role="tabpanel" aria-labelledby="id_tab_8">

                                    <div class="col">
                                        <h5>Experiências/vivências</h5>
                                    </div>
                                    <ul class="nav nav-tabs nav-justified my-4" id="myTab_8" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="tab_8_specific" data-bs-toggle="tab"
                                                    data-bs-target="#tab_8_specific_pane" type="button" role="tab"
                                                    aria-controls="tab_8_specific_pane" aria-selected="true">Suas
                                                experiências
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="tab_8_generic" data-bs-toggle="tab"
                                                    data-bs-target="#tab_8_generic_pane" type="button" role="tab"
                                                    aria-controls="tab_8_generic_pane" aria-selected="false">Banco de
                                                experiências
                                            </button>
                                        </li>
                                    </ul>

                                    <div class="tab-content" id="myTabContent_8">
                                        <div class="tab-pane fade show active" id="tab_8_specific_pane" role="tabpanel"
                                             aria-labelledby="tab_8_specific" tabindex="0">

                                            <div class="col">
                                                <h6>Para adicionar experiências, acione o botão abaixo.</h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button" class="btn btn-outline-primary"
                                                        onclick="add_professional_experience();">
                                                <span class="d-none d-sm-block">
                                                    <i class="fa fa-plus"></i> Nova Experiência</span>
                                                    <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                                </button>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="table_professional_experiences"
                                                       class="table table-striped table-sm"
                                                       style="width: 100%;">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">Sua lista de experiências</th>
                                                        <th scope="col">Ações</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>

                                        </div>
                                        <div class="tab-pane fade" id="tab_8_generic_pane" role="tabpanel"
                                             aria-labelledby="tab_8_generic" tabindex="0">

                                            <div class="row">
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_professional_specialties"
                                                            onclick="save_professional_specialties();">Incluir
                                                    </button>
                                                </div>
                                                <div class="col">
                                                    <h6>Selecione da lista abaixo as experiências que deseja incluir em
                                                        sua lista de experiências de vida e acione o botão
                                                        "incluir".</h6>
                                                </div>
                                            </div>
                                            <hr>
                                            <form id="form_professional_specialties" class="form" action="#"
                                                  method="post" autocomplete="off">
                                                <?php if ($professionalSpecialties): ?>
                                                    <?php foreach ($professionalSpecialties as $professionalSpecialty): ?>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                   name="specialty_id[<?= $professionalSpecialty['id'] ?>]"
                                                                   id="specialty_id_<?= $professionalSpecialty['id'] ?>"
                                                                   value="<?= $professionalSpecialty['id'] ?>"<?php // $professionalSpecialty['checked'] ? ' checked' : '' ?>>
                                                            <label class="form-check-label"
                                                                   for="specialty_id_<?= $professionalSpecialty['id'] ?>">
                                                                <?= $professionalSpecialty['description'] ?>
                                                            </label>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <span class="text-center text-muted">Nenhuma experiência disponível para a(s) área(s) de atuação</span>
                                                <?php endif; ?>
                                            </form>

                                        </div>
                                    </div>

                                    <div class="row justify-content-between">
                                        <div class="col-12 col-md">

                                        </div>
                                        <div class="col-12 col-md">
                                            <hr class="d-block d-md-none">

                                        </div>
                                    </div>
                                    <div id="modal_professional_experience" class="modal fade" tabindex="-1"
                                         role="dialog">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Experiência/vivência</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_professional_experience" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="form_professional_experience_description">Experiência
                                                                    (descreva aqui a sua experiência)</label>
                                                                <textarea id="form_professional_experience_description"
                                                                          name="description" rows="5"
                                                                          class="form-control"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_professional_experience"
                                                            onclick="save_professional_experience();">Salvar
                                                    </button>
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '9' ? ' show active' : '' ?>" id="tab_9"
                                     role="tabpanel" aria-labelledby="id_tab_9">
                                    <div class="row justify-content-between">
                                        <div class="col">
                                            <h6>Clique no botão "+ Preferência" e informe a seus clientes suas
                                                preferências profissionais. Exemplo: cuidar de crianças, cuidar de
                                                senhoras...</h6>
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="add_professional_preference();">
                                                <span class="d-none d-sm-block">
                                                    <i class="fa fa-plus"></i> Preferência</span>
                                                <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_professional_preferences" class="table table-striped table-sm"
                                               style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th scope="col">Preferência</th>
                                                <th scope="col">Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                    <div id="modal_professional_preference" class="modal fade" tabindex="-1"
                                         role="dialog">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Preferência</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_professional_preference" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="form_professional_preference_description">Preferência
                                                                    (descreva aqui a sua preferência
                                                                    profissional)</label>
                                                                <textarea id="form_professional_preference_description"
                                                                          name="description" rows="5"
                                                                          class="form-control"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_professional_preference"
                                                            onclick="save_professional_preference();">Salvar
                                                    </button>
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '10' ? ' show active' : '' ?>" id="tab_10"
                                     role="tabpanel" aria-labelledby="id_tab_10">
                                    <div class="row justify-content-between">
                                        <div class="col">
                                            <h6>Clique no botão "+ Restrição" e informe a seus clientes se você tem
                                                alguma restrição em seus serviços como, por exemplo: "Não atendo a
                                                homens com mais de 70 anos"...</h6>
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="add_professional_restriction();">
                                                <span class="d-none d-sm-block">
                                                    <i class="fa fa-plus"></i> Restrição</span>
                                                <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_professional_restrictions" class="table table-striped table-sm"
                                               style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th scope="col">Restrição</th>
                                                <th scope="col">Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                    <div id="modal_professional_restriction" class="modal fade" tabindex="-1"
                                         role="dialog">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Restrição</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_professional_restriction" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="form_professional_restriction_description">Restrição
                                                                    (descreva aqui a sua
                                                                    restrição)</label>
                                                                <textarea id="form_professional_restriction_description"
                                                                          name="description" rows="5"
                                                                          class="form-control"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_professional_restriction"
                                                            onclick="save_professional_restriction();">Salvar
                                                    </button>
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '11' ? ' show active' : '' ?>" id="tab_11"
                                     role="tabpanel" aria-labelledby="id_tab_11">
                                    <div class="row">
                                        <div class="col mb-3">
                                            <label for="chave_pix" class="form-label">Chave PIX</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="chave_pix" id="chave_pix"
                                                       aria-describedby="chave_pix_addon"
                                                       value="<?= $_SESSION['user']['pix_key'] ?? '' ?>">
                                                <button class="btn btn-outline-secondary" type="button"
                                                        id="chave_pix_addon" onclick="salvarChavePix();">Salvar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="affiliate-list-tab" data-bs-toggle="tab"
                                                    data-bs-target="#affiliate-list-tab-pane" type="button" role="tab"
                                                    aria-controls="affiliate-list-tab-pane" aria-selected="true">Lista
                                                de convidados
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="affiliate-rules-tab" data-bs-toggle="tab"
                                                    data-bs-target="#affiliate-rules-tab-pane" type="button" role="tab"
                                                    aria-controls="affiliate-rules-tab-pane" aria-selected="false">
                                                Regras do programa
                                            </button>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="affiliate-list-tab-pane"
                                             role="tabpanel" aria-labelledby="affiliate-list-tab" tabindex="0">
                                            <div class="row justify-content-end">
                                                <div class="col-auto mb-3">
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                            onclick="deixarDeSerUmAfiliado();">
                                                        Deixar de ser um afiliado
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="table_affiliates" class="table table-striped table-sm"
                                                       style="width: 100%;">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">Nome do indicado</th>
                                                        <th scope="col">Data de cadastro</th>
                                                        <th scope="col">Tipo de plano</th>
                                                        <th scope="col">Valor de benefício (R$)</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php foreach ($affiliates as $affiliate): ?>
                                                        <tr>
                                                            <td><?= $affiliate['name'] ?></td>
                                                            <td><?= $affiliate['created_at'] ?></td>
                                                            <td><?= $affiliate['plan'] ?></td>
                                                            <td><?= $affiliate['benefit_value'] ?? null ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="affiliate-rules-tab-pane" role="tabpanel"
                                             aria-labelledby="affiliate-rules-tab" tabindex="0">
                                            <h4 style=" font-weight: bold; color: <?= '#' . $color_front_end ?>;"
                                                class="text-center">PROGRAMA "AFILIADOS"</h4>
                                            <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">
                                                O que é ser um afiliado?</h5>
                                            <p>Um afiliado do Ecossistema TrataFeridas é um profissional ou empresa, das
                                                áreas de cuidados pessoais ou saúde, que apos se cadastrarem no
                                                Ecossistema, passam a divulgar a utilidade, a simplicidade de uso e
                                                todos os benefícios que o mesmo atraz, visando com esta divulgação
                                                atrair novos profissionais e/ou empresa para também fazer parte desta
                                                comunidade.</p>
                                            <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">
                                                Benefícios de um afiliado:</h5>
                                            <p>Os afiliados do Ecossistema Carepeople tem como benefício principal a
                                                participação nos resultados financeiros do Ecossistema, ou seja
                                                receberão 25% de toda a receita que for gerada por todos os
                                                profissionais e/ou empresa indicadas pelo mesmo, que se inscreverem em
                                                um dos planos pagos do Ecossistema. O afiliado controlará todos os seus
                                                indicador por meio de sua conta pessoal!</p>
                                            <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">
                                                Custo de ser um afiliado:</h5>
                                            <p>Não existe nem existirá nunca custo algum para se tornar ou deixar de ser
                                                um afiliado. Existirá somente benefícios.</p>
                                            <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">
                                                Como ganhar dinheiro como afiliado?</h5>
                                            <p>Para se tornar um afiliado, basta acionar o botão "Clique aqui para se
                                                tornar um afiliado" abaixo nesta tela. Apos isso você deve fornecer o
                                                seu código de usuário para seus colegas profissionais ou empresas que
                                                conhece indicando que eles devem, ao se inscrever no Ecossistema,
                                                preencher quando solicitado o seu código. Ao fazer isso eles estarão
                                                ligados a você e quando os mesmos passarem a pagar qualquer um dos
                                                planos pagos, você começará a receber 25% da mensalidade paga por
                                                ele.</p>
                                            <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">
                                                Quando receberei meu benefício financeiro?</h5>
                                            <p>Os benefícios mensais estão condicionados ao efetivo recebimento das
                                                mensalidades dos usuários indicados, ou seja, somente serão repassados
                                                aos afiliados valores efetivamente recebidos dos seus indicados. Os
                                                valores serão repassados em até 5 dias contados da data de transferência
                                                via PIX, cuja chave deve ser cadastrada e mantida atualizada no cadastro
                                                da área do afiliado.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '111' ? ' show active' : '' ?>" id="tab_111"
                                     role="tabpanel" aria-labelledby="id_tab_11">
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
                                                               value="<?= $userId ?? '' ?>">
                                                        <div class="row">
                                                            <div class="col-12 col-md-7">
                                                                <label for="form_job_exchange_requested_professional">Profissional
                                                                    desejado *</label>
                                                                <input type="text" class="form-control"
                                                                       id="form_job_exchange_requested_professional"
                                                                       name="requested_professional"
                                                                       placeholder="Profissional desejado">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <label for="form_job_exchange_publication_date">Data de
                                                                    publicação *</label>
                                                                <input type="text" class="form-control text-center date"
                                                                       id="form_job_exchange_publication_date"
                                                                       name="publication_date" placeholder="dd/mm/aaaa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="form_job_exchange_keywords">Palavras-chave
                                                                    (Cuidador, enfermeiro, dentista, médico...)</label>
                                                                <textarea id="form_job_exchange_keywords" type="text"
                                                                          class="form-control tagsinput"
                                                                          data-role="tagsinput"
                                                                          name="keywords"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-7">
                                                                <label for="form_job_exchange_contractor_name">Contratante
                                                                    *</label>
                                                                <input type="text" class="form-control"
                                                                       id="form_job_exchange_contractor_name"
                                                                       name="contractor_name"
                                                                       placeholder="Nome do contratante">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <label for="form_job_exchange_contractor_type">Tipo de
                                                                    contratante *</label>
                                                                <select id="form_job_exchange_contractor_type"
                                                                        name="contractor_type" class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <option value="1">Pessoa física</option>
                                                                    <option value="2">Pessoa jurídica</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-2">
                                                                <label for="form_job_exchange_status">Status *</label>
                                                                <select id="form_job_exchange_status" name="status"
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
                                                                <label for="form_job_exchange_state_id">Estado</label>
                                                                <select id="form_job_exchange_state_id" name="state_id"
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
                                                                <label for="form_job_exchange_city_id">Cidade</label>
                                                                <select id="form_job_exchange_city_id" name="city_id"
                                                                        class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <?php foreach ($cities as $cityId => $cityName): ?>
                                                                        <option value="<?= $cityId ?>"><?= $cityName ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <label for="form_job_exchange_workday">Jornada de
                                                                    trabalho</label>
                                                                <select id="form_job_exchange_workday" name="workday"
                                                                        class="form-select">
                                                                    <option value="">selecione...</option>
                                                                    <option value="1">Período integral</option>
                                                                    <option value="2">Meio período</option>
                                                                    <option value="3">Escala</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>

                                                            <div class="col-12 col-md-3">
                                                                <label for="form_job_exchange_type_of_contract">Tipo de
                                                                    contrato</label>
                                                                <select id="form_job_exchange_type_of_contract"
                                                                        name="type_of_contract" class="form-select">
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
                                                                <label for="form_job_exchange_work_schedule">Horário de
                                                                    trabalho</label>
                                                                <input type="text" class="form-control"
                                                                       id="form_job_exchange_work_schedule"
                                                                       name="work_schedule"
                                                                       placeholder="Horário de trabalho">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-6">
                                                                <label for="form_job_exchange_weekdays">Dias da
                                                                    semana</label>
                                                                <input type="text" class="form-control"
                                                                       id="form_job_exchange_weekdays"
                                                                       name="weekdays"
                                                                       placeholder="Dias da semana">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-6">
                                                                <label for="form_job_exchange_contact_email">E-mail para
                                                                    contato</label>
                                                                <input type="text" class="form-control"
                                                                       id="form_job_exchange_contact_email"
                                                                       name="contact_email"
                                                                       placeholder="E-mail para contato">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-6">
                                                                <label for="form_job_exchange_contact_phone">Telefone
                                                                    para contato</label>
                                                                <input type="text" class="form-control"
                                                                       id="form_job_exchange_contact_phone"
                                                                       name="contact_phone"
                                                                       placeholder="Telefone para contato">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="form_job_exchange_contact_name">Pessoas de
                                                                    contato</label>
                                                                <input type="text" class="form-control"
                                                                       id="form_job_exchange_contact_name"
                                                                       name="contact_name"
                                                                       placeholder="Pessoas de contato">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="form_job_exchange_description_of_activities">Descrição
                                                                    das atividades</label>
                                                                <textarea type="text" class="form-control"
                                                                          id="form_job_exchange_description_of_activities"
                                                                          name="description_of_activities"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="form_job_exchange_required_training">Formação
                                                                    requerida</label>
                                                                <textarea type="text" class="form-control"
                                                                          id="form_job_exchange_required_training"
                                                                          name="required_training"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-6">
                                                                <label for="form_job_exchange_minimum_schooling_required">Escolaridade
                                                                    mínima requerida</label>
                                                                <select id="form_job_exchange_minimum_schooling_required"
                                                                        name="minimum_schooling_required"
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
                                                                <label for="form_job_exchange_compensation_type">Tipo de
                                                                    remuneração</label>
                                                                <select id="form_job_exchange_compensation_type"
                                                                        name="compensation_type" class="form-select">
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
                                                                <label for="form_job_exchange_benefits">Benefícios</label>
                                                                <textarea type="text" class="form-control"
                                                                          id="form_job_exchange_benefits"
                                                                          name="benefits"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="form_job_exchange_practical_experience_required">Experiência
                                                                    prática requerida</label>
                                                                <textarea type="text" class="form-control"
                                                                          id="form_job_exchange_practical_experience_required"
                                                                          name="practical_experience_required"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary"
                                                            onclick="save_job_exchange();">
                                                        Salvar plantão
                                                    </button>
                                                    <button type="button" class="btn btn-default"
                                                            data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '12' ? ' show active' : '' ?>" id="tab_12"
                                     role="tabpanel" aria-labelledby="id_tab_12">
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
                                                        <option value=""<?= empty($_SESSION['user']['state_id'] ?? '') ? ' selected' : '' ?>>
                                                            Todos
                                                        </option>
                                                        <?php foreach ($states as $stateCode): ?>
                                                            <option value="<?= $stateCode ?>"<?= ($_SESSION['user']['state_id'] ?? '') == $stateCode ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                                <div class="col">
                                                    <label for="ct2">Cidade</label>
                                                    <select id="ct2" class="form-select">
                                                        <option value=""<?= empty($_SESSION['user']['city_id'] ?? '') ? ' selected' : '' ?>>
                                                            Todas
                                                        </option>
                                                        <?php foreach ($cities as $cityName): ?>
                                                            <option value="<?= $cityName ?>"<?= ($_SESSION['user']['city_id'] ?? '') == $cityName ? ' selected' : '' ?>><?= $cityName ?></option>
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
                                            <img src="<?= BASE_URL ?>assets/uploads/Vagas1.jpg" alt="">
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
                    <h4 class="modal-title"><span id="title_plans"
                                                  class="text-primary uppercase">PLANOS DE ASSINATURA</span>
                    </h4>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-bordered">
                        <thead>
                        <tr>
                            <th class="text-primary"><h4>Serviços</h4></th>
                            <th class="text-center">Bronze (grátis)</th>
                            <th class="text-center">Ouro (R$ <?= $investmentValue ?>)</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>Encontrar vagas de emprego</td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Encontrar cursos gratuitos</td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Receber solicitação de clientes</td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Encontrar plantões</td>
                            <td></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Enviar currículo para clientes</td>
                            <td></td>
                            <td class="text-center"><i class="fa fa-check text-success"></i></td>
                        </tr>
                        <tr>
                            <td>Utilizar a agenda do cuidador</td>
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
                                <label for="average_value" class="form-label">Selecione o seu valor por hora</label>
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
                                <label for="hours_per_month" class="form-label">Quantidade de horas/cliente</label>
                                <select id="hours_per_month" class="form-select" autocomplete="off">
                                    <option value="">Selecione...</option>
                                    <option value="4">4 horas</option>
                                    <option value="8">8 horas</option>
                                    <option value="12">12 horas</option>
                                    <option value="16">16 horas</option>
                                    <option value="20">20 horas</option>
                                    <option value="24">24 horas</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-lg-6 offset-lg-3">
                                <label for="monthly_revenue" class="form-label">Você ganha por cliente</label>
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
                                <label class="form-label">Você paga para divulgar apenas</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">R$</span>
                                    </div>
                                    <label for="investment"></label>
                                    <input type="text" id="investment" class="form-control money"
                                           value="<?= $investmentValue ?>" autocomplete="off" readonly>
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
                <div class="modal-header pb-0">
                    <h4 class="modal-title"><span id="title_plano_ouro" class="uppercase">PROGRAMA "AFILIADOS"</span>
                    </h4>
                </div>
                <div class="modal-body">
                    <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">O que é ser
                        um afiliado?</h5>
                    <p>Um afiliado do Ecossistema TrataFeridas é um profissional ou empresa, das áreas de cuidados
                        pessoais ou saúde, que apos se cadastrarem no Ecossistema, passam a divulgar a utilidade, a
                        simplicidade de uso e todos os benefícios que o mesmo atraz, visando com esta divulgação atrair
                        novos profissionais e/ou empresa para também fazer parte desta comunidade.</p>
                    <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">Benefícios de
                        um afiliado:</h5>
                    <p>Os afiliados do Ecossistema Carepeople tem como benefício principal a participação nos resultados
                        financeiros do Ecossistema, ou seja receberão 25% de toda a receita que for gerada por todos os
                        profissionais e/ou empresa indicadas pelo mesmo, que se inscreverem em um dos planos pagos do
                        Ecossistema. O afiliado controlará todos os seus indicador por meio de sua conta pessoal!</p>
                    <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">Custo de ser
                        um afiliado:</h5>
                    <p>Não existe nem existirá nunca custo algum para se tornar ou deixar de ser um afiliado. Existirá
                        somente benefícios.</p>
                    <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">Como ganhar
                        dinheiro como afiliado?</h5>
                    <p>Para se tornar um afiliado, basta acionar o botão "Clique aqui para se tornar um afiliado" abaixo
                        nesta tela. Apos isso você deve fornecer o seu código de usuário para seus colegas profissionais
                        ou empresas que conhece indicando que eles devem, ao se inscrever no Ecossistema, preencher
                        quando solicitado o seu código. Ao fazer isso eles estarão ligados a você e quando os mesmos
                        passarem a pagar qualquer um dos planos pagos, você começará a receber 25% da mensalidade paga
                        por ele.</p>
                    <h5 style="margin-bottom: 0; font-weight: bold; color: <?= '#' . $color_front_end ?>;">Quando
                        receberei meu benefício financeiro?</h5>
                    <p>Os benefícios mensais estão condicionados ao efetivo recebimento das mensalidades dos usuários
                        indicados, ou seja, somente serão repassados aos afiliados valores efetivamente recebidos dos
                        seus indicados. Os valores serão repassados em até 5 dias contados da data de transferência via
                        PIX, cuja chave deve ser cadastrada e mantida atualizada no cadastro da área do afiliado.</p>
                    <div class="checkbox">
                        <label for="affiliate_terms_and_conditions" class="fw-bold">
                            <input type="checkbox" name="affiliate_terms_and_conditions"
                                   id="affiliate_terms_and_conditions">&nbsp;
                            Ao selecionar o botão ao lado, declaro que li, entendi e aceitei as regras para participação
                            do programa de afiliados, nesta data!
                            <span class="help-block text-danger"></span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-12 col-md mb-2 text-center">
                            <button id="btnSerUmAfiliado" type="button" class="btn btn-primary text-nowrap fw-bold"
                                    onclick="serUmAfiliado();">
                                Clique aqui para se tornar um afiliado
                            </button>
                        </div>
                        <div class="col-12 col-md mb-2 text-center">
                            <button type="button" class="btn btn-sm btn-default fw-bold"
                                    style="border-color: #2a2a2a; border-radius: .4rem; padding: .375rem .75rem; font-size: 1rem;"
                                    data-bs-dismiss="modal">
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

    <script src="<?= BASE_URL ?>js/inputmask.js"></script>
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
        $('.year').inputmask({mask: '9999', greedy: false});
        $(".money").maskMoney({
            decimal: ',',
            thousands: '.'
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


        function clear_search_course() {
            $('#form_course')[0].reset();
        }


        function filter_course_specialization(elem, form) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/filterCourseSpecialization' ?>',
                data: {'knowledge_area_id': elem.value},
                beforeSend: function () {
                    $(elem).prop('disabled', true);
                    $(form + ' [name="sp"]').prop('disabled', true);
                },
                success: function ({erro, specializations}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $(form + ' [name="sp"]').html(specializations);
                    }
                },
                complete: function () {
                    $(elem).prop('disabled', false);
                    $(form + ' [name="sp"]').prop('disabled', false);
                }
            });
        }


        function find_zip_code() {
            const zip_code = $('#tab_2 input[name="zip_code"]').val();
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


        $('#table_vacancy_job').dataTable({
            searching: false,
            data: <?= json_encode($professionalExperience) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center',
                    target: [1, 2, 3, 4]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });


        $('#table_job_exchanges').DataTable({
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
                    width: '50 % ',
                    targets: [1, 3]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });


        $('#table_job_offer').dataTable({
            searching: false,
            data: <?= json_encode($academicTraining) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center',
                    targets: [1, 2, 3, 4]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });


        $('#table_product').dataTable({
            searching: false,
            data: <?= json_encode($language) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });


        $('#table_professional_services_provided').dataTable({
            info: false,
            searching: false,
            lengthChange: false,
            paging: false,
            data: <?= json_encode($professionalServicesProvided) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });


        $('#table_professional_courses').dataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            data: <?= json_encode($professionalCourses) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });

        $('#table_professional_experiences').dataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            data: <?= json_encode($professionalExperiences) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });


        $('#table_professional_preferences').dataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            data: <?= json_encode($professionalPreferences) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });


        $('#table_professional_restrictions').dataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            data: <?= json_encode($professionalRestrictions) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });


        $(document).on('shown.bs.tab', function () {
            $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
        });


        function search_vacancies() {
            let kw = $('#kw').val();
            let lc = $('#lc').val();
            window.location.href = '<?= BASE_URL ?>' + 'search-result.php?kw=' + kw + '&lc=' + lc + '&ct=&cp=';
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


        function edit_vacancy_job(id) {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/getProfessionalExperience' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            if ($('#form_vacancy_job [name="' + key + '"]').is(':checkbox') === false) {
                                $('#form_vacancy_job [name="' + key + '"]').val(value);
                            } else {
                                $('#form_vacancy_job [name="' + key + '"]').prop('checked', value === '1');
                            }
                            $('#form_vacancy_job [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_vacancy_job').modal('show');
                    }
                }
            });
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
                data: {user_id: '<?= $userId ?>'},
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
                data: {exchange_id: exchange_id},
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


        function edit_job_offer(id) {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/getAcademicTraining' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_job_offer [name="' + key + '"]').val(value);
                            $('#form_job_offer [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_job_offer').modal('show');
                    }
                }
            });
        }


        function edit_product(id) {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/getLanguage' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_product [name="' + key + '"]').val(value);
                            $('#form_product [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_product').modal('show');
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


        function save_vacancy_job() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/professionalExperience' ?>',
                data: $('#form_vacancy_job').serialize(),
                beforeSend: function () {
                    $('#form_vacancy_job .form-group').removeClass('has-error');
                    $('#form_vacancy_job span.help-block').text('');
                },
                success: function (json) {
                    if (json.result) {
                        $('#modal_vacancy_job').modal('hide');

                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_vacancy_job [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_vacancy_job [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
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


        function save_job_offer() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/academicTraining' ?>',
                data: $('#form_job_offer').serialize(),
                beforeSend: function () {
                    $('#form_job_offer .form-group').removeClass('has-error');
                    $('#form_job_offer span.help-block').text('');
                },
                success: function (json) {
                    if (json.result) {
                        $('#modal_job_offer').modal('hide');
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_job_offer [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_job_offer [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_product() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/language' ?>',
                data: $('#form_product').serialize(),
                beforeSend: function () {
                    $('#form_product .form-group').removeClass('has-error');
                    $('#form_product span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_product').modal('hide');
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_product [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_product [name="' + key + '"] ~ span.help-block').text(value);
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


        function delete_vacancy_job(id) {
            if (confirm('Deseja excluir a experiência profissional da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'UserCV.php/deleteProfessionalExperience' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function delete_job_exchange(exchange_id) {
            if (confirm('Deseja excluir o plantão da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteJobExchange' ?>',
                    data: {exchange_id: exchange_id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function delete_job_offer(id) {
            if (confirm('Deseja excluir o nível acadêmico da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'UserCV.php/deleteAcademicTraining' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function delete_product(id) {
            if (confirm('Deseja excluir o idioma da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'UserCV.php/deleteLanguage' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function prepare_course_information_request(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/prepareCourseInformationRequest' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_course_information_request [name="' + key + '"]').val(value);
                            $('#form_course_information_request [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_course_information_request').modal('show');
                    }
                }
            });
        }


        function save_course_information_request() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveCourseInformationRequest' ?>',
                data: $('#form_course_information_request').serialize(),
                success: function (json) {
                    if (json.status) {
                        $('#modal_course_information_request').modal('hide');
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_course_information_request [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_course_information_request [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function filter_course_cities(elem, form) {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                data: {uf: elem.value},
                type: 'GET',
                beforeSend: function () {
                    $(form + ' [name="uf"]').prop('disabled', true);
                    $(form + ' [name="lc"]').prop('disabled', true);
                },
                success: function (json) {
                    $(form + ' [name="lc"]').html(json.cities);
                },
                complete: function () {
                    $(form + ' [name="uf"]').prop('disabled', false);
                    $(form + ' [name="lc"]').prop('disabled', false);
                }
            });
        }


        function search_job_vacancy_cities() {
            let id = $('#form_job_vacancy [name="state_id"]').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: function () {
                    $('#fform_job_vacancy[name="state_id"], #form_job_vacancy [name="city_id"]').prop('disabled', true);
                },
                success: function (json) {
                    $('#form_job_vacancy [name="city_id"]').html(json.cities);
                },
                complete: function () {
                    $('#form_job_vacancy [name="state_id"], #form_job_vacancy [name="city_id"]').prop('disabled', false);
                }
            });
        }


        function search_job_exchange_cities() {
            let id = $('#form_job_exchange [name="state_id"]').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                type: 'GET',
                data: {id: id},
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


        function search_cities_personal_data() {
            let id = $('#form_personal_data [name="state_id"]').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: function () {
                    $('#form_personal_data [name="state_id"], #form_personal_data [name="city_id"]').prop('disabled', true);
                },
                success: function (json) {
                    $('#form_personal_data [name="city_id"]').html(json.cities);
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
                        location.href = 'about.php';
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


        function save_references() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/saveReferences' ?>',
                type: 'POST',
                data: $('#form_references').serialize(),
                beforeSend: function () {
                    $('#btn_save_references').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'about.php?tab=<?= $tab_references ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_references [name="' + key + '"]';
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
                        location.href = 'about.php?tab=<?= $tab_access_data ?>';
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
                        location.href = 'about.php?tab=<?= $tab_photo_video ?>';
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
                $('.password_access').attr('disabled', false).parent('div').children('label').append(' *');
            } else {
                setTimeout(function () {
                    $('.password_access').val(' ');
                }, 1);
                setTimeout(function () {
                    $('.password_access').val('');
                }, 1);
                $('.password_access').attr('disabled', true).parent('div').children('label').each(function (i, e) {
                    $(e).html($(e).html().replace(' *', ''));
                });
            }
        });


        function save_area_of_activity() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalServices' ?>',
                type: 'POST',
                data: $('#form_professional_service').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_services').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'about.php?tab=<?= $tab_area_of_activity ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_service [name="' + key + '"]';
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
                    $('#btn_save_professional_services').prop('disabled', false);
                }
            });
        }


        function add_professional_service_provided() {
            $('#form_professional_service_provided')[0].reset();
            $('#form_professional_service_provided input[name="id"]').val('');
            $('#form_professional_service_provided span.help-block').text('');
            $('#modal_professional_service_provided .modal-title').html('Adicionar serviço prestado');
            $('#modal_professional_service_provided').modal('show');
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
                            $('#form_professional_service_provided [name="' + key + '"]').val(value);
                            $('#form_professional_service_provided [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_service_provided .modal-title').html('Editar serviço prestado');
                        $('#modal_professional_service_provided').modal('show');
                    }
                }
            });
        }


        function save_specialties() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalServiceProvided' ?>',
                type: 'POST',
                data: $('#form_professional_service_provided').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_service_provided').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_service_provided').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_specialties ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_service_provided [name="' + key + '"]';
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
                    $('#btn_save_professional_service_provided').prop('disabled', false);
                }
            });
        }


        function delete_professional_service_provided(id) {
            if (confirm('Deseja excluir o serviço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalServiceProvided' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.href = 'about.php?tab=<?= $tab_area_of_activity ?>';
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function add_professional_course() {
            $('#form_professional_course')[0].reset();
            $('#form_professional_course input[name="id"]').val('');
            $('#form_professional_course span.help-block').text('');
            $('#modal_professional_course .modal-title').html('Adicionar curso/formação');
            $('#modal_professional_course').modal('show');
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
                            $('#form_professional_course [name="' + key + '"]').val(value);
                            $('#form_professional_course [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_course .modal-title').html('Editar curso/formação');
                        $('#modal_professional_course').modal('show');
                    }
                }
            });
        }


        function save_professional_course() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalCourse' ?>',
                type: 'POST',
                data: $('#form_professional_course').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_course').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_course').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_course ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_course [name="' + key + '"]';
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
                    $('#btn_save_professional_course').prop('disabled', false);
                }
            });
        }


        function delete_professional_course(id) {
            if (confirm('Deseja excluir a serviço/preço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalCourse' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.href = 'about.php?tab=<?= $tab_course ?>';
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function add_professional_experience() {
            $('#form_professional_experience')[0].reset();
            $('#form_professional_experience input[name="id"]').val('');
            $('#form_professional_experience span.help-block').text('');
            $('#modal_professional_experience .modal-title').html('Adicionar experiência/vivência');
            $('#modal_professional_experience').modal('show');
        }


        function edit_professional_experience(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalExperience' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_experience [name="' + key + '"]').val(value);
                            $('#form_professional_experience [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_experience .modal-title').html('Editar experiência/vivência');
                        $('#modal_professional_experience').modal('show');
                    }
                }
            });
        }


        function save_professional_experience() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalExperience' ?>',
                type: 'POST',
                data: $('#form_professional_experience').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_experience').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_experience').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_experience ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_experience [name="' + key + '"]';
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
                    $('#btn_save_professional_experience').prop('disabled', false);
                }
            });
        }


        function delete_professional_experience(id) {
            if (confirm('Deseja excluir a serviço/preço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalExperience' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.href = 'about.php?tab=<?= $tab_experience ?>';
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function add_professional_preference() {
            $('#form_professional_preference')[0].reset();
            $('#form_professional_preference input[name="id"]').val('');
            $('#form_professional_preference span.help-block').text('');
            $('#modal_professional_preference .modal-title').html('Adicionar preferência');
            $('#modal_professional_preference').modal('show');
        }


        function edit_professional_preference(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalPreference' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_preference [name="' + key + '"]').val(value);
                            $('#form_professional_preference [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_preference .modal-title').html('Editar preferência');
                        $('#modal_professional_preference').modal('show');
                    }
                }
            });
        }


        function save_professional_preference() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalPreference' ?>',
                type: 'POST',
                data: $('#form_professional_preference').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_preference').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_preference').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_preference ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_preference [name="' + key + '"]';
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
                    $('#btn_save_professional_preference').prop('disabled', false);
                }
            });
        }


        function delete_professional_preference(id) {
            if (confirm('Deseja excluir a serviço/preço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalPreference' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.href = 'about.php?tab=<?= $tab_preference ?>';
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function save_professional_specialties() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalSpecialties' ?>',
                type: 'POST',
                data: $('#form_professional_specialties').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_specialties').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'about.php?tab=<?= $tab_experience ?>';
                    } else if (json.user_id !== undefined) {
                        alert(json.user_id);
                    }
                },
                complete: function () {
                    $('#btn_save_professional_specialties').prop('disabled', false);
                }
            });
        }


        function add_professional_restriction() {
            $('#form_professional_restriction')[0].reset();
            $('#form_professional_restriction input[name="id"]').val('');
            $('#form_professional_restriction span.help-block').text('');
            $('#modal_professional_restriction .modal-title').html('Adicionar restrição');
            $('#modal_professional_restriction').modal('show');
        }


        function edit_professional_restriction(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalRestriction' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_restriction [name="' + key + '"]').val(value);
                            $('#form_professional_restriction [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_restriction .modal-title').html('Editar restrição');
                        $('#modal_professional_restriction').modal('show');
                    }
                }
            });
        }


        function save_professional_restriction() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalRestriction' ?>',
                type: 'POST',
                data: $('#form_professional_restriction').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_restriction').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_restriction').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_restriction ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_restriction [name="' + key + '"]';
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
                    $('#btn_save_professional_restriction').prop('disabled', false);
                }
            });
        }


        function delete_professional_restriction(id) {
            if (confirm('Deseja excluir a serviço/preço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalRestriction' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.href = 'about.php?tab=<?= $tab_restriction ?>';
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function contratarPlano() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/hirePlan' ?>',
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
                url: '<?= BASE_URL . 'Professional.php/activatePlan' ?>',
                type: 'POST',
                data: $('#form_plano_ouro').serialize(),
                success: function () {
                    $('#modal_plano_ouro').modal('hide')
                }
            });
        }

        $('#modal_afiliado').on('show.bs.modal', function () {
            $('#affiliate_terms_and_conditions').prop('checked', false).trigger('change');
        });

        $('#affiliate_terms_and_conditions').on('change', function (e, i) {
            $('#btnSerUmAfiliado').prop('disabled', !e.currentTarget.checked);
        });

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


        function salvarChavePix() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/savePixKey' ?>',
                type: 'POST',
                data: {pix_key: $('#chave_pix').val()},
                success: function () {
                    alert('Chave PIX salva com sucesso!');
                    window.location.reload();
                }
            });
        }


        function deixarDeSerUmAfiliado() {
            if (confirm('Tem certeza de que quer deixar de ser um afiliado?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'User.php/stopBeingAnAffiliate' ?>',
                    type: 'POST',
                    success: function () {
                        alert('Pedido de desfiliação enviado com sucesso!');
                        window.location.reload();
                    }
                });
            }
        }

    </script>

<?php require_once('footer.php'); ?>