@extends('system.layout')
@section('main-content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Review on: {{$review_info->title}}</h3>
            </div>
            <div class="add-news">
              <a href="{{ route('review-and-approve') }}" style="color: white;" class="btn btn-success btn-sm pull-right">View Review</a>
            </div>
        </div>

         
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  	<div class="x_content"><br>
                    	<form class="form-horizontal form-label-left" method="post" action="{{ route('storereview', $review_info->id) }}" enctype="multipart/form-data">
                    		{{csrf_field()}}

                      		<div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="content_review">Content Review <span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <textarea name="content_review" class="form-control" id="content_review">{{(isset($review_info->content_review)) ? $review_info->content_review : old('content_review')}}</textarea>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="image_review">Image Review
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="file" name="image_review" value="{{old('image_review')}}" onchange="readURL(this)">
                                    {{showValidationMessage($errors, 'image_review')}}
                                </div>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    @if(isset($review_info->image_review) && !empty($review_info->image_review))
                                        <img src="{{asset('uploads/'.$review_info->image_review)}}" id="imgreviewholder" class="img img-responsive" width="200px" />
                                    @else
                                        <img src="" id="imgholder" class="img img-responsive"/>
                                    @endif
                                </div>
                                <script type="text/javascript">
                                function readURL(input){
                                    if(input.files && input.files[0]){
                                        var reader = new FileReader();
                                        reader.onload = function(e){
                                      $('#imgreviewholder').attr('src',e.target.result);
                                    }
                                    reader.readAsDataURL(input.files[0]);
                                  }
                                }    
                            </script>
                            </div>
                            
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                  
                                    <button type="submit" class="btn btn-success">Save</button>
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
        selector: "#content_review",
        setup: function (editor) {
            editor.on('change', function () {
                tinymce.triggerSave();
            });
        },
        height: "200",
    });
</script>
@endsection
