<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Task Management</title>
        
        <!-- Fonts -->
        <link rel="dns-prefetch" href="https://fonts.gstatic.com">
        <link href="http://fonts.googleapis.com/css?family=Open+Sans:200,400,300,600,700,900&amp;subset=all" rel="stylesheet" type="text/css" />
        
        <link rel="stylesheet" href="{{ url('/') }}/resources/assets/dashboard/assets/css/bootstrap.css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">   
                
        <!-- Styles -->
        <link rel="stylesheet" href="{{ url('/') }}/resources/assets/dashboard/assets/css/suman.css">

    </head>
	
	<body>
            
        <div class="top-bar">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-9 col-md-9 col-sm-12">
                        <h1><a class="navbar-brand" href="#">Task Management</a></h1>
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-12 ">
                        <nav class="navbar navbar-expand-lg navbar-light bg-light">
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav mr-auto">
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          Welcome User
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                          <a class="dropdown-item" href="#">User Profile</a>
                                          <a class="dropdown-item" href="#">Logout</a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>

                </div>                
            </div>
        </div>



	
        <div class="top-header">
            <div class="container-fluid">

                <nav class="navbar navbar-expand-lg navbar-light bg-lights" data-hover="dropdown" data-animations="fadeInDown fadeInRight fadeInUp fadeInLeft">

                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav mr-auto">
                            <li class="nav-item active">
                                <a class="nav-link" href="index.html">
                                    <i class="fa fa-dashboard"></i>
                                    Dashboard 
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-users"></i>
                                    User Management
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> User Type</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Create User</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Departments</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> All Users</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> All Departments</a>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-check-square-o"></i>
                                    Task Management
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Task Type</a>
                                    <a class="dropdown-item" href="add.html"><i class="fa fa-codepen"></i> Create Task</a>
                                    <a class="dropdown-item" href="listing.html"><i class="fa fa-codepen"></i> Task Report</a>
                                    <a class="dropdown-item" href="calendar.html"><i class="fa fa-codepen"></i> Task Calendar</a>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-pencil-square-o"></i>
                                    Note Management
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Note Type</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Create Note</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Note Report</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> All Notes</a>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-folder-open"></i>
                                    Document Management
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Document Type</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Create Document</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Document Report</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> All Documents</a>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-cogs"></i>
                                    Settings
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Company Settings</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> User Settings</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Task Settings</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Note Settings</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Document Settings</a>
                                </div>
                            </li>
                                                            
                        </ul>
                    </div>
                </nav>
            </div>
        </div>





        <!-- <div class="search-bar"> 
            <div class="container-fluid">
                <div class="col-lg-12">
                    <div class="search-form">
                        <input type="text" class="form-control" placeholder="search" aria-label="search" aria-describedby="search">
                    </div>
                </div>
            </div>
        </div> -->




        <div id="app" class="app-bg">
            <main class="py-4">
                    

                <div class="dashboard_layout">
                    <div class="container-fluid">                        

                        <div class="col-lg-12">
                            <h1>Welcome to Task Management Dashboard</h1>
                        </div>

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
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="quick-nav">
                                <a href="#"><i class="fa fa-hand-o-right"></i> Add New Task</a>
                                <a href="#"><i class="fa fa-hand-o-right"></i> Add New Note</a>
                                <a href="#"><i class="fa fa-hand-o-right"></i> Add New Document</a>
                            </div>
                        </div>


                        <div class="col-lg-12">
                            <div class="calendar">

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
                                        </div>
                                    </div>
                                </div>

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
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                            </div>
                        </div>



                    </div>
                </div><!-- dashboard_layout -->

            </main>
        </div>

    
        <footer class="footer">
            <div class="container-fluid">
                <div class="copyrights">
                    <span class="d-block text-center text-sm-left d-sm-inline-block">Copyright © 2019 . All rights reserved.</span>
                </div>
            </div>
        </footer>   

        <!-- Scripts -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
        <script src="{{ url('/') }}/resources/assets/dashboard/assets/js/bootstrap.js"></script>
        <script src="{{ url('/') }}/resources/assets/dashboard/assets/js/suman.js"></script>
    </body>
</html>