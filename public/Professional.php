<?php

/**
 * @var PDO $pdo
 */

use App\Services\Container;
use PHPMailer\PHPMailer\PHPMailer;

ob_start();
include('../bootstrap.php');
//include('admin/inc/config.php');
//include('admin/inc/CSRF_Protect.php');
//CSRF_Protect::setSession();

$container = new Container();
$pdo = $container->get('pdo');
$csrf = $container->get('csrf');
$csrf::setSession();

$function = str_replace('/', '', $_SERVER['PATH_INFO']);

switch ($function) {
    case 'filterCourseSpecialization':
        echo filterCourseSpecialization($pdo);
        break;
    case 'prepareCourseInformationRequest':
        echo prepareCourseInformationRequest($pdo);
        break;
    case 'savePhotoVideo':
        echo savePhotoVideo($pdo);
        break;
    case 'saveCourseInformationRequest':
        echo saveCourseInformationRequest($pdo);
        break;
    case 'saveProfessionalServices':
        echo saveProfessionalServices($pdo);
        break;
    case 'editProfessionalServiceProvided':
        echo editProfessionalServiceProvided($pdo);
        break;
    case 'saveProfessionalServiceProvided':
        echo saveProfessionalServiceProvided($pdo);
        break;
    case 'deleteProfessionalServiceProvided':
        echo deleteProfessionalServiceProvided($pdo);
        break;
    case 'editProfessionalCourse':
        echo editProfessionalCourse($pdo);
        break;
    case 'saveProfessionalCourse':
        echo saveProfessionalCourse($pdo);
        break;
    case 'deleteProfessionalCourse':
        echo deleteProfessionalCourse($pdo);
        break;
    case 'editProfessionalExperience':
        echo editProfessionalExperience($pdo);
        break;
    case 'saveProfessionalExperience':
        echo saveProfessionalExperience($pdo);
        break;
    case 'deleteProfessionalExperience':
        echo deleteProfessionalExperience($pdo);
        break;
    case 'saveProfessionalSpecialties':
        echo saveProfessionalSpecialties($pdo);
        break;
    case 'editProfessionalPreference':
        echo editProfessionalPreference($pdo);
        break;
    case 'saveProfessionalPreference':
        echo saveProfessionalPreference($pdo);
        break;
    case 'deleteProfessionalPreference':
        echo deleteProfessionalPreference($pdo);
        break;
    case 'editProfessionalRestriction':
        echo editProfessionalRestriction($pdo);
        break;
    case 'saveProfessionalRestriction':
        echo saveProfessionalRestriction($pdo);
        break;
    case 'deleteProfessionalRestriction':
        echo deleteProfessionalRestriction($pdo);
        break;
    case 'getAvailableProfessional':
        echo getAvailableProfessional($pdo);
        break;
    case 'getAvailableProducts':
        echo getAvailableProducts($pdo);
        break;
    case 'sendEmailToProfessional':
        echo sendEmailToProfessional($pdo);
        break;
    case 'sendEmailToSupplier':
        echo sendEmailToSupplier($pdo);
        break;
    case 'hirePlan':
        echo hirePlan($pdo);
        break;
    case 'activatePlan':
        echo activatePlan($pdo);
        break;
    default:
        die('A função "' . $function . '" não foi encontrada.');
}


//==========================================================================


function filterCourseSpecialization($pdo)
{
    $statement = $pdo->prepare("SELECT a.name FROM tbl_courses_specializations a
                                INNER JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id
                                WHERE b.name=? ORDER BY a.name");
    $statement->execute([$_POST['knowledge_area_id'] ?? null]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    $html = '<option value="" selected="">Selecione o curso/especialização</option>';
    foreach ($rows as $row) {
        $html .= '<option value="' . $row['name'] . '">' . $row['name'] . '</option>';
    }

    $data = ['specializations' => $html];

    return json_encode($data);
}


//==========================================================================


function prepareCourseInformationRequest($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_courses WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }
    $user = $_SESSION['user'] ?? null;
    if (empty($user)) {
        exit(json_encode(['erro' => 'Usuário não logado.']));
    }
    $data['course_id'] = $data['id'];
    unset($data['id']);
    $data['name'] = $user['name'];
    $data['email'] = $user['email'];
    $data['phone'] = $user['phone'];
    $data['zip_code'] = $user['zip_code'];

    return json_encode($data);
}


//==========================================================================


function saveCourseInformationRequest($pdo)
{
    $userId = $_SESSION['user']['id'] ?? null;
    $courseId = $_POST['course_id'] ?? null;
    $name = $_POST['name'] ?? null;
    $lastName = $_POST['last_name'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $email = $_POST['email'] ?? null;
    $zipCode = $_POST['zip_code'] ?? null;
    $contactType = $_POST['contact_type'] ?? null;

    $response = [];

    if (strlen($name) == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }

    if (strlen($lastName) == 0) {
        $response['last_name'] = 'O sobrenome é obrigatório.';
    } elseif (strlen($lastName) > 255) {
        $response['last_name'] = 'O sobrenome deve conter até 255 caracteres.';
    }

    if (strlen($phone) > 50) {
        $response['phone'] = 'O campo telefone deve conter até 50 caracteres.';
    }

    if (strlen($email) == 0) {
        $response['email'] = 'O e-mail é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['email'] = 'O e-mail é inválido.';
    } elseif (strlen($email) > 255) {
        $response['email'] = 'O e-mail não pode ultrapassar 255 caracteres.';
    }

    if (strlen($zipCode) > 0) {
        $zipCode = preg_replace("/[^0-9\-]/", "", $zipCode);
        if (!preg_match('/^\d{5}-\d{3}$/', $zipCode)) {
            $response['zip_code'] = 'O CEP deve conter um formato válido.';
        }
    } else {
        $response['zip_code'] = 'O CEP é obrigatório.';
    }

    if ($response) {
        return (json_encode($response));
    }

    if (strlen($contactType) == 0) {
        $contactType = null;
    }

    $data = [
        $userId,
        $courseId,
        $name,
        $lastName,
        $phone,
        $email,
        $zipCode,
        $contactType
    ];

    $statement = $pdo->prepare("INSERT INTO tbl_courses_potential_customers (user_id, course_id, name, last_name, phone, email, zip_code, contact_type, request_date) VALUES (?,?,?,?,?,?,?,?,NOW())");
    $statement->execute($data);

    sendEmail($pdo, $courseId);

    return json_encode(['status' => true]);
}


function sendEmail($pdo, $courseId)
{
    $statement = $pdo->prepare("SELECT b.email FROM tbl_courses a INNER JOIN tbl_user b ON b.id = a.company_id WHERE a.id=?");
    $statement->execute([$courseId]);
    $company = $statement->fetch(PDO::FETCH_ASSOC);

    $to = $company['email'];
    $subject = 'the subject';
    $message = file_get_contents('template_email');
    $headers = 'From: webmaster@example.com' . "\r\n" .
        'Reply-To: webmaster@example.com' . "\r\n" .
        'X-Mailer: PHP/' . phpversion();


    mail($to, $subject, $message, $headers);
}


function savePhotoVideo($pdo)
{
    $photo = $_FILES['photo']['name'] ?? null;
    $video = $_FILES['video']['name'] ?? null;

    $response = [];
    $id = $_SESSION['user']['id'] ?? null;
    if (is_null($id)) {
        die;
    }

    if (strlen($photo) > 0) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $photo = null;
        } else {
            $photo = basename($photo, '.' . $ext);
        }
    } else {
        $statement = $pdo->prepare("SELECT photo FROM tbl_user WHERE id=?");
        $statement->execute([$id]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $photo = $result['photo'] ?? null;
    }

    if (!empty($_FILES['photo']['tmp_name']) and $photo) {
        if (@move_uploaded_file($_FILES['photo']['tmp_name'], 'assets/uploads/' . $photo) === false) {
            $response['photo'] = 'Erro ao salvar a imagem.';
        }
    }

    if (strlen($video) > 0) {
        $ext = pathinfo($video, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['mp4', 'avi', 'mpeg', 'mpg', 'mov', 'wmv', 'flv', 'ogg'])) {
            $response['video'] = 'Você deve fazer o upload de arquivos mp4, avi, mpeg, mpg,mov, wmv, flv, ogg.';
            $video = null;
        } else {
            $video = basename($video, '.' . $ext);
        }
    } else {
        $statement = $pdo->prepare("SELECT video FROM tbl_user WHERE id=?");
        $statement->execute([$id]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $video = $result['video'] ?? null;
    }

    if (!empty($_FILES['video']['tmp_name']) and $video) {
        if (@move_uploaded_file($_FILES['video']['tmp_name'], 'assets/uploads/' . $video) === false) {
            $response['video'] = 'Erro ao salvar o vídeo.';
        }
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $photo,
        $video,
        $id
    ];

    $statement = $pdo->prepare("UPDATE tbl_user SET photo=?, video=?, updated_at=NOW() WHERE id=?");
    $statement->execute($data);

    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute([$id]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    $_SESSION['user'] = $user;

    return json_encode(['status' => true]);
}


function saveProfessionalServices($pdo)
{
    if (is_null($userId = $_SESSION['user']['id'] ?? null)) {
        return json_encode(['status' => false]);
    }
    $services = $_POST['service'] ?? [];

    $serviceStr = implode(',', array_pad([], count($services), '?'));
    $result = $services;
    array_unshift($result, $userId);

    $response = [];

    try {
        $pdo->beginTransaction();

        if (count($services) > 0) {
            $statement1 = $pdo->prepare("DELETE FROM tbl_professional_services 
                                         WHERE user_id=? AND 
                                               service_id NOT IN ($serviceStr)");
            $statement1->execute($result);

        } else {
            $statement1 = $pdo->prepare("DELETE FROM tbl_professional_services 
                                         WHERE user_id=?");
            $statement1->execute([$userId]);

        }
        if (count($services) > 0) {
            $statement2 = $pdo->prepare("SELECT service_id 
                                         FROM tbl_professional_services
                                         WHERE user_id = ? AND 
                                               service_id IN ($serviceStr)");
            $statement2->execute($result);
            $oldServicesResult = $statement2->fetchAll(PDO::FETCH_ASSOC);

            $oldServices = array_column($oldServicesResult, 'service_id');
        } else {
            $oldServices = [];
        }

        $services = array_diff($services, $oldServices);

        foreach ($services as $service) {
            $statement3 = $pdo->prepare("INSERT INTO tbl_professional_services 
                                                 (user_id, service_id, created_at) VALUES (?,?,NOW())");
            $statement3->execute([$userId, $service]);
        }

        $pdo->commit();

    } catch (PDOException  $e) {
        $response['user_id'] = $e->getMessage();
        return (json_encode($response));
    }

    return json_encode(['status' => true]);
}


function editProfessionalServiceProvided($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_professional_services_provided WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    return json_encode($data);
}


function saveProfessionalServiceProvided($pdo)
{
    $id = $_POST['id'];
    $userId = $_SESSION['user']['id'] ?? null;
    $description = $_POST['description'] ?? null;

    $response = [];

    if (strlen($description) == 0) {
        $response['description'] = 'O serviço é obrigatório.';
    } elseif (strlen($description) > 65535) {
        $response['description'] = 'O serviço deve conter até 65535 caracteres.';
    }
    if (strlen($userId) == 0) {
        $response['user_id'] = 'Profissional não encontrado.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $description,
        $userId,
    ];

    if ($id) {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_professional_services_provided SET description=? WHERE user_id=? AND id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_professional_services_provided (description, user_id) VALUES (?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


function deleteProfessionalServiceProvided($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_professional_services_provided WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editProfessionalCourse($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_professional_courses WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($data);
}


function saveProfessionalCourse($pdo)
{
    $id = $_POST['id'];
    $userId = $_SESSION['user']['id'] ?? null;
    $course = $_POST['course'] ?? null;
    $year = $_POST['year'] ?? null;
    $status = $_POST['status'] ?? null;

    $response = [];

    if (strlen($course) == 0) {
        $response['course'] = 'O curso é obrigatório.';
    } elseif (strlen($course) > 255) {
        $response['course'] = 'O curso deve conter até 255 caracteres.';
    }
    if (strlen($year) == 0) {
        $year = null;
    }
    if (strlen($status) == 0) {
        $status = null;
    }
    if (strlen($userId) == 0) {
        $response['user_id'] = 'Profissional não encontrado.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $course,
        $year,
        $status,
        $userId,
    ];

    if ($id) {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_professional_courses SET course=?, year=?, status=? WHERE user_id=? AND id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_professional_courses (course, year, status, user_id) VALUES (?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


function deleteProfessionalCourse($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_professional_courses WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editProfessionalExperience($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_professional_experiences WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    return json_encode($data);
}


function saveProfessionalExperience($pdo)
{
    $id = $_POST['id'];
    $userId = $_SESSION['user']['id'] ?? null;
    $description = $_POST['description'] ?? null;
    $year = $_POST['year'] ?? null;

    $response = [];

    if (strlen($description) == 0) {
        $response['description'] = 'A experiência é obrigatória.';
    } elseif (strlen($description) > 4294967295) {
        $response['description'] = 'A experiência deve conter até 4294967295 caracteres.';
    }
    if (strlen($year) == 0) {
        $year = null;
    }
    if (strlen($userId) == 0) {
        $response['user_id'] = 'Profissional não encontrado.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $description,
        $year,
        $userId,
    ];

    if ($id) {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_professional_experiences SET description=?, year=? WHERE user_id=? AND id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_professional_experiences (description, year,user_id) VALUES (?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


function deleteProfessionalExperience($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_professional_experiences WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function saveProfessionalSpecialties($pdo): false|string
{
    $userId = $_SESSION['user']['id'] ?? null;
    $specialtyIds = $_POST['specialty_id'] ?? [];
    $response = [];
    if (strlen($userId) == 0) {
        $response['user_id'] = 'Profissional não encontrado.';
    }
    if ($response) {
        return (json_encode($response));
    }

    $statement = $pdo->prepare("SELECT * FROM tbl_specialties WHERE id IN (?)");
    $statement->execute([implode(', ', $specialtyIds ?: [0])]);
    $specialties = $statement->fetchAll(PDO::FETCH_ASSOC);
    $specialtyNames = array_column($specialties, 'description', 'id');

    $statement = $pdo->prepare("SELECT * FROM tbl_professional_experiences WHERE user_id=? AND specialty_id IS NOT NULL");
    $statement->execute([$_POST['id'] ?? null]);
    $oldData = $statement->fetchAll(PDO::FETCH_ASSOC);
    $oldSpecialtyIds = array_column($oldData, 'specialty_id');
    $newSpecialtyIds = array_diff($specialtyIds, $oldSpecialtyIds);

    $data = [];
    foreach ($newSpecialtyIds as $newSpecialtyId) {
        array_push($data, $userId, $specialtyNames[$newSpecialtyId], $newSpecialtyId);
    }
    if ($data) {
        $values = implode(', ', array_fill(0, count($newSpecialtyIds), '(?,?,?,NOW())'));
        $statement = $pdo->prepare("INSERT INTO tbl_professional_experiences (user_id, description, specialty_id, created_at) VALUES $values");
        $statement->execute($data);
    }

//    if ($oldValues = array_diff($oldSpecialtyIds, $specialtyIds)) {
//        $where = implode(',', array_fill(0, count($oldSpecialtyIds), '?'));
//        array_unshift($oldValues, $userId);
//        $statement = $pdo->prepare("DELETE FROM tbl_professional_experiences WHERE user_id=? AND specialty_id IN ($where)");
//        $statement->execute($oldValues);
//    }

    return json_encode(['status' => true]);
}

function saveProfessionalSpecialties_old($pdo): false|string
{
    $userId = $_SESSION['user']['id'] ?? null;
    $specialtyIds = $_POST['specialty_id'] ?? [];
    $response = [];
    if (strlen($userId) == 0) {
        $response['user_id'] = 'Profissional não encontrado.';
    }
    if ($response) {
        return (json_encode($response));
    }

    $statement = $pdo->prepare("SELECT * FROM tbl_professional_specialties WHERE user_id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $oldData = $statement->fetchAll(PDO::FETCH_ASSOC);
    $oldSpecialtyIds = array_column($oldData, 'specialty_id');
    $newSpecialtyIds = array_diff($specialtyIds, $oldSpecialtyIds);

    $data = [];
    foreach ($newSpecialtyIds as $newSpecialtyId) {
        array_push($data, $userId, $newSpecialtyId);
    }
    if ($data) {
        $values = implode(', ', array_fill(0, count($newSpecialtyIds), '(?,?,NOW())'));
        $statement = $pdo->prepare("INSERT INTO tbl_professional_specialties (user_id, specialty_id, created_at) VALUES $values");
        $statement->execute($data);
    }

    if ($oldValues = array_diff($oldSpecialtyIds, $specialtyIds)) {
        $where = implode(',', array_fill(0, count($oldSpecialtyIds), '?'));
        array_unshift($oldValues, $userId);
        $statement = $pdo->prepare("DELETE FROM tbl_professional_specialties WHERE user_id=? AND specialty_id IN ($where)");
        $statement->execute($oldValues);
    }

    return json_encode(['status' => true]);
}


function editProfessionalPreference($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_professional_preferences WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    return json_encode($data);
}


function saveProfessionalPreference($pdo)
{
    $id = $_POST['id'];
    $userId = $_SESSION['user']['id'] ?? null;
    $description = $_POST['description'] ?? null;

    $response = [];

    if (strlen($description) == 0) {
        $response['description'] = 'A preferência profissional é obrigatória.';
    } elseif (strlen($description) > 4294967295) {
        $response['description'] = 'A preferência profissional deve conter até 4294967295 caracteres.';
    }
    if (strlen($userId) == 0) {
        $response['user_id'] = 'Profissional não encontrado.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $description,
        $userId,
    ];

    if ($id) {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_professional_preferences SET description=?  WHERE user_id=? AND id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_professional_preferences (description, user_id) VALUES (?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


function deleteProfessionalPreference($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_professional_preferences WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function editProfessionalRestriction($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_professional_restrictions WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    return json_encode($data);
}


function saveProfessionalRestriction($pdo)
{
    $id = $_POST['id'];
    $userId = $_SESSION['user']['id'] ?? null;
    $description = $_POST['description'] ?? null;

    $response = [];

    if (strlen($description) == 0) {
        $response['description'] = 'A restrição é obrigatória.';
    } elseif (strlen($description) > 4294967295) {
        $response['description'] = 'A restrição deve conter até 4294967295 caracteres.';
    }
    if (strlen($userId) == 0) {
        $response['user_id'] = 'Profissional não encontrado.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $description,
        $userId,
    ];

    if ($id) {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_professional_restrictions SET description=?  WHERE user_id=? AND id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_professional_restrictions (description, user_id) VALUES (?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


function deleteProfessionalRestriction($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_professional_restrictions WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function getAvailableProfessional($pdo)
{
    $arrUserId = [$_GET['id'] ?? null];

    $statement = $pdo->prepare("SELECT a.id, a.name, a.photo, a.video, a.phone, a.email,
                                        a.professional_registration, a.regulatory_body, 
                                        b.state_name, c.city_name, a.neighborhood, a.zip_code
                                FROM tbl_user a
                                LEFT JOIN tbl_states b ON b.state_id = a.state_id
                                LEFT JOIN tbl_cities c ON c.city_id = a.city_id
                                WHERE a.id = ?");
    $statement->execute($arrUserId);
    $data = $statement->fetch(PDO::FETCH_ASSOC);
    if (empty($data)) {
        die('Profissional não encontrado.');
    }

    $statement = $pdo->prepare("SELECT contact_name AS name, phone, email, 
                                       working_period AS period, description_of_activities_carried_out AS description,
                                       contact_name_2 AS name_2, phone_2, email_2, 
                                       working_period_2 AS period_2, description_of_activities_carried_out_2 AS description_2
                                FROM tbl_professional_references
                                WHERE user_id = ?");
    $statement->execute($arrUserId);
    $data['references'] = $statement->fetch(PDO::FETCH_ASSOC);


    $statement = $pdo->prepare("SELECT b.name 
                                FROM tbl_professional_services a
                                INNER JOIN tbl_service b ON b.id = a.service_id
                                WHERE a.user_id = ?");
    $statement->execute($arrUserId);
    $professionalActing = $statement->fetchAll(PDO::FETCH_ASSOC);
    $data['acting'] = implode('<br>', array_column($professionalActing, 'name'));


    /*$statement = $pdo->prepare("SELECT c.name, a.created_at
                                FROM tbl_professional_services a
                                LEFT JOIN tbl_user b ON b.id = a.user_id
                                LEFT JOIN tbl_service c ON c.id = a.service_id
                                WHERE a.user_id = ?");*/
    $statement = $pdo->prepare("SELECT description
                                FROM tbl_professional_services_provided
                                WHERE user_id = ?");
    $statement->execute($arrUserId);
    $professionalSpecialties = $statement->fetchAll(PDO::FETCH_ASSOC);
    $data['specialties'] = implode('<br>', array_column($professionalSpecialties, 'description'));

    $statement = $pdo->prepare("SELECT course 
                                FROM tbl_professional_courses
                                WHERE user_id = ?");
    $statement->execute($arrUserId);
    $professionalCourses = $statement->fetchAll(PDO::FETCH_ASSOC);
    $data['courses'] = implode('<br>', array_column($professionalCourses, 'course'));

    $statement = $pdo->prepare("SELECT description 
                                FROM tbl_professional_experiences
                                WHERE user_id = ?");
    $statement->execute($arrUserId);
    $professionalExperiences = $statement->fetchAll(PDO::FETCH_ASSOC);
    $data['experiences'] = implode('<br>', array_column($professionalExperiences, 'description'));


    $statement = $pdo->prepare("SELECT description 
                                FROM tbl_professional_preferences
                                WHERE user_id = ?");
    $statement->execute($arrUserId);
    $professionalPreferences = $statement->fetchAll(PDO::FETCH_ASSOC);
    $data['preferences'] = implode('<br>', array_column($professionalPreferences, 'description'));

    $statement = $pdo->prepare("SELECT description 
                                FROM tbl_professional_restrictions
                                WHERE user_id = ?");
    $statement->execute($arrUserId);
    $professionalRestrictions = $statement->fetchAll(PDO::FETCH_ASSOC);
    $data['restrictions'] = implode('<br>', array_column($professionalRestrictions, 'description'));

    return json_encode($data);
}


function getAvailableProducts($pdo)
{
    $statement = $pdo->prepare("SELECT id AS company_id, name AS company, company_url, photo FROM tbl_user WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);
    if (empty($data)) {
        die('Fornecedor não encontrado.');
    }
    /*$statement = $pdo->prepare("SELECT a.id, a.meta_description,
                                       a.photo, a.photo2, a.photo3,
                                       b.name AS company, b.company_url, 
                                       b.address, b.address_number, b.complement, b.neighborhood, c.city_name, d.state_code,
                                       GROUP_CONCAT(DISTINCT a.name ORDER BY a.name SEPARATOR ', ') AS name
                                FROM tbl_products a
                                LEFT JOIN tbl_user b ON b.id = a.company_user_id
                                LEFT JOIN tbl_cities c ON c.city_id = b.city_id
                                LEFT JOIN tbl_states d ON d.state_id = b.state_id
                                WHERE b.id = ? GROUP BY b.id");*/
    $statement = $pdo->prepare("SELECT a.name, a.meta_description, 
                                       a.photo, a.photo2, a.photo3
                                FROM tbl_products a
                                INNER JOIN tbl_user b ON b.id = a.company_user_id
                                WHERE b.id = ?");
    $statement->execute([$_GET['id'] ?? null]);
    $data['photo'] = is_file('assets/uploads/' . $data['photo']) ? $data['photo'] : null;
    $data['products'] = $statement->fetchAll(PDO::FETCH_ASSOC);
    /*if (empty($data)) {
        die('Fornecedor não encontrado.');
    }
    $address = implode(', ', array_filter([$data['address'], $data['address_number']]));
    if ($data['complement']) {
        $address .= " ({$data['complement']})";
    }
    $data['address'] = implode(' - ', array_filter([
        $address,
        $data['neighborhood'],
        $data['city_name'],
        $data['state_code']
    ]));*/
    return json_encode($data);
}


function sendEmailToProfessional($pdo): string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare("SELECT contact_request_message, contact_request_image FROM tbl_settings WHERE id=1");
    $statement->execute();
    $settings = $statement->fetch(PDO::FETCH_ASSOC);
    if ($user['phone'] && $settings['contact_request_message']) {
        $curl = curl_init();
        $dirname = $_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/' . $settings['contact_request_image'];
        $phone = $user['phone'];

        if (is_file($dirname) or true) {
            $settings['contact_request_message'] .= "\n
                \nNome: " . $_SESSION['user']['name'] .
                "\nE-mail: " . $_SESSION['user']['email'] .
                "\nTelefone (WhatsApp): " . $_SESSION['user']['phone'];
            $filename = pathinfo($dirname, PATHINFO_BASENAME);
            $mimeType = mime_content_type($dirname);
            curl_setopt_array($curl, [
                CURLOPT_URL => $_ENV['ENVIAME_URL'] . 'whatsapp/enviar/midia',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => [
                    'instancia' => $_ENV['ENVIAME_INSTANCIA'],
                    'contato' => $phone,
                    'token' => $_ENV['ENVIAME_TOKEN'],
                    'mensagem' => $settings['contact_request_message'],
                    'midia' => new CURLFile($dirname, $mimeType, $filename),
                ],
            ]);
        } else {
            curl_setopt_array($curl, [
                CURLOPT_URL => $_ENV['ENVIAME_URL'] . 'whatsapp/enviar/texto',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'instancia' => $_ENV['ENVIAME_INSTANCIA'],
                    'token' => $_ENV['ENVIAME_TOKEN'],
                    'mensagem' => $settings['contact_request_message'],
                    'para' => $phone,
                    'delay' => '3',
                ]),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                ],
            ]);
        }

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);

        curl_close($curl);

        $message = '';
        if ($curlError) {
            $message .= 'Erro no cURL: ' . $curlError . '<br>';
        } elseif ($httpCode !== 200) {
            $message .= 'Erro na API (código HTTP ' . $httpCode . ')<br>';
        } else {
            $responseData = json_decode($response, true);
            if (!(isset($responseData['mensagem']) && $responseData['mensagem'] === 'sucesso')) {
                $message .= 'Erro ao enviar mídia: ' . ($responseData['mensagem'] ?? 'Resposta inválida da API') . '<br>';
            }
        }
        if ($message) {
            return json_encode(['status' => false, 'error' => $message]);
        }
    }

    $phpMailer = new PHPMailer(true);
    $phpMailer->Mailer = $_ENV['MAIL_MAILER'];
    $phpMailer->SMTPAuth = $_ENV['MAIL_SMTP_AUTH'] === 'true';
    $phpMailer->Host = $_ENV['MAIL_HOST'];
    $phpMailer->Port = intval($_ENV['MAIL_PORT']);
    $phpMailer->Username = $_ENV['MAIL_USERNAME'];
    $phpMailer->Password = $_ENV['MAIL_PASSWORD'];

    $phpMailer->setLanguage('br');
    $phpMailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $phpMailer->Subject = 'Solicitação de contato profissional';
    $phpMailer->isHTML();
    $phpMailer->CharSet = 'UTF-8';

    try {
        $statement = $pdo->prepare("SELECT b.id, b.name, b.phone, b.email
                     FROM tbl_professional_services a
                     LEFT JOIN tbl_user b ON b.id = a.user_id
                     WHERE b.id=?");
        $statement->execute([$_POST['id'] ?? null]);
        $professional = $statement->fetch(PDO::FETCH_ASSOC);
        $phpMailer->setFrom('contato@trataferidas.com.br', 'TrataFeridas');
        $phpMailer->msgHTML(file_get_contents('template_email_professional_contact.php'), __DIR__);
        $phpMailer->addAddress($professional['email'], $professional['name']);
        $phpMailer->addReplyTo('contato@trataferidas.com.br', 'TrataFeridas');
        $rows = [
            'professional_name' => $professional['name'],
            'contractor_name' => $_SESSION['user']['name'],
            'contractor_phone' => $_SESSION['user']['phone'],
            'contractor_email' => $_SESSION['user']['email'],
            'date' => date('d/m/Y'),
            'time' => date('H:i'),
        ];
        foreach ($rows as $k => $row) {
            $phpMailer->Body = str_replace('{{' . $k . '}}', $row ?? '', $phpMailer->Body ?? '');
        }
        $phpMailer->CharSet = 'UTF-8';
        $status = $phpMailer->send();
        $message = "Caro {$_SESSION['user']['name']}\n
Sua solicitação de contato foi enviada ao prestador de serviços, em breve o mesmo entrará em contato com você.\n
Obrigado por utilizar a TrataFeridas";
        return json_encode(['status' => $status, 'message' => $status ? $message : $phpMailer->ErrorInfo]);
    } catch (Exception $e) {
        return json_encode(['error' => $e->getMessage()]);
    }
}


function sendEmailToSupplier($pdo): string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare("SELECT contact_request_message, contact_request_image FROM tbl_settings WHERE id=1");
    $statement->execute();
    $settings = $statement->fetch(PDO::FETCH_ASSOC);
    if ($user['phone'] && $settings['contact_request_message']) {
        $curl = curl_init();
        $dirname = $_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/' . $settings['contact_request_image'];
        $phone = '55' . $user['phone'];
        if (is_file($dirname)) {
            $filename = pathinfo($dirname, PATHINFO_BASENAME);
            $mimeType = mime_content_type($dirname);
            $settings['contact_request_message'] .= "\n
                \nNome: " . $_SESSION['user']['name'] .
                "\nE-mail: " . $_SESSION['user']['email'] .
                "\nTelefone (WhatsApp): " . $_SESSION['user']['phone'];
            curl_setopt_array($curl, [
                CURLOPT_URL => $_ENV['ENVIAME_URL'] . 'whatsapp/enviar/midia',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => [
                    'instancia' => $_ENV['ENVIAME_INSTANCIA'],
                    'contato' => $phone,
                    'token' => $_ENV['ENVIAME_TOKEN'],
                    'mensagem' => $settings['contact_request_message'],
                    'midia' => new CURLFile($dirname, $mimeType, $filename),
                ],
            ]);
        } else {
            curl_setopt_array($curl, [
                CURLOPT_URL => $_ENV['ENVIAME_URL'] . 'whatsapp/enviar/texto',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'instancia' => $_ENV['ENVIAME_INSTANCIA'],
                    'token' => $_ENV['ENVIAME_TOKEN'],
                    'mensagem' => $settings['contact_request_message'],
                    'para' => $phone,
                    'delay' => '3',
                ]),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                ],
            ]);
        }

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);

        curl_close($curl);

        $message = '';
        if ($curlError) {
            $message .= 'Erro no cURL: ' . $curlError . '<br>';
        } elseif ($httpCode !== 200) {
            $message .= 'Erro na API (código HTTP ' . $httpCode . ')<br>';
        } else {
            $responseData = json_decode($response, true);
            if (!(isset($responseData['mensagem']) && $responseData['mensagem'] === 'sucesso')) {
                $message .= 'Erro ao enviar mídia: ' . ($responseData['mensagem'] ?? 'Resposta inválida da API') . '<br>';
            }
        }
        if ($message) {
            return json_encode(['status' => false, 'error' => $message]);
        }
    }

    // Looking to send emails in production? Check out our Email API/SMTP product!
    $phpMailer = new PHPMailer(true);
    $phpMailer->Mailer = $_ENV['MAIL_MAILER'];
    $phpMailer->SMTPAuth = $_ENV['MAIL_SMTP_AUTH'] === 'true';
    $phpMailer->Host = $_ENV['MAIL_HOST'];
    $phpMailer->Port = intval($_ENV['MAIL_PORT']);
    $phpMailer->Username = $_ENV['MAIL_USERNAME'];
    $phpMailer->Password = $_ENV['MAIL_PASSWORD'];

    $phpMailer->setLanguage('br');
    $phpMailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $phpMailer->Subject = 'Solicitação de compra e venda';
    $phpMailer->isHTML();
    $phpMailer->CharSet = 'UTF-8';

    try {
        $phpMailer->setFrom('contato@trataferidas.com.br', 'TrataFeridas');
        $phpMailer->msgHTML(file_get_contents('template_email_supplier_contact.php'), __DIR__);
        $phpMailer->addAddress($user['email'], $user['name']);
        $phpMailer->addReplyTo('contato@trataferidas.com.br', 'TrataFeridas');
        $rows = [
            'supplier_name' => $user['name'],
            'customer_name' => $_SESSION['user']['name'],
            'customer_email' => $_SESSION['user']['email'],
            'customer_phone' => $_SESSION['user']['phone'] ?? '',
        ];
        foreach ($rows as $k => $row) {
            $phpMailer->Body = str_replace('{{' . $k . '}}', $row ?? '', $phpMailer->Body ?? '');
        }
        $phpMailer->CharSet = 'UTF-8';
        $status = $phpMailer->send();
        return json_encode(['status' => $status]);
    } catch (Exception $e) {
        return json_encode(['status' => false, 'error' => $e->getMessage()]);
    }
}


//==========================================================================


function hirePlan($pdo): false|string
{
    return json_encode(['status' => true]);
}

//==========================================================================


function activatePlan($pdo): false|string
{
    return json_encode(['status' => true]);
}
