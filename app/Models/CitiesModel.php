<?php

namespace App\Models;

use App\Services\Model;

class CitiesModel extends Model
{
    protected static string $tableName = 'tbl_cities';

    public int $city_id;
    public int $state_id;
    public string $city_name;
    public null|string $latitude;
    public null|string $longitude;
    public null|string $value;
    public int|null $initial_zip;
    public int|null $final_zip;

    protected static string $primaryKeyName = 'city_id';

    public function getState()
    {

    }
}