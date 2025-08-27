<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class DefaultServiceFamiliesModel extends Model
{
    protected static string $tableName = 'tbl_default_service_families';

    public int $id;
    public string $name;
    public string $role;
    public int|null $professional;
    public int|null $product;
    public int|null $service;
    public DateTime|null $created_at;
    public DateTime|null $updated_at;

    protected array $uniques = ['name'];
}