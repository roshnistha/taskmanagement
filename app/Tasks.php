<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Carbon;
use File;

class Tasks extends Model
{
    protected $fillable = ['user_id', 'title', 'content', 'status'];

    public function taskValidationRules(){
    	return [
    		'user_id'               => 'nullable',
            'title' 			    => 'required',
    		'content'               => 'nullable',
    		'status'           => 'nullable'
    	];
    }

    public function storeCreateTask($request){
        if(isset($request->id) && !empty($request->id)){
            $createtask = $this->find($request->id);
            $createtask = $createtask->fill(Input::except('_token'));
        } else {
            $createtask = $this;
        }
        $createtask = $createtask->fill(Input::all());
//            if($request->hasFile('image')){
//                $names = [];
//                foreach($request->file('image') as $image){
//                    $destinationPath = public_path().'/uploads/';
//                    //dd($destinationPath);
//                    $filename = $image->getClientOriginalExtension();
//
//                    $image->move($destinationPath, $filename);
//                    array_push($names, $filename);
//                }
//                $createtask->image = json_encode($names);
//
//            }

//        if($request->hasfile('image_review')){
//            $createtask->image_review = $this->getFeaturedImage($request->file('image_review'));
//        }
        $create_task_data = $createtask->save();
        return $create_task_data;
    }


    public function getFeaturedImage($file)
    {
        $current_time = Carbon::now()->format('YmHs');
        if(!is_dir(base_path().'/public/uploads/')){
        mkdir(base_path().'/public/uploads', 0777, true);
        }
        $path = base_path().'/public/uploads/';
        $extension = $file->getClientOriginalExtension();
        $filename = "task_".$current_time.rand(0, 9999999).'.'.$extension;
        $destination = $file->move($path, $filename);
        if($destination){
            return $filename;
        } else {
            return null;
        }
    }

}
