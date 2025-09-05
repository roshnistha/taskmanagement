@extends('system.layout')
@section('main-content')
    <?php $user_level = Auth::user()->level; ?>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Admin Controller</h3>
                    <p>Welcome to the system!! <strong>{{ Auth::user()->name }}</strong></p>
                </div>
                @include('system.notifications')
            </div>
            <div class="clearfix"></div>
            <div class="row">
                <div class="col-md-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Calendar Events <small>Sessions</small></h2>
                            <h4 class="red pull-right">{{ ($user_level == 'supervisor') ? 'Pick the date to create the task'
                            : ''}}
                            </h4>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <div id='calendardashboard'></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- calendar modal -->
    <div id="{{ ($user_level == 'supervisor') ? 'CalenderModalNew' : '' }}" class="modal fade" tabindex="-1"
         role="dialog"
         aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="calendarAddForm" class="form-horizontal calender" role="form">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h4 class="modal-title" id="myModalLabel">New Calendar Entry</h4>
                    </div>
                    <div class="modal-body">
                        <div id="testmodal" style="padding: 5px 20px;">
                            {{csrf_field()}}
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="title">Title <span
                                        class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="title" name="title" value="" required="required"
                                           class="form-control col-md-7 col-xs-12">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="suggestion">Suggestion
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <textarea class="form-control col-md-7 col-xs-12" name="suggestion"
                                              id="suggestion"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="status">Task
                                    Status</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select name="task_category" class="form-control">
                                        <option value="high_priority">High Priority</option>
                                        <option value="middle_priority">Middle Priority</option>
                                        <option value="low_priority">Low Priority</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="deadline">Deadline</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="date" id="deadline" name="deadline" value=""
                                           class="form-control col-md-7 col-xs-12" min="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="draft_assigned_to">Draft
                                    Assigned To
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select name="draft_assigned_to" class="form-control">
                                        <option value="0">Select User</option>
                                        @foreach($user_data as $user)
                                            <option value="{{$user->id}}">{{$user->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" id= "draft_assigned_date" name = "draft_assigned_date">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default antoclose" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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
@section('reply-script')
    <script>
        var contentstring = [];
        $(document).ready(function () {
            function getValues() {
                var events_arr = new Array();
                $('.task_id').each(function () {
                    var this_index = $('.task_id').index($(this));
                    var this_start_date = $('.task_start_date:eq(' + this_index + ')').attr("value");
                    var this_title = $('.task_title:eq(' + this_index + ')').attr("value");
                    var this_end_date = $('.task_end_date:eq(' + this_index + ')').attr("value");
                    // var this_url = $('.task_url:eq(' + this_index + ')').attr("value");
                    var this_obj = {
                        title: this_title, start: this_start_date, end: this_end_date,
                        allDay: true
                    };
                    events_arr.push(this_obj);
                });
                return events_arr;
            }

            $('#calendardashboard').fullCalendar({
                events: getValues(),
                dayClick: function (date, jsEvent, view) {
                    if ($(this).hasClass('fc-today') || $(this).hasClass('fc-future')) {
                        var d = date.format();
                        $('#draft_assigned_date').attr('value', d);
                        $('#CalenderModalNew').modal('show');
                    }
                }
            });
        });
    </script>
@endsection
