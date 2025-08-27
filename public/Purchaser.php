<?php

/**
 * @var PDO $pdo
 */

use App\Services\Container;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ob_start();
include('../bootstrap.php');
//include('admin/inc/config.php');
//include('admin/inc/CSRF_Protect.php');
//CSRF_Protect::setSession();

$container = new Container();
$pdo = $container->get('pdo');
$csrf = $container->get('csrf');
$csrf::setSession();


//use Jarouche\ViaCEP\BuscaViaCEPJSON;
//use FlyingLuscas\ViaCEP\ViaCEP;



//require 'viacep/src/ViaCEP.php';
//require 'buscaviacep/src/BuscaViaCEPJSON.php';
//require 'phpmailer/src/Exception.php';
//require 'phpmailer/src/PHPMailer.php';
//require 'phpmailer/src/SMTP.php';


$function = str_replace('/', '', $_SERVER['PATH_INFO']);

switch ($function) {
    case 'newBudgeting':
        echo newBudgeting($pdo);
        break;
    case 'getBudgeting':
        echo getBudgeting($pdo);
        break;
    case 'searchCities':
        echo searchCities($pdo);
        break;
    case 'saveBudgeting':
        echo saveBudgeting($pdo);
        break;
    case 'deleteBudgeting':
        echo deleteBudgeting($pdo);
        break;
    default:
        die('A função "' . $function . '" não foi encontrada.');
}


//==========================================================================


function newBudgeting($pdo)
{
    $statement = $pdo->prepare("SELECT AUTO_INCREMENT AS request_number FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_NAME = ?");
    $statement->execute(['tbl_budgets']);
    $data = $statement->fetch(PDO::FETCH_ASSOC);


    $data['state_id'] = $_SESSION['user']['state_id'] ?? null;
    $data['city_id'] = $_SESSION['user']['city_id'] ?? null;
    if (empty($data['state_id']) or empty($data['city_id'])) {
        $zipCode = $_SESSION['user']['zip_code'] ?? null;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_URL, "viacep.com.br/ws/$zipCode/json/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSLVERSION, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
        $resultCurl = json_decode(curl_exec($ch));
        curl_close($ch);
//        print_r($resultCurl);exit;

        if (empty($resultCurl->erro)) {
            $statement = $pdo->prepare('SELECT state_id FROM tbl_states WHERE state_code=?');
            $statement->execute([$resultCurl->uf ?? null]);
            $result = $statement->fetch(PDO::FETCH_ASSOC);
            $data['state_id'] = $result['state_id'] ?? null;

            $statement = $pdo->prepare('SELECT city_id FROM tbl_cities WHERE state_id=? AND city_name=?');
            $statement->execute([$data['state_id'], $resultCurl->localidade ?? null]);
            $result = $statement->fetch(PDO::FETCH_ASSOC);
            $data['city_id'] = $result['city_id'] ?? null;
        }
    }

    $statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code');
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $states = array_column($result, 'state_code', 'state_id');

    $html = '<option value="">U.F.</option>';
    foreach ($states as $id => $name) {
        $html .= '<option value="' . $id . '">' . $name . '</option>';
    }
    $data['states'] = $html;

    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_id=?
                                      ORDER BY c.state_id DESC, a.city_name');
    $statement->execute([$data['state_id']]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $cities = array_column($result, 'city_name', 'city_id');

    $html = '<option value="">Todas as cidades</option>';
    foreach ($cities as $id => $name) {
        $html .= '<option value="' . $id . '">' . $name . '</option>';
    }
    $data['cities'] = $html;

    return json_encode($data);
}


//==========================================================================


function getBudgeting($pdo)
{
    $statement = $pdo->prepare("SELECT * FROM tbl_budgets WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (empty($data)) {
        exit(json_encode(['erro' => 'Registro não encontrado.']));
    }

    if (strlen($data['delivery_time']) > 0) {
        $data['delivery_time'] = date('d/m/Y', strtotime($data['delivery_time']));
    }

    $data['funds_available_for_purchase'] = number_format($data['funds_available_for_purchase'], 2, ',', '.');

    $statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code');
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $states = array_column($result, 'state_code', 'state_id');

    $html = '<option value="">U.F.</option>';
    foreach ($states as $id => $name) {
        $html .= '<option value="' . $id . '">' . $name . '</option>';
    }
    $data['states'] = $html;


    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_id=?
                                      ORDER BY c.state_id DESC, a.city_name');
    $statement->execute([$data['state_id']]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $cities = array_column($result, 'city_name', 'city_id');

    $html = '<option value="">Todas as cidades</option>';
    foreach ($cities as $id => $name) {
        $html .= '<option value="' . $id . '">' . $name . '</option>';
    }
    $data['cities'] = $html;

    return json_encode($data);
}

//==========================================================================
function searchCities($pdo)
{
    $uf = $_GET['uf'];

    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                FROM tbl_cities a
                                INNER JOIN tbl_states b ON b.state_id = a.state_id
                                LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                WHERE b.state_id=?
                                ORDER BY c.state_id DESC, a.city_name');
    $statement->execute([$uf]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $cities = '<option value="">Todas as cidades</option>';
    foreach ($result as $row) {
        $cities .= '<option value="' . $row['city_id'] . '">' . $row['city_name'] . '</option>';
    }

    return json_encode(['cities' => $cities]);
}


//==========================================================================


function saveBudgeting($pdo)
{
    $id = $_POST['id'] ?? null;
    $requestNumber = $id ?: ($_POST['request_number'] ?? null);
    $purchaserId = $_POST['purchaser_id'] ?? null;
    $formOfReceipt = $_POST['form_of_receipt'] ?? null;
    $emailReceipt = $_POST['email_receipt'] ?? null;
    $phoneReceipt = $_POST['phone_receipt'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $allSuppliers = $_POST['all_suppliers'] ?? null;
    $productCategory = $_POST['product_category'] ?? null;
    $productName = $_POST['product_name'] ?? $_POST['product_name_2'] ?? null;
    $productQuantity = $_POST['product_quantity'] ?? null;
    $deliveryTime = $_POST['delivery_time'] ?? null;
    $paymentConditions = $_POST['payment_conditions'] ?? null;
    $fundsAvailableForPurchase = $_POST['funds_available_for_purchase'] ?? null;
    $productDetails = $_POST['product_details'] ?? null;
    $extraNotes = $_POST['extra_notes'] ?? null;
//    $requestDate = $_POST['request_date'] ?? null;
    $surveyStatus = $_POST['survey_status'] ?? null;

    $response = [];


    /*if (strlen($requestNumber) == 0) {
        $response['request_number'] = 'O número de requisição é obrigatório.';
    }

    $statement = $pdo->prepare("SELECT * FROM tbl_budgets WHERE id!=? AND request_number=?");
    $statement->execute([$id, $requestNumber]);
    $totalRequestNumber = $statement->rowCount();
    if ($totalRequestNumber > 0) {
        $response['request_number'] = 'O número de requisição já está em uso.';
    }*/


    if (strlen($stateId) == 0) {
        $stateId = null;
    }

    if (strlen($cityId) == 0) {
        $cityId = null;
    }

    if (strlen($formOfReceipt) == 0) {
        $response['form_of_receipt'] = 'A forma de recebimento é obrigatória.';
    }

    if (strlen($emailReceipt) == 0) {
        if ($formOfReceipt == 'Email') {
            $response['email_receipt'] = 'O e-mail de recebimento é obrigatório.';
        } else {
            $emailReceipt = null;
        }
    } elseif (!filter_var($emailReceipt, FILTER_VALIDATE_EMAIL)) {
        $response['email_receipt'] = 'O e-mail de recebimento é inválido.';
    }

    if (strlen($phoneReceipt) == 0) {
        if ($formOfReceipt == 'Contact') {
            $response['phone_receipt'] = 'O telefone de recebimento é obrigatório.';
        } else {
            $phoneReceipt = null;
        }
    }

    if (strlen($productCategory) == 0) {
        $response['product_category'] = 'A categoria do produto é obrigatória.';
    } elseif (strlen($productName) > 255) {
        $response['product_category'] = 'A categoria do produto deve conter até 255 caracteres.';
    }

    if (strlen($productName) == 0) {
        $response['product_name'] = 'O nome do produto é obrigatório.';
    } elseif (strlen($productName) > 255) {
        $response['product_name'] = 'O nome do produto deve conter até 255 caracteres.';
    }

    if (strlen($productQuantity) == 0) {
        $response['product_quantity'] = 'A quantidade do produto é obrigatória.';
    } elseif ($productQuantity < 1 or $productQuantity > 99999999999) {
        $response['product_quantity'] = 'A quantidade do produto deve ser de 1 até 99.999.999.999.';
    }

    if (strlen($deliveryTime) == 0) {
        $response['delivery_time'] = 'O prazo de entrega é obrigatório.';
    } else {
        $deliveryTime = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $deliveryTime)));
    }

    if (strlen($paymentConditions) > 255) {
        $response['payment_conditions'] = 'O campo ondições de pagamento deve conter até 255 caracteres.';
    }

    if (!is_null($fundsAvailableForPurchase)) {
        $fundsAvailableForPurchase = str_replace(['.', ','], ['', '.'], $fundsAvailableForPurchase);
    }
    if ($fundsAvailableForPurchase > 999999999.99) {
        $response['funds_available_for_purchase'] = 'O campo verba disponível para aquisição deve ser até 999.999.999,99.';
    }

    if (strlen($productDetails) > 65535) {
        $response['product_details'] = 'O campo detalhes do produto deve conter até 65535 caracteres.';
    }

    if (strlen($extraNotes) > 65535) {
        $response['extra_notes'] = 'O campo observações extras deve conter até 65535 caracteres.';
    }

    if (strlen($formOfReceipt) == 0) {
        $response['form_of_receipt'] = 'A forma de recebimento é obrigatória.';
    }

    if (count($response) > 0) {
        return (json_encode($response));
    }

    $data = [
        $requestNumber,
        strlen($purchaserId) > 0 ? $purchaserId : $_SESSION['user']['id'],
        $formOfReceipt,
        $emailReceipt,
        $phoneReceipt,
        $stateId,
        $cityId,
        $allSuppliers,
        $productCategory,
        $productName,
        $productQuantity,
        $deliveryTime,
        $paymentConditions,
        $fundsAvailableForPurchase,
        $productDetails,
        $extraNotes,
        $surveyStatus,
        $id
    ];

    if (!empty($id)) {
        $statement = $pdo->prepare("UPDATE tbl_budgets SET request_number=?, purchaser_id=?, form_of_receipt=?, email_receipt=?, phone_receipt=?, state_id=?, city_id=?, all_suppliers=?, product_category=?, product_name=?, product_quantity=?, delivery_time=?, payment_conditions=?, funds_available_for_purchase=?, product_details=?, extra_notes=?, survey_status=? WHERE id=?");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_budgets (request_number, purchaser_id, form_of_receipt, email_receipt, phone_receipt, state_id, city_id, all_suppliers, product_category, product_name, product_quantity, delivery_time, payment_conditions, funds_available_for_purchase, product_details, extra_notes, request_date, survey_status, id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),?,?)");
    }
    $statement->execute($data);
    if (empty($id)) {
        $id = $pdo->lastInsertId();
        $statement = $pdo->prepare("UPDATE tbl_budgets SET request_number = id WHERE id=?");
        $statement->execute([$id]);
    }

    saveBudgetsSuppliers($pdo, $id);
    $email = sendEmailBudget($pdo, $id);

    return json_encode(['result' => true, 'status' => $email]);
}


//==========================================================================


function saveBudgetsSuppliers($pdo, $budgetingId)
{
    $newSuppliersId = $_POST['suppliers_id '] ?? [0];
    $strNewSuppliersId = implode(', ', $newSuppliersId);


    $pdo->query("DELETE FROM tbl_budgets_suppliers 
                 WHERE budgeting_id = '$budgetingId' 
                       AND supplier_id NOT IN ($strNewSuppliersId)");


    $statement = $pdo->prepare("SELECT * FROM tbl_budgets_suppliers WHERE budgeting_id=?");
    $statement->execute([$budgetingId]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$result) {
        return;
    }

    $suppliersId = array_column($result, 'supplier_id');


    foreach ($newSuppliersId as $newSupplierId) {
        if (!in_array($newSupplierId, $suppliersId)) {
            $statement = $pdo->prepare("INSERT INTO tbl_budgets_suppliers (budgeting_id, supplier_id) VALUES (?, ?)");
            $statement->execute([$budgetingId, $newSupplierId]);
        }
    }
}


//==========================================================================


function sendEmailBudget($pdo, $budgetingId): ?string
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
                                FROM tbl_budgets a
                                INNER JOIN tbl_user b ON b.id = a.purchaser_id
                                LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                LEFT JOIN tbl_cities d ON d.city_id = a.city_id AND d.state_id = c.state_id
                                WHERE a.id=?");
    $statement->execute([$budgetingId]);
    $budget = $statement->fetch(PDO::FETCH_ASSOC);


    $statement = $pdo->prepare("SELECT b.id, b.name, a.email, b.zip_code, c.state_code, d.city_name 
                                FROM tbl_offers a
                                INNER JOIN tbl_user b ON b.id = a.company_user_id
                                LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                LEFT JOIN tbl_cities d ON d.city_id = a.city_id AND d.state_id = c.state_id
                                WHERE a.keywords LIKE ?
                                      AND (a.state_id=? OR CHAR_LENGTH('{$budget['state_id']}') = 0)
                                      AND (a.city_id=? OR CHAR_LENGTH('{$budget['city_id']}') = 0)");
    $statement->execute(['%' . $budget['product_name'] . '%', $budget['state_id'], $budget['city_id']]);
    $companies = $statement->fetchAll(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare("SELECT company_id FROM tbl_budget_requests WHERE budgeting_id=?");
    $statement->execute([$budgetingId]);
    $budgetRequests = $statement->fetchAll(PDO::FETCH_ASSOC);
    foreach ($budgetRequests as $budgetRequest) {
        $budgetRequests[$budgetRequest['company_id']] = [
            'budgeting_id' => $budgetingId,
            'company_id' => $budgetRequest['company_id']
        ];
    }

    if ($companies) {
        $mail = new PHPMailer(true);

        try {
            $mail->setLanguage('br');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->setFrom('contato@profissionaisenegocios.com.br', 'P&N - Profissionais & Negócios');

            $mail->Subject = 'Solicitação de orçamento';
            $mail->isHTML();
            $mail->msgHTML(file_get_contents('template_email_purchaser.php'), __DIR__);
            foreach ($companies as $company) {
                $budgetRequests[$company['id']] = [
                    'budgeting_id' => $budgetingId,
                    'company_id' => $company['id']
                ];
                $mail->addAddress($company['email'], $company['name']);
                foreach ($budget as $k => $row) {
                    $mail->Body = str_replace('{{' . $k . '}}', $row, $mail->Body);
                }
            }
            $mail->CharSet = 'UTF-8';
            //$mail->AltBody = 'This is a plain-text message body';
            $mail->send();

            $strNewCompaniesId = implode(', ', array_column($companies, 'id'));
            $pdo->query("DELETE FROM tbl_budget_requests 
                 WHERE budgeting_id = '$budgetingId' 
                       AND company_id NOT IN ($strNewCompaniesId)");

            foreach ($budgetRequests as $budgetRequest) {
                $statement = $pdo->prepare("INSERT INTO tbl_budget_requests (budgeting_id, company_id, request_date) VALUES (?,?,NOW())");
                $statement->execute(array_values($budgetRequest));
            }

            return 'E-mail enviado para ' . implode(', ', array_column($companies, 'email')) . '!';
        } catch (Exception $e) {
            return $mail->ErrorInfo;
        }
    }
    return null;
}


//==========================================================================


function deleteBudgeting($pdo)
{
    $statement = $pdo->prepare("DELETE FROM tbl_budgets WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);

    if ($statement->rowCount() == 0) {
        exit(json_encode(['erro' => 'Nenhum registro foi excluído, tente mais tarde.']));
    }

    $statement = $pdo->prepare("DELETE FROM tbl_budget_requests WHERE budgeting_id=?");
    $statement->execute([$_POST['id'] ?? null]);

    return json_encode(['status' => true]);
}
