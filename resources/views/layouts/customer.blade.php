<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHOW-CHOW | @yield('title', 'Home')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('customer_css/css/style.css') }}">
    <link rel="icon" href="{{ asset('admin_css/Res_img/prods-logo/logochowchow3.png') }}" type="image/x-icon"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>

@include('partials.customer.navbar')

<!-- Cart Sidebar -->
<div id="cart-sidebar" class="cart-sidebar">
    <div class="cart-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">My Cart</h5>
        <button id="close-cart" class="btn-danger" style="color:grey; width:25px; height:25px; background-color:transparent; border:none;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.0.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M183.1 137.4C170.6 124.9 150.3 124.9 137.8 137.4C125.3 149.9 125.3 170.2 137.8 182.7L275.2 320L137.9 457.4C125.4 469.9 125.4 490.2 137.9 502.7C150.4 515.2 170.7 515.2 183.2 502.7L320.5 365.3L457.9 502.6C470.4 515.1 490.7 515.1 503.2 502.6C515.7 490.1 515.7 469.8 503.2 457.3L365.8 320L503.1 182.6C515.6 170.1 515.6 149.8 503.1 137.3C490.6 124.8 470.3 124.8 457.8 137.3L320.5 274.7L183.1 137.4z"/></svg>
        </button>
    </div>

    <ul id="cart-items-sidebar" class="list-group mt-3"></ul>

    <!-- Empty Cart State -->
<div id="empty-cart-state" class="text-center py-5" style="display: none;">
    <div class="text-center mb-3">
  <svg xmlns="http://www.w3.org/2000/svg"
       viewBox="0 0 640 640"
       fill="#af8461"
       width="70"
       height="70"
       class="mb-3">
    <path d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z"/>
  </svg>
</div>

    <h5 class="text-muted mb-2">Your cart is empty</h5>
    <p class="text-secondary mb-3" style="font-size: 0.95rem;">
        Looks like you haven’t added anything yet.
    </p>
    <a href="{{ route('customer.categories.index') }}" 
       class="btn btn-sm" 
       style="background-color:#5c2f02; color:#fff;">Browse Menu</a>
</div>

    <div class="cart-footer mt-3">
        <p><strong>Total:</strong> ₱ <span id="cart-total">0.00</span></p>
        <a href="{{ route('customer.checkout.show') }}" class="btn btn-success w-100" style="background-color:#5c2f02; border:1px #cf9458; color:#ffffff;">Checkout</a>
    </div>
</div>


    @yield('content')

    {{-- Footer --}}
    @include('partials.customer.footer')

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/cart.js') }}"></script>

<!-- Dish Details Modal -->
<div class="modal fade" id="dishModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

      <!-- Header -->
      <div class="modal-header border-0" style="background-color: #5c2f02; color: #fff;">
        <h5 class="modal-title fw-bold" id="dishModalTitle"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body p-4" style="background-color: #fff7f1;">
        <div class="row align-items-center g-4">
          <!-- Left: Image -->
          <div class="col-md-5 text-center">
            <img id="dishModalImg" src="" alt=""
                 class="img-fluid rounded shadow-sm"
                 style="max-height: 280px; object-fit: cover; border-radius: 15px;">
          </div>

          <!-- Right: Details -->
          <div class="col-md-7 text-start">
            <h3 class="fw-bold text-dark mb-3" id="dishModalTitleRight"></h3>
            <p id="dishModalSlogan" class="text-muted fst-italic mb-3" style="font-size: 1.05rem;"></p>
            <p class="fw-bold fs-3 text-dark mb-4">
              ₱ <span id="dishModalPrice"></span>
            </p>
            <button id="dishModalAdd"
                    class="btn px-4 py-2 fw-semibold"
                    style="background-color: #cf9458; border: none; color: #fff; border-radius: 30px; transition: 0.3s;">
              <i class="bi bi-cart-plus me-2"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer border-0 justify-content-center p-3" style="background-color: #fcecdc;">
        <small class="text-muted">Craving satisfied by <strong>CHOW-CHOW</strong></small>
      </div>

    </div>
  </div>
</div>



</body>
</html>
