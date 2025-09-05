@extends('dashboard_layout.listtemplate')
@section('content')

    <div class="col-lg-12 grid-margin stretch-card">
	   <div class="card">
            <div class="card-body">
		        <h4 class="card-title">Edit A Note</h4>
		
		        <form action="{{url('/')}}/dashboard/notes/edit" method="post">
                    @csrf
                    <input type='hidden' name='id' value="{{ $data->id }}" />
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Note Title</label>
                                <input class="form-control" type="text" name="note_title" value="{{ $data->note_title }}">
                            </div>                            
                            <div class="form-group">
                                <label>Note Description</label>
                                <textarea class="form-control" type="textarea" name="note_desc">{{ $data->note_desc }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>File Upload</label>
                                <input class="form-control" type="file" name="note_file" value="{{ $data->note_file }}">
                            </div>
                            <div class="form-group">
                                <label>Image Upload</label>
                                <input class="form-control" type="file" name="note_img" value="{{ $data->note_img }}">
                            </div>
                        </div>
                        
                        
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Department</label>
                                
                            </div>
                            <div class="form-group">
                                <label>Note Entry By</label>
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
                                    <option value="N" {{ ($data->status == 'N')?'selected':'' }}>NO</option>
                                    <option value="Y" {{ ($data->status == 'Y')?'selected':'' }}>YES</option>
                                </select>
                                <br/>
                                <input class="btn-edit" type="submit" value="Edit">
                            </div>
                        </div>
                    </div>                  
                    
                </form>		
                
            </div>      
        </div>
    </div>

@endsection