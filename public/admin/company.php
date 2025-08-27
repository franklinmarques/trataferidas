<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT company_id, company_name, company_logo FROM tbl_company");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver empresas</h1>
        </div>
        <div class="content-header-right">
            <a href="company-add.php" class="btn btn-primary btn-sm">Adicionar nova</a>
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
                                <th scope="col" data-searchable="false" data-orderable="false">Logo</th>
                                <th scope="col" style="width: 100%;">Nome</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i; ?></th>
                                    <td>
                                        <?php if ($row['company_logo'] == ''): ?>
                                            <img src="../assets/uploads/no-photo1.jpg" alt="" style="width: 180px;">
                                        <?php else: ?>
                                            <img src="../assets/uploads/<?= $row['company_logo'] ?>"
                                                 alt="<?= $row['company_name'] ?>" style="width: 180px;">
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['company_name']; ?></td>
                                    <td class="text-nowrap">
                                        <a href="company-edit.php?id=<?= $row['company_id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="company-delete.php?id=<?= $row['company_id'] ?>"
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