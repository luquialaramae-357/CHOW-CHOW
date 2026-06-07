@extends('layouts.customer')

@section('content')
<div class="container">
    <h2>Order #{{ $order->o_id }}</h2>
    <p>Address: {{ $order->delivery_address }}</p>
    <p>Contact: {{ $order->contact_number }}</p>
    <p>Payment: {{ $order->payment_method }}</p>
    <p>Status: {{ $order->status }}</p>
</div>
@endsection
