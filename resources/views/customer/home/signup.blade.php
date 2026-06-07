@extends('layouts.customer_form')
@section('title','Sign Up')

@section('content')
<div class="text-center">
    <img src="{{ asset('admin_css/Res_img/prods-logo/logochow.png') }}" 
         alt="Logo" class="logo mb-3">
    <h2 class="mb-4 title">Create Account</h2>
</div>


    <form action="{{ route('customer.signup.submit') }}" method="POST">
        @csrf

        {{-- Username --}}
        <div class="mb-3">
            <input type="text" name="username"
                   value="{{ old('username') }}"
                   class="form-control @error('username','signup') is-invalid @enderror"
                   placeholder="Username">
            @error('username','signup')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- First Name --}}
        <div class="mb-3">
            <input type="text" name="firstname"
                   value="{{ old('firstname') }}"
                   class="form-control @error('firstname','signup') is-invalid @enderror"
                   placeholder="First Name">
            @error('firstname','signup')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Last Name --}}
        <div class="mb-3">
            <input type="text" name="lastname"
                   value="{{ old('lastname') }}"
                   class="form-control @error('lastname','signup') is-invalid @enderror"
                   placeholder="Last Name">
            @error('lastname','signup')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email','signup') is-invalid @enderror"
                   placeholder="Email">
            @error('email','signup')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Phone --}}
        <div class="mb-3">
            <input type="text" name="phone"
           value="{{ old('phone') }}"
           class="form-control @error('phone','signup') is-invalid @enderror"
           placeholder="Phone"
           maxlength="12"
           pattern="\d{1,12}"
           oninput="this.value=this.value.replace(/[^0-9]/g,'')">
            @error('phone','signup')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
    <div class="mb-3 position-relative">
        <input type="password" name="password"
           class="form-control @error('password','signup') is-invalid @enderror"
           placeholder="Password" id="password">
           <span class="toggle-password" onclick="togglePassword('password')">👁️</span>
         @error('password','signup')
        <div class="invalid-feedback">{{ $message }}</div>
         @enderror
    </div>

        {{-- Confirm Password --}}
    <div class="mb-3 position-relative">
         <input type="password" name="password_confirmation"
           class="form-control"
           placeholder="Confirm Password" id="confirm_password">
         <span class="toggle-password" onclick="togglePassword('confirm_password')">👁️</span>
    </div>

        {{-- Address --}}
        <div class="mb-3">
            <textarea name="address"
                      class="form-control @error('address','signup') is-invalid @enderror addresstext"
                      placeholder="Address" style="max-line">{{ old('address') }}</textarea>
            @error('address','signup')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success w-100">Register</button>
    </form>

    <p class="mt-3 text-center link">
        Already have an account?
        <a href="{{ route('customer.login.show') }}">Login</a>
    </p>
@endsection
