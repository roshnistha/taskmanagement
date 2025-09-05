@include('dashboard_layout.inc.head')
@include('dashboard_layout.inc.header')

<div id="app" class="app-bg">
    <main class="py-4">

        <div class="dashboard_layout">
            <div class="container">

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
                                <div id="calendar"></div>
                                <div class="clearfix"></div>
                                {{--                                <ul class="days">--}}
                                {{--                                    <script>--}}
                                {{--                                        for( var _i = 1; _i <= 31; _i += 1 ){--}}
                                {{--                                            var _addClass = '';--}}
                                {{--                                            if( _i === 12 ){ _addClass = ' class="selected"'; }--}}

                                {{--                                            switch( _i ){--}}
                                {{--                                                case 8:--}}
                                {{--                                                case 10:--}}
                                {{--                                                case 27:--}}
                                {{--                                                    _addClass = ' class="event"';--}}
                                {{--                                                    break;--}}
                                {{--                                            }--}}

                                {{--                                            document.write( '<li><a href="#" title="'+_i+'" data-value="'+_i+'"'+_addClass+'>'+_i+'</a></li>' );--}}
                                {{--                                        }--}}
                                {{--                                    </script>--}}
                                {{--                                </ul>--}}
                                <div class="clearfix"></div>
                            </div>
                        </div>

                        <div class="clearfix"></div>
                    </div>
                </div>


            </div>
        </div><!-- dashboard_layout -->
        <div  id="CalenderModalNew" class="modal fade" tabindex="-1" role="dialog"  aria-labelledby="myModalLabel"
              aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Task List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Modal body text goes here.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@yield('content')

@include('dashboard_layout.inc.footer')

</body>
</html>
