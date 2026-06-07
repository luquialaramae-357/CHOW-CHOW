<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <link rel="icon" href="{{ asset('admin_css/Res_img/prods-logo/logochowchow3.png') }}" type="image/x-icon"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:400,700">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="{{ asset('admin_css/css/login.css') }}">
  <link rel="stylesheet" href="{{ asset('admin_css/css/for-fonts.css') }}">


</head>
<body>
  
<div class="container">
  <div class="info">
    <h1>Admin Panel</h1>
  </div>
</div>

<div class="form">
  <div class="thumbnail"><img src="{{ asset('admin_css/images/manager.png') }}"/></div>

  {{-- Error / Success Messages --}}
  @if(session('error'))
      <span style="color:red;">{{ session('error') }}</span>
  @endif
  @if(session('success'))
      <span style="color:green;">{{ session('success') }}</span>
  @endif

  {{-- Login Form --}}
  <form class="login-form" action="{{ route('admin.login.submit') }}" method="POST">
    @csrf
    <input type="text" placeholder="Username" name="username" required>
    <input type="password" placeholder="Password" name="password" required>
    <input type="submit" name="submit" value="Login">
  </form>
</div>

<script src="http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="{{ asset('js/index.js') }}"></script>

</body>
</html>
 
