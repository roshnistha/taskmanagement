@extends('system.layout')
@section('main-content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Review List</h3>
            </div>
            @include('system.notifications')
        </div>
        <div class="add-news">
              <a href="{{ route('export') }}" style="color: white;" class="btn btn-success btn-sm pull-right">Export Excel</a>
            </div>
        <div class="clearfix"></div>
        <table id="user-list-table" class="table table-striped table-bordered table-responsive" style="width:100%">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Review Assigned By</th>
                    <th>Content Review</th>
                    <th>Image Review</th>
                    <th>Review Submission Date</th>
                    <th>Action</th>
                    
                </tr>
            </thead>
            <tbody>
                @foreach($review_data as $data)
                    <tr>
                        <td>{{$data->title}}</td>
                        <td>{{$data->name}}</td>
                        <td>{!! Str_limit($data->content_review, 10) !!}</td>
                        <td>
                            @if($data->image_review)
                                <img src="{{ asset('uploads/' .$data->image_review) }}" width="80px">
                            @endif
                        </td>
                        <td>{{$data->review_submitted_date}}</td>
                        @if($data->review_submitted_date !=null)
                            <td><button style="color: white;" class="btn btn-info btn-sm">Published</button></td>
                        @else
                            <td><a href="{{ route('createreview', $data->id) }}" style="color: white;" class="btn btn-success btn-sm">Create New Review</a></td>
                        @endif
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
    jQuery('#user-list-table').DataTable({
    })
  })
</script>
@endsection