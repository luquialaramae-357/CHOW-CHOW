<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>
        @font-face {
            font-family: QuickBold;
            src: url('{{ asset("fonts/Quicksand-Bold.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

      html, body {
            height: 100%;
            margin: 0;
            font-family: QuickBold;
        }

        .split-container {
            display: flex;
            min-height: 100vh;    
            width: 100%;
            overflow: hidden;     
        }

        .left-side {
            flex: 1;
            background: url('{{ asset("customer_css/images/croissant.jpg") }}') center/cover no-repeat;
        }

        .right-side {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: #f8f9fa;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
        }

      
        .form-control.is-invalid { border-color: #dc3545; }
        .invalid-feedback { display: block; }

        .btn-primary,
        .btn-success {
            background-color: #5c2f02; 
            border-color: #5c2f02;
        }
        .btn-primary:hover,
        .btn-success:hover {
            background-color: #5c2f02;
            border-color: #5c2f02;
        }
        
        .link a{
            text-decoration: none;
            color: #965d24;
        }

        .addresstext {
                max-height: 4rem;
        }

        .logo{
            width: 10rem;
            margin: 0px;
        }

        .title {
            color: #5c2f02;
        }

        .position-relative {
        position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            user-select: none;
        }

    </style>
</head>
<body>
    <div class="split-container">
        <div class="left-side"></div>

        <div class="right-side">
            <div class="form-box">
                @yield('content')
            </div>
        </div>
    </div>

    <script>
function togglePassword(id) {
    const field = document.getElementById(id);
    field.type = field.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
