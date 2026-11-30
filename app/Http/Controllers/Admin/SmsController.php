<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\SmsLog;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmsController extends Controller
{
    /**
     * SMS notification history for administrators.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = SmsLog::with(['student.user', 'documentRequest.documentType'])
            ->latest();

        if ($status && in_array($status, [SmsLog::STATUS_PENDING, SmsLog::STATUS_SENT, SmsLog::STATUS_FAILED, SmsLog::STATUS_DELIVERED], true)) {
            $query->where('status', $status);
        }

        $logs = $query->paginate(15)->withQueryString();

        $counts = [
            'all'      => SmsLog::count(),
            'sent'     => SmsLog::where('status', SmsLog::STATUS_SENT)->count(),
            'delivered'=> SmsLog::where('status', SmsLog::STATUS_DELIVERED)->count(),
            'failed'   => SmsLog::where('status', SmsLog::STATUS_FAILED)->count(),
            'pending'  => SmsLog::where('status', SmsLog::STATUS_PENDING)->count(),
        ];

        return view('admin.sms.index', compact('logs', 'counts', 'status'));
    }

    /**
     * Retry a failed SMS safely (respects attempt limits and duplicate guards).
     */
    public function retry(SmsLog $sms)
    {
        if ($sms->status !== SmsLog::STATUS_FAILED) {
            return back()->with('error', 'Only failed SMS notifications can be retried.');
        }

        $updated = SmsService::retry($sms);

        if ($updated->status === SmsLog::STATUS_SENT) {
            return back()->with('success', 'SMS to ' . $updated->recipient . ' was sent successfully.');
        }

        return back()->with('error', 'SMS retry failed: ' . ($updated->provider_response ?: 'unknown error.'));
    }
}
