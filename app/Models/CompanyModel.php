<?php

namespace App\Models;

use App\Services\Model;

class CompanyModel extends Model
{
    protected static string $tableName = 'tbl_company';

    public int $company_id;
    public string $company_name;
    public string $company_logo;

    protected static string $primaryKeyName = 'company_id';
}