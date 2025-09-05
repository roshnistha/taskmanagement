<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;

class UserTaskTypes extends Model
{
    protected $table = 'user_task_types';
    protected $fillable = ['user_id', 'task_type_id'];

    public function storeUserTask($request){
    	if(isset($request->id) && !empty($request->id)){
    		$usertask = $this->find($request->id);
    		$usertask = $usertask->fill(Input::except('_token'));
    	} else {
    		$usertask = $this;
    	}

    	$usertask = $usertask->fill(Input::all());
    	$usertask = $usertask->save();
    	return $usertask;
    }

    public static function getSidebarMenuForUser($user_id){

        $menu = DB::table('task_types as tp')
                ->join('user_task_types as ut',  'tp.id', '=', 'ut.task_type_id')
                ->join('users as u', 'ut.user_id', '=', 'u.id')
                ->where('u.id', '=', $user_id)
                ->select('tp.*')
                ->get();

        return $menu;
    }
}
