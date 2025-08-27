<?php

require_once('header.php');

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);
$color_front_end = $result['color_front_end'];

?>

    <style>

        .banner-text h1 {
            font-size: 36px;
        }

        #title {
            color: <?= '#' . $color_front_end ?> !important;
        }

        .categories ul li {
            margin: 5px 20px;
        }

        .categories ul li a {
            font-size: .8rem;
            font-weight: bold;
        }
    </style>


    <!--Banner Start-->
    <div class="banner-slider"
         style="background-image: url(<?= BASE_URL . 'assets/uploads/MktRedesSociais.jpg' ?>)">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1></h1>
            </div>
        </div>
    </div>
    <!--Banner End-->


    <div class="about-area">
        <div class="container">
            <hr>
            <div class="row">
                <div class="col-12 col-md-5">
                    <div class="row">
                        <div class="col text-end">
                            <div class="embed-responsive embed-responsive-4by3">
                                <iframe class="embed-responsive-item" src="http://www.youtube.com/embed/0"
                                        allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>