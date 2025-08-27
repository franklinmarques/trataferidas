<?php

namespace App\Models;

use App\Services\Model;

class FaqCategory extends Model
{
    protected static string $tableName = 'tbl_faq_category';

    public int $faq_category_id;
    public string $faq_category_name;

    protected static string $primaryKeyName = 'faq_category_id';
}