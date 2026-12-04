<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Lightweight JSON endpoint for student auto-sync polling.
 * Returns ONLY the polling student's own request statuses — no other
 * student's data is ever exposed. Used by public/js/student-sync.js.
 */
class RequestStatusController extends Controller
{
    public function statuses(Request $request): JsonResponse
    {
        $student = $request->user()->student;

        if (! $student) {
            return response()->json(['requests' => []]);
        }

        $rows = DocumentRequest::where('student_id', $student->id)
            ->with('documentType:id,name')
            ->orderByDesc('id')
            ->limit(50)
            ->get(['id', 'reference_no', 'status', 'admin_remarks', 'updated_at']);

        $requests = [];

        foreach ($rows as $row) {
            $requests[$row->reference_no] = [
                'id' => $row->id,
                'status' => $row->status,
                'remarks' => $row->admin_remarks,
                'document' => $row->documentType?->name,
                'updated_at' => $row->updated_at?->format('M d, Y h:i A'),
                'ready_for_claiming' => in_array($row->status, ['ready_for_release', 'completed'], true),
            ];
        }

        return response()->json([
            'requests' => $requests,
            'unread_notifications' => $request->user()->unreadNotifications()->count(),
        ]);
    }
}
