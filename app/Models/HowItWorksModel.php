<?php

namespace App\Models;

use App\Services\Model;

class HowItWorksModel extends Model
{
    protected static string $tableName = 'tbl_how_it_works';

    public int $id;
    public string $type;
    public int $order_number;
    public null|string $image;
    public null|string $title;
    public null|string $description;
    public bool|null $is_active;
}