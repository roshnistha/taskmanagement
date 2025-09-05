@extends('system.layout')
@section('main-content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>{{ (isset($data) && !empty($data)) ? 'Update' : 'Add' }} User</h3>
            </div>
            <div class="add-news">
              <a href="{{route('userlist')}}" style="color: white;" class="btn btn-success btn-sm">View User</a>
            </div>
        </div>


        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  	<div class="x_content"><br>
                      @if(isset($data) && !empty($data))
                    	<form class="form-horizontal form-label-left" method="post" action="{{ route('updateuser', $data->id) }}">
                        <?php $button = "Update" ?>
                        <input type="hidden" name="user_id" value="{{$data->id}}">
                        @else
                          <form class="form-horizontal form-label-left" method="post" action="{{ route('storeuser') }}">
                        <?php $button = "Create" ?>
                        @endif
                    		{{csrf_field()}}
                      		<div class="{{$errors->has('fullname')? 'has-error':''}} form-group">
                        		<label class="control-label col-md-3 col-sm-3 col-xs-12" for="fullname">Full Name <span class="required">*</span>
                        		</label>
                        		<div class="col-md-6 col-sm-6 col-xs-12">
                          			<input type="text" id="name" name="name" value="{{(isset($data->name)) ? $data->name : old('name')}}" required="required" class="form-control col-md-7 col-xs-12" >
                       			</div>
                      		</div>
                          @if(!isset($data->id))
                          <div class="{{$errors->has('email')? 'has-error' : ''}} form-group">
                                    <label for="email" class="control-label col-md-3 col-sm-3 col-xs-12">Email Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="email" name="email" value="{{(isset($data->email)) ? $data->email:''}}" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="{{$errors->has('password')? 'has-error' : ''}} form-group">
                                    <label for="password" class="control-label col-md-3 col-sm-3 col-xs-12">Password</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="password" name="password" class='form-control col-md-7 col-xs-12' id='password'>
                                        <input type="checkbox"  onchange="tick(this)" />Show Password
                                            <script>
                                                function tick(el) {
                                                    $('#password').attr('type',el.checked ? 'text' : 'password');
                                                }
                                            </script>

                                        @if($errors->has('password'))
                                            <span class="help-block">{{$errors->first('password')}}</span>
                                            Your password must be at least 6 characters long, should contain at-least 1 Uppercase, 1 Lowercase, 1 Numeric and 1 special character.
                                        @endif
                                    </div>
                                </div>
                                <div class="{{$errors->has('password_confirmation')? 'has-error' : ''}} form-group">
                                    <label for="password-confirm" class="control-label col-md-3 col-sm-3 col-xs-12">Confirm Password</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="password" name="password_confirmation" class="form-control col-md-7 col-xs-12">
                                        @if($errors->has('password_confirmation'))
                                            <span class="help-block">{{$errors->first('password_confirmation')}}</span>
                                        @endif
                                    </div>
                                </div>
                          @endif
                          <div class="{{$errors->has('contact')? 'has-error' : ''}} form-group">
                                <label for="contact" class="control-label col-md-3 col-sm-3 col-xs-12">Contact No</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" name="contact" value="{{(isset($data->contact)) ? $data->contact: old('contact')}}" class="form-control col-md-7 col-xs-12">
                                    @if($errors->has('contact'))
                                        <span class="help-block">{{$errors->first('contact')}}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="address" class="control-label col-md-3 col-sm-3 col-xs-12">Address</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" name="address" value="{{(isset($data->address)) ? $data->address:old('address')}}" class="form-control col-md-7 col-xs-12">
                                </div>
                            </div>
                            @if (Auth::user()->level == 'supervisor')
                            <div class="form-group">
                                <label for="level" class="control-label col-md-3 col-sm-3 col-xs-12">Level</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select name="level" class="form-control">
                                        <option value="super_admin" {{(isset($data->level) && $data->level == 'super_admin')? 'selected': '' }}>Super Admin</option>
                                        <option value="supervisor" {{(isset($data->level) && $data->level == 'supervisor')? 'selected': '' }}>Supervisor</option>
                                        <option value="author" {{(isset($data->level) && $data->level == 'author')? 'selected': '' }}>Author</option>
                                    </select>
                                </div>
                            </div>
                            @endif
                            <div class="form-group">
                                <label for="status" class="control-label col-md-3 col-sm-3 col-xs-12">Status</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select name="status" class="form-control">
                                        <option value="1" {{(isset($data->status) && $data->status == 'Y')? 'selected': '' }}>Active</option>
                                        <option value="0" {{(isset($data->status) && $data->status == 'N')? 'selected': '' }}>Inactive</option>
                                    </select>
                                </div>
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
