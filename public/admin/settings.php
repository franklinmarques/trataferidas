<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = $ext = '';

if (isset($_POST['form_logo'])) {
    $valid = 1;

    $path = $_FILES['photo_logo']['name'] ?? null;
    $path_tmp = $_FILES['photo_logo']['tmp_name'] ?? null;

    if ($path == '') {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma foto<br>';
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        // removing the existing photo
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $logo = $row['logo'];
        if (is_file('../assets/uploads/' . $logo)) {
            unlink('../assets/uploads/' . $logo);
        }

        // updating the data
        $final_name = 'logo' . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET logo=? WHERE id=1");
        $statement->execute([$final_name]);

        $success_message = 'O logotipo foi atualizado com sucesso.';
    }
}

if (isset($_POST['form_logo_admin'])) {
    $valid = 1;

    $path = $_FILES['photo_logo_admin']['name'] ?? null;
    $path_tmp = $_FILES['photo_logo_admin']['tmp_name'] ?? null;

    if ($path == '') {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma foto<br>';
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        // removing the existing photo
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $logo_admin = $row['logo_admin'];
        if (is_file('../assets/uploads/' . $logo_admin)) {
            unlink('../assets/uploads/' . $logo_admin);
        }

        // updating the data
        $final_name = 'logo_admin' . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET logo_admin=? WHERE id=1");
        $statement->execute([$final_name]);

        $success_message = 'O logotipo do administrador foi atualizado com sucesso.';
    }
}

if (isset($_POST['form2'])) {
    $valid = 1;

    $path = $_FILES['photo_favicon']['name'] ?? null;
    $path_tmp = $_FILES['photo_favicon']['tmp_name'] ?? null;

    if ($path == '') {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma foto<br>';
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        // removing the existing photo
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $favicon = $row['favicon'];
        if (is_file('../assets/uploads/' . $favicon)) {
            unlink('../assets/uploads/' . $favicon);
        }

        // updating the data
        $final_name = 'favicon' . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET favicon=? WHERE id=1");
        $statement->execute([$final_name]);

        $success_message = 'Favicon atualizado com sucesso.';
    }
}


if (isset($_POST['form_login_bg'])) {
    $valid = 1;

    $path = $_FILES['login_bg']['name'] ?? null;
    $path_tmp = $_FILES['login_bg']['tmp_name'] ?? null;

    if ($path == '') {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma foto<br>';
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        // removing the existing photo
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $login_bg = $row['login_bg'];
        $favicon = $row['favicon'];
        if (is_file('../assets/uploads/' . $login_bg)) {
            unlink('../assets/uploads/' . $login_bg);
        }

        // updating the data
        $final_name = 'login_bg' . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET login_bg=? WHERE id=1");
        $statement->execute([$final_name]);

        $success_message = 'O plano de fundo de login foi atualizado com sucesso.';

    }
}


if (isset($_POST['form_login_cuidador_bg'])) {
    $valid = 1;

    $path = $_FILES['login_cuidador_bg']['name'] ?? null;
    $path_tmp = $_FILES['login_cuidador_bg']['tmp_name'] ?? null;

    if ($path == '') {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma foto<br>';
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        // removing the existing photo
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $login_cuidador_bg = $row['login_cuidador_bg'];
        $favicon = $row['favicon'];
        if (is_file('../images/' . $login_cuidador_bg)) {
            unlink('../images/' . $login_cuidador_bg);
        }

        // updating the data
        $final_name = 'login_cuidador_bg' . '.' . $ext;
        move_uploaded_file($path_tmp, '../images/' . $final_name);

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET login_cuidador_bg=? WHERE id=1");
        $statement->execute([$final_name]);

        $success_message = 'O plano de fundo de login do cuidador foi atualizado com sucesso.';

    }
}

if (isset($_POST['form3'])) {

    // updating the database
    $statement = $pdo->prepare("UPDATE tbl_settings SET footer_copyright=?, contact_address=?, contact_email=?, contact_phone=?, contact_map_iframe=? WHERE id=1");
    $statement->execute([$_POST['footer_copyright'], $_POST['contact_address'], $_POST['contact_email'], $_POST['contact_phone'], $_POST['contact_map_iframe']]);

    $success_message = 'As configurações de rodapé e contato foram atualizadas com sucesso.';

}

if (isset($_POST['form4'])) {
    // updating the database
    $statement = $pdo->prepare("UPDATE tbl_settings SET receive_email=?, receive_email_subject=?,receive_email_thank_you_message=? WHERE id=1");
    $statement->execute([$_POST['receive_email'], $_POST['receive_email_subject'], $_POST['receive_email_thank_you_message']]);

    $success_message = 'As configurações de e-mails de contato foram atualizadas com sucesso.';
}


if (isset($_POST['form5'])) {
    // updating the database
    $statement = $pdo->prepare("UPDATE tbl_settings SET total_recent_news_footer=?, total_popular_news_footer=?, total_recent_news_sidebar=?, total_popular_news_sidebar=?, total_recent_news_home_page=? WHERE id=1");
    $statement->execute([$_POST['total_recent_news_footer'], $_POST['total_popular_news_footer'], $_POST['total_recent_news_sidebar'], $_POST['total_popular_news_sidebar'], $_POST['total_recent_news_home_page']]);

    $success_message = 'As configurações da barra lateral foram atualizadas com sucesso.';
}

if (isset($_POST['form_option'])) {
    $statement = $pdo->prepare("UPDATE tbl_settings SET affiliate_id=?, how_many_result_per_page=?, default_location=? WHERE id=1");
    $statement->execute([$_POST['affiliate_id'], $_POST['how_many_result_per_page'], $_POST['default_location']]);

    $success_message = 'A opção Site foi atualizada com sucesso.';
}


if (isset($_POST['form6'])) {
    $valid = 1;

    $path = $_FILES['background_music']['name'] ?? null;
    $path_tmp = $_FILES['background_music']['tmp_name'] ?? null;

    if (strlen($path ?? '') > 0) {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'mp3' && $ext != 'wma' && $ext != 'wav' && $ext != 'ogg') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo mp3, wma, wav ou ogg<br>';
        }
    }

    $path_2 = $_FILES['background_music_2']['name'] ?? null;
    $path_tmp_2 = $_FILES['background_music_2']['tmp_name'] ?? null;

    if (strlen($path_2 ?? '') > 0) {
        $ext_2 = pathinfo($path_2, PATHINFO_EXTENSION);
        $file_name_2 = basename($path_2, '.' . $ext_2);
        if ($ext_2 != 'mp3' && $ext_2 != 'wma' && $ext_2 != 'wav' && $ext_2 != 'ogg') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo mp3, wma, wav ou ogg<br>';
        }
    }

    if ($valid == 1) {
        // removing the existing photo
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $backgroundMusic = $row['background_music'];
        if (is_file('../assets/uploads/' . $backgroundMusic)) {
            unlink('../assets/uploads/' . $backgroundMusic);
        }

        // updating the data
        if (strlen($path ?? '') > 0) {
            $final_name = $path;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);
        } else {
            $final_name = null;
        }

        // removing the existing photo
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $backgroundMusic2 = $row['background_music_2'];
        if (is_file('../assets/uploads/' . $backgroundMusic2)) {
            unlink('../assets/uploads/' . $backgroundMusic2);
        }

        // updating the data
        if (strlen($path ?? '') > 0) {
            $final_name_2 = $path_2;
            move_uploaded_file($path_tmp_2, '../assets/uploads/' . $final_name_2);
        } else {
            $final_name_2 = null;
        }

        $statement = $pdo->prepare("UPDATE tbl_settings SET meta_title_home=?, meta_keyword_home=?, meta_description_home=?,portal_mission=?, publication_days=?, investment_value=?, investment_value_company=?,background_music=?,background_music_2=?  WHERE id=1");
        $statement->execute([$_POST['meta_title_home'], $_POST['meta_keyword_home'], $_POST['meta_description_home'], $_POST['portal_mission'], $_POST['publication_days'], $_POST['investment_value'], $_POST['investment_value_company'], $final_name, $final_name_2]);

        $success_message = 'As configurações do Meta Home foram atualizadas com sucesso.';
    }
}

if (isset($_POST['form_what_we_do'])) {
    $statement = $pdo->prepare("UPDATE tbl_settings SET what_we_do_title=?, what_we_do_title_2=?, what_we_do_title_3=?, what_we_do_status=? WHERE id=1");
    $statement->execute([$_POST['what_we_do_title'], $_POST['what_we_do_title_2'], $_POST['what_we_do_title_3'], $_POST['what_we_do_status']]);

    $success_message = 'A seção O Que Fazemos foi atualizada com sucesso.';
}

if (isset($_POST['form_job_by_company'])) {
    $statement = $pdo->prepare("UPDATE tbl_settings SET job_by_company_title=?, job_by_company_status=? WHERE id=1");
    $statement->execute([$_POST['job_by_company_title'], $_POST['job_by_company_status']]);

    $success_message = 'A seção Vagas por Empresa foi atualizada com sucesso.';
}

if (isset($_POST['form_job_by_category'])) {
    $statement = $pdo->prepare("UPDATE tbl_settings SET job_by_category_title=?, job_by_category_status=? WHERE id=1");
    $statement->execute([$_POST['job_by_category_title'], $_POST['job_by_category_status']]);

    $success_message = 'A seção Empregos por categoria foi atualizada com sucesso.';
}

if (isset($_POST['form_latest_news'])) {
    $statement = $pdo->prepare("UPDATE tbl_settings SET latest_news_title=?, latest_news_status=? WHERE id=1");
    $statement->execute([$_POST['latest_news_title'], $_POST['latest_news_status']]);

    $success_message = 'A seção Últimas Notícias foi atualizada com sucesso.';
}

if (isset($_POST['form_partner'])) {
    $statement = $pdo->prepare("UPDATE tbl_settings SET partner_title=?, partner_status=? WHERE id=1");
    $statement->execute([$_POST['partner_title'], $_POST['partner_status']]);

    $success_message = 'A seção de parceiros foi atualizada com sucesso.';
}

if (isset($_POST['form_top'])) {
    $statement = $pdo->prepare("UPDATE tbl_settings SET top_bar_phone=?, top_bar_email=? WHERE id=1");
    $statement->execute([$_POST['top_bar_phone'], $_POST['top_bar_email']]);

    $success_message = 'A seção superior foi atualizada com sucesso.';
}

if (isset($_POST['form6_1'])) {

    $valid = 1;

    if (empty($_POST['search_title'])) {
        $valid = 0;
        $error_message .= 'O título da pesquisa não pode estar vazio<br>';
    }

    $path = $_FILES['search_photo']['name'] ?? null;
    $path_tmp = $_FILES['search_photo']['tmp_name'] ?? null;

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    $path2 = $_FILES['search_second_photo']['name'] ?? null;
    $path2_tmp = $_FILES['search_second_photo']['tmp_name'] ?? null;

    if ($path2 != '') {
        $ext2 = pathinfo($path2, PATHINFO_EXTENSION);
        $file_name2 = basename($path2, '.' . $ext2);
        if ($ext2 != 'jpg' && $ext2 != 'png' && $ext2 != 'jpeg' && $ext2 != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    $path3 = $_FILES['search_third_photo']['name'] ?? null;
    $path3_tmp = $_FILES['search_third_photo']['tmp_name'] ?? null;

    if ($path3 != '') {
        $ext3 = pathinfo($path3, PATHINFO_EXTENSION);
        $file_name3 = basename($path3, '.' . $ext3);
        if ($ext3 != 'jpg' && $ext3 != 'png' && $ext3 != 'jpeg' && $ext3 != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    $path4 = $_FILES['search_background_image']['name'] ?? null;
    $path4_tmp = $_FILES['search_background_image']['tmp_name'] ?? null;

    if ($path4 != '') {
        $ext4 = pathinfo($path4, PATHINFO_EXTENSION);
        $file_name4 = basename($path4, '.' . $ext4);
        if ($ext4 != 'jpg' && $ext4 != 'png' && $ext4 != 'jpeg' && $ext4 != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        if ($path != '') {
            // removing the existing photo
            $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
            $statement->execute();
            $row = $statement->fetch(PDO::FETCH_ASSOC);
            $search_photo = $row['search_photo'];
            if (is_file('../assets/uploads/' . $search_photo)) {
                unlink('../assets/uploads/' . $search_photo);
            }

            // updating the data
            $final_name = 'search' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_settings SET search_title=?, search_transition=?, search_photo=?, duration_photo=? WHERE id=1");
            $statement->execute([$_POST['search_title'], $_POST['search_transition'], $final_name, $_POST['duration_photo']]);
        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_settings SET search_title=?, search_transition=?, duration_photo=? WHERE id=1");
            $statement->execute([$_POST['search_title'], $_POST['search_transition'], $_POST['duration_photo']]);
        }

        if ($path2 != '') {
            // removing the existing second photo
            $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
            $statement->execute();
            $row = $statement->fetch(PDO::FETCH_ASSOC);
            $search_second_photo = $row['search_second_photo'];
            if (is_file('../assets/uploads/' . $search_second_photo)) {
                unlink('../assets/uploads/' . $search_second_photo);
            }

            // updating the data
            $final_name2 = 'search2' . '.' . $ext2;

            move_uploaded_file($path2_tmp, '../assets/uploads/' . $final_name2);
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_settings SET search_second_photo=?, duration_second_photo=? WHERE id=1");
            $statement->execute([$final_name2, $_POST['duration_second_photo']]);
        }

        if ($path3 != '') {
            // removing the existing third photo
            $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
            $statement->execute();
            $row = $statement->fetch(PDO::FETCH_ASSOC);
            $search_third_photo = $row['search_third_photo'];
            if (is_file('../assets/uploads/' . $search_third_photo)) {
                unlink('../assets/uploads/' . $search_third_photo);
            }

            // updating the data
            $final_name3 = 'search3' . '.' . $ext3;
            move_uploaded_file($path3_tmp, '../assets/uploads/' . $final_name3);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_settings SET search_third_photo=?, duration_third_photo=? WHERE id=1");
            $statement->execute([$final_name3, $_POST['duration_third_photo']]);
        }

        if ($path4 != '') {
            // removing the existing third photo
            $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
            $statement->execute();
            $row = $statement->fetch(PDO::FETCH_ASSOC);
            $search_background_image = $row['search_background_image'];
            if (is_file('../assets/uploads/' . $search_background_image)) {
                unlink('../assets/uploads/' . $search_background_image);
            }

            // updating the data
            $final_name4 = 'search4' . '.' . $ext4;
            move_uploaded_file($path4_tmp, '../assets/uploads/' . $final_name4);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_settings SET search_background_image=? WHERE id=1");
            $statement->execute([$final_name4]);
        }

        $enableBackgroundImage = $_POST['enable_background_image'] ?? null;

        $statement = $pdo->prepare("UPDATE tbl_settings SET enable_background_image=? WHERE id=1");
        $statement->execute([$enableBackgroundImage]);

        $success_message = 'Dados de pesquisa atualizados com sucesso.';

    }
}


if (isset($_POST['form_testimonial'])) {

    $valid = 1;

    $path = $_FILES['testimonial_photo']['name'] ?? null;
    $path_tmp = $_FILES['testimonial_photo']['tmp_name'] ?? null;

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        if ($path != '') {
            // removing the existing photo
            $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
            $statement->execute();
            $row = $statement->fetch(PDO::FETCH_ASSOC);
            $testimonial_photo = $row['testimonial_photo'];
            if (is_file('../assets/uploads/' . $testimonial_photo)) {
                unlink('../assets/uploads/' . $testimonial_photo);
            }

            // updating the data
            $final_name = 'testimonial' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_settings SET testimonial_title=?,testimonial_photo=?,testimonial_status=? WHERE id=1");
            $statement->execute([$_POST['testimonial_title'], $final_name, $_POST['testimonial_status']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_settings SET testimonial_title=?,testimonial_status=? WHERE id=1");
            $statement->execute([$_POST['testimonial_title'], $_POST['testimonial_status']]);
        }

        $success_message = 'Dados de depoimentos atualizados com sucesso.';

    }
}


if (isset($_POST['form_newsletter'])) {

    $valid = 1;

    $path = $_FILES['newsletter_photo']['name'] ?? null;
    $path_tmp = $_FILES['newsletter_photo']['tmp_name'] ?? null;

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        if ($path != '') {
            // removing the existing photo
            $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
            $statement->execute();
            $row = $statement->fetch(PDO::FETCH_ASSOC);
            $newsletter_photo = $row['newsletter_photo'];
            if (is_file('../assets/uploads/' . $newsletter_photo)) {
                unlink('../assets/uploads/' . $newsletter_photo);
            }

            // updating the data
            $final_name = 'newsletter' . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_settings SET newsletter_title=?,newsletter_text=?,newsletter_photo=?,newsletter_status=? WHERE id=1");
            $statement->execute([$_POST['newsletter_title'], $_POST['newsletter_text'], $final_name, $_POST['newsletter_status']]);

        } else {
            // updating the database
            $statement = $pdo->prepare("UPDATE tbl_settings SET newsletter_title=?,newsletter_text=?,newsletter_status=? WHERE id=1");
            $statement->execute([$_POST['newsletter_title'], $_POST['newsletter_text'], $_POST['newsletter_status']]);
        }

        $success_message = 'Os dados do boletim informativo foram atualizados com sucesso.';

    }
}


if (isset($_POST['form_banner_service'])) {
    $valid = 1;

    $path = $_FILES['photo']['name'] ?? null;
    $path_tmp = $_FILES['photo']['tmp_name'] ?? null;

    if ($path == '') {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma foto<br>';
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        // removing the existing photo
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $banner_service = $row['banner_service'];
        if (is_file('../assets/uploads/' . $banner_service)) {
            unlink('../assets/uploads/' . $banner_service);
        }

        // updating the data
        $final_name = 'banner_service' . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET banner_service=? WHERE id=1");
        $statement->execute([$final_name]);

        $success_message = 'O banner da página de serviço foi atualizado com sucesso.';

    }
}

if (isset($_POST['form_color'])) {
    // updating the database
    $statement = $pdo->prepare("UPDATE tbl_settings SET color_front_end=?, color_back_end=?, color_text=?, color_button=? WHERE id=1");
    $statement->execute([$_POST['color_front_end'], $_POST['color_back_end'], $_POST['color_text'], $_POST['color_button']]);

    $success_message = 'As configurações de cores foram atualizadas com sucesso.';
}

if (isset($_POST['form_search_result_page'])) {
    // updating the database
    $statement = $pdo->prepare("UPDATE tbl_settings SET meta_title_search_result_page=?, meta_keyword_search_result_page=?, meta_description_search_result_page=? WHERE id=1");
    $statement->execute([$_POST['meta_title_search_result_page'], $_POST['meta_keyword_search_result_page'], $_POST['meta_description_search_result_page']]);

    $success_message = 'As configurações da página de resultados da pesquisa foram atualizadas com sucesso.';
}

if (isset($_POST['form_clear_expired_duties'])) {
    // updating the database
    $statement = $pdo->prepare("DELETE FROM tbl_caregiver_duties WHERE tbl_caregiver_duties.publication_date < DATE_SUB(NOW(), INTERVAL (SELECT tbl_settings.publication_days FROM tbl_settings WHERE tbl_settings.id=1) DAY)");
    $statement->execute();

    $success_message = 'A página inicial foi atualizada com sucesso.';
}

if (isset($_POST['form_welcome'])) {
    $valid = 1;

    $path = $_FILES['welcome_image']['name'] ?? null;
    $path_tmp = $_FILES['welcome_image']['tmp_name'] ?? null;

    // removing the existing photo
    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if ($path == '') {
        if (empty($row['welcome_image'])) {
            $valid = 0;
            $error_message .= 'Você deve selecionar uma foto<br>';
        }
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if (!in_array($ext, ['jpg', 'png', 'jpeg', 'gif'])) {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        $welcome_image = $row['welcome_image'];
        if (is_file('../assets/uploads/' . $welcome_image)) {
            unlink('../assets/uploads/' . $welcome_image);
        }

        // updating the data
        $final_name = 'welcome_image' . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        if (strlen($welcome_message = $_POST['welcome_message']) == 0) {
            $welcome_message = null;
        }

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET welcome_image=?,welcome_message=? WHERE id=1");
        $statement->execute([
                $final_name, $welcome_message]);

        $success_message = 'Mensagem de boas-vindas atualizada com sucesso.';
    }
}

if (isset($_POST['form_contact_request'])) {
    $valid = 1;

    $path = $_FILES['contact_request_image']['name'] ?? null;
    $path_tmp = $_FILES['contact_request_image']['tmp_name'] ?? null;

    // removing the existing photo
    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if ($path == '') {
        if (empty($row['contact_request_image'])) {
            $valid = 0;
            $error_message .= 'Você deve selecionar uma foto<br>';
        }
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if (!in_array($ext, ['jpg', 'png', 'jpeg', 'gif'])) {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        $contact_request_image = $row['contact_request_image'];
        if (is_file('../assets/uploads/' . $contact_request_image)) {
            unlink('../assets/uploads/' . $contact_request_image);
        }

        // updating the data
        $final_name = 'contact_request_image' . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        if (strlen($contact_request_message = $_POST['contact_request_message']) == 0) {
            $contact_request_message = null;
        }

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET contact_request_image=?,contact_request_message=? WHERE id=1");
        $statement->execute([$final_name, $contact_request_message]);

        $success_message = 'A mensagem de solicitação de contato foi atualizada com sucesso.';
    }
}

if (isset($_POST['form_welcome_messages'])) {
    $params = [
            strlen($_POST['professional_welcome_message']) ? $_POST['professional_welcome_message'] : null,
            strlen($_POST['affiliate_welcome_message']) ? $_POST['affiliate_welcome_message'] : null,
            strlen($_POST['contractor_welcome_message']) ? $_POST['contractor_welcome_message'] : null,
            strlen($_POST['company_welcome_message']) ? $_POST['company_welcome_message'] : null,
    ];
    // updating the database
    $statement = $pdo->prepare("UPDATE tbl_settings SET professional_welcome_message=?, affiliate_welcome_message=?, contractor_welcome_message=?, company_welcome_message=? WHERE id=1");
    $statement->execute($params);

    $success_message = 'As configurações das mensagens de boas-vindas foram atualizadas com sucesso.';
}

if (isset($_POST['form_home_site_schedule'])) {
    $valid = 1;

    $path = $_FILES['login_site_bg']['name'] ?? null;
    $path_tmp = $_FILES['login_site_bg']['tmp_name'] ?? null;

    // removing the existing photo
    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if ($path == '') {
        if (empty($row['login_site_bg'])) {
            $valid = 0;
            $error_message .= 'Você deve selecionar uma foto<br>';
        }
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if (!in_array($ext, ['jpg', 'png', 'jpeg', 'gif'])) {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        $login_site_bg = $row['login_site_bg'];
        if (is_file('../images/' . $login_site_bg)) {
            unlink('../images/' . $login_site_bg);
        }

        // updating the data
        $final_name = 'login_site_bg' . '.' . $ext;
        move_uploaded_file($path_tmp, '../images/' . $final_name);

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET login_site_bg=? WHERE id=1");
        $statement->execute([$final_name]);

        $success_message = 'A imagem de login do site foi atualizada com sucesso.';
    }
}

if (isset($_POST['form_home_caregiver_schedule'])) {
    $valid = 1;

    $path = $_FILES['login_cuidador_bg']['name'] ?? null;
    $path_tmp = $_FILES['login_cuidador_bg']['tmp_name'] ?? null;

    // removing the existing photo
    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if ($path == '') {
        if (empty($row['login_cuidador_bg'])) {
            $valid = 0;
            $error_message .= 'Você deve selecionar uma foto<br>';
        }
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if (!in_array($ext, ['jpg', 'png', 'jpeg', 'gif'])) {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        $login_cuidador_bg = $row['login_cuidador_bg'];
        if (is_file('../images/' . $login_cuidador_bg)) {
            unlink('../images/' . $login_cuidador_bg);
        }

        // updating the data
        $final_name = 'login_cuidador_bg' . '.' . $ext;
        move_uploaded_file($path_tmp, '../images/' . $final_name);

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_settings SET login_cuidador_bg=? WHERE id=1");
        $statement->execute([$final_name]);

        $success_message = 'A imagem de login da agenda de cuidadores foi atualizada com sucesso.';
    }
}

if (isset($_POST['form_ai'])) {
    $statement = $pdo->prepare("UPDATE tbl_settings SET ai_enabled=?, ai_element_code=? WHERE id=1");
    $statement->execute([$_POST['ai_enabled'] ?? 0, $_POST['ai_element_code'] ?: null]);

    $success_message = 'Inteligência Artificial configurada com sucesso.';
}

$formDeletePhoto = [
        'form_delete_photo_logo',
        'form_delete_photo_logo_admin',
        'form_delete_photo_favicon',
        'form_delete_login_bg',
        'form_delete_search_photo',
        'form_delete_search_second_photo',
        'form_delete_search_third_photo',
        'form_delete_testimonial_photo',
        'form_delete_newsletter_photo',
        'form_delete_banner_service',
        'form_delete_welcome_image',
        'form_delete_contact_request_image',
        'form_delete_login_cuidador_bg',
];

foreach ($formDeletePhoto as $row) {
    if (array_key_exists($row, $_POST)) {
        $photo = str_replace('form_delete_', '', $row);
        if ($photo == 'banner_service') {
            $photo = 'photo';
        }

        $statement = $pdo->prepare("SELECT $photo AS delete_photo FROM tbl_settings WHERE id=1");
        $statement->execute();
        $row2 = $statement->fetch();
        $deletePhoto = $row2['delete_photo'];
        if ($row === 'form_delete_login_cuidador_bg') {
            if (is_file('../images/' . $deletePhoto)) {
                unlink('../images/' . $deletePhoto);
            }
        } else {
            if (is_file('../assets/uploads/' . $deletePhoto)) {
                unlink('../assets/uploads/' . $deletePhoto);
            }
        }

        $statement = $pdo->prepare("UPDATE tbl_settings SET $photo=null WHERE id=1");
        $statement->execute();

        $success_message = 'Dados atualizados com sucesso.';
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);

$logo = $row['logo'] ?? '';
$logo_admin = $row['logo_admin'] ?? '';
$favicon = $row['favicon'] ?? '';
$login_bg = $row['login_bg'] ?? '';
$login_site_bg = $row['login_site_bg'] ?? '';
$login_cuidador_bg = $row['login_cuidador_bg'] ?? '';
$footer_about = $row['footer_about'] ?? '';
$footer_copyright = $row['footer_copyright'] ?? '';
$contact_address = $row['contact_address'] ?? '';
$contact_email = $row['contact_email'] ?? '';
$contact_phone = $row['contact_phone'] ?? '';
$contact_map_iframe = $row['contact_map_iframe'] ?? '';
$receive_email = $row['receive_email'] ?? '';
$receive_email_subject = $row['receive_email_subject'] ?? '';
$receive_email_thank_you_message = $row['receive_email_thank_you_message'] ?? '';
$total_recent_news_footer = $row['total_recent_news_footer'] ?? '';
$total_popular_news_footer = $row['total_popular_news_footer'] ?? '';
$total_recent_news_sidebar = $row['total_recent_news_sidebar'] ?? '';
$total_popular_news_sidebar = $row['total_popular_news_sidebar'] ?? '';
$total_recent_news_home_page = $row['total_recent_news_home_page'] ?? '';
$meta_title_home = $row['meta_title_home'] ?? '';
$meta_keyword_home = $row['meta_keyword_home'] ?? '';
$meta_description_home = $row['meta_description_home'] ?? '';
$portal_mission = $row['portal_mission'] ?? '';
$publication_days = $row['publication_days'] ?? '';
$investment_value = str_replace('.', ',', $row['investment_value']) ?? '';
$investment_value_company = str_replace('.', ',', $row['investment_value_company']) ?? '';
$background_music = $row['background_music'] ?? '';
$background_music_2 = $row['background_music_2'] ?? '';
$banner_service = $row['banner_service'] ?? '';
$search_title = $row['search_title'] ?? '';
$search_transition = $row['search_transition'] ?? '';
$search_photo = $row['search_photo'] ?? '';
$duration_photo = $row['duration_photo'] ?? '';
$search_second_photo = $row['search_second_photo'] ?? '';
$duration_second_photo = $row['duration_second_photo'] ?? '';
$search_third_photo = $row['search_third_photo'] ?? '';
$search_background_image = $row['search_background_image'] ?? '';
$enable_background_image = $row['enable_background_image'] ?? '';
$duration_third_photo = $row['duration_third_photo'] ?? '';
$testimonial_title = $row['testimonial_title'] ?? '';
$testimonial_photo = $row['testimonial_photo'] ?? '';
$testimonial_status = $row['testimonial_status'] ?? '';
$newsletter_title = $row['newsletter_title'] ?? '';
$newsletter_text = $row['newsletter_text'] ?? '';
$newsletter_photo = $row['newsletter_photo'] ?? '';
$newsletter_status = $row['newsletter_status'] ?? '';
$affiliate_id = $row['affiliate_id'] ?? '';
$how_many_result_per_page = $row['how_many_result_per_page'] ?? '';
$default_location = $row['default_location'] ?? '';
$what_we_do_title = $row['what_we_do_title'] ?? '';
$what_we_do_title_2 = $row['what_we_do_title_2'] ?? '';
$what_we_do_title_3 = $row['what_we_do_title_3'] ?? '';
$what_we_do_status = $row['what_we_do_status'] ?? '';
$job_by_company_title = $row['job_by_company_title'] ?? '';
$job_by_company_status = $row['job_by_company_status'] ?? '';
$job_by_category_title = $row['job_by_category_title'] ?? '';
$job_by_category_status = $row['job_by_category_status'] ?? '';
$latest_news_title = $row['latest_news_title'] ?? '';
$latest_news_status = $row['latest_news_status'] ?? '';
$partner_title = $row['partner_title'] ?? '';
$partner_status = $row['partner_status'] ?? '';
$color_front_end = $row['color_front_end'] ?? '';
$color_back_end = $row['color_back_end'] ?? '';
$color_text = $row['color_text'] ?? '';
$color_button = $row['color_button'] ?? '';
$meta_title_search_result_page = $row['meta_title_search_result_page'] ?? '';
$meta_keyword_search_result_page = $row['meta_keyword_search_result_page'] ?? '';
$meta_description_search_result_page = $row['meta_description_search_result_page'] ?? '';
$top_bar_phone = $row['top_bar_phone'] ?? '';
$top_bar_email = $row['top_bar_email'] ?? '';
$welcome_message = $row['welcome_message'] ?? '';
$welcome_image = $row['welcome_image'] ?? '';
$contact_request_message = $row['contact_request_message'] ?? '';
$contact_request_image = $row['contact_request_image'] ?? '';
$professional_welcome_message = $row['professional_welcome_message'] ?? '';
$affiliate_welcome_message = $row['affiliate_welcome_message'] ?? '';
$contractor_welcome_message = $row['contractor_welcome_message'] ?? '';
$company_welcome_message = $row['company_welcome_message'] ?? '';
$ai_enabled = $row['ai_enabled'] ?? '';
$ai_element_code = $row['ai_element_code'] ?? '';

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Configurações</h1>
        </div>
    </section>

    <section class="content" style="min-height: auto; margin-bottom: -30px;">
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
            </div>
        </div>
    </section>

    <section class="content">

        <div class="row">
            <div class="col">

                <div class="nav-tabs-custom arr-nav">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab_1" data-bs-toggle="tab" data-bs-target="#tab_pane_1"
                                    type="button" role="tab" aria-controls="tab_pane_1" aria-selected="true">Logo
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_2" data-bs-toggle="tab" data-bs-target="#tab_pane_2"
                                    type="button" role="tab" aria-controls="tab_pane_2" aria-selected="false">Favicon
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_3" data-bs-toggle="tab" data-bs-target="#tab_pane_3"
                                    type="button" role="tab" aria-controls="tab_pane_3" aria-selected="false">Login
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_4" data-bs-toggle="tab" data-bs-target="#tab_pane_4"
                                    type="button" role="tab" aria-controls="tab_pane_4" aria-selected="false">Rodapé &
                                Contato
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_5" data-bs-toggle="tab" data-bs-target="#tab_pane_5"
                                    type="button" role="tab" aria-controls="tab_pane_5" aria-selected="false">E-mail
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_6" data-bs-toggle="tab" data-bs-target="#tab_pane_6"
                                    type="button" role="tab" aria-controls="tab_pane_6" aria-selected="false">Barra
                                superior
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_7" data-bs-toggle="tab" data-bs-target="#tab_pane_7"
                                    type="button" role="tab" aria-controls="tab_pane_7" aria-selected="false">Notícias
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_8" data-bs-toggle="tab" data-bs-target="#tab_pane_8"
                                    type="button" role="tab" aria-controls="tab_pane_8" aria-selected="false">Página
                                inicial
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_9" data-bs-toggle="tab" data-bs-target="#tab_pane_9"
                                    type="button" role="tab" aria-controls="tab_pane_9" aria-selected="false">Página de
                                resultados de pesquisa
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_10" data-bs-toggle="tab" data-bs-target="#tab_pane_10"
                                    type="button" role="tab" aria-controls="tab_pane_10" aria-selected="false">Banner
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_11" data-bs-toggle="tab" data-bs-target="#tab_pane_11"
                                    type="button" role="tab" aria-controls="tab_pane_11" aria-selected="false">Opções de
                                site
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_12" data-bs-toggle="tab" data-bs-target="#tab_pane_12"
                                    type="button" role="tab" aria-controls="tab_pane_12" aria-selected="false">Cor
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_13" data-bs-toggle="tab" data-bs-target="#tab_pane_13"
                                    type="button" role="tab" aria-controls="tab_pane_13" aria-selected="false">Mensagens
                                do WhatsApp
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_14" data-bs-toggle="tab" data-bs-target="#tab_pane_14"
                                    type="button" role="tab" aria-controls="tab_pane_14" aria-selected="false">Mensagens
                                de boas-vindas
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_15" data-bs-toggle="tab" data-bs-target="#tab_pane_15"
                                    type="button" role="tab" aria-controls="tab_pane_15" aria-selected="false">Home
                                site/agenda cuidador
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab_16" data-bs-toggle="tab" data-bs-target="#tab_pane_16"
                                    type="button" role="tab" aria-controls="tab_pane_16" aria-selected="false">
                                I. A.
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">

                        <div class="tab-pane show active" id="tab_pane_1" role="tabpanel" aria-labelledby="tab_1"
                             tabindex="0">

                            <h3 style="font-size: 18px;">Logo do Site</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $logo)) : ?>
                                                    <img src="../assets/uploads/<?= $logo ?>" class="existing-photo"
                                                         style="height: 80px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 80px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_logo"<?= strlen($logo) > 0 ? '' : ' disabled'; ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    Foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="photo_logo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_logo">Atualizar Logo
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <h3 style="font-size: 18px;">Logo do Administrador</h3>

                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px; background: #f2f2f2;">
                                                <?php if (is_file('../assets/uploads/' . $logo_admin)) : ?>
                                                    <img src="../assets/uploads/<?= $logo_admin ?>"
                                                         class="existing-photo" style="height: 80px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 80px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_logo_admin"<?= strlen($logo_admin) > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    Foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="photo_logo_admin">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_logo_admin">Atualizar Logo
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
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $favicon)) : ?>
                                                    <img src="../assets/uploads/<?= $favicon ?>" class="existing-photo"
                                                         style="height: 40px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 40px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_favicon"<?= strlen($favicon) > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    Foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="photo_favicon">
                                            </div>
                                        </div>
                                        <div class="form- row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form2">
                                                    Atualizar Favicon
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_3" role="tabpanel" aria-labelledby="tab_3" tabindex="0">
                            <h3 style="font-size: 18px;">Login do Administrador</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $login_bg)) : ?>
                                                    <img src="../assets/uploads/<?= $login_bg ?>" class="existing-photo"
                                                         style="height: 250px; max-width: 100%;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg"
                                                         style="height: 250px; max-width: 100%;" alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_login_bg"<?= strlen($login_bg ?? '') > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    Foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="login_bg">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_login_bg">Atualizar Foto
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <h3 style="font-size: 18px;">Login do Cuidador</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../images/' . $login_cuidador_bg)) : ?>
                                                    <img src="../images/<?= $login_cuidador_bg ?>"
                                                         class="existing-photo"
                                                         style="height: 250px; max-width: 100%;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg"
                                                         style="height: 250px; max-width: 100%;" alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_login_cuidador_bg"<?= strlen($login_cuidador_bg ?? '') > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    Foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="login_cuidador_bg">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_login_cuidador_bg">Atualizar Foto
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_4" role="tabpanel" aria-labelledby="tab_4" tabindex="0">

                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="footer_copyright"
                                                   class="col-sm-3 control-label text-end"><strong>Rodapé -
                                                    Copyright </strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="footer_copyright"
                                                       name="footer_copyright" value="<?= $footer_copyright ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="contact_address"
                                                   class="col-sm-3 control-label text-end"><strong>Endereço da página de
                                                    contato </strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" id="contact_address"
                                                          name="contact_address"
                                                          style="height: 100px;"><?= $contact_address ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="contact_email"
                                                   class="col-sm-3 control-label text-end"><strong>E-mail da página de
                                                    contato </strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" id="contact_email" name="contact_email"
                                                          style="height: 100px;"><?= $contact_email ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="contact_phone"
                                                   class="col-sm-3 control-label text-end"><strong>Telefone da página de
                                                    contato </strong></label>
                                            <div class="col-sm-6">
                                                <textarea class="form-control" id="contact_phone" name="contact_phone"
                                                          style="height: 100px;"><?= $contact_phone ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="contact_map_iframe"
                                                   class="col-sm-3 control-label text-end"><strong>iFrame do mapa da
                                                    página de contato </strong></label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" id="contact_map_iframe"
                                                          name="contact_map_iframe"
                                                          style="height: 200px;"><?= $contact_map_iframe ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form3">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                        </div>

                        <div class="tab-pane" id="tab_pane_5" role="tabpanel" aria-labelledby="tab_5" tabindex="0">

                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="receive_email"
                                                   class="col-sm-3 control-label text-end"><strong>Endereço de e-mail de
                                                    contato</strong></label>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" id="receive_email"
                                                       name="receive_email" value="<?= $receive_email ?>"> (O e-mail do
                                                visitante será enviado para este endereço de e-mail)
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="receive_email_subject"
                                                   class="col-sm-3 control-label text-end"><strong>Assunto do e-mail de
                                                    contato</strong></label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="receive_email_subject"
                                                       name="receive_email_subject"
                                                       value="<?= $receive_email_subject ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="receive_email_thank_you_message"
                                                   class="col-sm-3 control-label text-end"><strong>Mensagem de
                                                    agradecimento do e-mail de contato</strong></label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" id="receive_email_thank_you_message"
                                                          name="receive_email_thank_you_message"><?= $receive_email_thank_you_message ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-5">
                                                <button type="submit" class="btn btn-success pull-left" name="form4">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                        </div>

                        <div class="tab-pane" id="tab_pane_6" role="tabpanel" aria-labelledby="tab_6" tabindex="0">

                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="top_bar_phone"
                                                   class="col-sm-3 control-label text-end"><strong>Telefone da barra
                                                    superior</strong></label>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" id="top_bar_phone"
                                                       name="top_bar_phone" value="<?= $top_bar_phone ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="top_bar_email"
                                                   class="col-sm-3 control-label text-end"><strong>E-mail da barra
                                                    superior</strong></label>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" id="top_bar_email"
                                                       name="top_bar_email" value="<?= $top_bar_email ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label"></label>
                                            <div class="col-sm-5">
                                                <button type="submit" class="btn btn-success pull-left" name="form_top">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                        </div>

                        <div class="tab-pane" id="tab_pane_7" role="tabpanel" aria-labelledby="tab_7" tabindex="0">

                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="total_recent_news_footer"
                                                   class="col-sm-4 control-label text-end"><strong>Rodapé (Quantas
                                                    notícias recentes?) <span>*</span></strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" class="form-control" id="total_recent_news_footer"
                                                       name="total_recent_news_footer"
                                                       value="<?= $total_recent_news_footer ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="total_popular_news_footer"
                                                   class="col-sm-4 control-label text-end"><strong>Rodapé (Quantas
                                                    notícias populares?) <span>*</span></strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" class="form-control" id="total_popular_news_footer"
                                                       name="total_popular_news_footer"
                                                       value="<?= $total_popular_news_footer ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="total_recent_news_sidebar"
                                                   class="col-sm-4 control-label text-end"><strong>Barra lateral
                                                    (Quantas notícias recentes?) <span>*</span></strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" class="form-control" id="total_recent_news_sidebar"
                                                       name="total_recent_news_sidebar"
                                                       value="<?= $total_recent_news_sidebar ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="total_popular_news_sidebar"
                                                   class="col-sm-4 control-label text-end"><strong>Barra lateral
                                                    (Quantas notícias populares?) <span>*</span></strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" class="form-control" id="total_popular_news_sidebar"
                                                       name="total_popular_news_sidebar"
                                                       value="<?= $total_popular_news_sidebar ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="total_recent_news_home_page"
                                                   class="col-sm-4 control-label text-end"><strong>Página inicial
                                                    (Quantas notícias recentes?) <span>*</span></strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" class="form-control" id="total_recent_news_home_page"
                                                       name="total_recent_news_home_page"
                                                       value="<?= $total_recent_news_home_page ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-4 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form5">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                        </div>

                        <div class="tab-pane" id="tab_pane_8" role="tabpanel" aria-labelledby="tab_8" tabindex="0">

                            <h3>Seção Meta</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="meta_title_home"
                                                   class="col-sm-2 control-label text-end"><strong>Meta
                                                    Título</strong></label>
                                            <div class="col-sm-9">
                                                <input type="text" id="meta_title_home" name="meta_title_home"
                                                       class="form-control" value="<?= $meta_title_home ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_home"
                                                   class="col-sm-2 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" id="meta_keyword_home"
                                                          name="meta_keyword_home"
                                                          style="height: 100px;"><?= $meta_keyword_home ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_home"
                                                   class="col-sm-2 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" id="meta_description_home"
                                                          name="meta_description_home"
                                                          style="height: 200px;"><?= $meta_description_home ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="portal_mission"
                                                   class="col-sm-2 control-label text-end"><strong>Missão do
                                                    Portal</strong></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="portal_mission"
                                                       name="portal_mission" value="<?= $portal_mission ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="publication_days"
                                                   class="col-sm-2 control-label text-end"><strong>Dias de
                                                    publicação</strong></label>
                                            <div class="col-sm-3">
                                                <input type="text" class="form-control number" id="publication_days"
                                                       name="publication_days" value="<?= $publication_days ?>">
                                            </div>
                                            <div class="col-auto">
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                        name="form_clear_expired_duties">Limpar plantões vencidos
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="investment_value"
                                                   class="col-sm-2 control-label text-end"><strong>Valor do
                                                    investimento</strong></label>
                                            <div class="col-sm-3">
                                                <input type="text" class="form-control money" id="investment_value"
                                                       name="investment_value" value="<?= $investment_value ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="investment_value_company"
                                                   class="col-sm-2 control-label text-end"><strong>Valor do investimento
                                                    (empresa)</strong></label>
                                            <div class="col-sm-3">
                                                <input type="text" class="form-control money"
                                                       id="investment_value_company" name="investment_value_company"
                                                       value="<?= $investment_value_company ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Novo
                                                    áudio</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="background_music" accept="audio/*">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_background_music" <?= strlen($background_music) > 0 ? '' : 'disabled' ?>>
                                                    Excluir áudio existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Novo áudio
                                                    2</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="background_music_2" accept="audio/*">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_background_music_2" <?= strlen($background_music_2) > 0 ? '' : 'disabled' ?>>
                                                    Excluir áudio existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form6">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <h3>Seção de Pesquisa</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">

                                        <div class="form-group row">
                                            <label for="search_title" class="col-sm-2 control-label text-end"><strong>Título
                                                    da seção de pesquisa<span>*</span></strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control" id="search_title"
                                                       name="search_title" value="<?= $search_title ?>">
                                            </div>
                                            <label for="search_transition"
                                                   class="col-sm-1 control-label text-end"><strong>Transição</strong></label>
                                            <div class="col-sm-2" style="padding-top: 6px;">
                                                <select class="form-select" id="search_transition"
                                                        name="search_transition">
                                                    <option value=""<?= $search_transition === '' ? ' selected' : ''; ?>>
                                                        Nenhuma
                                                    </option>
                                                    <option value="slide"<?= $search_transition === 'slide' ? ' selected' : ''; ?>>
                                                        Deslizar
                                                    </option>
                                                    <option value="fade"<?= $search_transition === 'fade' ? ' selected' : ''; ?>>
                                                        Esmaecer
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto de
                                                    pesquisa existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $search_photo . '?' . date('YmdHis'))): ?>
                                                    <img src="../assets/uploads/<?= $search_photo . '?' . date('YmdHis') ?>"
                                                         class="existing-photo" style="height: 80px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 80px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_search_photo"<?= strlen($search_photo) > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto de pesquisa existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova foto de
                                                    pesquisa</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="search_photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="duration_photo"
                                                   class="col-sm-2 control-label text-end"><strong>Duração
                                                    (milissegundos)</strong></label>
                                            <div class="col-sm-2" style="padding-top: 6px;">
                                                <input type="text" class="form-control number" id="duration_photo"
                                                       name="duration_photo"
                                                       value="<?= ($duration_photo > 0 ? $duration_photo : 5000) ?>">
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto de
                                                    pesquisa existente 2</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $search_second_photo . '?' . date('YmdHis'))): ?>
                                                    <img src="../assets/uploads/<?= $search_second_photo . '?' . date('YmdHis') ?>"
                                                         class="existing-photo" style="height: 80px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 80px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_search_second_photo"<?= strlen($search_second_photo ?? '') > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto de pesquisa existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova Pesquisa
                                                    Foto 2</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="search_second_photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="duration_second_photo"
                                                   class="col-sm-2 control-label text-end"><strong>Duração
                                                    (milissegundos)</strong></label>
                                            <div class="col-sm-2" style="padding-top: 6px;">
                                                <input type="text" class="form-control number"
                                                       id="duration_second_photo" name="duration_second_photo"
                                                       value="<?= ($duration_second_photo > 0 ? $duration_second_photo : 5000) ?>">
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto de
                                                    pesquisa existente 3</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $search_third_photo . '?' . date('YmdHis'))): ?>
                                                    <img src="../assets/uploads/<?= $search_third_photo . '?' . date('YmdHis') ?>"
                                                         class="existing-photo" style="height: 80px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 80px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_search_third_photo"<?= strlen($search_third_photo ?? '') > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto de pesquisa existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova Pesquisa
                                                    Foto 3</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="search_third_photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="duration_third_photo"
                                                   class="col-sm-2 control-label text-end"><strong>Duração
                                                    (milissegundos)</strong></label>
                                            <div class="col-sm-2" style="padding-top: 6px;">
                                                <input type="text" class="form-control number" id="duration_third_photo"
                                                       name="duration_third_photo"
                                                       value="<?= ($duration_third_photo > 0 ? $duration_third_photo : 5000) ?>">
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Imagem de
                                                    fundo existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $search_background_image)): ?>
                                                    <img src="../assets/uploads/<?= $search_background_image ?>"
                                                         class="existing-photo" style="height: 80px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 80px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_search_background_image"<?= strlen($search_background_image ?? '') > 0 ? '' : ' disabled' ?>>
                                                    Excluir imagem de fundo existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova imagem de
                                                    fundo</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="search_background_image">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="form-check col offset-2">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                       name="enable_background_image"
                                                       id="enable_background_image"<?= strlen($enable_background_image ?? '') > 0 ? ' checked' : '' ?>>
                                                <label class="form-check-label" for="enable_background_image">
                                                    Ativar imagem de fundo
                                                </label>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form6_1">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <h3>Seção O Que Fazemos</h3>
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="what_we_do_title"
                                                   class="col-sm-2 control-label text-end"><strong>Título do
                                                    profissional</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" id="what_we_do_title" name="what_we_do_title"
                                                       class="form-control" value="<?= $what_we_do_title ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="what_we_do_title_2"
                                                   class="col-sm-2 control-label text-end"><strong>Título do
                                                    produto</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" id="what_we_do_title_2" name="what_we_do_title_2"
                                                       class="form-control" value="<?= $what_we_do_title_2 ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="what_we_do_title_3"
                                                   class="col-sm-2 control-label text-end"><strong>Título do
                                                    serviço</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" id="what_we_do_title_3" name="what_we_do_title_3"
                                                       class="form-control" value="<?= $what_we_do_title_3 ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="what_we_do_status"
                                                   class="col-sm-2 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select id="what_we_do_status" name="what_we_do_status"
                                                        class="form-select" style="width: auto;">
                                                    <option value="Show"<?= $what_we_do_status == 'Show' ? ' selected' : '' ?>>
                                                        Mostrar
                                                    </option>
                                                    <option value="Hide"<?= $what_we_do_status == 'Hide' ? ' selected' : '' ?>>
                                                        Esconder
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_what_we_do">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <h3>Seção de Super Ofertas</h3>
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="job_by_company_title"
                                                   class="col-sm-2 control-label text-end"><strong>Título</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" id="job_by_company_title" name="job_by_company_title"
                                                       class="form-control" value="<?= $job_by_company_title ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="job_by_company_status"
                                                   class="col-sm-2 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select id="job_by_company_status" name="job_by_company_status"
                                                        class="form-select" style="width: auto;">
                                                    <option value="Show"<?= $job_by_company_status == 'Show' ? ' selected' : '' ?>>
                                                        Mostrar
                                                    </option>
                                                    <option value="Hide"<?= $job_by_company_status == 'Hide' ? ' selected' : '' ?>>
                                                        Esconder
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_job_by_company">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <h3>Vagas por Segmento</h3>
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="job_by_category_title"
                                                   class="col-sm-2 control-label text-end"><strong>Título</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" id="job_by_category_title"
                                                       name="job_by_category_title" class="form-control"
                                                       value="<?= $job_by_category_title ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="job_by_category_status"
                                                   class="col-sm-2 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select id="job_by_category_status" name="job_by_category_status"
                                                        class="form-select" style="width: auto;">
                                                    <option value="Show"<?= $job_by_category_status == 'Show' ? ' selected' : '' ?>>
                                                        Mostrar
                                                    </option>
                                                    <option value="Hide"<?= $job_by_category_status == 'Hide' ? ' selected' : '' ?>>
                                                        Esconder
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_job_by_category">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <h3>Seção de Últimas Notícias</h3>
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="latest_news_title"
                                                   class="col-sm-2 control-label text-end"><strong>Título</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" id="latest_news_title" name="latest_news_title"
                                                       class="form-control" value="<?= $latest_news_title ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="latest_news_status"
                                                   class="col-sm-2 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select id="latest_news_status" name="latest_news_status"
                                                        class="form-select" style="width: auto;">
                                                    <option value="Show"<?= $latest_news_status == 'Show' ? ' selected' : '' ?>>
                                                        Mostrar
                                                    </option>
                                                    <option value="Hide"<?= $latest_news_status == 'Hide' ? ' selected' : '' ?>>
                                                        Esconder
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_latest_news">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <h3>Seção de Parceiros</h3>
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="partner_title"
                                                   class="col-sm-2 control-label text-end"><strong>Título</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" id="partner_title" name="partner_title"
                                                       class="form-control" value="<?= $partner_title ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="partner_status"
                                                   class="col-sm-2 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select id="partner_status" name="partner_status" class="form-select"
                                                        style="width: auto;">
                                                    <option value="Show"<?= $partner_status == 'Show' ? ' selected' : '' ?>>
                                                        Mostrar
                                                    </option>
                                                    <option value="Hide"<?= $partner_status == 'Hide' ? ' selected' : '' ?>>
                                                        Esconder
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_partner">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <h3>Seção de Depoimentos</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="testimonial_title"
                                                   class="col-sm-2 control-label text-end"><strong>Título</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" id="testimonial_title" name="testimonial_title"
                                                       class="form-control" value="<?= $testimonial_title ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Histórico de
                                                    depoimentos existentes</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $testimonial_photo)): ?>
                                                    <img src="../assets/uploads/<?= $testimonial_photo ?>"
                                                         class="existing-photo" style="height: 80px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 80px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_testimonial_photo"<?= strlen($testimonial_photo) > 0 ? '' : ' disabled' ?>>
                                                    Excluir histórico de depoimento existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Novo Histórico
                                                    de Depoimentos</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="testimonial_photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="testimonial_status"
                                                   class="col-sm-2 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select id="testimonial_status" name="testimonial_status"
                                                        class="form-select" style="width: auto;">
                                                    <option value="Show"<?= $testimonial_status == 'Show' ? ' selected' : '' ?>>
                                                        Mostrar
                                                    </option>
                                                    <option value="Hide"<?= $testimonial_status == 'Hide' ? ' selected' : '' ?>>
                                                        Esconder
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_testimonial">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <h3>Seção do Boletim Informativo</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="newsletter_title"
                                                   class="col-sm-2 control-label text-end"><strong>Título</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" id="newsletter_title" name="newsletter_title"
                                                       class="form-control" value="<?= $newsletter_title ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="newsletter_text"
                                                   class="col-sm-2 control-label text-end"><strong>Texto do boletim
                                                    informativo</strong></label>
                                            <div class="col-sm-8">
                                                <textarea id="newsletter_text" name="newsletter_text"
                                                          class="form-control" cols="30" rows="10"
                                                          style="height: 120px;"><?= $newsletter_text ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Histórico do
                                                    boletim informativo existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $newsletter_photo)): ?>
                                                    <img src="../assets/uploads/<?= $newsletter_photo ?>"
                                                         class="existing-photo" style="height: 80px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 80px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_newsletter_photo"<?= strlen($newsletter_photo) > 0 ? '' : ' disabled' ?>>
                                                    Excluir plano de fundo do boletim informativo existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Novo Plano de
                                                    Fundo do Boletim Informativo</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="newsletter_photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="newsletter_status"
                                                   class="col-sm-2 control-label text-end"><strong>Status</strong></label>
                                            <div class="col-sm-2">
                                                <select id="newsletter_status" name="newsletter_status"
                                                        class="form-select"
                                                        style="width: auto;">
                                                    <option value="Show"<?= $newsletter_status == 'Show' ? ' selected' : '' ?>>
                                                        Mostrar
                                                    </option>
                                                    <option value="Hide"<?= $newsletter_status == 'Hide' ? ' selected' : '' ?>>
                                                        Esconder
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_newsletter">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                        </div>

                        <div class="tab-pane" id="tab_pane_9" role="tabpanel" aria-labelledby="tab_9" tabindex="0">

                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="meta_title_search_result_page"
                                                   class="col-sm-2 control-label text-end"><strong>Meta Título</strong></label>
                                            <div class="col-sm-9">
                                                <input type="text" id="meta_title_search_result_page"
                                                       name="meta_title_search_result_page" class="form-control"
                                                       value="<?= $meta_title_search_result_page ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_keyword_search_result_page"
                                                   class="col-sm-2 control-label text-end"><strong>Meta
                                                    Palavra-chave</strong></label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" id="meta_keyword_search_result_page"
                                                          name="meta_keyword_search_result_page"
                                                          style="height: 100px;"><?= $meta_keyword_search_result_page ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_description_search_result_page"
                                                   class="col-sm-2 control-label text-end"><strong>Meta
                                                    Descrição</strong></label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" id="meta_description_search_result_page"
                                                          name="meta_description_search_result_page"
                                                          style="height: 200px;"><?= $meta_description_search_result_page ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_search_result_page">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                        </div>

                        <div class="tab-pane" id="tab_pane_10" role="tabpanel" aria-labelledby="tab_10" tabindex="0">

                            <form action="" method="post" enctype="multipart/form-data">
                                <table class="table table-bordered">
                                    <tr>
                                        <td style="width: 50%">
                                            <h4>Banner da página de serviço existente</h4>
                                            <p>
                                                <?php if (is_file('../assets/uploads/' . $banner_service)): ?>
                                                    <img src="<?= BASE_URL . 'assets/uploads/' . $banner_service ?>"
                                                         style="width: 100%; height: auto;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg"
                                                         style="width: 100%; height: auto;" alt="">
                                                <?php endif; ?>
                                            </p>
                                        </td>
                                        <td style="width: 50%">
                                            <h4>Alterar banner da página de serviço</h4>
                                            Select Photo<input type="file" name="photo">
                                            <input type="submit" class="btn btn-success btn-sm" value="Atualizar"
                                                   style="margin-top: 10px;" name="form_banner_service">
                                            <input type="submit" class="btn btn-danger btn-sm" value="Excluir"
                                                   style="margin-top: 10px;"
                                                   name="form_delete_banner_service"<?= strlen($banner_service) > 0 ? '' : ' disabled' ?>>
                                        </td>
                                    </tr>
                                </table>
                            </form>

                        </div>

                        <div class="tab-pane" id="tab_pane_11" role="tabpanel" aria-labelledby="tab_11" tabindex="0">

                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="affiliate_id" class="col-sm-4 control-label text-end"><strong>ID
                                                    do afiliado</strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" class="form-control" id="affiliate_id"
                                                       name="affiliate_id" value="<?= $affiliate_id ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="how_many_result_per_page"
                                                   class="col-sm-4 control-label text-end"><strong>Quantos resultados
                                                    por página? <span>*</span></strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" class="form-control" id="how_many_result_per_page"
                                                       name="how_many_result_per_page"
                                                       value="<?= $how_many_result_per_page ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="default_location"
                                                   class="col-sm-4 control-label text-end"><strong>Localização padrão
                                                    <span>*</span></strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" class="form-control" id="default_location"
                                                       name="default_location" value="<?= $default_location ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row" style="margin-top: -10px;">
                                            <label for="" class="col-sm-4 control-label"></label>
                                            <div class="col-sm-8">
                                                (Quando nenhum local for selecionado pelo visitante, o resultado será
                                                mostrado a partir deste local)
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-4 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_option">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>


                        </div>

                        <div class="tab-pane" id="tab_pane_12" role="tabpanel" aria-labelledby="tab_12" tabindex="0">
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="color_front_end"
                                                   class="col-sm-2 control-label text-end"><strong>Cor do
                                                    front-end</strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" id="color_front_end" name="color_front_end"
                                                       class="form-control jscolor" value="<?= $color_front_end ?>">
                                            </div>
                                            <div class="col-sm-2">
                                                <span class="help-block">Original: #358FDC</span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="color_back_end"
                                                   class="col-sm-2 control-label text-end"><strong>Cor do
                                                    back-end</strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" id="color_back_end" name="color_back_end"
                                                       class="form-control jscolor" value="<?= $color_back_end ?>">
                                            </div>
                                            <div class="col-sm-2">
                                                <span class="help-block">Original: #333333</span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="color_text" class="col-sm-2 control-label text-end"><strong>Cor
                                                    do texto</strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" id="color_text" name="color_text"
                                                       class="form-control jscolor" value="<?= $color_text ?>">
                                            </div>
                                            <div class="col-sm-2">
                                                <span class="help-block">Original: #0D6EFD</span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="color_button" class="col-sm-2 control-label text-end"><strong>Cor
                                                    do botão</strong></label>
                                            <div class="col-sm-2">
                                                <input type="text" id="color_button" name="color_button"
                                                       class="form-control jscolor" value="<?= $color_button ?>">
                                            </div>
                                            <div class="col-sm-2">
                                                <span class="help-block">Original: #0D6EFD</span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_color">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_13" role="tabpanel" aria-labelledby="tab_13" tabindex="0">
                            <h3 style="font-size: 18px;">Mensagem de boas-vindas</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="welcome_message"
                                                   class="col-sm-2 control-label text-end"><strong>Texto da
                                                    mensagem</strong></label>
                                            <div class="col-sm-8">
                                                <textarea id="welcome_message" name="welcome_message"
                                                          class="form-control"
                                                          rows="5"><?= htmlspecialchars($welcome_message) ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $welcome_image)) : ?>
                                                    <img src="../assets/uploads/<?= $welcome_image ?>"
                                                         class="existing-photo"
                                                         style="height: 40px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 40px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_welcome_image"<?= strlen($welcome_image) > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    Foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="welcome_image">
                                            </div>
                                        </div>
                                        <div class="form- row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_welcome">
                                                    Atualizar mensagem
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <h3 style="font-size: 18px;">Mensagem de solicitação de contato</h3>

                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="contact_request_message"
                                                   class="col-sm-2 control-label text-end"><strong>Texto da
                                                    mensagem</strong></label>
                                            <div class="col-sm-8">
                                                <textarea id="contact_request_message" name="contact_request_message"
                                                          class="form-control"
                                                          rows="5"><?= $contact_request_message ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $contact_request_image)) : ?>
                                                    <img src="../assets/uploads/<?= $contact_request_image ?>"
                                                         class="existing-photo"
                                                         style="height: 40px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 40px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_contact_request_image"<?= strlen($contact_request_image) > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    Foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="contact_request_image">
                                            </div>
                                        </div>
                                        <div class="form- row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_contact_request">
                                                    Atualizar mensagem
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_14" role="tabpanel" aria-labelledby="tab_14" tabindex="0">

                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="editor1" class="col-sm-2 control-label text-end"><strong>Mensagem
                                                    do profissional</strong></label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" id="editor1"
                                                          name="professional_welcome_message"
                                                          style="height: 100px;"><?= $professional_welcome_message ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="editor2" class="col-sm-2 control-label text-end"><strong>Mensagem
                                                    do afiliado</strong></label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" id="editor2"
                                                          name="affiliate_welcome_message"
                                                          style="height: 100px;"><?= $affiliate_welcome_message ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="editor3" class="col-sm-2 control-label text-end"><strong>Mensagem
                                                    do contratante</strong></label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" id="editor3"
                                                          name="contractor_welcome_message"
                                                          style="height: 100px;"><?= $contractor_welcome_message ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="editor4" class="col-sm-2 control-label text-end"><strong>Mensagem
                                                    da empresa</strong></label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" id="editor4"
                                                          name="company_welcome_message"
                                                          style="height: 100px;"><?= $company_welcome_message ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_welcome_messages">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>

                        <div class="tab-pane" id="tab_pane_15" role="tabpanel" aria-labelledby="tab_15" tabindex="0">
                            <h3 style="font-size: 18px;">Home imagem principal</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../images/' . $login_site_bg)) : ?>
                                                    <img src="../images/<?= $login_site_bg ?>"
                                                         class="existing-photo"
                                                         style="height: 40px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 40px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_login_site_bg"<?= strlen($login_site_bg) > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    Foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="login_site_bg">
                                            </div>
                                        </div>
                                        <div class="form- row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_home_site_schedule">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <h3 style="font-size: 18px;">Home agenda do cuidador</h3>
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../images/' . $login_cuidador_bg)) : ?>
                                                    <img src="../images/<?= $login_cuidador_bg ?>"
                                                         class="existing-photo"
                                                         style="height: 40px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/no-photo.jpg" style="height: 40px;"
                                                         alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_login_cuidador_bg"<?= strlen($login_cuidador_bg) > 0 ? '' : ' disabled' ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    Foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="login_cuidador_bg">
                                            </div>
                                        </div>
                                        <div class="form- row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_home_caregiver_schedule">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_16" role="tabpanel" aria-labelledby="tab_16" tabindex="0">
                            <h3 style="font-size: 18px;">Inteligência Artificial</h3>
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <div class="form-check col offset-2">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                       name="ai_enabled"
                                                       id="ai_enabled"<?= $ai_enabled ? ' checked' : '' ?>>
                                                <label class="form-check-label" for="ai_enabled">
                                                    Ativar I.A. de atendimento (Home)
                                                </label>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="ai_element_code"
                                                   class="col-sm-2 control-label text-end"><strong>Embeded</strong></label>
                                            <div class="col-sm-6">
                                                <textarea name="ai_element_code" id="ai_element_code"
                                                          class="form-control"
                                                          rows="10"><?= $ai_element_code ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left" name="form_ai">
                                                    Salvar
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