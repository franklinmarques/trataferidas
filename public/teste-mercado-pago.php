<?php

use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Exceptions\MPApiException;
use MercadoPago\MercadoPagoConfig;

require_once('header.php');

$success_message = $error_message = '';
$response = $_GET['response'] ?? null;

if ($response == 'success') {
    $success_message = 'Pagamento efetuado com sucesso!';
} elseif ($response == 'failure') {
    $error_message = 'Pagamento não autorizado.';
} elseif ($response == 'pending') {
    $error_message = 'Pagamento pendente.';
}

$product_service_name = $_POST['product_service_name'] ?? '';
$customer_name = $_POST['customer_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$cpf = $_POST['cpf'] ?? '';
$price = $_POST['price'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';

if (isset($_POST['form'])) {
    if (empty($_POST['product_service_name'])) {
        $error_message .= 'O nome do produto/serviço é obrigatório<br>';
    }
    if (empty($_POST['price'])) {
        $error_message .= 'O preço é obrigatório<br>';
    }
    if (empty($error_message)) {

        MercadoPagoConfig::setAccessToken('TEST-8899903298964190-052019-ffda40f8112c024c5e6ff49feb934995-119613956');

        $client = new PreferenceClient();
        $request = [
            'items' => [
                [
                    'id' => '1',
                    'title' => $product_service_name,
                    'quantity' => 1,
                    'currency_id' => 'BRL',
                    'price' => floatval(str_replace(['.', ','], ['', '.'], $price)),
                ]
            ],
            'back_urls' => [
                'success' => BASE_URL . 'teste-mercado-pago.php?response=success',
                'failure' => BASE_URL . 'teste-mercado-pago.php?response=failure',
                'pending' => BASE_URL . 'teste-mercado-pago.php?response=pending',
            ],
            'auto_return' => 'all',
        ];

        $preference = null;
        try {
            $preference = $client->create($request);
            $initPoint = $preference['response']['init_point'];
            header('Location: ' . $initPoint);
        } catch (MPApiException|Exception $e) {
            echo $e->getMessage();
        }
        echo implode($preference);
    }
}


$buu = new \App\Models\AdvertisementModel();
var_dump($buu->table);

?>

    <div class="container-fluid mt-3">
        <h3 class="text-center">Teste de cobrança do Mercado Pago</h3>
        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $error_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $success_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-12">
                <form action="" method="post" enctype="application/x-www-form-urlencoded">
                    <div class="row">
                        <div class="col mb-3">
                            <label for="product_service_name" class="control-label">Nome do produto/serviço</label>
                            <input type="text" name="product_service_name" id="product_service_name"
                                   class="form-control"
                                   value="<?= $product_service_name ?>">
                        </div>
                        <div class="col mb-3">
                            <label for="price" class="control-label">Valor</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="basic-addon1">R$</span>
                                <input type="text" name="price" id="price" class="form-control money"
                                       value="<?= $price ?>"
                                       aria-describedby="basic-addon1">
                            </div>
                        </div>
                        <!--<div class="col mb-3">
                        <label for="customer_name" class="control-label">Nome do comprador</label>
                        <input type="text" name="customer_name" id="customer_name" class="form-control"
                               value="<?php /*= $customer_name */ ?>">
                    </div>-->
                    </div>
                    <!--<div class="row">
                    <div class="col mb-3">
                        <label for="email" class="control-label">E-mail</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?php /*= $email */ ?>">
                    </div>
                    <div class="col mb-3">
                        <label for="phone" class="control-label">Telefone/celular</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="<?php /*= $phone */ ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label for="cpf" class="control-label">CPF</label>
                        <input type="text" name="cpf" id="cpf" class="form-control cpf" value="<?php /*= $cpf */ ?>">
                    </div>
                    <div class="col mb-3">
                        <label for="price" class="control-label">Valor</label>
                        <input type="text" name="price" id="price" class="form-control valor" value="<?php /*= $price */ ?>">
                    </div>
                    <div class="col mb-3">
                        <label for="payment_method" class="control-label">Forma de pagamento</label>
                        <select name="payment_method" id="payment_method" class="form-select">
                            <option value=""<?php /*= $payment_method == '' ? ' selected' : '' */ ?>>selecione...</option>
                            <option value="c"<?php /*= $payment_method == 'c' ? ' selected' : '' */ ?>>Checkout Pro</option>
                            <option value="pix"<?php /*= $payment_method == 'pix' ? ' selected' : '' */ ?>>Pix</option>
                        </select>
                    </div>
                </div>-->
                    <div class="row">
                        <div class="col mb-5">
                            <button type="submit" class="btn btn-success pull-left" name="form">Pagar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php require_once('scripts_js.php'); ?>
<?php require_once('footer.php'); ?>