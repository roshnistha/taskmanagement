@extends('dashboard_layout.listtemplate')
@section('content')

    <div class="col-lg-12 grid-margin stretch-card">
	   <div class="card">
            <div class="card-body">
		        <h4 class="card-title">Add A New Document</h4>
		
		        <form action="{{url('/')}}/dashboard/document/add" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Document Title</label>
                                <input class="form-control" type="text" name="doc_name">
                            </div>
                            <div class="form-group">
                                <label>Document Description</label>
                                <textarea class="form-control" type="textarea" name="doc_desc"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Document File Upload</label>
                                <input class="form-control" type="file" name="doc_file">
                            </div>
                            <div class="form-group">
                                <label>Document Image Upload</label>
                                <input class="form-control" type="file" name="doc_img">
                            </div>
                        </div>
                        
                        
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Task Id</label>
                                
                            </div>
                            <div class="form-group">
                                <label>Document Entry By</label>
                                @if(!empty($userlist))
                                    <select class="form-control" name="user_id">
                                        @foreach($userlist as $the_user)
                                        <option value="{{ $the_user->id }}">{{ $the_user->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                            <div class="form-group">
                                <label>Note Status</label>
                                <select class="form-control" name="status">
                                    <option value="N">NO</option>
                                    <option value="Y">YES</option>
                                </select>
                                
                                <br/>
                                <input class="btn-edit" type="submit" value="Add">
                            </div>
                        </div>
                    </div>
                    
                    
                </form>
            </div>		      
        </div>
    </div>

@endsection