<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    /**
     * Track one of the student's own requests by reference number.
     */
    public function track(Request $request)
    {
        $validated = $request->validate([
            'reference_no' => ['required', 'string', 'max:30'],
        ]);

        $documentRequest = DocumentRequest::where('reference_no', trim($validated['reference_no']))
            ->where('student_id', $request->user()->student?->id)
            ->with(['documentType', 'payments'])
            ->first();

        if (!$documentRequest) {
            return redirect()
                ->route('student.requests.history')
                ->with('error', 'No request found with that reference number.');
        }

        return redirect()
            ->route('student.requests.show', $documentRequest->id);
    }
}
