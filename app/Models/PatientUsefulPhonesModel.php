<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientUsefulPhonesModel extends Model
{
    protected static string $tableName = 'tbl_patient_useful_phones';

    public int $id;
    public int $patient_id;
    public string $contact_name;
    public string $type; #enum
    public string $phone;
    public null|string $cellphone;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getPatient()
    {

    }
}