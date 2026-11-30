<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentTypeController extends Controller
{
    /**
     * List all document types.
     */
    public function index(): View
    {
        $documentTypes = DocumentType::withCount('documentRequests')
            ->orderBy('name')
            ->get();

        return view('admin.document-types.index', compact('documentTypes'));
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        return view('admin.document-types.create');
    }

    /**
     * Store a new document type.
     */
    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $documentType = DocumentType::create($validated);

        AuditLogService::record($documentType, 'document_type_created', "Created document type {$documentType->name}", null, $documentType->only(['name', 'processing_fee', 'processing_days', 'is_active']));

        return redirect()
            ->route('admin.document-types.index')
            ->with('success', "Document type {$documentType->name} created successfully.");
    }

    /**
     * Show the edit form.
     */
    public function edit($id): View
    {
        $documentType = DocumentType::findOrFail($id);

        return view('admin.document-types.edit', compact('documentType'));
    }

    /**
     * Update an existing document type.
     */
    public function update(Request $request, $id)
    {
        $documentType = DocumentType::findOrFail($id);

        $validated = $this->validated($request, $documentType->id);

        $old = $documentType->only(['name', 'description', 'processing_fee', 'processing_days', 'is_active']);

        $documentType->update($validated);

        AuditLogService::record($documentType, 'document_type_updated', "Updated document type {$documentType->name}", $old, $documentType->only(['name', 'processing_fee', 'processing_days', 'is_active']));

        return redirect()
            ->route('admin.document-types.index')
            ->with('success', "Document type {$documentType->name} updated successfully.");
    }

    /**
     * Toggle a document type between active and inactive.
     */
    public function toggle($id)
    {
        $documentType = DocumentType::findOrFail($id);

        $documentType->update(['is_active' => !$documentType->is_active]);

        AuditLogService::record($documentType, 'document_type_toggled', ($documentType->is_active ? 'Activated' : 'Deactivated') . " document type {$documentType->name}");

        return back()->with('success', "Document type {$documentType->name} " . ($documentType->is_active ? 'activated' : 'deactivated') . '.');
    }

    /**
     * Validation rules shared by store/update.
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $unique = $ignoreId ? "unique:document_types,name,{$ignoreId}" : 'unique:document_types,name';

        return $request->validate([
            'name' => ['required', 'string', 'max:150', $unique],
            'description' => ['nullable', 'string', 'max:1000'],
            'processing_fee' => ['required', 'numeric', 'min:0', 'max:999999'],
            'processing_days' => ['required', 'integer', 'min:1', 'max:365'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
