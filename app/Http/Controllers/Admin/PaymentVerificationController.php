<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentVerificationController extends Controller
{
    /**
     * List all payments with optional status filter.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = Payment::with(['documentRequest.student.user', 'documentRequest.documentType', 'verifier'])
            ->latest();

        if ($status && in_array($status, ['awaiting_receipt', 'pending', 'verified', 'rejected'])) {
            $query->where('status', $status);
        }

        $payments = $query->paginate(10)->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }

    /**
     * Show the receipt and verification form for one payment.
     */
    public function showVerify($id): View
    {
        $payment = Payment::with(['documentRequest.student.user', 'documentRequest.documentType', 'verifier'])
            ->findOrFail($id);

        return view('admin.payments.verify', ['payment' => $payment]);
    }

    /**
     * Securely stream a payment receipt for administrators only.
     */
    public function viewReceipt($id)
    {
        $payment = Payment::findOrFail($id);

        abort_unless($payment->receipt_path && Storage::disk('private')->exists($payment->receipt_path), 404, 'Receipt not found.');

        return Storage::disk('private')->response($payment->receipt_path);
    }

    /**
     * Verify a payment.
     */
    public function verify(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        PaymentVerificationService::verify($payment, $validated['remarks'] ?? null);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Payment verified successfully.');
    }

    /**
     * Reject a payment with a mandatory reason.
     */
    public function reject(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'remarks' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        PaymentVerificationService::reject($payment, $validated['remarks']);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Payment rejected.');
    }
}
