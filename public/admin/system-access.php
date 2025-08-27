<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */
$uf = $_REQUEST['uf'] ?? '';
$lc = $_REQUEST['lc'] ?? '';
$rl = $_REQUEST['role'] ?? '';
$user = $_REQUEST['user'] ?? '';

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
                                     WHERE c.state_code=?
                                     ORDER BY d.state_id DESC, b.city_name ASC');
$statement->execute([$uf]);
$result = $statement->fetchAll();
$cities = array_column($result, 'city_name', 'city_id');

$statement = $pdo->prepare("SELECT role FROM tbl_user GROUP BY role ORDER BY role ASC");
$statement->execute();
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

$sql = "SELECT a.id, b.name, a.ip_address, a.user_agent, a.session_id,
               IF(a.created_at > 0, DATE_FORMAT(a.created_at, '%d/%m/%Y %H:%i:%s'), NULL) AS create_date, 
               IF(a.deleted_at > 0, DATE_FORMAT(a.deleted_at, '%d/%m/%Y %H:%i:%s'), NULL) AS delete_date
        FROM tbl_system_access a
        INNER JOIN tbl_user b ON b.id = a.user_id
        LEFT JOIN tbl_states c ON c.state_id = b.state_id
        WHERE (c.state_code=? OR CHAR_LENGTH('$uf') = 0) AND 
              (b.city_id=? OR CHAR_LENGTH('$lc') = 0) AND
              (b.role=? OR CHAR_LENGTH('$rl') = 0) AND
              (b.name LIKE ? OR CHAR_LENGTH('$user') = 0)";
$statement = $pdo->prepare($sql);
$statement->execute([$uf, $lc, $rl, "%$user%"]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver acessos de usuários ao sistema</h1>
        </div>
        <div class="content-header-right">
            <a href="#" class="btn btn-danger btn-sm" data-href="system-access-delete-all.php" data-bs-toggle="modal"
               data-bs-target="#confirm-delete-all">Excluir todos</a>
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
                                    <select id="state_id" class="form-select" onchange="filter_system_access();">
                                        <option value=""<?= strlen($uf) == 0 ? ' selected' : '' ?>>Todos</option>
                                        <?php foreach ($states as $stateCode): ?>
                                            <option value="<?= $stateCode ?>"<?= $stateCode == $uf ? ' selected' : '' ?>><?= $stateCode ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <label for="city_id"
                                       class="col-sm-1 control-label text-end"><strong>Cidade</strong></label>
                                <div class="col-sm-4">
                                    <select id="city_id" class="form-select" onchange="filter_system_access();">
                                        <option value=""<?= strlen($lc) == 0 ? ' selected' : '' ?>>Todas</option>
                                        <?php foreach ($cities as $cityId => $cityName): ?>
                                            <option value="<?= $cityId ?>"<?= $cityId == $lc ? ' selected' : '' ?>><?= $cityName ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <label for="role"
                                       class="col-sm-1 control-label text-end"><strong>Papel</strong></label>
                                <div class="col-sm-2">
                                    <select id="role" class="form-select" onchange="filter_system_access();">
                                        <option value=""<?= strlen($rl) == 0 ? ' selected' : '' ?>>Todos</option>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role ?>"<?= $role == $rl ? ' selected' : '' ?>><?= $roleNames[$role] ?? $role ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="user" class="col-sm-3 control-label text-end"><strong>Filtrar por
                                        usuário</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" id="user" class="form-control"
                                           onchange="filter_system_access();" value="<?= $user ?>">
                                </div>
                            </div>
                        </form>
                    </div>
                    <hr>
                    <div class="box-body table-responsive">
                        <table id="example3" class="table table-bordered table-striped table-sm" style="width: 100%;">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">Usuário(a)</th>
                                <th scope="col">Data de entrada</th>
                                <th scope="col">Data de saída</th>
                                <th scope="col">Endereço IP</th>
                                <th scope="col">Agente do usuário</th>
                                <th scope="col">ID da sessão</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ação</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['create_date'] ?></td>
                                    <td><?= $row['delete_date'] ?></td>
                                    <td><?= $row['ip_address'] ?></td>
                                    <td><?= $row['user_agent'] ?></td>
                                    <td><?= $row['session_id'] ?></td>
                                    <td class="text-nowrap">
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="system-access-delete.php?id=<?= $row['id'] ?>"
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
                    Tem certeza de que deseja excluir este item?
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
                    Tem certeza de que deseja excluir todos os itens não utilizados?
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
        function filter_system_access() {
            const state_id = document.getElementById('state_id')['value'];
            const city_id = document.getElementById('city_id')['value'];
            const role = document.getElementById('role')['value'];
            const user = document.getElementById('user')['value'];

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
            if (user.length > 0) {
                q.push('user=' + user);
            }
            if (q.length > 0) {
                request = '?' + q.join('&').replace('_', '+');
            }

            window.location = '<?= ADMIN_URL ?>system-access' + request;
        }

        function filter_user() {
            console.log(this);
        }
    </script>

<?php require_once('footer.php'); ?>