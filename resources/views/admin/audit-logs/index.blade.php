@extends('layouts.admin')

@section('title', 'Audit Logs')
@section('header', 'Audit Logs')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Audit Logs'],
]" />

<div class="page-heading">
    <h1>Audit Logs</h1>
    <p>Record of important administrative activities.</p>
</div>

<div class="toolbar">
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="{{ route('admin.audit-logs.index') }}" class="filter-chip {{ !$action ? 'active' : '' }}">All</a>
        @foreach($actions as $a)
            <a href="{{ route('admin.audit-logs.index', ['action' => $a]) }}"
               class="filter-chip {{ $action === $a ? 'active' : '' }}">
                {{ ucfirst(str_replace('_', ' ', $a)) }}
            </a>
        @endforeach
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Date &amp; Time</th>
                <th>User</th>
                <th>Action</th>
                <th>Description</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="muted">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                    <td>{{ $log->user?->name ?? 'System' }}</td>
                    <td>
                        <span class="status-badge st-processing">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span>
                    </td>
                    <td>{{ $log->description }}</td>
                    <td class="muted">{{ $log->ip_address ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        <div class="empty-icon" aria-hidden="true">🕘</div>
                        <strong>No audit logs yet.</strong>
                        <p>Administrative activities will be recorded here.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $logs->links() }}</div>

@endsection
