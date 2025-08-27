<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$uf = $_REQUEST['uf'] ?? '';
$lc = $_REQUEST['lc'] ?? '';
$rl = $_REQUEST['role'] ?? '';
$af = $_REQUEST['af'] ?? '';
$conv = $_REQUEST['conv'] ?? '';

$statement = $pdo->prepare('SELECT b.state_id, b.state_code FROM tbl_user a 
                                     INNER JOIN tbl_states b ON b.state_id = a.state_id 
                                     ORDER BY b.state_code ASC');
$statement->execute();
$result = $statement->fetchAll();
$states = array_column($result, 'state_code', 'state_id');

$statement = $pdo->prepare('SELECT b.city_id, b.city_name
                                     FROM tbl_user a
                                     INNER JOIN tbl_cities b ON b.city_id = a.city_id
                                     INNER JOIN tbl_states c ON c.state_id = b.state_id
                                     LEFT JOIN tbl_states d ON d.state_id = c.state_id AND c.state_capital_id = b.city_id
                                     WHERE c.state_id=?
                                     ORDER BY d.state_id DESC, b.city_name ASC');
$statement->execute([$uf]);
$result = $statement->fetchAll();
$cities = array_column($result, 'city_name', 'city_id');

$statement = $pdo->prepare("SELECT role FROM tbl_user 
                                     WHERE (state_id=? OR CHAR_LENGTH('$uf') = 0) AND 
                                           (city_id=? OR CHAR_LENGTH('$lc') = 0) 
                                     GROUP BY role ORDER BY role ASC");
$statement->execute([$uf, $lc]);
$result = $statement->fetchAll();
$roles = array_column($result, 'role', 'role');
$roleNames = [
        'Admin' => 'Administador(a)',
        'Affiliate' => 'Afiliado(a)',
        'Contractor' => 'Contratante',
        'Professional' => 'Profissional',
        'Product Company' => 'Fornecedor(a) de Produtos',
        'Service Company' => 'Fornecedor(a) de Serviços',
        'Medical Center' => 'Centro médico',
        'Medicine Station' => 'Posto de medicamento',
];
$status = ['Active' => 'Ativo', 'Inactive' => 'Inativo'];

$sqlAf = $af == 1 ? 'a.wanna_be_an_affiliate IS NOT NULL' : ($af == 2 ? 'a.wanna_be_an_affiliate IS NULL' : "CHAR_LENGTH('$af') = 0");
$sqlConv = $conv == 1 ? 'a.referral_affiliate_code IS NOT NULL' : ($conv == 2 ? 'a.referral_affiliate_code IS NULL' : "CHAR_LENGTH('$conv') = 0");
$sql = "SELECT a.*, d.city_name, e.state_name,
               IF(a.created_at > 0, DATE_FORMAT(a.created_at, '%d/%m/%Y %H:%i:%s'), NULL) AS create_date, 
               (CASE WHEN a.role IN ('Company', 'Customer') THEN a.cnpj
                     WHEN a.role IN ('Professional', 'Purchaser') THEN a.cpf 
                     END) AS document, 
               b.segment_name,
               FORMAT(f.total_value_per_month, 2, 'de_DE') AS total_value_per_month
        FROM tbl_user a
        LEFT JOIN tbl_segments b ON b.segment_id = a.segment_id
        LEFT JOIN tbl_curriculum_vitae c ON c.user_id = a.id
        LEFT JOIN tbl_cities d ON d.city_id = a.city_id
        LEFT JOIN tbl_states e ON e.state_id = a.state_id
        LEFT JOIN tbl_plan_management f ON f.user_id = a.id AND f.is_active = 1 
        WHERE (a.state_id=? OR CHAR_LENGTH('$uf') = 0) AND 
              (a.city_id=? OR CHAR_LENGTH('$lc') = 0) AND
              (a.role=? OR CHAR_LENGTH('$rl') = 0) AND
              ($sqlAf) AND ($sqlConv)
        ORDER BY a.created_at DESC";
$statement = $pdo->prepare($sql);
$statement->execute([$uf, $lc, $rl]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver usuários</h1>
        </div>
    </section>

    <section class="content">

        <div class="row">
            <div class="col">

                <div class="box box-info">
                    <div class="box-body">
                        <form id="search_user" class="form" action="#" method="post" autocomplete="off">
                            <div class="form-group row">
                                <label for="state_id"
                                       class="col-sm-1 control-label text-end"><strong>Estado</strong></label>
                                <div class="col-sm-2">
                                    <select id="state_id" class="form-select" onchange="filter_user();">
                                        <option value=""<?= strlen($uf) == 0 ? ' selected' : '' ?>>Todos</option>
                                        <?php foreach ($states as $stateId => $stateCode): ?>
                                            <option value="<?= $stateId ?>"<?= $stateId == $uf ? ' selected' : '' ?>><?= $stateCode ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <label for="city_id"
                                       class="col-sm-1 control-label text-end"><strong>Cidade</strong></label>
                                <div class="col-sm-4">
                                    <select id="city_id" class="form-select" onchange="filter_user();">
                                        <option value=""<?= strlen($lc) == 0 ? ' selected' : '' ?>>Todas</option>
                                        <?php foreach ($cities as $cityId => $cityName): ?>
                                            <option value="<?= $cityId ?>"<?= $cityId == $lc ? ' selected' : '' ?>><?= $cityName ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <label for="role"
                                       class="col-sm-1 control-label text-end"><strong>Papel</strong></label>
                                <div class="col-sm-2">
                                    <select id="role" class="form-select" onchange="filter_user();">
                                        <option value=""<?= strlen($rl) == 0 ? ' selected' : '' ?>>Todos</option>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role ?>"<?= $role == $rl ? ' selected' : '' ?>><?= $roleNames[$role] ?? $role ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="wanna_be_an_affiliate"
                                       class="col-sm-1 control-label text-end"><strong>Usuários</strong></label>
                                <div class="col-auto">
                                    <select id="wanna_be_an_affiliate" class="form-select" onchange="filter_user();">
                                        <option value=""<?= strlen($af) == 0 ? ' selected' : '' ?>>Todos</option>
                                        <option value="1"<?= $af == 1 ? ' selected' : '' ?>>Somente afiliados
                                        </option>
                                        <option value="2"<?= $af == 2 ? ' selected' : '' ?>>Somente não
                                            afiliados
                                        </option>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <select id="referral_affiliate_code" class="form-select" onchange="filter_user();">
                                        <option value=""<?= strlen($conv) == 0 ? ' selected' : '' ?>>Todos</option>
                                        <option value="1"<?= $conv == 1 ? ' selected' : '' ?>>Somente convidados
                                        </option>
                                        <option value="2"<?= $conv == 2 ? ' selected' : '' ?>>Somente não
                                            convidados
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <hr>
                    <div class="row mx-1">
                        <label for="role" class="col-auto control-label text-end"><strong>Exibir
                                coluna(s)</strong></label>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="toggle_vis_11" value="option1"
                                       onchange="toggleVis(11)" checked>
                                <label class="form-check-label" for="toggle_vis_11">Data de criação</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="toggle_vis_5" value="option2"
                                       onchange="toggleVis(5)" checked>
                                <label class="form-check-label" for="toggle_vis_5">E-mail</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="toggle_vis_6" value="option3"
                                       onchange="toggleVis(6)" checked>
                                <label class="form-check-label" for="toggle_vis_6">Celular/WhatsApp</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="toggle_vis_10" value="option3"
                                       onchange="toggleVis(10)" checked>
                                <label class="form-check-label" for="toggle_vis_10">Afiliado</label>
                            </div>


                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table id="example4" class="table table-bordered table-striped table-sm" style="width: 100%;">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col">Papel</th>
                                <th scope="col">Família</th>
                                <th scope="col">Status</th>
                                <th scope="col">Nome</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Celular/WhatsApp</th>
                                <th scope="col">Cidade</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Valor mensal</th>
                                <th scope="col">Afiliado</th>
                                <th scope="col">Criado em</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                    <td><?= $roleNames[$row['role']] ?? $row['role'] ?></td>
                                    <td><?= $row['family_or_service'] ?></td>
                                    <td><?= $status[$row['status']] ?? $row['status'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['phone'] ?></td>
                                    <td><?= $row['city_name'] ?></td>
                                    <td><?= $row['state_name'] ?></td>
                                    <td><?= $row['total_value_per_month'] ?></td>
                                    <td class="text-center">
                                        <?= $row['wanna_be_an_affiliate'] ? '<i class="fa fa-check text-success"></i>' : '' ?>
                                    </td>
                                    <td><?= $row['create_date'] ?></td>
                                    <td class="text-nowrap">
                                        <div class="btn-block">
                                            <a href="user-edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                                            <a href="user-issue-billet.php?id=<?= $row['id'] ?>"
                                               class="btn btn-primary btn-sm">Boleto</a>
                                            <?php if ($row['status'] == 'Active') : ?>
                                                <a href="user-edit.php?id=<?= $row['id'] ?>"
                                                   class="btn btn-warning btn-sm">Desativar</a>
                                            <?php else: ?>
                                                <a href="user-edit.php?id=<?= $row['id'] ?>"
                                                   class="btn btn-success btn-sm">Ativar</a>
                                            <?php endif; ?>
                                            <a href="#" class="btn btn-danger btn-sm"
                                               data-href="user-delete.php?id=<?= $row['id'] ?>" data-bs-toggle="modal"
                                               data-bs-target="#confirm-delete">Excluir</a>
                                        </div>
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
                    Cuidado! Todas as notícias desta categoria também serão excluídas.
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
        function filter_user() {
            const state_id = document.getElementById('state_id')['value'];
            const city_id = document.getElementById('city_id')['value'];
            const role = document.getElementById('role')['value'];
            const affiliate = document.getElementById('wanna_be_an_affiliate')['value'];
            const guest = document.getElementById('referral_affiliate_code')['value'];

            const q = [];
            let request = '';

            if (state_id.length > 0) {
                q.push('uf=' + state_id);
            }
            if (city_id.length > 0) {
                q.push('lc=' + city_id);
            }
            if (role.length > 0) {
                q.push('role=' + role);
            }
            if (affiliate.length > 0) {
                q.push('af=' + affiliate);
            }
            if (guest.length > 0) {
                q.push('conv=' + guest);
            }
            if (q.length > 0) {
                request = '?' + q.join('&').replace('_', '+');
            }

            window.location = window.location.origin + window.location.pathname + request;
        }

        const table4 = $("#example4").DataTable({
            iDisplayLength: 100
        });

        function toggleVis(e) {
            const column = table4.column(e);
            column.visible(!column.visible());
        }
    </script>


<?php require_once('footer.php'); ?>