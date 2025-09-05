<?php

namespace App\Http\Controllers\dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DocumentController extends Controller
{
    function index(){
        
        $cur_page = (!empty($_GET['page']) && $_GET['page'] > 0)?$_GET['page']:1;        
        
        $search_value = trim((!empty($_GET['s']))?$_GET['s']:'');        
        $search = '%'.str_replace(' ','%',$search_value).'%';
        
        $limit=5;
        $offset=($cur_page-1)*$limit;    
        $total_row=\App\Document::join('users As u', 'u.id', '=', 'document.user_id')->where('doc_name', 'like', $search)->count();
        $no_of_page=ceil($total_row/$limit);        
        $result=\App\Document::join('users As u', 'u.id', '=', 'document.user_id')
                ->select('document.*','u.name As author')
                ->skip($offset)->take($limit)->orderBy('created_at', 'desc')->get();
        
        return view('dashboard.documentlist')
                ->with('search',$search_value)
                ->with('data',$result)
                ->with('cur_page',$cur_page)
                ->with('no_of_page',$no_of_page);
        
    }



    public function create(){
        $userlist = \App\User::all();
        return view('dashboard.documentadd')->with('userlist', $userlist);
    }

    public function documentCreate(Request $request){
        echo $doc_name=$request->input('doc_name');
        echo $doc_desc=$request->input('doc_desc');
        echo $doc_file=$request->input('doc_file'); 
        echo $doc_img=$request->input('doc_img');
        echo $task_id=$request->input('task_id');
        echo $created_by=$request->input('created_by');
        echo $status=$request->input('status');

        $objPage=new \App\Document();
        $objPage->doc_name=$doc_name;
        $objPage->doc_desc=$doc_desc;
        $objPage->doc_file=$doc_file;
        $objPage->doc_img=$doc_img;
        $objPage->task_id=$task_id;
        $objPage->user_id = \Illuminate\Support\Facades\Auth::user()->id;
        $objPage->created_by=$created_by;
        $objPage->status=$status;
        if ($objPage->save())
        return redirect('dashboard/document');
    }
    
    
    public function edit($id){
        $data = \App\Document::find($id);
        $userlist = \App\User::all();
        return view('dashboard.documentedit')->with('data', $data) ->with('userlist', $userlist);
    }

    public function documentEdit(Request $request){
        echo $id=$request->input('id');
        echo $doc_name=$request->input('doc_name');
        echo $doc_desc=$request->input('doc_desc');
        echo $doc_file=$request->input('doc_file'); 
        echo $doc_img=$request->input('doc_img');
        echo $task_id=$request->input('task_id');
        echo $created_by=$request->input('created_by');
        echo $status=$request->input('status');

        $objPage = \App\Document::find($id);
        $objPage->doc_name=$doc_name;
        $objPage->doc_desc=$doc_desc;
        $objPage->doc_file=$doc_file;
        $objPage->doc_img=$doc_img;
        $objPage->task_id=$task_id;
        $objPage->created_by=$created_by;
        $objPage->status=$status;
        if ($objPage->save())
        return redirect('dashboard/document');
    }
    
    
    public function delete($id){          
        \App\Document::find($id)->delete();
        return redirect('dashboard/document');        
    }
    
    
    public function __construct()
    {
        $this->middleware('auth');
    }



}