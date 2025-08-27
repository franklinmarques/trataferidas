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
        $products = [];
        for ($i = 0; $i < $sheet_count; $i++) {
            $sheet = $spreadsheet->getSheet($i);
            foreach ($sheet->getRowIterator() as $k => $row) {
                $cellInterator = $row->getCellIterator();
                $cellInterator->setIterateOnlyExistingCells(false);

                //Linha
                foreach ($cellInterator as $cell) {
                    if (!is_null($cell)) {
                        $value = $cell->getCalculatedValue();
                        if (!is_null($value) and strlen(trim($value)) > 0) {
                            $products[] = str_replace(' ', '', trim($value));
                        }
                    }
                }
            }
        }

        $statement = $pdo->prepare("SELECT name FROM tbl_default_products");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $existingProducts = array_column($result, 'name');

        $products = array_diff($products, $existingProducts);
        $caseInsensitiveProducts = array_map(function ($product) {
            return str_replace(' ', '', trim(strtolower($product)));
        }, $products);
        $caseInsensitiveProducts = array_unique($caseInsensitiveProducts);
        $products = array_values(array_intersect_key($products, $caseInsensitiveProducts));

        if ($products) {
            $values = implode(',', array_pad([], count($products), '(?,NOW(),NOW())'));
            $statement = $pdo->prepare("INSERT INTO tbl_specialties (description, created_at, updated_at) VALUES $values");
            $statement->execute($products);

            $success_message = count($products) . ' Experiências adicionadas com sucesso!';
        } else {
            $error_message = 'Todas as experiências já foram adicionadas';
        }

        unset($_POST['name']);
    }
}

$statement = $pdo->prepare("SELECT a.id, a.name FROM tbl_default_service_families a 
                                   INNER JOIN tbl_specialties b ON b.service_family_id = a.id 
                                   ORDER BY a.name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$families = array_column($result, 'name', 'id');

$statement = $pdo->prepare("SELECT a.id, a.description, b.name FROM tbl_specialties a 
                                   LEFT JOIN tbl_default_service_families b ON b.id = a.service_family_id
                                   WHERE (b.id = '$family' OR CHAR_LENGTH('$family') = 0)");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Experiências/Vivências</h1>
        </div>
        <div class="content-header-right">
            <a href="<?= ADMIN_URL ?>experience-add.php" class="btn btn-primary btn-sm">Adicionar experiência</a>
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
                                <label for="file_xlsx" class="control-label">Importar experiências via planilha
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
                                <th scope="col">ID</th>
                                <th scope="col" data-searchable="true">Nome</th>
                                <th scope="col" data-searchable="true">Família</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $row): ?>
                                <tr>
                                    <th scope="row" class="text-end"><?= $row['id'] ?></th>
                                    <td><?= $row['description'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td class="text-nowrap">
                                        <a href="<?= ADMIN_URL ?>experience-edit.php?id=<?= $row['id'] ?>"
                                           class="btn btn-primary btn-sm">Editar</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="<?= ADMIN_URL ?>experience-delete.php?id=<?= $row['id'] ?>"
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