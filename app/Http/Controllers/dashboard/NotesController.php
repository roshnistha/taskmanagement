<?php

namespace App\Http\Controllers\dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NotesController extends Controller
{
    function index(){
        
        $cur_page = (!empty($_GET['page']) && $_GET['page'] > 0)?$_GET['page']:1;        
        
        $search_value = trim((!empty($_GET['s']))?$_GET['s']:'');        
        $search = '%'.str_replace(' ','%',$search_value).'%';
        
        $limit=5;
        $offset=($cur_page-1)*$limit;    
        $total_row=\App\Notes::join('users As u', 'u.id', '=', 'notes.user_id')->where('note_title', 'like', $search)->count();
        $no_of_page=ceil($total_row/$limit);        
        $result=\App\Notes::join('users As u', 'u.id', '=', 'notes.user_id')
                ->select('notes.*','u.name As author')
                ->skip($offset)->take($limit)->orderBy('created_at', 'desc')->get();
        
        return view('dashboard.notelist')
                ->with('search',$search_value)
                ->with('data',$result)
                ->with('cur_page',$cur_page)
                ->with('no_of_page',$no_of_page);
        
    }



    public function create(){
        $userlist = \App\User::all();
        return view('dashboard.noteadd')->with('userlist', $userlist);
    }

    public function noteCreate(Request $request){
        echo $note_title=$request->input('note_title');
        echo $note_slug=$request->input('note_slug');
        echo $note_desc=$request->input('note_desc');        
        echo $note_file=$request->input('note_file');
        echo $note_img=$request->input('note_img');
        echo $dept_id=$request->input('dept_id');
        echo $note_by=$request->input('note_by');
        echo $status=$request->input('status');

        $objPage=new \App\Notes();
        $objPage->note_title=$note_title;
        $objPage->note_slug=$note_slug;
        $objPage->note_desc=$note_desc;
        $objPage->user_id = \Illuminate\Support\Facades\Auth::user()->id;
        $objPage->note_file=$note_file;
        $objPage->note_img=$note_img;
        $objPage->dept_id=$dept_id;
        $objPage->note_by=$note_by;
        $objPage->status=$status;
        if ($objPage->save())
        return redirect('dashboard/notes');
    }
    
    
    public function edit($id){
        $data = \App\Notes::find($id);
        $userlist = \App\User::all();
        return view('dashboard.noteedit')->with('data', $data) ->with('userlist', $userlist);
    }

    public function noteEdit(Request $request){
        echo $id=$request->input('id');
        echo $note_title=$request->input('note_title');
        echo $note_slug=$request->input('note_slug');
        echo $note_desc=$request->input('note_desc');
        echo $note_file=$request->input('note_file');
        echo $note_img=$request->input('note_img');
        echo $dept_id=$request->input('dept_id');
        echo $note_by=$request->input('note_by');
        echo $status=$request->input('status');

        $objPage = \App\Notes::find($id);
        $objPage->note_title=$note_title;
        $objPage->note_slug=$note_slug;
        $objPage->note_desc=$note_desc;
        $objPage->note_file=$note_file;
        $objPage->note_img=$note_img;
        $objPage->dept_id=$dept_id;
        $objPage->note_by=$note_by;
        $objPage->status=$status;
        if ($objPage->save())
        return redirect('dashboard/notes');
    }
    
    
    public function delete($id){          
        \App\Notes::find($id)->delete();
        return redirect('dashboard/notes');        
    }
    
    
    public function __construct()
    {
        $this->middleware('auth');
    }



}