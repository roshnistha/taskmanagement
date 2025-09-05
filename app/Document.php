<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $table = 'document';
	protected $fillable = [ 'doc_name', 'doc_slug', 'doc_desc', 'doc_file', 'doc_img', 'task_id', 'user_id', 'status', 'created_by'];
}