<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TaskUserAssociate extends Model
{
    protected $table = 'task_user_associate';
    protected $fillable = ['task_id', 'user_id'];
}
