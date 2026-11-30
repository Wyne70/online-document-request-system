@extends('layouts.student')

@section('title', 'Student Dashboard')
@section('header', 'Dashboard')

@section('content')

<div class="dash-welcome">
    <div class="welcome-text">
        <span class="welcome-kicker">Student Portal</span>
        <h1>Welcome, {{ auth()->user()->name }} 👋</h1>
        <p>Manage your academic document requests — submit new requests, upload payment receipts, and track progress in real time.</p>
    </div>
    <div class="welcome-actions">
        <a href="{{ route('student.requests.create') }}" class="btn btn-white">
            <x-icon name="plus" width="16" height="16" /> Request a Document
        </a>
    </div>
</div>

{{-- Student info panel --}}
<div class="dash-card" style="margin-bottom: clamp(18px, 3vw, 28px)">
    <div class="dash-card-head">
        <h2><x-icon name="user" /> My Academic Profile</h2>
        <a href="{{ route('student.profile.index') }}" class="view-all">View Profile →</a>
    </div>
    <div class="dash-card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,170px),1fr));gap:14px">
            <div class="detail-item" style="background:var(--dash-bg);border-color:var(--dash-border)">
                <span>Student Number</span>
                <strong>{{ $student->student_number }}</strong>
            </div>
            <div class="detail-item" style="background:var(--dash-bg);border-color:var(--dash-border)">
                <span>Course</span>
                <strong>{{ $student->course }}</strong>
            </div>
            <div class="detail-item" style="background:var(--dash-bg);border-color:var(--dash-border)">
                <span>Year Level</span>
                <strong>{{ $student->year_level ?? 'Not specified' }}</strong>
            </div>
            <div class="detail-item" style="background:var(--dash-bg);border-color:var(--dash-border)">
                <span>Notifications</span>
                <strong style="{{ $unreadNotifications ? 'color:var(--dash-primary)' : '' }}">{{ $unreadNotifications }} unread</strong>
            </div>
        </div>
    </div>
</div>

{{-- Request progress --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon si-primary"><x-icon name="document" /></div>
        <div class="stat-body">
            <p>Total Requests</p>
            <h2>{{ $totalRequests }}</h2>
            <div class="stat-progress"><span style="--w:100%"></span></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-pending"><x-icon name="clock" /></div>
        <div class="stat-body">
            <p>Pending</p>
            <h2>{{ $pendingRequests }}</h2>
            <div class="stat-progress"><span style="--w:{{ $totalRequests ? round($pendingRequests / $totalRequests * 100) : 0 }}%"></span></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-processing"><x-icon name="activity" /></div>
        <div class="stat-body">
            <p>Processing</p>
            <h2>{{ $processingRequests }}</h2>
            <div class="stat-progress"><span style="--w:{{ $totalRequests ? round($processingRequests / $totalRequests * 100) : 0 }}%"></span></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-completed"><x-icon name="check" /></div>
        <div class="stat-body">
            <p>Completed</p>
            <h2>{{ $completedRequests }}</h2>
            <div class="stat-progress"><span style="--w:{{ $totalRequests ? round($completedRequests / $totalRequests * 100) : 0 }}%"></span></div>
        </div>
    </div>
</div>

{{-- Arch divider --}}
<div class="dash-divider" aria-hidden="true"><x-icon name="arch" /></div>

{{-- Push notification settings --}}
<div class="dash-card" style="margin-bottom: clamp(18px, 3vw, 28px)">
    <div class="dash-card-head">
        <h2><x-icon name="bell" /> Push Notifications</h2>
        <span data-fcm-status style="font-size:.75rem;font-weight:700;color:var(--dash-muted)">Checking…</span>
    </div>
    <div class="dash-card-body" style="display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between">
        <p style="margin:0;max-width:60ch;font-size: clamp(0.8rem, 1vw, 0.9rem); color: var(--dash-muted); line-height:1.6">
            Receive instant updates on your document requests — approvals, payment verification, and release notices — directly on this device, even when the portal is closed.
        </p>
        <button type="button" class="btn btn-primary" data-fcm-toggle data-fcm-state="off">
            <span data-fcm-label>Enable Notifications</span>
        </button>
    </div>
</div>

{{-- Notification list with unread badge --}}
<div class="dash-card" style="margin-bottom: clamp(18px, 3vw, 28px)">
    <div class="dash-card-head">
        <h2 style="position:relative">
            <x-icon name="bell" /> Notifications
            <span class="fcm-bell-badge" style="{{ $unreadNotifications ? '' : 'display:none' }}">{{ $unreadNotifications }}</span>
        </h2>
        <div style="display:flex;gap:14px;align-items:center">
            <a href="{{ route('student.notifications.index') }}" class="view-all">View All →</a>
            <form method="POST" action="{{ route('student.notifications.read-all') }}">
                @csrf
                <button type="submit" class="view-all" style="border:none;background:none;cursor:pointer">Mark all read</button>
            </form>
        </div>
    </div>
    <div class="dash-card-body" style="padding:0">
        @forelse(auth()->user()->notifications()->take(5) as $notification)
            <div class="fcm-notif-item {{ $notification->read_at ? '' : 'is-unread' }}">
                <div class="fcm-notif-dot" aria-hidden="true"></div>
                <div style="flex:1">
                    <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                    <p style="margin:2px 0 0;color:var(--dash-muted);font-size:.82rem">{{ $notification->data['message'] ?? '' }}</p>
                    <span style="font-size:.7rem;color:var(--dash-muted)">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
                @unless($notification->read_at)
                    <form method="POST" action="{{ route('student.notifications.read', $notification->id) }}">
                        @csrf
                        <button type="submit" class="fcm-mark-read" title="Mark as read">✓</button>
                    </form>
                @endunless
            </div>
        @empty
            <div class="fcm-notif-item" style="justify-content:center;text-align:center;color:var(--dash-muted)">
                <p style="margin:8px 0">No notifications yet.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- Latest SMS notification info (additional channel — status is always available here) --}}
@php $latestSms = auth()->user()->student->smsLogs()->latest()->first(); @endphp
@if ($latestSms)
    <div class="dash-card" style="margin-bottom: clamp(18px, 3vw, 28px)">
        <div class="dash-card-head">
            <h2><x-icon name="receipt" /> Latest SMS Notification</h2>
            <x-status-badge :status="$latestSms->status" />
        </div>
        <div class="dash-card-body" style="font-size: clamp(0.8rem, 1vw, 0.9rem); color: var(--dash-muted); line-height: 1.7">
            <p style="margin-bottom: 6px"><strong style="color: var(--dash-text)">To:</strong> {{ $latestSms->recipient }} · <strong style="color: var(--dash-text)">Sent:</strong> {{ $latestSms->sent_at?->format('M d, Y h:i A') ?? 'Pending' }}</p>
            <p>{{ $latestSms->message }}</p>
        </div>
    </div>
@endif

{{-- Recent requests --}}
<div class="dash-card">
    <div class="dash-card-head">
        <h2><x-icon name="history" /> Recent Requests</h2>
        <a href="{{ route('student.requests.index') }}" class="view-all">View All →</a>
    </div>
    <div class="table-scroll">
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Reference No.</th>
                    <th>Document Type</th>
                    <th>Date Requested</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentRequests as $request)
                    <tr>
                        <td><strong>{{ $request->reference_no }}</strong></td>
                        <td>{{ $request->documentType?->name ?? 'Unavailable' }}</td>
                        <td>{{ $request->created_at->format('M d, Y') }}</td>
                        <td>{{ $request->quantity }}</td>
                        <td><x-status-badge :status="$request->status" /></td>
                        <td><a href="{{ route('student.requests.show', $request->id) }}" class="btn btn-sm btn-outline">View</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="dash-empty">
                            <div class="empty-arch" aria-hidden="true"><x-icon name="arch" /></div>
                            <strong>No document requests yet.</strong>
                            <p>You have not submitted any academic document requests. Start by choosing the document you need.</p>
                            <a href="{{ route('student.requests.create') }}" class="btn btn-primary btn-sm">Submit Your First Request</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('styles')
<style>
    .fcm-bell-badge{display:inline-flex;align-items:center;justify-content:center;min-width:20px;height:20px;padding:0 6px;margin-left:8px;border-radius:999px;background:var(--magenta,#72003F);color:#fff;font-size:.7rem;font-weight:800;vertical-align:middle}
    .fcm-notif-item{display:flex;gap:12px;align-items:flex-start;padding:14px clamp(16px,2.5vw,24px);border-bottom:1px solid var(--dash-border,#eee)}
    .fcm-notif-item:last-child{border-bottom:none}
    .fcm-notif-item.is-unread{background:linear-gradient(90deg,rgba(160,0,90,.05),transparent 60%)}
    .fcm-notif-dot{width:8px;height:8px;margin-top:7px;border-radius:50%;background:transparent;flex-shrink:0}
    .fcm-notif-item.is-unread .fcm-notif-dot{background:var(--magenta,#72003F)}
    .fcm-mark-read{border:1px solid var(--dash-border,#ddd);background:none;border-radius:8px;width:28px;height:28px;cursor:pointer;color:var(--dash-muted);font-size:.8rem;flex-shrink:0}
    .fcm-mark-read:hover{border-color:var(--magenta,#72003F);color:var(--magenta,#72003F)}
    .fcm-toast{position:fixed;bottom:24px;right:24px;z-index:9999;max-width:min(420px,90vw);padding:14px 18px;border-radius:12px;color:#fff;font-size:.85rem;font-weight:600;box-shadow:0 10px 30px rgba(0,0,0,.25);opacity:0;transform:translateY(12px);transition:all .3s ease}
    .fcm-toast.is-visible{opacity:1;transform:translateY(0)}
    .fcm-toast--success{background:#1c7c40}
    .fcm-toast--error{background:#9c1f1f}
</style>
@endpush

@push('styles')
<style>
    .fcm-bell-badge{display:inline-flex;align-items:center;justify-content:center;min-width:20px;height:20px;padding:0 6px;margin-left:8px;border-radius:999px;background:var(--magenta,#72003F);color:#fff;font-size:.7rem;font-weight:800;vertical-align:middle}
    .fcm-notif-item{display:flex;gap:12px;align-items:flex-start;padding:14px clamp(16px,2.5vw,24px);border-bottom:1px solid var(--dash-border,#eee)}
    .fcm-notif-item:last-child{border-bottom:none}
    .fcm-notif-item.is-unread{background:linear-gradient(90deg,rgba(160,0,90,.05),transparent 60%)}
    .fcm-notif-dot{width:8px;height:8px;margin-top:7px;border-radius:50%;background:transparent;flex-shrink:0}
    .fcm-notif-item.is-unread .fcm-notif-dot{background:var(--magenta,#72003F)}
    .fcm-mark-read{border:1px solid var(--dash-border,#ddd);background:none;border-radius:8px;width:28px;height:28px;cursor:pointer;color:var(--dash-muted);font-size:.8rem;flex-shrink:0}
    .fcm-mark-read:hover{border-color:var(--magenta,#72003F);color:var(--magenta,#72003F)}
    .fcm-toast{position:fixed;bottom:24px;right:24px;z-index:9999;max-width:min(420px,90vw);padding:14px 18px;border-radius:12px;color:#fff;font-size:.85rem;font-weight:600;box-shadow:0 10px 30px rgba(0,0,0,.25);opacity:0;transform:translateY(12px);transition:all .3s ease}
    .fcm-toast.is-visible{opacity:1;transform:translateY(0)}
    .fcm-toast--success{background:#1c7c40}
    .fcm-toast--error{background:#9c1f1f}
</style>
@endpush

@endsection
