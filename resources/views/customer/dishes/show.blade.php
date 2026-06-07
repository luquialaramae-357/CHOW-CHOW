@extends('layouts.customer')

@section('title', $dish->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset('uploads/dishes/'.$dish->img) }}" 
                 class="img-fluid rounded shadow" 
                 alt="{{ $dish->title }}">
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold">{{ $dish->title }}</h2>
            <p class="text-muted">{{ $dish->slogan }}</p>
            <p class="fw-bold fs-4">₱ {{ number_format($dish->price, 2) }}</p>

            @if(Auth::guard('customer')->check())
                <button class="add-to-cart"
        data-id="{{ $dish->d_id }}">
    Add to Cart
</button>

            @else
                <a href="{{ route('customer.home.login') }}" class="btn btn-outline-dark">
                    Login to Order
                </a>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/cart.js') }}"></script>
@endsection
