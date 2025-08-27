<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT a.id, a.name, a.url, a.photo, b.state_name, c.city_name, a.is_standard, a.is_active 
                                  FROM tbl_partner a
                                  LEFT JOIN tbl_states b ON b.state_id = a.state_id
                                  LEFT JOIN tbl_cities c ON c.city_id = a.city_id");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver parceiros</h1>
        </div>
        <div class="content-header-right">
            <a href="partner-add.php" class="btn btn-primary btn-sm">Adicionar parceiro</a>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col">
                <div class="box box-info">
                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped table-sm">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Photo</th>
                                <th scope="col" style="width: 25%;">Nome</th>
                                <th scope="col" style="width: 25%;">Estado</th>
                                <th scope="col" style="width: 25%;">Cidade</th>
                                <th scope="col" style="width: 25%;">URL</th>
                                <th scope="col">Padrão?</th>
                                <th scope="col">Ativo?</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                    <td style="width: 130px;"><img
                                                src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>"
                                                alt="<?= $row['name'] ?>" style="width: 120px;"></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['state_name'] ?></td>
                                    <td><?= $row['city_name'] ?></td>
                                    <td><a href="<?= $row['url'] ?>"
                                           target="_blank"><?= $row['url'] ?></a></td>
                                    <td class="text-center"><?= $row['is_standard'] ? '<i class="fa fa-check text-success" style="font-size: 2em;"></i>' : '' ?></td>
                                    <td class="text-center"><?= $row['is_active'] ? '<i class="fa fa-check text-success" style="font-size: 2em;"></i>' : '' ?></td>
                                    <td class="text-nowrap">
                                        <a href="partner-edit.php?id=<?= $row['id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="partner-delete.php?id=<?= $row['id'] ?>"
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
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Confirmação de Exclusão</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza de que deseja excluir este item?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
                    <a class="btn btn-danger btn-ok">Excluir</a>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>