@extends('system.layout')
@section('main-content')
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Task List</h3>
                </div>
                @if($user_data->level == 'super_admin')
                <div class="add-banner">
                    <a href="{{ route('createtask') }}" style="color: white;" class="btn btn-success btn-sm">Create New
                        Task</a>
                </div>
                @endif
                @include('system.notifications')
            </div>
            <div class="clearfix"></div>
            <table id="user-list-table" class="table table-striped table-bordered table-responsive" style="width:100%">
                <thead>
                <tr>
                    <th>SN</th>
                    <th>Title</th>
                    <th>Suggestion</th>
                    <th>Assigned By</th>
                    <th>Assigned To</th>
                    <th>Associated people</th>
                    <th>Deadline</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php $i = 1;?>
                @foreach($result as $task)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{$task->title}}</td>
                        <td>{!! Str_limit($task->suggestion, 55) !!}</td>
                        <td>{{$task->draft_assigned_by}}</td>
                        <td>{{$task->draft_assigned_to}}</td>
                        <td>
{{--                            {{ $task->task_associated_people  }}--}}
                            <ul>
                                @foreach($task->task_associated_people as $t)
                                   <li> {{ ucfirst($t) }}</li>
                                @endforeach
                            </ul>

                        </td>
                        <td>{{\Carbon\Carbon::parse($task->deadline)->format('M-d, Y')}}</td>
                        <td>{{ ucwords(str_replace("_priority", " ", $task->task_category))}}</td>
                        <td>{{ ($task->draft_submitted_date) != null  ? 'Published' :
                         (($task->task_picked_date) != null  ? 'Ongoing' : 'New Task' )}}</td>
                        <td>
                            @if($user_data->level == 'supervisor')
                                <a class="btn btn-success" href="{{ route('view-task', $task->task_id) }}">View</a>
                                <a class="btn btn-success" href="{{($task->draft_submitted_date) != null ? route
                                ('forwardtask',$task->task_id) : '#'}}">Edit</a>
                                @else
                                <a class="btn btn-success" href="{{ route
                                ('createdraft', $task->task_id) }}">
                                    {{ ($task->draft_submitted_date) != null ? 'Forwarded': 'Draft'}}
                                </a>
                            @endif
                        </td>
                        <td></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('datatable-script')
    <script type="text/javascript">
        jQuery(document).ready(function () {
            jQuery('#user-list-table').DataTable({})
        })
    </script>
@endsection
