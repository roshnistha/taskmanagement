<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserMenuMapping extends Model
{
    protected $table = 'user_menu_mappings';
    protected $fillable = ['menu_id','user_type_id','status'];
}
