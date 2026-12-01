<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Show the payment receipt upload form.
     */
    public function showUploadForm(Request $request): View
    {
        // Only requests that still need a valid receipt.
        $requests = $request->user()->student
            ->documentRequests()
            ->whereHas('payments', function ($query) {
                $query->whereIn('status', ['awaiting_receipt', 'rejected']);
            })
            ->with(['documentType', 'payments'])
            ->latest()
            ->get();

        return view('student.payments.upload', compact('requests'));
    }

    /**
     * Upload a payment receipt for one of the student's requests.
     */
    public function upload(Request $request)
    {
        $validated = $request->validate([
            'document_request_id' => ['required', 'integer'],
            'payment_method' => ['required', 'string', 'in:online,on_site'],
            'receipt' => [
                'required',
                'file',
                'max:5120', // 5 MB
                'mimes:jpg,jpeg,png,pdf,webp',
            ],
        ], [
            'receipt.max' => 'The receipt must not exceed 5 MB.',
            'receipt.mimes' => 'The receipt must be a JPG, PNG, WEBP image or PDF file.',
        ]);

        $student = $request->user()->student;

        // Ownership check: students may only pay for their own requests.
        $documentRequest = DocumentRequest::where('id', $validated['document_request_id'])
            ->where('student_id', $student?->id)
            ->firstOrFail();

        $payment = $documentRequest->payments()
            ->whereIn('status', ['awaiting_receipt', 'rejected'])
            ->first();

        if (!$payment) {
            return back()->with('error', 'This request does not have a payment awaiting a receipt.');
        }

        // Store privately (not in public/); access only through secured route.
        $path = $request->file('receipt')->store('receipts', 'private');

        $payment->update([
            'receipt_path' => $path,
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
            'admin_remarks' => null,
        ]);

        // Student + administrator push notifications (queued, after-commit).
        \App\Models\StudentNotification::receiptUploaded($documentRequest);
        \App\Services\AdminNotificationService::paymentUploaded($documentRequest);

        return redirect()
            ->route('student.requests.show', $documentRequest->id)
            ->with('success', 'Payment receipt uploaded successfully. It is now awaiting verification.');
    }

    /**
     * Securely stream a student's own payment receipt.
     */
    public function download(Request $request, int $id)
    {
        $documentRequest = DocumentRequest::findOrFail($id);

        abort_unless(
            $request->user()->student && $documentRequest->student_id === $request->user()->student->id,
            403,
            'You are not authorized to view this receipt.'
        );

        $payment = $documentRequest->payments()->whereNotNull('receipt_path')->where('receipt_path', '!=', '')->latest()->first();

        abort_unless($payment && Storage::disk('private')->exists($payment->receipt_path), 404, 'Receipt not found.');

        return Storage::disk('private')->response($payment->receipt_path);
    }
}
