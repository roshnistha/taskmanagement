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

    <link rel="stylesheet" href="{{ url('/') }}/resources/assets/dashboard/assets/css/bootstrap.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">

    <!-- Styles -->
    <link href="{{ url('/') }}/public/css/app.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('/') }}/resources/assets/dashboard/assets/css/suman.css">
    <link href="{{url('/')}}/public/css/fullcalendar.min.css" rel="stylesheet">
    <link href="{{url('/')}}/public/css/fullcalendar.print.css" rel="stylesheet" media="print">
