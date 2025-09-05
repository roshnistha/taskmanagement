@extends('dashboard_layout.listtemplate')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <div class="row">
                    <div class="col-lg-6"><h4 class="card-title"><i class="fa fa-cubes"></i> All User Types</h4></div>

                    <div class="col-lg-6">
                        <p class="card-description text-right">
                            <a href="{{ url('/') }}/dashboard/usertype/add"><i class="fa fa-edit"></i> Add New User Type</a>
                        </p>
                    </div>
                </div>
                <table class="table table-striped table-bordered dataTable" id="table-1">
                    <thead>
                    <tr>
                        <th>User Type Name</th>
                        <th>User Type Slug</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>

                    @foreach($data as $row)
                        <tr>
                            <td>{{$row->user_types_name}}</td>
                            <td>{{$row->user_types_slug}}</td>
                            @if (($row->status)=="Y")
                                <td><span class="label label-outline-success">Published</span></td>
                            @else
                                <td><span class="label label-outline-danger">UnPublished</span></td>
                            @endif
                            <td>
                                <a class="btn btn-info" href="{{url('/')}}/dashboard/usertype/policy/{{$row->id}}">Apply Policy</a>
                                <a class="btn btn-primary" href="{{url('/')}}/dashboard/usertype/edit/{{$row->id}}">Edit</a>
                                <a class="btn btn-danger" href="{{url('/')}}/dashboard/usertype/remove/{{$row->id}}">Remove</a>
                            </td>
                        </tr>
                    @endforeach


                    </tbody>
                    <tfoot>
                    <tr>
                        <th>User Type Name</th>
                        <th>User Type Slug</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
