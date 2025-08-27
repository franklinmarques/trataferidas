<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$sql = "SELECT a.user_id, CONCAT(a.name, ' ', a.last_name) AS full_name, a.cpf,
               DATE_FORMAT(a.birth_date, '%d/%m/%Y') AS birthday,
               (CASE a.gender WHEN 'M' THEN 'Masculino' WHEN 'F' THEN 'Feminino' END) AS gender,
               CONCAT_WS('\n', a.phone_number, a.cell_phone_number) AS phone,
               a.photo, b.email, c.name AS deficiency_name
        FROM tbl_curriculum_vitae a
        INNER JOIN tbl_user b ON b.id = a.user_id
        LEFT JOIN tbl_deficiency c ON c.id = a.deficiency_id
        ORDER BY a.name ASC, a.last_name ASC";
$statement = $pdo->prepare($sql);
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver Curriculum Vitae do Profissional</h1>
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
                                <th scope="col">Nome completo</th>
                                <th scope="col">CPF</th>
                                <th scope="col">Data de nascimento</th>
                                <th scope="col">Gênero</th>
                                <th scope="col">Deficiência</th>
                                <th scope="col">Telefone</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Foto</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ação</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                    <td><?= $row['full_name'] ?></td>
                                    <td><?= $row['cpf'] ?></td>
                                    <td><?= $row['birthday'] ?></td>
                                    <td><?= $row['gender'] ?></td>
                                    <td><?= $row['deficiency_name'] ?></td>
                                    <td><?= $row['phone'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['photo'] ?></td>
                                    <td>
                                        <div class="btn-block">
                                            <a href="#" class="btn btn-danger btn-sm"
                                               data-href="curriculum-vitae-delete.php?id=<?= $row['user_id'] ?>"
                                               data-bs-toggle="modal" data-bs-target="#confirm-delete">Excluir</a>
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

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>