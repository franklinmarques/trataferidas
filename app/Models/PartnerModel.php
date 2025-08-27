<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PartnerModel extends Model
{
    protected static string $tableName = 'tbl_partner';

    public int $id;
    public string $name;
    public string $url;
    public int|null $type;
    public int|null $state_id;
    public int|null $city_id;
    public string $photo;
    public bool|null $is_standard;
    public bool $is_active;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getState()
    {

    }

    public function getCity()
    {

    }
}