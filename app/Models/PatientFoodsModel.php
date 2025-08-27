<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientFoodsModel extends Model
{
    protected static string $tableName = 'tbl_patient_foods';

    public int $id;
    public int $patient_id;
    public string $name;
    public null|string $permitted;
    public null|string $not_permitted;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}