<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientHealthProblemsModel extends Model
{
    protected static string $tableName = 'tbl_patient_health_problems';

    public int $id;
    public int $patient_id;
    public string $description;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}