<?php

/**
 * @var PDO $pdo
 */

use App\Services\Container;

ob_start();
include('../../bootstrap.php');
//include('../admin/inc/config.php');
//include('../admin/inc/CSRF_Protect.php');
//CSRF_Protect::setSession();
$container = new Container();
$pdo = $container->get('pdo');
$csrf = $container->get('csrf');
$csrf::setSession();

if (empty($_SESSION['user']['id'])) {
    die;
}

$function = str_replace('/', '', $_SERVER['PATH_INFO']);

switch ($function) {
    case 'editDuty':
        echo editDuty($pdo);
        break;
    case 'searchCities':
        echo searchCities($pdo);
        break;
    case 'saveDuty':
        echo saveDuty($pdo);
        break;
    case 'deleteDuty':
        echo deleteDuty($pdo);
        break;
    default:
        die;
}

function editDuty($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_caregiver_duties WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare("SELECT a.city_id, a.city_name
                                FROM tbl_cities a 
                                LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                                WHERE a.state_id=? 
                                ORDER BY b.state_id DESC, a.city_name");
    $statement->execute([$data['state_id'] ?? null]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    $cities = '<option value="">selecione...</option>';

    foreach ($rows as $row) {
        $cities .= '<option value="' . $row['city_id'] . '">' . $row['city_name'] . '</option>\n';
    }

    return json_encode(['data' => $data, 'cities' => $cities]);
}

function searchCities($pdo): false|string
{
    $statement = $pdo->prepare("SELECT a.city_id, a.city_name
                                FROM tbl_cities a 
                                LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                                WHERE a.state_id=? 
                                ORDER BY b.state_id DESC, a.city_name");
    $statement->execute([$_GET['state_id'] ?? null]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    $data = '<option value="">selecione...</option>';

    foreach ($rows as $row) {
        $data .= '<option value="' . $row['city_id'] . '">' . $row['city_name'] . '</option>\n';
    }

    return json_encode(['cities' => $data]);
}

function saveDuty($pdo): false|string
{
    $id = $_POST['id'] ?? '';
    $userId = $_SESSION['user']['id'];
    $type = $_POST['type'] ?? '';
//    $desiredProfessional = $_POST['desired_professional'] ?? '';
    $publicationDate = $_POST['publication_date'] ?? '';
    $keywords = $_POST['keywords'] ?? '';
    $contractorName = $_POST['contractor_name'] ?? '';
    $contractorType = $_POST['contractor_type'] ?? '';
    $status = $_POST['status'] ?? '';
    $stateId = $_POST['state_id'] ?? '';
    $cityId = $_POST['city_id'] ?? '';
    $zipCode = str_replace('-', '', $_POST['zip_code'] ?? '');
    $workingDay = $_POST['working_day'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $contactPeople = $_POST['contact_people'] ?? '';
    $activities = $_POST['activities'] ?? '';
    $experiences = $_POST['experiences'] ?? '';
    $textDescription = $_POST['text_description'] ?? '';

    $response = [];

    if (strlen($type) == 0) {
        $response['type'] = 'O anúncio é obrigatório.';
    }
//    if (strlen($desiredProfessional) == 0) {
//        $response['desired_professional'] = 'O(a) Profissional desejado(a) é obrigatório.';
//    }
    if (strlen($publicationDate) == 0) {
        $response['publication_date'] = 'A Data de publicação é obrigatória.';
    }
    if (strlen($contractorName) == 0 && $type == 'Padrão') {
        $response['contractor_name'] = 'O(a) Contratante é obrigatório.';
    }
//    if (strlen($contractorType) == 0) {
//        $response['contractor_type'] = 'O Tipo de Contratante é obrigatório.';
//    }
//    if (strlen($status) == 0) {
//        $response['status'] = 'O Status é obrigatório.';
//    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $userId,
        $type,
//        $desiredProfessional,
        $publicationDate,
        $keywords,
        $contractorName,
        $contractorType,
        $status,
        $stateId,
        $cityId,
        $zipCode,
        $workingDay,
        $email,
        $phone,
        $contactPeople,
        $activities,
        $experiences,
        $textDescription,
    ];
    $data = array_map(function ($value) {
        return strlen($value) == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_caregiver_duties 
                                    (user_id,type,publication_date,keywords,contractor_name,
                                     contractor_type,status,state_id,city_id,zip_code,working_day,email,phone,contact_people,
                                     activities,experiences,text_description,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_caregiver_duties SET user_id=?,type=?,
                                     publication_date=?,keywords=?,contractor_name=?,contractor_type=?,status=?,
                                     state_id=?,city_id=?,zip_code=?,working_day=?,email=?,phone=?,contact_people=?,
                                     activities=?,experiences=?,text_description=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Plantão salvo com sucesso.']);
}

function deleteDuty($pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_caregiver_duties WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}
