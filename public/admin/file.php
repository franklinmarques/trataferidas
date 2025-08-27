<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT file_id, file_title, file_name FROM tbl_file");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver arquivos</h1>
        </div>
        <div class="content-header-right">
            <a href="file-add.php" class="btn btn-primary btn-sm">Adicionar novo</a>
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
                                <th scope="col" style="width: 50%;">Título do arquivo</th>
                                <th scope="col" style="width: 50%;">Nome do arquivo</th>
                                <th scope="col" data-searchable="false" data-orderable="false" nowrap>Copiar link</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                    <td><?= $row['file_title'] ?></td>
                                    <td><?= $row['file_name'] ?></td>
                                    <td>
                                        <?php if ($row['file_name']): ?>
                                            <a download="<?= $row['file_name'] ?>"
                                               href="../assets/uploads/<?= $row['file_name'] ?>">Clique aqui</a>
                                        <?php else: ?>
                                            <span class="text-muted">Nenhum arquivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="file-edit.php?id=<?= $row['file_id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="file-delete.php?id=<?= $row['file_id'] ?>"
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