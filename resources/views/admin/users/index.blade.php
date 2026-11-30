@extends('layouts.admin')

@section('title', 'User Accounts')
@section('header', 'User Accounts')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'User Accounts'],
]" />

<div class="page-heading">
    <h1>User Accounts</h1>
    <p>All registered accounts in the system.</p>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Audit Entries</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td><strong style="font-weight:600">{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="status-badge {{ $user->isAdmin() ? 'st-approved' : 'st-completed' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>{{ $user->audit_logs_count }}</td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        <div class="empty-icon" aria-hidden="true">🔑</div>
                        <strong>No user accounts found.</strong>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $users->links() }}</div>

@endsection
