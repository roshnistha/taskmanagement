@extends('system.layout')
@section('main-content')
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Edit Task</h3>
                </div>
                <div class="add-news">
                    <a href="{{ route('create') }}" style="color: white;" class="btn btn-success btn-sm">List Task</a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_content"><br>
                            <form class="form-horizontal form-label-left" method="post"
                                  action="{{ route('updatetask', $task_data->task_id) }}">
                            {{csrf_field()}}
                                <input type="hidden" name="user_id" value="{{ $user_id }}" class="form-control"/>
                                <input type="hidden" name="task_id" value="{{ $task_data->task_id }}" class="form-control"/>
                                <input type="hidden" name="task_detail_id" value="{{ $task_data->id }}" class="form-control"/>
                            <!--                                --><?php
                                //                                echo '<pre>';
                                //                                print_r($task_data);
                                //                                echo '</pre>';
                                //                                exit(); ?>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="title">Title <span
                                            class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="title" name="title" value="{{$task_data->title}}"
                                               required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="suggestion">Suggestion
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <textarea class="form-control col-md-7 col-xs-12" name="suggestion"
                                                  id="suggestion">{{$task_data->suggestion}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="status">Status</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="status" class="form-control">
                                            <option
                                                value="1" {{(!empty($task_data->level) && $task_data->level == 1)? 'selected': '' }}>
                                                Assigned
                                            </option>
                                            <option
                                                value="0" {{(!empty($task_data->level) && $task_data->level == 0)? 'selected': '' }}>
                                                Rejected
                                            </option>

                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="status">Task
                                        Status</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="task_status" class="form-control">
                                            <option
                                                value="new_task" {{(!empty($task_data->task_status) && $task_data->task_status == 'new_task')? 'selected': '' }}>
                                                New Task
                                            </option>
                                            <option
                                                value="on_going" {{(!empty($task_data->task_status) && $task_data->task_status == 'on_going')? 'selected': '' }}>
                                                On Going
                                            </option>
                                            <option
                                                value="completed" {{(!empty($task_data->task_status) && $task_data->task_status == 'completed')? 'selected': '' }}>
                                                Completed
                                            </option>
                                            <option
                                                value="deadline_crossed" {{(!empty($task_data->task_status) && $task_data->task_status == 'deadline_crossed')? 'selected': '' }}>
                                                Deadline Crossed
                                            </option>

                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="status">Task
                                        Category</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="task_category" class="form-control">
                                            <option
                                                value="high_priority" {{(!empty($task_data->task_category) && $task_data->task_category == 'high_priority')? 'selected': '' }}>
                                                High Priority
                                            </option>
                                            <option
                                                value="middle_priority" {{(!empty($task_data->task_category) && $task_data->task_category == 'middle_priority')? 'selected': '' }}>
                                                Middle Priority
                                            </option>
                                            <option
                                                value="low_priority" {{(!empty($task_data->task_category) && $task_data->task_category == 'low_priority')? 'selected': '' }} >
                                                Low Priority
                                            </option>


                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                           for="deadline">Deadline</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="date" id="deadline" name="deadline"
                                               value="{{$task_data->deadline}}" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <input type="hidden" id="draft_submitted_date" name="draft_submitted_date"
                                       value="{{$task_data->draft_submitted_date}}"
                                       class="form-control col-md-7 col-xs-12">

                                {{--                                @if($route =='changeuser/'.$task_data->task_id)--}}
                                {{--                                    <div class="form-group">--}}
                                {{--                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"--}}
                                {{--                                               for="draft_assigned_to">Draft Assigned To--}}
                                {{--                                        </label>--}}
                                {{--                                        <div class="col-md-6 col-sm-6 col-xs-12">--}}
                                {{--                                            <select name="draft_assigned_to" class="form-control">--}}
                                {{--                                                <option value="0">Select User</option>--}}
                                {{--                                                @foreach($user_data as $user)--}}
                                {{--                                                    <option--}}
                                {{--                                                        value="{{$user->id}}" {{(!empty($task_data->user_id) && $task_data->user_id == $user->id)? 'selected': '' }}>{{$user->name}}</option>--}}
                                {{--                                                @endforeach--}}
                                {{--                                            </select>--}}
                                {{--                                        </div>--}}
                                {{--                                    </div>--}}
                                {{--                                @endif--}}
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                           for="task_associated_people">Associated People
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">

                                        @foreach($user_data as $user)
                                            <?php
                                            $checked = (in_array($user->id, $plot))
                                                ?'checked':'';
                                            $active = (in_array($user->id, $plot))
                                                ?'active':'';
                                            ?>
                                            <label class="custom-control custom-control-primary custom-checkbox
                                            <?php echo $active; ?>">
                                                <input class="custom-control-input" type="checkbox"
                                                       name="task_associated_people[]" value="{{$user->id}}"
                                                <?php echo
                                                $checked; ?>>
                                                <span class="custom-control-indicator"></span>
                                                <span class="custom-control-label">{{ ucfirst($user->name) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <button type="submit" class="btn btn-success">Update</button>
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
    <script type="text/javascript" src="{{asset('tinymce/tinymce.min.js') }}"></script>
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
