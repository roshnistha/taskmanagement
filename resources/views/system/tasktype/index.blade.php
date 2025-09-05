@extends('system.layout')
@section('main-content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Task Type List</h3>
            </div>
            <div class="add-banner">
                <a href="{{ route('addtasktype') }}" style="color: white;" class="btn btn-success btn-sm">Create New Task Type</a>
            </div>
            @include('system.notifications')
        </div>
        <div class="clearfix"></div>
        <table id="task-list-table" class="table table-striped table-bordered table-responsive" style="width:100%">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Title</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $d)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$d->title}}</td>
                    <td><a class="btn btn-success" href="{{ route('edittasktype', $d->id) }}"><i class="fa fa-edit"></i></a>
                        <a class="btn btn-danger" href="{{ route('deletetasktype', $d->id) }}"><i class="fa fa-trash" onclick="return confirm('Are you Sure You Want to delete')"></i></a></td>
                </tr>
                @endforeach
               
            </tbody>
        </table>
    </div>
</div>
@endsection
@section('datatable-script')
<script type="text/javascript">
  jQuery(document).ready(function(){
    jQuery('#task-list-table').DataTable({
    })
  })
</script>
@endsection