@extends('system.layout')
@section('main-content')
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>List OF Task Types</h3>
                </div>
                {{-- <div class="add-news">
                  <a href="{{route('tasktypelist')}}" style="color: white;" class="btn btn-success btn-sm">View user</a>
                </div> --}}
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_content"><br>
                            <form class="form-horizontal form-label-left" method="post"
                                  action="{{ route('storeusertask') }}">
                                {{csrf_field()}}
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="hidden" name="user_id" value="{{$user_data->id}}">
                                        @foreach($task_data as $task)
                                            <input type="checkbox" name="task_type_id[]" value="{{$task->id}}" {{(is_array($user_task) && in_array($task->id, $user_task)) ? 'checked="checked"' : ''}}>{{$task->title}}
                                        @endforeach

                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">

                                        <button type="submit" class="btn btn-success">Assign</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
@endsection
