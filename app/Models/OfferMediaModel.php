<?php

namespace App\Models;

use App\Services\Model;

class OfferMediaModel extends Model
{
    protected static string $tableName = 'tbl_offer_media';

    public int $id;
    public int $offer_id;
    public int $number;
    public string $photo;
    public null|string $description;

    public function getOffer()
    {

    }
}