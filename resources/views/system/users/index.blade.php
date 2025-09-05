@extends('dashboard_layout.listtemplate')
@section('content')

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">

            <div class="row">
                <div class="col-lg-6"><h4 class="card-title"><i class="fa fa-cubes"></i> All Documents</h4></div>

                <div class="col-lg-6">
                    <p class="card-description text-right">
                        <a href="{{ url('/') }}/dashboard/document/add"><i class="fa fa-edit"></i> Add New Document</a>
                    </p>
                </div>
                @include('system.notifications')
            </div>

            <div class="clearfix"></div>

            <div class="row">
                <div class="table-responsive">
                    <table id="user-list-table" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Level</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $data)
                            <tr>
                                <td>{{$data->id}}</td>
                                <td>{{$data->name}}</td>
                                <td>{{$data->email}}</td>
                                <td>{{(ucfirst(str_replace('_', " ", $data->level)))}}</td>


                                <td><span class="btn btn-success{{$data->status ==1 ? 'btn btn-success' : 'btn btn-warning'}}">{{$data->status == 'Y' ? 'Active' : 'Inactive'}}</span></td>
                                <td>
                                    <a class="btn btn-success" href="{{ route('edituser', $data->id) }}"><i class="fa fa-edit">Edit</i></a>
                                    <a class="btn btn-success" href="{{ route('listusertask', $data->id) }}"><i class="fa fa-edit">Assign</i></a>
                                    <a class="btn btn-danger" href="{{route('deleteuser', $data->id)}}"><i class="fa fa-trash" onclick="return confirm('Are you Sure You Want to delete')"></i>Delete</a></td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
