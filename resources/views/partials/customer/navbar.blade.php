<nav class="navbar navbar-expand-lg navbar-dark custom-navbar shadow-sm py-3 px-5">
    <a class="nav-logo" href="{{ route('customer.home') }}">
        <img src="{{ asset('admin_css/Res_img/prods-logo/logochow.png') }}" alt="homepage" class="header-logo"/>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('customer.home') ? 'active fw-bold' : '' }}" href="{{ route('customer.home') }}">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('customer.categories.*') ? 'active fw-bold' : '' }}" href="{{ route('customer.categories.index') }}">Menu</a>
            </li>

            <!-- Cart -->
            <li class="nav-item position-relative">
                <a class="nav-link cart-toggle" href="javascript:void(0);">
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="currentColor" width="25px" height="25px"><path d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z"/></svg>
                    <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        0
                    </span>
                </a>
            </li>

            @if(Auth::guard('customer')->check())
                <!-- My Account -->
                <li class="nav-item">
                    <a href="{{ route('customer.home.profile') }}" class="btn btn-lg btn-warning me-2">My Account</a>
                </li>
                <!-- Logout -->
                <li class="nav-item">
                    <form action="{{ route('customer.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" style="background-color:transparent; border:none; width:25px; height:25px;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="#ffffff"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M569 337C578.4 327.6 578.4 312.4 569 303.1L425 159C418.1 152.1 407.8 150.1 398.8 153.8C389.8 157.5 384 166.3 384 176L384 256L272 256C245.5 256 224 277.5 224 304L224 336C224 362.5 245.5 384 272 384L384 384L384 464C384 473.7 389.8 482.5 398.8 486.2C407.8 489.9 418.1 487.9 425 481L569 337zM224 160C241.7 160 256 145.7 256 128C256 110.3 241.7 96 224 96L160 96C107 96 64 139 64 192L64 448C64 501 107 544 160 544L224 544C241.7 544 256 529.7 256 512C256 494.3 241.7 480 224 480L160 480C142.3 480 128 465.7 128 448L128 192C128 174.3 142.3 160 160 160L224 160z"/></svg></button>
                    </form>
                </li>
            @else
                <!-- Login / Signup -->
                <li class="nav-item">
                    <a href="{{ route('customer.home.login') }}" class="btn btn-lg btn-warning">Login/Signup</a>
                </li>
            @endif
        </ul>
    </div>
</nav>
