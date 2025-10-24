<?php

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT IF(CHAR_LENGTH(menu_url) > 0, CONCAT(menu_url, IF(LOCATE('#tab=', menu_url) = 0, '.php', '')), NULL) AS menu FROM tbl_menu WHERE menu_private_access = 1");
$statement->execute();
$menu_url = $statement->fetchAll(PDO::FETCH_ASSOC);
$privateUrls = array_unique(array_filter(array_column($menu_url, 'menu')));

$unauthorizedUrl = !isset($_SESSION['user']) ? $privateUrls : [];
?>

<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MQX3QC8P"
            height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->

<!--Js-->
<script src="<?= BASE_URL ?>js/jquery-3.4.1.min.js"></script>
<script src="<?= BASE_URL ?>js/jquery-ui.js"></script>
<script src="<?= BASE_URL ?>js/popper.min.js"></script>
<script src="<?= BASE_URL ?>js/bootstrap.min.js"></script>
<script src="<?= BASE_URL ?>js/bs-custom-file-input.min.js"></script>
<script src="<?= BASE_URL ?>js/chosen.jquery.js"></script>
<script src="<?= BASE_URL ?>js/docsupport/init.js"></script>
<script src="<?= BASE_URL ?>js/lightbox.min.js"></script>
<script src="<?= BASE_URL ?>js/datatables.min.js"></script>
<script src="<?= BASE_URL ?>js/owl.carousel.min.js"></script>
<script src="<?= BASE_URL ?>js/inputmask.js"></script>
<!-- <script src="<?php //echo BASE_URL; ?>js/tiny-slider.js"></script> -->
<script src="<?= BASE_URL ?>js/jquery.slicknav.min.js"></script>
<script src="<?= BASE_URL ?>js/filterizr.min.js"></script>
<script src="<?= BASE_URL ?>js/jquery.collapse.js"></script>
<script src="<?= BASE_URL ?>js/tagsinput.js"></script>
<script src="<?= BASE_URL ?>js/wow.min.js"></script>
<script src="<?= BASE_URL ?>js/custom.js"></script>
<script src="<?= BASE_URL ?>js/jquery.zoom.min.js"></script>
<script src="<?= BASE_URL ?>js/flatpickr.js"></script>
<script src="<?= BASE_URL ?>js/flatpickr_l10n_pt.js"></script>
<script src="<?= BASE_URL ?>js/summernote.js"></script>
<script>
    $(function () {
        $('[data-bs-toggle="tooltip"]').tooltip({
            template: '<div class="tooltip" role="tooltip"><div class="arrow"></div><div class="tooltip-inner bg-primary"></div></div>'
        });
    });

    function confirmDelete() {
        return confirm("Deseja mesmo apagar estes dados?");
    }
</script>

<script>

    // $('.cpf').inputmask({'mask': '999.999.999-99', 'greedy': false});
    $('.rg').inputmask({'mask': '999999999', 'greedy': false});
    $('.cnpj').inputmask({'mask': '99.999.999/9999-99', 'greedy': false});
    $('.zip_code').inputmask({'mask': '99999999', 'clearIncomplete': false});
    $('.phone').inputmask({mask: '99999999999', greedy: false, clearIncomplete: false});

    $('.tagsinput').tagsinput({
        'trimValue': true
    });

    let latitude = '';
    let longitude = '';
    const stateId = '';
    const cityId = '';

    function geolocalization() {
        let showPosition;
        let showError;
        if (navigator.geolocation) {
            showPosition = function (position) {
                latitude = position.coords.latitude.toFixed(3);
                longitude = position.coords.longitude.toFixed(3);
                // var text = 'latitude: "' + latitude + '", longitude: "' + longitude + '"';
                // alert(text);
                // $('#nav').prepend(text);
            };
            showError = function () {
            };
            navigator.geolocation.getCurrentPosition(showPosition, showError, {'enableHighAccuracy': true});
        }
    }


    $(document).ready(function () {
        bsCustomFileInput.init();
        geolocalization();

        if (sessionStorage.getItem('trataferidas_register')) {
            go_to_login();
            $('#modal_login').modal('show');
            $('#form_login [name="email"]').val(sessionStorage.getItem('trataferidas_email'));
            sessionStorage.removeItem('trataferidas_register');
            sessionStorage.removeItem('trataferidas_email');
        }
    });


    $.ajaxSetup({
        'type': 'POST',
        'dataType': 'json',
        'error': function (jqXHR, textStatus, errorThrown) {
            if (navigator.onLine) {
                if (jqXHR.status === 401) {
                    $('#session_timeout').modal('show');
                } else if (jqXHR.status !== 0) {
                    console.log(textStatus + ' ' + jqXHR.status + ': ' + errorThrown);
                    alert(textStatus + ' ' + jqXHR.status + ': ' + errorThrown);
                }
            } else {
                if (jqXHR.status === 0) {
                    alert(textStatus + ' ' + jqXHR.status + ': ' + 'Disconnected');
                }
            }
        }
    });

    $.extend(true, $.fn.dataTable.defaults, {
        'language': {
            'url': '<?= BASE_URL . 'js/datatables/lang_pt-br.json' ?>'
        }
    });

    $('a').on('click', function (e) {
        const url_group = <?= json_encode($unauthorizedUrl); ?>;
        if (Object.keys(url_group).length > 0) {
            const href = this.href;
            let hasUrl = false;
            $.each(url_group, function (b, v) {
                if (href.indexOf(v) >= 0) {
                    hasUrl = true;
                }
            });
            if (hasUrl) {
                e.preventDefault();
                $('#modal_unauthorized').modal('show');
            }
        }
    });

    function clearErrors(form) {
        $(form).find('input, select, textarea').removeClass('is-invalid');
        $(form).find('div.invalid-feedback').hide().html('');
    }

    function fillForm(form, json) {
        $.each(json, (key, value) => {
            const input = $(form).find('[name="' + key + '"]');
            if (input.length === 0) {
                return;
            }
            if (input.is(':file')) {
                return;
            }
            if (input.is(':radio')) {
                $(form).find('[name="' + key + '"][value="' + value + '"]').prop('checked', true);
            } else if (input.is(':checkbox')) {
                if (typeof value === 'boolean') {
                    value = value ? 1 : 0;
                } else if (value === null) {
                    value = 0;
                }
                input.prop('checked', input.val() === value.toString());
            } else {
                input.val(value === null ? '' : value.toString());
            }
        });
    }

    $('#modal_unauthorized').on('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const redirect = button.getAttribute('data-redirect');
        $('#modal_unauthorized .modal-body button').attr('data-redirect', redirect);
    });

    $('#modal_login').on('show.bs.modal', function (event) {
        $('#form_login .form-group, #form_forget_password .form-group').removeClass('has-error');
        $('#form_login span.help-block, #form_forget_password span.help-block').text('');
        $('.forget_password').hide();
        $('.login').show();
        $('#form_login, #form_forget_password')[0].reset();
        const button = event.relatedTarget;
        const redirect = button !== undefined ? button.getAttribute('data-redirect') : '';
        $('#modal_login input[name="redirect"]').val(redirect);
    });

    $('#modal_register').on('show.bs.modal', function (event) {
        $('#form_register .form-group').removeClass('has-error');
        $('#form_register span.help-block').text('');
        $('#form_register')[0].reset();
        $('#modal_register [name="user_type"][value="Contractor"]').prop('checked', true).trigger('change');
    });

    $('#form_register [name="user_type"]').on('change', function () {
        $('#professional_service').prop('disabled', this.value !== 'Professional');
        $('#product_family').prop('disabled', this.value !== 'Product Company');
        $('#service_family').prop('disabled', this.value !== 'Service Company');
    });

    $('#form_register_terms_and_conditions').on('change', function () {
        $('#btn_register, #btn_register_0').prop('disabled', this.checked === false);
    });

    function executarAudioCadastro() {
        const background_audio_cadastro = document.getElementById('background_audio_cadastro');
        if (background_audio_cadastro !== null) {
            if (!background_audio_cadastro.paused) {
                background_audio_cadastro.pause();
                $('.btnAudioCadastro i').removeClass('fa-volume-off').addClass('fa-volume-up');
            } else {
                background_audio_cadastro.play();
                $('.btnAudioCadastro i').removeClass('fa-volume-up').addClass('fa-volume-off');
            }
        }
    }

    function welcome(elem) {
        $('#modal_welcome_new_user').modal('hide');
        // let role = btn.value;
        sessionStorage.setItem('trataferidas_register', 'on');
        sessionStorage.setItem('trataferidas_email', $('#form_register [name="email"]').val());
        switch (elem.dataset.role) {
            case 'Product Company':
            case 'Service Company':
                window.location.href = '<?= BASE_URL ?>' + 'area-da-empresa.php';
                break;
            case 'Contractor':
                window.location.href = '<?= BASE_URL ?>';
                break;
            case 'Purchaser':
                window.location.href = '<?= BASE_URL ?>' + 'disclaimer.php';
                break;
            case 'Professional':
                window.location.href = '<?= BASE_URL ?>' + 'about.php';
                break;
            default:
                location.reload();
        }
    }

    $('#modal_register [name="user_type"]').on('change', function () {
        if (this.value === 'Company') {
            $('#form_register [name="company_name"]').prop('disabled', false);
            $('#form_register [name="deficiency_id"]').prop('disabled', true);
            $('#form_register [name="office"]').prop('disabled', true);
            $('#label_company').show();
            $('#form_register .register_cpf').hide();
            $('#form_register .register_cnpj').show();
            $('#form_register .register_rg').hide();
        } else if (this.value === 'Contractor') {
            $('#form_register [name="company_name"]').prop('disabled', false);
            $('#form_register [name="deficiency_id"]').prop('disabled', true);
            $('#form_register [name="office"]').prop('disabled', true);
            $('#label_company').hide();
            $('#form_register .register_cpf').hide();
            $('#form_register .register_cnpj').hide();
            $('#form_register .register_rg').show();
        } else if (this.value === 'Professional') {
            $('#form_register [name="company_name"]').prop('disabled', true);
            $('#form_register [name="deficiency_id"]').prop('disabled', false);
            $('#form_register [name="office"]').prop('disabled', this.value !== 'Professional');
            $('#label_company').hide();
            $('#form_register .register_cnpj').hide();
            $('#form_register .register_cpf').show();
            $('#form_register .register_rg').show();
        }
    });


    $('#edit_password_profile').on('change', function (e) {
        if (e.target.checked) {
            $('.password_profile').attr('disabled', false);
        } else {
            setTimeout(function () {
                $('.password_profile').val(' ');
            }, 1);
            setTimeout(function () {
                $('.password_profile').val('');
            }, 1);
            $('.password_profile').attr('disabled', true);
        }
    });


    function login() {
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/login' ?>',
            'data': $('#form_login').serialize(),
            'beforeSend': function () {
                $('#form_login .form-group').removeClass('has-error');
                $('#form_login span.help-block').text('');
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_login').modal('hide');
                    if (json.redirect) {
                        window.location.href = '<?= BASE_URL ?>' + json.redirect;
                    } else {
                        location.reload();
                    }
                } else {
                    $.each(json, function (key, value) {
                        $('#form_login [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_login [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function forget_password() {
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/forgetPassword' ?>',
            'data': $('#form_forget_password').serialize(),
            'beforeSend': function () {
                $('#form_forget_password .form-group').removeClass('has-error');
                $('#form_forget_password span.help-block').text('');
            },
            'success': function (json) {
                if (json.status) {
                    $('.forget_password').hide();
                    $('.login').show();
                } else {
                    $.each(json, function (key, value) {
                        $('#form_forget_password [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_forget_password [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function go_to_login() {
        $('.forget_password').hide();
        $('.login').show();
    }

    function go_to_forget_password() {
        $('.login').hide();
        $('.forget_password').show();
    }


    function register() {
        if ($('#form_register_terms_and_conditions').is(':checked') === false) {
            return false;
        }
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/register' ?>',
            'data': $('#form_register').serialize(),
            'beforeSend': function () {
                $('#form_register .form-group').removeClass('has-error');
                $('#form_register span.help-block').text('');
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_register').modal('hide');
                    $('#welcome_role').data('role', json.role);
                    if (json.gender === 'M') {
                        $('#welcome_username').html('Caro ' + json.name);
                        $('#welcome_status').html('bem-vindo');
                    } else if (json.gender === 'F') {
                        $('#welcome_username').html('Cara ' + json.name);
                        $('#welcome_status').html('bem-vinda');
                    } else {
                        $('#welcome_username').html('Caro(a) ' + json.name);
                        $('#welcome_status').html('bem-vindo(a)');
                    }
                    if (json.role === 'Affiliate') {
                        $('#welcome_message').hide();
                        $('#welcome_message_2').show();
                    } else {
                        $('#welcome_message_2').hide();
                        $('#welcome_message').show();
                    }
                    if (json.message) {
                        if (json.role === 'Affiliate') {
                            $('#welcome_message_2').html(json.message);
                        } else {
                            $('#welcome_message').html(json.message);
                        }
                    }
                    $('#modal_welcome_new_user').modal('show');
                } else {
                    $.each(json, function (key, value) {
                        $('#form_register [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_register [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }


    function search_cities_register() {
        let id = $('#form_register [name="state_id"]').val();
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/searchCities' ?>',
            'type': 'GET',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_register [name="state_id"], #form_register [name="city_id"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#form_register [name="city_id"]').html(json.cities);
            },
            'complete': function () {
                $('#form_register [name="state_id"], #form_register [name="city_id"]').prop('disabled', false);
            }
        });
    }


    function search_cities_profile() {
        let id = $('#form_user_info [name="state_id"]').val();
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/searchCities' ?>',
            'type': 'GET',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_user_info [name="state_id"], #form_user_info [name="city_id"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#form_user_info [name="city_id"]').html(json.cities);
            },
            'complete': function () {
                $('#form_user_info [name="state_id"], #form_user_info [name="city_id"]').prop('disabled', false);
            }
        });
    }


    function set_profile() {
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/profile' ?>',
            'data': {
                'id': '<?= $_SESSION['user']['id'] ?? null ?>'
            },
            'success': function (json) {
                $('#form_user_profile [name="id"]').val(json.id);
                $('#form_user_profile [name="name"]').val(json.name);
                $('#form_user_profile .existing-photo').prop('src', 'assets/uploads/' + json.photo);
                $('#form_user_profile .existing-video').prop('src', 'assets/uploads/' + json.video);
                $('#form_user_profile [name="name"] ~ span.help-block').text('');
                $('#form_user_profile [name="photo"] ~ span.help-block').text('');
                $('#form_user_profile [name="video"] ~ span.help-block').text('');
                $('#form_user_account [name="id"]').val(json.id);
                $('#form_user_account [name="email"]').val(json.email);
                $('#form_user_account [name="email"] ~ span.help-block').text('');
                $('#form_user_account [name="password"] ~ span.help-block').text('');
                $('#form_user_account [name="comfirm_password"] ~ span.help-block').text('');
                $.each(json, function (key, value) {
                    $('#form_user_info [name="' + key + '"]').val(value);
                    $('#form_user_info [name="' + key + '"] ~ span.help-block').text('');
                });
                $('#modal_profile').modal('show');
            }
        });
    }


    function save_user_profile() {
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/saveProfile' ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': new FormData($('#form_user_profile')[0]),
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#form_user_profile .form-group').removeClass('has-error');
                $('#form_user_profile span.help-block').text('');
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_profile').modal('hide');
                } else {
                    $.each(json, function (key, value) {
                        $('#form_user_profile [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_user_profile [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }

    function save_user_info() {
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/saveInfo' ?>',
            'data': $('#form_user_info').serialize(),
            'beforeSend': function () {
                $('#form_user_info .form-group').removeClass('has-error');
                $('#form_user_info span.help-block').text('');
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_profile').modal('hide');
                } else {
                    $.each(json, function (key, value) {
                        $('#form_user_info [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_user_info [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }

    function save_user_account() {
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/saveAccount' ?>',
            'data': $('#form_user_account').serialize(),
            'beforeSend': function () {
                $('#form_user_account .form-group').removeClass('has-error');
                $('#form_user_account span.help-block').text('');
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_profile').modal('hide');
                } else {
                    $.each(json, function (key, value) {
                        $('#form_user_account [name="' + key + '"]').parent('.form-group').addClass('has-error');
                        $('#form_user_account [name="' + key + '"] ~ span.help-block').text(value);
                    });
                }
            }
        });
    }

    function delete_user_account() {
        if (confirm('Tem certeza que quer excluir a sua conta?')) {
            $.ajax({
                'url': '<?= BASE_URL . 'User.php/deleteAccount' ?>',
                'type': 'DELETE',
                'dataType': 'json',
                'success': function (json) {
                    if (json.status) {
                        window.location.href = '<?= BASE_URL ?>User.php/logout';
                    } else {
                        if (json.erro) {
                            $.each(json, function (key, value) {
                                $('#form_user_account [name="' + key + '"]').parent('.form-group').addClass('has-error');
                                $('#form_user_account [name="' + key + '"] ~ span.help-block').text(value);
                            });
                        }
                    }
                },
                'error': function (jqXHR) {
                    alert(jqXHR.responseJSON.message);
                }
            });
        }
    }


    function search_vacancies() {
        let q = [
            'kw=' + $('#form_search_vacancies [name="kw"]').val(),
            'lc=' + $('#form_search_vacancies [name="lc"]').val()
        ];
        window.location.href = '<?= BASE_URL ?>search-result.php?' + q.join('&');
    }

</script>