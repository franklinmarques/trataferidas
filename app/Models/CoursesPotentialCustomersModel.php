<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class CoursesPotentialCustomersModel extends Model
{
    protected static string $tableName = 'tbl_courses_potential_customers';

    public int $id;
    public int $course_id;
    public int $user_id;
    public string $name;
    public string $last_name;
    public null|string $phone;
    public string $email;
    public null|string $zip_code;
    /** Phone, Email  */ #enum
    public null|string $contact_type;
    public DateTime $request_date;

    public function getCourse()
    {

    }

    public function getUser()
    {

    }
}