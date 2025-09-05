@extends('system.layout')
@section('main-content')
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Published Task</h3>
                </div>
                <div class="add-news">
                    <a href="{{ route('create') }}" style="color: white;" class="btn btn-success btn-sm">List Task</a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_content"><br>
                            <form class="form-horizontal form-label-left" method="post" action="{{ route
                            ('forwardtaskstore', $task_data->task_id) }}">
                                {{csrf_field()}}
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="title">Title
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {{ $task_data->title }}
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="suggestion">Suggestion
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! $task_data->suggestion !!}
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="content">Content of
                                        Draft
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! $task_data->content  !!}
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="status">Task
                                        Status</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="status" id="status" class="form-control">
                                            <option id="accept" value="Y">Approve</option>
                                            <option id="reject" value="N">Reject</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group userdata">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="draft_assigned_to">Draft
                                        Assigned To Next User
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="draft_assigned_to" class="form-control">
                                            <option value="0">Select User</option>
                                            @foreach($user_data as $user)
                                                <option value="{{$user->id}}">{{$user->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <button type="submit" class="btn btn-success">Submit</button>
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
@section('extra-script')
    <script>
        $(document).ready(function(){
            $('#status').on('change', function(){
                var this_val = $(this).val();
                // alert(this_val);
                if(this_val != 'Y')
                    $('.userdata').slideDown();
                else
                    $('.userdata').slideUp();
            });


            // $('#reject').on('click', function (e) {
            //     e.preventDefault();
            //     $('.userdata').toggle();
            // });
            // $('#accept').on('click', function (e) {
            //     e.preventDefault();
            //     $('.userdata').toggle().hide();
            // });
        });
    </script>

@endsection
