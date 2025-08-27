<?php

if (in_array($_SERVER['PHP_SELF'], [$_SERVER['REQUEST_URI'], $_SERVER['REQUEST_URI'] . '.php'])) {
    http_response_code(404);
}

$headers = apache_request_headers();
$isAjaxRequest = strtolower($headers['X-Requested-With'] ?? '') === 'xmlhttprequest';
$isJsonRequest = strtolower($headers['Content-Type'] ?? '') === 'application/json';

if ($isAjaxRequest || $isJsonRequest) {
    die;
}

require_once('header.php');

?>

    <div class="container text-center mt-5" style="height: calc(100vh - 53px - 3rem);">
        <h1 class="fw-normal display-1 mb-1">404</h1>
        <h4>Página não encontrada</h4>
        <a href="<?= APP_CUIDADOR_URL ?>index.php" class="btn btn-sm btn-primary">
            <i class="fa fa-arrow-left"></i> Voltar para acompanhados
        </a>
    </div>

<?php require_once('footer.php'); ?>