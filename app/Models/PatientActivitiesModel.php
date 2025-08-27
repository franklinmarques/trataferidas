<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PatientActivitiesModel extends Model
{
    protected static string $tableName = 'tbl_patient_activities';

    public int $id;
    public int $service_date_id;
    public DateTime|null $time;
    public null|string $description;
    public null|string $details;
    public null|string $occurrence; #enum
    public null|string $occurrence_details;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getServiceDate()
    {

    }
}