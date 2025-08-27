<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT a.*, b.name AS knowledge_area 
                                  FROM tbl_courses_specializations a 
                                  INNER JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id
                                  ORDER BY a.id ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver especializações do curso</h1>
        </div>
        <div class="content-header-right">
            <a href="course-specialization-add.php" class="btn btn-primary btn-sm">Adicionar nova</a>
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
                                <th scope="col" style="width: 50%;">Área de Conhecimento</th>
                                <th scope="col" style="width: 50%;">Especialização do Curso</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row) : ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                    <td><?= $row['knowledge_area'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td class="text-nowrap">
                                        <a href="course-specialization-edit.php?id=<?= $row['id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="course-specialization-delete.php?id=<?= $row['id'] ?>"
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
                    Cuidado! Todos os dados de ofertas nesta categoria também serão excluídos.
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