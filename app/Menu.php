<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $fillable = ['menu_name','menu_slug','menu_order','menu_parent','status'];
}
