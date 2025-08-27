<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class CurriculumVitaeModel extends Model
{
    protected static string $tableName = 'tbl_curriculum_vitae';

    public int $user_id;
    public null|string $cpf;
    public null|string $rg;
    public null|string $name;
    public null|string $last_name;
    public DateTime|null $birth_date;
    public null|string $gender; #enum
    public null|string $marital_status;
    public null|string $photo;
    public int|null $deficiency_id;
    public null|string $office;
    public null|string $summary;
    public null|string $address;
    public int|null $number;
    public null|string $complement;
    public null|string $district;
    public null|string $city;
    public null|string $state;
    public null|string $country;
    public null|string $zip_code;
    public null|string $phone_number;
    public null|string $cell_phone_number;
    public bool|null $whatsapp_notifications;
    public null|string $abilities;
    public bool|null $driving_license_a;
    public bool|null $driving_license_b;
    public bool|null $driving_license_c;
    public bool|null $driving_license_d;
    public bool|null $driving_license_e;
    public bool|null $own_car;
    public bool|null $own_motorcycle;
    public bool|null $own_truck;
    public bool|null $other_own_vehicle;
    public bool|null $availability_for_travel;
    public bool|null $availability_for_relocation;
    public null|string $linkedin;
    public null|string $facebook;
    public null|string $instagram;
    public null|string $youtube;
    public null|string $twitter;
    public null|string $google_plus;
    public null|string $blog;
    public null|string $workday;
    public null|string $form_of_hiring;
    public null|string $minimum_hierarchical_level;
    public null|string $maximum_hierarchical_level;
    public float|null $minimum_wage_claim;
    public float|null $maximum_wage_claim;
    public null|string $meta_keyword;
    public null|string $category_preferences;
    public null|string $completed_indexes;

    protected static string $primaryKeyName = 'user_id';
    protected array $uniques = ['cpf'];

    public function getUser()
    {

    }

    public function getDeficiency()
    {

    }
}