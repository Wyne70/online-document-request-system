<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Services\DocumentRequestService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentRequestController extends Controller
{
    /**
     * Lightweight JSON poll endpoint for admin auto-refresh. Returns only
     * counts + the newest request's id so the desktop dashboard can detect
     * new mobile submissions without reloading the whole page.
     */
    public function counts(): \Illuminate\Http\JsonResponse
    {
        $latest = DocumentRequest::latest('id')->first(['id', 'reference_no']);

        return response()->json([
            'counts' => [
                'all'             => DocumentRequest::count(),
                'pending'         => DocumentRequest::where('status', 'pending')->count(),
                'approved'        => DocumentRequest::where('status', 'approved')->count(),
                'processing'      => DocumentRequest::where('status', 'processing')->count(),
                'ready_for_release' => DocumentRequest::where('status', 'ready_for_release')->count(),
                'completed'       => DocumentRequest::where('status', 'completed')->count(),
                'rejected'        => DocumentRequest::where('status', 'rejected')->count(),
            ],
            'latest_id' => $latest?->id,
            'latest_ref' => $latest?->reference_no,
            'pending_payments' => \App\Models\Payment::where('status', 'pending')->count(),
        ]);
    }

    /**
     * List all document requests (with optional status filter, document-type
     * filter, and search by reference number, student name or student number).
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $docType = $request->query('document_type');
        $search = trim((string) $request->query('search', ''));

        $query = DocumentRequest::with(['student.user', 'documentType'])
            ->latest();

        if ($status && in_array($status, ['pending', 'approved', 'processing', 'ready_for_release', 'completed', 'rejected'])) {
            $query->where('status', $status);
        }

        if ($docType) {
            $query->where('document_type_id', (int) $docType);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reference_no', 'like', "%{$search}%")
                    ->orWhereHas('student.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('student', fn ($s) => $s->where('student_number', 'like', "%{$search}%"));
            });
        }

        $documentTypes = \App\Models\DocumentType::orderBy('name')->get(['id', 'name']);

        $requests = $query->paginate(10)->withQueryString();
        $counts = [
            'all' => DocumentRequest::count(),
            'pending' => DocumentRequest::where('status', 'pending')->count(),
            'approved' => DocumentRequest::where('status', 'approved')->count(),
            'processing' => DocumentRequest::where('status', 'processing')->count(),
            'ready_for_release' => DocumentRequest::where('status', 'ready_for_release')->count(),
            'completed' => DocumentRequest::where('status', 'completed')->count(),
            'rejected' => DocumentRequest::where('status', 'rejected')->count(),
        ];

        return view('admin.requests.index', compact('requests', 'counts', 'status', 'documentTypes', 'search', 'docType'));
    }

    /**
     * List pending requests only.
     */
    public function pending(): View
    {
        $requests = DocumentRequest::with(['student.user', 'documentType', 'payments'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.requests.pending', compact('requests'));
    }

    /**
     * Show full details of one request.
     */
    public function show($id): View
    {
        $documentRequest = DocumentRequest::with([
            'student.user',
            'documentType',
            'payments.verifier',
        ])->findOrFail($id);

        return view('admin.requests.show', ['request' => $documentRequest]);
    }

    /**
     * Approve a request.
     */
    public function approve(Request $request, $id)
    {
        $documentRequest = DocumentRequest::findOrFail($id);

        $validated = $request->validate([
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        DocumentRequestService::approve($documentRequest, $validated['remarks'] ?? null);

        return back()->with('success', "Request {$documentRequest->reference_no} approved.");
    }

    /**
     * Reject a request with a mandatory reason.
     */
    public function reject(Request $request, $id)
    {
        $documentRequest = DocumentRequest::findOrFail($id);

        $validated = $request->validate([
            'remarks' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        DocumentRequestService::reject($documentRequest, $validated['remarks']);

        return back()->with('success', "Request {$documentRequest->reference_no} rejected.");
    }

    /**
     * Update the processing status of a request.
     */
    public function updateStatus(Request $request, $id)
    {
        $documentRequest = DocumentRequest::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:processing,ready_for_release,completed,released'],
        ]);

        DocumentRequestService::updateStatus($documentRequest, $validated['status']);

        return back()->with('success', "Status of {$documentRequest->reference_no} updated.");
    }
}
