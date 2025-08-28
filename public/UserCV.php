<?php

/**
 * @var PDO $pdo
 */

use App\Services\Container;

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
    case 'findZipCode':
        echo findZipCode();
        break;
    case 'deletePhoto':
        echo deletePhoto($pdo);
        break;
    case 'identification':
        echo identification($pdo);
        break;
    case 'localization':
        echo localization($pdo);
        break;
    case 'getProfessionalExperience':
        echo getProfessionalExperience($pdo);
        break;
    case 'professionalExperience':
        echo professionalExperience($pdo);
        break;
    case 'deleteProfessionalExperience':
        echo deleteProfessionalExperience($pdo);
        break;
    case 'getAcademicTraining':
        echo getAcademicTraining($pdo);
        break;
    case 'academicTraining':
        echo academicTraining($pdo);
        break;
    case 'deleteAcademicTraining':
        echo deleteAcademicTraining($pdo);
        break;
    case 'getLanguage':
        echo getLanguage($pdo);
        break;
    case 'language':
        echo language($pdo);
        break;
    case 'deleteLanguage':
        echo deleteLanguage($pdo);
        break;
    case 'professionalGoals':
        echo professionalGoals($pdo);
        break;
    case 'socialMedia':
        echo socialMedia($pdo);
        break;
    case 'additionalInformation':
        echo additionalInformation($pdo);
        break;
    default:
        die('A função "' . $function . '" não foi encontrada.');
}


//==========================================================================


function findZipCode(): false|string
{
    $formatedZipCode = preg_replace("/[^0-9\-]/", "", ($_GET['zip_code'] ?? ''));

    if (strlen($formatedZipCode) == 0) {
        return json_encode(['erro' => 'O CEP é obrigatório.']);
    } elseif (!preg_match('/^[0-9]{5}-[0-9]{3}$/', $formatedZipCode)) {
        return json_encode(['erro' => 'Formato inválido.']);
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_URL, "viacep.com.br/ws/$formatedZipCode/json/");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSLVERSION, 3);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
    $result = json_decode(curl_exec($ch));
    curl_close($ch);

    if (isset($result->erro) or !isset($result->cep)) {
        return json_encode(['erro' => 'CEP não encontrado.']);
    }

    $data = [
        'zip_code' => $result->cep,
        'address' => $result->logradouro,
        'complement' => $result->complemento,
        'district' => $result->bairro,
        'city' => $result->localidade,
        'state' => $result->uf
    ];

    return json_encode($data);
}


//==========================================================================

function checkCurriculumVitae($pdo, $userId, int $indexToAdd): void
{
    $statement = $pdo->prepare("SELECT * FROM tbl_curriculum_vitae WHERE user_id=?");
    $statement->execute([$userId]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) == 1) {
        $completedIndexes = setCompletedIndexes($pdo, $userId, $indexToAdd);
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET completed_indexes=? WHERE user_id=?");
        $statement->execute([$completedIndexes, $userId]);
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (user_id) VALUES (?)");
        $statement->execute([$userId]);
    }
}


//==========================================================================


function setCompletedIndexes($pdo, $userId, int $indexToAdd): string
{
    $statement = $pdo->prepare('SELECT completed_indexes FROM tbl_curriculum_vitae WHERE user_id=?');
    $statement->execute([$userId]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    $completedIndexes = json_decode($result['completed_indexes']);
    if (is_null($completedIndexes)) {
        $completedIndexes = [];
    }

    $completedIndexes = array_unique($completedIndexes + [$indexToAdd]);
    sort($completedIndexes);

    return json_encode($completedIndexes);
}


//==========================================================================


function deletePhoto($pdo): false|string
{
    $userID = $_POST['user_id'];

    $statement = $pdo->prepare("SELECT photo FROM tbl_offers WHERE id=?");
    $statement->execute([$userID]);
    $result = $statement->fetch();

    if (is_file('assets/uploads/' . $result['photo'])) {
        if (!unlink('assets/uploads/' . $result['photo'])) {
            return (json_encode(['photo' => 'Não foi possível excluir a foto.']));
        }

        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET photo=NULL WHERE user_id=?");
        $statement->execute([$userID]);
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function identification($pdo): false|string
{
    $userId = $_POST['user_id'] ?? null;
    $rg = preg_replace('/[^0-9]/', '', ($_POST['rg'] ?? ''));
    $cpf = preg_replace('/[^0-9]/', '', ($_POST['cpf'] ?? ''));
    $photo = $_FILES['photo']['name'] ?? null;
    $name = $_POST['name'] ?? null;
    $lastName = $_POST['last_name'] ?? null;
    $birthDate = !empty($_POST['birth_date']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['birth_date']))) : null;
    $gender = $_POST['gender'] ?? null;
    $maritalStatus = $_POST['marital_status'] ?? null;
    $deficiencyId = $_POST['deficiency_id'] ?? null;
    $office = $_POST['office'] ?? null;

    $response = [];

    if (strlen($cpf) == 0) {
        $response['cpf'] = 'O CPF é obrigatório.';
    } elseif (!(strlen($cpf) != 11 || preg_match('/^([0-9])\1+$/', $cpf))) {
        $digit = substr($cpf, 0, 9);
        for ($j = 10; $j <= 11; $j++) {
            $sum = 0;
            for ($i = 0; $i < $j - 1; $i++) {
                $sum += ($j - $i) * ((int)$digit[$i]);
            }
            $summod11 = $sum % 11;
            $digit[$j - 1] = $summod11 < 2 ? 0 : 11 - $summod11;
        }
        $validCPF = $digit[9] == ((int)$cpf[9]) && $digit[10] == ((int)$cpf[10]);
        if (!$validCPF) {
            $response['cpf'] = 'O CPF é inválido.';
        }
    }

    if (strlen($name) == 0) {
        $response['name'] = 'O nome é obrigatório.';
    }
    if (strlen($lastName) == 0) {
        $response['last_name'] = 'O sobrenome é obrigatório.';
    }
    if (strlen($birthDate) == 0) {
        $response['birth_date'] = 'A data de nascimento é obrigatória.';
    }
    if (!in_array($gender, ['M', 'F'])) {
        $response['gender'] = 'O sexo é inválido.';
    }
    if (!in_array($maritalStatus, ['Solteiro(a)', 'Casado(a)', 'Separado(a)', 'Divorciado(a)', 'Viúvo(a)'])) {
        $response['marital_status'] = 'O estado civil é inválido.';
    }

    $id = strlen($userId) > 0 ? $userId : $_SESSION['user']['id'];

    if (strlen($photo) > 0) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $photo = null;
        } else {
            $photo = basename($photo, '.' . $ext);
        }
    } else {
        $statement = $pdo->prepare("SELECT photo FROM tbl_curriculum_vitae WHERE user_id=?");
        $statement->execute([$id]);
        $curriculumVitae = $statement->fetch(PDO::FETCH_ASSOC);
        $photo = $curriculumVitae['photo'] ?? null;
    }


    if (!empty($_FILES['photo']['tmp_name']) and $photo) {
        move_uploaded_file($_FILES['photo']['tmp_name'], 'assets/uploads/' . $photo);
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        $rg,
        $cpf,
        $name,
        $lastName,
        $birthDate,
        $gender,
        $maritalStatus,
        $photo,
        $deficiencyId,
        $office,
        setCompletedIndexes($pdo, $id, 1),
        $id,
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET rg=?,cpf=?,name=?,last_name=?,birth_date=?,gender=?,marital_status=?,photo=?,deficiency_id=?,office=?,completed_indexes=? WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (rg,cpf,name,last_name,birth_date,gender,marital_status,photo,deficiency_id,office,completed_indexes,user_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    $statement = $pdo->prepare("UPDATE tbl_user SET cpf=?, photo=?, deficiency_id=?, office=? WHERE id=?");
    $statement->execute([$cpf, $photo, $deficiencyId, $office, $id]);

    return json_encode(['status' => true]);
}


//==========================================================================


function localization($pdo): false|string
{
    $userId = $_POST['user_id'] ?? null;
    $zipCode = $_POST['zip_code'] ?? null;
    $address = $_POST['address'] ?? null;
    $number = $_POST['number'] ?? null;
    $complement = $_POST['complement'] ?? null;
    $district = $_POST['district'] ?? null;
    $city = $_POST['city'] ?? null;
    $state = $_POST['state'] ?? null;
    $country = $_POST['country'] ?? null;
    $phoneNumber = $_POST['phone_number'] ?? null;
    $cellPhoneNumber = $_POST['cell_phone_number'] ?? null;
    $whatsappNotifications = $_POST['whatsapp_notifications'] ?? null;

    $id = strlen($userId) > 0 ? $userId : $_SESSION['user']['id'];

    $data = [
        $zipCode,
        $address,
        $number,
        $complement,
        $district,
        $city,
        $state,
        $country,
        $phoneNumber,
        $cellPhoneNumber,
        $whatsappNotifications,
        setCompletedIndexes($pdo, $id, 2),
        $id
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET zip_code=?,address=?,number=?,complement=?,district=?,city=?,state=?,country=?,phone_number=?,cell_phone_number=?,whatsapp_notifications=?,completed_indexes=?  WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (zip_code,address,number,complement,district,city,state,country,phone_number,cell_phone_number,whatsapp_notifications,completed_indexes,user_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    $statement = $pdo->prepare("UPDATE tbl_user SET zip_code=?, phone=? WHERE id=?");
    $statement->execute([$zipCode, $phoneNumber, $id]);

    return json_encode(['status' => true]);
}


//==========================================================================


function getProfessionalExperience($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_cv_professional_experience WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    if (!empty($data['salary'])) {
        $data['salary'] = number_format($data['salary'], 2, ',', '.');
    }
    if (!empty($data['penult_salary'])) {
        $data['penult_salary'] = number_format($data['penult_salary'], 2, ',', '.');
    }
    if (!empty($data['antepenult_salary'])) {
        $data['antepenult_salary'] = number_format($data['antepenult_salary'], 2, ',', '.');
    }


    return json_encode($data);
}


//==========================================================================


function professionalExperience($pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $cvUserId = $_POST['cv_user_id'] ?? null;
    $companyName = $_POST['company_name'] ?? null;
    $office = $_POST['office'] ?? null;
    $salary = $_POST['salary'] ?? null;
    $penultOffice = $_POST['penult_office'] ?? null;
    $penultSalary = $_POST['penult_salary'] ?? null;
    $antepenultOffice = $_POST['antepenult_office'] ?? null;
    $antepenultSalary = $_POST['antepenult_salary'] ?? null;
    $hideForCompanies = $_POST['hide_for_companies'] ?? null;
    $hierarchicalLevel = $_POST['hierarchical_level'] ?? null;
    $area = $_POST['area'] ?? null;
    $specialization = $_POST['specialization'] ?? null;
    $country = $_POST['country'] ?? null;
    $state = $_POST['state'] ?? null;
    $city = $_POST['city'] ?? null;
    $startMonth = $_POST['start_month'] ?? null;
    $startYear = $_POST['start_year'] ?? null;
    $endMonth = $_POST['end_month'] ?? null;
    $endYear = $_POST['end_year'] ?? null;
    $actualJob = $_POST['actual_job'] ?? null;
    $descriptionOfActivities = $_POST['description_of_activities'] ?? null;
    $descriptionOfActivitiesPenult = $_POST['description_of_activities_penult'] ?? null;
    $descriptionOfActivitiesAntipenult = $_POST['description_of_activities_antipenult'] ?? null;
    $keywords = $_POST['keywords'] ?? null;
    $keywordsPenult = $_POST['keywords_penult'] ?? null;
    $keywordsAntipenult = $_POST['keywords_antipenult'] ?? null;

    if (strlen($salary) > 0) {
        $salary = str_replace(['.', ','], ['', '.'], $salary);
    }
    if (strlen($penultSalary) > 0) {
        $penultSalary = str_replace(['.', ','], ['', '.'], $penultSalary);
    }
    if (strlen($antepenultSalary) > 0) {
        $antepenultSalary = str_replace(['.', ','], ['', '.'], $antepenultSalary);
    }

    $response = [];

    if (strlen($companyName) == 0) {
        $response['company_name'] = 'O nome da empresa é obrigatório.';
    }
    if (strlen($office) == 0) {
        $response['office'] = 'O cargo é obrigatório.';
    }
    if (strlen($salary) == 0) {
        $response['salary'] = 'O salário é obrigatório.';
    }
    if (strlen($country) == 0) {
        $response['country'] = 'O país é obrigatório.';
    }
    if (strlen($state) == 0) {
        $response['state'] = 'O estado é obrigatório.';
    }
    if (strlen($city) == 0) {
        $response['city'] = 'A cidade é obrigatório.';
    }
    if (strlen($startMonth) == 0) {
        $response['start_month'] = 'O mês de início é obrigatório.';
    }
    if (strlen($startYear) == 0) {
        $response['start_year'] = 'O ano de início é obrigatório.';
    }
    if (empty($endMonth)) {
        $endMonth = null;
    }
    if (empty($endYear)) {
        $endYear = null;
    }
    if (empty($penultOffice)) {
        $penultOffice = null;
    }
    if (empty($antepenultOffice)) {
        $antepenultOffice = null;
    }
    if (empty($keywords)) {
        $keywords = null;
    }
    if (empty($keywordsPenult)) {
        $keywordsPenult = null;
    }
    if (empty($keywordsAntipenult)) {
        $keywordsAntipenult = null;
    }
    if (strlen($descriptionOfActivities) == 0) {
        $descriptionOfActivities = null;
    }
    if (strlen($descriptionOfActivitiesPenult) == 0) {
        $descriptionOfActivitiesPenult = null;
    }
    if (strlen($descriptionOfActivitiesAntipenult) == 0) {
        $descriptionOfActivitiesAntipenult = null;
    }
    if (strlen($startYear) and strlen($endYear)) {
        if ($endYear < $startYear) {
            $response['end_year'] = 'O ano de término deve ser maior do que o ano de início.';
        } elseif (strlen($endMonth) and strlen($startMonth) and $endMonth < $startMonth) {
            $response['end_month'] = 'O mês de término deve ser maior do que o mês de início.';
        }
    }
    if ($actualJob) {
        if ((strlen($startYear) and $startYear > date('Y'))) {
            $response['actual_job'] = 'O emprego atual não condiz com o ano de início.';
        } elseif (strlen($startYear) and strlen($startMonth) and intval($startYear . $startMonth) > (int)date('Ym')) {
            $response['actual_job'] = 'O emprego atual não condiz com o mês e o ano de início.';
        } elseif ((strlen($endYear) and $endYear < date('Y'))) {
            $response['actual_job'] = 'O emprego atual não condiz com o ano de término.';
        } elseif (strlen($endYear) and strlen($endMonth) and intval($endYear . $endMonth) < (int)date('Ym')) {
            $response['actual_job'] = 'O emprego atual não condiz com o mês e o ano de término.';
        }
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        strlen($cvUserId) > 0 ? $cvUserId : $_SESSION['user']['id'],
        $companyName,
        $office,
        $salary,
        $penultOffice,
        $penultSalary,
        $antepenultOffice,
        $antepenultSalary,
        $hideForCompanies,
        $hierarchicalLevel,
        $area,
        $specialization,
        $country,
        $state,
        $city,
        $startMonth,
        $startYear,
        $endMonth,
        $endYear,
        $descriptionOfActivities,
        $descriptionOfActivitiesPenult,
        $descriptionOfActivitiesAntipenult,
        $keywords,
        $keywordsPenult,
        $keywordsAntipenult,
        $actualJob,
        $id
    ];

    checkCurriculumVitae($pdo, $cvUserId, 3);
    if (!empty($id)) {
        $statement2 = $pdo->prepare("UPDATE tbl_cv_professional_experience SET cv_user_id=?,company_name=?,office=?,salary=?,penult_office=?,penult_salary=?,antepenult_office=?,antepenult_salary=?,hide_for_companies=?,hierarchical_level=?,area=?,specialization=?,country=?,state=?,city=?,start_month=?,start_year=?,end_month=?,end_year=?,description_of_activities=?,description_of_activities_penult=?,description_of_activities_antipenult=?,keywords=?,keywords_penult=?,keywords_antipenult=?,actual_job=?  WHERE id=?");
    } else {
        $statement2 = $pdo->prepare("INSERT INTO tbl_cv_professional_experience (cv_user_id,company_name,office,salary,penult_office,penult_salary,antepenult_office,antepenult_salary,hide_for_companies,hierarchical_level,area,specialization,country,state,city,start_month,start_year,end_month,end_year,description_of_activities,description_of_activities_penult,description_of_activities_antipenult,keywords,keywords_penult,keywords_antipenult,actual_job,id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement2->execute($data);

    return json_encode(['result' => true]);
}


//==========================================================================


function deleteProfessionalExperience($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_cv_professional_experience WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function getAcademicTraining($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_cv_academic_training WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    return json_encode($data);
}


//==========================================================================


function academicTraining($pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $cvUserId = $_POST['cv_user_id'] ?? null;
    $institutionName = $_POST['institution_name'] ?? null;
    $level = $_POST['level'] ?? null;
    $course = $_POST['course'] ?? null;
    $country = $_POST['country'] ?? null;
    $state = $_POST['state'] ?? null;
    $city = $_POST['city'] ?? null;
    $startMonth = $_POST['start_month'] ?? null;
    $startYear = $_POST['start_year'] ?? null;
    $endMonth = $_POST['end_month'] ?? null;
    $endYear = $_POST['end_year'] ?? null;
    $status = $_POST['status'] ?? null;

    $response = [];

    if (strlen($institutionName) == 0) {
        $response['institution_name'] = 'O nome da instituição é obrigatório.';
    }
    if (strlen($country) == 0) {
        $response['country'] = 'O país é obrigatório.';
    }
    if (strlen($state) == 0) {
        $response['state'] = 'O estado é obrigatório.';
    }
    if (strlen($city) == 0) {
        $response['city'] = 'A cidade é obrigatório.';
    }
    if (strlen($startMonth) == 0) {
        $response['start_month'] = 'O mês de início é obrigatório.';
    }
    if (strlen($startYear) == 0) {
        $response['start_year'] = 'O ano de início é obrigatório.';
    }
    if (strlen($endMonth) == 0) {
        $endMonth = null;
    }
    if (strlen($endYear) == 0) {
        $endYear = null;
    }
    if (strlen($startYear) and strlen($endYear)) {
        if ($endYear < $startYear) {
            $response['end_year'] = 'O ano de término deve ser maior do que o ano de início.';
        } elseif (strlen($endMonth) and strlen($startMonth) and $endMonth < $startMonth) {
            $response['end_month'] = 'O mês de término deve ser maior do que o mês de início.';
        } elseif (intval($startYear . $startMonth) > (int)date('Ym') and $status === '1') {
            $response['status'] = 'O status não condiz com o mês e o ano de início.';
        } elseif ((intval($endYear . $endMonth) < (int)date('Ym') and $status === '0') or
            (intval($endYear . $endMonth) > (int)date('Ym') and $status === '1')) {
            $response['status'] = 'O status não condiz com o mês e o ano de término.';
        }
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        strlen($cvUserId) > 0 ? $cvUserId : $_SESSION['user']['id'],
        $institutionName,
        $level,
        $course,
        $country,
        $state,
        $city,
        $startMonth,
        $startYear,
        $endMonth,
        $endYear,
        $status,
        $id
    ];

    checkCurriculumVitae($pdo, $cvUserId, 4);
    if (!empty($id)) {
        $statement2 = $pdo->prepare("UPDATE tbl_cv_academic_training SET cv_user_id=?,institution_name=?,level=?,course=?,country=?,state=?,city=?,start_month=?,start_year=?,end_month=?,end_year=?,status=?  WHERE id=?");
    } else {
        $statement2 = $pdo->prepare("INSERT INTO tbl_cv_academic_training (cv_user_id,institution_name,level,course,country,state,city,start_month,start_year,end_month,end_year,status,id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement2->execute($data);

    return json_encode(['result' => true]);
}


//==========================================================================


function deleteAcademicTraining($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_cv_academic_training WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function getLanguage($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_cv_languages WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    return json_encode($data);
}


//==========================================================================


function language($pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $cvUserId = $_POST['cv_user_id'] ?? null;
    $language = $_POST['language'] ?? null;
    $level = $_POST['level'] ?? null;

    $response = [];

    if (strlen($language) == 0) {
        $response['language'] = 'O idioma é obrigatório.';
    }
    if (strlen($level) == 0) {
        $response['level'] = 'O nível é obrigatório.';
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        strlen($cvUserId) > 0 ? $cvUserId : $_SESSION['user']['id'],
        $language,
        $level,
        $id
    ];

    checkCurriculumVitae($pdo, $cvUserId, 5);
    if (!empty($id)) {
        $statement2 = $pdo->prepare("UPDATE tbl_cv_languages SET cv_user_id=?,language=?,level=?  WHERE id=?");
    } else {
        $statement2 = $pdo->prepare("INSERT INTO tbl_cv_languages (cv_user_id,language,level,id) VALUES (?,?,?,?)");
    }
    $statement2->execute($data);

    return json_encode(['status' => true]);
}


//==========================================================================


function deleteLanguage($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_cv_languages WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function professionalGoals($pdo): false|string
{
    $userId = $_POST['user_id'] ?? null;
    $summary = $_POST['summary'] ?? null;
    $workday = $_POST['workday'] ?? null;
    $formOfHiring = $_POST['form_of_hiring'] ?? null;
    $minimumHierarchicalLevel = $_POST['minimum_hierarchical_level'] ?? null;
    $maximumHierarchicalLevel = $_POST['maximum_hierarchical_level'] ?? null;
    $minimumWageClaim = $_POST['minimum_wage_claim'] ?? null;
    $maximumWageClaim = $_POST['maximum_wage_claim'] ?? null;
    $metaKeyword = $_POST['meta_keyword'] ?? null;
    $categoryPreferences = $_POST['category_preferences'] ?? null;

    if (strlen($minimumWageClaim) > 0) {
        $minimumWageClaim = str_replace(['.', ','], ['', '.'], $minimumWageClaim);
    } else {
        $minimumWageClaim = null;
    }
    if (strlen($maximumWageClaim) > 0) {
        $maximumWageClaim = str_replace(['.', ','], ['', '.'], $maximumWageClaim);
    } else {
        $maximumWageClaim = null;
    }

    $id = strlen($userId) > 0 ? $userId : $_SESSION['user']['id'];

    $data = [
        $summary,
        $workday,
        $formOfHiring,
        $minimumHierarchicalLevel,
        $maximumHierarchicalLevel,
        $minimumWageClaim,
        $maximumWageClaim,
        $metaKeyword,
        $categoryPreferences,
        setCompletedIndexes($pdo, $id, 6),
        $id
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET summary=?,workday=?,form_of_hiring=?,minimum_hierarchical_level=?,maximum_hierarchical_level=?,minimum_wage_claim=?,maximum_wage_claim=?,meta_keyword=?,category_preferences=?,completed_indexes=?  WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (summary,workday,form_of_hiring,minimum_hierarchical_level,maximum_hierarchical_level,minimum_wage_claim,maximum_wage_claim,meta_keyword,category_preferences,completed_indexes,user_id) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


//==========================================================================


function socialMedia($pdo): false|string
{
    $userId = $_POST['user_id'] ?? null;
    $linkedin = $_POST['linkedin'] ?? null;
    $twitter = $_POST['twitter'] ?? null;
    $facebook = $_POST['facebook'] ?? null;
    $instagram = $_POST['instagram'] ?? null;
    $youTube = $_POST['youtube'] ?? null;
    $googlePlus = $_POST['google_plus'] ?? null;
    $blog = $_POST['blog'] ?? null;

    $id = strlen($userId) > 0 ? $userId : $_SESSION['user']['id'];

    $data = [
        $linkedin,
        $twitter,
        $facebook,
        $instagram,
        $youTube,
        $googlePlus,
        $blog,
        setCompletedIndexes($pdo, $id, 7),
        $id
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET linkedin=?,twitter=?,facebook=?,instagram=?,youtube=?,google_plus=?,blog=?,completed_indexes=?  WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (linkedin,twitter,facebook,instagram,youtube,google_plus,blog,completed_indexes,user_id) VALUES (?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


//==========================================================================


function additionalInformation($pdo): false|string
{
    $userId = $_POST['user_id'] ?? null;
    $fullAge = $_POST['full_age'] ?? null;
    $abilities = $_POST['abilities'] ?? null;
    $drivingLicenseA = $_POST['driving_license_a'] ?? null;
    $drivingLicenseB = $_POST['driving_license_b'] ?? null;
    $drivingLicenseC = $_POST['driving_license_c'] ?? null;
    $drivingLicenseD = $_POST['driving_license_d'] ?? null;
    $drivingLicenseE = $_POST['driving_license_e'] ?? null;
    $ownCar = $_POST['own_car'] ?? null;
    $ownMotorcycle = $_POST['own_motorcycle'] ?? null;
    $ownTruck = $_POST['own_truck'] ?? null;
    $otherOwnVehicle = $_POST['other_own_vehicle'] ?? null;
    $availabilityForTravel = $_POST['availability_for_travel'] ?? null;
    $availabilityForRelocation = $_POST['availability_for_relocation'] ?? null;

    $response = [];
    $maiority = 21;

    if (($drivingLicenseD and $drivingLicenseE) and $fullAge <= $maiority) {
        $response['driving_license'] = 'Você não possui idade suficiente para estar habilitado nas categorias D e E.';
    } elseif ($drivingLicenseD and $fullAge <= $maiority) {
        $response['driving_license'] = 'Você não possui idade suficiente para estar habilitado na categoria D.';
    } elseif ($drivingLicenseE and $fullAge <= $maiority) {
        $response['driving_license'] = 'Você não possui idade suficiente para estar habilitado na categoria E.';
    } elseif ($drivingLicenseC and empty($drivingLicenseB)) {
        $response['driving_license'] = 'A categoria C exige habilitação na categoria B.';
    } elseif ($drivingLicenseD and (empty($drivingLicenseB) or empty($drivingLicenseC))) {
        $response['driving_license'] = 'A categoria D exige habilitação nas categorias B ou C.';
    } elseif ($drivingLicenseE and (empty($drivingLicenseB) or empty($drivingLicenseC))) {
        $response['driving_license'] = 'A categoria E exige habilitação na categoria B e nas categorias C ou D.';
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $id = strlen($userId) > 0 ? $userId : $_SESSION['user']['id'];

    $data = [
        $abilities,
        $drivingLicenseA,
        $drivingLicenseB,
        $drivingLicenseC,
        $drivingLicenseD,
        $drivingLicenseE,
        $ownCar,
        $ownMotorcycle,
        $ownTruck,
        $otherOwnVehicle,
        $availabilityForTravel,
        $availabilityForRelocation,
        setCompletedIndexes($pdo, $id, 8),
        $id
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET abilities=?,driving_license_a=?,driving_license_b=?,driving_license_c=?,driving_license_d=?,driving_license_e=?,own_car=?,own_motorcycle=?,own_truck=?,other_own_vehicle=?,availability_for_travel=?,availability_for_relocation=?,completed_indexes=?  WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (abilities,driving_license_a,driving_license_b,driving_license_c,driving_license_d,driving_license_e,own_car,own_motorcycle,own_truck,other_own_vehicle,availability_for_travel,availability_for_relocation,completed_indexes,user_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}
