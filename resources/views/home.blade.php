@include('dashboard_layout.inc.header')
@extends('layouts.app')
@section('content')    

    
    <div class="dashboard_layout">
        <div class="container-fluid">                        

            <div class="col-lg-12">
                <h1>Welcome to Task Management Dashboard</h1>
            </div><!-- col-lg-12 -->



            <div class="col-lg-12">
                <div class="task-columns">
                    <div class="row">
                        
                        <div class="col-lg-3 col-sm-12">
                            <div class="task-box1">
                                <i class="fa fa-dropbox"></i>
                                <h4>To Do</h4>
                                <p>- 20 -</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-12">
                            <div class="task-box2">
                                <i class="fa fa-gears"></i>
                                <h4>On Going</h4>
                                <p>- 22 -</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-12">
                            <div class="task-box3">
                                <i class="fa fa-flask"></i>
                                <h4>Testing</h4>
                                <p>- 50 -</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-12">
                            <div class="task-box4">
                                <i class="fa fa-diamond"></i>
                                <h4>Completed</h4>
                                <p>- 10 -</p>
                            </div>
                        </div>

                    </div>
                </div><!-- task-columns -->
            </div><!-- col-lg-12 -->




            <div class="col-lg-12">
                <div class="quick-nav">
                    <a href="#"><i class="fa fa-hand-o-right"></i> Add New Task</a>
                    <a href="#"><i class="fa fa-hand-o-right"></i> Add New Note</a>
                    <a href="#"><i class="fa fa-hand-o-right"></i> Add New Document</a>
                </div><!-- quick-nav -->
            </div><!-- col-lg-12 -->




            <div class="col-lg-12">
                <div class="calendar home_calendar">

                    <div class="col leftCol">
                        <div class="content">
                            <h1 class="date"><i class="fa fa-cubes"></i> Task Listings</h1>
                            <div class="notes">
                                <ul class="noteList">
                                    <li>
                                        <a href="#">
                                            <h5>Task Title1 2020 here for demo</h5>
                                            <p>Assigned To : User1, User2, User3</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <h5>Task Title2 2020 here for demo</h5>
                                            <p>Assigned To : User1, User2, User3</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <h5>Task Title3 2020 here for demo</h5>
                                            <p>Assigned To : User1, User2, User3</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <h5>Task Title4 2020 here for demo</h5>
                                            <p>Assigned To : User1, User2, User3</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <h5>Task Title5 2020 here for demo</h5>
                                            <p>Assigned To : User1, User2, User3</p>
                                        </a>
                                    </li>
                                </ul>
                            </div><!-- notes -->
                        </div><!-- content -->
                    </div><!-- leftCol -->

                    <div class="col rightCol">
                        <div class="content">
                            <h2 class="year">2019</h2>
                            <ul class="months">
                                <li><a href="#" title="Jan" data-value="1">Jan</a></li>
                                <li><a href="#" title="Feb" data-value="2">Feb</a></li>
                                <li><a href="#" title="Mar" data-value="3">Mar</a></li>
                                <li><a href="#" title="Apr" data-value="4">Apr</a></li>
                                <li><a href="#" title="May" data-value="5">May</a></li>
                                <li><a href="#" title="Jun" data-value="6">Jun</a></li>
                                <li><a href="#" title="Jul" data-value="7">Jul</a></li>
                                <li><a href="#" title="Aug" data-value="8">Aug</a></li>
                                <li><a href="#" title="Sep" data-value="9" class="selected">Sep</a></li>
                                <li><a href="#" title="Oct" data-value="10">Oct</a></li>
                                <li><a href="#" title="Nov" data-value="11">Nov</a></li>
                                <li><a href="#" title="Dec" data-value="12">Dec</a></li>
                            </ul>
                            <div class="clearfix"></div>
                            <ul class="weekday">
                                <li><a href="#" title="Mon" data-value="1">Mon</a></li>
                                <li><a href="#" title="Tue" data-value="2">Tue</a></li>
                                <li><a href="#" title="Wed" data-value="3">Wed</a></li>
                                <li><a href="#" title="Thu" data-value="4">Thu</a></li>
                                <li><a href="#" title="Fri" data-value="5">Fri</a></li>
                                <li><a href="#" title="Say" data-value="6">Sat</a></li>
                                <li><a href="#" title="Sun" data-value="7">Sun</a></li>
                            </ul>
                            <div class="clearfix"></div>
                            <ul class="days">
                                <script>
                                    for( var _i = 1; _i <= 31; _i += 1 ){
                                        var _addClass = '';
                                        if( _i === 12 ){ _addClass = ' class="selected"'; }
                                        
                                        switch( _i ){
                                            case 8:
                                            case 10:
                                            case 27:
                                                _addClass = ' class="event"';
                                            break;
                                        }

                                        document.write( '<li><a href="#" title="'+_i+'" data-value="'+_i+'"'+_addClass+'>'+_i+'</a></li>' );
                                    }
                                </script>
                            </ul>
                            <div class="clearfix"></div>
                        </div><!-- content -->
                    </div><!-- rightCol -->

                    <div class="clearfix"></div>
                </div><!-- calendar -->
            </div><!-- col-lg-12 -->



        </div><!-- container-fluid -->
    </div><!-- dashboard_layout -->

@include('dashboard_layout.inc.footer')
@endsection