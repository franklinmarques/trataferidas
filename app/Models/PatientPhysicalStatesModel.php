<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientPhysicalStatesModel extends Model
{
    protected static string $tableName = 'tbl_patient_physical_states';

    public int $id;
    public int $patient_id;
    public string $description;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}