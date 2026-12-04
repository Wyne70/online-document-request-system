<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Services\DocumentRequestService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin-only claim verification: search an exact reference number, review
 * the request, and mark the document as released (with confirmation).
 * No public exposure — this is only reachable by authenticated admins.
 */
class ClaimVerificationController extends Controller
{
    /** Search form + result. */
    public function search(Request $request): View
    {
        $reference = trim((string) $request->query('reference_no', ''));
        $found = null;

        if ($reference !== '') {
            $found = DocumentRequest::with(['student.user', 'documentType', 'payments'])
                ->where('reference_no', $reference)
                ->first();
        }

        return view('admin.claiming.search', [
            'reference' => $reference,
            'found' => $found,
        ]);
    }

    /** Mark a ready document as released (records who released it). */
    public function release(Request $request)
    {
        $validated = $request->validate([
            'reference_no' => ['required', 'string', 'max:30'],
        ]);

        $documentRequest = DocumentRequest::where('reference_no', trim($validated['reference_no']))->first();

        if (! $documentRequest) {
            return back()->with('error', 'No request found with that reference number.');
        }

        if ($documentRequest->status === 'completed' && $documentRequest->released_at) {
            return back()->with('error', "Request {$documentRequest->reference_no} was already released on {$documentRequest->released_at->format('M d, Y h:i A')}. Duplicate release prevented.");
        }

        if (! in_array($documentRequest->status, ['approved', 'processing', 'ready_for_release', 'completed'], true)) {
            return back()->with('error', "Request {$documentRequest->reference_no} is not ready for claiming (status: {$documentRequest->status}).");
        }

        DocumentRequestService::updateStatus($documentRequest, 'released');

        return redirect()
            ->route('admin.claiming.search', ['reference_no' => $documentRequest->reference_no])
            ->with('success', "Document {$documentRequest->reference_no} released successfully. Release recorded.");
    }
}
