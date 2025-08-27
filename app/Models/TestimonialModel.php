<?php

namespace App\Models;

use App\Services\Model;

class TestimonialModel extends Model
{
    protected static string $tableName = 'tbl_testimonial';

    public int $id;
    public string $name;
    public string $designation;
    public string $company;
    public string $photo;
    public string $comment;
}