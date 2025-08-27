<?php

namespace App\Models;

use App\Services\Model;

class PageModel extends Model
{
    protected static string $tableName = 'tbl_page';
    protected static string $primaryKeyName = 'page_id';

    public int $page_id;
    public string $page_name;
    public string $page_content;
    public string $banner;
    public string $status;
    public string $meta_title;
    public string $meta_keyword;
    public string $meta_description;
}