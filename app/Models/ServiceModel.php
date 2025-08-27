<?php

namespace App\Models;

use App\Services\Model;

class ServiceModel extends Model
{
    protected static string $tableName = 'tbl_service';

    public int $id;
    public string $name;
    public string $category; #enum
    public int|null $family_id;
    public string $status; #enum
    public string $short_des;
    public string $des;
    public string $photo;
}