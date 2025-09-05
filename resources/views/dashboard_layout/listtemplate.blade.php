@include('dashboard_layout.inc.head')

<link href="{{url('/')}}/resources/assets/dashboard/assets/css/dataTables.bootstrap.min.css" rel="stylesheet">

@include('dashboard_layout.inc.header')
<div id="app" class="app-bg">
            <main class="py-4">
                <div class="dashboard_layout">
                    <div class="container-fluid">
                        @yield('content')
                    </div>
                </div>
            </main>
            <!-- content-wrapper ends -->
        </div>
        <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
@include('dashboard_layout.inc.footer')
<script src="{{url('/')}}/resources/assets/dashboard/assets/js/jquery.dataTables.min.js"></script>

<script type="text/javascript">
    jQuery(document).ready(function(){
        jQuery('#user-list-table').DataTable({
        })
    })
</script>

</body>
</html>