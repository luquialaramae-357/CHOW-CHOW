@extends('layouts.customer')

@section('title', 'Categories')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">All Categories</h2>
    <div class="row">
        @foreach($categories as $category)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0 text-center position-relative overflow-hidden">
    <img src="{{ asset('uploads/categories/'.$category->image) }}" 
         class="card-img-top rounded images" alt="{{ $category->title }}">
    <div class="card-body">
        <h5 class="card-title">{{ $category->title }}</h5>
    </div>

    <!-- Overlay button -->
    <div class="card-overlay">
        <a href="{{ route('customer.categories.show', $category->c_id) }}" class="view-order">
            View Dishes
        </a>
    </div>
</div>

            </div>
        @endforeach
    </div>
</div>
@endsection
