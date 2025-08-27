<?php

namespace App\Models;

use App\Services\Model;

class NewsModel extends Model
{
    protected static string $tableName = 'tbl_news';
    protected static string $primaryKeyName = 'news_id';

    public int $news_id;
    public string $news_title;
    public string $news_content;
    public string $news_date;
    public string $news_type;
    public null|string $photo;
    public null|string $video_url;
    public int $category_id;
    public string $publisher;
    public int $total_view;
    public string $meta_title;
    public string $meta_keyword;
    public string $meta_description;

    public function getCategory()
    {

    }
}