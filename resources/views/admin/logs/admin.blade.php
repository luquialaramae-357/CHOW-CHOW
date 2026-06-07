@extends('layouts.admin')

@section('title', 'Admin Activity Logs')

@section('content')
<div class="card card-outline-primary">
    <div class="card-header bg-dark text-white">Admin Activity Logs</div>

    <div class="card-body">
        <div class="table-responsive m-t-10">
            <table class="table table-hover table-bordered" id="adminLogsTable">
                <thead>
                    <tr>
                        <th style="width: 120px;">Username</th>
                        <th style="width: 120px;">Action</th>
                        <th>Description</th>
                        <th style="width: 140px;">IP Address</th>
                        <th style="width: 140px;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->admin->username ?? 'Unknown' }}</td>
                        <td><span class="badge bg-primary">{{ $log->action }}</span></td>
                        <td class="ellipsis" title="{{ $log->description }}">{{ $log->description }}</td>
                        <td>{{ $log->ip_address }}</td>
                        <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No logs found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    td.ellipsis {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: pointer;
    }

    #adminLogsTable thead th {
        background-color: #5c2f02 !important;
        color: #fff !important;
    }

    .badge.bg-primary {
        background-color: #724315;
        color: #fff;
    }
</style>

@push('scripts')
<script>
$(function() {
    if ($.fn.DataTable) { $('#adminLogsTable').DataTable(); }
    $('[title]').tooltip();
});
</script>
@endpush
@endsection
