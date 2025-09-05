        <footer class="footer">
            <div class="container-fluid">
                <div class="copyrights">
                    <span class="d-block text-center text-sm-left d-sm-inline-block">Copyright © 2019 . All rights reserved.</span>
                </div>
            </div>
        </footer>   <!-- footer -->

        <!-- Scripts -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
{{--        <script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>--}}
        <script src="{{ url('/') }}/resources/assets/dashboard/assets/js/bootstrap.js"></script>
        <script src="{{ url('/') }}/resources/assets/dashboard/assets/js/popper.min.js"></script>
        <script src="{{ url('/') }}/resources/assets/dashboard/assets/js/suman.js"></script>
        <script src="{{url('/')}}/public/js/moment.min.js"></script>
        <script src="{{url('/')}}/public/js/fullcalendar.min.js"></script>
        <script type="text/javascript">
            $("#form-control-cname").keyup(function () {
                var str = $(this).val();
                var trims = $.trim(str)
                var slug = trims.replace(/[^a-z0-9]/gi, '').replace(/-+/g, '').replace(/^-|-$/g, '')
                $("#form-control-slug").val(slug.toLowerCase())
            })
        </script>
        <script>
            var contentstring = [];
            $(document).ready(function () {
                function getValues() {
                    var events_arr = new Array();
                    $('.task_id').each(function () {
                        var this_index = $('.task_id').index($(this));
                        var this_start_date = $('.task_start_date:eq(' + this_index + ')').attr("value");
                        var this_title = $('.task_title:eq(' + this_index + ')').attr("value");
                        var this_end_date = $('.task_end_date:eq(' + this_index + ')').attr("value");
                        // var this_url = $('.task_url:eq(' + this_index + ')').attr("value");
                        var this_obj = {
                            title: this_title, start: this_start_date, end: this_end_date,
                            allDay: true
                        };
                        events_arr.push(this_obj);
                    });
                    return events_arr;
                }
                $('#calendar').fullCalendar({
                    events: getValues(),
                    dayClick: function (date, jsEvent, view) {
                        // $('#CalenderModalNew').modal('show');
                    }
                });
                // $('.fc-day-top').on('click', function(){
                //     console.log($(this).text());
                // });
            });
        </script>
