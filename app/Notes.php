<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Notes extends Model
{
    protected $table = 'notes';
	protected $fillable = [ 'note_title', 'note_slug', 'note_desc', 'note_file', 'note_img', 'status', 'dept_id', 'note_by'];
}