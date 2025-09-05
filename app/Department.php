<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'department';
	protected $fillable = [ 'dept_name', 'dept_slug', 'dept_desc', 'status', 'created_by'];
}