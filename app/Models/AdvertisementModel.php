<?php

namespace App\Models;

use App\Services\Model;

class AdvertisementModel extends Model
{
    protected static string $tableName = 'tbl_advertisement';
    protected static string $primaryKeyName = 'adv_id';

    public int $adv_id;
    public string $adv_location;
    public string $adv_type;
    public int|null $state_id;
    public int|null $city_id;
    public int|null $company_id;
    public string $adv_photo;
    public null|string $adv_url;
    public null|string $adv_adsense_code;
    public null|string $adv_status; #enum

    public function getState()
    {

    }

    public function getCity()
    {

    }

    public function getCompany()
    {

    }
}