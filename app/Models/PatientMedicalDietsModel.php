<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientMedicalDietsModel extends Model
{
    protected static string $tableName = 'tbl_patient_medical_diets';

    public int $id;
    public int $patient_id;
    public string $name;
    public null|string $weekday; #enum
    public null|string $specifications;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}