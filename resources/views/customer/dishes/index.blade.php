@extends('layouts.customer')

@section('title', 'Menu')

@section('content')
<div class="container-fluid py-5">
    <div class="row">
        <!-- Left Side: Menu -->
        <div class="col-lg-9">
            <!-- Search & Filter -->
            <form method="GET" action="{{ route('customer.dishes') }}" class="row g-2 mb-4">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search for dishes..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->c_id }}" 
                                {{ request('category') == $cat->c_id ? 'selected' : '' }}>
                                {{ $cat->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="min_price" class="form-control"
                           placeholder="Min ₱" value="{{ request('min_price') }}">
                </div>
                <div class="col-md-2">
                    <input type="number" name="max_price" class="form-control"
                           placeholder="Max ₱" value="{{ request('max_price') }}">
                </div>
                <div class="col-md-1">
                    <button class="btn btn-warning w-100">Filter</button>
                </div>
            </form>

            <!-- Dishes Grid -->
            <div class="row g-4">
                @foreach($dishes as $dish)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 text-center position-relative overflow-hidden">
    <img src="{{ asset('uploads/dishes/'.$dish->img) }}" 
         class="card-img-top rounded images" alt="{{ $dish->title }}">
    <div class="card-body">
        <h5 class="fw-bold">{{ $dish->title }}</h5>
        <p class="text-muted">{{ $dish->slogan }}</p>
        <p class="fw-bold">₱ {{ number_format($dish->price, 2) }}</p>
    </div>

    <!-- Overlay button -->
    <!-- Overlay button -->
<div class="card-overlay">
    @if(Auth::guard('customer')->check())
        <button class="add-to-cart"
        data-id="{{ $dish->d_id }}">
    Add to Cart
</button>

    @else
        <a href="{{ route('customer.home.login') }}" class="view-order">
            Login to Order
        </a>
    @endauth
     </div>

</div>

                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $dishes->withQueryString()->links() }}
            </div>
        </div>

@auth('customer')
<div class="col-lg-3">
    <div id="cart-preview" class="card shadow-sm p-3 sticky-top">
        <h5 class="fw-bold mb-3">My Cart</h5>
        <ul id="cart-items-preview" class="list-group mb-3"></ul>
        <p class="fw-bold">Total: ₱ <span id="cart-total">0.00</span></p>
        <a href="{{ route('customer.orders.index') }}" class="btn btn-warning w-100">
            Checkout
        </a>
    </div>
</div>
@endauth

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



@endsection
