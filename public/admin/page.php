<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form_about'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=1");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-1' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=1");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=1");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }

        $order = 1;
        foreach ($_POST['menu_id_about'] as $k => $idMenu) {
            if (strlen($_POST['menu_name_about'][$k]) > 0 and strlen($_POST['menu_url_about'][$k]) > 0) {
                if (strlen($idMenu) > 0) {
                    $statement = $pdo->prepare("UPDATE tbl_menu SET menu_type=?,page_id=?,menu_name=?,menu_url=?,menu_order=?,menu_private_access=?,menu_parent=? WHERE menu_id=?");
                    $statement->execute(['Page', 1, $_POST['menu_name_about'][$k], $_POST['menu_url_about'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_about'], $idMenu]);
                } else {
                    $statement = $pdo->prepare("INSERT INTO tbl_menu (menu_type,page_id,menu_name,menu_url,menu_order,menu_private_access,menu_parent) VALUES (?,?,?,?,?,?,?)");
                    $statement->execute(['Page', 1, $_POST['menu_name_about'][$k], $_POST['menu_url_about'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_about']]);
                }
                $order++;
            } else {
                $statement = $pdo->prepare("DELETE FROM tbl_menu WHERE menu_id=?");
                $statement->execute([$idMenu]);
            }
        }

        $success_message = 'Dados atualizados com sucesso.';
    }
}


if (isset($_POST['form_faq'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=3");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-3' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=3");
            $statement->execute([$_POST['page_name'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=3");
            $statement->execute([$_POST['page_name'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }
        $success_message = 'Dados atualizados com sucesso.';
    }
}


if (isset($_POST['form_blog'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=4");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-4' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=4");
            $statement->execute([$_POST['page_name'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=4");
            $statement->execute([$_POST['page_name'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }
        $success_message = 'Dados atualizados com sucesso.';
    }
}


if (isset($_POST['form_testimonial'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=5");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-5' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=5");
            $statement->execute([$_POST['page_name'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=5");
            $statement->execute([$_POST['page_name'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }
        $success_message = 'Dados atualizados com sucesso.';
    }
}


if (isset($_POST['form_contact'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=2");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-2' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=2");
            $statement->execute([$_POST['page_name'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=2");
            $statement->execute([$_POST['page_name'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }
        $success_message = 'Dados atualizados com sucesso.';
    }
}


if (isset($_POST['form_term'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=7");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-7' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=7");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=7");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }
        $success_message = 'Dados atualizados com sucesso.';
    }
}

if (isset($_POST['form_privacy'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=8");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-8' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=8");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=8");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }

        $order = 1;
        foreach ($_POST['menu_id_privacy'] as $k => $idMenu) {
            if (strlen($_POST['menu_name_privacy'][$k]) > 0 and strlen($_POST['menu_url_privacy'][$k]) > 0) {
                if (strlen($idMenu) > 0) {
                    $statement = $pdo->prepare("UPDATE tbl_menu SET menu_type=?,page_id=?,menu_name=?,menu_url=?,menu_order=?,menu_private_access=?,menu_parent=? WHERE menu_id=?");
                    $statement->execute(['Page', 1, $_POST['menu_name_privacy'][$k], $_POST['menu_url_privacy'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_privacy'], $idMenu]);
                } else {
                    $statement = $pdo->prepare("INSERT INTO tbl_menu (menu_type,page_id,menu_name,menu_url,menu_order,menu_private_access,menu_parent) VALUES (?,?,?,?,?,?,?)");
                    $statement->execute(['Page', 1, $_POST['menu_name_privacy'][$k], $_POST['menu_url_privacy'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_privacy']]);
                }
                $order++;
            } else {
                $statement = $pdo->prepare("DELETE FROM tbl_menu WHERE menu_id=?");
                $statement->execute([$idMenu]);
            }
        }

        $success_message = 'Dados atualizados com sucesso.';
    }
}

if (isset($_POST['form_disclaimer'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=6");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-6' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=6");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=6");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }

        $order = 1;
        foreach ($_POST['menu_id_disclaimer'] as $k => $idMenu) {
            if (strlen($_POST['menu_name_disclaimer'][$k]) > 0 and strlen($_POST['menu_url_disclaimer'][$k]) > 0) {
                if (strlen($idMenu) > 0) {
                    $statement = $pdo->prepare("UPDATE tbl_menu SET menu_type=?,page_id=?,menu_name=?,menu_url=?,menu_order=?,menu_private_access=?,menu_parent=? WHERE menu_id=?");
                    $statement->execute(['Page', 1, $_POST['menu_name_disclaimer'][$k], $_POST['menu_url_disclaimer'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_disclaimer'], $idMenu]);
                } else {
                    $statement = $pdo->prepare("INSERT INTO tbl_menu (menu_type,page_id,menu_name,menu_url,menu_order,menu_private_access,menu_parent) VALUES (?,?,?,?,?,?,?)");
                    $statement->execute(['Page', 1, $_POST['menu_name_disclaimer'][$k], $_POST['menu_url_disclaimer'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_disclaimer']]);
                }
                $order++;
            } else {
                $statement = $pdo->prepare("DELETE FROM tbl_menu WHERE menu_id=?");
                $statement->execute([$idMenu]);
            }
        }

        $success_message = 'Dados atualizados com sucesso.';
    }
}

if (isset($_POST['form_plan'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=9");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-9' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=6");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=6");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }

        $order = 1;
        foreach ($_POST['menu_id_plan'] as $k => $idMenu) {
            if (strlen($_POST['menu_name_plan'][$k]) > 0 and strlen($_POST['menu_url_plan'][$k]) > 0) {
                if (strlen($idMenu) > 0) {
                    $statement = $pdo->prepare("UPDATE tbl_menu SET menu_type=?,page_id=?,menu_name=?,menu_url=?,menu_order=?,menu_private_access=?,menu_parent=? WHERE menu_id=?");
                    $statement->execute(['Page', 1, $_POST['menu_name_plan'][$k], $_POST['menu_url_plan'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_plan'], $idMenu]);
                } else {
                    $statement = $pdo->prepare("INSERT INTO tbl_menu (menu_type,page_id,menu_name,menu_url,menu_order,menu_private_access,menu_parent) VALUES (?,?,?,?,?,?,?)");
                    $statement->execute(['Page', 1, $_POST['menu_name_plan'][$k], $_POST['menu_url_plan'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_plan']]);
                }
                $order++;
            } else {
                $statement = $pdo->prepare("DELETE FROM tbl_menu WHERE menu_id=?");
                $statement->execute([$idMenu]);
            }
        }

        $success_message = 'Dados atualizados com sucesso.';
    }
}

if (isset($_POST['form_extra'])) {
    $valid = 1;
    if (empty($_POST['page_name'])) {
        $valid = 0;
        $error_message .= 'O nome da página não pode estar vazio<br>';
    }
    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        if ($path != '') {
            // Removing Photo
            $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=10");
            $statement->execute();
            $row = $statement->fetch();
            $banner = $row['banner'] ?? '';
            if (is_file('../assets/uploads/' . $banner)) {
                unlink('../assets/uploads/' . $banner);
            }

            // Uploading New Photo
            $final_name = 'page-banner-10' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,banner=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=6");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $final_name, $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_page SET page_name=?,page_content=?,status=?,meta_title=?,meta_keyword=?,meta_description=? WHERE page_id=6");
            $statement->execute([$_POST['page_name'], $_POST['page_content'], $_POST['status'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);
        }

        $order = 1;
        foreach ($_POST['menu_id_extra'] as $k => $idMenu) {
            if (strlen($_POST['menu_name_extra'][$k]) > 0 and strlen($_POST['menu_url_extra'][$k]) > 0) {
                if (strlen($idMenu) > 0) {
                    $statement = $pdo->prepare("UPDATE tbl_menu SET menu_type=?,page_id=?,menu_name=?,menu_url=?,menu_order=?,menu_private_access=?,menu_parent=? WHERE menu_id=?");
                    $statement->execute(['Page', 1, $_POST['menu_name_extra'][$k], $_POST['menu_url_extra'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_extra'], $idMenu]);
                } else {
                    $statement = $pdo->prepare("INSERT INTO tbl_menu (menu_type,page_id,menu_name,menu_url,menu_order,menu_private_access,menu_parent) VALUES (?,?,?,?,?,?,?)");
                    $statement->execute(['Page', 1, $_POST['menu_name_extra'][$k], $_POST['menu_url_extra'][$k], $order, $_POST['menu_private_access'][$k] ?? 0, $_POST['menu_parent_extra']]);
                }
                $order++;
            } else {
                $statement = $pdo->prepare("DELETE FROM tbl_menu WHERE menu_id=?");
                $statement->execute([$idMenu]);
            }
        }

        $success_message = 'Dados atualizados com sucesso.';
    }
}


$formDeletePhoto = [
        '1' => 'form_delete_photo_about',
        '3' => 'form_delete_photo_faq',
        '4' => 'form_delete_photo_blog',
        '5' => 'form_delete_photo_testimonial',
        '2' => 'form_delete_photo_contact',
        '7' => 'form_delete_photo_terms',
        '8' => 'form_delete_photo_privacy',
        '6' => 'form_delete_photo_disclaimer',
];
$ids = array_keys(array_intersect($formDeletePhoto, $_POST));
foreach ($ids as $id) {
    $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
    $statement->execute([$id]);
    $row = $statement->fetch();
    $banner = $row['banner'] ?? '';
    if (is_file('../assets/uploads/' . $banner)) {
        unlink('../assets/uploads/' . $banner);
    }

    $statement = $pdo->prepare("UPDATE tbl_page SET banner=null WHERE page_id=?");
    $statement->execute([$id]);

    $success_message = 'Dados atualizados com sucesso.';
}


$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([1]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_about = $row['page_name'] ?? '';
$page_content_about = $row['page_content'] ?? '';
$meta_title_about = $row['meta_title'] ?? '';
$meta_keyword_about = $row['meta_keyword'] ?? '';
$meta_description_about = $row['meta_description'] ?? '';
$banner_about = $row['banner'] ?? '';
$status_about = $row['status'] ?? '';


$statement = $pdo->prepare("SELECT menu_id FROM tbl_menu WHERE page_id=?");
$statement->execute([1]);
$result = $statement->fetch(PDO::FETCH_ASSOC);
$menu_parent_about = $result['menu_id'] ?? '';


$statement = $pdo->prepare("SELECT b.*
                                      FROM tbl_menu a 
                                      JOIN tbl_menu b ON b.menu_parent = a.menu_id 
                                      WHERE a.menu_id=?");
$statement->execute([$menu_parent_about]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$menu_id_about = $menu_name_about = $menu_url_about = $menu_access_about = [];
foreach ($result as $k => $row) {
    $menu_id_about[$k + 1] = $row['menu_id'];
    $menu_name_about[$k + 1] = $row['menu_name'];
    $menu_url_about[$k + 1] = $row['menu_url'];
    $menu_access_about[$k + 1] = $row['menu_private_access'] ? 'checked' : '';
}


$statement = $pdo->prepare("SELECT menu_id FROM tbl_menu WHERE page_id=?");
$statement->execute([6]);
$result = $statement->fetch(PDO::FETCH_ASSOC);
$menu_parent_disclaimer = $result['menu_id'] ?? '';


$statement = $pdo->prepare("SELECT b.*
                                      FROM tbl_menu a 
                                      JOIN tbl_menu b ON b.menu_parent = a.menu_id 
                                      WHERE a.menu_id=?");
$statement->execute([$menu_parent_disclaimer]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$menu_id_disclaimer = $menu_name_disclaimer = $menu_url_disclaimer = $menu_access_disclaimer = [];
foreach ($result as $k => $row) {
    $menu_id_disclaimer[$k + 1] = $row['menu_id'];
    $menu_name_disclaimer[$k + 1] = $row['menu_name'];
    $menu_url_disclaimer[$k + 1] = $row['menu_url'];
    $menu_access_disclaimer[$k + 1] = $row['menu_private_access'] ? 'checked' : '';
}


$statement = $pdo->prepare("SELECT menu_id FROM tbl_menu WHERE page_id=?");
$statement->execute([8]);
$result = $statement->fetch(PDO::FETCH_ASSOC);
$menu_parent_privacy = $result['menu_id'] ?? '';


$statement = $pdo->prepare("SELECT b.*
                                      FROM tbl_menu a 
                                      JOIN tbl_menu b ON b.menu_parent = a.menu_id 
                                      WHERE a.menu_id=?");
$statement->execute([$menu_parent_privacy]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$menu_id_privacy = $menu_name_privacy = $menu_url_privacy = $menu_access_privacy = [];
foreach ($result as $k => $row) {
    $menu_id_privacy[$k + 1] = $row['menu_id'];
    $menu_name_privacy[$k + 1] = $row['menu_name'];
    $menu_url_privacy[$k + 1] = $row['menu_url'];
    $menu_access_privacy[$k + 1] = $row['menu_private_access'] ? 'checked' : '';
}


$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([2]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_contact = $row['page_name'] ?? '';
$page_content_contact = $row['page_content'] ?? '';
$meta_title_contact = $row['meta_title'] ?? '';
$meta_keyword_contact = $row['meta_keyword'] ?? '';
$meta_description_contact = $row['meta_description'] ?? '';
$banner_contact = $row['banner'] ?? '';
$status_contact = $row['status'] ?? '';


$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([3]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_faq = $row['page_name'] ?? '';
$page_content_faq = $row['page_content'] ?? '';
$meta_title_faq = $row['meta_title'] ?? '';
$meta_keyword_faq = $row['meta_keyword'] ?? '';
$meta_description_faq = $row['meta_description'] ?? '';
$banner_faq = $row['banner'] ?? '';
$status_faq = $row['status'] ?? '';


$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([4]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_blog = $row['page_name'] ?? '';
$page_content_blog = $row['page_content'] ?? '';
$meta_title_blog = $row['meta_title'] ?? '';
$meta_keyword_blog = $row['meta_keyword'] ?? '';
$meta_description_blog = $row['meta_description'] ?? '';
$banner_blog = $row['banner'] ?? '';
$status_blog = $row['status'] ?? '';


$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([5]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_testimonial = $row['page_name'] ?? '';
$page_content_testimonial = $row['page_content'] ?? '';
$meta_title_testimonial = $row['meta_title'] ?? '';
$meta_keyword_testimonial = $row['meta_keyword'] ?? '';
$meta_description_testimonial = $row['meta_description'] ?? '';
$banner_testimonial = $row['banner'] ?? '';
$status_testimonial = $row['status'] ?? '';


$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([6]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_disclaimer = $row['page_name'] ?? '';
$page_content_disclaimer = $row['page_content'] ?? '';
$meta_title_disclaimer = $row['meta_title'] ?? '';
$meta_keyword_disclaimer = $row['meta_keyword'] ?? '';
$meta_description_disclaimer = $row['meta_description'] ?? '';
$banner_disclaimer = $row['banner'] ?? '';
$status_disclaimer = $row['status'] ?? '';


$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([7]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_term = $row['page_name'] ?? '';
$page_content_term = $row['page_content'] ?? '';
$meta_title_term = $row['meta_title'] ?? '';
$meta_keyword_term = $row['meta_keyword'] ?? '';
$meta_description_term = $row['meta_description'] ?? '';
$banner_term = $row['banner'] ?? '';
$status_term = $row['status'] ?? '';


$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([8]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_privacy = $row['page_name'] ?? '';
$page_content_privacy = $row['page_content'] ?? '';
$meta_title_privacy = $row['meta_title'] ?? '';
$meta_keyword_privacy = $row['meta_keyword'] ?? '';
$meta_description_privacy = $row['meta_description'] ?? '';
$banner_privacy = $row['banner'] ?? '';
$status_privacy = $row['status'] ?? '';


$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([9]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_plan = $row['page_name'] ?? '';
$page_content_plan = $row['page_content'] ?? '';
$meta_title_plan = $row['meta_title'] ?? '';
$meta_keyword_plan = $row['meta_keyword'] ?? '';
$meta_description_plan = $row['meta_description'] ?? '';
$banner_plan = $row['banner'] ?? '';
$status_plan = $row['status'] ?? '';

$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([10]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name_extra = $row['page_name'] ?? '';
$page_content_extra = $row['page_content'] ?? '';
$meta_title_extra = $row['meta_title'] ?? '';
$meta_keyword_extra = $row['meta_keyword'] ?? '';
$meta_description_extra = $row['meta_description'] ?? '';
$banner_extra = $row['banner'] ?? '';
$status_extra = $row['status'] ?? '';

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Configurações de página</h1>
        </div>
    </section>

    <section class="content" style="min-height: auto; margin-bottom: -30px;">
        <div class="row">
            <div class="col-md-12">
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
            </div>
        </div>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-md-12">

                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <button class="nav-link active" id="tab_1" data-bs-toggle="tab" data-bs-target="#tab_pane_1"
                                    type="button" role="tab" aria-controls="tab_pane_1" aria-selected="true">Como
                                Funciona
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_2" data-bs-toggle="tab" data-bs-target="#tab_pane_2"
                                    type="button" role="tab" aria-controls="tab_pane_2" aria-selected="false">Contratar
                                Cuidador
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_3" data-bs-toggle="tab" data-bs-target="#tab_pane_3"
                                    type="button" role="tab" aria-controls="tab_pane_3" aria-selected="false">Blog
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_4" data-bs-toggle="tab" data-bs-target="#tab_pane_4"
                                    type="button" role="tab" aria-controls="tab_pane_4" aria-selected="false">Quero Ser
                                Cuidador
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_5" data-bs-toggle="tab" data-bs-target="#tab_pane_5"
                                    type="button" role="tab" aria-controls="tab_pane_5" aria-selected="false">
                                Contate-nos
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_6" data-bs-toggle="tab" data-bs-target="#tab_pane_6"
                                    type="button" role="tab" aria-controls="tab_pane_6" aria-selected="false">Termos
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_7" data-bs-toggle="tab" data-bs-target="#tab_pane_7"
                                    type="button" role="tab" aria-controls="tab_pane_7" aria-selected="false">
                                Privacidade
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_8" data-bs-toggle="tab" data-bs-target="#tab_pane_8"
                                    type="button" role="tab" aria-controls="tab_pane_8" aria-selected="false">Isenção de
                                responsabilidade
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_9" data-bs-toggle="tab" data-bs-target="#tab_pane_9"
                                    type="button" role="tab" aria-controls="tab_pane_9" aria-selected="false">Planos
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_10" data-bs-toggle="tab" data-bs-target="#tab_pane_10"
                                    type="button" role="tab" aria-controls="tab_pane_10" aria-selected="false">Extra
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">

                        <div class="tab-pane show active" id="tab_pane_1" role="tabpanel" aria-labelledby="tab_1"
                             tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_about"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="page_name"
                                                       id="page_name_about" value="<?= $page_name_about ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_about ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_about"<?= strlen($banner_about) > 0 ? '' : ' disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_about"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_about" value="<?= $meta_title_about ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_about"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword"
                                                          id="meta_keyword_about"
                                                          style="height: 100px;"><?= $meta_keyword_about ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_about" class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_about"
                                                          style="height: 100px;"><?= $meta_description_about ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_about" class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_about" class="form-select">
                                                    <option value="Active"<?= $status_about == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_about == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_about">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_2" role="tabpanel" aria-labelledby="tab_2" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_faq"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="page_name_faq"
                                                       name="page_name" value="<?= $page_name_faq ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_faq ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_faq"<?= strlen($banner_faq) > 0 ? '' : ' disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_faq"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_faq" value="<?= $meta_title_faq ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_faq"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword" id="meta_keyword_faq"
                                                          style="height: 100px;"><?= $meta_keyword_faq ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_faq"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_faq"
                                                          style="height: 100px;"><?= $meta_description_faq ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_faq" class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_faq" class="form-select">
                                                    <option value="Active"<?= $status_faq == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_faq == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form_faq">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_3" role="tabpanel" aria-labelledby="tab_3" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_blog"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="page_name"
                                                       id="page_name_blog" value="<?= $page_name_blog ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_blog ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_blog"<?= strlen($banner_blog) > 0 ? '' : ' disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_blog"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_blog" value="<?= $meta_title_blog ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_blog"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword"
                                                          id="meta_keyword_blog"
                                                          style="height: 100px;"><?= $meta_keyword_blog ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_blog"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_blog"
                                                          style="height: 100px;"><?= $meta_description_blog ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_blog" class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_blog" class="form-select">
                                                    <option value="Active"<?= $status_blog == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_blog == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_blog">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_4" role="tabpanel" aria-labelledby="tab_4" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_testimonial"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="page_name"
                                                       id="page_name_testimonial" value="<?= $page_name_testimonial ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_testimonial ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_testimonial"<?= strlen($banner_testimonial) > 0 ? '' : ' disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_testimonial"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_testimonial"
                                                       value="<?= $meta_title_testimonial ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_testimonial"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword"
                                                          id="meta_keyword_testimonial"
                                                          style="height: 100px;"><?= $meta_keyword_testimonial ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_testimonial"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_testimonial"
                                                          style="height: 100px;"><?= $meta_description_testimonial ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_testimonial"
                                                   class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_testimonial" class="form-select">
                                                    <option value="Active"<?= $status_testimonial == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_testimonial == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_testimonial">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_5" role="tabpanel" aria-labelledby="tab_5" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_contact"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="page_name"
                                                       id="page_name_contact" value="<?= $page_name_contact ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_contact ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_contact"<?= strlen($banner_contact) > 0 ? '' : ' disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_contact"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_contact" value="<?= $meta_title_contact ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_contact"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword"
                                                          id="meta_keyword_contact"
                                                          style="height: 100px;"><?= $meta_keyword_contact ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_contact"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_contact"
                                                          style="height: 100px;"><?= $meta_description_contact ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_contact"
                                                   class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_contact" class="form-select">
                                                    <option value="Active"<?= $status_contact == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_contact == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_contact">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_6" role="tabpanel" aria-labelledby="tab_6" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_term"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="page_name"
                                                       id="page_name_term" value="<?= $page_name_term ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="editor2" class="col-sm-3 control-label text-end"><strong>Conteúdo
                                                    da página *</strong></label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" name="page_content"
                                                          id="editor2"><?= $page_content_term ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_term ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_therm"<?= strlen($banner_term) > 0 ? '' : ' disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_term"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_term" value="<?= $meta_title_term ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_term"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword"
                                                          id="meta_keyword_term"
                                                          style="height: 100px;"><?= $meta_keyword_term ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_term"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_term"
                                                          style="height: 100px;"><?= $meta_description_term ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_term"
                                                   class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_term" class="form-select">
                                                    <option value="Active"<?= $status_term == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_term == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_term">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_7" role="tabpanel" aria-labelledby="tab_7" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_privacy"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="page_name"
                                                       id="page_name_privacy" value="<?= $page_name_privacy ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="editor3" class="col-sm-3 control-label text-end"><strong>Conteúdo
                                                    da página *</strong></label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" name="page_content"
                                                          id="editor3"><?= $page_content_privacy ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_privacy ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_privacy" <?= strlen($banner_privacy) > 0 ? '' : 'disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_privacy"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_privacy" value="<?= $meta_title_privacy ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_privacy"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword"
                                                          id="meta_keyword_privacy"
                                                          style="height: 100px;"><?= $meta_keyword_privacy ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_privacy"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_privacy"
                                                          style="height: 100px;"><?= $meta_description_privacy ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_privacy"
                                                   class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_privacy" class="form-select">
                                                    <option value="Active"<?= $status_privacy == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_privacy == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <fieldset>
                                            <legend>Submenus</legend>
                                            <input type="hidden" name="menu_parent_privacy"
                                                   value="<?= $menu_parent_privacy ?>">
                                            <?php for ($submenu_privacy = 1; $submenu_privacy <= 10; $submenu_privacy++): ?>
                                                <input type="hidden" name="menu_id_privacy[<?= $submenu_privacy ?>]"
                                                       value="<?= $menu_id_privacy[$submenu_privacy] ?? '' ?>">
                                                <div class="form-group row">
                                                    <label for="menu_name_privacy_<?= $submenu_privacy ?>"
                                                           class="col-sm-3 control-label text-end"><strong>Nome do
                                                            submenu <?= $submenu_privacy ?></strong></label>
                                                    <div class="col-sm-3">
                                                        <input class="form-control" type="text"
                                                               name="menu_name_privacy[<?= $submenu_privacy ?>]"
                                                               id="menu_name_privacy_<?= $submenu_privacy ?>"
                                                               value="<?= $menu_name_privacy[$submenu_privacy] ?? '' ?>">
                                                    </div>
                                                    <label for="menu_url_privacy_<?= $submenu_privacy ?>"
                                                           class="col-sm-1 control-label text-end"><strong>URL</strong></label>
                                                    <div class="col-sm-3">
                                                        <input class="form-control" type="text"
                                                               name="menu_url_privacy[<?= $submenu_privacy ?>]"
                                                               id="menu_url_privacy_<?= $submenu_privacy ?>"
                                                               value="<?= $menu_url_privacy[$submenu_privacy] ?? '' ?>">
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="1"
                                                                   name="menu_private_access[<?= $submenu_privacy ?>]"
                                                                   id="menu_access_privacy[<?= $submenu_privacy ?>]" <?= $menu_access_privacy[$submenu_privacy] ?? '' ?>>
                                                            <label class="form-check-label"
                                                                   for="menu_access_privacy[<?= $submenu_privacy ?>]">
                                                                Acesso privado
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endfor; ?>
                                        </fieldset>

                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_privacy">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_8" role="tabpanel" aria-labelledby="tab_8" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_disclaimer"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="page_name"
                                                       id="page_name_disclaimer" value="<?= $page_name_disclaimer ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="editor4" class="col-sm-3 control-label text-end"><strong>Conteúdo
                                                    da página *</strong></label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" name="page_content"
                                                          id="editor4"><?= $page_content_disclaimer ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_disclaimer ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_disclaimer" <?= strlen($banner_disclaimer) > 0 ? '' : 'disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_disclaimer"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_disclaimer" value="<?= $meta_title_disclaimer ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_disclaimer"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword"
                                                          id="meta_keyword_disclaimer"
                                                          style="height: 100px;"><?= $meta_keyword_disclaimer ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_disclaimer"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_disclaimer"
                                                          style="height: 100px;"><?= $meta_description_disclaimer ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_disclaimer"
                                                   class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_disclaimer" class="form-select">
                                                    <option value="Active"<?= $status_disclaimer == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_disclaimer == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <fieldset>
                                            <legend>Submenus</legend>
                                            <input type="hidden" name="menu_parent_disclaimer"
                                                   value="<?= $menu_parent_disclaimer ?>">
                                            <?php for ($submenu_disclaimer = 1; $submenu_disclaimer <= 10; $submenu_disclaimer++): ?>
                                                <input type="hidden"
                                                       name="menu_id_disclaimer[<?= $submenu_disclaimer ?>]"
                                                       value="<?= $menu_id_disclaimer[$submenu_disclaimer] ?? '' ?>">
                                                <div class="form-group row">
                                                    <label for="menu_name_disclaimer_<?= $submenu_disclaimer ?>"
                                                           class="col-sm-3 control-label text-end"><strong>Nome do
                                                            submenu <?= $submenu_disclaimer ?></strong></label>
                                                    <div class="col-sm-3">
                                                        <input class="form-control" type="text"
                                                               name="menu_name_disclaimer[<?= $submenu_disclaimer ?>]"
                                                               id="menu_name_disclaimer_<?= $submenu_disclaimer ?>"
                                                               value="<?= $menu_name_disclaimer[$submenu_disclaimer] ?? '' ?>">
                                                    </div>
                                                    <label for="menu_url_disclaimer_<?= $submenu_disclaimer ?>"
                                                           class="col-sm-1 control-label text-end"><strong>URL</strong></label>
                                                    <div class="col-sm-3">
                                                        <input class="form-control" type="text"
                                                               name="menu_url_disclaimer[<?= $submenu_disclaimer ?>]"
                                                               id="menu_url_disclaimer_<?= $submenu_disclaimer ?>"
                                                               value="<?= $menu_url_disclaimer[$submenu_disclaimer] ?? '' ?>">
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="1"
                                                                   name="menu_private_access[<?= $submenu_disclaimer ?>]"
                                                                   id="menu_access_disclaimer[<?= $submenu_disclaimer ?>]" <?= $menu_access_disclaimer[$submenu_disclaimer] ?? '' ?>>
                                                            <label class="form-check-label"
                                                                   for="menu_access_disclaimer[<?= $submenu_disclaimer ?>]">
                                                                Acesso privado
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endfor; ?>
                                        </fieldset>

                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_disclaimer">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_9" role="tabpanel" aria-labelledby="tab_9" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_plan"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="page_name"
                                                       id="page_name_plan" value="<?= $page_name_plan ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="editor4" class="col-sm-3 control-label text-end"><strong>Conteúdo
                                                    da página *</strong></label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" name="page_content"
                                                          id="editor4"><?= $page_content_plan ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_plan ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_plan" <?= strlen($banner_plan) > 0 ? '' : 'disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_plan"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_plan" value="<?= $meta_title_plan ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_plan"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword"
                                                          id="meta_keyword_plan"
                                                          style="height: 100px;"><?= $meta_keyword_plan ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_plan"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_plan"
                                                          style="height: 100px;"><?= $meta_description_plan ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_plan" class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_plan" class="form-select">
                                                    <option value="Active"<?= $status_plan == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_plan == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <fieldset>
                                            <legend>Submenus</legend>
                                            <input type="hidden" name="menu_parent_plan"
                                                   value="<?= $menu_parent_plan ?? '' ?>">
                                            <?php for ($submenu_plan = 1; $submenu_plan <= 10; $submenu_plan++): ?>
                                                <input type="hidden" name="menu_id_plan[<?= $submenu_plan ?>]"
                                                       value="<?= $menu_id_plan[$submenu_plan] ?? '' ?>">
                                                <div class="form-group row">
                                                    <label for="menu_name_plan_<?= $submenu_plan ?>"
                                                           class="col-sm-3 control-label text-end"><strong>Nome do
                                                            submenu <?= $submenu_plan ?></strong></label>
                                                    <div class="col-sm-3">
                                                        <input class="form-control" type="text"
                                                               name="menu_name_plan[<?= $submenu_plan ?>]"
                                                               id="menu_name_plan_<?= $submenu_plan ?>"
                                                               value="<?= $menu_name_plan[$submenu_plan] ?? '' ?>">
                                                    </div>
                                                    <label for="menu_url_plan_<?= $submenu_plan ?>"
                                                           class="col-sm-1 control-label text-end"><strong>URL</strong></label>
                                                    <div class="col-sm-3">
                                                        <input class="form-control" type="text"
                                                               name="menu_url_plan[<?= $submenu_plan ?>]"
                                                               id="menu_url_plan_<?= $submenu_plan ?>"
                                                               value="<?= $menu_url_plan[$submenu_plan] ?? '' ?>">
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="1"
                                                                   name="menu_private_access[<?= $submenu_plan ?>]"
                                                                   id="menu_access_plan[<?= $submenu_plan ?>]" <?= $menu_access_plan[$submenu_plan] ?? '' ?>>
                                                            <label class="form-check-label"
                                                                   for="menu_access_plan[<?= $submenu_plan ?>]">
                                                                Acesso privado
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endfor; ?>
                                        </fieldset>

                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_plan">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_10" role="tabpanel" aria-labelledby="tab_10" tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="page_name_extra"
                                                   class="col-sm-3 control-label text-end"><strong>Nome da página
                                                    *</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="page_name"
                                                       id="page_name_extra" value="<?= $page_name_extra ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="editor4" class="col-sm-3 control-label text-end"><strong>Conteúdo
                                                    da página *</strong></label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" name="page_content"
                                                          id="editor4"><?= $page_content_extra ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>Banner
                                                    Existente</strong></label>
                                            <div class="col-sm-8">
                                                <img src="<?= BASE_URL . 'assets/uploads/' . $banner_extra ?>"
                                                     alt="" style="height: 100px; max-width: 80%;">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-3">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_extra" <?= strlen($banner_extra) > 0 ? '' : 'disabled' ?>>
                                                    Excluir Banner Existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for=""
                                                   class="col-sm-3 control-label text-end"><strong>Banner</strong></label>
                                            <div class="col-sm-8" style="padding-top: 5px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title_extra"
                                                   class="col-sm-3 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" name="meta_title"
                                                       id="meta_title_extra" value="<?= $meta_title_extra ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_extra"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_keyword"
                                                          id="meta_keyword_extra"
                                                          style="height: 100px;"><?= $meta_keyword_extra ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_extra"
                                                   class="col-sm-3 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" name="meta_description"
                                                          id="meta_description_extra"
                                                          style="height: 100px;"><?= $meta_description_extra ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status_extra" class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select name="status" id="status_extra" class="form-select">
                                                    <option value="Active"<?= $status_extra == 'Active' ? ' selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="Inactive"<?= $status_extra == 'Inactive' ? ' selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <fieldset>
                                            <legend>Submenus</legend>
                                            <input type="hidden" name="menu_parent_extra"
                                                   value="<?= $menu_parent_extra ?? '' ?>">
                                            <?php for ($submenu_extra = 1; $submenu_extra <= 10; $submenu_extra++): ?>
                                                <input type="hidden" name="menu_id_extra[<?= $submenu_extra ?>]"
                                                       value="<?= $menu_id_extra[$submenu_extra] ?? '' ?>">
                                                <div class="form-group row">
                                                    <label for="menu_name_extra_<?= $submenu_extra ?>"
                                                           class="col-sm-3 control-label text-end"><strong>Nome do
                                                            submenu <?= $submenu_extra ?></strong></label>
                                                    <div class="col-sm-3">
                                                        <input class="form-control" type="text"
                                                               name="menu_name_extra[<?= $submenu_extra ?>]"
                                                               id="menu_name_extra_<?= $submenu_extra ?>"
                                                               value="<?= $menu_name_extra[$submenu_extra] ?? '' ?>">
                                                    </div>
                                                    <label for="menu_url_extra_<?= $submenu_extra ?>"
                                                           class="col-sm-1 control-label text-end"><strong>URL</strong></label>
                                                    <div class="col-sm-3">
                                                        <input class="form-control" type="text"
                                                               name="menu_url_extra[<?= $submenu_extra ?>]"
                                                               id="menu_url_extra_<?= $submenu_extra ?>"
                                                               value="<?= $menu_url_extra[$submenu_extra] ?? '' ?>">
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="1"
                                                                   name="menu_private_access[<?= $submenu_extra ?>]"
                                                                   id="menu_access_extra[<?= $submenu_extra ?>]" <?= $menu_access_extra[$submenu_extra] ?? '' ?>>
                                                            <label class="form-check-label"
                                                                   for="menu_access_extra[<?= $submenu_extra ?>]">
                                                                Acesso privado
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endfor; ?>
                                        </fieldset>

                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_extra">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </section>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>