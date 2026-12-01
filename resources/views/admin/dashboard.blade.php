@extends('layouts.admin')

@section('title', 'Administrator Dashboard')
@section('header', 'Dashboard')

@section('content')

<div class="dash-welcome">
    <div class="welcome-text">
        <span class="welcome-kicker">Administration</span>
        <h1>Administrator Dashboard</h1>
        <p>Overview of document requests, payment verifications, and student accounts across the system.</p>
    </div>
    <div class="dash-welcome-vine" aria-hidden="true">
        <x-motifs.vine :width="200" :height="120" style="opacity:.5" />
    </div>
    <div class="welcome-actions">
        <a href="{{ route('admin.requests.index', ['status' => 'pending']) }}" class="btn btn-outline" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.4)">
            <x-icon name="clock" width="15" height="15" /> Pending Requests
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="btn btn-white">
            <x-icon name="receipt" width="15" height="15" /> Verify Payments
        </a>
    </div>
</div>

{{-- Prominent pending actions --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon si-students"><x-icon name="users" /></div>
        <div class="stat-body">
            <p>Total Students</p>
            <h2>{{ $totalStudents }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-primary"><x-icon name="document" /></div>
        <div class="stat-body">
            <p>Total Requests</p>
            <h2>{{ $totalRequests }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-pending"><x-icon name="clock" /></div>
        <div class="stat-body">
            <p>Pending Requests</p>
            <h2>{{ $pendingRequests }}</h2>
            <div class="stat-progress"><span style="--w:{{ $totalRequests ? round($pendingRequests / $totalRequests * 100) : 0 }}%"></span></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-pending"><x-icon name="receipt" /></div>
        <div class="stat-body">
            <p>Payments to Verify</p>
            <h2>{{ $pendingPayments }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-completed"><x-icon name="check" /></div>
        <div class="stat-body">
            <p>Verified Payments</p>
            <h2>{{ $verifiedPayments }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-completed"><x-icon name="graduation" /></div>
        <div class="stat-body">
            <p>Completed Requests</p>
            <h2>{{ $completedRequests ?? 0 }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-revenue"><x-icon name="money" /></div>
        <div class="stat-body">
            <p>Total Revenue</p>
            <h2 style="font-size:clamp(1.15rem, 2.2vw, 1.6rem)">₱{{ number_format((float) $totalRevenue, 2) }}</h2>
        </div>
    </div>
</div>

{{-- Arch divider --}}
<div class="dash-divider" aria-hidden="true"><x-icon name="arch" /></div>

{{-- Recent requests --}}
<div class="dash-card" style="margin-bottom: clamp(18px, 3vw, 28px)">
    <div class="dash-card-head">
        <h2><x-icon name="document" /> Recent Document Requests</h2>
        <a href="{{ route('admin.requests.index') }}" class="view-all">View All →</a>
    </div>
    <div class="table-scroll">
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Reference No.</th>
                    <th>Student</th>
                    <th>Document Type</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentRequests as $request)
                    <tr>
                        <td><strong>{{ $request->reference_no }}</strong></td>
                        <td>{{ $request->student?->user?->name ?? '—' }}</td>
                        <td>{{ $request->documentType?->name ?? '—' }}</td>
                        <td>{{ $request->created_at->format('M d, Y') }}</td>
                        <td><x-status-badge :status="$request->status" /></td>
                        <td>
                            <a href="{{ route('admin.requests.show', $request->id) }}" class="btn btn-sm btn-outline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="dash-empty">
                            <div class="empty-arch" aria-hidden="true"><x-icon name="arch" /></div>
                            <strong>No document requests yet.</strong>
                            <p>Requests submitted by students will appear here.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Recent activity --}}
<div class="dash-card">
    <div class="dash-card-head">
        <h2><x-icon name="activity" /> Recent Administrator Activities</h2>
        <a href="{{ route('admin.audit-logs.index') }}" class="view-all">View All →</a>
    </div>
    <div class="table-scroll">
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Action</th>
                    <th>Description</th>
                    <th>User</th>
                    <th>Date &amp; Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentActivities ?? [] as $activity)
                    <tr>
                        <td><x-status-badge :status="$activity->action" :label="ucfirst(str_replace('_', ' ', $activity->action))" /></td>
                        <td>{{ \Illuminate\Support\Str::limit($activity->description ?? '—', 60) }}</td>
                        <td>{{ $activity->user?->name ?? 'System' }}</td>
                        <td style="color:var(--dash-muted)">{{ $activity->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="dash-empty">
                            <div class="empty-arch" aria-hidden="true"><x-icon name="arch" /></div>
                            <strong>No activities recorded yet.</strong>
                            <p>Administrator actions will be logged here.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Push notification delivery overview --}}
<div class="stats-grid" style="margin-bottom: clamp(18px, 3vw, 28px)">
    <div class="stat-card">
        <div class="stat-icon si-primary"><x-icon name="bell" /></div>
        <div class="stat-body">
            <p>Push Notifications Sent</p>
            <h2>{{ $pushTotal }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-completed"><x-icon name="check" /></div>
        <div class="stat-body">
            <p>Accepted by Firebase</p>
            <h2>{{ $pushAccepted }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-pending"><x-icon name="clock" /></div>
        <div class="stat-body">
            <p>Queued</p>
            <h2>{{ $pushQueued }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-pending"><x-icon name="activity" /></div>
        <div class="stat-body">
            <p>Failed</p>
            <h2>{{ $pushFailed }}</h2>
        </div>
    </div>
</div>

<div class="dash-card" style="margin-bottom: clamp(18px, 3vw, 28px)">
    <div class="dash-card-head">
        <h2><x-icon name="bell" /> Recent Push Notification Records</h2>
    </div>
    <div class="table-scroll">
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Recipient</th>
                    <th>Type</th>
                    <th>Title</th>
                    <th>Related Request</th>
                    <th>Status</th>
                    <th>Date &amp; Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPushLogs as $log)
                    <tr>
                        <td>{{ $log->user?->name ?? '—' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $log->type)) }}</td>
                        <td>{{ $log->title }}</td>
                        <td>{{ $log->documentRequest?->reference_no ?? '—' }}</td>
                        <td>
                            <x-status-badge :status="$log->status === 'accepted' ? 'completed' : ($log->status === 'failed' ? 'rejected' : 'pending')" :label="ucfirst($log->status)" />
                            @if ($log->error_message)
                                <span style="display:block;font-size:.7rem;color:#9c1f1f;margin-top:3px">{{ \Illuminate\Support\Str::limit($log->error_message, 60) }}</span>
                            @endif
                        </td>
                        <td style="color:var(--dash-muted)">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="dash-empty">
                            <div class="empty-arch" aria-hidden="true"><x-icon name="arch" /></div>
                            <strong>No push notification records yet.</strong>
                            <p>Records appear when students register devices and requests are updated.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Botanical vine tucked into the welcome banner's right edge (motif A) */
    .dash-welcome-vine{position:absolute;right:12px;bottom:-4px;pointer-events:none;z-index:0;opacity:.35}
    @media (max-width: 700px){ .dash-welcome-vine{display:none} }
</style>
@endpush
