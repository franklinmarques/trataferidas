<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class BudgetRequestsModel extends Model
{
    protected static string $tableName = 'tbl_budget_requests';

    public int $id;
    public int $budgeting_id;
    public int $company_id;
    public DateTime $request_date;

    public function getBudgeting()
    {

    }

    public function getCompany()
    {

    }
}