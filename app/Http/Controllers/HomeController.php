<?php

namespace App\Http\Controllers;

use App\Tasks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        if (auth()->user()->level == 'super_admin') {
            $tasks = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
                ->where('task_details.status', '=', 'Y')
                ->select('task_details.task_id', 'task_details.draft_assigned_date',
                    'tasks.*')
                ->get();
        } else {
            $tasks = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
                ->where('task_details.draft_assigned_to', '=', auth()->user()->id)
                ->where('task_details.status', '=', 'Y')
                ->select('task_details.task_id', 'task_details.draft_assigned_date',
                    'tasks.*')
                ->get();
        }

//        echo '<pre>';
//        print_r($tasks);
//        echo '</pre>';
//        exit();
        return view('dashboard.dashboard', compact('tasks'));
    }

}
