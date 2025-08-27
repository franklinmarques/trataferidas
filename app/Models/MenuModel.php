<?php

namespace App\Models;

use App\Services\Model;

class MenuModel extends Model
{
    protected static string $tableName = 'tbl_menu';

    public int $menu_id;
    public string $menu_type;
    public int|null $page_id;
    public string $menu_name;
    public null|string $menu_url;
    public int $menu_order;
    public bool|null $menu_private_access;
    public int|null $menu_parent;

    protected static string $primaryKeyName = 'menu_id';

    public function getPage()
    {

    }
}