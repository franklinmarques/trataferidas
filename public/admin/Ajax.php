<?php

use App\Services\Container;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ob_start();

include('../../bootstrap.php');
//include("inc/config.php");
//include("inc/functions.php");
//include("inc/CSRF_Protect.php");

/**
 * @var PDO $pdo
 */

$container = new Container();
$pdo = $container->get('pdo');
$csrf = $container->get('csrf');
$csrf::setSession();
//CSRF_Protect::setSession();

$function = str_replace('/', '', $_SERVER['PATH_INFO']);

switch ($function) {
    case 'searchFamiliesOrServicesByRole':
        echo searchFamiliesOrServicesByRole($pdo);
        break;
    case 'searchCities':
        echo searchCities($pdo);
        break;
    case 'getZipCode':
        echo getZipCode($pdo);
        break;
    case 'searchAdvCompanies':
        echo searchAdvCompanies($pdo);
        break;
    case 'filterCourseSpecialization':
        filterCourseSpecialization($pdo);
        break;
    case 'sendBilletByEmail':
        sendBilletByEmail($pdo);
        break;
    default:
        die;
}


function searchFamiliesOrServicesByRole($pdo): false|string
{
    $role = $_GET['role'];
    $familyOrService = $_GET['family_or_service'];
    if ($role == 'Professional') {
        $statement = $pdo->prepare("SELECT name FROM tbl_service ORDER BY name ASC");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $familiesOrServices = array_column($result, 'name');
    } elseif ($role == 'Product Company') {
        $statement = $pdo->prepare("SELECT name FROM tbl_default_service_families WHERE product = 1 ORDER BY name ASC");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $familiesOrServices = array_column($result, 'name');
    } elseif ($role == 'Service Company') {
        $statement = $pdo->prepare("SELECT name FROM tbl_default_service_families WHERE service = 1 ORDER BY name ASC");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $familiesOrServices = array_column($result, 'name');
    } else {
        $familiesOrServices = [];
    }

    $selectedFamilyOrService = in_array($familyOrService, $familiesOrServices) ? $familyOrService : '';
    $options = '<option value=""' . (empty($selectedFamilyOrService) ? ' selected' : '') . '>Nenhuma</option>';

    foreach ($familiesOrServices as $name) {
        $selected = ($selectedFamilyOrService == $name ? ' selected' : '');
        $options .= '<option value="' . $name . '"' . $selected . '>' . $name . '</option>';
    }

    return json_encode(['families_or_services' => $options]);
}


function searchCities($pdo): false|string
{
    $city = $_GET['city'];

    $statement = $pdo->prepare("SELECT a.city_id, a.city_name
                                FROM tbl_cities a
                                INNER JOIN tbl_states b ON b.state_id = a.state_id
                                LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                WHERE b.state_id=?
                                ORDER BY c.state_id DESC, a.city_name ASC");
    $statement->execute([$_GET['uf'] ?? null]);
    $result = $statement->fetchAll();

    $selectedCity = in_array($city, array_column($result, 'city_id')) ? $city : '';
    $cities = '<option value=""' . (empty($selectedCity) ? ' selected' : '') . '>Nenhum</option>';

    foreach ($result as $row) {
        $selected = ($selectedCity == $row['city_id'] ? ' selected' : '');
        $cities .= '<option value="' . $row['city_id'] . '"' . $selected . '>' . $row['city_name'] . '</option>';
    }

    return json_encode(['cities' => $cities]);
}


function getZipCode($pdo): false|string
{
    $statement = $pdo->prepare("SELECT latitude, longitude
                                FROM tbl_cities
                                WHERE city_id=?");
    $statement->execute([$_GET['city'] ?? null]);
    $result = $statement->fetch();
    $data = ['latitude' => $result['latitude'], 'longitude' => $result['longitude']];
    return json_encode($data);
}


function searchAdvCompanies($pdo): false|string
{
    $uf = $_GET['uf'];
    $city = $_GET['city'];
    $company = $_GET['company'];

    $statement = $pdo->prepare('SELECT a.city_id, a.city_name
                                FROM tbl_cities a
                                INNER JOIN tbl_states b ON b.state_id = a.state_id
                                LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                WHERE b.state_id=?
                                ORDER BY c.state_id DESC, a.city_name ASC');
    $statement->execute([$uf]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $selectedCity = in_array($city, array_column($result, 'city_id')) ? $city : '';
    $cities = '<option value=""' . (empty($selectedCity) ? ' selected' : '') . '>Nenhum</option>';

    foreach ($result as $row) {
        $selected = ($selectedCity == $row['city_id'] ? ' selected' : '');
        $cities .= '<option value="' . $row['city_id'] . '"' . $selected . '>' . $row['city_name'] . '</option>';
    }

    $statement = $pdo->prepare("SELECT id, name
                                FROM tbl_user
                                WHERE role = 'Company' AND state_id=? AND (city_id=? OR CHAR_LENGTH('{$city}' = 0))
                                ORDER BY name ASC");
    $statement->execute([$uf, $city]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $selectedCompany = in_array($company, array_column($result, 'id')) ? $company : '';
    $companies = '<option value=""' . (empty($selectedCompany) ? ' selected' : '') . '>Nenhum</option>';

    foreach ($result as $row) {
        $selected = ($selectedCompany == $row['id'] ? ' selected' : '');
        $companies .= '<option value="' . $row['id'] . '"' . $selected . '>' . $row['name'] . '</option>';
    }

    return json_encode(['cities' => $cities, 'companies' => $companies]);
}

function filterCourseSpecialization($pdo): void
{
    $statement = $pdo->prepare("SELECT * FROM tbl_courses_specializations WHERE knowledge_area_id=?");
    $statement->execute([$_GET['knowledge_area_id'] ?? null]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    $html = '<option value="" selected="">selecione...</option>';
    foreach ($rows as $row) {
        $html .= '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
    }

    $data = ['specializations' => $html];

    echo json_encode($data);
}

/**
 * @throws Exception|\Exception
 */
function sendBilletByEmail($pdo): void
{
    $statement = $pdo->prepare("SELECT * FROM tbl_payments WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $payment = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($payment)) {
        exit(json_encode(['error' => 'Boleto não encontrado']));
    }

    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $settings = $statement->fetch(PDO::FETCH_ASSOC);


    $statement = $pdo->prepare("SELECT name, email FROM tbl_user WHERE id=?");
    $statement->execute([$_REQUEST['id']]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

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

    try {
        $pdo->beginTransaction();

        $statement = $pdo->prepare("UPDATE tbl_payments SET billet_sent=1 WHERE id=?");
        $statement->execute([$payment['id']]);

        $mail = new PHPMailer(true);

        $mail->setLanguage('br');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->setFrom($settings['receive_email'], 'TrataFeridas');
        $mail->Subject = 'Boleto de pagamento';
        $mail->isHTML(true);
        $mail->msgHTML(file_get_contents('template_billet_email.php'), dirname(__DIR__));
        $mail->addAddress($user['email'], $user['name']);
        $mailMsgData = [
            'name' => $user['name'],
            'month_year' => $months[$payment['issue_month']] . '/' . $payment['issue_year'],
            'generated_value' => date('d/m/Y', strtotime($payment['generated_value'])),
            'due_date' => date('d/m/Y', strtotime($payment['due_date'])),
        ];
        foreach ($mailMsgData as $field => $value) {
            $mail->Body = str_replace('{{' . $field . '}}', $value, $mail->Body);
        }
        $mail->CharSet = 'UTF-8';
        $emailSend = $mail->send();
        if (!$emailSend) {
            throw new \Exception('Erro ao enviar o e-mail.');
        }
        $pdo->commit();
    } catch (Exception) {
        $pdo->rollBack();
        exit(json_encode(['error' => 'O boleto não pode ser gerado']));
    }

    echo json_encode(['status', true]);
}
