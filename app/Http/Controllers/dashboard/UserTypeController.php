<?php

namespace App\Http\Controllers\dashboard;

use App\UserType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use stdClass;

class UserTypeController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    public function index(){
        $result = UserType::all();
        return view('dashboard.usertypelist')->with('data',$result);
    }

    public function create(){
        $objUsertype = new StdClass();
        $objUsertype->id = '';
        $objUsertype->user_type_name = '';
        $objUsertype->user_type_slug = '';
        $objUsertype->status = '';
        return view('dashboard/usertypeadd')
            ->with('data', $objUsertype)
            ->with('route', 'add');
    }
    public function postCreate(Request $request){

        $formdata = $request->formdata;
        $objUsertype = new UserType();
        $objUsertype->user_types_name = $formdata['user_type_name'];
        $objUsertype->user_types_slug = $formdata['user_type_slug'];
        $objUsertype->status =$formdata['status'];
        $objUsertype->save();

        return redirect('dashboard/usertype')->with('sucess','UserType added successfully!');
    }

    public function update($usertypeId){
       $objUsertype = UserType::find($usertypeId);
        if($usertypeId == '' || is_null($objUsertype)):
            return redirect('dashboard/usertype')->with('error', 'No User Type Selected!');

        else:
            return view('dashboard/usertypeadd')->with('route','edit')->with('data',$objUsertype);
        endif;
    }
    public function postUpdate(Request $request){
        $formdata = $request->formdata;
        $objUsertype = UserType::find($formdata['id']);
        $objUsertype->user_types_name = $formdata['user_type_name'];
        $objUsertype->user_types_slug = $formdata['user_type_slug'];
        $objUsertype->status = $formdata['status'];
        $objUsertype->save();
        return redirect('dashboard/usertype')->with('sucess', 'User Type updated sucessfully!');
    }

    public function delete($usertypeId)
    {
        $objUsertype = UserType:: find($usertypeId);
        $objUsertype->delete();
        return redirect('dashboard/usertype')->with('error', 'User type deleted sucessfully');
    }
}
