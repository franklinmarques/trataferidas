<?php

namespace App\Models;

use App\Services\Model;

class CoursesModel extends Model
{
    protected static string $tableName = 'tbl_courses';

    public int $id;
    public int $company_id;
    public null|string $type;
    public int|null $knowledge_area_id;
    public int|null $specialization_id;
    public float|null $usual_value;
    public null|string $course_load;
    public null|string $email;
    public null|string $education_institution;
    public null|string $price;
    public null|string $website;
    public null|string $keywords;
    public null|string $description;

    public function getCompany()
    {

    }

    public function getKnowledgeArea()
    {

    }

    public function getSpecialization()
    {

    }
}