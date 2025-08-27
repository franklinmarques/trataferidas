<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$roleNames = [
    'Admin' => 'Administador(a)',
    'Affiliate' => 'Afiliado(a)',
    'Contractor' => 'Contratante/Cliente/Comprador(a)',
    'Professional' => 'Profissional',
    'Product Company' => 'Fornecedor(a) de Produtos',
    'Service Company' => 'Fornecedor(a) de Serviços',
//    'Medical Center' => 'Centro médico',
//    'Medicine Station' => 'Posto de medicamento',
];

$statement = $pdo->prepare("SELECT * FROM tbl_default_service_families");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$role = $_REQUEST['role'] ?? '';

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver família de serviços padrão</h1>
        </div>
        <div class="content-header-right">
            <a href="default-service-family-add.php" class="btn btn-primary btn-sm">Adicionar famílias de serviços
                padrão</a>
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
                                <th scope="col" class="w-50">Família</th>
                                <th scope="col" class="w-50">Perfil de usuário</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $row['id'] ?></th>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $roleNames[$row['role']] ?? $row['role'] ?></td>
                                    <td class="text-nowrap">
                                        <a href="default-service-family-edit.php?id=<?= $row['id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="default-service-family-delete.php?id=<?= $row['id'] ?>"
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
                    Cuidado! Todos os serviços padrão que contém este item também serão excluídos.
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