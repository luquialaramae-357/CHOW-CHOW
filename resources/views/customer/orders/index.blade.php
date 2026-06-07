@extends('layouts.customer')

@section('title', 'Order History')

@section('content')
<div class="card card-outline-primary">
    <div class="card-header bg-dark text-white">Order History</div>

    <div class="card-body">

        {{-- Defensive: make sure $orders is set and is a Collection or array --}}
        <pre style="background:#fff; padding:10px; border:1px solid #ddd;">
@php
    var_dump(isset($orders));
    if (isset($orders)) {
        echo "Type: " . get_class($orders) . "\n";
        echo "Count: " . (method_exists($orders, 'count') ? $orders->count() : count($orders ?? [])) . "\n";
    }
@endphp
</pre>

        @php
            $hasOrders = isset($orders) && (is_countable($orders) ? count($orders) > 0 : (!empty($orders)));
        @endphp

        @if (! $hasOrders)
            {{-- EMPTY STATE --}}
            <div class="text-center py-5">
                <img src="{{ asset('images/empty-orders.svg') }}"
                     alt="No orders"
                     style="width: 120px; opacity: 0.8; margin-bottom: 15px;">
                <h5 class="text-muted mb-2">No Orders Yet</h5>
                <p class="text-secondary mb-3" style="font-size: 0.95rem;">
                    You haven’t placed any orders yet. Start exploring our menu!
                </p>
                <a href="{{ route('customer.menu') }}" class="btn btn-success btn-sm">
                    Go to Menu
                </a>
            </div>
        @else
            {{-- TABLE --}}
            <div class="table-responsive m-t-10">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr class="tbl-header">
                            <th style="width: 10%;">Order Code</th>
                            <th style="width: 15%;">Date</th>
                            <th style="width: 15%;">Total Amount</th>
                            <th style="width: 20%;">Payment Status</th>
                            <th style="width: 20%;">Delivery Address</th>
                            <th style="width: 20%;">Items</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>{{ $order->order_code }}</td>
                                <td>{{ optional($order->created_at)->format('M d, Y H:i') }}</td>
                                <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                <td>{{ ucfirst($order->payment_status ?? '—') }}</td>
                                <td>{{ $order->delivery_address ?? '—' }}</td>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        @foreach($order->items as $item)
                                            <li>
                                                {{ $item->quantity }} x {{ $item->title ?? ($item->dish->title ?? 'N/A') }}
                                                (₱{{ number_format($item->price, 2) }})
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</div>
@endsection
