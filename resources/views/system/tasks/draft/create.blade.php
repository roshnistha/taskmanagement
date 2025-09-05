@extends('system.layout')
@section('main-content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">

                <h3>Draft On: {{$task_detail->title}}</h3>
            </div>
            <div class="add-news">
              <a href="{{ route('draft') }}" style="color: white;" class="btn btn-success btn-sm pull-right">Draft List</a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  	<div class="x_content"><br>
                    	<form class="form-horizontal form-label-left" method="post" action="{{ route('storedraft', $task_detail->id) }}" enctype="multipart/form-data">
                    		{{csrf_field()}}
                            <input type="hidden" name="task_id" value="{{$task_detail->id}}">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="title">Suggestion
                                    Review
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    {!! $task_detail->suggestion !!}
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="content">Content
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <textarea name="content" id="content" cols="30" rows="10">
                                        {!! $task_detail->content !!}
                                    </textarea>
                                </div>
                            </div>
{{--                            <div class="form-group">--}}
{{--                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="title">Review Assigned To--}}
{{--                                </label>--}}
{{--                                <div class="col-md-6 col-sm-6 col-xs-12">--}}
{{--                                    <select class="form-control" name="review_assigned_to">--}}
{{--                                        <option value="0">Select User</option>--}}
{{--                                        @foreach($user_data as $data)--}}
{{--                                            <option value="{{$data->id}}" {{(isset($task_detail->review_assigned_to) && $task_detail->review_assigned_to == $data->id) ? 'selected' : ''}}>{{$data->name}}</option>--}}
{{--                                        @endforeach--}}

{{--                                    </select>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                    <input type="hidden" id="today_date" value="{{date('Y-m-d H:i:s')}}">
                                    <button type="submit" class="btn btn-success">Save</button>
                                    @if(empty($task_detail->draft_submitted_date))
                                    <button type="submit" class="btn btn-success" name="draft_submitted_date"
                                            id="draft_submitted_date" value="">Save &
                                        Forward</button>
                                    @endif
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
        selector: "#content, #suggestion",
        setup: function (editor) {
            editor.on('change', function () {
                tinymce.triggerSave();
            });
        },
        height: "200",
    });

    jQuery(document).ready(function(){
        $("#gallery-body").on('click', '.remove-image', function(e){
            e.preventDefault();
            if(confirm('Are You Sure to remove this !')){
                $(this).closest("tr").remove();
            }
        });

        $(".add_more_image").on('click', function(){
            //alert('hello');
            getImageField();
            return false;
        });
        function getImageField(){

            let html = '';

            html = '<tr><td><input type="file" name="image[][file]" class="gallery_images" id="gallery_images"></td><td><input type="text" class="form-control" name="image[][title]"></td><td><span class="btn btn-sm btn-danger btn-recover remove-image">Remove</span></td></tr>';
            $("#gallery-body").append(html);
        }
        $('#draft_submitted_date').on('click', function (e) {
           $('#draft_submitted_date').attr('value',$('#today_date').val());
        })

    });
</script>
@endsection
