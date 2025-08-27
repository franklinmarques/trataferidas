<?php

namespace App\Models;

use App\Services\Model;

class ProfessionalCoursesModel extends Model
{
    protected static string $tableName = 'tbl_professional_courses';

    public int $id;
    public int $user_id;
    public string $course;
    public int|null $year;
    public null|string $status;

    public function getUser()
    {

    }
}