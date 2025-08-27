<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientMedicinesModel extends Model
{
    protected static string $tableName = 'tbl_patient_medicines';

    public int $id;
    public int $patient_id;
    public string $name;
    public null|string $dosage;
    public null|string $time;
    public null|string $weekday; #enum
    public null|string $indication;
    public null|string $doctor;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}