<?php

namespace App\Models;

use App\Services\Model;

class ProfessionalServicesProvidedModel extends Model
{
    protected static string $tableName = 'tbl_professional_services_provided';

    public int $id;
    public int $user_id;
    public string $description;

    public function getUser()
    {

    }
}