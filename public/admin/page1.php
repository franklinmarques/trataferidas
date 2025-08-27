<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT * FROM tbl_page ORDER BY page_id ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver páginas</h1>
        </div>
        <div class="content-header-right">
            <a href="page-add.php" class="btn btn-primary btn-sm">Adicionar nova</a>
        </div>
    </section>


    <section class="content">

        <div class="row">
            <div class="col-md-12">


                <div class="box box-info">

                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th>SL</th>
                                <th>Nome da página</th>
                                <th>Banner</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= $row['page_name'] ?></td>
                                    <?php if (is_file(BASE_URL . 'assets/uploads/' . $row['banner'])): ?>
                                        <td><img src="<?= BASE_URL . 'assets/uploads/' . $row['banner'] ?>" alt=""></td>
                                    <?php else: ?>
                                        <td><span class="text-center text-muted">Nenhum banner encontrado</span></td>
                                    <?php endif; ?>
                                    <td><?= $row['status'] ?></td>
                                    <td>
                                        <a href="page-edit.php?id=<?= $row['page_id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="page-delete.php?id=<?= $row['page_id'] ?>" data-bs-toggle="modal"
                                           data-bs-target="#confirm-delete">Excluir</a>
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


<?php
require_once('scripts_js.php');
require_once('footer.php');
?>