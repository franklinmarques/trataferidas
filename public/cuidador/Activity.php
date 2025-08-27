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
    case 'checkOccurrence':
        echo checkOccurrence($pdo);
        break;
    case 'saveOccurrence':
        echo saveOccurrence($pdo);
        break;
    case 'loadActivities':
        echo loadActivities($pdo);
        break;
    case 'editAgenda':
        echo editAgenda($pdo);
        break;
    case 'saveAgenda':
        echo saveAgenda($pdo);
        break;
    case 'saveAgenda2':
        echo saveAgenda2($pdo);
        break;
    case 'showUsefulPhones':
        echo showUsefulPhones($pdo);
        break;
    case 'showMedicine':
        echo showMedicine($pdo);
        break;
    case 'listMedicines':
        echo listMedicines($pdo);
        break;
    case 'showFood':
        echo showFood($pdo);
        break;
    case 'showMedicalDiet':
        echo showMedicalDiet($pdo);
        break;
    case 'listMedicalDiets':
        echo listMedicalDiets($pdo);
        break;
    case 'showSpecialCare':
        echo showSpecialCare($pdo);
        break;
    case 'editActivity':
        echo editActivity($pdo);
        break;
    case 'saveActivity':
        echo saveActivity($pdo);
        break;
    case 'deleteActivity':
        echo deleteActivity($pdo);
        break;
    default:
        die;
}

function checkOccurrence($pdo): false|string
{
    $statement = $pdo->prepare("SELECT id, occurrence, occurrence_details FROM tbl_patient_activities WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}


function saveOccurrence($pdo): false|string
{
    $id = $_POST['id'] ?? '';
    if (empty($_POST['has_occurrence'])) {
        $occurrence = 'Nenhuma';
        $occurrenceDetails = '';
    } else {
        $occurrence = $_POST['occurrence'] ?? '';
        $occurrenceDetails = $_POST['occurrence_details'] ?? '';
    }
    $data = [
        $occurrence,
        $occurrenceDetails,
        $id,
    ];
    $data = array_map(function ($value) {
        return strlen($value) == 0 ? null : $value;
    }, $data);

    $statement = $pdo->prepare("UPDATE tbl_patient_activities SET occurrence=?,occurrence_details=?,updated_at=NOW() WHERE id=?");
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Ocorrência salva com sucesso.']);
}


function loadActivities($pdo): false|string
{
    $statement = $pdo->prepare("SELECT id, patient_id, service_date FROM tbl_patient_service_dates WHERE id=?");
    $statement->execute([$_POST['service_date_id'] ?? '']);
    $serviceDate = $statement->fetch(PDO::FETCH_ASSOC);

    $weekdays = [
        'Domingo',
        'Segunda-feira',
        'Terça-feira',
        'Quarta-feira',
        'Quinta-feira',
        'Sexta-feira',
        'Sábado',
    ];
    if ($serviceDate) {
        $weekName = $weekdays[date('w', strtotime($serviceDate['service_date']))] ?? null;
    } else {
        $weekName = $weekdays[date('w', $_POST['service_timestamp'])] ?? null;
    }

    $statement = $pdo->prepare("SELECT default_activity, activities, time, details
                                    FROM tbl_patient_work_plans
                                    WHERE patient_id=? AND weekday=?");
    $statement->execute([$serviceDate['patient_id'] ?? $_POST['patient_id'], $weekName]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    if (empty($result)) {
        return json_encode(['status' => false, 'message' => 'Não há atividades a serem carregadas.']);
    }

    if (empty($serviceDate)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_service_dates 
                                    (patient_id,service_date,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
        $statement->execute([$_POST['patient_id'], date('Y-m-d', $_POST['service_timestamp'])]);
        $serviceDateId = $pdo->lastInsertId();

        $statement = $pdo->prepare("SELECT id, patient_id, service_date FROM tbl_patient_service_dates WHERE id=?");
        $statement->execute([$serviceDateId]);
        $serviceDate = $statement->fetch(PDO::FETCH_ASSOC);
    }

    $status = 0;
    foreach ($result as $row) {
        $statement = $pdo->prepare("SELECT * FROM tbl_patient_activities
                                    WHERE service_date_id=? AND (description=? OR time=?)");
        $statement->execute([$serviceDate['id'], $row['activities'], $row['time']]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            continue;
        }
        $status = 1;
        $statement = $pdo->prepare("INSERT INTO tbl_patient_activities 
                                    (service_date_id,time,description,details,created_at,updated_at) 
                                    VALUES (?,?,?,?,NOW(),NOW())");
        $statement->execute([$serviceDate['id'], $row['time'], $row['default_activity'] ?: $row['activities'], $row['details']]);
    }
    if (empty($status)) {
        return json_encode(['status' => false, 'message' => 'As atividades já foram carregadas.']);
    }
    return json_encode(['status' => true, 'message' => 'Novas atividades carregadas com sucesso.']);
}

function editAgenda($pdo): false|string
{
    $statement = $pdo->prepare("SELECT service_date FROM tbl_patients WHERE id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveAgenda($pdo): false|string
{
    $patientId = $_POST['patient_id'] ?? null;
    $serviceDate = $_POST['service_date'] ?? null;

    $response = [];

    if (strlen($serviceDate) > 100) {
        $response['service_date'] = 'A data deve conter até 100 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $statement = $pdo->prepare("SELECT id FROM tbl_patient_service_dates WHERE patient_id=? AND service_date=?");
    $statement->execute([$patientId, $serviceDate]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    $id = $result['id'] ?? null;

    $data = [
        $patientId,
        $serviceDate,
    ];

    $statement = $pdo->prepare("UPDATE tbl_patients SET service_date=?,updated_at=NOW() WHERE id=?");
    $statement->execute([$serviceDate, $patientId]);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_service_dates 
                                    (patient_id,service_date,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
        $statement->execute($data);
        $id = $pdo->lastInsertId();
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_service_dates SET patient_id=?,service_date=?,updated_at=NOW() WHERE id=?");
        $statement->execute($data);
    }

    if (($_POST['import_work_plans'] ?? null) == '1') {
        $weekdays = [
            'Domingo',
            'Segunda-feira',
            'Terça-feira',
            'Quarta-feira',
            'Quinta-feira',
            'Sexta-feira',
            'Sábado',
        ];
        $weekday = $weekdays[date('w', strtotime($serviceDate))] ?? null;
        $statement = $pdo->prepare("SELECT activities, time, details
                                    FROM tbl_patient_work_plans
                                    WHERE patient_id=? AND weekday=?");
        $statement->execute([$patientId, $weekday]);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            $statement = $pdo->prepare("INSERT INTO tbl_patient_activities 
                                    (service_date_id,description,time,occurrence,occurrence_details,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,NOW(),NOW())");
            $statement->execute([$id, $row['activities'], $row['time'], 0, $row['details']]);
        }
    }

    return json_encode(['status' => true, 'message' => 'Agenda salva com sucesso.']);
}

function saveAgenda2($pdo): false|string
{
    $patientId = $_POST['patient_id'] ?? null;
    $serviceDate = $_POST['service_date'] ?? null;

    $response = [];

    if (strlen($serviceDate) == 0) {
        $response['service_date'] = 'A data é obrigatória.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $statement = $pdo->prepare("UPDATE tbl_patients SET service_date=?,updated_at=NOW() WHERE id=?");
    $statement->execute([$serviceDate, $patientId]);


    $statement = $pdo->prepare("SELECT id, patient_id, service_date FROM tbl_patient_service_dates WHERE patient_id=? AND service_date=?");
    $statement->execute([$patientId, $serviceDate]);
    $serviceDates = $statement->fetch(PDO::FETCH_ASSOC);

    $weekdays = [
        'Domingo',
        'Segunda-feira',
        'Terça-feira',
        'Quarta-feira',
        'Quinta-feira',
        'Sexta-feira',
        'Sábado',
    ];
    $weekName = $weekdays[date('w', strtotime($serviceDate))] ?? null;

    $statement = $pdo->prepare("SELECT default_activity, activities, time, details
                                    FROM tbl_patient_work_plans
                                    WHERE patient_id=? AND weekday=?");
    $statement->execute([$patientId, $weekName]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    if (empty($serviceDates)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_service_dates 
                                    (patient_id,service_date,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
        $statement->execute([$patientId, $serviceDate]);
        $serviceDateId = $pdo->lastInsertId();

        $statement = $pdo->prepare("SELECT id, patient_id, service_date FROM tbl_patient_service_dates WHERE id=?");
        $statement->execute([$serviceDateId]);
        $serviceDates = $statement->fetch(PDO::FETCH_ASSOC);
    }

    foreach ($result as $row) {
        $statement = $pdo->prepare("SELECT * FROM tbl_patient_activities
                                    WHERE service_date_id=? AND (description=? OR time=?)");
        $statement->execute([$serviceDates['id'], $row['activities'], $row['time']]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            continue;
        }
        $statement = $pdo->prepare("INSERT INTO tbl_patient_activities 
                                    (service_date_id,time,description,details,created_at,updated_at) 
                                    VALUES (?,?,?,?,NOW(),NOW())");
        $statement->execute([$serviceDates['id'], $row['time'], $row['default_activity'] ?: $row['activities'], $row['details']]);
    }

    return json_encode(['status' => true, 'message' => 'Agenda carregada com sucesso.']);
}

function showUsefulPhones($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_useful_phones WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function showMedicine($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_medicines WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function listMedicines($pdo): false|string
{
    $statement = $pdo->prepare("SELECT a.* FROM tbl_patient_medicines a 
                                   INNER JOIN tbl_patients b ON b.id = a.patient_id 
                                   WHERE b.id = ? AND b.user_id = ? AND (a.weekday = ? OR a.weekday IS NULL OR CHAR_LENGTH('{$_POST['weekday']}') = 0)");
    $statement->execute([$_POST['patient_id'], $_SESSION['user']['id'], $_POST['weekday']]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $data = [];
    foreach ($result as $row) {
        $data[] = [
            $row['name'],
            $row['dosage'],
            $row['time'],
            $row['weekday'],
            '<button onclick="edit_medicine(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-primary btn-sm" title="Editar medicamento"><i class="fa fa-pencil"></i></button>
             <button onclick="delete_medicine(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-danger btn-sm" title="Excluir medicamento"><i class="fa fa-trash"></i></button>'
        ];
    }
    return json_encode([
        'draw' => $_POST['draw'],
        'recordsTotal' => count($data),
        'recordsFiltered' => count($data),
        'data' => $data,
    ]);
}

function showFood($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_foods WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function showMedicalDiet($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_medical_diets WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function listMedicalDiets($pdo): false|string
{
    $statement = $pdo->prepare("SELECT a.* FROM tbl_patient_medical_diets a 
                                   INNER JOIN tbl_patients b ON b.id = a.patient_id 
                                   WHERE b.id = ? AND b.user_id = ? AND (a.name=? OR CHAR_LENGTH('{$_POST['name']}') = 0) AND
                                          (a.weekday = ? OR a.weekday IS NULL OR CHAR_LENGTH('{$_POST['weekday']}') = 0)");
    $statement->execute([$_POST['patient_id'], $_SESSION['user']['id'], $_POST['name'], $_POST['weekday']]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $data = [];
    foreach ($result as $row) {
        $data[] = [
            $row['name'],
            $row['weekday'],
            $row['specifications'],
            '<button onclick="edit_medical_diet(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-primary btn-sm" title="Editar dieta médica"><i class="fa fa-pencil"></i></button>
             <button onclick="delete_medical_diet(' . $row['id'] . ', \'' . $row['name'] . '\')" class="btn btn-danger btn-sm" title="Excluir dieta médica"><i class="fa fa-trash"></i></button>'
        ];
    }
    return json_encode([
        'draw' => $_POST['draw'],
        'recordsTotal' => count($data),
        'recordsFiltered' => count($data),
        'data' => $data,
    ]);
}

function showSpecialCare($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_special_care WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function editActivity($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_activities WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveActivity($pdo): false|string
{
    $id = $_POST['id'] ?? '';
    $serviceDateId = $_POST['service_date_id'] ?? '';
    $serviceDate = $_POST['service_date'] ?? '';
    $description = $_POST['description'] ?? '';
    $details = $_POST['details'] ?? '';
    $time = $_POST['time'] ?? '';
    $occurrence = $_POST['occurrence'] ?? '';
    $occurrenceDetails = $_POST['occurrence_details'] ?? '';

    $response = [];

    if (strlen($time) > 100) {
        $response['time'] = 'A hora deve conter até 100 caracteres.';
    }
    if (strlen($description) == 0) {
        $response['activities'] = 'A atividade é obrigatória.';
    } elseif (strlen($description) > 65535) {
        $response['activities'] = 'A atividade deve conter até 65535 caracteres.';
    }
    if (empty($patientId = $_POST['patient_id'] ?? null)) {
        $response['patient_id'] = 'O acompanhado é obrigatório.';
    }
    if ($response) {
        return (json_encode($response));
    }

    if (empty($serviceDateId)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_service_dates 
                                    (patient_id,service_date,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
        $statement->execute([$patientId, $serviceDate]);
        $serviceDateId = $pdo->lastInsertId();
    }

    $data = [
        $serviceDateId,
        $time,
        $description,
        $details,
        $occurrence,
        $occurrenceDetails
    ];
    $data = array_map(function ($value) {
        return strlen($value) == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_activities 
                                    (service_date_id,time,description,details,occurrence,occurrence_details,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_activities SET service_date_id=?,time=?,description=?,details=?,occurrence=?,occurrence_details=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Atividade salva com sucesso.']);
}

function deleteActivity($pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_activities WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}
