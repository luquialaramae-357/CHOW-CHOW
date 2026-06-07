<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Checkout')</title>
    <link rel="stylesheet" href="{{ asset('customer_css/css/style.css') }}">
    <link rel="icon" href="{{ asset('admin_css/Res_img/prods-logo/logochowchow3.png') }}" type="image/x-icon"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #fffaf4; /* same as old card bg */
            font-family: 'Poppins', sans-serif;
        }

        .back-btn {
            background-color: transparent;
            color: #5c2f02;
            border: 1px solid #5c2f02;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: 500;
            transition: 0.3s ease;
        }

        .back-btn:hover {
            background-color: #5c2f02;
            color: #fff;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <div class="container py-3">
        <a href="{{ url()->previous() }}" class="btn back-btn">&larr; Back</a>
    </div>

    <main>
        @yield('content')
    </main>

</body>
</html>
