@extends('system.layout')
@section('main-content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Draft List</h3>
            </div>

            @include('system.notifications')
        </div>
        <div class="clearfix"></div>
        <table id="user-list-table" class="table table-striped table-bordered table-responsive" style="width:100%">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Suggestion</th>
                    <th>Image</th>
                    <th>Draft Assigned By</th>
                    <th>Draft Created On</th>
                    <th>Draft last Saved</th>
                    <th>Draft Submitted Status</th>
                    <th>Review Assigned To</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach($datas as $data)
                    <tr>
                        <td>{{$data->title}}</td>
                        <td>{!! Str_limit($data->suggestion, 15) !!}</td>
                        <td>
                            @if($data->image)
                                <img src="{{asset('uploads/'.$data->image)}}" width="80px">
                            @endif
                        </td>
                        <?php $user = \App\User::findorFail($data->user_id);?>
                        <td>{{$user->name}}</td>
                        <td>{{$data->created_at->format('Y-m-d')}}</td>
                        <td>{{$data->updated_at->format('Y-m-d')}}</td>
                        <td>{{ ($data->draft_submitted_date) != null ? 'Submitted' : 'Not
                        Submitted'}}</td>
                        @isset($data->review_assigned_to)<?php $userreview = \App\User::findorFail($data->review_assigned_to);?>@endisset
                        <td>{{ ($data->review_assigned_to) != null ? $userreview->name : 'Not Assigned'}}</td>
                        @if($data->suggestion_created_on !='')
                            <td><button style="color: white;" class="btn btn-info btn-sm">Forwarded</button></td>
                        @else
                            <td><a href="{{ route('createdraft', $data->task_id) }}" style="color: white;" class="btn
                            btn-success btn-sm">Draft</a></td>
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
