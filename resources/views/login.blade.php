<!DOCTYPE html>
<html>
<head>
    <title>Intricare Assessment</title> 
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}"> 
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"> 
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.dataTables.min.css') }}">  
    <link rel="stylesheet" href="{{ asset('assets/css/dropzone.css') }}">   
</head>
<body>  
    <form class="login" method="POST" action="{{route('user-login')}}">
        @csrf
        <h2>Welcome, User!</h2>
        <p>Please log in</p>
        <input type="text" name="email" placeholder="Email" /> 
        <input type="password"  name="password" placeholder="Password" />
        @error('email')
            <span class="text-red-500">{{ $message }}</span>
        @enderror
        <input type="submit" value="Log In" />
        <p><b>Hint</b> : email - admin@gmail.com <br> password - 123456 </p>
        <div class="links">
            <a href="#">Forgot password</a>
            <a href="#">Register</a>
        </div>
    </form> 
</body>
</html>