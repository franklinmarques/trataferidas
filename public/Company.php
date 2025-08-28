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
    case 'identification':
        echo identification($pdo);
        break;
    case 'localization':
        echo localization($pdo);
        break;
    case 'getJobVacancy':
        echo getJobVacancy($pdo);
        break;
    case 'jobVacancy':
        echo jobVacancy($pdo);
        break;
    case 'deleteJobVacancy':
        echo deleteJobVacancy($pdo);
        break;
    case 'getJobExchange':
        echo getJobExchange($pdo);
        break;
    case 'jobExchange':
        echo jobExchange($pdo);
        break;
    case 'deleteJobExchange':
        echo deleteJobExchange($pdo);
        break;
    case 'getUser':
        echo getUser($pdo);
        break;
    case 'getJobOffer':
        echo getJobOffer($pdo);
        break;
    case 'reorderJobOfferMedia':
        echo reorderJobOfferMedia($pdo);
        break;
    case 'editJobOfferMedia':
        echo editJobOfferMedia($pdo);
        break;
    case 'saveJobOfferMedia':
        echo saveJobOfferMedia($pdo);
        break;
    case 'deleteJobOfferMedia':
        echo deleteJobOfferMedia($pdo);
        break;
    case 'searchCities':
        echo searchCities($pdo);
        break;
    case 'searchOffices':
        echo searchOffices($pdo);
        break;
    case 'createProfessionalView':
        echo createProfessionalView($pdo);
        break;
    case 'deleteProfessionalView':
        echo deleteProfessionalView($pdo);
        break;
    case 'getAllProfessionalsViews':
        echo getAllProfessionalsViews($pdo);
        break;
    case 'getAllProfessionals':
        echo getAllProfessionals($pdo);
        break;
    case 'getProfessional':
        echo getProfessional($pdo);
        break;
    case 'getLocaleByZipCode':
        echo getLocaleByZipCode($pdo);
        break;
    case 'jobOffer':
        echo jobOffer($pdo);
        break;
    case 'filterCities':
        echo filterCities($pdo);
        break;
    case 'deleteJobOffer':
        echo deleteJobOffer($pdo);
        break;
    case 'deleteOfferPhoto':
        echo deleteOfferPhoto($pdo);
        break;
    case 'getProduct':
        echo getProduct($pdo);
        break;
    case 'editProduct':
        echo editProduct($pdo);
        break;
    case 'saveDefaultProducts':
        echo saveDefaultProducts($pdo);
        break;
    case 'saveProduct':
        echo saveProduct($pdo);
        break;
    case 'deleteProductPhoto':
        echo deleteProductPhoto($pdo);
        break;
    case 'deleteProduct':
        echo deleteProduct($pdo);
        break;
    case 'editService':
        echo editService($pdo);
        break;
    case 'saveDefaultServices':
        echo saveDefaultServices($pdo);
        break;
    case 'saveService':
        echo saveService($pdo);
        break;
    case 'deleteService':
        echo deleteService($pdo);
        break;
    case 'getCourse':
        echo getCourse($pdo);
        break;
    case 'filterCourseSpecialization':
        echo filterCourseSpecialization($pdo);
        break;
    case 'course':
        echo course($pdo);
        break;
    case 'deleteCourse':
        echo deleteCourse($pdo);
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
    case 'viewBudgetRequest':
        echo viewBudgetRequest($pdo);
        break;
    case 'editJobBanner':
        echo editJobBanner($pdo);
        break;
    case 'saveJobBanner':
        echo saveJobBanner($pdo);
        break;
    case 'deleteJobBanner':
        echo deleteJobBanner($pdo);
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


function findZipCode($zipCode = null): false|string
{
    $formatedZipCode = preg_replace("/[^0-9\-]/", "", ($zipCode ?? ($_GET['zip_code'] ?? '')));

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

function checkCurriculumVitae($pdo, $userId): void
{
    $statement = $pdo->prepare("SELECT * FROM tbl_curriculum_vitae WHERE user_id=?");
    $statement->execute([$userId]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) == 0) {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (user_id) VALUES (?)");
        $statement->execute([$userId]);
    }
}

//==========================================================================


function identification($pdo): false|string
{
    $userId = $_POST['user_id'] ?? null;
    $cpf = preg_replace('/[^0-9]/', '', ($_POST['cpf'] ?? ''));
    $photo = $_FILES['photo']['name'] ?? null;
    $name = $_POST['name'] ?? null;
    $lastName = $_POST['last_name'] ?? null;
    $birthDate = !empty($_POST['birth_date']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['birth_date']))) : null;
    $gender = $_POST['gender'] ?? null;
    $maritalStatus = $_POST['marital_status'] ?? null;
    $deficiencyId = $_POST['deficiency_id'] ?? null;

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

    $ext = pathinfo($photo, PATHINFO_EXTENSION);
    if ($photo) {
        if (in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
        }
    }

    if (isset ($_FILES['photo']['tmp_name'])) {
        $final_name = $photo . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], 'assets/uploads/' . $final_name);
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        $cpf,
        $name,
        $lastName,
        $birthDate,
        $gender,
        $maritalStatus,
        $photo,
        $deficiencyId,
        strlen($userId) > 0 ? $userId : $_SESSION['user']['id']
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET cpf=?,name=?,last_name=?,birth_date=?,gender=?,marital_status=?,photo=?,deficiency_id=? WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (cpf,name,last_name,birth_date,gender,marital_status,photo,deficiency_id,user_id) VALUES (?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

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
        strlen($userId) > 0 ? $userId : $_SESSION['user']['id']
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET zip_code=?,address=?,number=?,complement=?,district=?,city=?,state=?,country=?,phone_number=?,cell_phone_number=?,whatsapp_notifications=?  WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (zip_code,address,number,complement,district,city,state,country,phone_number,cell_phone_number,whatsapp_notifications,user_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


//==========================================================================


function getUser($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute([$_POST['user_id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Usuário não encontrado.']));
    }

    $_POST['state_id'] = $data['state_id'];
    $cities = json_decode(filterCities($pdo));
    $data['cities'] = $cities->cities;

    return json_encode($data);
}


//==========================================================================


function getJobVacancy($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_job_vacancies WHERE vacancy_id=?");
    $statement->execute([$_POST['vacancy_id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    $data['publication_date'] = date('d/m/Y', strtotime($data['publication_date']));

    if (strlen($data['salary']) > 0) {
        $data['salary'] = number_format($data['salary'], 2, ',', '.');
    }

    $rowCities = $pdo->query("SELECT a.city_id, a.city_name 
                              FROM tbl_cities a
                              LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                              WHERE a.state_id = '{$data['state_id']}'
                              ORDER BY b.state_id DESC, a.city_name", PDO::FETCH_ASSOC)->fetchAll();
    $cities = ['' => 'selecione...'] + array_column($rowCities, 'city_name', 'city_id');
    $cityDropdown = '';
    foreach ($cities as $code => $value) {
        $cityDropdown .= '<option value="' . $code . '">' . $value . '</option>';
    }
    $data['cities'] = $cityDropdown;

    return json_encode($data);
}


//==========================================================================


function jobVacancy($pdo): false|string
{
    $id = $_POST['vacancy_id'] ?? null;
    $companyId = $_POST['company_id'] ?? null;
    $office = $_POST['office'] ?? null;
    $publicationDate = $_POST['publication_date'] ?? null;
    $contractorName = $_POST['contractor_name'] ?? null;
    $contractorType = $_POST['contractor_type'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $workday = $_POST['workday'] ?? null;
    $typeOfContract = $_POST['type_of_contract'] ?? null;
    $workSchedule = $_POST['work_schedule'] ?? null;
    $weekdays = $_POST['weekdays'] ?? null;
    $contactEmail = $_POST['contact_email'] ?? null;
    $contactPhone = $_POST['contact_phone'] ?? null;
    $contactName = $_POST['contact_name'] ?? null;
    $descriptionOfActivities = $_POST['description_of_activities'] ?? null;
    $requiredTraining = $_POST['required_training'] ?? null;
    $minimumSchoolingRequired = $_POST['minimum_schooling_required'] ?? null;
    $salary = $_POST['salary'] ?? null;
    $compensationType = $_POST['compensation_type'] ?? null;
    $benefits = $_POST['benefits'] ?? null;
    $practicalExperienceRequired = $_POST['practical_experience_required'] ?? null;
    $status = $_POST['status'] ?? null;
    $keywords = $_POST['keywords'] ?? null;

    $response = [];

    if (strlen($office) == 0) {
        $response['office'] = 'O cargo/função é obrigatório.';
    }
    if (strlen($publicationDate) == 0) {
        $response['publication_date'] = 'A data de publicação é obrigatória.';
    } else {
        $publicationDate = date('Y-m-d', strtotime(str_replace('/', '-', $publicationDate)));
    }
    if ($publicationDate === '0000-00-00') {
        $response['publication_date'] = 'A data de publicação é inválida.';
    }
    if (strlen($contractorName) == 0) {
        $response['contractor_name'] = 'O nome do contratante é obrigatório.';
    }
    if (strlen($contractorType) == 0) {
        $response['contractor_type'] = 'O tipo do contratante é obrigatório.';
    }
    if (empty($stateId)) {
        $stateId = null;
    }
    if (empty($cityId)) {
        $cityId = null;
    }
    if (empty($workday)) {
        $workday = null;
    }
    if (empty($typeOfContract)) {
        $typeOfContract = null;
    }
    if (strlen($workSchedule) == 0) {
        $workSchedule = null;
    }
    if (strlen($weekdays) == 0) {
        $weekdays = null;
    }
    if (strlen($contactEmail) == 0) {
        $contactEmail = null;
    }
    if (strlen($contactPhone) == 0) {
        $contactPhone = null;
    }
    if (strlen($contactName) == 0) {
        $contactName = null;
    }
    if (strlen($descriptionOfActivities) == 0) {
        $descriptionOfActivities = null;
    }
    if (strlen($requiredTraining) == 0) {
        $requiredTraining = null;
    }
    if (empty($minimumSchoolingRequired)) {
        $minimumSchoolingRequired = null;
    }
    if (strlen($salary) == 0) {
        $salary = null;
    } else {
        $salary = (float)str_replace(['.', ','], ['', '.'], $salary);
    }
    if (empty($compensationType)) {
        $compensationType = null;
    }
    if (strlen($benefits) == 0) {
        $benefits = null;
    }
    if (strlen($practicalExperienceRequired) == 0) {
        $practicalExperienceRequired = null;
    }
    if (empty($status)) {
        $status = null;
    }
    if (empty($keywords)) {
        $keywords = null;
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        strlen($companyId) > 0 ? $companyId : $_SESSION['user']['id'],
        $office,
        $publicationDate,
        $contractorName,
        $contractorType,
        $stateId,
        $cityId,
        $workday,
        $typeOfContract,
        $workSchedule,
        $weekdays,
        $contactEmail,
        $contactPhone,
        $contactName,
        $descriptionOfActivities,
        $requiredTraining,
        $minimumSchoolingRequired,
        $salary,
        $compensationType,
        $benefits,
        $practicalExperienceRequired,
        $status,
        $keywords,
        $id
    ];

    if (!empty($id)) {
        $statement = $pdo->prepare("UPDATE tbl_job_vacancies SET company_id=?,office=?,publication_date=?,contractor_name=?,contractor_type=?,state_id=?,city_id=?,workday=?,type_of_contract=?,work_schedule=?,weekdays=?,contact_email=?,contact_phone=?,contact_name=?,description_of_activities=?,required_training=?,minimum_schooling_required=?,salary=?,compensation_type=?,benefits=?,practical_experience_required=?,status=?,keywords=?  WHERE vacancy_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_job_vacancies (company_id,office,publication_date,contractor_name,contractor_type,state_id,city_id,workday,type_of_contract,work_schedule,weekdays,contact_email,contact_phone,contact_name,description_of_activities,required_training,minimum_schooling_required,salary,compensation_type,benefits,practical_experience_required,status,keywords,vacancy_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['result' => true]);
}


//==========================================================================


function deleteJobVacancy($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_job_vacancies WHERE vacancy_id=?");
    $statement->execute([$_POST['vacancy_id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function getJobExchange($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_job_exchanges WHERE exchange_id=?");
    $statement->execute([$_POST['exchange_id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    $data['publication_date'] = date('d/m/Y', strtotime($data['publication_date']));

    if (strlen($data['salary']) > 0) {
        $data['salary'] = number_format($data['salary'], 2, ',', '.');
    }

    $rowCities = $pdo->query("SELECT a.city_id, a.city_name 
                              FROM tbl_cities a
                              LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                              WHERE a.state_id = '{$data['state_id']}'
                              ORDER BY b.state_id DESC, a.city_name", PDO::FETCH_ASSOC)->fetchAll();
    $cities = ['' => 'selecione...'] + array_column($rowCities, 'city_name', 'city_id');
    $cityDropdown = '';
    foreach ($cities as $code => $value) {
        $cityDropdown .= '<option value="' . $code . '">' . $value . '</option>';
    }
    $data['cities'] = $cityDropdown;

    return json_encode($data);
}


//==========================================================================


function jobExchange($pdo): false|string
{
    $id = $_POST['exchange_id'] ?? null;
    $companyId = $_POST['company_id'] ?? null;
    $requested_professional = $_POST['requested_professional'] ?? null;
    $publicationDate = $_POST['publication_date'] ?? null;
    $contractorName = $_POST['contractor_name'] ?? null;
    $contractorType = $_POST['contractor_type'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $workday = $_POST['workday'] ?? null;
    $typeOfContract = $_POST['type_of_contract'] ?? null;
    $workSchedule = $_POST['work_schedule'] ?? null;
    $weekdays = $_POST['weekdays'] ?? null;
    $contactEmail = $_POST['contact_email'] ?? null;
    $contactPhone = $_POST['contact_phone'] ?? null;
    $contactName = $_POST['contact_name'] ?? null;
    $descriptionOfActivities = $_POST['description_of_activities'] ?? null;
    $requiredTraining = $_POST['required_training'] ?? null;
    $minimumSchoolingRequired = $_POST['minimum_schooling_required'] ?? null;
    $salary = $_POST['salary'] ?? null;
    $compensationType = $_POST['compensation_type'] ?? null;
    $benefits = $_POST['benefits'] ?? null;
    $practicalExperienceRequired = $_POST['practical_experience_required'] ?? null;
    $status = $_POST['status'] ?? null;
    $keywords = $_POST['keywords'] ?? null;

    $response = [];

    if (strlen($requested_professional) == 0) {
        $response['requested_professional'] = 'O profissional requisitado é obrigatório.';
    }
    if (strlen($publicationDate) == 0) {
        $response['publication_date'] = 'A data de publicação é obrigatória.';
    } else {
        $publicationDate = date('Y-m-d', strtotime(str_replace('/', '-', $publicationDate)));
    }
    if ($publicationDate === '0000-00-00') {
        $response['publication_date'] = 'A data de publicação é inválida.';
    }
    if (strlen($contractorName) == 0) {
        $response['contractor_name'] = 'O nome do contratante é obrigatório.';
    }
    if (strlen($contractorType) == 0) {
        $response['contractor_type'] = 'O tipo do contratante é obrigatório.';
    }
    if (empty($stateId)) {
        $stateId = null;
    }
    if (empty($cityId)) {
        $cityId = null;
    }
    if (empty($workday)) {
        $workday = null;
    }
    if (empty($typeOfContract)) {
        $typeOfContract = null;
    }
    if (strlen($workSchedule) == 0) {
        $workSchedule = null;
    }
    if (strlen($weekdays) == 0) {
        $weekdays = null;
    }
    if (strlen($contactEmail) == 0) {
        $contactEmail = null;
    }
    if (strlen($contactPhone) == 0) {
        $contactPhone = null;
    }
    if (strlen($contactName) == 0) {
        $contactName = null;
    }
    if (strlen($descriptionOfActivities) == 0) {
        $descriptionOfActivities = null;
    }
    if (strlen($requiredTraining) == 0) {
        $requiredTraining = null;
    }
    if (empty($minimumSchoolingRequired)) {
        $minimumSchoolingRequired = null;
    }
    if (strlen($salary) == 0) {
        $salary = null;
    } else {
        $salary = (float)str_replace(['.', ','], ['', '.'], $salary);
    }
    if (empty($compensationType)) {
        $compensationType = null;
    }
    if (strlen($benefits) == 0) {
        $benefits = null;
    }
    if (strlen($practicalExperienceRequired) == 0) {
        $practicalExperienceRequired = null;
    }
    if (empty($status)) {
        $status = null;
    }
    if (empty($keywords)) {
        $keywords = null;
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        strlen($companyId) > 0 ? $companyId : $_SESSION['user']['id'],
        $requested_professional,
        $publicationDate,
        $contractorName,
        $contractorType,
        $stateId,
        $cityId,
        $workday,
        $typeOfContract,
        $workSchedule,
        $weekdays,
        $contactEmail,
        $contactPhone,
        $contactName,
        $descriptionOfActivities,
        $requiredTraining,
        $minimumSchoolingRequired,
        $salary,
        $compensationType,
        $benefits,
        $practicalExperienceRequired,
        $status,
        $keywords,
        $id
    ];

    if (!empty($id)) {
        $statement = $pdo->prepare("UPDATE tbl_job_exchanges 
                                        SET company_id=?,requested_professional=?,publication_date=?,
                                            contractor_name=?,contractor_type=?,state_id=?,city_id=?,
                                            workday=?,type_of_contract=?,work_schedule=?,weekdays=?,
                                            contact_email=?,contact_phone=?,contact_name=?,
                                            description_of_activities=?,required_training=?,
                                            minimum_schooling_required=?,salary=?,
                                            compensation_type=?,benefits=?,
                                            practical_experience_required=?,status=?,keywords=? 
                                        WHERE exchange_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_job_exchanges 
                                       (company_id,requested_professional,publication_date,
                                        contractor_name,contractor_type,state_id,city_id,workday,
                                        type_of_contract,work_schedule,weekdays,contact_email,
                                        contact_phone,contact_name,description_of_activities,
                                        required_training,minimum_schooling_required,salary,
                                        compensation_type,benefits,practical_experience_required,
                                        status,keywords,exchange_id) 
                                        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['result' => true]);
}


//==========================================================================


function deleteJobExchange($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_job_exchanges WHERE exchange_id=?");
    $statement->execute([$_POST['exchange_id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function getJobOffer($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_offers WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    if ($data['usual_value']) {
        $data['usual_value'] = number_format($data['usual_value'], 2, ',', '.');
    }
    if ($data['discount_value']) {
        $data['discount_value'] = number_format($data['discount_value'], 2, ',', '.');
    }
    if ($data['discount_percentage']) {
        $data['discount_percentage'] = number_format($data['discount_percentage'], 1, ',', '.');
    }

    $rowCities = $pdo->query("SELECT a.city_id, a.city_name 
                              FROM tbl_cities a
                              LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                              WHERE a.state_id = '{$data['state_id']}'
                              ORDER BY b.state_id DESC, a.city_name", PDO::FETCH_ASSOC)->fetchAll();
    $cities = ['' => 'selecione...'] + array_column($rowCities, 'city_name', 'city_id');
    $cityDropdown = '';
    foreach ($cities as $code => $value) {
        $cityDropdown .= '<option value="' . $code . '">' . $value . '</option>';
    }
    $data['cities'] = $cityDropdown;

    return json_encode($data);
}


//==========================================================================


function searchCities($pdo): false|string
{
    $statement = $pdo->prepare("SELECT a.city_id, a.city_name
                                FROM tbl_cities a 
                                LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                                WHERE a.state_id=? 
                                ORDER BY b.state_id DESC, a.city_name");
    $statement->execute([$_POST['state'] ?? null]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    $data = '<option value="">Todas</option>';

    foreach ($rows as $row) {
        $data .= '<option value="' . $row['city_id'] . '">' . $row['city_name'] . '</option>\n';
    }

    $offices = json_decode(searchOffices($pdo));

    return json_encode([
        'cities' => $data,
        'offices' => $offices->offices
    ]);
}


//==========================================================================


function searchOffices($pdo): false|string
{
    $statement = $pdo->prepare("SELECT a.office
                                FROM tbl_cv_professional_experience a 
                                INNER JOIN tbl_curriculum_vitae b ON b.user_id = a.cv_user_id
                                INNER JOIN tbl_user c ON c.id = b.user_id
                                WHERE c.state_id=? AND c.city_id=?
                                ORDER BY a.office");
    $statement->execute([$_POST['state'] ?? null, $_POST['city'] ?? null]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    $data = '<option value="">Todas</option>';

    foreach ($rows as $row) {
        $data .= '<option value="' . $row['office'] . '">' . $row['office'] . '</option>\n';
    }

    return json_encode(['offices' => $data]);
}


//==========================================================================


function getAllProfessionals($pdo): false|string
{
    $length = $_POST['length'] ?? -1;
    $offset = $_POST['start'] ?? 0;
    $limit = $length >= 0 ? "LIMIT $length OFFSET $offset" : '';

    $statement = $pdo->prepare("SELECT name, office, create_date, id,
                                      DATE_FORMAT(create_date, '%d/%m/%Y') AS create_date_de
                               FROM tbl_professionals_views 
                               WHERE company_id = ?
                               $limit");
    $statement->execute([$_POST['company_id'] ?? null]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $data = [];
    foreach ($result as $row) {
        $data[] = [
            $row['name'],
            $row['office'],
            $row['create_date_de'],
            '<button class="btn btn-info btn-sm" onclick="check_professionals(' . $row['id'] . ')" title="Ver profissionais"><i class="fa fa-info-circle"></i> Ver profissionais</button>
             <button class="btn btn-danger btn-sm" onclick="delete_professional_view(' . $row['id'] . ')" title="Excluir pesquisa"><i class="fa fa-trash"></i></button>'
        ];
    }

    $output = [
        'draw' => $_POST['draw'] ?? 0,
        'recordsTotal' => count($data),
        'recordsFiltered' => count($data),
        'data' => $data
    ];

    return json_encode($output);
}


//==========================================================================


function getProfessional($pdo)
{
    $statement = $pdo->prepare("SELECT name, last_name, marital_status,
                                       IFNULL(photo, 'no-photo.jpg') AS photo,
                                       TIMESTAMPDIFF(YEAR, birth_date, NOW()) AS age
                                FROM tbl_curriculum_vitae 
                                WHERE user_id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Profissional não encontrado.']));
    }

    return json_encode($data);
}


//==========================================================================


function getLocaleByZipCode($pdo): false|string
{
    $zipCode = json_decode(findZipCode($_POST['zip_code']));

    $statement = $pdo->prepare("SELECT a.state_id, b.city_id 
                                      FROM tbl_states a 
                                      INNER JOIN tbl_cities b ON b.state_id = a.state_id
                                      WHERE a.state_code=? AND b.city_name=?");
    $statement->execute([$zipCode->state ?? null, $zipCode->city ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    $rowCities = $pdo->query("SELECT a.city_id, a.city_name 
                                    FROM tbl_cities a
                                    LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                                    WHERE a.state_id = '{$data['state_id']}'
                                    ORDER BY b.state_id DESC, a.city_name", PDO::FETCH_ASSOC)->fetchAll();
    $cities = ['' => 'selecione...'] + array_column($rowCities, 'city_name', 'city_id');
    $cityDropdown = '';
    foreach ($cities as $code => $value) {
        $cityDropdown .= '<option value="' . $code . '">' . $value . '</option>';
    }
    $data['cities'] = $cityDropdown;

    return json_encode($data);
}


//==========================================================================


function jobOffer($pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $companyUserId = $_POST['company_user_id'] ?? null;
    $productName = $_POST['product_name'] ?? null;
    $productType = $_POST['product_type'] ?? null;
    $productType2 = $_POST['product_type_2'] ?? null;
    $offerCategoryId = $_POST['offer_category_id'] ?? null;
    $usualValue = $_POST['usual_value'] ?? null;
    $discountValue = $_POST['discount_value'] ?? null;
    $discountPercentage = $_POST['discount_percentage'] ?? null;
    $photo = $_FILES['photo']['name'] ?? null;
    $secondPhoto = $_FILES['second_photo']['name'] ?? null;
    $thirdPhoto = $_FILES['third_photo']['name'] ?? null;
    $keywords = $_POST['keywords'] ?? null;
    $url = $_POST['url'] ?? null;
    $zipCode = $_POST['zip_code'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $email = $_POST['email'] ?? null;
    $comments = $_POST['comments'] ?? null;

    if (strlen($usualValue) > 0) {
        $usualValue = str_replace(['.', ','], ['', '.'], $usualValue);
    }
    if (strlen($discountValue) > 0) {
        $discountValue = str_replace(['.', ','], ['', '.'], $discountValue);
    }
    if (strlen($discountPercentage) > 0) {
        $discountPercentage = str_replace(['.', ','], ['', '.'], $discountPercentage);
    }

    if (!($photo and $secondPhoto and $thirdPhoto)) {
        $statement = $pdo->prepare("SELECT photo, second_photo, third_photo FROM tbl_offers WHERE id=?");
        $statement->execute([$id]);
        $offer = $statement->fetch(PDO::FETCH_ASSOC);
    }

    if ($photo) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);

        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $photo = null;
        }
    } else {
        $photo = $offer['photo'] ?? null;
    }
    if (isset ($_FILES['photo']['tmp_name'])) {
        move_uploaded_file($_FILES['photo']['tmp_name'], 'assets/uploads/' . $photo);
    }

    if ($secondPhoto) {
        $ext = pathinfo($secondPhoto, PATHINFO_EXTENSION);

        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['second_photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $secondPhoto = null;
        }
    } else {
        $secondPhoto = $offer['second_photo'] ?? null;
    }
    if (isset ($_FILES['second_photo']['tmp_name'])) {
        move_uploaded_file($_FILES['second_photo']['tmp_name'], 'assets/uploads/' . $secondPhoto);
    }

    if ($thirdPhoto) {
        $ext = pathinfo($thirdPhoto, PATHINFO_EXTENSION);

        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['third_photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $thirdPhoto = null;
        }
    } else {
        $thirdPhoto = $offer['third_photo'] ?? null;
    }
    if (isset ($_FILES['third_photo']['tmp_name'])) {
        move_uploaded_file($_FILES['third_photo']['tmp_name'], 'assets/uploads/' . $thirdPhoto);
    }

    $response = [];

    if (strlen($productName) == 0) {
        $response['product_name'] = 'O nome do produto é obrigatório.';
    } elseif (strlen($productName) > 255) {
        $response['product_name'] = 'O nome do produto deve conter até 255 caracteres.';
    }

    if (strlen($offerCategoryId) == 0) {
        $offerCategoryId = null;
        $productType = 'Featured';
    }
    if (strlen($usualValue) == 0) {
        $response['usual_value'] = 'O valor usual é obrigatório.';
    }

    if ($discountValue > $usualValue and !empty($usualValue)) {
        $response['discount_value'] = 'O valor de desconto não deve ser maior do que o valor usual.';
    }

    if (strlen($stateId) == 0) {
        $response['state_id'] = 'O estado é obrigatório.';
    }

    if (strlen($cityId) == 0) {
        $response['city_id'] = 'A cidade é obrigatória.';
    }

    if (strlen($keywords) > 65535) {
        $response['keywords'] = 'O campo de palavras-chave deve conter até 65535 caracteres.';
    } elseif (strlen($keywords) == 0) {
        $keywords = null;
    }

    if (strlen($phone) > 255) {
        $response['phone'] = 'O campo telefone deve conter até 255 caracteres.';
    }

    if (strlen($comments) > 0 and !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['email'] = 'O e-mail é inválido.';
    } elseif (strlen($email) > 255) {
        $response['email'] = 'O e-mail não pode ultrapassar 255 caracteres.';
    }

    if (strlen($comments) == 0) {
        $response['comments'] = 'A descrição do produto é obrigatória.';
    } elseif (strlen($comments) > 65535) {
        $response['comments'] = 'A descrição do produto deve conter até 65535 caracteres.';
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        $companyUserId,
        $productName,
        $productType,
        $productType2,
        $offerCategoryId,
        $usualValue,
        $discountValue,
        $discountPercentage,
        $photo,
        $secondPhoto,
        $thirdPhoto,
        $keywords,
        $url,
        $zipCode,
        $stateId,
        $cityId,
        $phone,
        $email,
        $comments,
        $id
    ];

    if (!empty($id)) {
        $statement = $pdo->prepare("UPDATE tbl_offers SET company_user_id=?,product_name=?,product_type=?,product_type_2=?,offer_category_id=?,usual_value=?,discount_value=?,discount_percentage=?,photo=?,second_photo=?,third_photo=?,keywords=?,url=?,zip_code=?,state_id=?,city_id=?,phone=?,email=?, comments=? WHERE id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_offers (company_user_id,product_name,product_type,product_type_2,offer_category_id,usual_value,discount_value,discount_percentage,photo,second_photo,third_photo,keywords,url,zip_code,state_id,city_id,phone,email,comments,id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['result' => true]);
}


//==========================================================================


function filterCities($pdo): false|string
{
    $statement = $pdo->prepare("SELECT a.city_id, a.city_name
                                FROM tbl_cities a 
                                LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                                WHERE a.state_id=? 
                                ORDER BY b.state_id DESC, a.city_name");
    $statement->execute([$_POST['state_id'] ?? null]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    $data = '<option value="">selecione...</option>';

    foreach ($rows as $row) {
        $data .= '<option value="' . $row['city_id'] . '">' . $row['city_name'] . '</option>\n';
    }

    return json_encode(['cities' => $data]);
}


//==========================================================================


function deleteJobOffer($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_offers WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function deleteOfferPhoto($pdo): false|string
{
    $field = htmlspecialchars($_POST['field']);

    $statement = $pdo->prepare("SELECT $field FROM tbl_offers WHERE id=?");
    $statement->execute([$_POST['id']]);
    $result = $statement->fetch();

    if (is_file('assets/uploads/' . $result[$field])) {
        unlink('assets/uploads/' . $result[$field]);
    }

    $statement = $pdo->prepare("UPDATE tbl_offers  SET $field = NULL WHERE id=?");
    $statement->execute([$_POST['id']]);

    return json_encode(['status' => true]);
}


//==========================================================================


function getProduct($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_products WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    return json_encode($data);
}


//==========================================================================


function editProduct($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_products WHERE category = 'Product' AND id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    $data['photo'] = BASE_URL . 'assets/uploads/' . ($data['photo'] ?? 'no-photo.jpg');
    $data['photo2'] = BASE_URL . 'assets/uploads/' . ($data['photo2'] ?? 'no-photo.jpg');
    $data['photo3'] = BASE_URL . 'assets/uploads/' . ($data['photo3'] ?? 'no-photo.jpg');

    return json_encode($data);
}

//==========================================================================

function saveDefaultProducts($pdo): false|string
{
    $companyUserId = $_SESSION['user']['id'];
    $productIds = $_POST['product_id'] ?? [0];
    $values = implode(', ', array_pad([], count($productIds), '?'));
    $statement = $pdo->prepare("DELETE FROM tbl_products WHERE category = 'Service' AND default_id IS NOT NULL AND default_id NOT IN ($values) AND company_user_id=?");
    $statement->execute(array_merge($productIds, [$companyUserId]));

    $statement = $pdo->prepare("SELECT * FROM tbl_default_products WHERE id IN ($values) AND name NOT IN 
                                (SELECT name FROM tbl_products WHERE category = 'Product' AND company_user_id = ?)");
    $statement->execute(array_merge($productIds, [$companyUserId]));
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
    if ($rows) {
        $values = implode(', ', array_pad([], count($rows), "(?, ?, 'Product', ?)"));
        $data = [];
        foreach ($rows as $row) {
            $data[] = $companyUserId;
            $data[] = $row['name'];
            $data[] = $row['id'];
        }
        $statement = $pdo->prepare("INSERT INTO tbl_products (company_user_id,name,category,default_id) VALUES $values");
        $statement->execute($data);
    }

    return json_encode(['status' => true]);
}

//==========================================================================

function saveProduct($pdo): false|string
{
    $companyUserId = $_SESSION['user']['id'];

    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? null;
    $category = 'Product'; // $_POST['category'] ?? null;
    $photo = $_FILES['photo']['name'] ?? null;
    $photo2 = $_FILES['photo2']['name'] ?? null;
    $photo3 = $_FILES['photo3']['name'] ?? null;
    $metaTitle = $_POST['meta_title'] ?? null;
    $metaKeyword = $_POST['meta_keyword'] ?? null;
    $metaDescription = $_POST['meta_description'] ?? null;

    $response = [];

    if (empty($companyUserId)) {
        $response['company_user_id'] = 'Usuário não logado.';
    }

    if (strlen($name ?? '') == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }

    /*if (strlen($category) == 0) {
        $response['category'] = 'A categoria é obrigatória.';
    } elseif ($category !== 'Product') {
        $response['category'] = 'A categoria é inválida.';
    }*/

    foreach (['photo' => $photo, 'photo2' => $photo2, 'photo3' => $photo3] as $field => $value) {
        if (strlen($value ?? '') > 0) {
            $ext = pathinfo($value, PATHINFO_EXTENSION);
            if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
                $response['media_' . $field] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
                $value = null;
            } else {
                $value = basename($value);
            }
        } else {
            $statement = $pdo->prepare("SELECT $field FROM tbl_products WHERE id=?");
            $statement->execute([$id]);
            $result = $statement->fetch(PDO::FETCH_ASSOC);
            $value = $result[$field] ?? null;
            $$field = $value;
        }
        if (!empty($_FILES[$field]['tmp_name']) and $value) {
            if (@move_uploaded_file($_FILES[$field]['tmp_name'], 'assets/uploads/' . $value) === false) {
                $response[$field] = 'Erro ao salvar a imagem.';
            }
        }
    }

    if (strlen($metaTitle ?? '') == 0) {
        $metaTitle = null;
    } elseif (strlen($metaTitle) > 255) {
        $response['meta_title'] = 'O nome deve conter até 255 caracteres.';
    }

    if (strlen($metaKeyword ?? '') == 0) {
        $metaKeyword = null;
    } elseif (strlen($metaKeyword) > 65535) {
        $response['meta_keyword'] = 'O nome deve conter até 65535 caracteres.';
    }

    if (strlen($metaDescription ?? '') == 0) {
        $metaDescription = null;
    } elseif (strlen($metaDescription) > 65535) {
        $response['meta_description'] = 'O nome deve conter até 65535 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $companyUserId,
        $name,
        $category,
        $photo,
        $photo2,
        $photo3,
        $metaTitle,
        $metaKeyword,
        $metaDescription,
    ];

    if ($id) {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_products SET company_user_id=?,name=?,category=?,photo=?,photo2=?,photo3=?,meta_title=?,meta_keyword=?,meta_description=? WHERE id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_products (company_user_id,name,category,photo,photo2,photo3,meta_title,meta_keyword,meta_description) VALUES (?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


//==========================================================================


function deleteProductPhoto($pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $photoId = $_POST['photo_id'] ?? null;
    if ($photoId === '1') {
        $photoId = '';
    }
    $photo = 'photo' . $photoId;

    $statement = $pdo->prepare("SELECT $photo AS photo FROM tbl_products WHERE id=?");
    $statement->execute([$id]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    try {
        $statement = $pdo->prepare("UPDATE tbl_products SET $photo = NULL WHERE category = 'Product' AND id=?");
        $statement->execute([$id]);
    } catch (Exception $e) {
        return json_encode(['erro' => 'Não foi possível excluir a foto.']);
    }
    if (is_file(BASE_URL . 'assets/uploads/' . $result['photo'])) {
        unlink(BASE_URL . 'assets/uploads/' . $result['photo']);
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function deleteProduct($pdo)
{
    $id = $_POST['id'] ?? null;

    $statement = $pdo->prepare("SELECT photo, photo2, photo3 FROM tbl_products WHERE id=?");
    $statement->execute([$id]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare("DELETE FROM tbl_products WHERE category = 'Product' AND id=?");
    $statement->execute([$id]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    if (is_file(BASE_URL . 'assets/uploads/' . $result['photo'])) {
        unlink(BASE_URL . 'assets/uploads/' . $result['photo']);
    }
    if (is_file(BASE_URL . 'assets/uploads/' . $result['photo2'])) {
        unlink(BASE_URL . 'assets/uploads/' . $result['photo2']);
    }
    if (is_file(BASE_URL . 'assets/uploads/' . $result['photo3'])) {
        unlink(BASE_URL . 'assets/uploads/' . $result['photo3']);
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function editService($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_products WHERE category = 'Service' AND id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    $data['photo'] = 'assets/uploads/' . ($data['photo'] ?? 'no-photo.jpg');

    return json_encode($data);
}

//==========================================================================

function saveDefaultServices($pdo): false|string
{
    $companyUserId = $_SESSION['user']['id'];
    $productIds = $_POST['product_id'] ?? [0];
    $values = implode(', ', array_pad([], count($productIds), '?'));
    $statement = $pdo->prepare("DELETE FROM tbl_products WHERE category = 'Service' AND default_service_id IS NOT NULL AND default_service_id NOT IN ($values) AND company_user_id=?");
    $statement->execute(array_merge($productIds, [$companyUserId]));

    $statement = $pdo->prepare("SELECT * FROM tbl_default_services WHERE id IN ($values) AND name NOT IN 
                                (SELECT name FROM tbl_products WHERE category = 'Service' AND company_user_id = ?)");
    $statement->execute(array_merge($productIds, [$companyUserId]));
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
    if ($rows) {
        $data = [];
        foreach ($rows as $row) {
            $data[] = $companyUserId;
            $data[] = $row['name'];
            $data[] = 'Service';
            $data[] = $row['id'];
        }
        $values = implode(', ', array_pad([], count($rows), "(?, ?, ?, ?)"));
        $statement = $pdo->prepare("INSERT INTO tbl_products (company_user_id,name,category,default_service_id) VALUES $values");
        $statement->execute($data);
    }

    return json_encode(['status' => true]);
}

//==========================================================================

function saveService($pdo): false|string
{
    $companyUserId = $_SESSION['user']['id'];

    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? null;
    $familyName = $_POST['family_name'] ?? null;
    $category = $_POST['category'] ?? null;
    $photo = $_FILES['photo']['name'] ?? null;
    $metaTitle = $_POST['meta_title'] ?? null;
    $metaKeyword = $_POST['meta_keyword'] ?? null;
    $metaDescription = $_POST['meta_description'] ?? null;

    $response = [];

    if (empty($companyUserId)) {
        $response['company_user_id'] = 'Usuário não logado.';
    }

    if (strlen($name ?? '') == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }

    if (strlen($familyName ?? '') == 0) {
        $response['family_name'] = 'A família é obrigatória.';
    } elseif (strlen($familyName) > 255) {
        $response['family_name'] = 'A família deve conter até 255 caracteres.';
    }

    if (strlen($category ?? '') == 0) {
        $response['category'] = 'A categoria é obrigatória.';
    } elseif ($category !== 'Service') {
        $response['category'] = 'A categoria é inválida.';
    }

    if (strlen($photo ?? '') > 0) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['media_photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $photo = null;
        } else {
            $photo = basename($photo, '.' . $ext);
        }
    } else {
        $statement = $pdo->prepare("SELECT photo FROM tbl_products WHERE id=?");
        $statement->execute([$id]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $photo = $result['photo'] ?? null;
    }

    if (!empty($_FILES['photo']['tmp_name']) and $photo) {
        if (@move_uploaded_file($_FILES['photo']['tmp_name'], 'assets/uploads/' . $photo) === false) {
            $response['photo'] = 'Erro ao salvar a imagem.';
        }
    }

    if (strlen($metaTitle ?? '') == 0) {
        $metaTitle = null;
    } elseif (strlen($metaTitle) > 255) {
        $response['meta_title'] = 'O nome deve conter até 255 caracteres.';
    }

    if (strlen($metaKeyword ?? '') == 0) {
        $metaKeyword = null;
    } elseif (strlen($metaKeyword) > 65535) {
        $response['meta_keyword'] = 'O nome deve conter até 65535 caracteres.';
    }

    if (strlen($metaDescription ?? '') == 0) {
        $metaDescription = null;
    } elseif (strlen($metaDescription) > 65535) {
        $response['meta_description'] = 'O nome deve conter até 65535 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $companyUserId,
        $name,
        $familyName,
        $category,
        $photo,
        $metaTitle,
        $metaKeyword,
        $metaDescription,
    ];

    if ($id) {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_products SET company_user_id=?,name=?,family_name=?,category=?,photo=?,meta_title=?,meta_keyword=?,meta_description=? WHERE id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_products (company_user_id,name,family_name,category,photo,meta_title,meta_keyword,meta_description) VALUES (?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


//==========================================================================


function deleteService($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_products WHERE category = 'Service' AND id=?");
    $statement->execute([$_POST['id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    return json_encode(['status' => true]);
}


//==========================================================================


function getCourse($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_courses WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    $statement = $pdo->prepare("SELECT * FROM tbl_courses_specializations WHERE knowledge_area_id=?");
    $statement->execute([$data['knowledge_area_id'] ?? null]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    $specializations = '<option value="">selecione...</option>';
    foreach ($rows as $row) {
        $specializations .= '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
    }

    $data['specializations'] = $specializations;

    if (strlen($data['usual_value']) > 0) {
        $data['usual_value'] = number_format($data['usual_value'], 2, ',', '.');
    }
    if (strlen($data['course_load']) > 0) {
        $data['course_load'] = date('H:i', strtotime($data['course_load']));
    }

    return json_encode($data);
}


//==========================================================================


function filterCourseSpecialization($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_courses_specializations WHERE knowledge_area_id=?");
    $statement->execute([$_POST['knowledge_area_id'] ?? null]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    $html = '<option value="" selected="">selecione...</option>';
    foreach ($rows as $row) {
        $html .= '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
    }

    $data = ['specializations' => $html];

    return json_encode($data);
}


//==========================================================================


function course($pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $companyId = $_POST['company_id'] ?? $_SESSION['user']['id'] ?? null;
    $knowledgeAreaId = $_POST['knowledge_area_id'] ?? null;
    $specializationId = $_POST['specialization_id'] ?? null;
    $type = $_POST['type'] ?? null;
    $usualValue = $_POST['usual_value'] ?? null;
    $courseLoad = $_POST['course_load'] ?? null;
    $email = $_POST['email'] ?? null;
    $keywords = $_POST['keywords'] ?? null;
    $description = $_POST['description'] ?? null;

    $response = [];

    if (strlen($knowledgeAreaId) == 0) {
        $response['knowledge_area_id'] = 'A área de conhecimento é obrigatória.';
    }
    if (strlen($specializationId) == 0) {
        $response['specialization_id'] = 'A especialiação/curso é obrigatório.';
    }
    if (strlen($type) == 0) {
        $response['type'] = 'O tipo é obrigatório.';
    }
    if (strlen($usualValue) > 0) {
        $usualValue = str_replace(['.', ','], ['', '.'], $usualValue);
    }
    if (strlen($courseLoad) > 0) {
        $courseLoad = date('H:i:s', strtotime($courseLoad . ':00'));
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['email'] = 'O e-mail é inválido.';
    } elseif (strlen($email) > 255) {
        $response['email'] = 'O e-mail não pode ultrapassar 255 caracteres.';
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        $companyId,
        $type,
        $knowledgeAreaId,
        $specializationId,
        $usualValue,
        $courseLoad,
        $email,
        $keywords,
        $description,
        $id
    ];

    if (!empty($id)) {
        $statement2 = $pdo->prepare("UPDATE tbl_courses SET company_id=?,type=?,knowledge_area_id=?,specialization_id=?,usual_value=?,course_load=?,email=?,keywords=?,description=? WHERE id=?");
    } else {
        $statement2 = $pdo->prepare("INSERT INTO tbl_courses (company_id,type,knowledge_area_id,specialization_id,usual_value,course_load,email,keywords,description,id) VALUES (?,?,?,?,?,?,?,?,?,?)");
    }
    $statement2->execute($data);

    return json_encode(['status' => true]);
}


//==========================================================================


function deleteCourse($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_courses WHERE id=?");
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
    }
    if (strlen($maximumWageClaim) > 0) {
        $maximumWageClaim = str_replace(['.', ','], ['', '.'], $maximumWageClaim);
    }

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
        strlen($userId) > 0 ? $userId : $_SESSION['user']['id']
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET summary=?,workday=?,form_of_hiring=?,minimum_hierarchical_level=?,maximum_hierarchical_level=?,minimum_wage_claim=?,maximum_wage_claim=?,meta_keyword=?,category_preferences=?  WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (summary,workday,form_of_hiring,minimum_hierarchical_level,maximum_hierarchical_level,minimum_wage_claim,maximum_wage_claim,meta_keyword,category_preferences,user_id) VALUES (?,?,?,?,?,?,?,?,?,?)");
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

    $data = [
        $linkedin,
        $twitter,
        $facebook,
        $instagram,
        $youTube,
        $googlePlus,
        $blog,
        strlen($userId) > 0 ? $userId : $_SESSION['user']['id']
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET linkedin=?,twitter=?,facebook=?,instagram=?,youtube=?,google_plus=?,blog=?  WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (linkedin,twitter,facebook,instagram,youtube,google_plus,blog,user_id) VALUES (?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}


//==========================================================================


function additionalInformation($pdo): false|string
{
    $userId = $_POST['user_id'] ?? null;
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
        strlen($userId) > 0 ? $userId : $_SESSION['user']['id']
    ];

    if (!empty($userId)) {
        $statement = $pdo->prepare("UPDATE tbl_curriculum_vitae SET abilities=?,driving_license_a=?,driving_license_b=?,driving_license_c=?,driving_license_d=?,driving_license_e=?,own_car=?,own_motorcycle=?,own_truck=?,other_own_vehicle=?,availability_for_travel=?,availability_for_relocation=?  WHERE user_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_curriculum_vitae (abilities,driving_license_a,driving_license_b,driving_license_c,driving_license_d,driving_license_e,own_car,own_motorcycle,own_truck,other_own_vehicle,availability_for_travel,availability_for_relocation,user_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['status' => true]);
}

function viewBudgetRequest($pdo)
{
    $statement = $pdo->prepare("SELECT a.product_name, a.state_id, a.city_id, 
                                       a.product_category, a.product_quantity,
                                       DATE_FORMAT(a.delivery_time, '%d/%m/%Y') AS delivery_time, 
                                       CONCAT('R$ ', FORMAT(a.funds_available_for_purchase, 2, 'de_DE')) AS funds_available_for_purchase, 
                                       a.payment_conditions, 
                                       a.product_details, 
                                       b.name, 
                                       IF(a.form_of_receipt = 'Contact', 'Contato', a.form_of_receipt) AS form_of_receipt, 
                                       IF(a.form_of_receipt = 'Contact', a.phone_receipt, a.email_receipt) AS receipt_value,
                                       c.state_name, d.city_name 
                                FROM tbl_budget_requests x
                                INNER JOIN tbl_budgets a ON a.id = x.budgeting_id
                                INNER JOIN tbl_user b ON b.id = a.purchaser_id
                                LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                LEFT JOIN tbl_cities d ON d.city_id = a.city_id AND d.state_id = c.state_id
                                WHERE x.id=? AND x.company_id=?");
    $statement->execute([$_POST['id'] ?? null, $_SESSION['user']['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Nenhum registro foi encontrado.']));
    }

    return json_encode($data);

}


//==========================================================================


function getJobOfferMedia($pdo, $id): array
{
    $statement = $pdo->prepare("SELECT * FROM tbl_offer_media WHERE offer_id=?");
    $statement->execute([$id]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
    $data = [];
    foreach ($rows as $row) {
        $data[] = [
            $row['number'],
            '<img src="' . BASE_URL . 'assets/uploads/' . $row['photo'] . '" width="50">',
            $row['description'],
            '<button type="button" class="btn btn-info btn-sm" onclick="edit_job_offer_media(' . $row['id'] . ')" title="Editar imagem"><i class="fa fa-pencil"></i></button>
             <button type="button" class="btn btn-danger btn-sm" onclick="delete_job_offer_media(' . $row['id'] . ')" title="Excluir imagem"><i class="fa fa-trash"></i></button>'
        ];
    }
    return $data;
}


//==========================================================================

function editJobOfferMedia($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_offer_media WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);
    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    return json_encode($data);
}


//==========================================================================

function saveJobOfferMedia($pdo): false|string
{
    $id = $_POST['media_id'] ?? null;
    $offerId = $_POST['id'] ?? null;
    $number = $_POST['media_number'] ?? null;
    $photo = $_FILES['media_photo']['name'] ?? null;
    $description = $_POST['media_description'] ?? null;

    $response = [];

    if (strlen($photo) > 0) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['media_photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $photo = null;
        } else {
            $photo = basename($photo, '.' . $ext);
        }
    } else {
        $statement = $pdo->prepare("SELECT photo FROM tbl_offer_media WHERE id=?");
        $statement->execute([$id]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $photo = $result['photo'] ?? null;
    }

    if (!empty($_FILES['media_photo']['tmp_name']) and $photo) {
        if (@move_uploaded_file($_FILES['media_photo']['tmp_name'], 'assets/uploads/' . $photo) === false) {
            $response['media_photo'] = 'Erro ao salvar a imagem.';
        }
    }

    if ($response) {
        return (json_encode($response));
    }

    if (strlen($description) == 0) {
        $description = null;
    }

    if (empty($id)) {
        $statement = $pdo->prepare('SELECT COUNT(*) FROM tbl_offer_media WHERE offer_id=?');
        $statement->execute([$offerId]);
        $number = $statement->fetchColumn() + 1;
    }

    $data = [
        $offerId,
        $number,
        $photo,
        $description
    ];

    if ($id) {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_offer_media SET offer_id=?, number=?, photo=?, description=? WHERE id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_offer_media (offer_id,number,photo,description) VALUES (?,?,?,?)");
    }
    $statement->execute($data);

    $media = getJobOfferMedia($pdo, $offerId);

    return json_encode(['media' => $media]);
}


//==========================================================================


function reorderJobOfferMedia($pdo): false|string
{
    $offerId = $_POST['offer_id'];

    $datas = $_POST['table-dnd'];
    $oldData = [];
    $newData = [];
    foreach ($datas as $k => $data) {
        $oldData[$k] = $data['oldData'];
        $newData[$data['oldData'] * (-1) - 1] = $data['newData'];
    }


    $bind = implode(',', array_pad([], count($oldData), '?'));
    $statement = $pdo->prepare("UPDATE tbl_offer_media SET number = number * (-1) - 1 WHERE offer_id=? AND number IN ($bind)");
    $statement->execute(array_values(array_merge([$offerId], $oldData)));


    foreach ($newData as $number_old => $number) {
        $statement = $pdo->prepare("UPDATE tbl_offer_media SET number=? WHERE offer_id=? AND number=?");
        $statement->execute([$number, $offerId, $number_old]);
    }

    $data = getJobOfferMedia($pdo, $offerId);

    return json_encode(['media' => $data]);
}


//==========================================================================


function deleteJobOfferMedia($pdo)
{
    $statement = $pdo->prepare("SELECT id, offer_id FROM tbl_offer_media WHERE id=?");
    $statement->execute([$_POST['id']]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    if (empty($result)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    $statement = $pdo->prepare("DELETE FROM tbl_offer_media WHERE id=?");
    $statement->execute([$result['id']]);

    $data = getJobOfferMedia($pdo, $result['offer_id']);

    return json_encode(['media' => $data]);
}

//==========================================================================

function getAllProfessionalsViews($pdo): false|string
{
    $length = $_POST['length'] ?? -1;
    $offset = $_POST['start'] ?? 0;
    $limit = $length >= 0 ? "LIMIT $length OFFSET $offset" : '';

//    parse_str($_POST['filter'], $filter);

    $statement = $pdo->prepare("SELECT name, office, create_date, id,
                                      DATE_FORMAT(create_date, '%d/%m/%Y') AS create_date_de
                               FROM tbl_professionals_views 
                               WHERE company_id = ?
                               $limit");
    $statement->execute([$_POST['company_id']]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $data = [];
    foreach ($result as $row) {
        $data[] = [
            $row['name'],
            $row['office'],
            $row['create_date_de'],
            '<button class="btn btn-info btn-sm" onclick="check_professionals(' . $row['id'] . ')" title="Ver profissionais"><i class="fa fa-info-circle"></i> Ver profissionais</button>
             <button class="btn btn-danger btn-sm" onclick="delete_professional_view(' . $row['id'] . ')" title="Excluir pesquisa"><i class="fa fa-trash"></i></button>'
        ];
    }

    $output = [
        'draw' => $_POST['draw'] ?? 0,
        'recordsTotal' => count($data),
        'recordsFiltered' => count($data),
        'data' => $data
    ];

    return json_encode($output);

}

//==========================================================================

function createProfessionalView($pdo): false|string
{
    $companyId = $_POST['company_id'] ?? null;
    $name = $_POST['name'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $office = $_POST['office'] ?? null;
    $officeName = $_POST['office_name'] ?? null;
    $keywords = $_POST['keywords'] ?? null;

    $response = [];

    if (strlen($name) == 0) {
        $response['name'] = 'O nome da nova pesquisa é obrigatório.';
    }
    if (strlen($stateId) == 0) {
        $stateId = null;
    }
    if (strlen($cityId) == 0) {
        $cityId = null;
    }
    if (strlen($office) == 0) {
        $office = null;
    }
    if (strlen($officeName) > 255) {
        $response['office_name'] = 'O cargo/função deve conter no máximo 255 caracteres.';
    } elseif (strlen($officeName) == 0) {
        $officeName = null;
    }
    if (strlen($keywords) > 255) {
        $response['keywords'] = 'As palavras-chave deve conter no máximo 255 caracteres.';
    } elseif (strlen($keywords) == 0) {
        $keywords = null;
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        $companyId,
        $name,
        $stateId,
        $cityId,
        $office,
        $officeName,
        $keywords
    ];

    $statement = $pdo->prepare("INSERT INTO tbl_professionals_views (company_id,name,state_id,city_id,office,office_name,keywords,create_date) VALUES (?,?,?,?,?,?,?,NOW())");
    $statement->execute($data);

    return json_encode(['status' => true]);
}

//==========================================================================

function deleteProfessionalView($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_professionals_views WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    return json_encode(['status' => true]);
}

//==========================================================================

function editJobBanner($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_advertisement WHERE adv_id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);
    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    return json_encode($data);
}

//==========================================================================

function saveJobBanner($pdo): false|string
{
    $id = $_POST['adv_id'] ?? null;
    $companyId = $_POST['company_id'] ?? $_SESSION['user']['id'] ?? null;
    $stateId = $_POST['state_id'] ?? $_SESSION['user']['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? $_SESSION['user']['city_id'] ?? null;
    $location = $_POST['adv_location'] ?? null;
    $type = $_POST['adv_type'] ?? null;
    $status = $_POST['adv_status'] ?? null;
    $url = $_POST['adv_url'] ?? null;
    $adsenseCode = $_POST['adv_adsense_code'] ?? null;
    $photo = $_FILES['adv_photo']['name'] ?? $_POST['adv_photo'] ?? null;

    $response = [];

    if (strlen($location) == 0) {
        $response['adv_location'] = 'O local de destaque é obrigatório.';
    }

    if (strlen($type) == 0) {
        $response['adv_type'] = 'O tipo é obrigatório.';
    }

    if ($type == 'Advertisement Image' and strlen($url) == 0) {
        $response['adv_url'] = 'A URL é obrigatória.';
    }

    if ($type == 'Adsense Code' and strlen($adsenseCode) == 0) {
        $response['adv_adsense_code'] = 'O c[odigo adsense é obrigatório.';
    }

    if ($_FILES['adv_photo']['tmp_name']) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);

        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['adv_photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $photo = null;
        }
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    if (isset($_FILES['adv_photo']['tmp_name'])) {
        move_uploaded_file($_FILES['adv_photo']['tmp_name'], 'assets/uploads/' . $photo);
    } else {
        $statement = $pdo->prepare("SELECT * FROM tbl_advertisement WHERE adv_id=?");
        $adv = $statement->execute([$id]);
        $photo = $adv['photo'] ?? $photo;
    }

    $data = [
        $companyId,
        $stateId,
        $cityId,
        $location,
        $type,
        $status,
        $url,
        $adsenseCode,
        $photo,
        $id
    ];
    foreach ($data as $k => $row) {
        if (strlen($row) == 0) {
            $data[$k] = null;
        }
    }

    if (!empty($id)) {
        $statement = $pdo->prepare("UPDATE tbl_advertisement SET company_id=?,state_id=?,city_id=?,adv_location=?,adv_type=?,adv_status=?,adv_url=?,adv_adsense_code=?,adv_photo=? WHERE adv_id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_advertisement (company_id,state_id,city_id,adv_location,adv_type,adv_status,adv_url,adv_adsense_code,adv_photo,adv_id) VALUES (?,?,?,?,?,?,?,?,?,?)");
    }
    $statement->execute($data);

    return json_encode(['result' => true]);
}

//==========================================================================


function deleteJobBanner($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_advertisement WHERE adv_id=?");
    $statement->execute([$_POST['id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    return json_encode(['status' => true]);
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
