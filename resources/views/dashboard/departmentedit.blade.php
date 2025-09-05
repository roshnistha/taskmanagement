@extends('dashboard_layout.listtemplate')
@section('content')

    <div class="col-lg-12 grid-margin stretch-card">
	   <div class="card">
            <div class="card-body">
		        <h4 class="card-title">Edit A Department</h4>
		
		        <form action="{{url('/')}}/dashboard/department/edit" method="post">
                    @csrf
                    <input type='hidden' name='id' value="{{ $data->id }}" />
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Department Title</label>
                                <input class="form-control" type="text" name="dept_name" value="{{ $data->dept_name }}">
                            </div>                            
                            <div class="form-group">
                                <label>Department Description</label>
                                <textarea class="form-control" type="textarea" name="dept_desc">{{ $data->dept_desc }}</textarea>
                            </div>
                        </div>
                        
                        
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Entry By</label>
                                @if(!empty($userlist))
                                    <select class="form-control" name="user_id">
                                        @foreach($userlist as $the_user)
                                        <option value="{{ $the_user->id }}">{{ $the_user->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                            <div class="form-group">
                                <label>Department Status</label>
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