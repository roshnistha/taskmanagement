	<script src="{{url('/')}}/public/js/jquery.min.js"></script>
	<script src="{{url('/')}}/public/js/bootstrap.min.js"></script>
	<script src="{{url('/')}}/public/js/fastclick.js"></script>
	<script src="{{url('/')}}/public/js/nprogress.js"></script>
	<script src="{{url('/')}}/public/js/jquery.dataTables.min.js"></script>
	<script src="{{url('/')}}/public/js/moment.min.js"></script>
    <script src="{{url('/')}}/public/js/fullcalendar.min.js"></script>
    <script src="{{url('/')}}/public/js/bootstrap-wysiwyg.min.js"></script>
    <script src="{{url('/')}}/public/js/jquery.hotkeys.js"></script>
    <script src="{{url('/')}}/public/js/prettify.js"></script>
	<script src="{{url('/')}}/public/js/custom.min.js"></script>
    <script>
        $('#cal').fullCalendar({
            events: []
        });
    </script>
    <script type="text/javascript" src="{{url('/')}}/public/tinymce/tinymce.min.js"></script>
	@yield('reply-script');
	@yield('datatable-script');
	@yield('tinymce-script');
    @yield('extra-script');
  </body>
</html>
