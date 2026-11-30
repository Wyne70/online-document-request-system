@extends('layouts.admin')

@section('title', 'SMS Notifications')
@section('header', 'SMS Notifications')

@section('content')

<div class="page-heading">
    <h1>SMS Notifications</h1>
    <p>History of automated SMS messages sent to students. Failed messages can be retried safely.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon si-primary"><x-icon name="activity" /></div>
        <div class="stat-body"><p>Total SMS</p><h2>{{ $counts['all'] }}</h2></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-completed"><x-icon name="check" /></div>
        <div class="stat-body"><p>Sent</p><h2>{{ $counts['sent'] }}</h2></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-completed"><x-icon name="check" /></div>
        <div class="stat-body"><p>Delivered</p><h2>{{ $counts['delivered'] }}</h2></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-rejected"><x-icon name="document" /></div>
        <div class="stat-body"><p>Failed</p><h2>{{ $counts['failed'] }}</h2></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-pending"><x-icon name="clock" /></div>
        <div class="stat-body"><p>Pending</p><h2>{{ $counts['pending'] }}</h2></div>
    </div>
</div>

<div class="toolbar">
    <div class="search-filters" style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="{{ route('admin.sms.index') }}" class="filter-chip {{ !$status ? 'active' : '' }}">All ({{ $counts['all'] }})</a>
        <a href="{{ route('admin.sms.index', ['status' => 'sent']) }}" class="filter-chip {{ $status === 'sent' ? 'active' : '' }}">Sent</a>
        <a href="{{ route('admin.sms.index', ['status' => 'delivered']) }}" class="filter-chip {{ $status === 'delivered' ? 'active' : '' }}">Delivered</a>
        <a href="{{ route('admin.sms.index', ['status' => 'failed']) }}" class="filter-chip {{ $status === 'failed' ? 'active' : '' }}">Failed</a>
        <a href="{{ route('admin.sms.index', ['status' => 'pending']) }}" class="filter-chip {{ $status === 'pending' ? 'active' : '' }}">Pending</a>
    </div>
</div>

<div class="dash-card">
    <div class="table-scroll">
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Recipient</th>
                    <th>Student</th>
                    <th>Document Request</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Sent At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td><strong>{{ $log->recipient }}</strong></td>
                        <td>{{ $log->student?->user?->name ?? '—' }}</td>
                        <td>
                            @if ($log->documentRequest)
                                <a href="{{ route('admin.requests.show', $log->documentRequest->id) }}">{{ $log->documentRequest->reference_no }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td style="max-width:280px">
                            <details>
                                <summary style="cursor:pointer;color:var(--magenta);font-weight:600">View message</summary>
                                <span class="small" style="display:block;margin-top:6px;line-height:1.6">{{ $log->message }}</span>
                                @if ($log->provider_response)
                                    <span class="small muted" style="display:block;margin-top:4px">Provider: {{ $log->provider_response }}</span>
                                @endif
                                <span class="small muted" style="display:block">Attempts: {{ $log->attempts }}</span>
                            </details>
                        </td>
                        <td><x-status-badge :status="$log->status" /></td>
                        <td class="muted">{{ $log->sent_at?->format('M d, Y h:i A') ?? '—' }}</td>
                        <td>
                            @if ($log->status === \App\Models\SmsLog::STATUS_FAILED)
                                <form action="{{ route('admin.sms.retry', $log->id) }}" method="POST" data-loading>
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline" title="Retry this SMS">Retry</button>
                                </form>
                            @else
                                <span class="muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="dash-empty">
                            <div class="empty-arch" aria-hidden="true"><x-icon name="arch" /></div>
                            <strong>No SMS notifications yet.</strong>
                            <p>SMS messages are sent automatically when a document request is marked Ready for Release.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:18px">{{ $logs->links() }}</div>

@endsection
