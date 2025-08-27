<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class OffersModel extends Model
{
    protected static string $tableName = 'tbl_offers';

    public int $id;
    public int $company_user_id;
    public string $product_name;
    public string $product_type;
    public string $product_type_2;
    public int|null $offer_category_id;
    public DateTime|null $offer_publication_date;
    public DateTime|null $offer_expiration_date;
    public null|string $featured_media_type;
    /** image/pdf */
    public DateTime|null $featured_publication_date;
    public DateTime|null $featured_expiration_date;
    public null|string $sponsored_media_type;
    /** image/pdf */
    public DateTime|null $sponsored_publication_date;
    public DateTime|null $sponsored_expiration_date;
    public float|null $usual_value;
    public float|null $discount_value;
    public float|null $discount_percentage;
    public null|string $photo;
    public null|string $second_photo;
    public null|string $third_photo;
    public null|string $fourth_photo;
    public null|string $fifth_photo;
    public null|string $sixth_photo;
    public null|string $seventh_photo;
    public null|string $eighth_photo;
    public null|string $featured_photo;
    public null|string $featured_thumb;
    public null|string $sponsored_video;
    public null|string $sponsored_video_thumb;
    public null|string $sponsored_banner_1;
    public null|string $sponsored_banner_2;
    public null|string $sponsored_banner_3;
    public null|string $sponsored_url;
    public null|string $sponsored_url_thumb;
    public null|string $keywords;
    public null|string $url;
    public int|null $state_id;
    public int|null $city_id;
    public null|string $address;
    public null|string $zip_code;
    public null|string $phone;
    public null|string $email;
    public null|string $comments;
    public null|string $meta_title;
    public null|string $meta_keyword;
    public null|string $meta_description;

    public function getCompanyUser()
    {

    }

    public function getOfferCategory()
    {

    }

    public function getState()
    {

    }

    public function getCity()
    {

    }
}