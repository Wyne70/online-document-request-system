<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DocumentRequest;
use App\Models\Payment;
use App\Models\PushNotificationLog;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the administrator dashboard with real database statistics.
     */
    public function index(): View
    {
        $totalStudents = Student::count();
        $totalRequests = DocumentRequest::count();
        $pendingRequests = DocumentRequest::where('status', 'pending')->count();
        $pendingPayments = Payment::where('status', 'pending')->count();
        $verifiedPayments = Payment::where('status', 'verified')->count();
        $totalRevenue = Payment::where('status', 'verified')->sum('amount');
        $completedRequests = DocumentRequest::where('status', 'completed')->count();

        $recentRequests = DocumentRequest::with(['student.user', 'documentType'])
            ->latest()
            ->take(5)
            ->get();

        $recentActivities = AuditLog::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Push notification delivery records (queued/accepted/failed).
        $pushTotal = PushNotificationLog::count();
        $pushAccepted = PushNotificationLog::where('status', 'accepted')->count();
        $pushFailed = PushNotificationLog::where('status', 'failed')->count();
        $pushQueued = PushNotificationLog::where('status', 'queued')->count();
        $recentPushLogs = PushNotificationLog::with(['user', 'documentRequest'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalRequests',
            'pendingRequests',
            'pendingPayments',
            'verifiedPayments',
            'totalRevenue',
            'completedRequests',
            'recentRequests',
            'recentActivities',
            'pushTotal',
            'pushAccepted',
            'pushFailed',
            'pushQueued',
            'recentPushLogs'
        ));
    }
}
