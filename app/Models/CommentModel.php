<?php

namespace App\Models;

use App\Services\Model;

class CommentModel extends Model
{
    protected static string $tableName = 'tbl_comment';

    public int $id;
    public string $code_body;
    public string $code_main;
}