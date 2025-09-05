<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TaskDetails extends Model
{
    protected $fillable = ['task_id', 'image', 'draft_assigned_to', 'draft_assigned_date', 'draft_submitted_date', 'review_assigned_to', 'review_submitted_date', 'content_review', 'image_review', 'suggestion_review', 'suggestion_created_on', 'task_category', 'task_status', 'task_picked_date'];

}
