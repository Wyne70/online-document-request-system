<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Services\DocumentRequestService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentRequestController extends Controller
{
    /**
     * Display the student's list of document requests.
     */
    public function index(Request $request): View
    {
        $query = $request->user()->student
            ->documentRequests()
            ->with(['documentType', 'payments']);

        // Optional status filter from the UI chips.
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $requests = $query->latest()->paginate(10)->withQueryString();

        return view('student.requests.index', compact('requests'));
    }

    /**
     * Show the form for creating a new document request.
     */
    public function create(): View
    {
        $documentTypes = DocumentType::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('student.requests.create', compact('documentTypes'));
    }

    /**
     * Store a newly submitted document request.
     */
    public function store(Request $request)
    {
        // Server-side office-hours enforcement (Asia/Manila, Mon–Fri 7:30–17:00).
        // Tracking, history, and admin processing are NOT restricted.
        if (! \App\Services\RequestScheduleService::isOpen()) {
            return back()
                ->withInput()
                ->with('error', \App\Services\RequestScheduleService::closedMessage()
                    . ' Next available: ' . \App\Services\RequestScheduleService::nextWindowLabel() . '.');
        }

        $validated = $request->validate([
            'document_type_id' => ['required', 'integer', 'exists:document_types,id,is_active,1'],
            'purpose' => ['required', 'string', 'min:5', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $student = $request->user()->student;

        if (!$student) {
            abort(403, 'Student profile not found.');
        }

        $documentType = DocumentType::findOrFail($validated['document_type_id']);

        $documentRequest = DocumentRequestService::create(
            $student,
            $documentType,
            $validated['purpose'],
            $validated['quantity']
        );

        return redirect()
            ->route('student.requests.show', $documentRequest->id)
            ->with('success', "Request {$documentRequest->reference_no} submitted successfully. Please upload your payment receipt.");
    }

    /**
     * Display the details of one of the student's own requests.
     */
    public function show(Request $request, int $id): View
    {
        $documentRequest = DocumentRequest::with(['documentType', 'payments.verifier'])->findOrFail($id);

        // Students may only view their own requests.
        abort_unless(
            $request->user()->student && (int) $documentRequest->student_id === (int) $request->user()->student->id,
            403,
            'You are not authorized to view this request.'
        );

        return view('student.requests.show', ['request' => $documentRequest]);
    }

    /**
     * Display the student's full request history with tracking status.
     */
    public function history(Request $request): View
    {
        $requests = $request->user()->student
            ->documentRequests()
            ->with('documentType')
            ->latest()
            ->get();

        return view('student.requests.history', compact('requests'));
    }
}
