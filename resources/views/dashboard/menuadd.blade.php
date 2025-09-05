@extends('dashboard_layout.listtemplate')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add A New Note</h4>

                <form action="{{url('/')}}/dashboard/menu/{{$route}}" method="post">
                    @csrf
                    <input type="hidden" name="formdata[id]" value="{{$data->id}}" class="form-control" />
                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="form-control-1">Menu Name</label>
                        <div class="col-sm-8">
                            <input id="form-control-cname" class="form-control" type="text" placeholder="Name...."
                                   name="formdata[menu_name]" value="{{$data->menu_name}}" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="form-control-1">Menu Slug</label>
                        <div class="col-sm-8">
                            <input id="form-control-slug" class="form-control" type="text" placeholder="Slug...."
                                   value="{{$data->menu_slug}}" name="formdata[menu_slug]" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="form-control-1">Menu Order</label>
                        <div class="col-sm-8">
                            <input id="form-control-1" class="form-control" type="text" placeholder="Menu Order...."
                                   value="{{$data->menu_order}}" name="formdata[menu_order]" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="form-control-1">Menu Parent</label>
                        <div class="col-sm-8">
                            <input id="form-control-1" class="form-control" type="text" placeholder="Parent...."
                                   value="{{$data->menu_parent}}" name="formdata[menu_parent]" >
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
                            <button type="submit" class="btn btn-success">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
