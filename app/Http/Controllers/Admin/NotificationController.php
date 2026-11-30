<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Send a custom notification to one student (or all students).
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['nullable', 'integer', 'exists:students,id'],
            'title' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $data = [
            'title' => $validated['title'],
            'message' => $validated['message'],
        ];

        if (!empty($validated['student_id'])) {
            $student = Student::with('user')->findOrFail($validated['student_id']);

            if ($student->user) {
                $student->user->notify(new \App\Notifications\RequestApproved($data));
            }

            $target = "student {$student->student_number}";
        } else {
            Student::with('user')->chunk(100, function ($students) use ($data) {
                foreach ($students as $student) {
                    $student->user?->notify(new \App\Notifications\RequestApproved($data));
                }
            });

            $target = 'all students';
        }

        AuditLogService::record(null, 'notification_sent', "Sent notification '{$validated['title']}' to {$target}");

        return back()->with('success', "Notification sent to {$target}.");
    }
}
