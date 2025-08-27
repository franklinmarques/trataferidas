<?php

namespace App\Models;

use App\Services\Model;

class CoursesKnowledgeAreas extends Model
{
    protected static string $tableName = 'tbl_courses_knowledge_areas';

    public int $id;
    public string $name;

    protected array $uniques = ['name'];
}