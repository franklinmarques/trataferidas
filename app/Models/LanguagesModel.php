<?php

namespace App\Models;

use App\Services\Model;

class LanguagesModel extends Model
{
    protected static string $tableName = 'tbl_languages';

    public int $id;
    public string $name;
    public string $iso_code;
}