<?php

namespace App\Models;

use App\Services\Model;

class PlansModel extends Model
{
    protected static string $tableName = 'tbl_plans';

    public int $plan_id;
    public null|string $plan_category;
    public null|string $plan_description;
    public float|null $plan_value;
    public bool|null $plan_has_view_controller;

    protected static string $primaryKeyName = 'plan_id';
}