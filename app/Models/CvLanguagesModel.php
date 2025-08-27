<?php

namespace App\Models;

use App\Services\Model;

class CvLanguagesModel extends Model
{
    protected static string $tableName = 'tbl_cv_languages';

    public int $id;
    public int $cv_user_id;
    public string $language;
    public int $level;

    protected array $uniques = ['language'];

    public function getCvUser()
    {

    }
}