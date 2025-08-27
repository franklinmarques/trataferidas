<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class UserModel extends Model
{
    protected static string $tableName = 'tbl_user';

    public int $id;
    public string $name;
    public string $email;
    public string $password;
    public null|string $zip_code;
    public null|string $address;
    public int|null $address_number;
    public null|string $complement;
    public null|string $neighborhood;
    public int|null $city_id;
    public int|null $state_id;
    public null|string $latitude;
    public null|string $longitude;
    public null|string $company_name;
    public null|string $company_url;
    public null|string $office;
    public null|string $source;
    public null|string $professional_registration;
    public null|string $regulatory_body;
    public null|string $mother_name;
    public null|string $cpf;
    public null|string $rg;
    public DateTime|null $expedition_date;
    public null|string $emitter_organ;
    public int|null $emitter_state_id;
    public null|string $cnpj;
    public int|null $segment_id;
    public null|string $phone;
    public null|string $contact_name;
    public null|string $contact_role;
    public float|null $contact_remuneration;
    public null|string $product_categories;
    public null|string $photo;
    public null|string $video;
    public int|null $deficiency_id;
    public bool|null $receive_offers_by_email;
    public bool|null $enable_offers;
    public bool|null $enable_inserts;
    public bool|null $enable_sponsored;
    public bool|null $enable_banners;
    public bool|null $enable_professionals;
    public bool|null $enable_courses;
    public string $role; #enum
    public int|null $plan;
    public string $status; #enum
    public null|string $token;
    public DateTime $created_at;
    public DateTime|null $updated_at;

    protected array $uniques = ['email', 'token'];

    public function getState()
    {

    }

    public function getCity()
    {

    }

    public function getSegment()
    {

    }

    public function getDeficiency()
    {

    }
}