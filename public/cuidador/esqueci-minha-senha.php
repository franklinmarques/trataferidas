<?php

include('header.php');

/**
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */
?>

    <div class="flex justify-content-center align-items-center w-100 vh-100 pt-5">
        <div class="card text-center rounded m-auto" style="width: 20rem;">
            <div class="card-header p-2">
                <h4 style="color: <?= '#' . $color_front_end ?>">Agenda do cuidador</h4>
            </div>
            <div class="card-body">
                <h5 class="card-title">Recuperação de senha</h5>
                <form id="form_forget_password">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="redirect"/>
                    <p>Receba em sua caixa de e-mail um link exclusivo para a página de reconfiguração da sua senha.</p>
                    <div class="mb-3">
                        <label for="email" class="form-label"></label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="E-mail">
                        <span class="help-block text-danger"></span>
                    </div>
                    <a href="#" class="btn btn-primary" onclick="recoverMyPassword();">Entrar</a>
                </form>
            </div>
            <div class="card-footer text-body-secondary">
                <a href="<?= APP_CUIDADOR_URL ?>login.php" class="card-link"><u>Entrar no portal</u></a>
            </div>
        </div>
    </div>

<?php include('scripts_js.php'); ?>

    <script>

        function recoverMyPassword() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/forgetPassword' ?>',
                type: 'POST',
                data: $('#form_forget_password').serialize(),
                beforeSend: function () {
                    $('#form_forget_password .form-group').removeClass('has-error');
                    $('#form_forget_password span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        window.location.href = '<?= APP_CUIDADOR_URL ?>index.php';
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_forget_password [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_forget_password [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }

    </script>

<?php include('footer.php'); ?>