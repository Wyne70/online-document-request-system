@extends('layouts.admin')

@section('title', 'Pending Requests')
@section('header', 'Pending Requests')

@section('content')

<div class="page-heading">
    <h1>Pending Requests</h1>
    <p>Requests awaiting payment verification and approval.</p>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Reference No.</th>
                <th>Student</th>
                <th>Document Type</th>
                <th>Payment</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
                @php $payment = $request->payments->first(); @endphp
                <tr>
                    <td><x-ref-copy :ref="$request->reference_no" /></td>
                    <td>{{ $request->student?->user?->name ?? '—' }}</td>
                    <td>{{ $request->documentType?->name ?? '—' }}</td>
                    <td>
                        @if ($payment)
                            <span class="status-badge st-{{ strtolower($payment->status) }}">
                                {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                            </span>
                        @else
                            <span class="status-badge st-pending">No Payment</span>
                        @endif
                    </td>
                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('admin.requests.show', $request->id) }}" class="btn btn-sm btn-primary">Review</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        <strong>No pending requests.</strong>
                        <p>All caught up! There are no requests awaiting review.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $requests->links() }}</div>

@endsection
