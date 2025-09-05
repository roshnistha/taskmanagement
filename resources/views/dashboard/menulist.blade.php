@extends('dashboard_layout.listtemplate')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <div class="row">
                    <div class="col-lg-6"><h4 class="card-title"><i class="fa fa-cubes"></i> All Menus</h4></div>

                    <div class="col-lg-6">
                        <p class="card-description text-right">
                            <a href="{{ url('/') }}/dashboard/menu/add"><i class="fa fa-edit"></i> Add New Menu</a>
                        </p>
                    </div>
                </div>
                <table class="table table-striped table-bordered dataTable" id="table-1">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Menu Order</th>
                        <th>Menu Parent</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data as $row)
                        <tr>
                            <td>{{$row->menu_name}}</td>
                            <td>{{$row->menu_slug}}</td>
                            <td>{{$row->menu_order}}</td>
                            <td>{{$row->menu_parent}}</td>
                            @if (($row->status)=="Y")
                                <td><span class="label label-outline-success">Active</span></td>
                            @else
                                <td><span class="label label-outline-danger">In active</span></td>
                            @endif
                            <td><a class="btn btn-primary" href="{{url('/')}}/dashboard/menu/edit/{{$row->id}}">Edit</a>
                                <a class="btn btn-danger col-md-offset-1" href="{{url('/')
                            }}/dashboard/menu/remove/{{$row->id}}">Remove</a>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                    <tfoot>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Menu Order</th>
                        <th>Menu Parent</th>
                        <th>Menu Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
@endsection
