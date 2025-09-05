@extends('dashboard_layout.listtemplate')
@section('content')

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add A New Note</h4>

                <form action="{{url('/')}}/dashboard/usertype/{{$route}}" method="post">
                @csrf
                    <input type="hidden" name="formdata[id]" value="{{$data->id}}" class="form-control" />
                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="form-control-1">User Type Name</label>
                        <div class="col-sm-8">
                            <input id="form-control-cname" class="form-control" type="text" placeholder="User Type Name"
                                   name="formdata[user_type_name]" value="{{$data->user_types_name}}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="form-control-1">Slug</label>
                        <div class="col-sm-8">
                            <input id="form-control-slug" class="form-control" type="text" placeholder="User Type Slug"
                                   name="formdata[user_type_slug]" value="{{$data->user_types_slug}}" readonly="readonly">
                        </div>
                    </div>
                    <div class="form-group m-b-20">
                        <label class="col-sm-3 control-label">Status</label>
                        <div class="col-sm-9">
                            <div class="btn-group" data-toggle="buttons">
                                <label class="btn btn-outline-primary {{ ($data->status == 'Y')?'active':''}}">
                                    <input name="formdata[status]" id="buttonRadios1" autocomplete="off"
                                           type="radio" value="Y" {{ ($data->status == 'Y')
                                               ?'checked="checked"':''}}> Published
                                </label>
                                <label class="btn btn-outline-primary {{
                                                    ($data->status == 'N' || $data->status == '')
                                                    ?'active':''}}">
                                    <input name="formdata[status]" id="buttonRadios2" autocomplete="off"
                                           type="radio" value="N" {{
                                                    ($data->status == 'N' || $data->status == '')
                                                    ?'checked="checked"':''}} > Unpublished
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-3 col-md-offset-3 col-md-4">
                            <button type="submit" class="btn btn-success">Save Changess</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endsection
