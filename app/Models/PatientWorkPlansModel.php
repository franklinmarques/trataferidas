<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientWorkPlansModel extends Model
{
    protected static string $tableName = 'tbl_patient_work_plans';

    public int $id;
    public int $patient_id;
    public null|string $weekday; #enum
    public null|string $time;
    public null|string $default_activity;
    public null|string $activities;
    public null|string $details;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}