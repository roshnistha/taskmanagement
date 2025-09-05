<?php

namespace App\Http\Controllers\dashboard;

use App\TaskDetails;
use App\TaskUserAssociate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Tasks;
use App\TaskComments;
use Illuminate\Support\Carbon;
use DB;
use Excel;
use Auth;

class TaskController extends Controller
{
    protected $view_path = 'system.tasks';
    private $user = null;
    private $task = null;
    private $task_comments = null;


    public function __construct(User $user, Tasks $task, TaskComments $task_comments)
    {
        $this->user = $user;
        $this->task = $task;
        $this->task_comments = $task_comments;
    }

    public function createTask()
    {
        $user_data = $this->user->get();
        return view($this->view_path . '.create.create')->with('user_data', $user_data);
    }

    public function storeTask(Request $request)
    {

        $task_id = $request->task_id;
        $objTask = Tasks::find($task_id);
        $objTask->title = $request->input('title');
        $objTask->suggestion = $request->input('suggestion');
        $objTask->task_category = $request->input('task_category');
        $objTask->deadline = $request->input('deadline');
//         $objTask->draft_assigned_to = $request->input('draft_assigned_to');
        $objTask->save();
        $objTaskDetail = TaskDetails::find($request->task_detail_id);
        $objTaskDetail->task_status = $request->input('task_status');
//        return $objTaskDetail;
        $objTaskDetail->save();
        $tap = $request->task_associated_people;
        TaskUserAssociate::where('task_id', $task_id)->delete();
        for ($i = 0; $i < count($tap); $i++) {
            $objTap = new TaskUserAssociate();
            $objTap->user_id = $tap[$i];
            $objTap->task_id = $task_id;
            $objTap->save();
        }

        return redirect(route('edittask', $task_id));
    }

    public function editTask(Request $request)
    {
        $user_id = Auth::user()->id;
        $tap = TaskUserAssociate::where('task_id', $request->id)
            ->get();
        $checked_tap = array();
        if (count($tap) > 0)
            foreach ($tap as $the_tap)
                array_push($checked_tap, $the_tap['user_id']);

//            return $checked_tap;
        $user_data = User::whereNotIn('id', [$user_id])->get();
         $task_data = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
            ->where('tasks.id', '=', $request->id)
            ->where('tasks.status', '=', 'Y')
            ->select('task_details.*', 'tasks.title', 'tasks.suggestion', 'tasks.deadline', 'tasks.task_category')
            ->first();
return $checked_tap;
        return view($this->view_path . '.create.edit', compact('task_data', 'user_data', 'user_id'))->with('plot', $checked_tap);
    }

    public function changeUserTask(Request $request)
    {

        return $data['task_data'] = $this->task->find($request->id);
        $data['task_data']->status = 'N';
        $data['task_data']->save();
        $data['user_data'] = $this->user->get();
        $route = 'changeuser/' . $request->id;
        //dd($route);
        if ($data['task_data'] == null) {
            $request->session()->flash('error', 'Task Not Found');
            return redirect(route('create'));
        }
        return view($this->view_path . '.create.edit', $data)->with('route', $route);
    }

    public function listTask()
    {
        $user_id = Auth::user()->id;
        $level = Auth::user()->level;
        $user_data = User::where('id', $user_id)->first();
        if ($level == 'super_admin') {
            $data = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
                ->leftJoin('task_user_associate', 'tasks.id', '=', 'task_user_associate.task_id')
                ->join('users AS u1', 'tasks.user_id', '=', 'u1.id')
                ->join('users AS u2', 'task_details.draft_assigned_to', '=', 'u2.id')
                ->leftJoin('users AS u3', 'task_user_associate.user_id', '=', 'u3.id')
                ->where('task_details.status', '=', 'Y')
                ->select('task_details.task_id', 'task_details.draft_submitted_date',
                    'task_details.task_status', 'task_details.task_picked_date', 'task_details.draft_assigned_to',
                    'tasks.*', 'u1.name AS draft_assigned_by', 'u2.name AS draft_assigned_to', 'u3.name AS task_associated_people')
                ->orderBy('tasks.created_at', 'desc')
//                ->selectRaw('GROUP_CONCAT(task_associated_people) as task_associated_peoples')
//                ->groupBy('tasks.id')
                ->get();

        } else {
            $data = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
                ->join('users AS u1', 'tasks.user_id', '=', 'u1.id')
                ->join('users AS u2', 'task_details.draft_assigned_to', '=', 'u2.id')
                ->where('task_details.draft_assigned_to', '=', $user_id)
                ->where('task_details.status', '=', 'Y')
                ->select('task_details.task_id', 'task_details.draft_submitted_date',
                    'task_details.task_status', 'task_details.task_picked_date', 'task_details.draft_assigned_to',
                    'tasks.*', 'u1.name AS draft_assigned_by', 'u2.name AS draft_assigned_to')
                ->get();
            //no need of draft.index
        }
        $result = array();
        if ($data) {
            foreach (json_decode($data) as $the_data) {
                $tap = TaskUserAssociate::where('task_id', $the_data->id)
//                    ->selectRaw('GROUP_CONCAT('.$the_data->task_associated_people.') as users')
//                    ->groupBy('task_id')
//                    ->groupBy($the_data->task_id)
                    ->get();
                $the_data->task_associated_people = $tap;
                array_push($result, $the_data);
            }
        }
//        return ($tap);
        return view($this->view_path . '.create.index', compact('data', 'result', 'user_data'));
    }

    public function forwardTask(Request $request)
    {
        if (Auth::user()->level != 'supervisor')
            return view('system.notauthorized');
        $user_id = Auth::user()->id;
        $user_data = User::whereNotIn('id', [$user_id])->get();
        $task_data = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
            ->where('tasks.id', '=', $request->id)
            ->where('tasks.status', '=', 'Y')
            ->select('task_details.*', 'tasks.title', 'tasks.suggestion', 'tasks.deadline')
            ->first();
        return view($this->view_path . '.create.forward', compact('task_data', 'user_data'));
    }

    public function forwardTaskStore(Request $request)
    {
        $task_detail = TaskDetails::where('task_id', $request->id)->first();
        $task_detail->review_submitted_date = Carbon::now()->format('Ymd');
        $task_detail->status = $request->input('status');
        $task_detail->save();
        if ($task_detail->status == 'N') {
            $task_detail->draft_assigned_to = $request->input('draft_assigned_to');
            $objTaskDetail = new TaskDetails();
            $objTaskDetail->task_id = $task_detail->task_id;
            $objTaskDetail->status = 'Y';
            $objTaskDetail->draft_assigned_to = $task_detail->draft_assigned_to;
            $db = $objTaskDetail->save();

        }
        $data = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
            ->where('task_details.status', '=', 'Y')
            ->select('task_details.task_id', 'task_details.draft_submitted_date', 'task_details.task_status',
                'tasks.title', 'tasks.suggestion', 'tasks.deadline')
            ->orderBy('tasks.created_at', 'desc')
            ->get();
        return view($this->view_path . '.create.index', compact('data'));

    }

    /*******************draft***************************/
    //no use
    public function createDraft(Request $request)
    {
        $level = Auth::user()->level;
        $auth_id = Auth::user()->id;
        $data = TaskDetails::where('task_id', $request->id)->whereStatus('Y')->first();

        if (empty($data->task_picked_date) && $level != 'supervisor' && $data->draft_assigned_to == $auth_id) {
            $data->task_picked_date = Carbon::now()->format('Ymd');
            $data->save();
        }
        $task_detail = Tasks::join('task_details', 'tasks.id', '=', 'task_details.task_id')
            ->where('tasks.id', '=', $request->id)
            ->where('task_details.status', '=', 'Y')
            ->select('task_details.*', 'tasks.title', 'tasks.suggestion', 'tasks.deadline')
            ->first();

//        echo '<pre>';
//        print_r(json_decode($task_detail));
//        exit();

        return view($this->view_path . '.draft.create', compact('task_detail'));
    }

    public function storetaskanddetails(Request $request)
    {
//        return $request->input('task_associated_people');
        $user_id = Auth::user()->id;
        $title = $request->input('title');
        $suggestion = $request->input('suggestion');
        $task_category = $request->input('task_category');
        $deadline = $request->input('deadline');
        $draft_assigned_to = $request->input('draft_assigned_to');
        $task_associated_people = $request->input('task_associated_people');
        if (request()->ajax()) {
            $current_time = $request->input('draft_assigned_date');
        } else {
            $current_time = Carbon::now()->format('Ymd');
        }
        $task_status = 'new_task';
        $status = 'Y';
        $objTask = new Tasks();
        $objTask->user_id = $user_id;
        $objTask->title = $title;
        $objTask->suggestion = $suggestion;
        $objTask->task_category = $task_category;
        $objTask->deadline = $deadline;
        $objTask->status = $status;

        if ($objTask->save()) {
            $objTaskDetail = new TaskDetails();
            $objTaskDetail->task_id = $objTask->id;
            $objTaskDetail->task_status = $task_status;
            $objTaskDetail->draft_assigned_to = $draft_assigned_to;
            $objTaskDetail->draft_assigned_date = $current_time;
            $objTaskDetail->status = $status;
            $db = $objTaskDetail->save();
        }
        if ($objTaskDetail->save()) {
            foreach ($task_associated_people as $t) {
                $objTAskUserAssociate = new TaskUserAssociate();
                $objTAskUserAssociate->task_id = $objTask->id;
                $objTAskUserAssociate->user_id = $t;
                $objTAskUserAssociate->save();
            }
        }
//        echo '<pre>';
//        print_r($objTaskDetail);
//        echo '</pre>';
//        exit();
        if ($db == 0)
            \Illuminate\Support\Facades\DB::rollBack();
        if (request()->ajax())
            return response()->json(route('view'), 200);
        else
            return redirect(route('create'));

    }

    public function storeDraft(Request $request)
    {
        $data = TaskDetails::find($request->id);
        $data->content = $request->input('content');
        //image
        $data->draft_submitted_date = $request->input('draft_submitted_date');
        $data->save();
        return redirect(route('createdraft', $data->task_id));
    }

    /***********************review*********************/

    public function listReview()
    {
        $data = array();
        $data['review_data'] = $this->user->join('tasks', 'users.id', '=', 'tasks.user_id')->get();
        return view($this->view_path . '.review.index', $data);
    }

    public function createReview(Request $request)
    {
        $data = array();
        $data['review_info'] = $this->task->find($request->id);
        if ($data['review_info'] == null) {
            $request->session()->flash('error', 'Review Not Found.');
            return redirect(route('review-and-approve'));
        }
        //$data['user_data'] = $this->user->get();
        return view($this->view_path . '.review.create', $data);
    }

    public function storeReview(Request $request)
    {
        //dd($request);
        DB::beginTransaction();
        try {

            $rules = $this->task->taskValidationRules();
            $this->validateWith($rules);
            $act = getAction($request->id);
            $current_time = Carbon::now()->format('Ymd');
            $request->request->add(['review_submitted_date' => $current_time]);
            $taskdata = $this->task->storeCreateTask($request);
            if ($taskdata) {
                $insertedId = $this->task->id;
                DB::commit();
                $request->session()->flash('status', 'Review ' . $act . 'ed Successfully.');
            } else {
                DB::rollback();
                $request->session()->flash('error', 'Oops ! There was problem while ' . $act . 'ing Review');

            }

            return redirect(route('review-and-approve'));
        } catch (ValidationException $e) {
            DB::rollback();
            return redirect(route('createreview'))->withInput();
        } catch (Exception $e) {
            DB::rollback();
            return redirect(route('createreview'))->withInput();
        }
    }

    public function exportInfo()
    {
        $infocsv = $this->user->join('tasks', 'users.id', '=', 'tasks.review_assigned_to')->get();
        Excel::create('reviews', function ($excel) use ($infocsv) {
            $excel->sheet('ExportFile', function ($sheet) use ($infocsv) {
                $sheet->fromArray($infocsv);
            });
        })->export('xls');
    }

    public function storeCommentDetails(Request $request)
    {
        $request->request->add(['comment_by' => $request->user()->id]);
        $comments = $this->task_comments->storeTaskComments($request);
        return redirect(route('view-task', $request->task_id));
    }

    public function showComments(Request $request)
    {
//        $this->notauthorized();
         $task = Tasks::find($request->id);
         $result_comment_parent_zero = TaskComments::where('task_id', $request->id)
            ->where('comment_parent_id', '<', 1)
            ->orderBy('created_at', 'desc')
            ->get();
        $task_comment_listing = array();
        if (!empty($result_comment_parent_zero) && count((array)$result_comment_parent_zero) > 0) {
            foreach ($result_comment_parent_zero as $the_comment) {
                $this_child_comments = TaskComments::where('task_id', $request->id)
                    ->where('comment_parent_id', '=', $the_comment->id)
                    ->get()
                    ->toArray();
                $this_arr = array(
                    $the_comment->id,
                    $the_comment->description,
                    $this_child_comments
                );
                array_push($task_comment_listing, $this_arr);
            }
        }
        return view($this->view_path . '.comments.comments', compact('task_comment_listing', 'task'));
    }

}
