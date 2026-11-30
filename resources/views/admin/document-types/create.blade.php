@extends('layouts.admin')

@section('title', 'Add Document Type')
@section('header', 'Add Document Type')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Document Types', 'url' => route('admin.document-types.index')],
    ['label' => 'Add'],
]" />

<div class="page-heading">
    <h1>Add Document Type</h1>
    <p>Create a new academic document type with its fee and processing period.</p>
</div>

<div class="card" style="max-width:640px">
    <form action="{{ route('admin.document-types.store') }}" method="POST" data-loading>
        @csrf
        <div class="form-field" style="margin-bottom:16px">
            <label for="name">Name <span class="hint">(required, must be unique)</span></label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required maxlength="150"
                   class="{{ $errors->has('name') ? 'input-error' : '' }}">
            @error('name')<span class="error-text">{{ $message }}</span>@enderror
        </div>

        <div class="form-field" style="margin-bottom:16px">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="3" placeholder="Brief description of the document">{{ old('description') }}</textarea>
            @error('description')<span class="error-text">{{ $message }}</span>@enderror
        </div>

        <div class="form-grid">
            <div class="form-field">
                <label>Processing Fee (₱)</label>
                <input type="number" name="processing_fee" value="{{ old('processing_fee', 0) }}" min="0" step="0.01" required>
                @error('processing_fee')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="form-field">
                <label>Processing Days</label>
                <input type="number" name="processing_days" value="{{ old('processing_days', 3) }}" min="1" max="365" required>
                @error('processing_days')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-field" style="margin:16px 0">
            <label>Status</label>
            <select name="is_active">
                <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="actions-row">
            <button type="submit" class="btn btn-primary">Create Document Type</button>
            <a href="{{ route('admin.document-types.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

@endsection
