<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class ProfessionalSpecialtiesModel extends Model
{
    protected static string $tableName = 'tbl_professional_specialties';

    public int $id;
    public int $user_id;
    public int $specialty_id;
    public DateTime|null $created_at;

    public function getUser()
    {

    }

    public function getSpecialty()
    {

    }
}