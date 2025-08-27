<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class ProfessionalExperiencesModel extends Model
{
    protected static string $tableName = 'tbl_professional_experiences';

    public int $id;
    public int $user_id;
    public string $description;
    public int|null $year;
    public int|null $specialty_id;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    public function getUser()
    {

    }

    public function getSpecialty()
    {

    }
}