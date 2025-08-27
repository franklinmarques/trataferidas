<?php

use PhpOffice\PhpSpreadsheet\IOFactory;

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

$family = $_REQUEST['family'] ?? '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($inputFileName = ($_FILES['file']['tmp_name'] ?? null))) {
        $valid = 0;
        $error_message .= 'O arquivo de entrada não pode estar vazio<br>';
    }

    if ($valid == 1) {
        $spreadsheet = IOFactory::load($inputFileName);
        $sheet_count = $spreadsheet->getSheetCount();
        $services = [];
        for ($i = 0; $i < $sheet_count; $i++) {
            $sheet = $spreadsheet->getSheet($i);
            foreach ($sheet->getRowIterator() as $k => $row) {
                $cellInterator = $row->getCellIterator();
                $cellInterator->setIterateOnlyExistingCells(false);

                //Linha
                $rowService = [];
                foreach ($cellInterator as $cell) {
                    if (!is_null($cell)) {
                        $value = $cell->getCalculatedValue();
                        if (!is_null($value) and strlen(trim($value)) > 0) {
                            $rowService[] = str_replace(' ', '', trim($value));
                        }
                    }
                }
                if (count($rowService) == 2) {
                    $services[] = $rowService;
                }
            }
        }
        $statement = $pdo->prepare("SELECT name FROM tbl_default_service_families");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $existingFamilies = array_column($result, 'name');
        $families = array_values(array_diff(array_unique(array_column($services, 0)), $existingFamilies));

        if ($families) {
            $values = implode(', ', array_pad([], count($families), '(?,NOW(),NOW())'));
            $statement = $pdo->prepare("INSERT INTO tbl_default_service_families (name, created_at, updated_at) VALUES $values");
            $statement->execute($families);
        }

        $statement = $pdo->prepare("SELECT id, name FROM tbl_default_service_families");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $existingFamilies = array_column($result, 'name', 'id');

        foreach ($services as $k => $service) {
            $services[$k][0] = array_search($service[0], $existingFamilies);
        }

        $statement = $pdo->prepare("SELECT name, family_id FROM tbl_default_services");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $existingServices = array_column($result, 'name');

        $newServices = array_filter(array_values($services), function ($service) use ($existingServices) {
            return !in_array($service[1], $existingServices);
        });

        $services = [];
        foreach ($newServices as $newService) {
            $services = array_merge($services, $newService);
        }

        if ($services) {

            $values = implode(', ', array_pad([], count($services) / 2, '(?,?,NOW(),NOW())'));
            $statement = $pdo->prepare("INSERT INTO tbl_default_services (family_id, name, created_at, updated_at) VALUES $values");
            $statement->execute($services);

            $success_message = count($services) . ' Serviços Padrão adicionados com sucesso!';
        } else {
            $error_message = 'Todos os serviços padrão já foram adicionados';
        }

        unset($_POST['name']);
    }
}

$statement = $pdo->prepare("SELECT a.id, a.name FROM tbl_default_service_families a 
                                   INNER JOIN tbl_default_services b ON b.family_id = a.id 
                                   ORDER BY a.name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$families = array_column($result, 'name', 'id');

$statement = $pdo->prepare("SELECT a.id, a.name, b.name AS family FROM tbl_default_services a 
                                   LEFT JOIN tbl_default_service_families b ON b.id = a.family_id
                                   WHERE (b.id = '$family' OR CHAR_LENGTH('$family') = 0)");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Ver serviços padrão</h1>
        </div>
        <div class="content-header-right">
            <a href="default-service-add.php" class="btn btn-primary btn-sm">Adicionar serviços padrão</a>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col">

                <?php if ($error_message): ?>
                    <div class="callout callout-danger">
                        <p><?= $error_message ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="callout callout-success">
                        <p><?= $success_message ?></p>
                    </div>
                <?php endif; ?>

                <div class="box box-info">
                    <form class="form-horizontal" action="#" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col col-md-8 offset-2">
                                <label for="file_xlsx" class="control-label">Importar serviços via planilha
                                    .xlsx</label>
                                <div class="input-group mb-3">
                                    <input type="file" name="file" class="form-control" placeholder="Arquivo .xlsx"
                                           aria-label="Arquivo .xlsx" aria-describedby="form1" id="file_xlsx"
                                           accept=".xlsx">
                                    <button class="btn btn-success" type="submit" id="form1" name="form1">Importar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="box-body">
                        <form id="search_family" class="form" action="#" method="post" autocomplete="off">
                            <div class="form-group row">
                                <label for="family_id"
                                       class="col-sm-3 control-label text-end"><strong>Filtrar por
                                        família</strong></label>
                                <div class="col-sm-6">
                                    <select id="family_id" class="form-select" onchange="filter_family();">
                                        <option value=""<?= strlen($family) == 0 ? ' selected' : '' ?>>Todas</option>
                                        <?php foreach ($families as $familyId => $familyName): ?>
                                            <option value="<?= $familyId ?>"<?= $familyId == $family ? ' selected' : '' ?>><?= $familyName ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <hr>

                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped table-sm">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col" data-searchable="true">Nome</th>
                                <th scope="col" data-searchable="true">Família</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $row['id'] ?></th>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['family'] ?></td>
                                    <td class="text-nowrap">
                                        <a href="default-service-edit.php?id=<?= $row['id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="default-service-delete.php?id=<?= $row['id'] ?>"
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

<?php require_once('scripts_js.php'); ?>

    <script>
        function filter_family() {
            const url = '<?= BASE_URL . $_SERVER['PHP_SELF'] ?>'
            const family_id = document.getElementById('family_id')['value'];

            const q = [];
            let request = '';

            if (family_id.length > 0) {
                q.push('family=' + family_id);
            }
            if (q.length > 0) {
                request = '?' + q.join('&').replace('_', '+');
            }

            window.location = url + request;
        }
    </script>

<?php require_once('footer.php'); ?>