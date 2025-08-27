<?php

namespace App\Models;

use App\Services\Model;

class CategoryModel extends Model
{
    protected static string $tableName = 'tbl_category';
    protected static string $primaryKeyName = 'category_id';

    public int $category_id;
    public string $category_name;
    public string $meta_title;
    public string $meta_keyword;
    public string $meta_description;
}