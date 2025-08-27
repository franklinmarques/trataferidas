<?php

namespace App\Models;

use App\Services\Model;

class OfferCategoryModel extends Model
{
    protected static string $tableName = 'tbl_offer_category';

    public int $offer_category_id;
    public string $offer_category_name;

    protected static string $primaryKeyName = 'offer_category_id';
}