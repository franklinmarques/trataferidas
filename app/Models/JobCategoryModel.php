<?php

namespace App\Models;

use App\Services\Model;

class JobCategoryModel extends Model
{
    protected static string $tableName = 'tbl_job_category';

    public int $category_id;
    public string $category_name;
    public string $category_icon;

    protected static string $primaryKeyName = 'category_id';
}