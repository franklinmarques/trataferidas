<?php


/**
 * @var PDO $pdo
 */

use App\Services\Container;

ob_start();
include('../../bootstrap.php');
$container = new Container();
$pdo = $container->get('pdo');
$csrf = $container->get('csrf');
$csrf::setSession();

if (empty($_SESSION['user']['id'])) {
    die;
}

$function = str_replace('/', '', $_SERVER['PATH_INFO']);

switch ($function) {
    case 'editStock':
        echo editStock($pdo);
        break;
    case 'saveStock':
        echo saveStock($pdo);
        break;
    case 'deleteStock':
        echo deleteStock($pdo);
        break;
    case 'newIssue':
        echo newIssue($pdo);
        break;
    case 'saveIssue':
        echo saveIssue($pdo);
        break;
    default:
        die;
}


function editStock(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_stocks WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    if ($result['unit_price']) {
        $result['unit_price'] = number_format($result['unit_price'], 2, ',', '.');
    }
    if ($result['expiration_date']) {
        $result['expiration_date'] = date('d/m/Y', strtotime($result['expiration_date']));
    }
    return json_encode($result);
}


function saveStock($pdo): false|string
{
    $userId = $_SESSION['user']['id'] ?? null;
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? null;
    $status = $_POST['status'] ?? null;
    $quantityInStock = $_POST['quantity_in_stock'] ?? null;
    $unitPrice = strlen($_POST['unit_price'] ?? '') > 0 ? str_replace(['.', ','], ['', '.'], $_POST['unit_price']) : null;
    $expirationDate = date('Y-m-d', strtotime(str_replace('/', '-', $_POST['expiration_date'] ?? null)));
    $batch = $_POST['batch'] ?? null;

    $response = [];

    if (strlen($name) == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }
    if (strlen($unitPrice) > 11) {
        $response['unit_price'] = 'O preço unitário não pode ser maior que 11.';
    }
    if (strlen($quantityInStock) > 11) {
        $response['quantity_in_stock'] = 'A quantidade de estoque não pode ser maior que 11 algarismos.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $name,
        $status,
        $quantityInStock,
        $unitPrice,
        $expirationDate,
        $batch,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_stocks (name,status,quantity_in_stock,unit_price,expiration_date,
                                    batch,created_at,created_by,updated_at,updated_by) VALUES (?,?,?,?,?,?,NOW(),
                                    $userId,NOW(),$userId)");
        $statement->execute($data);
        $id = $pdo->lastInsertId();
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_stocks SET name=?,status=?,quantity_in_stock=?,unit_price=?,
                                    expiration_date=?,batch=?,updated_at=NOW(),updated_by=$userId WHERE id=?");
        $statement->execute($data);
    }

    return json_encode(['status' => true, 'id' => $id]);
}

function deleteStock(PDO $pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_stocks WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}


function newIssue(PDO $pdo): false|string
{
    $statement = $pdo->prepare("SELECT id AS stock_id, name, batch FROM tbl_stocks WHERE id=?");
    $statement->execute([$_GET['stock_id'] ?? null]);
    $data = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare("SELECT id, name FROM tbl_user WHERE role='Professional' ORDER BY name ASC");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $professionals = '<option value="">selecione...</option>';
    foreach ($result as $row) {
        $professionals .= '<option value="' . $row['id'] . '">' . $row['name'] . '</option>' . PHP_EOL;
    }
    $data['professionals'] = $professionals;
    return json_encode($data);
}


function saveIssue($pdo): false|string
{
    $userId = $_SESSION['user']['id'] ?? null;
    $stockId = $_POST['stock_id'] ?? null;
    $professionalId = $_POST['professional_id'] ?? null;
    $dischargeDate = !empty($_POST['discharge_date']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['discharge_date']))) : null;
    $quantity = intval($_POST['quantity'] ?? null);
    $batch = $_POST['batch'] ?? null;

    $response = [];

    if (strlen($stockId) == 0) {
        $response['stock_id'] = 'O insumo é obrigatório.';
    }
    if (strlen($professionalId) == 0) {
        $response['professional_id'] = 'O profissional é obrigatório.';
    }
    if (strlen($dischargeDate) == 0) {
        $response['discharge_date'] = 'A data de saída é obrigatória.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $stockId,
        $professionalId,
        $dischargeDate,
        $quantity,
        $batch,
    ];
    $data = array_map(function ($value) {
        return strlen($value ?? '') == 0 ? null : $value;
    }, $data);

    $statement = $pdo->prepare("INSERT INTO tbl_stock_issues 
                                    (stock_id,professional_id,discharge_date,quantity,batch,created_at,created_by,
                                     updated_at,updated_by) VALUES (?,?,?,?,?,NOW(),$userId,NOW(),$userId)");
    $statement->execute($data);
    $id = $pdo->lastInsertId();

    $statement = $pdo->prepare("SELECT quantity_in_stock, quantity_withdrawn FROM tbl_stocks WHERE id=?");
    $statement->execute([$stockId]);
    $stock = $statement->fetch(PDO::FETCH_ASSOC);

    $statement = $pdo->prepare("UPDATE tbl_stocks SET quantity_in_stock=?,quantity_withdrawn=?,updated_at=NOW(),
                                updated_by=$userId WHERE id=?");
    $statement->execute([(int)$stock['quantity_in_stock'] - $quantity, (int)$stock['quantity_withdrawn'] + $quantity, $stockId]);

    return json_encode(['status' => true, 'id' => $id]);
}
