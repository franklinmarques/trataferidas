<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var string $color_front_end
 */

$statement = $pdo->prepare("SELECT * FROM tbl_courses");
$statement->execute();
$courses = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

    <style>

        .bg-area {
            background-image: url('<?= BASE_URL . 'assets/uploads/pessoas2.jpg' ?>');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .headline {
            margin-top: -5px;
            margin-bottom: 20px;
            font-weight: 500;
            border-bottom: 1px solid #c5c5c5;
        }

        table thead {
            background: <?= '#' . $color_front_end ?>;
            color: #fff;
        }

        h6 {
            font-size: .9rem;
        }

        @media only screen and (max-width: 767px) {
            body {
                font-size: .8rem;
            }

            .card .tab-content .tab-pane h4 {
                font-size: 1.25rem;
            }

            h4 {
                font-size: 1.3rem;
            }

            h6 {
                font-size: .8rem;
            }

            .btn-group-sm > .btn, .btn-sm {
                font-size: .8rem;
            }
        }

        .table-responsive {
            margin-top: 15px;
            padding: 5px 0 15px;
        }

    </style>

    <audio id="background_music">
        <source src="<?= BASE_URL . 'media/OrientacoesCuidador.mp3' ?>" type="audio/mpeg">
        Seu navegador não suporta o elemento de áudio.
    </audio>
    <br>

    <div class="single-blog bg-area">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h4 class="fw-bold color-theme">Portal de Cursos</h4>
                </div>
                <div class="col-auto align-self-end text-end mb-2">
                    <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                            onclick="executarAudio();">
                        <i class="fa fa-volume-up text-white"></i></button>
                    <a href="<?= APP_CUIDADOR_URL ?>index.php" class="btn btn-sm btn-primary">
                        <i class="fa fa-arrow-left"></i> Acompanhados
                    </a>
                </div>
            </div>
            <div class="row headline">
                <div class="col">
                    <h6>Os cursos apresentados nesta página são ministrados por instituições não vinculadas ao
                        TrataFeridas, sendo de inteira responsabilidade destas organizações.</h6>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="table-responsive d-block d-md-none">
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col" colspan="2">Curso</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ($courses): ?>
                                <?php foreach ($courses as $course): ?>
                                    <tr>
                                        <td class="w-100"><?= $course['description'] ?></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-primary"
                                                    onclick="seeCourseDetails(
                                                            '<?= $course['description'] ?>',
                                                            '<?= $course['educational_institution'] ?>',
                                                            '<?= $course['website'] ?>',
                                                            '<?= $course['type'] ?>',
                                                            '<?= $course['price'] ?>'
                                                            )">Detalhes
                                            </button>
                                        </td>

                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2">Nenhum curso encontrado</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive d-none d-md-block">
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">Curso</th>
                                <th scope="col">Instituição</th>
                                <th scope="col">Site</th>
                                <th scope="col" class="text-center">Tipo</th>
                                <th scope="col" class="text-center">Valor</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ($courses): ?>
                                <?php foreach ($courses as $course): ?>
                                    <tr>
                                        <td><?= $course['description'] ?></td>
                                        <td><?= $course['educational_institution'] ?></td>
                                        <td><?= $course['website'] ? "<a href='{$course['website']}' target='_blank'><u>{$course['website']}</u></a>" : null ?></td>
                                        <td class="text-center"><?= $course['type'] ?></td>
                                        <td class="text-center"><?= $course['price'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">Nenhum curso encontrado</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modal_course_details" class="modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Detalhes do curso</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

<?php require_once('scripts_js.php'); ?>

    <script>

        function executarAudio() {
            const background_music = document.getElementById('background_music');
            if (background_music !== null) {
                if (!background_music.paused) {
                    background_music.pause();
                    $('.btnAudio i').removeClass('fa-volume-off').addClass('fa-volume-up');
                } else {
                    background_music.play();
                    $('.btnAudio i').removeClass('fa-volume-up').addClass('fa-volume-off');
                }
            }
        }

        function seeCourseDetails(name, institution, site, type, price) {
            $('#modal_course_details .modal-body table tbody').html('<tr>' +
                '<th scope="row">Nome</th><td>' + (name ? name : '<span class="text-muted">Não definido</span>') + '</td>' +
                '</tr><tr>' +
                '<th scope="row">Instituição</th><td>' + (institution ? institution : '<span class="text-muted">Não definida</span>') + '</td>' +
                '</tr><tr>' +
                '<th scope="row">Site</th><td>' + (site ? '<a href="' + site + '" target="_blank"><u>' + site + '</u></a>' : '<span class="text-muted">Não definido</span>') + '</td>' +
                '</tr><tr>' +
                '<th scope="row">Tipo</th><td>' + (type ? type : '<span class="text-muted">Não definido</span>') + '</td>' +
                '</tr><tr>' +
                '<th scope="row">Valor</th><td>' + (price ? price : '<span class="text-muted">Não definido</span>') + '</td>' +
                '</tr>');
            $('#modal_course_details').modal('show');
        }

    </script>

<?php require_once('footer.php'); ?>