<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

// Preventing the direct access of this page.
if (!isset($_REQUEST['id'])) {
    header('location: index.php');
    exit;
}

// Check the category is valid or not.
$statement = $pdo->prepare("SELECT * FROM tbl_category WHERE category_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: index.php');
    exit;
}

// Getting the detailed data
$statement = $pdo->prepare("SELECT * FROM tbl_category WHERE category_id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$category_id = $row['category_id'] ?? null;
$category_name = $row['category_name'] ?? null;

$statement = $pdo->prepare("SELECT * FROM tbl_news WHERE category_id=? ORDER BY news_id DESC");
$statement->execute([$category_id]);
$total = $statement->rowCount();

/* ===================== Pagination Code Starts ================== */
$adjacents = 10;

$statement = $pdo->prepare("SELECT * FROM tbl_news WHERE category_id=? ORDER BY news_id DESC");
$statement->execute([$category_id]);
$total_pages = $statement->rowCount();

$targetpage = BASE_URL;
$limit = 6;
$page = $_GET['p'] ?? null;
$start = $page ? ($page - 1) * $limit : 0;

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
			                           WHERE t1.category_id=?
			                           ORDER BY t1.news_id 
			                           LIMIT $start,$limit");
$statement->execute([$category_id]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);


$s1 = $_REQUEST['id'];

if ($page == 0) {
    $page = 1;
}
$prev = $page - 1;
$next = $page + 1;
$lastpage = ceil($total_pages / $limit);
$lpm1 = $lastpage - 1;
$pagination = "";
$counter = 0;
if ($lastpage > 1) {
    $pagination .= "<div class=\"pagination\">";
    if ($page > 1) {
        $pagination .= "<a href=\"$targetpage?id=$s1&p=$prev\">&#171; anterior</a>";
    } else {
        $pagination .= "<span class=\"disabled\">&#171; anterior</span>";
    }

    // not enough pages to bother breaking it up
    if ($lastpage < 7 + ($adjacents * 2)) {
        for ($counter = 1; $counter <= $lastpage; $counter++) {
            if ($counter == $page) {
                $pagination .= "<span class=\"current\">$counter</span>";
            } else {
                $pagination .= "<a href=\"$targetpage?id=$s1&p=$counter\">$counter</a>";
            }
        }

        // enough pages to hide some
    } elseif ($lastpage > 5 + ($adjacents * 2)) {
        if ($page < 1 + ($adjacents * 2)) {
            for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++) {
                if ($counter == $page) {
                    $pagination .= "<span class=\"current\">$counter</span>";
                } else {
                    $pagination .= "<a href=\"$targetpage?id=$s1&p=$counter\">$counter</a>";
                }
            }
            $pagination .= "...";
            $pagination .= "<a href=\"$targetpage?id=$s1&p=$lpm1\">$lpm1</a>";
            $pagination .= "<a href=\"$targetpage?id=$s1&p=$lastpage\">$lastpage</a>";
        } elseif ($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2)) {
            $pagination .= "<a href=\"$targetpage?id=$s1&p=1\">1</a>";
            $pagination .= "<a href=\"$targetpage?id=$s1&p=2\">2</a>";
            $pagination .= "...";
            for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++) {
                if ($counter == $page) {
                    $pagination .= "<span class=\"current\">$counter</span>";
                } else {
                    $pagination .= "<a href=\"$targetpage?id=$s1&p=$counter\">$counter</a>";
                }
            }
            $pagination .= "...";
            $pagination .= "<a href=\"$targetpage?id=$s1&p=$lpm1\">$lpm1</a>";
            $pagination .= "<a href=\"$targetpage?id=$s1&p=$lastpage\">$lastpage</a>";
        } else {
            $pagination .= "<a href=\"$targetpage?id=$s1&p=1\">1</a>";
            $pagination .= "<a href=\"$targetpage?id=$s1&p=2\">2</a>";
            $pagination .= "...";
            for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++) {
                if ($counter == $page) {
                    $pagination .= "<span class=\"current\">$counter</span>";
                } else {
                    $pagination .= "<a href=\"$targetpage?id=$s1&p=$counter\">$counter</a>";
                }
            }
        }
    }

    if ($page < $counter - 1) {
        $pagination .= "<a href=\"$targetpage?id=$s1&p=$next\">próxima &#187;</a>";
    } else {
        $pagination .= "<span class=\"disabled\">próxima &#187;</span>";
    }

    $pagination .= "</div>\n";
}
/* ===================== Pagination Code Ends ================== */

?>

    <div class="banner-slider" style="background-color: #333;">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1><?= $category_name ?></h1>
            </div>
        </div>
    </div>

    <div class="blog-page-area">
        <div class="container">
            <div class="row">
                <?php if ($total): ?>
                    <?php foreach ($result as $row): ?>
                        <div class="col-md-4 col-sm-6 blog-item">
                            <div class="latest-item">
                                <div class="latest-photo"
                                     style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>);"></div>
                                <div class="latest-text">
                                    <h2>
                                        <a href="<?= BASE_URL . 'news-single.php?id=' . $row['news_id'] ?>"><?= $row['news_title'] ?></a>
                                    </h2>
                                    <ul>
                                        <li>Categoria: <a
                                                    href="<?= BASE_URL . 'category.php?id=' . $row['category_id'] ?>"><?= $row['category_name'] ?></a>
                                        </li>
                                        <li>Data: <?= str_replace('-', '/', $row['news_date']) ?></li>
                                    </ul>
                                    <div class="latest-pra">
                                        <p>
                                            <?= substr($row['news_content'], 0, 200) . ' ...' ?>
                                        </p>
                                        <a href="<?= BASE_URL . 'news-single.php?id=' . $row['news_id'] ?>">Leia
                                            mais</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: red;">Sorry! No News is found.</p>
                <?php endif; ?>

                <div class="col-md">
                    <?php if ($total): ?>
                        <?= $pagination ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>


<?php
require_once('scripts_js.php');
require_once('footer.php');
?>