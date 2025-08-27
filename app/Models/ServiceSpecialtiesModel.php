<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class ServiceSpecialtiesModel extends Model
{
    protected static string $tableName = 'tbl_service_specialties';

    public int $id;
    public int $service_id;
    public int $specialty_id;
    public DateTime|null $created_at;

    protected array $uniques = [
        ['service_id', 'specialty_id']
    ];

    public function getService()
    {

    }

    public function getSpecialty()
    {

    }
}