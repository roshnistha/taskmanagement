<div class="col-md-3 left_col">
    <div class="left_col scroll-view">
        <div class="navbar nav_title" style="border: 0;">
            <a href="{{ asset(route('dashboard')) }}" class="site_title"><i class="fa fa-paw"></i> <span>Task Managment!</span></a>
        </div>
        <div class="clearfix"></div>
        <div class="profile clearfix">
            <div class="profile_pic">
                <img src="{{ asset('/public/images/user.png') }}" alt="..." class="img-circle profile_img">
            </div>
            <div class="profile_info">
                <span>Welcome,</span>
                <h2>{{Auth::user()->name}}</h2>
            </div>
            <div class="clearfix"></div>
        </div><br />

        <!-- sidebar menu -->
        <?php
        $menu = App\UserTaskTypes::getSidebarMenuForUser(Auth::user()->id);
        $user_level = App\User::getUserLevel(Auth::user()->level);
        ?>
        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
                <h3>General</h3>
                <ul class="nav side-menu">
                     @if($user_level->level == 'supervisor')
                    <li><a  href=""><i class="fa fa-user"></i> User </a></li>
                    <li><a  href=""><i class="fa fa-user"></i> Task Type </a></li>
                     @endif

                    <li><a><i class="fa fa-home"></i> Task <span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" style="display: block;">
                            @foreach($menu as $d)
                                <li><a href="">{{$d->title}}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li><a  href=""><i class="fa fa-user"></i> Task Calendar </a></li>

                    {{-- <li><a  href="{{route('list')}}"><i class="fa fa-user"></i> User Tasks <span class="fa fa-chevron-down"></span></a></li> --}}
                </ul>
                <h3>Calendar</h3>
                <ul class="nav side-menu">
                    <div class="x_content">
                        <div id='cal'></div>
                    </div>
                </ul>
            </div>
        </div>
        <!-- /sidebar menu -->
        <!-- /menu footer buttons -->
        <div class="sidebar-footer hidden-small">
            <a data-toggle="tooltip" data-placement="top" title="Settings">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
            </a>
            <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
            </a>
            <a data-toggle="tooltip" data-placement="top" title="Lock">
                <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
            </a>
            <a data-toggle="tooltip" data-placement="top" title="Logout" href="">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
            </a>
        </div>
        <!-- /menu footer buttons -->
    </div>
</div>

