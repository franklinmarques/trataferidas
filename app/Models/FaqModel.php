<?php

namespace App\Models;

use App\Services\Model;

class FaqModel extends Model
{
    protected static string $tableName = 'tbl_faq';

    public int $faq_id;
    public string $faq_title;
    public string $faq_content;
    public int $faq_category_id;

    protected static string $primaryKeyName = 'faq_id';

    public function getFaqCategory()
    {

    }
}