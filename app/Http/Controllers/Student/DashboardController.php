<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard.
     */
    public function index(Request $request): View
    {
        $student = $request->user()->student;

        if (!$student) {
            abort(403, 'Student profile not found.');
        }

        $totalRequests = $student->documentRequests()->count();
        $pendingRequests = $student->documentRequests()->where('status', 'pending')->count();
        $processingRequests = $student->documentRequests()->where('status', 'processing')->count();
        $completedRequests = $student->documentRequests()->where('status', 'completed')->count();

        $recentRequests = $student->documentRequests()
            ->with('documentType')
            ->latest()
            ->take(5)
            ->get();

        // Unread notifications badge count
        $unreadNotifications = $request->user()->unreadNotifications()->count();

        return view('student.dashboard', compact(
            'student',
            'totalRequests',
            'pendingRequests',
            'processingRequests',
            'completedRequests',
            'recentRequests',
            'unreadNotifications'
        ));
    }
}
