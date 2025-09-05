

    </head>
	
	<body>
            
        <div class="top-bar">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <h1><a class="navbar-brand" href="{{ url('/') }}">Task Management System</a>
                        </h1>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <ul class="navbar-nav ml-auto custom">
                            <!-- Authentication Links -->
                            @guest
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @else
                                <li class="nav-item dropdown">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        {{ Auth::user()->name }} <span class="caret"></span>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                           onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>                
            </div>
        </div><!-- top-bar -->



        
		
        <div class="top-header">
            <div class="container-fluid">

                <nav class="navbar navbar-expand-lg navbar-light bg-lights" data-hover="dropdown" data-animations="fadeInDown fadeInRight fadeInUp fadeInLeft">

                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav mr-auto">
                            <li class="nav-item active">
                                <a class="nav-link" href="{{url('/')}}/dashboard">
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
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/department/add"><i class="fa fa-codepen"></i> Create Department</a>
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> All Users</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/department"><i class="fa fa-codepen"></i> All Departments</a>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-check-square-o"></i>
                                    Task Management
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Task Type</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/task/add"><i class="fa fa-codepen"></i> Create Task</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/department"><i class="fa fa-codepen"></i> Task Report</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/department/calendar"><i class="fa fa-codepen"></i> Task Calendar</a>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-pencil-square-o"></i>
                                    Note Management
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Note Type</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/notes/add"><i class="fa fa-codepen"></i> Create Note</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/notes"><i class="fa fa-codepen"></i> Note Report</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/notes"><i class="fa fa-codepen"></i> All Notes</a>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-folder-open"></i>
                                    Document Management
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#"><i class="fa fa-codepen"></i> Document Type</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/document/add"><i class="fa fa-codepen"></i> Create Document</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/document"><i class="fa fa-codepen"></i> Document Report</a>
                                    <a class="dropdown-item" href="{{url('/')}}/dashboard/document"><i class="fa fa-codepen"></i> All Documents</a>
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
        </div><!-- top-header -->




    <?php /*

        <div class="search-bar"> 
            <div class="container-fluid">
                <div class="col-lg-12">
                    <div class="search-form">
                        <input type="text" class="form-control" placeholder="search" aria-label="search" aria-describedby="search">
                    </div>
                </div>
            </div>
        </div><!-- search-bar -->

    */ ?>