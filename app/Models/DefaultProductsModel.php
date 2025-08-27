<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class DefaultProductsModel extends Model
{
    protected static string $tableName = 'tbl_default_products';

    public int $id;
    public int $user_id;
    public string $name;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    protected array $uniques = ['name'];

    public function getUser()
    {

    }
}