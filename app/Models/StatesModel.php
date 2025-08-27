<?php

namespace App\Models;

use App\Services\Model;

class StatesModel extends Model
{
    protected static string $tableName = 'tbl_states';

    public int $state_id;
    public string $state_name;
    public string $state_code;
    public int|null $state_capital_id;

    protected static string $primaryKeyName = 'state_id';
    protected array $uniques = ['state_code'];

    public function getStateCapital()
    {

    }
}