<?php

namespace App\Http\Controllers\System;

use App\Models\Tasks;
use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function showDashboard(){
        $user_id = Auth::user()->id;
        $user_data = User::whereNotIn('id', [$user_id])->get();
        if (auth()->user()->level == 'supervisor'){
            $tasks = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
                ->where('task_details.status', '=', 'Y')
                ->select('task_details.task_id', 'task_details.draft_assigned_date',
                    'tasks.*')
                ->get();
        }else{
            $tasks = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
                ->where('task_details.draft_assigned_to', '=', auth()->user()->id)
                ->where('task_details.status', '=', 'Y')
                ->select('task_details.task_id', 'task_details.draft_assigned_date',
                    'tasks.*')
                ->get();
        }
    	return view('system.dashboard',compact('tasks','user_data'));
    }

}
