<?php

namespace App\Models;

use App\Services\Model;

class CvAcademicTrainingModel extends Model
{
    protected static string $tableName = 'tbl_cv_academic_training';

    public int $id;
    public int $cv_user_id;
    public string $institution_name;
    public null|string $level;
    public null|string $course;
    public string $country;
    public string $state;
    public string $city;
    public int $start_month;
    public int $start_year;
    public int|null $end_month;
    public int|null $end_year;
    public int|null $status;
    public bool|null $recommendation_to_a_friend;
    public null|string $opinion_about_the_institution;
    public null|string $positive_points;
    public null|string $negative_points;
    public int|null $teachers;
    public int|null $career_advancement;
    public int|null $course_program;
    public int|null $installations;

    public function getCvUser()
    {

    }
}