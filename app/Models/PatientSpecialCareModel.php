<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientSpecialCareModel extends Model
{
    protected static string $tableName = 'tbl_patient_special_care';

    public int $id;
    public int $patient_id;
    public string $description;
    public null|string $orientation;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}