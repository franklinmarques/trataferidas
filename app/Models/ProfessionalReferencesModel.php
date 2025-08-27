<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class ProfessionalReferencesModel extends Model
{
    protected static string $tableName = 'tbl_professional_references';

    public int $id;
    public int $user_id;
    public string $contact_name;
    public null|string $phone;
    public string $email;
    public null|string $working_period;
    public null|string $description_of_activities_carried_out;
    public null|string $contact_name_2;
    public null|string $phone_2;
    public null|string $email_2;
    public null|string $working_period_2;
    public null|string $description_of_activities_carried_out_2;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    protected array $unique = ['user_id'];

    public function getUser()
    {

    }
}