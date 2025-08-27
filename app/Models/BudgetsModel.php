<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class BudgetsModel extends Model
{
    protected static string $tableName = 'tbl_budgets';

    public int $id;
    public int|null $request_number;
    public int $purchaser_id;
    public string $form_of_receipt;
    public null|string $email_receipt;
    public null|string $phone_receipt;
    public int|null $state_id;
    public int|null $city_id;
    public bool|null $all_suppliers;
    public string $product_category;
    public string $product_name;
    public int $product_quantity;
    public DateTime $delivery_time;
    public null|string $payment_conditions;
    public float|null $funds_available_for_purchase;
    public null|string $product_details;
    public null|string $extra_notes;
    public DateTime $request_date;
    public null|string $survery_status;

    protected array $uniques = ['request_number'];

    public function getPurchaser()
    {

    }

    public function getState()
    {

    }

    public function getCity()
    {

    }
}
