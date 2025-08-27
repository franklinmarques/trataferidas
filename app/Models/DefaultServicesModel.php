<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class DefaultServicesModel extends Model
{
    protected static string $tableName = 'tbl_default_services';

    public int $id;
    public string $name;
    public int $family_id;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    protected array $uniques = ['name'];

    public function getFamily()
    {

    }
}