<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Input;

class TaskComments extends Model
{
    protected $table = 'task_comments';
    protected $fillable = ['description', 'task_id', 'comment_parent_id', 'status','comment_by'];

    public function storeTaskComments($request){
    	if(isset($request->id) && !empty($request->id)){
            $taskComment = $this->find($request->id);
            if(!isset($request->comment_parent_id)){
                $request->request->add(['comment_parent_id' => 0]);
            }
            // $request['description'] = $request->input('reply_description');
            $taskComment = $taskComment->fill(Input::except('_token'));
        } else {
            $taskComment = $this;
        }
        $taskComment = $taskComment->fill(Input::all());
        $taskCommentdata = $taskComment->save();
        return $taskCommentdata;
    }
}
