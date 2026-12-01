@extends('layouts.admin')

@section('title', 'System Reports')
@section('header', 'System Reports')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Reports'],
]" />

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap">
    <div>
        <h1>System Reports</h1>
        <p>Request and payment statistics for a selected date range.</p>
    </div>
    <form method="GET" action="{{ route('admin.reports.index') }}">
        <input type="hidden" name="from" value="{{ $report['from'] }}">
        <input type="hidden" name="to" value="{{ $report['to'] }}">
        <input type="hidden" name="export" value="csv">
        <button type="submit" class="btn btn-outline btn-sm">⬇ Export CSV</button>
    </form>
</div>

<div class="card" style="margin-bottom:24px">
    <form method="GET" action="{{ route('admin.reports.index') }}" style="display:flex;gap:12px;align-items:end;flex-wrap:wrap" data-loading>
        <div class="form-field">
            <label>From</label>
            <input type="date" name="from" value="{{ $report['from'] }}" required>
        </div>
        <div class="form-field">
            <label>To</label>
            <input type="date" name="to" value="{{ $report['to'] }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Generate Report</button>
    </form>
    <form method="GET" action="{{ route('admin.reports.index') }}" style="margin-top:12px">
        <input type="hidden" name="from" value="{{ $report['from'] }}">
        <input type="hidden" name="to" value="{{ $report['to'] }}">
        <input type="hidden" name="export" value="csv">
        <button type="submit" class="btn btn-outline">⬇ Export CSV</button>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon si-total">📄</div><div><p>Total Requests</p><h2>{{ $report['total_requests'] }}</h2></div></div>
    <div class="stat-card"><div class="stat-icon si-pending">⏳</div><div><p>Pending</p><h2>{{ $report['pending_requests'] }}</h2></div></div>
    <div class="stat-card"><div class="stat-icon si-completed">✅</div><div><p>Completed</p><h2>{{ $report['completed_requests'] }}</h2></div></div>
    <div class="stat-card"><div class="stat-icon si-rejected" style="background:#fee2e2;color:#991b1b">✕</div><div><p>Rejected</p><h2>{{ $report['rejected_requests'] }}</h2></div></div>
    <div class="stat-card"><div class="stat-icon si-revenue">₱</div><div><p>Verified Revenue</p><h2>₱{{ number_format($report['verified_revenue'], 2) }}</h2></div></div>
    <div class="stat-card"><div class="stat-icon si-students">👥</div><div><p>New Students</p><h2>{{ $report['new_students'] }}</h2></div></div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%, 320px),1fr));gap:20px">
    <div class="card">
        <h2>Requests by Document Type</h2>
        @forelse($report['by_document_type'] as $row)
            <div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid #eef2f0;font-size:14px">
                <span>{{ $row->name }}</span><strong>{{ $row->total }}</strong>
            </div>
        @empty
            <div class="empty-state"><strong>No data.</strong></div>
        @endforelse
    </div>

    <div class="card">
        <h2>Requests by Month</h2>
        @forelse($report['monthly'] as $row)
            <div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid #eef2f0;font-size:14px">
                <span>{{ \Carbon\Carbon::parse($row->month . '-01')->format('F Y') }}</span><strong>{{ $row->total }}</strong>
            </div>
        @empty
            <div class="empty-state"><strong>No data.</strong></div>
        @endforelse
    </div>
</div>

@endsection
