<?php

namespace App\Models;

use App\Services\Model;

class PaymentTypesModel extends Model
{
    protected static string $tableName = 'tbl_payment_types';

    public int $id;
    public string $name;
}