<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PlanManagementModel extends Model
{
    protected static string $tableName = 'tbl_plan_management';

    public int $id;
    public int $user_id;
    public string $email;
    public int $expiration_day;
    public int|null $plan_1;
    public bool|null $plan_2;
    public bool|null $plan_3;
    public bool|null $plan_4;
    public bool|null $plan_5;
    public bool|null $plan_6;
    public bool|null $plan_7;
    public bool|null $plan_8;
    public bool|null $plan_9;
    public bool|null $plan_10;
    public bool|null $plan_11;
    public bool|null $plan_12;
    public bool|null $plan_13;
    public float|null $total_value_per_month;
    public int|null $total_views_1;
    public int|null $total_views_plan_2;
    public int|null $total_views_plan_3;
    public int|null $total_views_plan_4;
    public int|null $total_views_plan_5;
    public int|null $total_views_plan_6;
    public int|null $total_views_plan_7;
    public int|null $total_views_plan_8;
    public int|null $total_views_plan_9;
    public int|null $total_views_plan_10;
    public int|null $total_views_plan_11;
    public int|null $total_views_plan_12;
    public int|null $total_views_plan_13;
    public bool|null $is_active;
    public DateTime $created_at;
    public DateTime|null $updated_at;
}