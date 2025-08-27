<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientsModel extends Model
{
    protected static string $tableName = 'tbl_patients';

    public int $id;
    public int $user_id;
    public string $name;
    public int $age;
    public null|string $genre;
    public null|string $street;
    public null|string $number;
    public null|string $neighborhood;
    public int|null $city_id;
    public int|null $state_id;
    public null|string $zip_code;
    public null|string $phone;
    public DateTime|null $service_date;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getUser()
    {

    }

    public function getCity()
    {

    }

    public function getState()
    {

    }
}