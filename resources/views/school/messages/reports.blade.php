@extends('layouts.school')

@section('title', 'Campaign Reports - Message Center')

@section('styles')
<style>
    .report-tabs {
        display: flex;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 24px;
    }
    .report-tab-item {
        padding: 12px 24px;
        font-weight: 600;
        font-size: 14px;
        color: #64748b;
        text-decoration: none;
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
        transition: all 0.15s ease;
    }
    .report-tab-item:hover {
        color: #0f172a;
    }
    .report-tab-item.active {
        color: #3b82f6;
        border-bottom-color: #3b82f6;
    }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Campaign Reports & Logs</h5>
                <p class="text-secondary small mb-0">Track and monitor the status of SMS, WhatsApp, Email, and Push Notification campaigns dispatched to users.</p>
            </div>
        </div>
    </div>

    <!-- Tabs Selection -->
    <div class="col-12">
        <div class="report-tabs">
            <a href="{{ route('school.messages.reports', ['type' => 'messages']) }}" class="report-tab-item {{ $queryType === 'messages' ? 'active' : '' }}">
                <i class="bi bi-chat-left-dots-fill me-2"></i>SMS, WhatsApp & Emails
            </a>
            <a href="{{ route('school.messages.reports', ['type' => 'notifications']) }}" class="report-tab-item {{ $queryType === 'notifications' ? 'active' : '' }}">
                <i class="bi bi-bell-fill me-2"></i>Push Notifications
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <form action="{{ route('school.messages.reports') }}" method="GET" class="row g-3 align-items-end">
                <input type="hidden" name="type" value="{{ $queryType }}">
                
                @if($queryType === 'messages')
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">CAMPAIGN TYPE</label>
                        <select name="message_type" class="form-select form-control-modern" onchange="this.form.submit()">
                            <option value="">All Channels</option>
                            <option value="sms" {{ request('message_type') === 'sms' ? 'selected' : '' }}>SMS</option>
                            <option value="whatsapp" {{ request('message_type') === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                            <option value="email" {{ request('message_type') === 'email' ? 'selected' : '' }}>Email</option>
                        </select>
                    </div>
                @endif

                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">DELIVERY STATUS</label>
                    <select name="status" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent / Delivered</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary w-100 py-2.5 fw-bold"><i class="bi bi-funnel me-2"></i>Apply Filters</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Table -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        @if($queryType === 'notifications')
                            <tr>
                                <th style="width: 150px;">Title</th>
                                <th>Notification Body</th>
                                <th style="width: 120px;">Receiver</th>
                                <th style="width: 120px;">Sender</th>
                                <th style="width: 100px;">Status</th>
                                <th style="width: 160px;">Date & Time</th>
                            </tr>
                        @else
                            <tr>
                                <th style="width: 100px;">Channel</th>
                                <th style="width: 180px;">Recipient</th>
                                <th style="width: 120px;">Receiver</th>
                                <th>Message content</th>
                                <th style="width: 120px;">Sender</th>
                                <th style="width: 100px;">Status</th>
                                <th style="width: 160px;">Date & Time</th>
                            </tr>
                        @endif
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            @if($queryType === 'notifications')
                                <tr>
                                    <td class="fw-bold text-dark">{{ $log->title }}</td>
                                    <td>
                                        <p class="mb-0 text-secondary small text-truncate-2" title="{{ $log->message }}" style="max-width: 400px;">
                                            {{ $log->message }}
                                        </p>
                                    </td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($log->receiver_type) }}</span></td>
                                    <td class="small text-secondary">{{ $log->sender->name ?? 'System' }}</td>
                                    <td>
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>SENT</span>
                                    </td>
                                    <td class="small text-muted">{{ $log->created_at->format('Y-m-d h:i A') }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td>
                                        @if($log->type === 'sms')
                                            <span class="badge bg-info text-white"><i class="bi bi-chat-left-text me-1"></i>SMS</span>
                                        @elseif($log->type === 'whatsapp')
                                            <span class="badge bg-success"><i class="bi bi-whatsapp me-1"></i>WhatsApp</span>
                                        @else
                                            <span class="badge bg-purple text-white" style="background-color: #9333ea;"><i class="bi bi-envelope me-1"></i>Email</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold text-dark small">{{ $log->recipient }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($log->receiver_type) }}</span>
                                    </td>
                                    <td>
                                        @if($log->subject)
                                            <div class="fw-bold text-dark small mb-1">{{ $log->subject }}</div>
                                        @endif
                                        <p class="mb-0 text-secondary small text-truncate-2" title="{{ $log->message }}" style="max-width: 400px; white-space: pre-line;">
                                            {{ $log->message }}
                                        </p>
                                    </td>
                                    <td class="small text-secondary">{{ $log->sender->name ?? 'System' }}</td>
                                    <td>
                                        @if($log->status === 'sent')
                                            <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>SENT</span>
                                        @else
                                            <span class="badge bg-danger" title="{{ $log->error_message }}"><i class="bi bi-exclamation-circle-fill me-1"></i>FAILED</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">{{ $log->created_at->format('Y-m-d h:i A') }}</td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4 text-secondary small">No campaign dispatch logs recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="mt-4 d-flex justify-content-end">
                {{ $logs->appends(request()->input())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
