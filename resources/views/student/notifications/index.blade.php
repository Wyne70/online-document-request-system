@extends('layouts.student')

@section('title', 'Notifications')
@section('header', 'Notifications')

@section('content')

<div class="page-heading">
    <h1>Notifications</h1>
    <p>Updates about your requests, payments, and documents.</p>
</div>

<div class="toolbar">
    <span class="filter-chip {{ auth()->user()->unreadNotifications->count() ? 'active' : '' }}" style="cursor:default">
        {{ auth()->user()->unreadNotifications->count() }} unread
    </span>
    @if (auth()->user()->unreadNotifications->count())
        <form action="{{ route('student.notifications.read-all') }}" method="POST" data-loading>
            @csrf
            <button type="submit" class="btn btn-sm btn-outline">Mark All as Read</button>
        </form>
    @endif
</div>

@forelse($notifications as $notification)
    @php $data = $notification->data; @endphp
    <div class="list-card {{ $notification->unread() ? 'unread' : '' }}">
        <div>
            <div class="notif-title" style="display:flex;align-items:center;gap:8px">
                @if ($notification->unread())<span class="badge-dot" aria-label="Unread"></span>@endif
                {{ $data['title'] ?? 'Notification' }}
            </div>
            <div class="notif-body">{{ $data['message'] ?? '' }}</div>
            <div class="notif-time">{{ $notification->created_at->format('M d, Y h:i A') }}</div>
        </div>
        @if ($notification->unread())
            <form action="{{ route('student.notifications.read', $notification->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline">Mark as Read</button>
            </form>
        @endif
    </div>
@empty
    <div class="card">
        <div class="empty-state">
            <div class="empty-icon" aria-hidden="true">🔔</div>
            <strong>No notifications yet.</strong>
            <p>You will receive updates here when your requests are processed.</p>
        </div>
    </div>
@endforelse

<div class="pagination">{{ $notifications->links() }}</div>

@endsection
