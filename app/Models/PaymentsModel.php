<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class PaymentsModel extends Model
{
    protected static string $tableName = 'tbl_payments';

    public int $id;
    public int $user_id;
    public int $issue_year;
    public int $issue_month;
    public DateTime $due_date;
    public float $generated_value;
    public DateTime|null $payday;
    public int|null $type_id;
    public bool|null $billet_sent;
    public DateTime $created_at;

    public function getUser()
    {

    }

    public function getType()
    {

    }
}