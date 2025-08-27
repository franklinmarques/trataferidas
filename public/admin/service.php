<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT a.*, b.name AS family FROM tbl_service a 
                                  LEFT JOIN tbl_default_service_families b ON b.id = a.family_id");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$status = ['Active' => 'Ativo', 'Inactive' => 'Inativo'];
$category = [
        'Affiliate' => 'Afiliado',
        'Professional' => 'Profissional',
        'Product' => 'Produto',
        'Service' => 'Serviço',
        'Other' => 'Outro',
];

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver profissionais de serviços/produtos</h1>
        </div>
        <div class="content-header-right">
            <a href="service-add.php" class="btn btn-primary btn-sm">Adicionar profissional</a>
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
                                <th scope="col" data-searchable="false" data-orderable="false">Foto</th>
                                <th scope="col">Nome</th>
                                <th scope="col">Status</th>
                                <th scope="col">Categoria</th>
                                <th scope="col">Família</th>
                                <th scope="col" style="width: 100%;">Descritivo curto</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                    <td style="width: 130px;">
                                        <?php if (is_file('../assets/uploads/' . $row['photo'])): ?>
                                            <img src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>"
                                                 alt="<?= $row['name']; ?>" style="width: 120px;">
                                        <?php else: ?>
                                            <img src="<?= BASE_URL . 'assets/uploads/no-photo.jpg' ?>"
                                                 alt="<?= $row['name']; ?>" style="width: 120px;">
                                        <?php endif ?>
                                    </td>
                                    <td><?= $row['name'] ?></td>
                                    <td class="text-center"><?= $status[$row['status']] ?? null ?></td>
                                    <td><?= $category[$row['category']] ?? null ?></td>
                                    <td><?= $row['family'] ?></td>
                                    <td><?= $row['short_des'] ?></td>
                                    <td class="text-nowrap">
                                        <a href="service-edit.php?id=<?= $row['id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="service-delete.php?id=<?= $row['id'] ?>"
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