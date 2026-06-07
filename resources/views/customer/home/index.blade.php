@extends('layouts.customer')

@section('title', 'Home')

@section('content')

<!-- Hero Section (FULL WIDTH) -->
<section class="hero-header">
    <div class="hero-content">
        <h1 class="display-3 fw-bold mb-3">Delicious Food Delivered To Your Door</h1>
        <p class="lead mb-4">Choose from a wide variety of dishes and enjoy fast delivery.</p>
    </div>

    <!-- Floating button -->
    <a href="{{ route('customer.categories.index') }}" class="btn btn-lg btn-warning order-now">
        Order Now
    </a>
</section>


<!-- The rest of your content inside container -->
<div class="container">
    <!-- Categories Section -->
    <section class="py-5">
        <h2 class="text-center mb-5 fw-bold titles">Explore Categories</h2>
        <div class="row g-4 justify-content-center">
            @foreach(\App\Models\Category::all() as $category)
                <!-- Category Card -->
<div class="col-md-3 col-sm-6 d-flex card-item">
    <div class="card h-100 shadow-sm border-0 text-center position-relative overflow-hidden">
        <img src="{{ asset('uploads/categories/'.$category->image) }}" 
             class="card-img-top rounded images" alt="{{ $category->title }}">

        <div class="card-body">
            <h5 class="card-title fw-bold">{{ $category->title }}</h5>
        </div>

        <!-- Overlay button -->
        <div class="card-overlay">
            <a href="{{ route('customer.categories.show', $category->c_id) }}" 
               class="view-order">View Dishes</a>
        </div>
    </div>
</div>

            @endforeach
        </div>
    </section>

    <!-- Featured Dishes Section -->
    <section class="py-5 bg-light">
        <h2 class="text-center mb-5 fw-bold titles">Popular Dishes</h2>
        <div class="row g-4 justify-content-center">
            @foreach(\App\Models\Dish::latest()->take(8)->get() as $dish)
                <!-- Dish Card -->
<div class="col-md-3 col-sm-6 d-flex card-item">
    <div class="card h-100 shadow-sm border-0 text-center position-relative overflow-hidden">
        <img src="{{ asset('uploads/dishes/'.$dish->img) }}" 
             class="card-img-top rounded images" alt="{{ $dish->title }}">

        <div class="card-body">
            <h5 class="card-title fw-bold">{{ $dish->title }}</h5>
            <p class="text-muted">{{ $dish->slogan }}</p>
            <p class="fw-bold">₱ {{ number_format($dish->price, 2) }}</p>
        </div>

        <!-- Overlay button -->
        <div class="card-overlay">
    @auth('customer')
        <button class="view-dish"
        data-id="{{ $dish->d_id }}"
        data-title="{{ $dish->title }}"
        data-price="{{ $dish->price }}"
        data-slogan="{{ $dish->slogan }}"
        data-img="{{ asset('uploads/dishes/'.$dish->img) }}">
    Order Now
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
    </section>
</div>

@endsection
