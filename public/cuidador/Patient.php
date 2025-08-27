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
        echo savePatient($pdo);
        break;
    case 'deletePatient':
        echo deletePatient($pdo);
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
    default:
        die;
}


function savePatient($pdo): false|string
{
    $userId = $_SESSION['user']['id'];
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? null;
    $age = $_POST['age'] ?? null;
    $genre = $_POST['genre'] ?? null;
    $street = $_POST['street'] ?? null;
    $number = $_POST['number'] ?? null;
    $neighborhood = $_POST['neighborhood'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $zipCode = $_POST['zip_code'] ?? null;
    $phone = $_POST['phone'] ?? null;

    $response = [];

    if (strlen($name) == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }


    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $userId,
        $name,
        $age,
        $genre,
        $street,
        $number,
        $neighborhood,
        $cityId,
        $stateId,
        $zipCode,
        $phone,
    ];
    $data = array_map(function ($value) {
        return strlen($value) == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patients 
                                    (user_id,name,age,genre,street,number,neighborhood,
                                     city_id,state_id,zip_code,phone,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())");
        $statement->execute($data);
        $id = $pdo->lastInsertId();
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patients SET user_id=?,name=?,age=?,genre=?,
                                    street=?,number=?,neighborhood=?,city_id=?,state_id=?,
                                    zip_code=?,phone=?,updated_at=NOW() WHERE id=?");
        $statement->execute($data);
    }

    return json_encode(['status' => true, 'id' => $id]);
}

function deletePatient(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patients WHERE id=?");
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
        return strlen($value) == 0 ? null : $value;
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
        return strlen($value) == 0 ? null : $value;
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
        return strlen($value) == 0 ? null : $value;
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
        return strlen($value) == 0 ? null : $value;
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
        return strlen($value) == 0 ? null : $value;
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
        return strlen($value) == 0 ? null : $value;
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
        return strlen($value) == 0 ? null : $value;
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
        return strlen($value) == 0 ? null : $value;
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
