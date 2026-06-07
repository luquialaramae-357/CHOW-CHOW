@extends('layouts.customer_form')
@section('title','Login')

@section('content')
    <div class="text-center">
    <img src="{{ asset('admin_css/Res_img/prods-logo/logochow.png') }}" 
         alt="Logo" class="logo mb-3">
    <h2 class="mb-4 title">Login</h2>
</div>


    <form action="{{ route('customer.login.submit') }}" method="POST">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email','login') is-invalid @enderror"
                   placeholder="Email" required>
            @error('email','login')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-3 position-relative">
    <input type="password" name="password"
           class="form-control @error('password','login') is-invalid @enderror"
           placeholder="Password" id="login_password" required>
    <span class="toggle-password" onclick="togglePassword('login_password')">👁️</span>
    @error('password','login')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <p class="mt-3 text-center link">
        Don’t have an account?
        <a href="{{ route('customer.signup.show') }}">Sign up</a>
    </p>
@endsection
