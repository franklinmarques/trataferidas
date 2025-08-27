<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT t1.news_id,
                                        t1.news_title,
                                        t1.news_content,
                                        t1.media_type,
                                        t1.photo,
                                        t1.video_url,
                                        t1.category_id,
                                        t2.category_id,
                                        t2.category_name
                                    FROM tbl_news t1
                                    JOIN tbl_category t2
                                    ON t1.category_id = t2.category_id
                                    ORDER BY t1.news_id DESC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver notícias</h1>
        </div>
        <div class="content-header-right">
            <a href="news-add.php" class="btn btn-primary btn-sm">Adicionar nova</a>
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
                                <th scope="col" data-searchable="false" data-orderable="false">Tipo</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Miniatura</th>
                                <th scope="col" style="width: 100%;">Título</th>
                                <th scope="col">Categoria</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                    <th scope="row" class="text-center"><?= $row['media_type'] ?></th>
                                    <td>
                                        <?php if ($row['media_type'] === 'Video'): ?>
                                            <?php if (strlen($row['video_url'] ?? '') > 0): ?>
                                                <div class="embed-responsive embed-responsive-16by9">
                                                    <iframe class="embed-responsive-item" src="<?= $row['video_url'] ?>"
                                                            allowfullscreen></iframe>
                                                </div>
                                            <?php endif; ?>
                                        <?php elseif (strlen($row['video_url'] ?? '') > 0): ?>
                                            <?php if ($row['photo'] == ''): ?>
                                                <img src="../assets/uploads/no-photo1.jpg" alt="" style="width: 180px;">
                                            <?php else: ?>
                                                <img src="../assets/uploads/<?= $row['photo'] ?>"
                                                     alt="<?= $row['news_title'] ?>" style="width: 180px;">
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['news_title'] ?></td>
                                    <td><?= $row['category_name'] ?></td>
                                    <td class="text-nowrap">
                                        <a href="news-edit.php?id=<?= $row['news_id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="news-delete.php?id=<?= $row['news_id'] ?>"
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