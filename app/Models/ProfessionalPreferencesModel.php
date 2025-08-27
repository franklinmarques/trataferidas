<?php

namespace App\Models;

use App\Services\Model;

class ProfessionalPreferencesModel extends Model
{
    protected static string $tableName = 'tbl_professional_preferences';

    public int $id;
    public int $user_id;
    public string $description;

    public function getUser()
    {

    }
}