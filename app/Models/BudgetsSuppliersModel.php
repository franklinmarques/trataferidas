<?php

namespace App\Models;

use App\Services\Model;

class BudgetsSuppliersModel extends Model
{
    protected static string $tableName = 'tbl_budgets_suppliers';

    public int $id;
    public int $budgeting_id;
    public int $supplier_id;

    public function getBudgeting()
    {

    }

    public function getSupplier()
    {

    }
}