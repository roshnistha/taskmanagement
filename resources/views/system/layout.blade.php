@include('system.header')
<style type="text/css">
    .has-error{
      color: #ff0000;
    }
  </style>
    <body class="nav-md">
        <div class="container body">
            <div class="main_container">
                @include('system.sidebar')

                @include('system.navigation')

                <!-- page content -->
                @yield('main-content')
                <!-- /page content -->

                <!-- footer content -->
                <footer>
                    <div class="pull-right">
                        All right reserved &copy; 2019
                    </div>
                    <div class="clearfix"></div>
                </footer>
                <!-- /footer content -->
            </div>
        </div>
    </body>
    @include('system.footer')

