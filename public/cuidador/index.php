<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 * @var string $bg
 */

$statement = $pdo->prepare('SELECT * FROM tbl_patients WHERE user_id = ?');
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$patients = [];
foreach ($result as $row) {
    $patients[] = [
        $row['name'],
        '<a href="' . APP_CUIDADOR_URL . 'cadastro-de-acompanhado?id=' . $row['id'] . '" class="btn btn-primary btn-sm" title="Editar cadastro"><i class="fa fa-pencil"></i></a>
         <a href="' . APP_CUIDADOR_URL . 'atividades-do-acompanhado?id=' . $row['id'] . '" class="btn btn-success btn-sm" title="Atendimento">Atender</a>
         <button onclick="delete_patient(' . $row['id'] . ', \'' . $row['name'] . '\');" class="btn btn-danger btn-sm" title="Excluir cadastro"><i class="fa fa-trash"></i></button>'
    ];
}

?>

<style>

    #background {
        background-image: url('<?= $bg ?>');
        position: fixed;
        top: 0;
        opacity: .3;
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center top;
    }

    .container {
        position: relative;
    }

    @media only screen and (max-width: 575px) {
        .container h4 {
            font-size: 1.12rem;
        }
    }

</style>

<audio id="background_music">
    <source src="<?= BASE_URL . 'media/AgendaDoCuidador.mp3' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<div id="background" class="flex justify-content-center align-items-center w-100 vh-100 pt-5"></div>
<div class="container">
    <div class="row my-4">
        <div class="col">
            <h4 class="color-theme fw-bold">Acompanhados</h4>
        </div>
        <div class="col-auto">
            <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                    onclick="executarAudio();">
                <i class="fa fa-volume-up text-white"></i></button>
            <a href="<?= APP_CUIDADOR_URL ?>cadastro-de-acompanhado.php" class="btn btn-sm btn-outline-primary">
                <i class="fa fa-plus"></i> Novo acompanhado
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table id="table_pacientes" class="table table-sm w-100">
            <thead>
            <tr class="bg-theme">
                <th scope="col" nowrap>Nome do acompanhado</th>
                <th scope="col">Ações</th>
            </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<?php include('scripts_js.php'); ?>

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

    $('#table_pacientes').DataTable({
        info: false,
        lengthChange: false,
        iDisplayLength: 50,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        searching: false,
        data: <?= json_encode($patients) ?>,
        columnDefs: [
            {
                width: '100%',
                targets: 0
            },
            {
                width: 'auto',
                className: 'text-center text-nowrap',
                orderable: false,
                targets: -1
            }
        ]
    });

    function delete_patient(id, label) {
        if (confirm('Deseja realmente excluir o paciente "' + label + '"?')) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Patient.php/deletePatient' ?>',
                type: 'POST',
                data: {id: id},
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    }
                },
                error: () => {
                    alert('Não foi possível excluir o paciente "' + label + '"');
                }
            });
        }
    }

</script>

<?php include('footer.php'); ?>
