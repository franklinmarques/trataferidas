<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['facebook'], 'Facebook']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['twitter'], 'Twitter']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['linkedin'], 'LinkedIn']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['pinterest'], 'Pinterest']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['youtube'], 'YouTube']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['instagram'], 'Instagram']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['tumblr'], 'Tumblr']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['flickr'], 'Flickr']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['reddit'], 'Reddit']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['snapchat'], 'Snapchat']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['whatsapp'], 'WhatsApp']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['quora'], 'Quora']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['stumbleupon'], 'StumbleUpon']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['delicious'], 'Delicious']);

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute([$_POST['digg'], 'Digg']);

    $success_message = 'URLs de mídia social foram salvas com sucesso.';
}

$statement = $pdo->prepare("SELECT * FROM tbl_social");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$facebook = '';
$twitter = '';
$linkedin = '';
$pinterest = '';
$youtube = '';
$instagram = '';
$tumblr = '';
$flickr = '';
$reddit = '';
$snapchat = '';
$whatsapp = '';
$quora = '';
$stumbleupon = '';
$delicious = '';
$digg = '';
foreach ($result as $row) {
    if ($row['social_name'] == 'Facebook') {
        $facebook = $row['social_url'];
    }
    if ($row['social_name'] == 'Twitter') {
        $twitter = $row['social_url'];
    }
    if ($row['social_name'] == 'LinkedIn') {
        $linkedin = $row['social_url'];
    }
    if ($row['social_name'] == 'Pinterest') {
        $pinterest = $row['social_url'];
    }
    if ($row['social_name'] == 'YouTube') {
        $youtube = $row['social_url'];
    }
    if ($row['social_name'] == 'Instagram') {
        $instagram = $row['social_url'];
    }
    if ($row['social_name'] == 'Tumblr') {
        $tumblr = $row['social_url'];
    }
    if ($row['social_name'] == 'Flickr') {
        $flickr = $row['social_url'];
    }
    if ($row['social_name'] == 'Reddit') {
        $reddit = $row['social_url'];
    }
    if ($row['social_name'] == 'Snapchat') {
        $snapchat = $row['social_url'];
    }
    if ($row['social_name'] == 'WhatsApp') {
        $whatsapp = $row['social_url'];
    }
    if ($row['social_name'] == 'Quora') {
        $quora = $row['social_url'];
    }
    if ($row['social_name'] == 'StumbleUpon') {
        $stumbleupon = $row['social_url'];
    }
    if ($row['social_name'] == 'Delicious') {
        $delicious = $row['social_url'];
    }
    if ($row['social_name'] == 'Digg') {
        $digg = $row['social_url'];
    }
}

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Mídias Sociais</h1>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col">
                <form class="form-horizontal" action="" method="post">
                    <div class="box box-info">
                        <div class="box-body">
                            <p style="padding-bottom: 20px;">Se você não quiser mostrar uma mídia social na sua página
                                inicial, basta deixar o campo de entrada em branco.</p>

                            <div class="form-group row">
                                <label for="facebook"
                                       class="col-sm-2 control-label text-end"><strong>Facebook</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="facebook" name="facebook"
                                           value="<?= $facebook ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="twitter" class="col-sm-2 control-label text-end"><strong>X</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="twitter" name="twitter"
                                           value="<?= $twitter ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="linkedin"
                                       class="col-sm-2 control-label text-end"><strong>LinkedIn</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="linkedin" name="linkedin"
                                           value="<?= $linkedin ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pinterest"
                                       class="col-sm-2 control-label text-end"><strong>Pinterest</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="pinterest" name="pinterest"
                                           value="<?= $pinterest ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="youtube"
                                       class="col-sm-2 control-label text-end"><strong>YouTube</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="youtube" name="youtube"
                                           value="<?= $youtube ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="instagram"
                                       class="col-sm-2 control-label text-end"><strong>Instagram</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="instagram" name="instagram"
                                           value="<?= $instagram ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tumblr"
                                       class="col-sm-2 control-label text-end"><strong>Tumblr</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="tumblr" name="tumblr"
                                           value="<?= $tumblr ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="flickr"
                                       class="col-sm-2 control-label text-end"><strong>Flickr</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="flickr" name="flickr"
                                           value="<?= $flickr ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="reddit"
                                       class="col-sm-2 control-label text-end"><strong>Reddit</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="reddit" name="reddit"
                                           value="<?= $reddit ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="snapchat"
                                       class="col-sm-2 control-label text-end"><strong>Snapchat</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="snapchat" name="snapchat"
                                           value="<?= $snapchat ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="whatsapp"
                                       class="col-sm-2 control-label text-end"><strong>WhatsApp</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="whatsapp" name="whatsapp"
                                           value="<?= $whatsapp ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="quora"
                                       class="col-sm-2 control-label text-end"><strong>Quora</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="quora" name="quora"
                                           value="<?= $quora ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="stumbleupon"
                                       class="col-sm-2 control-label text-end"><strong>StumbleUpon</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="stumbleupon" name="stumbleupon"
                                           value="<?= $stumbleupon ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="delicious"
                                       class="col-sm-2 control-label text-end"><strong>Delicious</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="delicious" name="delicious"
                                           value="<?= $delicious ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="digg"
                                       class="col-sm-2 control-label text-end"><strong>Digg</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="digg" name="digg" value="<?= $digg ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"></label>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success pull-left" name="form1">Salvar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </section>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>