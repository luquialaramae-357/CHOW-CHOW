@extends('layouts.customer')

@section('title', 'My Account')

@section('content')
<div class="container mt-4" style="padding: 0px;">

<div style="font-family: 'Poppins', sans-serif; background-color: #fffaf4; min-height: 100vh; padding: 2rem;">

  <!-- Header -->
  <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="color: #724315; font-size: 2rem;">My Account</h1>
  </header>

<!-- User Info Card -->
<div style="position: relative; background-color: #ffffffff; color: #5c2f02; padding: 2rem; border-radius: 15px; display: flex; align-items: center; gap: 1.5rem; box-shadow: 0 4px 10px rgba(88, 72, 58, 0.35);">

  <!-- Edit Button -->
  <button class="btn-edit-profile"
          data-bs-toggle="modal"
          data-bs-target="#editProfileModal"
          style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; cursor: pointer;">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="#5c2f02" width="25" height="25">
      <path d="M535.6 85.7C513.7 63.8 478.3 63.8 456.4 85.7L432 110.1L529.9 208L554.3 183.6C576.2 161.7 576.2 126.3 554.3 104.4L535.6 85.7zM236.4 305.7C230.3 311.8 225.6 319.3 222.9 327.6L193.3 416.4C190.4 425 192.7 434.5 199.1 441C205.5 447.5 215 449.7 223.7 446.8L312.5 417.2C320.7 414.5 328.2 409.8 334.4 403.7L496 241.9L398.1 144L236.4 305.7zM160 128C107 128 64 171 64 224L64 480C64 533 107 576 160 576L416 576C469 576 512 533 512 480L512 384C512 366.3 497.7 352 480 352C462.3 352 448 366.3 448 384L448 480C448 497.7 433.7 512 416 512L160 512C142.3 512 128 497.7 128 480L128 224C128 206.3 142.3 192 160 192L256 192C273.7 192 288 177.7 288 160C288 142.3 273.7 128 256 128L160 128z"/>
    </svg>
  </button>

  <!-- User Info -->
  <div style="display: flex; align-items: center; gap: 2rem; ">
    @php
        $initials = $user ? strtoupper(substr($user->f_name ?? '', 0, 1) . substr($user->l_name ?? '', 0, 1)) : '??';
    @endphp

    <div style="width: 150px; height: 150px; background-color: #f8e3c9ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold; box-shadow: 0 4px 10px rgba(88, 72, 58, 0.35);">
        {{ $initials }}
    </div>

    <div>
      @if($user)
        <h2 style="margin: 0 0 0.3rem 0;">{{ $user->f_name }} {{ $user->l_name }}</h2>
        <p style="margin: 0; font-size: 1.05rem;">{{ $user->username }}</p>
        <p style="margin: 0;">{{ $user->email }}</p>
        <p style="margin-top: 1rem; font-weight: 600;">Total Orders: {{ count($orders) }}</p>
      @else
        <p>User data not found.</p>
      @endif
    </div>
  </div>
</div>


  <!-- Orders Section -->
  <section style="margin-top: 2rem;">
    <h3 style="color: #5c2f02; margin-bottom: 1rem;">Orders</h3>

    <div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));">
  @forelse($orders as $order)
  <div style="background-color: #ffffffff; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(88, 72, 58, 0.35);">
    <!-- Order Card Content -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
      <div>
        <p style="margin: 0; color: #724315; font-weight: 500;">Order #{{ $order->order_code }}</p>
        <p style="margin: 0; color: #965d24;">{{ $order->created_at->format('M d, Y') }}</p>
      </div>

      @php
          $statusNames = [
              'preparing' => 'Preparing',
              'in process' => 'On the Way',
              'closed' => 'Delivered',
              'rejected' => 'Cancelled',
          ];
          $statusColors = [
              'preparing' => '#f0ad4e',
              'in process' => '#5eb0d1ff',
              'closed' => '#4cbe51ff',
              'rejected' => '#c54f4bff',
          ];
      @endphp

      <div style="padding: 0.3rem 0.7rem; border-radius: 10px; font-weight: 500;
          background-color: {{ $statusColors[$order->status] ?? '#a57341ff' }};
          color: #fff;">
          {{ $statusNames[$order->status] ?? ucfirst($order->status) }}
      </div>
    </div>

    <div style="margin-bottom: 1rem;">
      @foreach($order->items as $item)
      <p style="margin: 0 0 0.2rem 0; color: #5c2f02;">
        {{ $item->quantity }}x {{ $item->dish->title }} - ₱{{ number_format($item->price,2) }}
      </p>
      @endforeach
      <p style="margin: 0; font-weight: 600; color: #724315;">
        Total: ₱{{ number_format($order->total_amount,2) }}
      </p>
    </div>

    <div style="display: flex; gap: 0.8rem;">
      <button 
        class="view-details-btn" 
        data-order="{{ $order->o_id }}" 
        style="background-color: #5c2f02; color: #fff; padding: 0.5rem 1rem; border-radius: 8px; border: none; cursor: pointer;">
        View Order Details
      </button>
    </div>
  </div>
  @empty
  <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: #fff; border-radius: 15px; box-shadow: 0 4px 10px rgba(88, 72, 58, 0.35);">
      <span style="width: 150px; opacity: 0.8; margin-bottom: 1rem;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="120" height="120" fill="#af8461ff"><path d="M320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM240 240C257.7 240 272 254.3 272 272C272 289.7 257.7 304 240 304C222.3 304 208 289.7 208 272C208 254.3 222.3 240 240 240zM368 272C368 254.3 382.3 240 400 240C417.7 240 432 254.3 432 272C432 289.7 417.7 304 400 304C382.3 304 368 289.7 368 272zM246.4 446.5C234 451.7 219.9 442.4 225.3 430.1C241.3 393.5 277.7 368 320.1 368C362.5 368 398.9 393.6 414.9 430.1C420.3 442.4 406.2 451.7 393.8 446.5C371.4 437 346.4 431.7 320.1 431.7C293.8 431.7 268.8 437 246.4 446.5z"/></svg></span>
      <h4 style="color: #724315;">No Orders Yet</h4>
      <p style="color: #9a7a5f;">You haven’t placed any orders yet. Browse our menu to get started!</p>
      <a href="{{ route('customer.categories.index') }}" style="background-color:#5c2f02; color:#fff; padding:0.7rem 1.2rem; border-radius:10px; text-decoration:none;">Browse Menu</a>
  </div>
  @endforelse
</div>

  </section>
</div>
</div>

<!-- Modal -->
<div id="orderModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:#02010069; align-items:center; justify-content:center; z-index:9999;">
  <div style="background-color:#fff8f0; width:90%; max-width:600px; border-radius:15px; padding:1.5rem; position:relative; overflow-y:auto; max-height:90vh;">
    
    <!-- Close Button -->
    <button id="closeModal" style="position:absolute; top:0; right:1rem; background:none; border:none; font-size:2rem; color:#724315; cursor:pointer;">&times;</button>
    
    <!-- Order Details Content -->
    <div id="orderDetailsContent"></div>
  </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 15px;">
      <div class="modal-header text-white" style="background-color:#5c2f02;">
        <h5 class="modal-title">Edit Profile</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"
        style="background:none; border:none; color:#fff; font-size:1.8rem; font-weight:600; line-height:1; cursor:pointer;">
  &times;
</button>

      </div>
      <form id="editProfileForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-body text-start">

          <div class="mb-2">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="{{ $user->username }}">
          </div>
          <div class="row">
            <div class="col-md-6 mb-2">
              <label>First Name</label>
              <input type="text" name="f_name" class="form-control" value="{{ $user->f_name }}">
            </div>
            <div class="col-md-6 mb-2">
              <label>Last Name</label>
              <input type="text" name="l_name" class="form-control" value="{{ $user->l_name }}">
            </div>
          </div>
          <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}">
          </div>
          <div class="mb-2">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
          </div>
          <div class="mb-2">
            <label>Address</label>
            <textarea name="address" class="form-control">{{ $user->address }}</textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn w-100" style="background-color:#5c2f02; color:#ffffff;">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('orderModal');
  const closeModal = document.getElementById('closeModal');
  const orderDetailsContent = document.getElementById('orderDetailsContent');

  // 🟢 VIEW DETAILS BUTTON — opens modal
  document.querySelectorAll('.view-details-btn').forEach(button => {
    button.addEventListener('click', async () => {
      const orderId = button.getAttribute('data-order');

      try {
        const response = await fetch(`/orders/${orderId}/details`);
        const data = await response.json();

        // Build modal content
        let dishesHTML = '';
        data.items.forEach(item => {
          dishesHTML += `
            <div style="display:flex; align-items:center; margin-bottom:1rem; gap:1rem;">
              <img src="${item.img}" alt="${item.name}" style="width:70px; height:70px; border-radius:10px; object-fit:cover;">
              <div>
                <p style="margin:0; font-weight:600; color:#5c2f02;">${item.name}</p>
                <p style="margin:0; color:#724315;">${item.quantity}x ₱${parseFloat(item.price).toFixed(2)}</p>
              </div>
            </div>`;
        });

        orderDetailsContent.innerHTML = `
          <h2 style="color:#5c2f02;">Order #${data.order_code}</h2>
          <p style="margin:0; color:#724315;">${data.date}</p>
          <hr style="border-color:#ad610e;">
          <div>${dishesHTML}</div>
          <p style="font-weight:600; color:#724315;">Total Amount: ₱${parseFloat(data.total).toFixed(2)}</p>
          <p style="color:#724315;">Payment Method: ${data.payment_method}</p>
          <div style="margin-top:1.5rem; text-align:right;">
            <button id="cancelOrderBtn" data-id="${data.o_id}" style="background-color:#c54f4bff; color:#fff; border:none; padding:0.6rem 1.2rem; border-radius:8px; cursor:pointer;">Cancel Order</button>
          </div>
        `;

        modal.style.display = 'flex';
      } catch (error) {
        alert('Failed to load order details.');
      }
    });
  });

  //CLOSE MODAL
  closeModal.addEventListener('click', () => modal.style.display = 'none');
  window.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });

  //CANCEL ORDER (global listener)
  document.addEventListener('click', async (e) => {
    if (e.target && e.target.id === 'cancelOrderBtn') {
      const orderId = e.target.getAttribute('data-id');
      if (!confirm('Are you sure you want to cancel this order?')) return;

      const response = await fetch(`/orders/${orderId}/cancel`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
      });

      const data = await response.json();
      if (data.success) {
        alert('Order cancelled successfully.');
        window.location.reload();
      } else {
        alert(data.error || 'Unable to cancel order.');
      }
    }
  });

  // 🟤 EDIT PROFILE FORM (with validation display)
  $('#editProfileForm').on('submit', function (e) {
    e.preventDefault();
    let formData = new FormData(this);

    // Remove old error messages
    $('.text-danger').remove();

    $.ajax({
      url: "{{ route('customer.home.profile.update') }}",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response.success) {
          $('#editProfileModal').modal('hide');
          alert(response.message);
          location.reload();
        }
      },
      error: function (xhr) {
        if (xhr.status === 422) {
          let errors = xhr.responseJSON.errors;

          // Display error messages under each field
          for (const [field, messages] of Object.entries(errors)) {
            const inputField = $(`[name="${field}"]`);
            inputField.after(`<small class="text-danger">${messages[0]}</small>`);
          }

          // Keep modal open
          $('#editProfileModal').modal('show');
        } else {
          alert('Failed to update profile.');
        }
      }
    });
  });
});
</script>



@endsection
