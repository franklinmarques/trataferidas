<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class CaregiverDutiesModel extends Model
{
    protected static string $tableName = 'tbl_caregiver_duties';

    public int $id;
    public int $user_id;
    public string $type; #enum
    public null|string $desired_professional;
    public DateTime $publication_date;
    public null|string $keywords;
    public null|string $contractor_name;
    public int|null $contractor_type;
    public int|null $status;
    public int|null $state_id;
    public int|null $city_id;
    public null|string $zip_code;
    public int|null $working_day;
    public null|string $email;
    public null|string $phone;
    public null|string $contact_people;
    public null|string $activities;
    public null|string $experiences;
    public null|string $text_description;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getUser()
    {

    }

    public function getState()
    {

    }

    public function getCity()
    {

    }
}