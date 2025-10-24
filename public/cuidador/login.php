<?php

use App\Models\SettingsModel;

include('header.php');

/**
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$settings = (new SettingsModel)->find(1)->asArray();
if (is_file("../images/{$settings['login_cuidador_bg']}")) {
    $loginCuidadorBg = BASE_URL . "images/{$settings['login_cuidador_bg']}";
} else {
    $loginCuidadorBg = null;
}
?>

    <style>
        #background {
            background-image: url('<?= $loginCuidadorBg ?>');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center top;
            background-color: rgba(0, 0, 0, 0.5);;
        }
    </style>

    <div id="background" class="flex justify-content-center align-items-center w-100 vh-100"
         style="padding-top: 12rem !important;">
        <div class="card text-center rounded m-auto" style="width: 20rem;">
            <div class="card-header p-2">
                <h4 class="color-theme">Agenda do profissional</h4>
            </div>
            <div class="card-body">
                <h5 class="card-title">Entrar no portal</h5>
                <form id="form_login">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="redirect"/>
                    <div class="mb-1">
                        <label for="email" class="form-label"></label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="E-mail">
                        <span class="help-block text-danger"></span>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label"></label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Senha"
                               autocomplete="new-password">
                        <span class="help-block text-danger"></span>
                    </div>
                    <a href="#" class="btn btn-primary" onclick="signIn();">Entrar</a>
                </form>
            </div>
            <div class="card-footer text-body-secondary">
                <a href="<?= APP_CUIDADOR_URL ?>esqueci-minha-senha.php" class="card-link"><u>Esqueci minha
                        senha</u></a>
            </div>
        </div>
    </div>

<?php include('scripts_js.php'); ?>

    <script>

        function signIn() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/login' ?>',
                type: 'POST',
                data: $('#form_login').serialize(),
                beforeSend: function () {
                    $('#form_login .form-group').removeClass('has-error');
                    $('#form_login span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        window.location.href = '<?= APP_CUIDADOR_URL ?>index.php';
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_login [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_login [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }

    </script>

<?php include('footer.php'); ?>