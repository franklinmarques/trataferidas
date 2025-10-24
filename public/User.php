<?php

/**
 * @var PDO $pdo
 */

use App\Services\Container;
use Random\RandomException;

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
    case 'login':
        echo login($pdo);
        break;
    case 'forgetPassword':
        echo forgetPassword($pdo);
        break;
    case 'register':
        echo register($pdo);
        break;
    case 'findZipCode':
        echo findZipCode();
        break;
    case 'searchProducts':
        echo searchProducts($pdo);
        break;
    case 'searchCities':
        echo searchCities($pdo);
        break;
    case 'searchCitiesByName':
        echo searchCitiesByName($pdo);
        break;
    case 'checkOffer':
        echo checkOffer($pdo);
        break;
    case 'cvProfessionalExperience':
        echo cvProfessionalExperience($pdo);
        break;
    case 'cvAcademicTraining':
        echo cvAcademicTraining($pdo);
        break;
    case 'profile':
        echo profile($pdo);
        break;
    case 'saveProfile':
        echo saveProfile($pdo);
        break;
    case 'savePhotoVideo':
        echo savePhotoVideo($pdo);
        break;
    case 'saveInfo':
        echo saveInfo($pdo);
        break;
    case 'saveAccount':
        echo saveAccount($pdo);
        break;
    case 'deleteAccount':
        echo deleteAccount($pdo);
        break;
    case 'savePersonalData':
        echo savePersonalData($pdo);
        break;
    case 'saveReferences':
        echo saveReferences($pdo);
        break;
    case 'savePixKey':
        echo savePixKey($pdo);
        break;
    case 'stopBeingAnAffiliate':
        echo stopBeingAnAffiliate($pdo);
        break;
    case 'getLocalization':
        echo getLocalization($pdo);
        break;
    case 'getServiceModalImageContent':
        echo getServiceModalImageContent($pdo);
        break;
    case 'logout':
        logout($pdo);
        break;
    default:
        die;
}

//==========================================================================
function login($pdo = null): false|string
{
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    $response = [];

    if (strlen($email ?? '') == 0) {
        $response['email'] = 'O e-mail é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['email'] = 'O e-mail é inválido.';
    } elseif (strlen($email) > 255) {
        $response['email'] = 'O e-mail não pode ultrapassar 255 caracteres.';
    }

    if (strlen($password ?? '') == 0) {
        $response['password'] = 'A senha é obrigatória.';
    } elseif (strlen($password) > 255) {
        $response['password'] = 'A senha deve conter até 255 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=?");
    $statement->execute([$email]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($user) or !password_verify($password, $user['password'])) {
        $response['email'] = 'E-mail ou senha incorretos.';
    } elseif ($user['status'] !== 'Active') {
        $response['email'] = 'E-mail inativo, contate-nos para efetuar a ativação.';
    }

    if ($response) {
        return (json_encode($response));
    }
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name('trataferidas-uuid');
        session_start();
    }

    $_SESSION['user'] = $user;
    $container = new Container();
    $csrf = $container->get('csrf');
    $csrf::setCookie(isset($_POST['remember_me']) ? strtotime('+1 month') : 0);

    $statement = $pdo->prepare("SELECT * FROM tbl_system_access");
    $statement->execute();
    $total = $statement->rowCount();

    $statement = $pdo->prepare("INSERT INTO tbl_system_access (id,user_id,ip_address,user_agent,session_id,created_at) VALUES (?,?,?,?,?,NOW())");
    $statement->execute([$total + 1, $user['id'], $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'], session_id()]);

    $statement = $pdo->prepare("UPDATE tbl_patients SET service_date=NULL WHERE user_id=?");
    $statement->execute([$user['id']]);

    if (strlen($redirect = $_POST['redirect'] ?? '') == 0) {
        $redirect = match ($user['role']) {
            'Product Company', 'Service Company', 'Medical Center', 'Medicine Station' => 'area-da-empresa.php',
            'Professional' => 'about.php',
            'Affiliate' => 'area-do-afiliado.php',
//            'Contractor' => 'contratar-cuidador.php',
            'Customer', 'Purchaser' => 'disclaimer.php',
            default => 'index.php',
        };
    } elseif ($user['role'] == 'Contractor') {
        $redirect = 'index.php';
//        $redirect = 'contratar-cuidador.php';
    }

    return json_encode(['status' => true, 'redirect' => $redirect]);
}

//==========================================================================
function forgetPassword($pdo): false|string
{
    $email = $_POST['email'] ?? null;

    $response = [];

    if (strlen($email ?? '') == 0) {
        $response['email'] = 'O e-mail de recuperação é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['email'] = 'O e-mail de recuperação é inválido.';
    } elseif (strlen($email) > 255) {
        $response['email'] = 'O e-mail de recuperação não pode ultrapassar 255 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=?");
    $statement->execute([$email]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($user)) {
        $response['email'] = 'E-mail não cadastrado.';
    } elseif ($user['status'] !== 'Active') {
        $response['email'] = 'E-mail de recuperação inativo, contate-nos para efetuar a ativação.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $settings = $statement->fetch(PDO::FETCH_ASSOC);
    $receiveEmail = 'P&N - Profissionais & Negócios <' . ($settings['receive_email'] ?? 'contato@profissionaisenegocios.com.br') . '>';

    $to = $user['email'];
    $subject = 'Recuperação de senha';
    $message = '<h4>Clique no link abaixo para editar a sua nova senha:</h4>';
    $message .= '<p><a href="' . BASE_URL . 'password-recovery.php/?token=' . $user['token'] . '">' . BASE_URL . 'password-recovery.php/?token=' . $user['token'] . '</a></p>';

    $headers = "From: $receiveEmail\r\n" .
        "Reply-To: $receiveEmail\r\n" .
        'X-Mailer: PHP/' . phpversion() . "\r\n" .
        "MIME-Version: 1.0\r\n" .
        "Content-Type: text/html; charset=ISO-8859-1\r\n";

    if (!@mail($to, $subject, $message, $headers)) {
        return (json_encode(['email' => 'Erro ao enviar o e-mail de recuperação.']));
    }

    return json_encode(['status' => true]);
}

//==========================================================================


function register($pdo): false|string
{
    $role = $_POST['user_type'] ?? null;
    $familyOrService = match ($role) {
        'Professional' => $_POST['professional_service'] ?? null,
        'Affiliate' => $_POST['affiliate_service'] ?? null,
        'Product Company' => $_POST['product_family'] ?? null,
        'Service Company' => $_POST['service_family'] ?? null,
        default => null,
    };
    $name = $_POST['name'] ?? null;
//    $rg = $_POST['rg'] ?? null;
//    $cnpj = $_POST['cnpj'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;
    $confirmPassword = $_POST['confirm_password'] ?? null;
//    $source = $_POST['source'] ?? null;
    $zipCode = $_POST['zip_code'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
//    $neighborhood = $_POST['neighborhood'] ?? null;
    $referralAffiliateCode = $_POST['referral_affiliate_code'] ?? null;

    $response = [];

    if (!isset($_POST['terms_and_conditions'])) {
        $response['terms_and_conditions'] = 'Não é possiver efetuar o cadastro fora dos Termos de Uso.';
    }

    if (strlen($name ?? '') == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }

    if ($referralAffiliateCode) {
        $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
        $statement->execute([$referralAffiliateCode]);
        $count = $statement->rowCount();
        if ($count == 0) {
            $response['referral_affiliate_code'] = 'O Código do Afiliado Indicador é inválido.';
        }
    }

    if (strlen($zipCode ?? '')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_URL, "viacep.com.br/ws/$zipCode/json/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSLVERSION, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
        $resultZipCode = json_decode(curl_exec($ch));
        curl_close($ch);

        $uf = $resultZipCode->uf ?? null;
        $statement = $pdo->prepare("SELECT state_id FROM tbl_states WHERE state_code='$uf'");
        $statement->execute();
        $state = $statement->fetch(PDO::FETCH_ASSOC);
        $stateId = $state['state_id'] ?? null;

        $localidade = $resultZipCode->localidade ?? null;
        $statement = $pdo->prepare("SELECT city_id FROM tbl_cities WHERE state_id='$stateId' AND city_name='$localidade'");
        $statement->execute();
        $city = $statement->fetch(PDO::FETCH_ASSOC);
        $cityId = $city['city_id'] ?? null;

        if ($stateId and $cityId) {
            $address = $resultZipCode->logradouro;
            $complement = $resultZipCode->complemento ?: null;
            $neighborhood = $resultZipCode->bairro;
        } else {
            $address = null;
            $complement = null;
            $neighborhood = null;
            $response['zip_code'] = 'O CEP é inválido.';
        }
    } else {
        $zipCode = null;
        $address = null;
        $complement = null;
        $neighborhood = null;
//        $stateId = null;
//        $cityId = null;
    }

    if (empty($stateId)) {
        $response['state_id'] = 'O estado é obrigatório.';
    }

    if (empty($cityId)) {
        $response['city_id'] = 'A cidade é obrigatória.';
    }

//    if (strlen($neighborhood) == 0) {
//        $response['neighborhood'] = 'O bairro é obrigatório.';
//    } elseif (strlen($neighborhood) > 255) {
//        $response['neighborhood'] = 'O bairro deve conter até 255 caracteres.';
//    }

//    if (strlen($rg) == 0 or $role == 'Company') {
//        $rg = null;
//    }

//    if (strlen($cnpj) == 0) {
//        $cnpj = null;
//    }

    if (strlen($phone ?? '') > 50) {
        $response['phone'] = 'O campo telefone deve conter até 50 caracteres.';
    }

    if (strlen($email ?? '') == 0) {
        $response['email'] = 'O e-mail é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['email'] = 'O e-mail é inválido.';
    } elseif (strlen($email) > 255) {
        $response['email'] = 'O e-mail não pode ultrapassar 255 caracteres.';
    } else {
        $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=?");
        $statement->execute([$email]);
        $count = $statement->rowCount();
        if ($count > 0) {
            $response['email'] = 'O e-mail digitado já está em uso.';
        }
    }

    if (strlen($password ?? '') == 0) {
        $response['password'] = 'A senha é obrigatória.';
    } elseif (strlen($password) > 255) {
        $response['password'] = 'A senha deve conter até 255 caracteres.';
    }

    if (strlen($confirmPassword ?? '') == 0) {
        $response['confirm_password'] = 'A confirmação de senha é obrigatória.';
    } elseif (strlen($confirmPassword) > 255) {
        $response['confirm_password'] = 'A confirmação de senha deve conter até 255 caracteres.';
    } elseif ($confirmPassword !== $password) {
        $response['confirm_password'] = 'A confirmação de senha deve ser igual ao campo senha.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $name,
        $zipCode,
        $stateId,
        $cityId,
        $neighborhood,
        $address,
        $complement,
//        $rg,
//        $cnpj,
        $email,
        password_hash($password, PASSWORD_ARGON2I),
        $phone,
//        $source,
        $role,
        $familyOrService,
        $referralAffiliateCode,
        0,
        'Active',
        uniqid()
    ];

    $statement = $pdo->prepare("INSERT INTO tbl_user (name,zip_code,state_id,city_id,neighborhood,address,complement,email,password,phone,role,family_or_service,referral_affiliate_code,plan,status,token,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())");
    $statement->execute($data);
    $id = $pdo->lastInsertId();

    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute([$id]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $settings = $statement->fetch(PDO::FETCH_ASSOC);
    $welcome_message = match ($role) {
        'Professional' => $settings['professional_welcome_message'],
        'Affiliate' => $settings['affiliate_welcome_message'],
        'Contractor' => $settings['contractor_welcome_message'],
        'Product Company', 'Service Company', 'Other Company', 'Medical Center', 'Medicine Station' => $settings['company_welcome_message'],
        default => null,
    };

    if (!empty($user)) {
        $_SESSION['user'] = $user;

        $statement = $pdo->prepare("SELECT welcome_message, welcome_image FROM tbl_settings WHERE id=1");
        $statement->execute();
        $settings = $statement->fetch(PDO::FETCH_ASSOC);
        /*if ($user['phone'] && $settings['welcome_message']) {
            $curl = curl_init();
            $dirname = $_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/' . $settings['welcome_image'];
            $phone = '55' . $user['phone'];
            if (is_file($dirname)) {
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
                        'mensagem' => $settings['welcome_message'],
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
                        'mensagem' => $settings['welcome_message'],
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
        }*/
    }

    return json_encode(['status' => !empty($user), 'name' => $user['name'] ?? null, 'role' => $user['role'] ?? null, 'gender' => $user['gender'] ?? null, 'message' => $welcome_message]);
}

//==========================================================================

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


//==========================================================================
function findZipCode(): false|string
{
    $formatedZipCode = preg_replace("/[^0-9\-]/", "", ($_POST['zip_code'] ?? ''));

    if (strlen($formatedZipCode ?? '') == 0) {
        return json_encode(['erro' => 'O CEP é obrigatório.']);
    }

    if (!preg_match('/^[0-9]{5}-[0-9]{3}$/', $formatedZipCode)) {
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
function searchProducts($pdo): false|string
{
    $cg = $_GET['cg'];
    $lt = $_GET['lt'];

    $expr = $lt === '#' ? '\W' : $lt;
    $statement = $pdo->prepare("SELECT s.product_name
                                FROM (SELECT offer_category_id, product_name
                                      FROM tbl_offers
                                      UNION
                                      SELECT offer_category_id, SUBSTRING_INDEX(keywords, ',', 1) AS product_name
                                      FROM tbl_offers
                                      UNION
                                      SELECT offer_category_id, SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ',', 2), ',', -1) AS product_name
                                      FROM tbl_offers
                                      UNION
                                      SELECT offer_category_id, SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ',', 3), ',', -1) AS product_name
                                      FROM tbl_offers
                                      UNION
                                      SELECT offer_category_id, SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ',', 4), ',', -1) AS product_name
                                      FROM tbl_offers) s
                                LEFT JOIN tbl_offer_category t ON t.offer_category_id = s.offer_category_id
                                WHERE s.product_name IS NOT NULL
                                      AND s.product_name REGEXP ?
                                      AND (t.offer_category_name = ? OR CHAR_LENGTH('$cg') = 0)
                                GROUP BY s.product_name
                                ORDER BY s.product_name");
    $statement->execute(['^' . $expr, $cg]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $products = '<option value="">Selecione o tipo/nome de produto ou palavra-chave</option>';

    foreach ($result as $row) {
        $products .= '<option value="' . $row['product_name'] . '">' . $row['product_name'] . '</option>';
    }

    if ($lt and isset($result[0]['product_name'])) {
        $product = $result[0]['product_name'];
    } else {
        $product = '';
    }

    return json_encode(['products' => $products, 'product' => $product]);
}

//==========================================================================
function searchCities($pdo): false|string
{
    $id = $_GET['id'] ?? null;
    $uf = $_GET['uf'] ?? null;

    if ($uf === '1') {
        $statement = $pdo->prepare('SELECT city_name 
                                FROM tbl_cities
                                ORDER BY city_name');
        $statement->execute();
    } else {
        $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                FROM tbl_cities a
                                INNER JOIN tbl_states b ON b.state_id = a.state_id
                                LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                WHERE b.state_id=? OR b.state_code=? 
                                ORDER BY c.state_id DESC, a.city_name');
        $statement->execute([$id, $uf]);
    }
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $cities = '<option value="">Cidade</option>';
    foreach ($result as $row) {
        $cities .= '<option value="' . $row['city_id'] . '">' . $row['city_name'] . '</option>';
    }

    return json_encode(['cities' => $cities]);
}

//==========================================================================
function searchCitiesByName($pdo): false|string
{
    $uf = $_GET['uf'] ?? null;

    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                FROM tbl_cities a
                                INNER JOIN tbl_states b ON b.state_id = a.state_id
                                LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                WHERE b.state_code=? 
                                ORDER BY c.state_id DESC, a.city_name');
    $statement->execute([$uf]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $cities = '<option value="">Todas</option>';
    foreach ($result as $row) {
        $cities .= '<option value="' . $row['city_name'] . '">' . $row['city_name'] . '</option>';
    }

    return json_encode(['cities' => $cities]);
}

//==========================================================================
function checkOffer($pdo): false|string
{
    $statement = $pdo->prepare('SELECT * FROM tbl_offers WHERE id=?');
    $statement->execute([$_GET['id']]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    $contact = [];
    if (!empty($result['phone'])) {
        $contact[] = '<a href="https://' . str_replace(['http://', 'https://'], '', $result['url']) . '" target="_blank"><u>' . $result['url'] . '</u></a>';
    }
    if (!empty($result['phone'])) {
        $contact[] = '<i class="fa fa-phone"></i> <a href="tel:' . $result['phone'] . '"><u>' . $result['phone'] . '</u></a>';
    }
    if (!empty($result['email'])) {
        $contact[] = '<i class="fa fa-envelope"></i> <a href="mailto:' . $result['email'] . '"><u>' . $result['email'] . '</u></a>';
    }

    $data = [
        'discount_percentage' => 'Desconto de -' . round($result['discount_percentage']) . '%',
        'photo' => BASE_URL . '/assets/uploads/' . $result['photo'],
        'second_photo' => BASE_URL . '/assets/uploads/' . $result['second_photo'],
        'third_photo' => BASE_URL . '/assets/uploads/' . $result['third_photo'],
        'usual_value' => number_format($result['usual_value'], 2, ',', '.'),
        'discounted_value' => number_format($result['usual_value'] - $result['discount_value'], 2, ',', '.'),
        'product_name' => $result['product_name'],
        'comments' => $result['comments'] ?? '<span class="text-muted">Nenhuma descrição disponível</span>',
        'text_contact' => implode('<br>', $contact)
    ];

    return json_encode($data);
}


//==========================================================================
function cvProfessionalExperience($pdo): false|string
{
    if (!empty($_POST['id'])) {
        $statement = $pdo->prepare("UPDATE tbl_cv_professional_experience SET cv_user_id=?, company_name=? WHERE id=?");
        $statement->execute([$_SESSION['user']['id'] ?? 1, $_POST['company_name'], $_POST['id']]);
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_cv_professional_experience (cv_user_id, company_name, city, state, 
                                            country, start_month, start_year, salary, office) VALUES (?,?,?,?,?,?,?,?,?)");
        $statement->execute([$_SESSION['user']['id'] ?? 1, $_POST['company_name'], '', '', '', '', '', '', '']);
    }

    return json_encode(['status' => true]);
}

//==========================================================================
function cvAcademicTraining($pdo): false|string
{
    if (!empty($_POST['id'])) {
        $statement = $pdo->prepare("UPDATE tbl_cv_academic_training SET cv_user_id=?, institution_name=? WHERE id=?");
        $statement->execute([$_SESSION['user']['id'] ?? 1, $_POST['institution_name'], $_POST['id']]);
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_cv_academic_training (cv_user_id, institution_name, start_year, 
                                      country, start_month, state, city) VALUES (?,?,?,?,?,?,?)");
        $statement->execute([$_SESSION['user']['id'] ?? 1, $_POST['institution_name'], '', '', '', '', '']);
    }

    return json_encode(['status' => true]);
}

//==========================================================================
function cvLanguage($pdo): false|string
{
    if (!empty($_POST['id'])) {
        $statement = $pdo->prepare("UPDATE tbl_cv_languages SET cv_user_id=?, language=?, level=? WHERE id=?");
        $statement->execute([$_SESSION['user']['id'] ?? 1, $_POST['language'], $_POST['level'], $_POST['id']]);
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_cv_languages (cv_user_id, language, level) VALUES (?,?,?)");
        $statement->execute([$_SESSION['user']['id'] ?? 1, $_POST['language'], $_POST['level']]);
    }

    return json_encode(['status' => true]);
}

//==========================================================================
function profile($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute([$_POST['id']]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                FROM tbl_cities a
                                INNER JOIN tbl_states b ON b.state_id = a.state_id
                                LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                WHERE b.state_id=?
                                ORDER BY c.state_id DESC, a.city_name');
    $statement->execute([$data['state_id']]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $cities = '<option value="" ' . (empty($data['city_id']) ? 'selected' : '') . '>Cidade</option>';
    foreach ($result as $row) {
        $cities .= '<option value="' . $row['city_id'] . '" ' . ($data['city_id'] == $row['city_id'] ? 'selected' : '') . '>' . $row['city_name'] . '</option>';
    }
    $data['cities'] = $cities;

    return json_encode($data);
}

function saveProfile($pdo)
{
    $id = $_SESSION['user']['id'] ?? null;
    if (empty($id)) {
        die;
    }
    $name = $_POST['name'] ?? null;
    $photo = $_FILES['photo']['name'] ?? null;
    $video = $_FILES['video']['name'] ?? null;

    $response = [];

    if (strlen($name ?? '') == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }

    if (strlen($photo ?? '') > 0) {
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

    if (strlen($video ?? '') > 0) {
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
        $name,
        $photo,
        $video,
        $id,
    ];

    $statement = $pdo->prepare("UPDATE tbl_user SET name=?, photo=?, video=?, updated_at=NOW() WHERE id=?");
    $statement->execute($data);

    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute([$id]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    $_SESSION['user'] = $user;

    return json_encode(['status' => true]);
}


/**
 * @throws RandomException
 */
function savePhotoVideo($pdo)
{
    $photo = $_FILES['photo']['name'] ?? null;
    $video = $_FILES['video']['name'] ?? null;

    $response = [];
    $id = $_SESSION['user']['id'] ?? null;
    if (is_null($id)) {
        die;
    }

    $prefix = match ($_SESSION['user']['role'] ?? null) {
        'Professional' => 'fp',
        'Product Company' => 'lp',
        'Service Company' => 'ls',
        default => '',
    };

    if (strlen($photo ?? '') > 0) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $response['photo'] = 'Você deve fazer o upload de arquivos jpg, jpeg, gif ou png.';
            $photo = null;
        } else {
//            $photo = basename($photo);
            $photo = $prefix . strtotime('now') . '_' . bin2hex(random_bytes(10)) . '.' . $ext;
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

    if (strlen($video ?? '') > 0) {
        $ext = pathinfo($video, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['mp4', 'avi', 'mpeg', 'mpg', 'mov', 'wmv', 'flv', 'ogg'])) {
            $response['video'] = 'Você deve fazer o upload de arquivos mp4, avi, mpeg, mpg,mov, wmv, flv, ogg.';
            $video = null;
        } else {
//            $video = basename($video);
            $video = $prefix . strtotime('now') . '_' . bin2hex(random_bytes(10)) . '.' . $ext;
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


//==========================================================================
function saveInfo($pdo)
{
    $id = $_SESSION['user']['id'] ?? null;
    if (empty($id)) {
        die;
    }
    $statement = $pdo->prepare("SELECT role FROM tbl_user WHERE id=?");
    $statement->execute([$id]);
    $actualUser = $statement->fetch(PDO::FETCH_ASSOC);

    $role = $actualUser['role'];
    $name = $_POST['name'] ?? null;
    $zipCode = $_POST['zip_code'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $neighborhood = $_POST['neighborhood'] ?? null;
    $source = $_POST['source'] ?? null;
    $motherName = $_POST['mother_name'] ?? null;
//    $cnpj = $_POST['cnpj'] ?? null;
    $rg = $_POST['rg'] ?? null;
//    $rgExpeditionDate = $_POST['expedition_date'] ?? null;
    $rgEmitterOrgan = $_POST['emitter_organ'] ?? null;
    $rgEitterStateId = $_POST['emitter_state_id'] ?? null;

    $response = [];

    if (strlen($zipCode ?? '') > 0) {
        $zipCode = preg_replace("/[^0-9\-]/", "", $zipCode);
//        if (preg_match('/^\d{5}-\d{3}$/', $zipCode) == false) {
//            $response['zip_code'] = 'O CEP deve conter um formato válido.';
//        }
    } else {
        $response['zip_code'] = 'O CEP é obrigatório.';
    }

    if ($role == 'Company Product' || $role == 'Company Service') {
        /*if (strlen($cnpj) == 0) {
            $response['cnpj'] = 'O CNPJ é obrigatório.';
        }*/
        $rg = null;
    } elseif ($role == 'Contractor') {
        $cnpj = null;
    }

    if (strlen($source ?? '') == 0) {
        $source = null;
    }

    if (strlen($motherName ?? '') == 0) {
        $motherName = null;
    }

    if (strlen($rg ?? '') == 0) {
        $rg = null;
    }

//    if (strlen($rgExpeditionDate) == 0) {
//        $rgExpeditionDate = null;
//    } else {
//        $rgExpeditionDate = date('Y-m-d', strtotime(str_replace('/', '-', $rgExpeditionDate)));
//    }

    if (strlen($rgEmitterOrgan ?? '') == 0) {
        $rgEmitterOrgan = null;
    }

    if (strlen($rgEitterStateId ?? '') == 0) {
        $rgEitterStateId = null;
    }

    if (strlen($phone ?? '') > 50) {
        $response['phone'] = 'O campo telefone deve conter até 50 caracteres.';
    }

    if (strlen($neighborhood ?? '') == 0) {
        $neighborhood = null;
    } elseif (strlen($neighborhood ?? '') > 255) {
        $response['neighborhood'] = 'O bairro deve conter até 255 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_URL, "viacep.com.br/ws/$zipCode/json/");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSLVERSION, 3);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
    $result = json_decode(curl_exec($ch));
    curl_close($ch);

    $zipCodeCity = null;
    $zipCodeState = null;
    if (isset($result->erro) or !isset($result->cep)) {
        $response['zip_code'] = 'O CEP não foi encontrado.';
    } else {
        $zipCodeCity = $result->localidade;
        $zipCodeState = $result->uf;
    }

    $statement = $pdo->prepare("SELECT a.city_id, b.state_id 
                                FROM tbl_cities a 
                                INNER JOIN tbl_states b ON b.state_id = a.state_id 
                                WHERE a.city_name=? AND b.state_code=?");
    $statement->execute([$zipCodeCity, $zipCodeState]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    if (empty($cityId) and !empty($result['city_id'])) {
        $cityId = $result['city_id'];
    }
    if (empty($stateId) and !empty($result['state_id'])) {
        $stateId = $result['state_id'];
    }

//    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
//    $statement->execute([$id]);
//    $actualUser = $statement->fetch(PDO::FETCH_ASSOC);

    $data = [
        $name,
        $zipCode,
        $phone,
        $stateId,
        $cityId,
        $neighborhood,
        $source,
//        $role === 'Contractor' ? $motherName : $actualUser['mother_name'],
//        $role === 'Company' ? $cnpj : $actualUser['cnpj'],
//        $role === 'Contractor' ? $rg : $actualUser['rg'],
//        $role === 'Contractor' ? $rgExpeditionDate : $actualUser['expedition_date'],
//        $role === 'Contractor' ? $rgEmitterOrgan : $actualUser['emitter_organ'],
//        $role === 'Contractor' ? $rgEitterStateId : $actualUser['emitter_state_id'],
        $id,
    ];

//    $statement = $pdo->prepare("UPDATE tbl_user SET zip_code=?, phone=?, state_id=?, city_id=?, neighborhood=?,
//                                source=?, mother_name=?, cnpj=?, rg=?, expedition_date=?, emitter_organ=?,
//                                emitter_state_id=? WHERE id=?");
    $statement = $pdo->prepare("UPDATE tbl_user SET name=?, zip_code=?, phone=?, state_id=?, city_id=?, neighborhood=?, source=? WHERE id=?");
    $statement->execute($data);

    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute([$id]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    $_SESSION['user'] = $user;

    return json_encode(['status' => true]);
}

//==========================================================================
function saveAccount($pdo)
{
    $id = $_SESSION['user']['id'] ?? null;
    if (empty($id)) {
        die;
    }
    $email = $_POST['email'] ?? null;
    $editPassword = $_POST['edit_password'] ?? null;
    $password = $_POST['password'] ?? null;
    $confirmPassword = $_POST['confirm_password'] ?? null;

    $response = [];

    if (strlen($email ?? '') == 0) {
        $response['email'] = 'O e-mail é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['email'] = 'O e-mail é inválido.';
    } elseif (strlen($email ?? '') > 255) {
        $response['email'] = 'O e-mail não pode ultrapassar 255 caracteres.';
    } else {
        $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email = ? AND id != ?");
        $statement->execute([$email, $id]);
        $count = $statement->rowCount();
        if ($count > 0) {
            $response['email'] = 'O e-mail digitado já está em uso.';
        }
    }

    if ($editPassword and strlen($password ?? '') == 0) {
        $response['password'] = 'A senha é obrigatória.';
    } elseif (strlen($password ?? '') > 255) {
        $response['password'] = 'A senha deve conter até 255 caracteres.';
    }

    if ($editPassword and strlen($confirmPassword ?? '') == 0) {
        $response['confirm_password'] = 'A confirmação de senha é obrigatória.';
    } elseif (strlen($confirmPassword ?? '') > 255) {
        $response['confirm_password'] = 'A confirmação de senha deve conter até 255 caracteres.';
    } elseif ($confirmPassword !== $password ?? '') {
        $response['confirm_password'] = 'A confirmação de senha deve ser igual ao campo senha.';
    }

    if ($response) {
        return (json_encode($response));
    }

    if ($editPassword) {
        $data = [
            $email,
            password_hash($password, PASSWORD_ARGON2I),
            $id,
        ];
        $statement = $pdo->prepare("UPDATE tbl_user SET email=?, password=? WHERE id=?");
    } else {
        $data = [
            $email,
            $id,
        ];
        $statement = $pdo->prepare("UPDATE tbl_user SET email=? WHERE id=?");
    }
    $statement->execute($data);

    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute([$id]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    $_SESSION['user'] = $user;

    return json_encode(['status' => true]);
}

//==========================================================================
function deleteAccount($pdo): false|string
{
    if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
        http_response_code(405);
        return json_encode(['status' => false, 'message' => 'Método não permitido.']);
    }
    $statement = $pdo->prepare("DELETE FROM tbl_user WHERE id=?");
    $statement->execute([$_SESSION['user']['id']]);
    return json_encode(['status' => true]);
}

//==========================================================================
function savePersonalData($pdo): false|string
{
    $id = $POST['id'] ?? $_SESSION['user']['id'] ?? null;
    $name = $_POST['name'] ?? null;
    $cnpj = $_POST['cnpj'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $rg = $_POST['rg'] ?? null;
    $expeditionDate = $_POST['expedition_date'] ?? null;
    $emitterOrgan = $_POST['emitter_organ'] ?? null;
    $emitterStateId = $_POST['emitter_state_id'] ?? null;
    $motherName = $_POST['mother_name'] ?? null;
    $address = $_POST['address'] ?? null;
    $addressNumber = $_POST['address_number'] ?? null;
    $neighborhood = $_POST['neighborhood'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $zipCode = $_POST['zip_code'] ?? null;
    $companyUrl = $_POST['company_url'] ?? null;
    $email = $_POST['email'] ?? ($_SESSION['user']['email'] ?? null);
    $professionalRegistration = $_POST['professional_registration'] ?? null;
    $regulatoryBody = $_POST['regulatory_body'] ?? null;
    $wannaBeAnAffiliate = $_POST['wanna_be_an_affiliate'] ?? null;

    $response = [];

    if (strlen($name ?? '') == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name ?? '') > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }

    if ($expeditionDate) {
        $expeditionDate = date('Y-m-d', strtotime(str_replace('/', '-', $expeditionDate)));
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $name,
        $cnpj,
        $phone,
        $rg,
        $expeditionDate,
        $emitterOrgan,
        $emitterStateId,
        $motherName,
        $address,
        $addressNumber,
        $neighborhood,
        $cityId,
        $stateId,
        $zipCode,
        $companyUrl,
        $email,
        $professionalRegistration,
        $regulatoryBody,
        $wannaBeAnAffiliate,
        $id
    ];

    $statement2 = $pdo->prepare("SELECT name, cnpj, phone, rg, expedition_date, emitter_organ, 
                                        emitter_state_id, mother_name, address, address_number, 
                                        neighborhood, city_id, state_id, zip_code, company_url, 
                                        email, professional_registration, regulatory_body, 
                                        wanna_be_an_affiliate
                                 FROM tbl_user WHERE id=?");
    $statement2->execute([$id]);
    $oldUser = array_values($statement2->fetch(PDO::FETCH_ASSOC));

    foreach ($data as $k => $row) {
        if (is_null($row) and !empty($oldUser[$k])) {
            $data[$k] = $oldUser[$k];
        } elseif (strlen($row ?? '') == 0) {
            $data[$k] = null;
        }
    }

    $statement1 = $pdo->prepare("UPDATE tbl_user SET name=?, cnpj=?, phone=?, rg=?, expedition_date=?, 
                    emitter_organ=?, emitter_state_id=?, mother_name=?, address=?, address_number=?, 
                    neighborhood=?,  city_id=?, state_id=?, zip_code=?, company_url=?, email=?, 
                    professional_registration=?,  regulatory_body=?, wanna_be_an_affiliate=?, updated_at=NOW() 
                WHERE id=?");
    $statement1->execute($data);

    $statement2 = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement2->execute([$id]);
    $user = $statement2->fetch(PDO::FETCH_ASSOC);

    $_SESSION['user'] = $user;

    return json_encode(['status' => true]);
}

//==========================================================================

function saveReferences($pdo): false|string
{
    $id = $_POST['id'] ?? null;
    $userId = $_SESSION['user']['id'] ?? null;
    $name = $_POST['contact_name'] ?? null;
    $name2 = $_POST['contact_name_2'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $phone2 = $_POST['phone_2'] ?? null;
    $email = $_POST['email'] ?? null;
    $email2 = $_POST['email_2'] ?? null;
    $workingPeriod = $_POST['working_period'] ?? null;
    $workingPeriod2 = $_POST['working_period_2'] ?? null;
    $descriptionOfActivitiesCarriedOut = $_POST['description_of_activities_carried_out'] ?? null;
    $descriptionOfActivitiesCarriedOut2 = $_POST['description_of_activities_carried_out_2'] ?? null;

    $data = [
        $userId,
        $name,
        $name2,
        $phone,
        $phone2,
        $email,
        $email2,
        $workingPeriod,
        $workingPeriod2,
        $descriptionOfActivitiesCarriedOut,
        $descriptionOfActivitiesCarriedOut2,
    ];

    if ($id) {
        $data[] = $id;
        $statement1 = $pdo->prepare("UPDATE tbl_professional_references 
                                    SET user_id=?,contact_name=?, contact_name_2=?, 
                                        phone=?, phone_2=?, email=?, email_2=?, 
                                        working_period=?, working_period_2=?,
                                        description_of_activities_carried_out=?,
                                        description_of_activities_carried_out_2=?, 
                                        updated_at=NOW() 
                                    WHERE id=?");
    } else {
        $statement1 = $pdo->prepare("INSERT INTO tbl_professional_references 
                                        (user_id, contact_name, contact_name_2, 
                                        phone, phone_2, email, email_2, 
                                        working_period, working_period_2,
                                        description_of_activities_carried_out,
                                        description_of_activities_carried_out_2, 
                                        created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())");
    }
    $statement1->execute($data);

    return json_encode(['status' => true]);
}

//==========================================================================

function savePixKey(mixed $pdo): false|string
{
    $userId = $_SESSION['user']['id'] ?? null;
    if (empty($userId)) {
        die;
    }
    $pixKey = $_POST['pix_key'] ?? null;
    $statement1 = $pdo->prepare("UPDATE tbl_user SET pix_key=?, updated_at=NOW() WHERE id=?");
    $statement1->execute([$pixKey, $userId]);

    $_SESSION['user']['pix_key'] = $pixKey;

    return json_encode(['status' => true]);
}

//==========================================================================

function stopBeingAnAffiliate(mixed $pdo): false|string
{
    $userId = $_SESSION['user']['id'] ?? null;
    if (empty($userId)) {
        die;
    }
    $statement1 = $pdo->prepare("UPDATE tbl_user SET wanna_be_an_affiliate=?, updated_at=NOW() WHERE id=?");
    $statement1->execute([null, $userId]);

    $statement1 = $pdo->prepare("UPDATE tbl_user SET referral_affiliate_code=?, updated_at=NOW() WHERE referral_affiliate_code=?");
    $statement1->execute([null, $userId]);

    $_SESSION['user']['wanna_be_an_affiliate'] = null;

    return json_encode(['status' => true]);
}

//==========================================================================
function getLocalization($pdo): false|string
{
    $result = (object)$_POST;
    $statement = $pdo->prepare("SELECT * FROM tbl_states WHERE state_name = ?");
    $statement->execute([$result->region]);
    $state = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare("SELECT * FROM tbl_cities WHERE city_name = ? AND state_id = ?");
    $statement->execute([$result->city, $state['state_id'] ?? null]);
    $city = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare('SELECT a.*
                                FROM tbl_cities a
                                INNER JOIN tbl_states b ON b.state_id = a.state_id
                                LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                WHERE b.state_id = ? 
                                ORDER BY c.state_id DESC, a.city_name');
    $statement->execute([$state['state_id'] ?? null]);
    $cities = $statement->fetchAll(PDO::FETCH_ASSOC);
    $allCities = ['<option value="">Todas</option>'];
    foreach ($cities as $ct) {
        $allCities[] = '<option value="' . $ct['city_name'] . '">' . $ct['city_name'] . '</option>';
    }
    $result = [
        'state_code' => $state['state_code'] ?? null,
        'city_name' => $city['city_name'] ?? null,
        'allCities' => $allCities
    ];
    return json_encode($result);
}

//==========================================================================

function getServiceModalImageContent(mixed $pdo): false|string
{
    $statement = $pdo->prepare("SELECT modal_image_content FROM tbl_service WHERE id = ?");
    $statement->execute([$_GET['id']]);
    $service = $statement->fetch(PDO::FETCH_ASSOC);
    $modalImageContent = $service['modal_image_content'] ?? 'no-photo.jpg';
    return json_encode(['url' => BASE_URL . 'assets/uploads/' . $modalImageContent]);
}

//==========================================================================
function logout($pdo): void
{
    ob_start();

    $statement = $pdo->prepare("UPDATE tbl_system_access SET deleted_at = NOW() WHERE session_id=?");
    $statement->execute([session_id()]);

    unset($_SESSION['user']);
    $container = new Container();
    $csrf = $container->get('csrf');
    $csrf::setCookie(strtotime('-1 hour'));
    header('Location: ' . BASE_URL . 'index.php');
}

