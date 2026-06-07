@extends('layouts.admin')

@section('title', 'All Orders')

@section('content')
<div class="card card-outline-primary">
    <div class="card-header bg-dark text-white">All Orders</div>

    <div class="card-body">
        <div class="table-responsive m-t-10"> 
            <table class="table table-hover table-bordered" id="ordersTable">
                <thead>
                    <tr>
                        <th style="width: 70px;">Order ID</th>
                        <th style="width: 120px;">Customer</th>
                        <th style="width: 100px;">Dishes</th>
                        <th style="width: 90px;">Total</th>
                        <th style="width: 180px;">Address</th>
                        <th style="width: 80px;">Status</th>
                        <th style="width: 120px;">Payment</th>
                        <th style="width: 100px;">Remarks</th>
                        <th style="width: 100px;">Date</th>
                    </tr>
                </thead>
                <tbody>
    @forelse($orders as $order)
        <tr>
            <!-- Order ID -->
            <td>#{{ $order->o_id }}</td>
            
            <!-- Customer Name -->
            <td>{{ $order->user->username ?? 'N/A' }}</td>
            
            <!-- Dishes -->
            <td title="@foreach($order->items as $item){{ $item->quantity }}x {{ $item->dish->title }}, @endforeach">
                @foreach($order->items as $item)
                    <span class="badge" style="background-color:#724315; color:#ffffff;">{{ $item->quantity }}x {{ $item->dish->title }}</span>
                @endforeach
            </td>
            
            <!-- Total -->
            <td>₱{{ number_format($order->total_amount, 2) }}</td>
            
            <!-- Address -->
            <td class="ellipsis" title="{{ $order->delivery_address }}">{{ $order->delivery_address }}</td>
            
            <!-- Status -->
<td class="status-dropdown-container text-center">
    <form action="{{ route('admin.orders.update', $order->o_id) }}" method="POST" class="status-form">
        @csrf

        @php
            $statusColor = match($order->status) {
                'preparing'   => '#F59E0B',
                'in process'  => '#3B82F6',
                'closed'      => '#10B981',
                'rejected'    => '#EF4444',
                default       => '#6B7280',
            };
        @endphp

        <div class="status-icon-wrapper" title="Change status">
            <div class="status-icon-circle" style="background-color: {{ $statusColor }};">
                <!-- CURRENT STATUS ICON (use the exact SVG you provided, fill white) -->
                @if($order->status == 'in process')
                    <!-- on the way (truck) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="16" height="16" fill="#ffffff" aria-hidden="true">
                        <path d="M280 80C266.7 80 256 90.7 256 104C256 117.3 266.7 128 280 128L336.6 128L359.1 176.7L264 248C230.6 222.9 189 208 144 208L88 208C74.7 208 64 218.7 64 232C64 245.3 74.7 256 88 256L144 256C222.5 256 287.2 315.6 295.2 392L269.8 392C258.6 332.8 206.5 288 144 288C73.3 288 16 345.3 16 416C16 486.7 73.3 544 144 544C206.5 544 258.5 499.2 269.8 440L320 440C333.3 440 344 429.3 344 416L344 393.5C344 348.4 369.7 308.1 409.5 285.8L421.6 311.9C389.2 335.1 368.1 373.1 368.1 416C368.1 486.7 425.4 544 496.1 544C566.8 544 624.1 486.7 624.1 416C624.1 345.3 566.8 288 496.1 288C485.4 288 475.1 289.3 465.2 291.8L433.8 224L488 224C501.3 224 512 213.3 512 200L512 152C512 138.7 501.3 128 488 128L434.7 128C427.8 128 421 130.2 415.5 134.4L398.4 147.2L373.8 93.9C369.9 85.4 361.4 80 352 80L280 80zM445.8 364.4L474.2 426C479.8 438 494 443.3 506 437.7C518 432.1 523.3 417.9 517.7 405.9L489.2 344.3C491.4 344.1 493.6 344 495.9 344C535.7 344 567.9 376.2 567.9 416C567.9 455.8 535.7 488 495.9 488C456.1 488 423.9 455.8 423.9 416C423.9 395.8 432.2 377.5 445.7 364.4zM144 488C104.2 488 72 455.8 72 416C72 376.2 104.2 344 144 344C175.3 344 202 364 211.9 392L144 392C130.7 392 120 402.7 120 416C120 429.3 130.7 440 144 440L211.9 440C202 468 175.3 488 144 488z"/>
                    </svg>
                @elseif($order->status == 'preparing')
                    <!-- preparing (dots) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="16" height="16" fill="#ffffff" aria-hidden="true">
                        <path d="M272 112C272 85.5 293.5 64 320 64C346.5 64 368 85.5 368 112C368 138.5 346.5 160 320 160C293.5 160 272 138.5 272 112zM272 528C272 501.5 293.5 480 320 480C346.5 480 368 501.5 368 528C368 554.5 346.5 576 320 576C293.5 576 272 554.5 272 528zM112 272C138.5 272 160 293.5 160 320C160 346.5 138.5 368 112 368C85.5 368 64 346.5 64 320C64 293.5 85.5 272 112 272zM480 320C480 293.5 501.5 272 528 272C554.5 272 576 293.5 576 320C576 346.5 554.5 368 528 368C501.5 368 480 346.5 480 320zM139 433.1C157.8 414.3 188.1 414.3 206.9 433.1C225.7 451.9 225.7 482.2 206.9 501C188.1 519.8 157.8 519.8 139 501C120.2 482.2 120.2 451.9 139 433.1zM139 139C157.8 120.2 188.1 120.2 206.9 139C225.7 157.8 225.7 188.1 206.9 206.9C188.1 225.7 157.8 225.7 139 206.9C120.2 188.1 120.2 157.8 139 139zM501 433.1C519.8 451.9 519.8 482.2 501 501C482.2 519.8 451.9 519.8 433.1 501C414.3 482.2 414.3 451.9 433.1 433.1C451.9 414.3 482.2 414.3 501 433.1z"/>
                    </svg>
                @elseif($order->status == 'closed')
                    <!-- delivered (check) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="16" height="16" fill="#ffffff" aria-hidden="true">
                        <path d="M377.9 130.8C388.3 116.5 385.1 96.5 370.8 86.1C356.5 75.7 336.5 78.9 326.1 93.2L220.1 238.9L182.6 201.4C170.1 188.9 149.8 188.9 137.3 201.4C124.8 213.9 124.8 234.2 137.3 246.7L201.3 310.7C207.9 317.3 217.1 320.7 226.4 320C235.7 319.3 244.3 314.5 249.8 306.9L377.8 130.9zM505.9 266.8C516.3 252.5 513.1 232.5 498.8 222.1C484.5 211.7 464.5 214.9 454.1 229.2L284.1 462.9L214.6 393.4C202.1 380.9 181.8 380.9 169.3 393.4C156.8 405.9 156.8 426.2 169.3 438.7L265.3 534.7C271.9 541.3 281.1 544.7 290.4 544C299.7 543.3 308.3 538.5 313.8 530.9L505.8 266.9z"/>
                    </svg>
                @elseif($order->status == 'rejected')
                    <!-- cancel (x) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="16" height="16" fill="#ffffff" aria-hidden="true">
                        <path d="M431.2 476.5L163.5 208.8C141.1 240.2 128 278.6 128 320C128 426 214 512 320 512C361.5 512 399.9 498.9 431.2 476.5zM476.5 431.2C498.9 399.8 512 361.4 512 320C512 214 426 128 320 128C278.5 128 240.1 141.1 208.8 163.5L476.5 431.2zM64 320C64 178.6 178.6 64 320 64C461.4 64 576 178.6 576 320C576 461.4 461.4 576 320 576C178.6 576 64 461.4 64 320z"/>
                    </svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="16" height="16" fill="#ffffff" aria-hidden="true">
                        <circle cx="320" cy="320" r="256"></circle>
                    </svg>
                @endif
            </div>
        </div>

        <!-- custom menu that appears on click -->
        <div class="status-menu" aria-hidden="true">
            <button type="button" class="status-option" data-value="preparing">
                <!-- small preparing icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="16" height="16" fill="#F59E0B"><path d="M272 112C272 85.5 293.5 64 320 64C346.5 64 368 85.5 368 112C368 138.5 346.5 160 320 160C293.5 160 272 138.5 272 112zM272 528C272 501.5 293.5 480 320 480C346.5 480 368 501.5 368 528C368 554.5 346.5 576 320 576C293.5 576 272 554.5 272 528zM112 272C138.5 272 160 293.5 160 320C160 346.5 138.5 368 112 368C85.5 368 64 346.5 64 320C64 293.5 85.5 272 112 272zM480 320C480 293.5 501.5 272 528 272C554.5 272 576 293.5 576 320C576 346.5 554.5 368 528 368C501.5 368 480 346.5 480 320zM139 433.1C157.8 414.3 188.1 414.3 206.9 433.1C225.7 451.9 225.7 482.2 206.9 501C188.1 519.8 157.8 519.8 139 501C120.2 482.2 120.2 451.9 139 433.1zM139 139C157.8 120.2 188.1 120.2 206.9 139C225.7 157.8 225.7 188.1 206.9 206.9C188.1 225.7 157.8 225.7 139 206.9C120.2 188.1 120.2 157.8 139 139zM501 433.1C519.8 451.9 519.8 482.2 501 501C482.2 519.8 451.9 519.8 433.1 501C414.3 482.2 414.3 451.9 433.1 433.1C451.9 414.3 482.2 414.3 501 433.1z"/></svg>
                <span>Preparing</span>
            </button>

            <button type="button" class="status-option" data-value="in process">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="16" height="16" fill="#3B82F6"><path d="M280 80C266.7 80 256 90.7 256 104C256 117.3 266.7 128 280 128L336.6 128L359.1 176.7L264 248C230.6 222.9 189 208 144 208L88 208C74.7 208 64 218.7 64 232C64 245.3 74.7 256 88 256L144 256C222.5 256 287.2 315.6 295.2 392L269.8 392C258.6 332.8 206.5 288 144 288C73.3 288 16 345.3 16 416C16 486.7 73.3 544 144 544C206.5 544 258.5 499.2 269.8 440L320 440C333.3 440 344 429.3 344 416L344 393.5C344 348.4 369.7 308.1 409.5 285.8L421.6 311.9C389.2 335.1 368.1 373.1 368.1 416C368.1 486.7 425.4 544 496.1 544C566.8 544 624.1 486.7 624.1 416C624.1 345.3 566.8 288 496.1 288C485.4 288 475.1 289.3 465.2 291.8L433.8 224L488 224C501.3 224 512 213.3 512 200L512 152C512 138.7 501.3 128 488 128L434.7 128C427.8 128 421 130.2 415.5 134.4L398.4 147.2L373.8 93.9C369.9 85.4 361.4 80 352 80L280 80zM445.8 364.4L474.2 426C479.8 438 494 443.3 506 437.7C518 432.1 523.3 417.9 517.7 405.9L489.2 344.3C491.4 344.1 493.6 344 495.9 344C535.7 344 567.9 376.2 567.9 416C567.9 455.8 535.7 488 495.9 488C456.1 488 423.9 455.8 423.9 416C423.9 395.8 432.2 377.5 445.7 364.4zM144 488C104.2 488 72 455.8 72 416C72 376.2 104.2 344 144 344C175.3 344 202 364 211.9 392L144 392C130.7 392 120 402.7 120 416C120 429.3 130.7 440 144 440L211.9 440C202 468 175.3 488 144 488z"/></svg>
                <span>On The Way</span>
            </button>

            <button type="button" class="status-option" data-value="closed">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="16" height="16" fill="#10B981"><path d="M377.9 130.8C388.3 116.5 385.1 96.5 370.8 86.1C356.5 75.7 336.5 78.9 326.1 93.2L220.1 238.9L182.6 201.4C170.1 188.9 149.8 188.9 137.3 201.4C124.8 213.9 124.8 234.2 137.3 246.7L201.3 310.7C207.9 317.3 217.1 320.7 226.4 320C235.7 319.3 244.3 314.5 249.8 306.9L377.8 130.9zM505.9 266.8C516.3 252.5 513.1 232.5 498.8 222.1C484.5 211.7 464.5 214.9 454.1 229.2L284.1 462.9L214.6 393.4C202.1 380.9 181.8 380.9 169.3 393.4C156.8 405.9 156.8 426.2 169.3 438.7L265.3 534.7C271.9 541.3 281.1 544.7 290.4 544C299.7 543.3 308.3 538.5 313.8 530.9L505.8 266.9z"/></svg>
                <span>Delivered</span>
            </button>

            <button type="button" class="status-option" data-value="rejected">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="16" height="16" fill="#EF4444"><path d="M431.2 476.5L163.5 208.8C141.1 240.2 128 278.6 128 320C128 426 214 512 320 512C361.5 512 399.9 498.9 431.2 476.5zM476.5 431.2C498.9 399.8 512 361.4 512 320C512 214 426 128 320 128C278.5 128 240.1 141.1 208.8 163.5L476.5 431.2zM64 320C64 178.6 178.6 64 320 64C461.4 64 576 178.6 576 320C576 461.4 461.4 576 320 576C178.6 576 64 461.4 64 320z"/></svg>
                <span>Cancelled</span>
            </button>
        </div>

        <input type="hidden" name="status" class="status-input" value="{{ $order->status }}">
    </form>
</td>




            
            <!-- Payment Method -->
            <td>
                @if($order->payment_method == 'cash_on_delivery')
                    Cash On Delivery
                @elseif($order->payment_method == 'online_payment')
                    Online Payment
                @else
                    {{ ucfirst($order->payment_method) }}
                @endif
            </td>

            <!-- Remarks -->
            <td class="ellipsis" title="{{ $order->notes ?? '—' }}">{{ $order->notes ?? '—' }}</td>
            
            <!-- Date -->
            <td>{{ $order->created_at->format('M d, Y') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center">No Orders</td>
        </tr>
    @endforelse
</tbody>

            </table>
        </div>
    </div>
</div>


<style>

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
  margin-top: 0 !important;
  padding-top: 0 !important;
}

.dataTables_wrapper .dataTables_length {
  float: left;
  margin-bottom: 10px !important;
}

.dataTables_wrapper .dataTables_filter {
  float: right;
  margin-bottom: 10px !important;
}

/* Ensure the table itself is close to controls */
div.dataTables_wrapper div.dataTables_info,
div.dataTables_wrapper div.dataTables_paginate {
  margin-top: 0 !important;
}

/* Align them horizontally on the same line */
.dataTables_wrapper .top {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

    #ordersTable thead th {
    background-color: #5c2f02 !important; 
    color: #fff !important;
}


    td.ellipsis {
        max-width: 50px;      
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: pointer;
    }

    .status-dropdown-container { position: relative; }
.status-icon-wrapper { display: inline-flex; align-items:center; justify-content:center; }
.status-icon-circle {
  width:30px; height:30px; border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  cursor:pointer;
}
.status-menu {
  position: absolute;
  top: 36px;
  left: 50%;
  transform: translateX(-50%);
  min-width: 160px;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 6px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.12);
  z-index: 1200;
  display: none;
  padding: 6px;
}
.status-menu button.status-option {
  display:flex;
  color:black;
  gap:8px;
  align-items:center;
  width:100%;
  padding:8px 10px;
  background:transparent;
  border:none;
  text-align:left;
  cursor:pointer;
  border-radius:4px;
}
.status-menu button.status-option:hover { background:#f5f5f5; }
.status-menu button.status-option svg { flex: 0 0 18px; }

</style>

<!-- Scripts -->
@push('scripts')
<script>
$(function() {
  // init datatable + tooltips if you already have
  if ($.fn.DataTable) { $('#ordersTable').DataTable(); }
  $('[title]').tooltip();

  // open menu
  $(document).on('click', '.status-icon-wrapper', function(e){
    e.stopPropagation();
    var $container = $(this).closest('.status-dropdown-container');
    $('.status-menu').not($container.find('.status-menu')).hide();
    $container.find('.status-menu').toggle();
  });

  // clicking an option -> set hidden input and submit form
  $(document).on('click', '.status-option', function(e){
    e.stopPropagation();
    var val = $(this).data('value');
    var $form = $(this).closest('form');
    $form.find('.status-input').val(val);
    $form.submit();
  });

  // close menus when clicking outside
  $(document).on('click', function(){
    $('.status-menu').hide();
  });

  // prevent closing when clicking inside
  $(document).on('click', '.status-dropdown-container', function(e){
    e.stopPropagation();
  });
});
</script>

@endpush

@endsection
