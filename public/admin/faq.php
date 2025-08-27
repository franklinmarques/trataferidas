<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT t1.faq_id,
                                        t1.faq_title,
                                        t1.faq_content,
                                        t1.faq_category_id,
                                        t2.faq_category_id,
                                        t2.faq_category_name
                                    FROM tbl_faq t1
                                    JOIN tbl_faq_category t2
                                    ON t1.faq_category_id = t2.faq_category_id");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver FAQs (Frequently Asked Questions)</h1>
        </div>
        <div class="content-header-right">
            <a href="faq-add.php" class="btn btn-primary btn-sm">Adicionar nova</a>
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
                                <th scope="col" style="width: 22%;" nowrap>Título da FAQ</th>
                                <th scope="col" style="width: 56%;">Conteúdo da FAQ</th>
                                <th scope="col" style="width: 22%;" nowrap>Categoria da FAQ</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                    <td><?= $row['faq_title'] ?></td>
                                    <td><?= $row['faq_content'] ?></td>
                                    <td><?= $row['faq_category_name'] ?></td>
                                    <td class="text-nowrap">
                                        <a href="faq-edit.php?id=<?= $row['faq_id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="faq-delete.php?id=<?= $row['faq_id'] ?>"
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