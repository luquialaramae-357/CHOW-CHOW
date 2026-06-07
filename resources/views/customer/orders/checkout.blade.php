@extends('layouts.checkout_layout')

@section('title', 'Checkout')

@section('content')
<div class="container py-3"> {{-- reduced padding from py-5 to py-3 --}}
    <div class="row g-4 justify-content-center">

        <!-- LEFT COLUMN — CHECKOUT FORM -->
        <div class="col-lg-7 col-md-12">
            <div class="card border-0 shadow rounded-4 p-4" style="background-color: #ffffff;">
                <h3 class="mb-4 fw-bold" style="color: #5c2f02;">Delivery Details</h3>

                <form id="checkoutForm" action="{{ route('customer.checkout.placeOrder') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color:#5c2f02;">Delivery Address</label>
                        <input type="text" name="delivery_address"
                            class="form-control form-control-lg rounded-3 border-0 shadow-sm"
                            style="background-color: #fff; color:#332c24ff;"
                            value="{{ auth('customer')->user()->address ?? '' }}" required>
                    </div>

                    <div class="mb-3">
    <label class="form-label fw-semibold" style="color:#5c2f02;">Contact Number</label>
    <input type="text" name="contact_number"
        class="form-control form-control-lg rounded-3 border-0 shadow-sm"
        style="background-color: #fff; color:#332c24ff;"
        placeholder="e.g. +639123456789"
        value="{{ auth('customer')->user()->phone ?? '' }}"
        maxlength="13"
        pattern="^\+?\d{11,13}$"
        oninput="this.value=this.value.replace(/[^0-9+]/g,''); 
                 if(this.value.length>13)this.value=this.value.slice(0,13);"
        required>
</div>


                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color:#5c2f02;">Notes</label>
                        <textarea name="notes"
                            class="form-control rounded-3 border-0 shadow-sm"
                            style="background-color: #fff; color:#332c24ff; max-height:200px;"
                            placeholder="Add any special delivery instructions..." rows="3"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="color:#5c2f02;">Payment Method</label>
                        <select name="payment_method" id="paymentMethod"
                            class="form-select rounded-3 border-0 shadow-sm"
                            style="background-color: #fff; color:#332c24ff;" required>
                            <option value="cash_on_delivery">Cash on Delivery</option>
                            <option value="online_payment">Online Payment</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="btn w-100 py-3 rounded-3 fw-bold text-white shadow-sm"
                        style="background-color: #5c2f02; transition: 0.3s;">
                        Place Order
                    </button>
                </form>
            </div>
        </div>

        <!-- RIGHT COLUMN — CART SUMMARY -->
        <div class="col-lg-5 col-md-12">
            <div class="card border-0 shadow rounded-4 p-4 sticky-top" style="background-color: #ffffff; top: 20px;">
                <h4 class="fw-bold mb-4" style="color: #5c2f02;">Order Summary</h4>

                @if($cart->isEmpty())
                    <p class="text-center" style="color:#5c2f02;">Your cart is empty.</p>
                @else
                    @foreach($cart as $item)
                        <div class="d-flex align-items-center mb-3 border-bottom pb-2">
                            <img src="{{ asset('uploads/dishes/' . $item->dish->img) }}"
                                 alt="{{ $item->dish->title }}" width="70" height="70"
                                 class="rounded-3 shadow-sm me-3" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="fw-semibold mb-1" style="color:#5c2f02;">{{ $item->dish->title }}</h6>
                                <small style="color:#332e29ff;">Qty: {{ $item->quantity }}</small><br>
                                <small style="color:#332e29ff;">₱{{ number_format($item->dish->price * $item->quantity, 2) }}</small>
                            </div>
                        </div>
                    @endforeach
                @endif

                <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-3 mt-3" style="color:#5c2f02;">
                    <span>Total:</span>
                    <span>₱{{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ONLINE PAYMENT MODAL -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 p-4 text-center" style="background-color:#ffffff;">
            <h5 class="fw-bold mb-3" style="color:#5c2f02;">Processing Online Payment</h5>
            <div class="spinner-border" style="color:#5c2f02;" role="status"></div>
            <p class="mt-3" style="color:#5c2f02;">Please wait a moment...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    @if(session('success'))
        alert("{{ session('success') }}");
    @endif
    
    const form = document.getElementById('checkoutForm');
    const paymentSelect = document.getElementById('paymentMethod');

    form.addEventListener('submit', function (e) {
        if (paymentSelect.value === 'online_payment') {
            e.preventDefault();
            const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
            modal.show();

            setTimeout(() => {
                modal.hide();
                form.submit();
            }, 2000);
        }
    });

    
});
</script>
@endpush
