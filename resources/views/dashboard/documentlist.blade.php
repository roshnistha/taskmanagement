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
                </div><!-- .row -->

                <div class="row">
                    <div class="col-lg-4">
                        <div class="post-search-form">
                            <form action="{{ url('/') }}/dashboard/document" method="GET" >
                                <input type="text" name="s" value="" class="form-control" placeholder="All Dates" />                                
                            </form>
                        </div>                            
                    </div><!-- .col-4 -->
                    
                    <div class="col-lg-4">
                        <div class="post-search-form">
                            <form action="{{ url('/') }}/dashboard/document" method="GET" >
                                    <input type="text" name="s" value="" class="form-control" placeholder="All Categories"/>                                
                            </form>
                        </div>                            
                    </div><!-- .col-4 -->
                        
                    <div class="col-lg-4">
                        <div class="post-search-form">
                            <form action="{{ url('/') }}/dashboard/document" method="GET" >
                                    <input type="hidden" name="page" value="" >
                                    <input type="text" name="s" value="" class="form-control" placeholder="search" aria-label="search" aria-describedby="search" />
                                
                            </form>
                        </div>                            
                    </div><!-- .col-4 -->
                </div><!-- .row -->


                    
                    
                <div class="search-bar"> 
                    <div class="col-lg-12">
                        <div class="post-search-form">
                            <form action="{{ url('/') }}/dashboard/document" method="GET" >
                                <div class="col-lg-12">
                                    <input type="hidden" name="page" value="{{(!empty($cur_page))?$cur_page:'' }}" >
                                    <input type="text" name="s" value="{{(!empty($search))?$search:'' }}" class="form-control" placeholder="search" aria-label="search" aria-describedby="search" />
                                </div>
                            </form>
                        </div><!-- .post-search-form -->                            
                    </div>
                </div><!-- .search-bar -->
		
				
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>                                
                                <th>Document Title</th>
                                <th>Document Description</th>
                                <th>Task</th>
                                <th>User</th> 
                                <th>Date</th>                               
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($data)
                                @foreach($data as $the_data)
                                <tr>    
                                    <td>{{ $the_data->id }}</td>                                    
                                    <td>{{ $the_data->doc_name }}</td>
                                    <td>{{ $the_data->doc_desc }}</td>
                                    <td>{{ $the_data->dept_id }}</td>                                    
                                    <td>{{ $the_data->author }}</td>  
                                    <td>{{ $the_data->created_at }}</td>                                      
                                    <td>{{ $the_data->status }}</td>
                                    <td>
                                        <a class="btn-edit" href="{{ url('/') }}/dashboard/document/edit/{{ $the_data->id }}">Edit</a> 
                                        <a class="btn-edit" href="{{ url('/') }}/dashboard/document/edit/{{ $the_data->id }}">View</a>                                            
                                        <a class="btn-delete" href="{{ url('/') }}/dashboard/document/delete/{{ $the_data->id }}" onClick="return confirm('Are you sure you want to delete?');">Delete</a></td>
                                </tr>
                                @endforeach
                            @endif				
                        </tbody>
                    </table>

                    
                    
                    @if ($no_of_page>1)
                        <div class="mypagi">
                            <ul class="pagination">
                                @if($cur_page>1)
                                <li>
                                    <a href="?page={{($cur_page-1)}}{{(!empty($search))?'&s='.str_replace(' ','+',$search):''}}">PRE</a>
                                </li>
                                @endif

                                @for($i=1; $i<=$no_of_page; $i++)
                                <li>
                                    <a href="?page={{$i}}{{(!empty($search))?'&s='.str_replace(' ','+',$search):''}}"  class="{{ ($cur_page==$i)?'active':''}}">{{$i}}</a>
                                </li>
                                @endfor

                                @if($cur_page<$no_of_page)
                                <li>
                                    <a href="?page={{($cur_page+1)}}{{(!empty($search))?'&s='.str_replace(' ','+',$search):''}}">NEXT</a>
                                </li>
                                @endif

                            </ul>
                        </div><!-- .mypagi -->
                    @endif                  
                    
                </div><!-- .table-responsive -->


            </div> <!-- .card-body -->     
        </div><!-- .card -->
    </div><!-- .col-12 -->

@endsection