<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once('header.php');


$cat = $_GET['cat'] ?? 'profile';
// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute(array(1));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $banner = $row['banner'];
    $status = $row['status'];
}

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}

$statement = $pdo->prepare("SELECT investment_value, investment_value_company  FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch();
$investmentValue = '';
if (strlen($result['investment_value']) > 0) {
    $investmentValue = number_format($result['investment_value'], 2, ',', '.');
}
$investmentValueCompany = '';
if (strlen($result['investment_value_company']) > 0) {
    $investmentValueCompany = number_format($result['investment_value_company'], 2, ',', '.');
}

?>

<style>

    #i_want_to_be_a_caregiver {
        font-family: "Times New Roman";
        font-style: italic;
        font-weight: bold;
        font-size: 1.7rem !important;
        color: <?= '#' . $color_front_end ?>;
    }

    #professional-tab,
    #company-tab {
        color: <?= '#' . $color_front_end ?>;
    }

    .contact-area .card {
        border-width: 0;
        background-color: transparent;
    }

    @media only screen and (max-width: 767px) {
        .banner-text h1 {
            font-size: 20px;
        }

        #i_want_to_be_a_caregiver {
            font-size: 1rem !important;
        }

        #i_want_to_be_a_caregiver_calc {
            font-size: 1.1rem !important;
        }

        .contact-area .card-title {
            margin-bottom: .5rem;
        }

        #btn_activate_your_plan {
            position: absolute;
            top: 14px;
        }
    }

    @media only screen and (min-width: 768px) {
        #i_want_to_be_a_caregiver_calc {
            font-size: 2rem !important;
        }

        #i_want_to_be_a_caregiver_desc,
        #i_want_to_be_a_caregiver_desc_2 {
            font-size: 1.3rem !important;
        }
    }

    .list-group-item {
        border-width: 0;
        padding: 0 1.25rem;
    }

    .form-group label:not(.input-group-text) {
        font-size: .9rem;
        margin-bottom: .1rem;
    }

    .nav-tabs {
        border-bottom: 1px solid<?= '#' . $color_front_end ?>;
    }

    .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
        border-color: <?= '#' . $color_front_end ?> <?= '#' . $color_front_end ?> #fff;
    }

</style>

<hr style="margin-top: 0; border: 1px solid <?= '#' . $color_front_end ?>">
<div class="container">

    <!--<div class="row">
        <div class="col text-center">
            <h5 class="d-block d-md-none" style="font-weight: bold; color: <?php /*= '#' . $color_front_end */ ?>;">Faça parte da
                TrataFeridas e conquiste novos clientes</h5>
            <h2 class="d-none d-md-block" style="font-weight: bold; color: <?php /*= '#' . $color_front_end */ ?>;">Faça parte da
                TrataFeridas e conquiste novos clientes</h2>
        </div>
    </div>-->

    <!--<div class="banner-slider"
        style="background-image: url(<?php /*echo BASE_URL; */ ?>assets/uploads/<?php /*echo $banner; */ ?>)">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1>Faça parte do Portal TrataFeridas e conquiste novos clientes</h1>
            </div>
        </div>
    </div>-->
</div>

<div class="contact-area">
    <div class="container">
        <div class="row headline d-block d-md-none">
            <div class="col-12 col-sm">
                <h4 id="i_want_to_be_a_caregiver" class="d-none d-md-block">Passos para conquistar novos clientes</h4>
            </div>
            <div class="col-12 col-sm text-end d-block d-md-none" id="btn_activate_your_plan">
                <?php /*if ($userPage): */ ?>
                <!--<a href="<?php /*= BASE_URL */ ?>pagamentos.php" class="btn btn-sm btn-danger">
                    Ative o seu plano
                </a>-->
                <?php /*endif; */ ?>
            </div>
            <div class="col-12 col-sm text-end d-none d-md-block">
                <?php /*if ($userPage): */ ?>
                <a href="<?= BASE_URL ?>pagamentos.php" class="btn btn-danger">
                    Ative agora o seu plano
                </a>
                <?php /*endif; */ ?>
            </div>
        </div>

        <!--<div class="card">
            <div class="card-body">
                <ul style="list-style-type: disc; color: <?php /*echo '#' . $color_front_end; */ ?>">
                    <li>
                        <h6 class="card-title d-block d-md-none" style="font-weight: 600;"><strong>1</strong> Cadastre-se;</h6>
                        <h6 class="card-title d-none d-md-block" style="font-weight: 600;"><strong>Passo 1:</strong> Cadastre-se;</h6>
                    </li>
                    <li>
                        <h6 class="card-title d-block d-md-none" style="font-weight: 600;"><strong>2</strong> Nós divulgamos os seus produtos/serviços nas redes sociais;</h6>
                        <h6 class="card-title d-none d-md-block" style="font-weight: 600;"><strong>Passo 2:</strong> Nós divulgamos os seus produtos/serviços nas redes sociais;</h6>
                    </li>
                    <li>
                        <h6 class="card-title d-block d-md-none" style="font-weight: 600;"><strong>3</strong> Clientes encontram o seu perfil e te contatam;</h6>
                        <h6 class="card-title d-none d-md-block" style="font-weight: 600;"><strong>Passo 3:</strong> Clientes encontram o seu perfil e te contatam;</h6>
                    </li>
                    <li>
                        <h6 class="card-title d-block d-md-none" style="font-weight: 600;"><strong>4</strong> Você se apresenta e faz negócios.</h6>
                        <h6 class="card-title d-none d-md-block" style="font-weight: 600;"><strong>Passo 4:</strong> Você se apresenta e faz negócios.</h6>
                    </li>
                </ul>
            </div>
        </div>-->


        <div class="card center-block">
            <h4 id="i_want_to_be_a_caregiver_calc" class="text-center text-danger d-block d-md-none"
                style="font-weight: bold;">Calcule o<br>quanto você ganha com a TrataFeridas</h4>
            <h4 id="i_want_to_be_a_caregiver_calc" class="text-center text-danger d-none d-md-block"
                style="font-weight: bold;">Calcule o quanto você ganha com a TrataFeridas</h4>

            <!--<div class="text-center text-danger p0">
                <h6 style="font-weight: bold;">(Selecione o seu perfil - Profissional ou Empresa)</h6>
            </div>-->
            <!--<div class="card-header">
                <h6 class="text-center"><strong>Preencha os campos abaixo e veja o quanto de retorno você
                        tem</strong></h6>
            </div>-->

            <ul class="nav nav-tabs nav-justified my-1" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link<?= $cat == 'profile' ? ' active' : ''; ?> py-1" id="professional-tab"
                       data-bs-toggle="tab" href="#professional" role="tab" aria-controls="home" aria-selected="true">
                        <h6 class="d-block d-sm-none"><strong>Sou profissional</strong></h6>
                        <h4 class="d-none d-sm-block"><strong>Sou profissional</strong></h4>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link<?= $cat == 'disclosure' ? ' active' : ''; ?> py-1" id="company-tab"
                       data-bs-toggle="tab"
                       href="#company" role="tab" aria-controls="company" aria-selected="false">
                        <h6 class="d-block d-sm-none"><strong>Sou empresa</strong></h6>
                        <h4 class="d-none d-sm-block"><strong>Sou empresa</strong></h4>
                    </a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">

                <div class="tab-pane show active" id="professional" role="tabpanel"
                     aria-labelledby="professional-tab" tabindex="0">

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group">
                                        <label for="exampleFormControlFile1">Selecione o seu valor hora</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <label class="input-group-text" for="average_value">R$</label>
                                            </div>
                                            <select id="average_value" class="form-select" autocomplete="off">
                                                <option value="">Selecione...</option>
                                                <?php for ($i = 10; $i <= 200; $i += 5) {
                                                    echo "<option value=\"{$i}\">{$i},00</option>";
                                                } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-auto offset-md-1">
                                    <div class="form-group">
                                        <label for="hours_per_month">Selecione a qtde. de horas por cliente</label>
                                        <select id="hours_per_month" class="form-select" autocomplete="off">
                                            <option value="">Selecione...</option>
                                            <option value="4">4</option>
                                            <option value="8">8</option>
                                            <option value="12">12</option>
                                            <option value="16">16</option>
                                            <option value="20">20</option>
                                            <option value="24">24</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group mb-0">
                                        <label for="monthly_revenue">Você ganha por cliente</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">R$</span>
                                            </div>
                                            <input type="text" class="form-control" id="monthly_revenue"
                                                   autocomplete="off" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group mb-0">
                                        <label for="exampleFormControlFile1">Você paga para divulgar apenas</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">R$</span>
                                            </div>
                                            <label for="investment"></label>
                                            <input type="text" id="investment" class="form-control money"
                                                   value="<?= $investmentValue ?>" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row justify-content-center text-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group mb-0">
                                        <label id="i_want_to_be_a_caregiver_desc" for="individual_return_on_investment"
                                               class="text-danger">COM O QUE VOCÊ LUCRA COM UM CLIENTE, VOCÊ PAGA SUA
                                            DIVULGAÇÃO DE UM MÊS E AINDA TE SOBRA...</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center text-center">
                                <div class="col-12 col-md-auto">
                            <span id="individual_return_on_investment" class="text-danger"
                                  style="font-weight: bold; font-size: 40px;"></span>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row justify-content-center">
                                <div class="col-auto">
                                    <?php /*if ($userPage): */ ?>
                                    <a href="<?= BASE_URL ?>pagamentos.php" class="btn btn-danger">
                                        Ative agora o seu plano
                                    </a>
                                    <?php /*endif; */ ?>
                                </div>
                            </div>
                        </li>
                    </ul>

                </div>

                <div class="tab-pane" id="company" role="tabpanel" aria-labelledby="company-tab" tabindex="0">

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group">
                                        <label for="exampleFormControlFile2">Valor médio de lucro em um produto</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <label class="input-group-text" for="average_value_2">R$</label>
                                            </div>
                                            <select id="average_value_2" class="form-select" autocomplete="off">
                                                <option value="">Selecione...</option>
                                                <?php for ($i = 10; $i <= 200; $i += 5) {
                                                    echo "<option value=\"{$i}\">{$i},00</option>";
                                                } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-auto">
                                    <div class="form-group">
                                        <label for="hours_per_month_2">Qtde. produtos vendidos por semana</label>
                                        <select id="hours_per_month_2" class="form-select" autocomplete="off">
                                            <option value="">Selecione...</option>
                                            <option value="4">4</option>
                                            <option value="8">8</option>
                                            <option value="12">12</option>
                                            <option value="16">16</option>
                                            <option value="20">20</option>
                                            <option value="24">24</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group mb-0">
                                        <label for="monthly_revenue_2">Você ganha com esse produto</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">R$</span>
                                            </div>
                                            <input type="text" class="form-control" id="monthly_revenue_2"
                                                   autocomplete="off" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group mb-0">
                                        <label for="exampleFormControlFile2">Você paga por sua divulgação</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">R$</span>
                                            </div>
                                            <label for="investment_2"></label>
                                            <input type="text" id="investment_2" class="form-control money"
                                                   value="<?= $investmentValueCompany ?>" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row justify-content-center text-center">
                                <div class="col-12 col-md-auto">
                                    <div class="form-group mb-0">
                                        <label id="i_want_to_be_a_caregiver_desc_2"
                                               for="individual_return_on_investment_2" class="text-danger">COM O QUE
                                            VOCÊ LUCRA COM ESSE PRODUTO, VOCÊ PAGA SUA DIVULGAÇÃO DE UM MÊS E
                                            AINDA TE SOBRA...</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center text-center">
                                <div class="col-12 col-md-auto">
                            <span id="individual_return_on_investment_2" class="text-danger"
                                  style="font-weight: bold; font-size: 40px;"></span>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row justify-content-center">
                                <div class="col-auto">
                                    <?php /*if ($userPage): */ ?>
                                    <a href="<?= BASE_URL ?>pagamentos.php" class="btn btn-danger">
                                        Ative agora o seu plano
                                    </a>
                                    <?php /*endif; */ ?>
                                </div>
                            </div>
                        </li>
                    </ul>

                </div>

            </div>
        </div>

    </div>
</div>

<?php
require_once('scripts_js.php');
?>

<script>

    $('#average_value, #hours_per_month, #investment').on('change', function () {
        let average_value = parseInt($('#average_value').val());
        let hours_per_month = parseInt($('#hours_per_month').val());
        let monthly_revenue = average_value * hours_per_month;
        if (isNaN(monthly_revenue)) {
            monthly_revenue = null;
            $('#monthly_revenue').val('');
        } else {
            $('#monthly_revenue').val((monthly_revenue).toLocaleString('pt-BR', {
                'minimumFractionDigits': 2,
                'maximumFractionDigits': 2
            }));
        }

        let investment = parseFloat($('#investment').val().replace('.', '').replace(',', '.'));
        let individual_return_on_investment = Math.max(0, monthly_revenue - investment);
        if (isNaN(individual_return_on_investment)) {
            individual_return_on_investment = null;
            $('#individual_return_on_investment').val('');
        } else {
            $('#individual_return_on_investment').html('R$ ' + (individual_return_on_investment).toLocaleString('pt-BR', {
                'minimumFractionDigits': 2,
                'maximumFractionDigits': 2
            }));
        }
    });


    $('#average_value_2, #hours_per_month_2, #investment_2').on('change', function () {
        let average_value = parseInt($('#average_value_2').val());
        let hours_per_month = parseInt($('#hours_per_month_2').val());
        let monthly_revenue = average_value * hours_per_month;
        if (isNaN(monthly_revenue)) {
            monthly_revenue = null;
            $('#monthly_revenue_2').val('');
        } else {
            $('#monthly_revenue_2').val((monthly_revenue).toLocaleString('pt-BR', {
                'minimumFractionDigits': 2,
                'maximumFractionDigits': 2
            }));
        }

        let investment = parseFloat($('#investment_2').val().replace('.', '').replace(',', '.'));
        let individual_return_on_investment = Math.max(0, monthly_revenue - investment);
        if (isNaN(individual_return_on_investment)) {
            individual_return_on_investment = null;
            $('#individual_return_on_investment_2').val('');
        } else {
            $('#individual_return_on_investment_2').html('R$ ' + (individual_return_on_investment).toLocaleString('pt-BR', {
                'minimumFractionDigits': 2,
                'maximumFractionDigits': 2
            }));
        }
    });

</script>

<?php
require_once('footer.php');
?>
