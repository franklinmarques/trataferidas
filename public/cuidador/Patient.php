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
    case 'savePatient':
        echo saveStock($pdo);
        break;
    case 'deletePatient':
        echo deleteStock($pdo);
        break;
    case 'newIntervention':
        echo newIssue($pdo);
        break;
    case 'editIntervention':
        echo editIntervention($pdo);
        break;
    case 'saveIntervention':
        echo saveIssue($pdo);
        break;
    case 'deleteIntervention':
        echo deleteIntervention($pdo);
        break;
    case 'editUsefulPhones':
        echo editUsefulPhones($pdo);
        break;
    case 'saveUsefulPhones':
        echo saveUsefulPhones($pdo);
        break;
    case 'deleteUsefulPhones':
        echo deleteUsefulPhones($pdo);
        break;
    case 'editHealthProblem':
        echo editHealthProblem($pdo);
        break;
    case 'saveHealthProblem':
        echo saveHealthProblem($pdo);
        break;
    case 'deleteHealthProblem':
        echo deleteHealthProblem($pdo);
        break;
    case 'editPhysicalState':
        echo editPhysicalState($pdo);
        break;
    case 'savePhysicalState':
        echo savePhysicalState($pdo);
        break;
    case 'deletePhysicalState':
        echo deletePhysicalState($pdo);
        break;
    case 'editMentalState':
        echo editMentalState($pdo);
        break;
    case 'saveMentalState':
        echo saveMentalState($pdo);
        break;
    case 'deleteMentalState':
        echo deleteMentalState($pdo);
        break;
    case 'editMedicine':
        echo editMedicine($pdo);
        break;
    case 'saveMedicine':
        echo saveMedicine($pdo);
        break;
    case 'deleteMedicine':
        echo deleteMedicine($pdo);
        break;
    case 'editFood':
        echo editFood($pdo);
        break;
    case 'saveFood':
        echo saveFood($pdo);
        break;
    case 'deleteFood':
        echo deleteFood($pdo);
        break;
    case 'editMedicalDiet':
        echo editMedicalDiet($pdo);
        break;
    case 'saveMedicalDiet':
        echo saveMedicalDiet($pdo);
        break;
    case 'deleteMedicalDiet':
        echo deleteMedicalDiet($pdo);
        break;
    case 'editSpecialCare':
        echo editSpecialCare($pdo);
        break;
    case 'saveSpecialCare':
        echo saveSpecialCare($pdo);
        break;
    case 'deleteSpecialCare':
        echo deleteSpecialCare($pdo);
        break;
    case 'editWorkPlan':
        echo editWorkPlan($pdo);
        break;
    case 'saveWorkPlan':
        echo saveWorkPlan($pdo);
        break;
    case 'deleteWorkPlan':
        echo deleteWorkPlan($pdo);
        break;
    case 'editAllergy':
        echo editAllergy($pdo);
        break;
    case 'saveAllergy':
        echo saveAllergy($pdo);
        break;
    case 'deleteAllergy':
        echo deleteAllergy($pdo);
        break;
    case 'editWoundTreatment':
        echo editWoundTreatment($pdo);
        break;
    case 'saveWoundTreatment':
        echo saveWoundTreatment($pdo);
        break;
    case 'deleteWoundTreatment':
        echo deleteWoundTreatment($pdo);
        break;

    case 'editAnamnesis':
        echo editAnamnesis($pdo);
        break;
    case 'saveAnamnesis':
        echo saveAnamnesis($pdo);
        break;
    case 'deleteAnamnesis':
        echo deleteAnamnesis($pdo);
        break;

    case 'saveAnamnesisPhoto':
        echo saveAnamnesisPhoto($pdo);
        break;
    case 'deleteAnamnesisPhoto':
        echo deleteAnamnesisPhoto($pdo);
        break;

    case 'saveConsentTerm':
        echo saveConsentTerm($pdo);
        break;
    case 'deleteConsentTerm':
        echo deleteConsentTerm($pdo);
        break;

    case 'editTreatment':
        echo editTreatment($pdo);
        break;
    case 'saveTreatment':
        echo saveTreatment($pdo);
        break;
    case 'deleteTreatment':
        echo deleteTreatment($pdo);
        break;

    case 'getTreatmentPhotos':
        echo getTreatmentPhotos($pdo);
        break;
    case 'saveTreatmentPhoto':
        echo saveTreatmentPhoto($pdo);
        break;
    case 'deleteTreatmentPhoto':
        echo deleteTreatmentPhoto($pdo);
        break;
    default:
        die;
}


function savePatient($pdo): false|string
{
    $userId = $_POST['user_id'] ?? null;
    $id = $_POST['id'] ?? null;
    $interventionNumber = $_POST['intervention_number'] ?? null;
    $professionalId = $_POST['professional_id'] ?? null;
    $name = $_POST['name'] ?? null;
    $age = $_POST['age'] ?? null;
    $cpf = $_POST['cpf'] ?? null;
    $birthDate = date('Y-m-d', strtotime(str_replace('/', '-', $_POST['birth_date'] ?? null)));
    $genre = $_POST['genre'] ?? null;
    $street = $_POST['street'] ?? null;
    $number = $_POST['number'] ?? null;
    $complement = $_POST['complement'] ?? null;
    $neighborhood = $_POST['neighborhood'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $zipCode = $_POST['zip_code'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $status = $_POST['status'] ?? null;
    $interventionNumberOld = $_POST['intervention_number_old'] ?? null;
    $professionalIdOld = $_POST['professional_id_old'] ?? null;

    $response = [];

    if (strlen($name) == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }
    if (strlen($age) == 0) {
        $response['age'] = 'A idade é obrigatória.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $userId,
        $interventionNumber,
        $professionalId,
        $name,
        $age,
        $cpf,
        $birthDate,
        $genre,
        $street,
        $number,
        $complement,
        $neighborhood,
        $cityId,
        $stateId,
        $zipCode,
        $phone,
        $status,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patients 
                                    (user_id,intervention_number,professional_id,name,age,cpf,birth_date,genre,street,
                                     number,complement,neighborhood, city_id,state_id,zip_code,phone,status,created_at,
                                     updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())");
        $statement->execute($data);
        $id = $pdo->lastInsertId();
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patients SET user_id=?,intervention_number=?,professional_id=?,name=?,
                                    age=?,cpf=?,birth_date=?,genre=?,street=?,number=?,complement=?,neighborhood=?,
                                    city_id=?,state_id=?,zip_code=?,phone=?,status=?,updated_at=NOW() WHERE id=?");
        $statement->execute($data);
    }

    $statement = $pdo->prepare("SELECT * FROM tbl_patient_interventions WHERE patient_id=? AND intervention_number=? AND professional_id=?");
    $statement->execute([$id, $interventionNumberOld, $professionalIdOld]);
    $intervention = $statement->fetch(PDO::FETCH_ASSOC);
    if ($intervention) {
        $statement = $pdo->prepare("UPDATE tbl_patient_interventions SET patient_id=?,intervention_number=?,
                                     professional_id=?,updated_at=NOW() WHERE id=?");
        $statement->execute([$id, $interventionNumber, $professionalId, $intervention['id']]);
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_interventions (patient_id,intervention_number,
                                       professional_id,created_at,updated_at) VALUES (?,?,?,NOW(),NOW())");
        $statement->execute([$id, $interventionNumber, $professionalId]);
    }

    return json_encode(['status' => true, 'id' => $id]);
}

function deletePatient(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patients WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function newIntervention(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT id, name FROM tbl_user WHERE role='Professional' ORDER BY name ASC");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $professionals = '<option value="">selecione...</option>';
    foreach ($result as $row) {
        $professionals .= '<option value="' . $row['id'] . '">' . $row['name'] . '</option>' . PHP_EOL;
    }
    return json_encode(['professionals' => $professionals]);
}


function editIntervention(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_interventions WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    if ($result['start_date']) {
        $result['start_date'] = date('d/m/Y', strtotime($result['start_date']));
    }
    if ($result['end_date']) {
        $result['end_date'] = date('d/m/Y', strtotime($result['end_date']));
    }
    $statement = $pdo->prepare("SELECT id, name FROM tbl_user WHERE role='Professional' ORDER BY name ASC");
    $statement->execute();
    $result2 = $statement->fetchAll(PDO::FETCH_ASSOC);
    $professionals = '<option value=""' . (empty($result['professional_id']) ? ' selected' : '') . '>selecione...</option>';
    foreach ($result2 as $row) {
        $professionals .= '<option value="' . $row['id'] . '"' . ($row['id'] == $result['professional_id'] ? ' selected' : '') . '>' . $row['name'] . '</option>' . PHP_EOL;
    }
    $result['professionals'] = $professionals;
    return json_encode($result);
}


function saveIntervention($pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $interventionNumber = $_POST['intervention_number'] ?? null;
    $professionalId = $_POST['professional_id'] ?? null;
    $status = $_POST['status'] ?? null;
    $startDate = !empty($_POST['start_date']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['start_date']))) : null;
    $endDate = !empty($_POST['end_date']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['end_date']))) : null;
    $observations = $_POST['observations'] ?? null;

    $response = [];

    if (strlen($interventionNumber) == 0) {
        $response['intervention_number'] = 'O número da intervenção é obrigatório.';
    } elseif (strlen($interventionNumber) > 11) {
        $response['intervention_number'] = 'O número da intervenção deve conter até 11 algarismos.';
    }
    $statement = $pdo->prepare("SELECT intervention_number FROM tbl_patient_interventions 
                                WHERE id!=? AND patient_id=? AND intervention_number=?");
    $statement->execute([$id, $patientId, $interventionNumber]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        $response['intervention_number'] = 'O número da intervenção já existe.';
    }
    if (strlen($professionalId) == 0) {
        $response['professional_id'] = 'O profissional alocado é obrigatório.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $interventionNumber,
        $professionalId,
        $status,
        $startDate,
        $endDate,
        $observations,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_interventions 
                                    (patient_id,intervention_number,professional_id,status,start_date,end_date,
                                     observations,created_at,updated_at) VALUES (?,?,?,?,?,?,?,NOW(),NOW())");
        $statement->execute($data);
        $id = $pdo->lastInsertId();
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_interventions SET patient_id=?,intervention_number=?,
                                    professional_id=?,status=?,start_date=?,end_date=?,observations=?,updated_at=NOW() 
                                    WHERE id=?");
        $statement->execute($data);
    }

    return json_encode(['status' => true, 'id' => $id]);
}

function deleteIntervention(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_interventions WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editUsefulPhones(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_useful_phones WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveUsefulPhones(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $contactName = $_POST['contact_name'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $cellphone = $_POST['cellphone'] ?? null;

    $response = [];

    if (strlen($contactName) == 0) {
        $response['contact_name'] = 'O contato é obrigatório.';
    } elseif (strlen($contactName) > 255) {
        $response['contact_name'] = 'O contato deve conter até 255 caracteres.';
    }
    if (strlen($phone) == 0) {
        $response['phone'] = 'O telefone é obrigatório.';
    } elseif (strlen($phone) > 40) {
        $response['phone'] = 'O telefone deve conter até 40 caracteres.';
    }
    if (strlen($cellphone) > 40) {
        $response['cell_phone'] = 'O telefone celular deve conter até 40 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $contactName,
        $phone,
        $cellphone,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_useful_phones 
                                    (patient_id,contact_name,phone,cellphone,created_at,updated_at) 
                                    VALUES (?,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_useful_phones SET patient_id=?,contact_name=?,phone=?,cellphone=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Telefones úteis salvos com sucesso.']);
}

function deleteUsefulPhones(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_useful_phones WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editHealthProblem(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_health_problems WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveHealthProblem(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $description = $_POST['description'] ?? null;

    $response = [];

    if (strlen($description) == 0) {
        $response['description'] = 'A descrição é obrigatória.';
    } elseif (strlen($description) > 65535) {
        $response['description'] = 'A descrição deve conter até 65535 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $description,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_health_problems 
                                    (patient_id,description,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_health_problems SET patient_id=?,description=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Problema de saúde salvo com sucesso.']);
}

function deleteHealthProblem(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_health_problems WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editPhysicalState(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_physical_states WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function savePhysicalState(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $description = $_POST['description'] ?? null;

    $response = [];

    if (strlen($description) == 0) {
        $response['description'] = 'A descrição é obrigatória.';
    } elseif (strlen($description) > 65535) {
        $response['description'] = 'A descrição deve conter até 65535 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $description,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_physical_states 
                                    (patient_id,description,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_physical_states SET patient_id=?,description=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Estado físico salvo com sucesso.']);
}

function deletePhysicalState(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_physical_states WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editMentalState(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_mental_states WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveMentalState(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $description = $_POST['description'] ?? null;

    $response = [];

    if (strlen($description) == 0) {
        $response['description'] = 'A descrição é obrigatória.';
    } elseif (strlen($description) > 65535) {
        $response['description'] = 'A descrição deve conter até 65535 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $description,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_mental_states 
                                    (patient_id,description,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_mental_states SET patient_id=?,description=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Estado mental salvo com sucesso.']);
}

function deleteMentalState(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_mental_states WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editMedicine(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_medicines WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveMedicine(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $name = $_POST['name'] ?? null;
    $dosage = $_POST['dosage'] ?? null;
    $weekday = $_POST['weekday'] ?? null;
    $time = $_POST['time'] ?? null;

    $response = [];

    if (strlen($name) == 0) {
        $response['name'] = 'O medicamento é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O medicamento deve conter até 255 caracteres.';
    }
    if (strlen($dosage) > 100) {
        $response['dosage'] = 'A dosagem deve conter até 100 caracteres.';
    }
    if (strlen($time) > 100) {
        $response['time'] = 'O horário deve conter até 100 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $name,
        $dosage,
        $weekday,
        $time,
    ];
    $data = array_map(function ($value) {
        return is_string($value) && strlen($value) == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_medicines 
                                    (patient_id,name,dosage,weekday,time,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_medicines SET patient_id=?,name=?,dosage=?,weekday=?,time=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Medicamento salvo com sucesso.']);
}

function deleteMedicine(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_medicines WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editFood(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_foods WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveFood(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $name = $_POST['name'] ?? null;
    $permitted = $_POST['permitted'] ?? null;
    $notPermitted = $_POST['not_permitted'] ?? null;

    $response = [];

    if (strlen($name) == 0) {
        $response['name'] = 'A refeição é obrigatória.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'A refeição deve conter até 255 caracteres.';
    }
    if (strlen($permitted) > 65535) {
        $response['permitted'] = 'Os permitidos deve conter até 65535 caracteres.';
    }
    if (strlen($notPermitted) > 65535) {
        $response['not_permitted'] = 'Os não-permitidos devem conter até 65535 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $name,
        $permitted,
        $notPermitted,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_foods 
                                    (patient_id,name,permitted,not_permitted,created_at,updated_at) 
                                    VALUES (?,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_foods SET patient_id=?,name=?,permitted=?,not_permitted=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Alimentação salva com sucesso.']);
}

function deleteFood(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_foods WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editMedicalDiet(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_medical_diets WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveMedicalDiet(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $name = $_POST['name'] ?? null;
    $weekday = $_POST['weekday'] ?? null;
    $specifications = $_POST['specifications'] ?? null;

    $response = [];

    if (strlen($name) == 0) {
        $response['name'] = 'A refeição é obrigatória.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'A refeição deve conter até 255 caracteres.';
    }
    if (strlen($specifications) > 65535) {
        $response['specifications'] = 'As especificações deve conter até 65535 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $name,
        $weekday,
        $specifications,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_medical_diets 
                                    (patient_id,name,weekday,specifications,created_at,updated_at) 
                                    VALUES (?,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_medical_diets SET patient_id=?,name=?,weekday=?,specifications=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Dieta médica salva com sucesso.']);
}

function deleteMedicalDiet(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_medical_diets WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editSpecialCare(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_special_care WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveSpecialCare(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $description = $_POST['description'] ?? null;
    $orientation = $_POST['orientation'] ?? null;

    $response = [];

    if (strlen($description) == 0) {
        $response['description'] = 'A descrição é obrigatória.';
    } elseif (strlen($description) > 65535) {
        $response['description'] = 'A descrição deve conter até 255 caracteres.';
    }
    if (strlen($orientation) > 65535) {
        $response['orientation'] = 'A orientação deve conter até 65535 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $description,
        $orientation,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_special_care 
                                    (patient_id,description,orientation,created_at,updated_at) 
                                    VALUES (?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_special_care SET patient_id=?,description=?,orientation=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Cuidado especial salvo com sucesso.']);
}

function deleteSpecialCare(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_special_care WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editWorkPlan(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_work_plans WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveWorkPlan(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $weekday = $_POST['weekday'] ?? null;
    $time = $_POST['time'] ?? null;
    $defaultActivity = $_POST['default_activity'] ?? null;
    $activities = $_POST['activities'] ?? null;
    $details = $_POST['details'] ?? null;

    $response = [];

    if (strlen($time) > 100) {
        $response['time'] = 'A hora deve conter até 100 caracteres.';
    }
    if (strlen($defaultActivity) == 0 && strlen($activities) == 0) {
        $response['default_activity'] = 'Atividade padrão é obrigatória se não possuir uma outra atividade.';
        $response['activities'] = 'Outra atividade é obrigatória se não possuir a atividade padrão.';
    } else {
        if (strlen($defaultActivity) > 255) {
            $response['default_activity'] = 'Atividade padrão deve conter até 255 caracteres.';
        }
        if (strlen($activities) > 65535) {
            $response['activities'] = 'Outra atividade deve conter até 65535 caracteres.';
        }
    }
    if (strlen($activities) > 65535) {
        $response['details'] = 'Detalhes da atividade deve conter até 65535 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $weekday,
        $time,
        $defaultActivity,
        $activities,
        $details,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_work_plans 
                                    (patient_id,weekday,time,default_activity,activities,details,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_work_plans SET patient_id=?,weekday=?,time=?,default_activity=?,activities=?,details=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Plano de trabalho salvo com sucesso.']);
}

function deleteWorkPlan(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_work_plans WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editAllergy(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_allergies WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveAllergy(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $description = $_POST['description'] ?? null;

    $response = [];

    if (strlen($description ?? '') === 0) {
        $response['description'] = 'A descrição da alergia é obrigatória.';
    } elseif (strlen($description) > 65535) {
        $response['description'] = 'A descrição da alergia não pode ultrapassar 65535 caracteres.';
    }

    if ($response) {
        return json_encode($response);
    }

    $data = [
        $patientId,
        $description,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_allergies 
                                    (patient_id,description,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_allergies SET patient_id=?,description=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Alergia salva com sucesso.']);
}

function deleteAllergy(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_allergies WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editWoundTreatment(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_wound_treatments WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveWoundTreatment(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $initialPhoto = $_FILES['initial_photo']['name'] ?? null;
    $finalPhoto = $_FILES['final_photo']['name'] ?? null;
    $activityPerformed = $_POST['activity_performed'] ?? null;

    if ($id) {
        $statement = $pdo->prepare("SELECT initial_photo, final_photo FROM tbl_patient_wound_treatments WHERE id=?");
        $statement->execute([$id]);
        $oldData = $statement->fetch();
    } else {
        $oldData = null;
    }

    $response = [];

    if (strlen($initialPhoto ?? '') > 0) {
        $ext = pathinfo($initialPhoto, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['initial_photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $initialPhoto = null;
        } else {
            $initialPhoto = basename($initialPhoto);
        }
    } else {
        $initialPhoto = $oldData['initial_photo'] ?? null;
    }

    if (!empty($_FILES['initial_photo']['tmp_name']) and $initialPhoto) {
        if (@move_uploaded_file($_FILES['initial_photo']['tmp_name'], 'assets/uploads/' . $initialPhoto) === false) {
            $response['initial_photo'] = 'Erro ao salvar a imagem.';
        }
    }

    if (strlen($finalPhoto ?? '') > 0) {
        $ext = pathinfo($finalPhoto, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['final_photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $finalPhoto = null;
        } else {
            $finalPhoto = basename($finalPhoto);
        }
    } else {
        $finalPhoto = $oldData['final_photo'] ?? null;
    }

    if (!empty($_FILES['final_photo']['tmp_name']) and $finalPhoto) {
        if (@move_uploaded_file($_FILES['final_photo']['tmp_name'], 'assets/uploads/' . $finalPhoto) === false) {
            $response['final_photo'] = 'Erro ao salvar a imagem.';
        }
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $patientId,
        $initialPhoto,
        $finalPhoto,
        $activityPerformed,
    ];

    $startTime = $initialPhoto || empty($oldData['initial_photo']) ? 'DATE(NOW())' : $oldData['initial_photo'];
    $endTime = $finalPhoto || empty($oldData['final_photo']) ? 'DATE(NOW())' : $oldData['final_photo'];

    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_wound_treatments 
                                    (patient_id,treatment_date,start_time,end_time,initial_photo,final_photo,activity_performed,created_at,updated_at) 
                                    VALUES (?,DATE(NOW()),$startTime,$endTime,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_wound_treatments SET patient_id=?,treatment_date=DATE(NOW()),start_time=$startTime,end_time=$endTime,initial_photo=?,final_photo=?,activity_performed=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    if (is_file('assets/uploads/' . $oldData['initial_photo']) && $data['initial_photo'] !== $oldData['initial_photo']) {
        unlink('assets/uploads/' . $oldData['initial_photo']);
    }
    if (is_file('assets/uploads/' . $oldData['final_photo']) && $data['final_photo'] !== $oldData['final_photo']) {
        unlink('assets/uploads/' . $oldData['final_photo']);
    }

    return json_encode(['status' => true, 'message' => 'Tratamento salvo com sucesso.']);
}

function deleteWoundTreatment(PDO $pdo): false|string
{
    $userID = $_POST['user_id'];

    $statement = $pdo->prepare("SELECT initial_photo, final_photo FROM tbl_patient_wound_treatments WHERE id=?");
    $statement->execute([$userID]);
    $result = $statement->fetch();

    $statement = $pdo->prepare("DELETE FROM tbl_patient_wound_treatments WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);

    if (is_file('assets/uploads/' . $result['initial_photo'])) {
        unlink('assets/uploads/' . $result['initial_photo']);
    }
    if (is_file('assets/uploads/' . $result['final_photo'])) {
        unlink('assets/uploads/' . $result['final_photo']);
    }

    return json_encode(['status' => true]);
}


function editAnamnesis(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_anamnesis WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveAnamnesis(PDO $pdo): false|string
{
    $patientId = $_POST['patient_id'] ?? null;
    $treatmentDate = strlen($_POST['treatment_date'] ?? '') ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['treatment_date']))) : null;
    $cid = $_POST['cid'] ?? null;
    $startTime = $_POST['start_time'] ?? null;
    $endTime = $_POST['end_time'] ?? null;
    $bloodPressure = $_POST['blood_pressure'] ?? null;
    $oxygenationRate = $_POST['oxygenation_rate'] ?? null;
    $temperature = $_POST['temperature'] ?? null;
    $heartRate = $_POST['heart_rate'] ?? null;
    $bloodGlucose = $_POST['blood_glucose'] ?? null;
    $reportOfAlcoholism = $_POST['report_of_alcoholism'] ?? null;
    $reportOfHypertension = $_POST['report_of_hypertension'] ?? null;
    $reportOfSmoking = $_POST['report_of_smoking'] ?? null;
    $reportOfVascularDiseases = $_POST['report_of_vascular_diseases'] ?? null;
    $reportOfDiabetes = $_POST['report_of_diabetes'] ?? null;
    $reportOfOtherDiseases = $_POST['report_of_other_diseases'] ?? null;
    $mobility = $_POST['mobility'] ?? null;
    $dietaryAndWaterIntake = $_POST['dietary_and_water_intake'] ?? null;
    $typeOfCause = $_POST['type_of_cause'] ?? null;
    $borders = $_POST['borders'] ?? null;
    $woundColor = $_POST['wound_color'] ?? null;
    $odor = $_POST['odor'] ?? null;
    $exudate = $_POST['exudate'] ?? null;
    $amountOfExudate = $_POST['amount_of_exudate'] ?? null;
    $skinAround = $_POST['skin_around'] ?? null;
    $diagnosticHypothesis = $_POST['diagnostic_hypothesis'] ?? null;
    $conduct = $_POST['conduct'] ?? null;

    $response = [];

    if (strlen($treatmentDate ?? '') === 0) {
        $response['treatment_date'] = 'A data é obrigatória.';
    } else {
        $arrTreatmentDate = explode('/', $_POST['treatment_date']);
        if (count($arrTreatmentDate) !== 3 || !checkdate($arrTreatmentDate[1], $arrTreatmentDate[0], $arrTreatmentDate[2])) {
            $response['treatment_date'] = 'A data é inválida.';
        }
    }

    if (strlen($cid ?? '') === 0) {
        $response['cid'] = 'O CID é obrigatório.';
    } elseif (strlen($cid) > 255) {
        $response['cid'] = 'O CID não pode ultrapassar 255 caracteres.';
    }

    if (!is_null($startTime)) {
        $startTimeValidate = DateTime::createFromFormat('H:i', $startTime);
        if ($startTimeValidate && $startTimeValidate->format('H:i') !== $startTime) {
            $response['start_time'] = 'A Hora início é inválida.';
        }
    }

    if (!is_null($endTime)) {
        $endTimeValidate = DateTime::createFromFormat('H:i', $endTime);
        if ($endTimeValidate && $endTimeValidate->format('H:i') !== $endTime) {
            $response['end_time'] = 'Hora término é inválida.';
        }
    }

    if (strlen($bloodPressure) > 30) {
        $response['blood_pressure'] = 'PA não pode ultrapassar 30 caracteres.';
    }

    if (strlen($oxygenationRate) > 30) {
        $response['oxygenation_rate'] = 'Sp02 não pode ultrapassar 30 caracteres.';
    }

    if (strlen($temperature) > 30) {
        $response['temperature'] = 'T não pode ultrapassar 30 caracteres.';
    }

    if (strlen($heartRate) > 30) {
        $response['heart_rate'] = 'FC não pode ultrapassar 30 caracteres.';
    }

    if (strlen($bloodGlucose) > 30) {
        $response['blood_glucose'] = 'Glicemia não pode ultrapassar 30 caracteres.';
    }

    if (strlen($diagnosticHypothesis) > 65535) {
        $response['diagnostic_hypothesis'] = 'A Hipótese diagnóstica não pode ultrapassar 65535 caracteres.';
    }

    if (strlen($conduct) > 65535) {
        $response['conduct'] = 'A Conduta não pode ultrapassar 65535 caracteres.';
    }

    if ($response) {
        return json_encode($response);
    }

    $data = [
        $treatmentDate,
        $cid,
        $startTime,
        $endTime,
        $bloodPressure,
        $oxygenationRate,
        $temperature,
        $heartRate,
        $bloodGlucose,
        $reportOfAlcoholism,
        $reportOfHypertension,
        $reportOfSmoking,
        $reportOfVascularDiseases,
        $reportOfDiabetes,
        $reportOfOtherDiseases,
        $mobility,
        $dietaryAndWaterIntake,
        $typeOfCause,
        $borders,
        $woundColor,
        $odor,
        $exudate,
        $amountOfExudate,
        $skinAround,
        $diagnosticHypothesis,
        $conduct,
        $patientId,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    $statement = $pdo->prepare("SELECT * FROM tbl_patient_anamnesis WHERE patient_id=?");
    $statement->execute([$patientId]);
    $hasOldData = $statement->rowCount();

    if ($hasOldData) {
        $statement = $pdo->prepare("UPDATE tbl_patient_anamnesis SET treatment_date=?,cid=?,
                                     start_time=?,end_time=?,blood_pressure=?,oxygenation_rate=?,temperature=?,
                                     heart_rate=?,blood_glucose=?,report_of_alcoholism=?,report_of_hypertension=?,
                                     report_of_smoking=?,report_of_vascular_diseases=?,report_of_diabetes=?,
                                     report_of_other_diseases=?,mobility=?,dietary_and_water_intake=?,type_of_cause=?,
                                     borders=?,wound_color=?,odor=?,exudate=?,amount_of_exudate=?,skin_around=?,
                                     diagnostic_hypothesis=?,conduct=?,updated_at=NOW() WHERE patient_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_anamnesis 
                                    (treatment_date,cid,start_time,end_time,blood_pressure,oxygenation_rate,
                                     temperature,heart_rate,blood_glucose,report_of_alcoholism,report_of_hypertension,
                                     report_of_smoking,report_of_vascular_diseases,report_of_diabetes,
                                     report_of_other_diseases,mobility,dietary_and_water_intake,type_of_cause,borders,
                                     wound_color,odor,exudate,amount_of_exudate,skin_around,diagnostic_hypothesis,
                                     conduct,patient_id,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Alergia salva com sucesso.']);
}

function deleteAnamnesis(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_anamnesis WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function saveAnamnesisPhoto(PDO $pdo): false|string
{
    $patientId = $_POST['patient_id'] ?? null;
    $photo = $_FILES['photo']['name'] ?? null;
    $fromMobile = $_POST['from_mobile'] ?? 0;

    $response = [];

    if (strlen($photo ?? '') > 0) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $photo = null;
        } else {
            $photo = basename($photo);
        }
    } else {
        $response['photo'] = 'A foto é obrigatória.';
    }

    if (!empty($_FILES['photo']['tmp_name']) and $photo) {
        if (@move_uploaded_file($_FILES['photo']['tmp_name'], '../assets/uploads/' . $photo) === false) {
            $response['photo'] = 'Erro ao salvar a imagem.';
        }
    }

    if ($response) {
        return (json_encode($response));
    }
    $statement = $pdo->prepare("INSERT INTO tbl_patient_anamnesis_photos 
                                    (patient_id,photo,from_mobile,created_at) 
                                    VALUES (?,?,?,NOW())");
    $statement->execute([$patientId, $photo, $fromMobile]);

    return json_encode(['status' => true, 'message' => 'Foto salva com sucesso.']);
}

function deleteAnamnesisPhoto(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;

    $statement = $pdo->prepare("SELECT photo FROM tbl_patient_anamnesis_photos WHERE id=?");
    $statement->execute([$id]);
    $result = $statement->fetch();

    $statement = $pdo->prepare("DELETE FROM tbl_patient_anamnesis_photos WHERE id=?");
    $statement->execute([$id]);

    if (is_file('assets/uploads/' . $result['photo'])) {
        unlink('assets/uploads/' . $result['photo']);
    }

    return json_encode(['status' => true]);
}


function saveConsentTerm(PDO $pdo): false|string
{
    $patientId = $_POST['patient_id'] ?? null;
    $file = $_FILES['file']['name'] ?? null;
    $fromMobile = $_POST['from_mobile'] ?? 0;

    $response = [];

    if (strlen($file ?? '') > 0) {
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif', 'pdf'])) {
            $response['file'] = 'Você deve fazer o upload de arquivos .pdf, .jpg, .jpeg, .gif ou .png.';
            $file = null;
        } else {
            $file = basename($file);
        }
    } else {
        $response['file'] = 'O arquivo é obrigatório.';
    }

    if (!empty($_FILES['file']['tmp_name']) and $file) {
        if (@move_uploaded_file($_FILES['file']['tmp_name'], '../assets/uploads/' . $file) === false) {
            $response['file'] = 'Erro ao salvar o arquivo.';
        }
    }

    if ($response) {
        return (json_encode($response));
    }
    $statement = $pdo->prepare("INSERT INTO tbl_patient_consent_terms 
                                    (patient_id,file,from_mobile,created_at) 
                                    VALUES (?,?,?,NOW())");
    $statement->execute([$patientId, $file, $fromMobile]);

    return json_encode(['status' => true, 'message' => 'Termo de consentimento salvo com sucesso.']);
}

function deleteConsentTerm(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;

    $statement = $pdo->prepare("SELECT file FROM tbl_patient_consent_terms WHERE id=?");
    $statement->execute([$id]);
    $result = $statement->fetch();

    $statement = $pdo->prepare("DELETE FROM tbl_patient_consent_terms WHERE id=?");
    $statement->execute([$id]);

    if (is_file('assets/uploads/' . $result['file'])) {
        unlink('assets/uploads/' . $result['file']);
    }

    return json_encode(['status' => true]);
}


function editTreatment(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_treatments WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    $result['treatment_date'] = date('d/m/Y', strtotime($result['treatment_date']));
    return json_encode($result);
}

function saveTreatment(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $patientId = $_POST['patient_id'] ?? null;
    $treatmentDate = strlen($_POST['treatment_date'] ?? '') ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['treatment_date']))) : null;
    $startTime = $_POST['start_time'] ?? null;
    $endTime = $_POST['end_time'] ?? null;
    $bloodPressure = $_POST['blood_pressure'] ?? null;
    $oxygenationRate = $_POST['oxygenation_rate'] ?? null;
    $temperature = $_POST['temperature'] ?? null;
    $heartRate = $_POST['heart_rate'] ?? null;
    $bloodGlucose = $_POST['blood_glucose'] ?? null;
    $activitiesCarriedOut = $_POST['activities_carried_out'] ?? null;

    $response = [];

    if (strlen($treatmentDate ?? '') === 0) {
        $response['treatment_date'] = 'A data é obrigatória.';
    } else {
        $arrTreatmentDate = explode('/', $_POST['treatment_date']);
        if (count($arrTreatmentDate) !== 3 || !checkdate($arrTreatmentDate[1], $arrTreatmentDate[0], $arrTreatmentDate[2])) {
            $response['treatment_date'] = 'A data é inválida.';
        }
    }

    if (!is_null($startTime)) {
        $startTimeValidate = DateTime::createFromFormat('H:i', $startTime);
        if ($startTimeValidate && $startTimeValidate->format('H:i') !== $startTime) {
            $response['start_time'] = 'A Hora início é inválida.';
        }
    }

    if (!is_null($endTime)) {
        $endTimeValidate = DateTime::createFromFormat('H:i', $endTime);
        if ($endTimeValidate && $endTimeValidate->format('H:i') !== $endTime) {
            $response['end_time'] = 'Hora término é inválida.';
        }
    }

    if (strlen($bloodPressure) > 30) {
        $response['blood_pressure'] = 'PA não pode ultrapassar 30 caracteres.';
    }

    if (strlen($oxygenationRate) > 30) {
        $response['oxygenation_rate'] = 'Sp02 não pode ultrapassar 30 caracteres.';
    }

    if (strlen($temperature) > 30) {
        $response['temperature'] = 'T não pode ultrapassar 30 caracteres.';
    }

    if (strlen($heartRate) > 30) {
        $response['heart_rate'] = 'FC não pode ultrapassar 30 caracteres.';
    }

    if (strlen($bloodGlucose) > 30) {
        $response['blood_glucose'] = 'Glicemia não pode ultrapassar 30 caracteres.';
    }

    if (strlen($activitiesCarriedOut ?? '') === 0) {
        $response['description'] = 'A atividade realizada é obrigatória.';
    } elseif (strlen($activitiesCarriedOut) > 65535) {
        $response['description'] = 'A atividade realizada não pode ultrapassar 65535 caracteres.';
    }

    if ($response) {
        return json_encode($response);
    }

    $data = [
        $patientId,
        $treatmentDate,
        $startTime,
        $endTime,
        $bloodPressure,
        $oxygenationRate,
        $temperature,
        $heartRate,
        $bloodGlucose,
        $activitiesCarriedOut,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_treatments 
                                    (patient_id,treatment_date,start_time,end_time,blood_pressure,oxygenation_rate,
                                     temperature,heart_rate,blood_glucose,activities_carried_out,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,?,?,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_treatments SET patient_id=?,treatment_date=?,start_time=?,
                                 end_time=?,blood_pressure=?,oxygenation_rate=?,temperature=?,heart_rate=?,
                                 blood_glucose=?,activities_carried_out=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Tratamento salvo com sucesso.']);
}

function deleteTreatment(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_treatments WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function getTreatmentPhotos(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_treatment_photos WHERE treatment_id=?");
    $statement->execute([$_GET['treatment_id'] ?? null]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $treatmentPhotos = [];
    foreach ($result as $row) {
        $treatmentPhotos[] = [
            $row['photo'],
            '<button onclick="show_treatment_photo(\'' . $row['photo'] . '\')" class="btn btn-primary btn-sm table_btn" title="Ver foto"><i class="fa fa-search-plus"></i></button>
             <button onclick="delete_treatment_photo(' . $row['id'] . ', \'' . $row['photo'] . '\')" class="btn btn-danger btn-sm table_btn" title="Excluir foto"><i class="fa fa-trash"></i></button>'
        ];
    }
    return json_encode(['newDataSet' => $treatmentPhotos]);
}


function saveTreatmentPhoto(PDO $pdo): false|string
{
    $treatmentId = $_POST['treatment_id'] ?? null;
    $photo = $_FILES['photo']['name'] ?? null;
    $fromMobile = $_POST['from_mobile'] ?? 0;

    $response = [];

    if (strlen($photo ?? '') > 0) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $photo = null;
        } else {
            $photo = basename($photo);
        }
    } else {
        $response['photo'] = 'A foto é obrigatória.';
    }

    if (!empty($_FILES['photo']['tmp_name']) and $photo) {
        if (@move_uploaded_file($_FILES['photo']['tmp_name'], '../assets/uploads/' . $photo) === false) {
            $response['photo'] = 'Erro ao salvar a imagem.';
        }
    }

    if ($response) {
        return (json_encode($response));
    }
    $statement = $pdo->prepare("INSERT INTO tbl_patient_treatment_photos 
                                    (treatment_id,photo,from_mobile,created_at) 
                                    VALUES (?,?,?,NOW())");
    $statement->execute([$treatmentId, $photo, $fromMobile]);

    return json_encode(['status' => true, 'message' => 'Foto salva com sucesso.']);
}

function deleteTreatmentPhoto(PDO $pdo): false|string
{
    $id = $_POST['id'] ?? null;

    $statement = $pdo->prepare("SELECT photo FROM tbl_patient_treatment_photos WHERE id=?");
    $statement->execute([$id]);
    $result = $statement->fetch();

    $statement = $pdo->prepare("DELETE FROM tbl_patient_treatment_photos WHERE id=?");
    $statement->execute([$id]);

    if (is_file('assets/uploads/' . $result['photo'])) {
        unlink('assets/uploads/' . $result['photo']);
    }

    return json_encode(['status' => true]);
}