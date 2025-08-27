<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class ProfessionalServicesModel extends Model
{
    protected static string $tableName = 'tbl_professional_services';

    public int $id;
    public int $user_id;
    public int $service_id;
    public DateTime|null $created_at;
    public null|string $service;
    public float|null $price_hour;

    public function getUser()
    {

    }

    public function getService()
    {

    }
}