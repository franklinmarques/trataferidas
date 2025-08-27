<?php

namespace App\Models;

use App\Services\Model;

class SpecialtiesModel extends Model
{
    protected static string $tableName = 'tbl_specialties';

    public int $id;
    public string $description;
    public int|null $service_family_id;
    public null|string $role;

    public function getServiceFamily()
    {

    }
}