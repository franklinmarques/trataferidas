<?php

namespace App\Models;

use App\Services\Model;

class FileModel extends Model
{
    protected static string $tableName = 'tbl_file';

    public int $file_id;
    public string $file_title;
    public string $file_name;

    protected static string $primaryKeyName = 'file_id';
}