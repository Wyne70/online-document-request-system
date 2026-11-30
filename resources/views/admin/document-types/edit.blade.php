@extends('layouts.admin')

@section('title', 'Edit Document Type')
@section('header', 'Edit Document Type')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Document Types', 'url' => route('admin.document-types.index')],
    ['label' => 'Edit'],
]" />

<div class="page-heading">
    <h1>Edit: {{ $documentType->name }}</h1>
    <p>Update the document type details, fee, or processing period.</p>
</div>

<div class="card" style="max-width:640px">
    <form action="{{ route('admin.document-types.update', $documentType->id) }}" method="POST" data-loading>
        @csrf
        @method('PUT')

        <div class="form-field" style="margin-bottom:16px">
            <label for="name">Name <span class="hint">(required, must be unique)</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $documentType->name) }}" required maxlength="150"
                   class="{{ $errors->has('name') ? 'input-error' : '' }}">
            @error('name')<span class="error-text">{{ $message }}</span>@enderror
        </div>

        <div class="form-field" style="margin-bottom:16px">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="3">{{ old('description', $documentType->description) }}</textarea>
            @error('description')<span class="error-text">{{ $message }}</span>@enderror
        </div>

        <div class="form-grid">
            <div class="form-field">
                <label>Processing Fee (₱)</label>
                <input type="number" name="processing_fee" value="{{ old('processing_fee', $documentType->processing_fee) }}" min="0" step="0.01" required>
                @error('processing_fee')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="form-field">
                <label>Processing Days</label>
                <input type="number" name="processing_days" value="{{ old('processing_days', $documentType->processing_days) }}" min="1" max="365" required>
                @error('processing_days')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-field" style="margin:16px 0">
            <label>Status</label>
            <select name="is_active">
                <option value="1" {{ old('is_active', $documentType->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('is_active', $documentType->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="actions-row">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('admin.document-types.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

@endsection
