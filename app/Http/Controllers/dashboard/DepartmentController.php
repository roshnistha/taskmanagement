<?php

namespace App\Http\Controllers\dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DepartmentController extends Controller
{
    function index(){
        
        $cur_page = (!empty($_GET['page']) && $_GET['page'] > 0)?$_GET['page']:1;        
        
        $search_value = trim((!empty($_GET['s']))?$_GET['s']:'');        
        $search = '%'.str_replace(' ','%',$search_value).'%';
        
        $limit=5;
        $offset=($cur_page-1)*$limit;    
        $total_row=\App\Department::join('users As u', 'u.id', '=', 'department.user_id')->where('dept_name', 'like', $search)->count();
        $no_of_page=ceil($total_row/$limit);        
        $result=\App\Department::join('users As u', 'u.id', '=', 'department.user_id')
                ->select('department.*','u.name As author')
                ->skip($offset)->take($limit)->orderBy('created_at', 'desc')->get();
        
        return view('dashboard.departmentlist')
                ->with('search',$search_value)
                ->with('data',$result)
                ->with('cur_page',$cur_page)
                ->with('no_of_page',$no_of_page);
        
    }



    public function create(){
        $userlist = \App\User::all();
        return view('dashboard.departmentadd')->with('userlist', $userlist);
    }

    public function departmentCreate(Request $request){
        echo $dept_name=$request->input('dept_name');
        echo $dept_slug=$request->input('dept_slug');
        echo $dept_desc=$request->input('dept_desc'); 
        echo $created_by=$request->input('created_by');
        echo $status=$request->input('status');

        $objPage=new \App\Department();
        $objPage->dept_name=$dept_name;
        $objPage->dept_slug=$dept_slug;
        $objPage->dept_desc=$dept_desc;
        $objPage->user_id = \Illuminate\Support\Facades\Auth::user()->id;
        $objPage->created_by=$created_by;
        $objPage->status=$status;
        if ($objPage->save())
        return redirect('dashboard/department');
    }
    
    
    public function edit($id){
        $data = \App\Department::find($id);
        $userlist = \App\User::all();
        return view('dashboard.departmentedit')->with('data', $data) ->with('userlist', $userlist);
    }

    public function departmentEdit(Request $request){
        echo $id=$request->input('id');
        echo $dept_name=$request->input('dept_name');
        echo $dept_slug=$request->input('dept_slug');
        echo $dept_desc=$request->input('dept_desc');
        echo $created_by=$request->input('created_by');
        echo $status=$request->input('status');

        $objPage = \App\Department::find($id);
        $objPage->dept_name=$dept_name;
        $objPage->dept_slug=$dept_slug;
        $objPage->dept_desc=$dept_desc;
        $objPage->created_by=$created_by;
        $objPage->status=$status;
        if ($objPage->save())
        return redirect('dashboard/department');
    }
    
    
    public function delete($id){          
        \App\Department::find($id)->delete();
        return redirect('dashboard/department');        
    }
    
    
    public function __construct()
    {
        $this->middleware('auth');
    }



}