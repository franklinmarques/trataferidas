<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class ProfessionalsViewsModel extends Model
{
    protected static string $tableName = 'tbl_professionals_views';

    public int $id;
    public int $company_id;
    public string $name;
    public int|null $state_id;
    public int|null $city_id;
    public null|string $office;
    public null|string $office_name;
    public null|string $keywords;
    public DateTime $create_date;

    public function getCompany()
    {

    }

    public function getState()
    {

    }

    public function getCity()
    {

    }
}