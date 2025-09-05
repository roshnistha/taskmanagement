@extends('system.layout')
@section('main-content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Add Task Type</h3>
            </div>
            <div class="add-news">
              <a href="{{route('tasktypelist')}}" style="color: white;" class="btn btn-success btn-sm">View Task Type</a>
            </div>
        </div>

         
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  	<div class="x_content"><br>
                      @if(isset($data) && !empty($data))
                      
                    	<form class="form-horizontal form-label-left" method="post" action="{{ route('updatetasktype', $data->id) }}">
                        <?php $button = 'Update' ?>
                        @else
                        <form class="form-horizontal form-label-left" method="post" action="{{ route('storetasktype') }}">
                          <?php $button = 'Create' ?>
                        @endif
                    		{{csrf_field()}}
                      		<div class="{{$errors->has('title')? 'has-error':''}} form-group">
                        		<label class="control-label col-md-3 col-sm-3 col-xs-12" for="title">Title <span class="required">*</span>
                        		</label>
                        		<div class="col-md-6 col-sm-6 col-xs-12">
                          			<input type="text" id="title" name="title" value="{{(isset($data->title)) ? $data->title : old('title')}}" required="required" class="form-control col-md-7 col-xs-12" >
                       			</div>
                            {{showValidationMessage($errors, 'title')}}
                      		</div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                              
                              <button type="submit" class="btn btn-success">{{$button}}</button>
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