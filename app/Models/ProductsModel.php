<?php

namespace App\Models;

use App\Services\Model;

class ProductsModel extends Model
{
    protected static string $tableName = 'tbl_products';

    public int $id;
    public int $company_user_id;
    public string $name;
    public string $category; #enum
    public null|string $family_name;
    public int|null $default_id;
    public int|null $default_service_id;
    public null|string $photo;
    public null|string $photo2;
    public null|string $photo3;
    public null|string $meta_title;
    public null|string $meta_keyword;
    public null|string $meta_description;

    public function __construct()
    {
        $this->category = 'Product';
    }

    public function getCompanyUser()
    {

    }

    public function getDefault()
    {

    }
}