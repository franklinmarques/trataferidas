<?php

namespace App\Models;

use App\Services\Model;

class SettingsModel extends Model
{
    protected static string $tableName = 'tbl_settings';

    public int $id;
    public string $logo;
    public string $logo_admin;
    public string $login_bg;
    public string $login_cuidador_bg;
    public string $favicon;
    public string $footer_about;
    public string $footer_copyright;
    public string $contact_address;
    public string $contact_email;
    public string $contact_phone;
    public string $contact_map_iframe;
    public string $receive_email;
    public string $receive_email_subject;
    public string $receive_email_thank_you_message;
    public string $donor_email_subject;
    public string $donor_email_thank_you_message;
    public string $forget_password_message;
    public int $total_recent_news_footer;
    public int $total_popular_news_footer;
    public int $total_recent_news_sidebar;
    public int $total_popular_news_sidebar;
    public int $total_recent_news_home_page;
    public string $meta_title_home;
    public string $meta_keyword_home;
    public string $meta_description_home;
    public null|string $portal_mission;
    public int|null $publication_days;
    public float|null $investment_value;
    public float|null $investment_value_company;
    public null|string $background_music;
    public null|string $background_music_2;
    public string $banner_service;
    public string $search_title;
    public null|string $search_transition;
    public string $search_photo;
    public int|null $duration_photo;
    public null|string $search_second_photo;
    public int|null $duration_second_photo;
    public null|string $search_third_photo;
    public int|null $duration_third_photo;
    public null|string $search_background_image;
    public bool|null $enable_background_image;
    public string $testimonial_title;
    public string $testimonial_photo;
    public string $testimonial_status;
    public string $newsletter_title;
    public string $newsletter_text;
    public string $newsletter_photo;
    public string $newsletter_status;
    public string $affiliate_id;
    public string $how_many_result_per_page;
    public string $default_location;
    public string $what_we_do_title;
    public string $what_we_do_title_2;
    public string $what_we_do_title_3;
    public string $what_we_do_status;
    public string $job_by_company_title;
    public string $job_by_company_status;
    public string $job_by_category_title;
    public string $job_by_category_status;
    public string $latest_news_title;
    public string $latest_news_status;
    public string $partner_title;
    public string $partner_status;
    public string $color_front_end;
    public string $color_back_end;
    public string $color_text;
    public string $color_button;
    public null|string $professional_welcome_message;
    public null|string $contractor_welcome_message;
    public null|string $company_welcome_message;
    public null|string $welcome_message;
    public null|string $welcome_image;
    public null|string $contact_request_message;
    public null|string $contact_request_image;
    public string $meta_title_search_result_page;
    public string $meta_keyword_search_result_page;
    public string $meta_description_search_result_page;
    public string $top_bar_phone;
    public string $top_bar_email;

    public function __construct()
    {
        $this->find(1);
    }
}