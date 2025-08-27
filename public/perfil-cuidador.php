<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once('header.php');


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

$url = $_SERVER['REQUEST_URI'];
$url = explode('/', $url);
$id = $url[count($url) - 1] ?? null;

if (!$id) {
    header('location: ' . BASE_URL);
    exit;
}
?>

    <style>

        #how_to_it_works_title {
            font-family: "Times New Roman";
            font-style: italic;
            font-weight: bold;
            font-size: 1.7rem !important;
            color: <?= '#' . $color_front_end ?>;
        }

        .contact-area .card {
            /*border-width: 0;*/
            background-color: transparent;
        }

    </style>

    <div class="contact-area">
        <div class="container">
            <h4 id="how_to_it_works_title">Profissional <?= $id ?></h4>
            <hr>

            <div class="row">
                <div class="col-8">
                    <div class="row">
                        <div class="col-4">
                            <img src="../assets/uploads/cuidador-adultos1.jpg" class="card-img"
                                 alt="../assets/uploads/no-photo.jpg">
                        </div>
                        <div class="col-8">
                            <div class="embed-responsive embed-responsive-16by9">
                                <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/=0"
                                        allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Calendário</h5>
                                    <p class="card-text"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Cursos/Formação</h5>
                                    <p class="card-text">Nossos entes idosos merecem toda nossa atenção, carinho,
                                        cuidado e atenção.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Experiência/Vivências</h5>
                                    <p class="card-text">Nossos entes idosos merecem toda nossa atenção, carinho,
                                        cuidado e atenção.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Avaliações</h5>
                                    <p class="card-text">Nossos entes idosos merecem toda nossa atenção, carinho,
                                        cuidado e atenção.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Serviços</h5>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6>Serviço 1</h6>
                                        <small>3 days ago</small>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6>Serviço 2</h6>
                                        <small>3 days ago</small>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6>Serviço 3</h6>
                                        <small>3 days ago</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Dados para contato</h5>
                            <p class="card-text">Whatsapp: xxx-xxxx-xxx</p>
                            <p class="card-text">Telefone: xxx-xxxx-xxx</p>
                            <p class="card-text">E-mail: abc123@gmail.com</p>
                        </div>
                    </div>
                    <br>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Preferências</h5>
                            <div class="row form-group">
                                <div class="col-auto">Homem</div>
                                <div class="col-auto"><i class="fa fa-check text-success"></i> Mulher</div>
                            </div>
                            <div class="row form-group">
                                <div class="col-auto"><i class="fa fa-check text-success"></i> Adulto</div>
                                <div class="col-auto">Criança</div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Restrições</h5>
                            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent
                                fringilla, mauris non hendrerit efficitur, leo justo tincidunt elit, vel vehicula risus
                                leo at ipsum.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>