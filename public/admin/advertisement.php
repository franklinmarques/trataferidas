<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$locationName = $_REQUEST['location'] ?? '';
$stateCode = $_REQUEST['state'] ?? '';
$cityName = $_REQUEST['city'] ?? '';
$companyName = $_REQUEST['company'] ?? '';

$locations = [
        'Home Page (Below What We Do)' => 'Página inicial (abaixo do que fazemos)',
        'Home Page (Below Company Section)' => 'Página inicial (abaixo da seção Super Ofertas)',
        'Home Page (Below Category Section)' => 'Página inicial (abaixo da seção Vagas por categoria)',
        'Search Page (Top of Page)' => 'Página de pesquisa (topo da página)',
        'Search Page (Bottom of Page)' => 'Página de pesquisa (parte inferior da página)',
//    'Home Page (Below What We Do)' => 'Home Page (Below What We Do)',
//    'Home Page (Below Company Section)' => 'Home Page (Below Super Offers Section)',
//    'Home Page (Below Category Section)' => 'Home Page (Below Vacancies by Category Section)',
//    'Search Page (Top of Page)' => 'Search Page (Top of Page)',
//    'Search Page (Bottom of Page)' => 'Search Page (Bottom of Page)',
];

$statement = $pdo->prepare('SELECT state_code FROM tbl_states ORDER BY state_code');
$statement->execute();
$states = $statement->fetchAll();

$statement = $pdo->prepare('SELECT a.city_name
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_code=?
                                      ORDER BY c.state_id DESC, a.city_name');
$statement->execute([$stateCode]);
$cities = $statement->fetchAll();

$statement = $pdo->prepare("SELECT b.name 
                                      FROM tbl_advertisement a
                                      INNER JOIN tbl_user b ON b.id = a.company_id 
                                      LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                      LEFT JOIN tbl_cities d ON d.city_id = a.city_id
                                      WHERE b.role = 'Company' AND
                                            (a.adv_location=? OR CHAR_LENGTH('$locationName') = 0) AND
                                            (c.state_code=? OR CHAR_LENGTH('$stateCode') = 0) AND
                                            (d.city_name=? OR CHAR_LENGTH('$cityName') = 0)
                                      GROUP BY b.id, b.name                                      
                                      ORDER BY b.name");
$statement->execute([$locationName, $stateCode, $cityName]);
$companies = $statement->fetchAll();

$statement = $pdo->prepare("SELECT a.*, 
                                         b.name AS company_name,
                                         c.state_name,
                                         d.city_name
                                  FROM tbl_advertisement a 
                                  LEFT JOIN tbl_user b ON b.id = a.company_id
                                  LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                  LEFT JOIN tbl_cities d ON d.city_id = a.city_id
                                  WHERE (a.adv_location=? OR CHAR_LENGTH('$locationName') = 0) 
                                        AND (b.name=? OR CHAR_LENGTH('$companyName') = 0)
                                        AND (c.state_code=? OR CHAR_LENGTH('$stateCode') = 0)
                                        AND (d.city_name=? OR CHAR_LENGTH('$cityName') = 0)
                                  ORDER BY a.adv_id");
$statement->execute([$locationName, $companyName, $stateCode, $cityName]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Anúncios</h1>
        </div>
        <div class="content-header-right">
            <a href="advertisement-add.php" class="btn btn-primary btn-sm">Adicionar novo</a>
            <a href="#" class="btn btn-danger btn-sm" data-href="advertisement-delete-all.php" data-bs-toggle="modal"
               data-bs-target="#confirm-delete-all">Excluir todos não utilizados</a>
        </div>
    </section>


    <section class="content">

        <div class="row">
            <div class="col">

                <div class="box box-info">
                    <div class="box-body">

                        <div class="form-group row">
                            <label for="location" class="col-sm-3 control-label text-end"><strong>Pesquisar
                                    local</strong></label>
                            <div class="col-sm-6">
                                <select id="location" class="form-select" onchange="filter_advertiser();">
                                    <option value=""<?= strlen($locationName) == 0 ? ' selected' : '' ?>>Todos</option>
                                    <?php foreach ($locations as $location => $name): ?>
                                        <option value="<?= $location ?>"<?= $locationName == $location ? ' selected' : '' ?>><?= $name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="state_id" class="col-sm-3 control-label text-end"><strong>Pesquisar
                                    estado/cidade</strong></label>
                            <div class="col-sm-2">
                                <select id="state_id" class="form-select" onchange="filter_advertiser();">
                                    <option value=""<?= strlen($stateCode) == 0 ? ' selected' : '' ?>>Todos</option>
                                    <?php foreach ($states as $state): ?>
                                        <option value="<?= $state['state_code'] ?>"<?= $stateCode == $state['state_code'] ? ' selected' : '' ?>
                                                translate="no"><?= $state['state_code'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-5">
                                <label for="city_id" class="d-none"></label>
                                <select id="city_id" class="form-select" onchange="filter_advertiser();">
                                    <option value=""<?= strlen($cityName) == 0 ? ' selected' : '' ?>>Todas</option>
                                    <?php foreach ($cities as $city): ?>
                                        <option value="<?= $city['city_name'] ?>"<?= $cityName == $city['city_name'] ? ' selected' : '' ?>><?= $city['city_name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="company_id" class="col-sm-3 control-label text-end"><strong>Pesquisar empresa
                                    anunciante</strong></label>
                            <div class="col-sm-6">
                                <select id="company_id" class="form-select" onchange="filter_advertiser();">
                                    <option value=""<?= strlen($companyName) == 0 ? ' selected' : '' ?>>Todas</option>
                                    <?php foreach ($companies as $company): ?>
                                        <option value="<?= $company['name'] ?>"<?= $companyName == $company['name'] ? ' selected' : '' ?>><?= $company['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped table-sm">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col" style="width: 10%">Localização</th>
                                <th scope="col" style="width: 10%" data-searchable="false">Tipo</th>
                                <th scope="col" style="width: 20%">Empresa anunciante</th>
                                <th scope="col" style="width: 20%">Estado</th>
                                <th scope="col" style="width: 20%">Cidade</th>
                                <th scope="col" style="width: 20%" data-searchable="false" data-orderable="false">
                                    Foto
                                </th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                    <td><?= $row['adv_location'] ?></td>
                                    <td><?= $row['adv_type'] ?></td>
                                    <td><?= $row['company_name'] ?></td>
                                    <td><?= $row['state_name'] ?></td>
                                    <td><?= $row['city_name'] ?></td>
                                    <td>
                                        <?php if ($row['adv_photo'] == ''): ?>
                                            <img src="../assets/uploads/no-photo1.jpg" alt="" style="width: 180px;">
                                        <?php else: ?>
                                            <img src="../assets/uploads/<?= $row['adv_photo'] ?>"
                                                 alt="<?= $row['company_name'] ?> - <?= $row['adv_location'] ?>"
                                                 style="width: 180px;">
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="advertisement-edit.php?id=<?= $row['adv_id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="advertisement-delete.php?id=<?= $row['adv_id'] ?>"
                                           data-bs-toggle="modal" data-bs-target="#confirm-delete">Excluir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Confirmação de Exclusão</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Tem certeza de que deseja excluir este item?<br>
                    Cuidado! Todas as notícias deste anúncio também serão apagadas.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
                    <a class="btn btn-danger btn-ok">Excluir</a>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="confirm-delete-all" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel2">Confirmação de Exclusão</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Tem certeza de que deseja excluir todos os itens não utilizados?<br>
                    Cuidado! Todas as notícias contidas nestes anúncios também serão apagadas.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
                    <a class="btn btn-danger btn-ok">Excluir</a>
                </div>
            </div>
        </div>
    </div>

<?php require_once('scripts_js.php'); ?>

    <script>
        function filter_advertiser() {
            const location = document.getElementById('location')['value'];
            const state_id = document.getElementById('state_id')['value'];
            const city_id = document.getElementById('city_id')['value'];
            const company_id = document.getElementById('company_id')['value'];

            const q = [];
            let request = '';

            if (location.length > 0) {
                q.push('location=' + location);
            }
            if (state_id.length > 0) {
                q.push('state=' + state_id);
            }
            if (city_id.length > 0) {
                q.push('city=' + city_id);
            }
            if (company_id.length > 0) {
                q.push('company=' + company_id);
            }
            if (q.length > 0) {
                request = '?' + q.join('&').replace('_', '+');
            }

            window.location = window.location.href + request;
        }
    </script>

<?php require_once('footer.php'); ?>