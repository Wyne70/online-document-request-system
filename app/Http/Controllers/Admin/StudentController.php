<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * List all registered students with search.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $students = Student::with('user')
            ->withCount('documentRequests')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('student_number', 'like', "%{$search}%")
                        ->orWhere('course', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.students.index', compact('students', 'search'));
    }

    /**
     * Show one student's profile and request history.
     */
    public function show($id): View
    {
        $student = Student::with(['user', 'documentRequests.documentType'])
            ->findOrFail($id);

        return view('admin.students.show', compact('student'));
    }

    /**
     * Update a student's academic record.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'course' => ['required', 'string', 'max:100'],
            'year_level' => ['nullable', 'string', 'max:20'],
            'college' => ['nullable', 'string', 'max:150'],
            'contact_number' => ['nullable', 'string', 'max:30'],
        ]);

        $old = $student->only(['course', 'year_level', 'college', 'contact_number']);

        $student->update($validated);

        AuditLogService::record($student, 'student_updated', "Updated record of student {$student->student_number}", $old, $student->only(['course', 'year_level', 'college', 'contact_number']));

        return back()->with('success', "Student {$student->student_number} updated successfully.");
    }

    /**
     * Deactivate a student account (blocks login, keeps all records).
     */
    public function deactivate(Request $request, $id)
    {
        $student = Student::with('user')->findOrFail($id);
        $user = $student->user;

        if (! $user || $user->role !== 'student') {
            return back()->with('error', 'Only student accounts can be deactivated.');
        }

        if ($user->status === 'inactive') {
            return back()->with('error', "Student {$student->student_number} is already deactivated.");
        }

        $old = ['status' => $user->status];
        $user->update(['status' => 'inactive']);

        AuditLogService::record($student, 'student_deactivated', "Deactivated student account {$student->student_number} ({$user->email})", $old, ['status' => 'inactive']);

        return back()->with('success', "Student {$student->student_number} ({$user->name}) has been deactivated. They can no longer log in. All records are preserved.");
    }

    /**
     * Reactivate a previously deactivated student account.
     */
    public function reactivate(Request $request, $id)
    {
        $student = Student::with('user')->findOrFail($id);
        $user = $student->user;

        if (! $user || $user->role !== 'student') {
            return back()->with('error', 'Only student accounts can be reactivated.');
        }

        if ($user->status === 'active') {
            return back()->with('error', "Student {$student->student_number} is already active.");
        }

        $old = ['status' => $user->status];
        $user->update(['status' => 'active']);

        AuditLogService::record($student, 'student_reactivated', "Reactivated student account {$student->student_number} ({$user->email})", $old, ['status' => 'active']);

        return back()->with('success', "Student {$student->student_number} ({$user->name}) has been reactivated and can log in again.");
    }
}
