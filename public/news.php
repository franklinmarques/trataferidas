<?php

require_once('header.php');

$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute(array(4));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $page_name = $row['page_name'];
    $page_content = $row['page_content'];
    $banner = $row['banner'];
    $status = $row['status'];
}

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}
?>

    <div class="banner-slider"
         style="background-image: url(<?= BASE_URL; ?>assets/uploads/<?= $banner; ?>)">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1><?= $page_name; ?></h1>
            </div>
        </div>
    </div>


    <div class="blog-page-area">
        <div class="container">
            <div class="row">

                <?php
                $statement = $pdo->prepare("SELECT * FROM tbl_news ORDER BY news_id DESC");
                $statement->execute();
                $total = $statement->rowCount();
                ?>

                <?php if (!$total): ?>
                    <p style="color:red;">Desculpe! Nenhuma notícia encontrada.</p>
                <?php else: ?>

                    <?php
                    /* ===================== Pagination Code Starts ================== */
                    $adjacents = 10;

                    $statement = $pdo->prepare("SELECT * FROM tbl_news ORDER BY news_id DESC");
                    $statement->execute();
                    $total_pages = $statement->rowCount();

                    $targetpage = BASE_URL . 'news.php';
                    $limit = 6;
                    $page = @$_GET['p'];
                    if ($page)
                        $start = ($page - 1) * $limit;
                    else
                        $start = 0;


                    $statement = $pdo->prepare("SELECT
									   t1.news_id,
									   t1.news_title,
			                           t1.news_content,
			                           t1.news_date,
			                           t1.photo,
			                           t1.category_id,

			                           t2.category_id,
			                           t2.category_name
			                           
			                           FROM tbl_news t1
			                           JOIN tbl_category t2
			                           ON t1.category_id = t2.category_id 		                           
			                           ORDER BY t1.news_id 
			                           LIMIT $start, $limit");
                    $statement->execute();
                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);


                    if ($page == 0) $page = 1;
                    $prev = $page - 1;
                    $next = $page + 1;
                    $lastpage = ceil($total_pages / $limit);
                    $lpm1 = $lastpage - 1;
                    $pagination = "";
                    if ($lastpage > 1) {
                        $pagination .= "<div class=\"pagination\">";
                        if ($page > 1)
                            $pagination .= "<a href=\"$targetpage?p=$prev\">&#171; previous</a>";
                        else
                            $pagination .= "<span class=\"disabled\">&#171; previous</span>";
                        if ($lastpage < 7 + ($adjacents * 2))   //not enough pages to bother breaking it up
                        {
                            for ($counter = 1; $counter <= $lastpage; $counter++) {
                                if ($counter == $page)
                                    $pagination .= "<span class=\"current\">$counter</span>";
                                else
                                    $pagination .= "<a href=\"$targetpage?p=$counter\">$counter</a>";
                            }
                        } elseif ($lastpage > 5 + ($adjacents * 2))    //enough pages to hide some
                        {
                            if ($page < 1 + ($adjacents * 2)) {
                                for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++) {
                                    if ($counter == $page)
                                        $pagination .= "<span class=\"current\">$counter</span>";
                                    else
                                        $pagination .= "<a href=\"$targetpage?p=$counter\">$counter</a>";
                                }
                                $pagination .= "...";
                                $pagination .= "<a href=\"$targetpage?p=$lpm1\">$lpm1</a>";
                                $pagination .= "<a href=\"$targetpage?p=$lastpage\">$lastpage</a>";
                            } elseif ($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2)) {
                                $pagination .= "<a href=\"$targetpage?p=1\">1</a>";
                                $pagination .= "<a href=\"$targetpage?p=2\">2</a>";
                                $pagination .= "...";
                                for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++) {
                                    if ($counter == $page)
                                        $pagination .= "<span class=\"current\">$counter</span>";
                                    else
                                        $pagination .= "<a href=\"$targetpage?p=$counter\">$counter</a>";
                                }
                                $pagination .= "...";
                                $pagination .= "<a href=\"$targetpage?p=$lpm1\">$lpm1</a>";
                                $pagination .= "<a href=\"$targetpage?p=$lastpage\">$lastpage</a>";
                            } else {
                                $pagination .= "<a href=\"$targetpage?p=1\">1</a>";
                                $pagination .= "<a href=\"$targetpage?p=2\">2</a>";
                                $pagination .= "...";
                                for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++) {
                                    if ($counter == $page)
                                        $pagination .= "<span class=\"current\">$counter</span>";
                                    else
                                        $pagination .= "<a href=\"$targetpage?p=$counter\">$counter</a>";
                                }
                            }
                        }
                        if ($page < $counter - 1)
                            $pagination .= "<a href=\"$targetpage?p=$next\">next &#187;</a>";
                        else
                            $pagination .= "<span class=\"disabled\">next &#187;</span>";
                        $pagination .= "</div>\n";
                    }
                    /* ===================== Pagination Code Ends ================== */
                    ?>

                    <?php
                    foreach ($result as $row) {
                        ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 blog-item">
                            <div class="latest-item">
                                <div class="latest-photo"
                                     style="background-image: url(<?= BASE_URL; ?>assets/uploads/<?= $row['photo']; ?>)"></div>
                                <div class="latest-text">
                                    <h2>
                                        <a href="<?= BASE_URL . 'news-single.php?id=' . $row['news_id']; ?>"><?= $row['news_title']; ?></a>
                                    </h2>
                                    <ul>
                                        <li>Categoria: <a
                                                    href="<?= BASE_URL . 'category.php?id=' . $row['category_id']; ?>"><?= $row['category_name']; ?></a>
                                        </li>
                                        <li>Data: <?= $row['news_date']; ?></li>
                                    </ul>
                                    <div class="latest-pra">
                                        <p>
                                            <?= substr($row['news_content'], 0, 200) . ' ...'; ?>
                                        </p>
                                        <a href="<?= BASE_URL . 'news-single.php?id=' . $row['news_id']; ?>">Leia
                                            mais</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                <?php endif; ?>

                <div class="col-md-12">
                    <?php if ($total): ?>
                        <?= $pagination; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>