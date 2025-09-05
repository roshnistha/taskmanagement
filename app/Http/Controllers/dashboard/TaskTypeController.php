<?php

namespace App\Http\Controllers\dashboard;

use App\TaskTypes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class TaskTypeController extends Controller
{

    protected $view_path = 'system.tasktype';
    private $task_type = null;
    public function __construct(TaskTypes $task_type){
        $this->task_type = $task_type;
    }

    public function createTaskType(){

        return view($this->view_path.'.create');
    }

    public function listTaskType(){
        $data = $this->task_type->orderby('created_at', 'desc')->get();
        return view($this->view_path.'.index')->with('data', $data);
    }

    public function storeTaskType(Request $request){
        DB::beginTransaction();
        try{

            $rules = $this->task_type->taskTypeUpdateValidationRules();
            $this->validateWith($rules);
            $act = getAction($request->id);
            $slug = str_slug($request->title);
            $request->request->add(['slug' => $slug]);
            $taskdata = $this->task_type->storeTaskTypeDetails($request);
            if($taskdata){
                $insertedId = $this->task_type->id;
                DB::commit();
                $request->session()->flash('status', 'Task type '.$act.'ed Successfully.');
            } else {
                DB::rollback();
                $request->session()->flash('error', 'Oops ! There was problem while '.$act.'ing Task Type');

            }

            return redirect(route('tasktypelist'));
        } catch(ValidationException $e) {
            DB::rollback();
            return redirect(route('addtasktype'))->withInput();
        } catch(Exception $e){
            DB::rollback();
            return redirect(route('addtasktype'))->withInput();
        }
    }

    public function editTasktype(Request $request){
        DB::beginTransaction();
        try{
            $data = $this->task_type->find($request->id);
            if($data == null){
                $request->session()->flash('error', 'User Not Found.');
                return redirect(route('userlist'));
            }
            DB::commit();
            return view($this->view_path.'.create')->with('data', $data);

        } catch(ValidationException $e){
            DB::rollback();
            return redirect(route('edittasktype', $request->id))->withInput();
        } catch (Exception $e){
            DB::rollback();
            return redirect(route('edittasktype', $request->id))->withInput();
        }
    }

    public function deleteTasktype(Request $request){
        $data =  $this->task_type->find($request->id);
        $data->delete();
        return redirect(route('tasktypelist'))->with('status', 'Task Type Deleted Succesfully.');

    }
}
