@extends('system.layout')
@section('main-content')
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Create Task</h3>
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
                            ('storetaskanddetails')}}">
                                {{csrf_field()}}
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="title">Title <span
                                            class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="title" name="title" value="" required="required"
                                               class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                           for="suggestion">Suggestion
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <textarea class="form-control col-md-7 col-xs-12" name="suggestion"
                                                  id="suggestion"></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="status">Task
                                        Category</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="task_category" class="form-control">
                                            <option value="high_priority">High Priority</option>
                                            <option value="middle_priority">Middle Priority</option>
                                            <option value="low_priority">Low Priority</option>


                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                           for="deadline">Deadline</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="date" id="deadline" name="deadline" value="{{ date('m/d/Y') }}"
                                               class="form-control col-md-7 col-xs-12" min="{{ date('Y-m-d') }}">
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="draft_assigned_to">Draft
                                        Assigned To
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="task_associated_people">Associated People
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                            @foreach($user_data as $user)
                                                <input class="custom-control-input" type="checkbox"
                                                       name="task_associated_people[]" value="{{$user->id}}">
                                            <span class="custom-control-label">{{$user->name}}</span>
                                            @endforeach
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">

                                        <button type="submit" class="btn btn-success">Create</button>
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
@section('tinymce-script')

    <script type="text/javascript">
        tinymce.init({
            selector: "#suggestion",
            setup: function (editor) {
                editor.on('change', function () {
                    tinymce.triggerSave();
                });
            },
            height: "200",
        });
    </script>
@endsection
