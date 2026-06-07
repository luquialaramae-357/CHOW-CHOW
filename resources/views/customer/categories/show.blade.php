@extends('layouts.customer')

@section('title', $category->title)

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">{{ $category->title }} Dishes</h2>
    <div class="row">
        @foreach($dishes as $dish)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0 text-center position-relative overflow-hidden">
    <img src="{{ asset('uploads/dishes/'.$dish->img) }}" 
         class="card-img-top rounded images" alt="{{ $dish->title }}">
    <div class="card-body">
        <h5 class="fw-bold">{{ $dish->title }}</h5>
        <p class="text-muted">{{ $dish->slogan }}</p>
        <p class="fw-bold">₱ {{ number_format($dish->price, 2) }}</p>
    </div>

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
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



@endsection
