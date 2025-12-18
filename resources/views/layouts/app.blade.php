<!DOCTYPE html>
<html>
<head>
    <title>Intricare Assessment</title> 
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}"> 
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"> 
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.dataTables.min.css') }}">  
    <link rel="stylesheet" href="{{ asset('assets/css/dropzone.css') }}">    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">   
</head>
<body class="bg_light">  
    @include('layouts.header')
    @yield('content')   
    @include('layouts.footer')
    @stack('js')
</body>
</html>