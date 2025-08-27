<?php

namespace App\Models;

use App\Services\Model;
use DateTime;

class SubscriberModel extends Model
{
    protected static string $tableName = 'tbl_subscriber';

    public int $subs_id;
    public string $subs_email;
    public DateTime $subs_date;
    public DateTime $subs_date_time;
    public string $subs_hash;
    public int $subs_active;

    protected static string $primaryKeyName = 'subs_id';
}