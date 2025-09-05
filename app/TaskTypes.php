<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Input;

class TaskTypes extends Model
{
    protected $table = 'task_types';
    protected $fillable = ['title', 'slug'];

    public function taskTypeUpdateValidationRules(){
    	return ['title' => 'required'];
    }

    public function storeTaskTypeDetails($request){
    	if(isset($request->id) && !empty($request->id)){
            $tasktype = $this->find($request->id);
            $tasktype = $tasktype->fill(Input::except('_token'));
        } else {
            $tasktype = $this;
        }
        $tasktype = $tasktype->fill(Input::all());
        $tasktypedata = $tasktype->save();
        return $tasktypedata;
    }
}
