<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Task Management System</title>

        <!-- Fonts -->
        <link rel="dns-prefetch" href="https://fonts.gstatic.com">
        <link href="http://fonts.googleapis.com/css?family=Open+Sans:200,400,300,600,700,900&amp;subset=all" rel="stylesheet" type="text/css" />  
                
        <!-- Styles -->
        <link rel="stylesheet" href="{{ url('/') }}/resources/assets/dashboard/assets/css/bootstrap.css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css"> 
        <link rel="stylesheet" href="{{ url('/') }}/resources/assets/dashboard/assets/css/suman.css">
    </head>



    <body>

        <div class="bg-login">
            <img class=" bg-login-img img-fluid" src="{{ url('/') }}/resources/assets/dashboard/assets/images/4.jpg">
            <main class="py-4">
                @yield('content')
            </main>
        </div>
        <!-- Scripts -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
        <script src="{{ url('/') }}/resources/assets/dashboard/assets/js/bootstrap.js"></script>
        <script src="{{ url('/') }}/resources/assets/dashboard/assets/js/suman.js"></script>
    </body>
</html>