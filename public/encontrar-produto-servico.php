<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var string $color_front_end
 */

// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([1]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$banner = $row['banner'] ?? '';
$status = $row['status'] ?? '';

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}

$statement = $pdo->prepare('SELECT state_code FROM tbl_states ORDER BY state_code');
$statement->execute();
$rowsEstados = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaEstados = array_column($rowsEstados, 'state_code');


$statement = $pdo->prepare('SELECT a.state_code, b.city_name FROM tbl_states a
                                  LEFT JOIN tbl_cities b ON b.state_id = a.state_id
                                  WHERE a.state_id=? AND b.city_id=?');
$statement->execute([$_SESSION['user']['state_id'] ?? null, $_SESSION['user']['city_id'] ?? null]);
$rowUserLc = $statement->fetch(PDO::FETCH_ASSOC);
$buscaEstados = array_column($rowsEstados, 'state_code');


$statement = $pdo->prepare("SELECT DISTINCT(name) FROM tbl_products ORDER BY name");
$statement->execute();
$companyProductsResult = $statement->fetchAll(PDO::FETCH_ASSOC);
$companyProducts = array_column($companyProductsResult, 'name');

$st = $_GET['st'] ?? $rowUserLc['state_code'] ?? 'SP';
$ct = $_GET['ct'] ?? $rowUserLc['city_name'] ?? 'São Paulo';
$pd = $_GET['pd'] ?? '';
$lc = $_GET['lc'] ?? $_SESSION['user']['neighborhood'] ?? '';
$page = $_GET['p'] ?? 1;
$minPage = 1;
$maxPage = 1;
$totalPages = 1;
$url = BASE_URL . "contratar-cuidador.php?pd=$pd&lc=$lc";


$statement = $pdo->prepare('SELECT a.city_name 
                                  FROM tbl_cities a
                                  INNER JOIN tbl_states b ON b.state_id = a.state_id
                                  LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                  WHERE b.state_code=? 
                                  ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$st]);
$rowsCidades = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaCidades = array_column($rowsCidades, 'city_name');


$sqlCompanies = "SELECT b.id, b.name, b.photo, c.state_code, d.city_name
                 FROM tbl_products a
                 LEFT JOIN tbl_user b ON b.id = a.company_user_id
                 LEFT JOIN tbl_states c ON c.state_id = b.state_id
                 LEFT JOIN tbl_cities d ON d.city_id = b.city_id
                 WHERE ?";
$whereCompanies = [1];
if ($st) {
    $sqlCompanies .= " AND c.state_code = ?";
    $whereCompanies[] = $st;
}
if ($ct) {
    $sqlCompanies .= " AND d.city_name = ?";
    $whereCompanies[] = $ct;
}
if ($pd) {
    $sqlCompanies .= " AND a.name LIKE ?";
    $whereCompanies[] = '%' . $pd . '%';
}
if ($lc) {
    $sqlCompanies .= " AND b.neighborhood LIKE ?";
    $whereCompanies[] = '%' . $lc . '%';
}
$sqlCompanies .= " GROUP BY b.id";

$statement = $pdo->prepare($sqlCompanies);
$statement->execute($whereCompanies);
$totalCompanies = $statement->rowCount();


$limit = 10;
$totalPages = ceil($totalCompanies / $limit);
$minPage = max(1, $totalPages - 4);
$maxPage = min($page + 4, $totalPages);

$sqlCompanies .= ' LIMIT 10 OFFSET ' . (($page - 1) * $limit);

$statement = $pdo->prepare($sqlCompanies);
$statement->execute($whereCompanies);
$rowsCompanies = $statement->fetchAll(PDO::FETCH_ASSOC);

$idCompanies = array_column($rowsCompanies, 'id');
$indexesCompanies = implode(',', $idCompanies);

$sqlProfessionalServices = "SELECT a.user_id, c.name
                            FROM tbl_professional_services a
                            LEFT JOIN tbl_user b ON b.id = a.user_id
                            LEFT JOIN tbl_service c ON c.id = a.service_id
                            WHERE 1";
if ($idCompanies) {
    $sqlProfessionalServices .= " AND b.id IN ($indexesCompanies)";
}
$sqlProfessionalServices .= " GROUP BY a.id";
$statement = $pdo->prepare($sqlProfessionalServices);
$statement->execute();
$rowsProfessionalServices = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalServices = [];
foreach ($rowsProfessionalServices as $rowProfessionalService) {
    $professionalServices[$rowProfessionalService['user_id']][] = $rowProfessionalService['name'];
}


$sqlProfessionalExperiences = "SELECT a.user_id, a.description
                               FROM tbl_professional_experiences a
                               LEFT JOIN tbl_user b ON b.id = a.user_id
                               WHERE ?";

$whereProfessionalExperiences = [1];
if ($idCompanies) {
    $whereProfessionalExperiences = $whereProfessionalExperiences + $idCompanies;
    $sqlProfessionalExperiences .= " AND b.id IN ({$indexesCompanies})";
}
$sqlProfessionalExperiences .= " GROUP BY a.id LIMIT 5";
$statement = $pdo->prepare($sqlProfessionalExperiences);
$statement->execute($whereProfessionalExperiences);
$rowsProfessionalExperiences = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalExperiences = [];
foreach ($rowsProfessionalExperiences as $rowProfessionalExperience) {
    $professionalExperiences[$rowProfessionalExperience['user_id']][] = $rowProfessionalExperience['description'];
}

$availableCompanies = [];
foreach ($rowsCompanies as $rowCompany) {
    $services = $professionalServices[$rowCompany['id']] ?? [];
    $serviceLength = count($services) / 2 + (count($services) % 2);

    $experiences = $professionalExperiences[$rowCompany['id']] ?? [];

    $availableCompanies[$rowCompany['id']] = [
        'name' => $rowCompany['name'],
        'photo' => $rowCompany['photo'],
        'services1' => array_slice($services, 0, $serviceLength),
        'services2' => array_slice($services, $serviceLength),
        'experiences' => $experiences,
    ];
}
if (count($availableCompanies) % 2 == 1) {
    $availableCompanies[] = null;
}

$cat = $_GET['cat'] ?? '';
$page2 = $cat == 'product' ? ($_GET['p'] ?? 1) : 1;

$sqlProviders = "SELECT a.id, a.name, a.meta_description, b.name AS company, b.photo
                     FROM tbl_products a
                     LEFT JOIN tbl_user b ON b.id = a.company_user_id
                     LEFT JOIN tbl_states c ON c.state_id = b.state_id
                     LEFT JOIN tbl_cities d ON d.city_id = b.city_id
                     WHERE ?";
$whereProviders = [1];
if ($st) {
    $sqlProviders .= " AND c.state_code = ?";
    $whereProviders[] = $st;
}
if ($ct) {
    $sqlProviders .= " AND d.city_name = ?";
    $whereProviders[] = $ct;
}
$prof = $_GET['prof'] ?? '';
if ($prof) {
    $sqlProviders .= " AND b.name LIKE ?";
    $whereProviders[] = '%' . $prof . '%';
}
if ($pd) {
    $sqlProviders .= " AND a.name LIKE ?";
    $whereProviders[] = '%' . $pd . '%';
}
if ($lc) {
    $sqlProviders .= " AND b.neighborhood LIKE ?";
    $whereProviders[] = '%' . $lc . '%';
}
$sqlProviders .= " GROUP BY a.id";

$statement = $pdo->prepare($sqlProviders);
$statement->execute($whereProviders);
$totalProviders = $statement->rowCount();

$limit2 = 10;
$totalPages2 = ceil($totalProviders / $limit2);
$minPage2 = max(1, $totalPages2 - 4);
$maxPage2 = min($page2 + 4, $totalPages2);

$sqlProviders .= ' LIMIT 10 OFFSET ' . (($page2 - 1) * $limit2);

$statement = $pdo->prepare($sqlProviders);
$statement->execute($whereProviders);
$rowsProviders = $statement->fetchAll(PDO::FETCH_ASSOC);

$idProviders = array_column($rowsProviders, 'id');
$indexesProviders = implode(',', $idProviders);

$availableProviders = [];
foreach ($rowsProviders as $rowProvider) {
    $availableProviders[$rowProvider['id']] = $rowProvider;
}
if (count($availableProviders) % 2 == 1) {
    $availableProviders[] = null;
}

?>

<style>

    #busca_profissional label {
        margin-bottom: 0 !important;
    }

    #how_to_it_works_title {
        font-family: 'Times New Roman', serif;
        font-style: italic;
        font-weight: bold;
        font-size: 1.7rem !important;
        color: <?= '#' . $color_front_end ?>;
    }

    .card h5.card-title,
    #busca_profissional label {
        font-weight: bold;
        color: <?= '#' . $color_front_end ?>;
    }

    .card .list-group-item {
        background-color: #eee;
    }

    .modal .card .list-group-item {
        color: <?= '#' . $color_front_end ?>;
    }

    .card_professional {
        border-color: <?= '#' . $color_front_end ?>;
        background-color: #eee !important;
    }

    .card_professional h5 {
        font-size: 1.1rem;
    }

    .contact-area .container span {
        border-top-left-radius: 10px !important;
        border-bottom-left-radius: 10px !important;
        width: 32px;
    }

    .contact-area .container input,
    .contact-area .container select {
        border-top-right-radius: 10px !important;
        border-bottom-right-radius: 10px !important;
        font-weight: bold;
    }

    .contact-area .container .btn {
        border-radius: 10px !important;
        font-weight: bold;
        background-color: <?= '#' . $color_front_end ?>;
        border-color: <?= '#' . $color_front_end ?>;
    }

    .contact-area .card {
        background-color: transparent;
    }

    .contact-area .container .btn-outline-primary {
        color: <?= '#' . $color_front_end ?>;
        background-color: #fff;
        border-color: <?= '#' . $color_front_end ?>;
    }

    @media only screen and (max-width: 767px) {
        .banner-slider {
            height: 100px;
        }

        .banner-text h1 {
            font-size: 20px;
        }

        #how_to_it_works_title {
            font-size: 1rem !important;
        }

        #busca_profissional label {
            font-size: .8rem;
            margin-bottom: 0 !important;
        }

        .card img {
            max-width: 50%;
        }

        #modal_view_product {
            padding: 0 17px;
        }

        #modal_view_product .modal-title {
            font-size: 1rem;
        }
    }


    @media only screen and (min-width: 768px) {
        .card img {
            margin-left: 20px;
        }
    }

    .professional_experience {
        width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        -webkit-line-clamp: 2;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        white-space: normal
    }

</style>

<div class="banner-slider"
     style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $banner ?>);">
    <div class="bg"></div>
    <div class="bannder-table">
        <div class="banner-text">
            <h1>Veja como é simples encontrar produtos/serviços de saúde</h1>
        </div>
    </div>
</div>

<div class="contact-area">
    <div class="container">
        <form id="busca_profissional" class="form-horizontal">
            <div class="form-row">
                <div class="col-12 col-md">
                    <label for="tipo_produto_servico">Tipo de produto/serviço desejado</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                                <span class="input-group-text bg-white">
                                    <i class="fa fa-user"></i>
                                </span>
                        </div>
                        <select name="pd" id="tipo_produto_servico" class="form-select">
                            <option value="" <?= strlen($pd) == 0 ? 'selected' : '' ?>>Todos</option>
                            <?php foreach ($companyProducts as $companyProduct): ?>
                                <option value="<?= $companyProduct ?>"<?= $pd === $companyProduct ? ' selected' : '' ?>><?= $companyProduct ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-auto">
                    <label for="state_code">Estado</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                                <span class="input-group-text bg-white">
                                    <i class="fa fa-map-marker"></i>
                                </span>
                        </div>
                        <select name="st" id="state_code" class="form-select"
                                onchange="search_cities_professionals();">
                            <option value="" <?= strlen($st) == 0 ? 'selected' : '' ?>>Todos</option>
                            <?php foreach ($buscaEstados as $buscaEstado): ?>
                                <option value="<?= $buscaEstado ?>"<?= $st === $buscaEstado ? ' selected' : '' ?>><?= $buscaEstado ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col">
                    <div class="row">
                        <div class="col">
                            <label for="lc">Cidade</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                <span class="input-group-text bg-white">
                                    <i class="fa fa-map-marker"></i>
                                </span>
                                </div>
                                <select name="ct" id="city_name" class="form-select">
                                    <option value="" <?= strlen($ct) == 0 ? 'selected' : '' ?>>Todas</option>
                                    <?php foreach ($buscaCidades as $buscaCidade): ?>
                                        <option value="<?= $buscaCidade ?>"<?= $ct === $buscaCidade ? ' selected' : '' ?>><?= $buscaCidade ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <br>
        <h4 id="how_to_it_works_title">Fornecedores disponíveis</h4>

        <?php if ($availableProviders): ?>
            <?php $indexesProviders = 0; ?>
            <?php foreach ($availableProviders as $productId => $availableProvider): ?>
                <?php if ($indexesProviders % 2 == 0): ?>
                    <div class="row row-cols-1 row-cols-md-2">
                <?php endif; ?>
                <div class="col d-flex">
                    <?php if (is_array($availableProvider)): ?>
                        <div class="card flex-fill p-3 my-2 card_provider">

                            <div class="row no-gutters">
                                <div class="col-12 col-md-5 mb-4 mb-md-0">
                                    <div class="row">
                                        <div class="col-6 col-md-12">
                                            <img src="assets/uploads/<?= $availableProvider['photo'] ?? 'no-photo.jpg' ?>"
                                                 class="card-img" alt="assets/uploads/no-photo.jpg"
                                                 style="max-width: 132px;">
                                        </div>
                                        <div class="col-6 col-md-12">
                                            <h5 class="card-title mt-md-2 mr-2"><?= $availableProvider['name'] ?></h5>
                                            <button class="btn btn-outline-primary btn-sm"
                                                    onclick="get_available_product_service(<?= $productId ?>)">Ver
                                                detalhes do produto
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12  col-md-7">
                                    <div class="row">
                                        <div class="col-12 p-0 pl-2">
                                            <h5 class="card-title mb-0">Detalhes do produto</h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col p-2">
                                            <p><?= $availableProvider['meta_description'] ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if ($indexesProviders % 2 == 1): ?>
                    </div>
                <?php endif; ?>
                <?php $indexesProviders++; ?>
            <?php endforeach; ?>

            <br>

            <div class="row">
                <div class="col text-end col-md-12">
                    <div class="pagination" style="margin-top: 0 !important;">

                        <?php if ($page > 1): ?>
                            <a href="<?= $url ?>&p=<?= $page - 1 ?>" style="margin-right: 10px;">Anterior</a>
                        <?php endif; ?>

                        <?= $minPage > 1 ? ' ... ' : '' ?>

                        <?php for ($i = $minPage; $i < $page; $i++): ?>
                            <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                        <?php endfor; ?>

                        <a role="button" style="margin-right: 10px;"><?= $page ?></a>

                        <?php for ($i = $page + 1; $i <= $maxPage; $i++): ?>
                            <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                        <?php endfor; ?>

                        <?= $maxPage < $totalPages ? ' ... ' : '' ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="<?= $url ?>&p=<?= $page + 1 ?>" style="margin-right: 10px;">Próxima</a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

        <?php else: ?>
            <h5 class="text-center">Nenhum fornecedor para este produto nesta localidade.</h5>
        <?php endif; ?>
    </div>

</div>

<div id="modal_view_product" class="modal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" style="font-weight: bold; color: <?= '#' . $color_front_end ?>;"><span
                            id="product_company" class="profile_input"></span></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col col-md-8">
                        <h4 style="font-weight: bold; color: <?= '#' . $color_front_end ?>;"><span
                                    id="product_name" class="profile_input"></span></h4>
                        <br>
                        <div class="card mb-2 d-md-none">
                            <div class="card-body">
                                <h5 class="card-title">Dados para contato</h5>
                                <p class="card-text">Whatsapp: <span id="product_whatsapp" class="profile_input"></span>
                                </p>
                                <p class="card-text">Telefone: <span id="product_phone" class="profile_input"></span>
                                </p>
                                <p class="card-text">E-mail: <span id="product_email" class="profile_input"></span></p>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Fotos do produto</h5>
                                        <div class="row">
                                            <div id="product_photo" class="col"></div>
                                            <div id="product_photo2" class="col"></div>
                                            <div id="product_photo3" class="col"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Descrição do produto</h5>
                                        <p class="card-text profile_input" id="product_description"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col col-md-4">
                        <div class="card mb-2 d-none d-md-block">
                            <div class="card-body">
                                <h5 class="card-title">Dados para contato</h5>
                                <p class="card-text">Whatsapp: <span id="product_whatsapp_2"
                                                                     class="profile_input"></span>
                                </p>
                                <p class="card-text">Telefone: <span id="product_phone_2" class="profile_input"></span>
                                </p>
                                <p class="card-text">E-mail: <span id="product_email_2" class="profile_input"></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<?php require_once('scripts_js.php'); ?>

<script>
    $('.date').inputmask({
        alias: 'datetime',
        inputFormat: 'dd/mm/yyyy',
        placeholder: 'dd/mm/aaaa',
        showMaskOnHover: false,
        showMaskOnFocus: false
    });


    function get_available_product_service(id) {
        $.ajax({
            url: '<?= BASE_URL . 'Professional.php/getAvailableProduct' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: function () {
                $('.product_input').html('');
                $('#modal_view_product .modal-body img').prop('src', '<?= BASE_URL . 'assets/uploads/no-photo.jpg'?>');
            },
            success: function ({company, name, photo, photo2, photo3, meta_description, phone, email}) {
                $('#product_company').html(company);
                $('#product_name').html(name);

                if (photo) {
                    $('#product_photo').html('<img src="assets/uploads/' + photo + '" class="img-thumbnail">');
                } else {
                    $('#product_photo').html('<img src="assets/uploads/no-photo1.jpg" class="img-thumbnail">');
                }
                if (photo2) {
                    $('#product_photo2').html('<img src="assets/uploads/' + photo2 + '" class="img-thumbnail">');
                } else {
                    $('#product_photo2').html('<img src="assets/uploads/no-photo1.jpg" class="img-thumbnail">');
                }
                if (photo3) {
                    $('#product_photo3').html('<img src="assets/uploads/' + photo3 + '" class="img-thumbnail">');
                } else {
                    $('#product_photo3').html('<img src="assets/uploads/no-photo1.jpg" class="img-thumbnail">');
                }

                $('#product_description').html(meta_description);

                $('#product_phone, #product_phone_2').html(phone);
                $('#product_email, #product_email_2').html(email);


                $('#modal_view_product').modal('show');
            }
        });
    }


    function search_cities_professionals() {
        let uf = $('#state_code').val();
        $.ajax({
            url: '<?= BASE_URL . 'User.php/searchCitiesByName' ?>',
            type: 'GET',
            data: {uf: uf},
            beforeSend: function () {
                $('#state_code, #city_name').prop('disabled', true);
            },
            success: function ({cities}) {
                $('#city_name').html(cities);
            },
            complete: function () {
                $('#state_code, #city_name').prop('disabled', false);
            }
        });
    }

</script>

<?php require_once('footer.php'); ?>
