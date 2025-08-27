<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class JobExchangesModel extends Model
{
    protected static string $tableName = 'tbl_job_exchanges';

    public int $exchange_id;
    public int $company_id;
    public string $requested_professional;
    public DateTime $publication_date;
    public string $contractor_name;
    public int $contractor_type;
    public int|null $state_id;
    public int|null $city_id;
    public int|null $workday;
    public null|string $type_of_contract;
    public null|string $work_schedule;
    public null|string $weekdays;
    public null|string $contact_email;
    public null|string $contact_phone;
    public null|string $contact_name;
    public null|string $description_of_activities;
    public null|string $required_training;
    public int|null $minimum_schooling_required;
    public float|null $salary;
    public int|null $compensation_type;
    public null|string $benefits;
    public null|string $practical_experience_required;
    public int|null $status;
    public null|string $keywords;

    protected static string $primaryKeyName = 'exchange_id';

    public function getCompany()
    {

    }

    public function getState()
    {

    }

    public function getCity()
    {

    }
}