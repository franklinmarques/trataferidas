<?php

namespace App\Models;

use App\Services\Model;

class DeficiencyModel extends Model
{
    protected static string $tableName = 'tbl_deficiency';

    public int $id;
    public string $name;
}