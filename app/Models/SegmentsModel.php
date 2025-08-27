<?php

namespace App\Models;

use App\Services\Model;

class SegmentsModel extends Model
{
    protected static string $tableName = 'tbl_segments';
    protected static string $primaryKeyName = 'segment_id';

    public int $segment_id;
    public string $segment_name;
}