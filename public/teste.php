<?php

require_once('header.php');

$success_message = $error_message = $phone = $message = '';

if (isset($_POST['form1'])) {
    if (empty($_POST['phone'])) {
        $error_message .= 'O telefone é obrigatório<br>';
    }
    if (empty($_POST['message'])) {
        $error_message .= 'A mensagem é obrigatório<br>';
    }
    if (empty($error_message)) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api-marcos.enviame.com.br/whatsapp/enviar/texto',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode([
                'instancia' => '2Ug3R0nXE7eL-LebcNM2j-b0rVKkaOef9j',
                'token' => 'BQ8Oiz-a2U1H1-13M1p8',
                'para' => $_POST['phone'],
                'mensagem' => $_POST['message'],
                'delay' => '3',
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
            ],
        ]);

        $response = json_decode(curl_exec($curl));
        curl_close($curl);

        if ($response->mensagem === 'sucesso') {
            $success_message = 'Mensagem enviada com sucesso, verifique o seu WhatsApp!';
        } elseif ($response->mensagem === 'erro') {
            $error_message .= 'Erro ao enviar mensagem.';
        }
    }
}

if (isset($_POST['form2'])) {
    if (empty($_POST['phone'])) {
        $error_message .= 'O telefone é obrigatório<br>';
    }
    if (empty($_POST['message'])) {
        $error_message .= 'A mensagem é obrigatória<br>';
    }
    if (empty($_FILES['media'])) {
        $error_message .= 'A mídia é obrigatória<br>';
    }
    if (empty($error_message)) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api-marcos.enviame.com.br/whatsapp/enviar/midia',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => [
                'instancia' => '2Ug3R0nXE7eL-LebcNM2j-b0rVKkaOef9j',
                'token' => 'BQ8Oiz-a2U1H1-13M1p8',
                'contato' => $_POST['phone'],
                'mensagem' => $_POST['message'],
                'midia' => new CURLFile($_FILES['media']['tmp_name'], $_FILES['media']['type'], $_FILES['media']['name']),
            ],
        ]);

        $response = json_decode(curl_exec($curl));
        curl_close($curl);

        if ($response->status) {
            $success_message = 'Mídia enviada com sucesso, verifique o seu WhatsApp!';
        } else {
            $error_message .= $response->erro ?? $response->mensagem ?? 'Erro ao enviar mídia.';
        }
    }
}

if (isset($_POST['form3'])) {
    if (empty($_POST['phone'])) {
        $error_message .= 'O telefone é obrigatório<br>';
    }
    if (empty($_POST['message'])) {
        $error_message .= 'A mensagem é obrigatório<br>';
    }
    if (empty($_FILES['document'])) {
        $error_message .= 'O documento é obrigatório<br>';
    }
    if (empty($error_message)) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api-marcos.enviame.com.br/whatsapp/enviar/documento',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => [
                'instancia' => '2Ug3R0nXE7eL-LebcNM2j-b0rVKkaOef9j',
                'token' => 'BQ8Oiz-a2U1H1-13M1p8',
                'contato' => $_POST['phone'],
                'mensagem' => $_POST['message'],
                'documento' => new CURLFILE($_FILES['document']['tmp_name'], $_FILES['document']['type'], $_FILES['document']['name'])
            ],
            CURLOPT_HTTPHEADER => [],
        ]);

        $response = json_decode(curl_exec($curl));
        curl_close($curl);

        if ($response->status) {
            $success_message = 'Documento enviada com sucesso, verifique o seu WhatsApp!';
        } else {
            $error_message .= $response->erro ?? $response->mensagem ?? 'Erro ao enviar documento.';
        }
    }
}

?>

<div class="container-fluid mt-3">
    <h3 class="text-center">Teste de envio de mensagem para o WhatsApp</h3>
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
        <div class="col-12 col-md">
            <h4>Envio de texto</h4>
            <form action="" method="post" enctype="application/x-www-form-urlencoded">
                <div class="row">
                    <div class="col mb-3">
                        <label for="phone1" class="control-label">Telefone</label>
                        <input type="text" name="phone" id="phone1" class="form-control" value="<?= $phone ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label for="message1" class="control-label">Mensagem</label>
                        <textarea name="message" id="message1" class="form-control" rows="5"><?= $message ?></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-5">
                        <button type="submit" class="btn btn-success pull-left" name="form1">Enviar</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-12 col-md">
            <h4>Envio de mídia</h4>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col mb-3">
                        <label for="phone2" class="control-label">Telefone</label>
                        <input type="text" name="phone" id="phone2" class="form-control" value="<?= $phone ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label for="media" class="control-label">Mídia</label>
                        <input type="file" name="media" id="media">
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label for="message2" class="control-label">Mensagem</label>
                        <textarea name="message" id="message2" class="form-control" rows="5"><?= $message ?></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-5">
                        <button type="submit" class="btn btn-success pull-left" name="form2">Enviar</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-12 col-md">
            <h4>Envio de documento</h4>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col mb-3">
                        <label for="phone3" class="control-label">Telefone</label>
                        <input type="text" name="phone" id="phone3" class="form-control" value="<?= $phone ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label for="document" class="control-label">Documento</label>
                        <input type="file" name="document" id="document" accept="application/pdf">
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label for="message3" class="control-label">Mensagem</label>
                        <textarea name="message" id="message3" class="form-control" rows="5"><?= $message ?></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-5">
                        <button type="submit" class="btn btn-success pull-left" name="form3">Enviar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>
