@extends('layouts.school')

@section('title', 'Audit Logs')

@section('content')
<div class="row animate-slide-up">
    <div class="col-12">
        <div class="card-modern p-0 overflow-hidden">
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Timestamp</th>
                            <th>User</th>
                            <th>Module</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th class="pe-4">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="ps-4 text-muted small">
                                    <div class="fw-medium text-dark">{{ $log->created_at->format('M d, Y') }}</div>
                                    <div style="font-size: 11px;">{{ $log->created_at->format('h:i A') }}</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 32px; height: 32px; font-size: 12px;">
                                            {{ substr($log->user ? $log->user->name : 'Sys', 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 13px;">{{ $log->user ? $log->user->name : 'System' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">{{ $log->module }}</span>
                                </td>
                                <td>
                                    @php
                                        $actionColor = 'secondary';
                                        if(in_array(strtolower($log->action), ['create', 'add', 'insert', 'login'])) $actionColor = 'success';
                                        elseif(in_array(strtolower($log->action), ['update', 'edit', 'modify'])) $actionColor = 'primary';
                                        elseif(in_array(strtolower($log->action), ['delete', 'remove', 'destroy', 'logout'])) $actionColor = 'danger';
                                    @endphp
                                    <span class="badge bg-{{ $actionColor }}-subtle text-{{ $actionColor }} px-2 py-1">{{ strtoupper($log->action) }}</span>
                                </td>
                                <td>
                                    <div class="text-muted text-wrap" style="max-width: 350px; font-size: 13px;">{{ $log->description ?? '-' }}</div>
                                </td>
                                <td class="pe-4 text-muted small">
                                    <code>{{ $log->ip_address ?? 'Unknown' }}</code>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted"><i class="bi bi-clock-history fs-1 d-block mb-3"></i>No audit logs recorded yet.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($logs->hasPages())
            <div class="p-3 border-top border-light bg-white">
                {{ $logs->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
