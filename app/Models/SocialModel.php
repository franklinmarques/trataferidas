<?php

namespace App\Models;

use App\Services\Model;

class SocialModel extends Model
{
    protected static string $tableName = 'tbl_social';

    public int $social_id;
    public string $social_name;
    public string $social_url;
    public string $social_icon;
    public null|string $social_color;

    protected static string $primaryKeyName = 'social_id';
}