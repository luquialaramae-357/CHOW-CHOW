@extends('layouts.admin')

@section('title', 'Users Management')

@section('content')
<div class="card card-outline-primary shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Users</h5>
    </div>

    <div class="card-body" style="font-family: 'Poppins', sans-serif;">
        <div class="table-responsive">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <table id="usersTable" class="table table-hover align-middle text-center table-bordered">
                <thead class="text-white" style="background-color:#5c2f02;">
    <tr>
        <th>#</th>
        <th>Username</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Status</th>
        <th>Created</th>
        <th>Action</th>
    </tr>
</thead>

<tbody>
    @forelse($users as $user)
        <tr>
            <td class="fw-semibold">#{{ $user->u_id }}</td>
            <td style="max-width:90px;">{{ $user->username }}</td>
            <td style="max-width:100px;">{{ $user->f_name }} {{ $user->l_name }}</td>
            <td style="max-width:120px;">{{ $user->email }}</td>
            <td>{{ $user->phone ?? '—' }}</td>
            <td>{{ $user->address ?? '—' }}</td>
            <td>
                @if($user->status == 1)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </td>
            <td>{{ $user->created_at->format('M d, Y') }}</td>
            <td>
                <button type="button"
                        class="btn btn-sm btn-warning me-1"
                        title="Edit"
                        data-bs-toggle="modal"
                        data-bs-target="#editUserModal"
                        data-id="{{ $user->u_id }}"
                        data-username="{{ $user->username }}"
                        data-email="{{ $user->email }}"
                        data-phone="{{ $user->phone }}"
                        data-f_name="{{ $user->f_name }}"
                        data-l_name="{{ $user->l_name }}"
                        data-address="{{ $user->address }}"
                        data-status="{{ $user->status }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 640 640">
                                        <path d="M535.6 85.7C513.7 63.8 478.3 63.8 456.4 85.7L432 110.1L529.9 208L554.3 183.6C576.2 161.7 576.2 126.3 554.3 104.4L535.6 85.7zM236.4 305.7C230.3 311.8 225.6 319.3 222.9 327.6L193.3 416.4C190.4 425 192.7 434.5 199.1 441C205.5 447.5 215 449.7 223.7 446.8L312.5 417.2C320.7 414.5 328.2 409.8 334.4 403.7L496 241.9L398.1 144L236.4 305.7zM160 128C107 128 64 171 64 224L64 480C64 533 107 576 160 576L416 576C469 576 512 533 512 480L512 384C512 366.3 497.7 352 480 352C462.3 352 448 366.3 448 384L448 480C448 497.7 433.7 512 416 512L160 512C142.3 512 128 497.7 128 480L128 224C128 206.3 142.3 192 160 192L256 192C273.7 192 288 177.7 288 160C288 142.3 273.7 128 256 128L160 128z"/>
                                    </svg>
                </button>
                <form action="{{ route('admin.users.destroy', $user->u_id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 640 640">
                                            <path d="M232.7 69.9L224 96L128 96C110.3 96 96 110.3 96 128C96 145.7 110.3 160 128 160L512 160C529.7 160 544 145.7 544 128C544 110.3 529.7 96 512 96L416 96L407.3 69.9C402.9 56.8 390.7 48 376.9 48L263.1 48C249.3 48 237.1 56.8 232.7 69.9zM512 208L128 208L149.1 531.1C150.7 556.4 171.7 576 197 576L443 576C468.3 576 489.3 556.4 490.9 531.1L512 208z"/>
                                        </svg></button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center text-muted py-4">No users found.</td>
        </tr>
    @endforelse
</tbody>

            </table>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
      <form id="editUserForm" method="POST" class="needs-validation" novalidate>
        @csrf
        @method('PUT')
        <input type="hidden" name="editing_user_id" id="editingUserId" value="{{ old('editing_user_id') }}">

        <!-- Header -->
        <div class="modal-header text-white" style="background-color:#5c2f02;">
          <h5 class="modal-title fw-semibold d-flex align-items-center gap-2" id="editUserModalLabel">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 640 640">
              <path d="M535.6 85.7C513.7 63.8 478.3 63.8 456.4 85.7L432 110.1L529.9 208L554.3 183.6C576.2 161.7 576.2 126.3 554.3 104.4L535.6 85.7zM236.4 305.7C230.3 311.8 225.6 319.3 222.9 327.6L193.3 416.4C190.4 425 192.7 434.5 199.1 441C205.5 447.5 215 449.7 223.7 446.8L312.5 417.2C320.7 414.5 328.2 409.8 334.4 403.7L496 241.9L398.1 144L236.4 305.7zM160 128C107 128 64 171 64 224L64 480C64 533 107 576 160 576L416 576C469 576 512 533 512 480L512 384C512 366.3 497.7 352 480 352C462.3 352 448 366.3 448 384L448 480C448 497.7 433.7 512 416 512L160 512C142.3 512 128 497.7 128 480L128 224C128 206.3 142.3 192 160 192L256 192C273.7 192 288 177.7 288 160C288 142.3 273.7 128 256 128L160 128z"/>
            </svg>
            Edit User Information
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Body -->
        <div class="modal-body px-4 py-3 bg-light">
          <div class="row g-3">

            {{-- Username --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold">Username</label>
              <input type="text" name="username" id="editUsername"
                  class="form-control @error('username') is-invalid @enderror"
                  value="{{ old('username') }}" required>
              @error('username')
                  <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Email --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" id="editEmail"
                  class="form-control @error('email') is-invalid @enderror"
                  value="{{ old('email') }}" required>
              @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- First Name --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold">First Name</label>
              <input type="text" name="f_name" id="editFName"
                  class="form-control @error('f_name') is-invalid @enderror"
                  value="{{ old('f_name') }}"
                  pattern="[A-Za-z]+"
                  title="Only letters are allowed, no spaces or symbols."
                  required>
              @error('f_name')
                  <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Last Name --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold">Last Name</label>
              <input type="text" name="l_name" id="editLName"
                  class="form-control @error('l_name') is-invalid @enderror"
                  value="{{ old('l_name') }}"
                  pattern="[A-Za-z]+"
                  title="Only letters are allowed, no spaces or symbols."
                  required>
              @error('l_name')
                  <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Phone --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold">Phone</label>
              <input type="text" name="phone" id="editPhone"
                  class="form-control @error('phone') is-invalid @enderror"
                  value="{{ old('phone') }}"
                  placeholder="09XXXXXXXXX">
              @error('phone')
                  <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Address --}}
            <div class="col-md-6">
              <label class="form-label fw-semibold">Address</label>
              <input type="text" name="address" id="editAddress"
                  class="form-control @error('address') is-invalid @enderror"
                  value="{{ old('address') }}" required>
              @error('address')
                  <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Status --}}
            <div class="col-md-6" style="margin-top:20px;">
              <label class="form-label fw-semibold">Status</label>
              <select name="status" id="editStatus"
                  class="form-select @error('status') is-invalid @enderror">
                  <option value="1">Active</option>
                  <option value="0">Inactive</option>
              </select>
              @error('status')
                  <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer border-0 bg-light">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn text-white rounded-pill px-4" style="background-color:#5c2f02;">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>


@push('scripts')
<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        pageLength: 10,
        order: [[0, 'desc']],
        columnDefs: [{ orderable: false, targets: [8] }],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ users",
            info: "Showing _START_–_END_ of _TOTAL_ users"
        }
    });

    // Populate modal
    $('#editUserModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var id = button.data('id');
    var username = button.data('username');
    var email = button.data('email');
    var phone = button.data('phone');
    var f_name = button.data('f_name');
    var l_name = button.data('l_name');
    var address = button.data('address');
    var status = button.data('status');

    $('#editUsername').val(username);
    $('#editEmail').val(email);
    $('#editPhone').val(phone);
    $('#editFName').val(f_name);
    $('#editLName').val(l_name);
    $('#editAddress').val(address);
    $('#editStatus').val(status);
    $('#editingUserId').val(id);

    $('#editUserForm').attr('action', '/admin/users/' + id);
});

});

@if ($errors->any())
document.addEventListener('DOMContentLoaded', function() {
    var editId = "{{ old('editing_user_id') }}";
    if (editId) {
        var modal = new bootstrap.Modal(document.getElementById('editUserModal'));
        modal.show();
        $('#editUserForm').attr('action', '/admin/users/' + editId);
    }
});
@endif
</script>
@endpush
@endsection
