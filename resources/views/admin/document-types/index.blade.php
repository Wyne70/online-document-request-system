@extends('layouts.admin')

@section('title', 'Document Types')
@section('header', 'Document Types')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Document Types'],
]" />

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap">
    <div>
        <h1>Academic Document Types</h1>
        <p>Manage document types, processing fees, and processing periods.</p>
    </div>
    <a href="{{ route('admin.document-types.create') }}" class="btn btn-primary">＋ Add Document Type</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Processing Fee</th>
                <th>Processing Days</th>
                <th>Requests</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documentTypes as $documentType)
                <tr>
                    <td>
                        <strong style="font-weight:600">{{ $documentType->name }}</strong><br>
                        <small style="color:var(--text-muted)">{{ \Illuminate\Support\Str::limit($documentType->description, 70) }}</small>
                    </td>
                    <td><strong style="color:var(--magenta-dark)">₱{{ number_format((float) $documentType->processing_fee, 2) }}</strong></td>
                    <td>{{ $documentType->processing_days }} day{{ $documentType->processing_days == 1 ? '' : 's' }}</td>
                    <td>{{ $documentType->document_requests_count }}</td>
                    <td>
                        <span class="status-badge {{ $documentType->is_active ? 'st-verified' : 'st-rejected' }}">
                            {{ $documentType->is_active ? '● Active' : '● Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <a href="{{ route('admin.document-types.edit', $documentType->id) }}" class="btn btn-sm btn-outline">Edit</a>
                            <x-notification
                                id="toggle-{{ $documentType->id }}"
                                :action="route('admin.document-types.toggle', $documentType->id)"
                                title="{{ $documentType->is_active ? 'Deactivate' : 'Activate' }} this document type?"
                                message="{{ $documentType->is_active ? 'Students will no longer be able to request this document.' : 'Students will be able to request this document again.' }}"
                                confirm-label="{{ $documentType->is_active ? 'Deactivate' : 'Activate' }}"
                                confirm-class="{{ $documentType->is_active ? 'btn-danger' : 'btn-success' }}"
                                class="btn btn-sm {{ $documentType->is_active ? 'btn-danger' : 'btn-success' }}"
                            >{{ $documentType->is_active ? 'Deactivate' : 'Activate' }}</x-notification>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        <div class="empty-icon" aria-hidden="true">🗂️</div>
                        <strong>No document types yet.</strong>
                        <p>Add your first academic document type to get started.</p>
                        <a href="{{ route('admin.document-types.create') }}" class="btn btn-primary btn-sm">Add Document Type</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
