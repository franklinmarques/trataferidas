<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientMentalStatesModel extends Model
{
    protected static string $tableName = 'tbl_patient_mental_states';

    public int $id;
    public int $patient_id;
    public string $description;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}