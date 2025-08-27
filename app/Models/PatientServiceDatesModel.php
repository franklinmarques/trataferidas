<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientServiceDatesModel extends Model
{
    protected static string $tableName = 'tbl_patient_service_dates';

    public int $id;
    public int $patient_id;
    public DateTime $service_date;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}