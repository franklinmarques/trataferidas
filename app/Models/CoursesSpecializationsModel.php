<?php

namespace App\Models;

use App\Services\Model;

class CoursesSpecializationsModel extends Model
{
    protected static string $tableName = 'tbl_courses_specializations';

    public int $id;
    public int $knowledge_area_id;
    public string $name;

    protected array $uniques = [
        ['knowledge_area_id', 'name'],
    ];

    public function getKnowledgeArea()
    {

    }
}