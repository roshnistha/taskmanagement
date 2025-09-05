<?php

namespace App\Http\Controllers\dashboard;

use App\Menu;
use App\UserMenuMapping;
use App\UserType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\TaskTypes;
use App\UserTaskTypes;
use DB;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
	protected $view_path = 'system.users';
	private $user = null;
    private $task_types = null;
    private $user_task = null;

	public function __construct(User $user, TaskTypes $task_types, UserTaskTypes $user_task){
		$this->user = $user;
        $this->task_types = $task_types;
        $this->user_task = $user_task;
	}

    public function userLists(){
        if (Auth::user()->level == 'author')
            return view('system.notauthorized');
        $users = $this->user->whereStatus('Y')->orderby('created_at', 'desc')->get();
    	return view($this->view_path.'.index')->with('users', $users);
    }


    public function createUser(){
        if (Auth::user()->level != 'supervisor')
            return view('system.notauthorized');
    	return view($this->view_path.'.create');
    }

    public function storeUser(Request $request){
//    	dd($request);
    	DB::beginTransaction();
    	try{
    		if($request->id){
    		 	$rules = $this->user->userUpdateValidationRules();
    		} else {
    			$rules = $this->user->UserValidationRules();
    		}
    		$this->validateWith($rules);
            $act = getAction($request->id);
//            dd($this->user);
            $userdata = $this->user->storeUserDetails($request);
//    		dd($userdata);
    		if($userdata){
    			$insertedId = $this->user->id;
    			DB::commit();
    			$request->session()->flash('status', 'User '.$act.'ed Successfully.');
    		} else {
    			DB::rollback();
    			$request->session()->flash('error', 'Oops ! There was problem while '.$act.'ing User');
    		}

    	return redirect(route((Auth::user()->level == 'super_admin' ? 'userlist' : 'dashboard')));
    	} catch(ValidationException $e) {
    		DB::rollback();
    		return redirect(route('adduser'))->withInput();
    	} catch(Exception $e){
    		DB::rollback();
    		return redirect(route('adduser'))->withInput();
    	}

    }

    public function editUser(Request $request){
    	DB::beginTransaction();
    	try{
    		$data = $this->user->find($request->id);
    		if($data == null){
    			$request->session()->flash('error', 'User Not Found.');
    			return redirect(route('userlist'));
    		}
    		DB::commit();
    		return view($this->view_path.'.create')->with('data', $data);

    	} catch(ValidationException $e){
    		DB::rollback();
    		return redirect(route('edituser', $request->id))->withInput();
    	} catch (Exception $e){
    		DB::rollback();
    		return redirect(route('edituser', $request->id))->withInput();
    	}
    }

    public function listUserTask($id){

        $data = array();
        $data['user_data'] = $this->user->find($id);
        $data['task_data'] = $this->task_types->get();
        $data['user_task'] = $this->user_task->where('user_id', $id)->pluck('task_type_id')->toArray();
        // echo "<pre>";
        // print_r(json_decode($data['user_task']));
        // exit;
        return view($this->view_path.'.assign', $data);
    }

    public function storeUserTask(Request $request){
        $user_id =  $request->user_id;
         $tt = $request->task_type_id;
        UserTaskTypes::where('user_id', $user_id)->delete();
        for ($i = 0; $i < count($tt); $i++) {
            $objTap = new UserTaskTypes();
            $objTap->task_type_id = $tt[$i];
            $objTap->user_id = $user_id;
            $objTap->save();
        }
        return redirect(route('userlist'));
    }

    public function deleteUser(Request $request){

    	if(auth()->user()->id == $request->id){
            return redirect(route('userlist'))->with('error', 'You cannot delete Yourself.');
        } else {
        	$user =  $this->user->find($request->id);
            $user->status = 'N';
            $user->save();
            //$user->delete();
    		return redirect(route('userlist'))->with('status', 'User Deleted Succesfully.');
        }

    }

    public function profileupdate() {

    }
    public function policy($userId){
         $objUser = UserType::find($userId);
        $objMenuUserMapping = UserMenuMapping::where('user_type_id', $userId)
            ->select('menu_id')
            ->get()
            ->toArray();
        $checked_menu_id = array();
        if(count($objMenuUserMapping) > 0)
            foreach($objMenuUserMapping as $the_menu_type_id)
                array_push($checked_menu_id, $the_menu_type_id['menu_id']);
        $objMenu = Menu::where('status', 'Y')->get();
        return view('dashboard/usermenupolicy')
            ->with('route', 'policy')
            ->with('service_type_id', $userId)
            ->with('data', $objMenu)
            ->with('user', $objUser)
            ->with('plot', $checked_menu_id);
    }

    public function postPolicy(Request $request){
        $userId = $request->user_type_id;
        $objUser = User::find($userId);
        $menuId = $request->menu_id;
        UserMenuMapping::where('user_type_id', $userId)
            ->delete();
        for ($i = 0; $i < count($menuId); $i++) {
            $objUserMenuMapping = new UserMenuMapping();
            $objUserMenuMapping->menu_id = $menuId[$i];
            $objUserMenuMapping->user_type_id = $userId;
            $objUserMenuMapping->save();
        }
        return redirect('dashboard/usertype')->with('success', 'User Menu Mapping successfully! for '. $objUser->f_name);
    }
}
