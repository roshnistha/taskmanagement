@extends('dashboard_layout.dashboardtemplate')
@section('content')


    <div>
        @if(!empty($tasks))
            @foreach($tasks as $t)
                <input type="hidden" class="task_id" value="{{ $t->id}}">
                <input type="hidden" class="task_title" value="{{ $t->title}}">
                <input type="hidden" class="task_start_date" value="{{ $t->draft_assigned_date}} ">
                <input type="hidden" class="task_end_date" value="{{ date('Y-m-d', (strtotime($t->deadline) +
                60*60*24)) }}">
            @endforeach
        @endif
    </div>
    @endsection
