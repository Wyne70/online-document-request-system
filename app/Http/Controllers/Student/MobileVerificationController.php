<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

/**
 * SMS OTP verification of the student's registered mobile number.
 *
 * Flow: request OTP (SMS with 6-digit code) → confirm code → number is
 * marked verified. Codes expire after 10 minutes; 5 attempts per code;
 * 3 code requests per 10 minutes per student (anti-abuse).
 */
class MobileVerificationController extends Controller
{
    private const CODE_TTL_SECONDS = 600;
    private const MAX_ATTEMPTS = 5;
    private const REQUEST_LIMIT = 3;

    /** Send an OTP to the student's registered mobile number. */
    public function send(Request $request)
    {
        $student = $request->user()->student;
        abort_unless($student, 403, 'Student profile not found.');

        $mobile = $student->contact_number;

        if (!$mobile || SmsService::normalizeNumber($mobile) === '') {
            return back()->with('error', 'Please save a valid Philippine mobile number in your profile first.');
        }

        $throttleKey = 'otp-request:' . $request->user()->id;

        if (RateLimiter::tooManyAttempts($throttleKey, self::REQUEST_LIMIT)) {
            return back()->with('error', 'Too many verification requests. Please try again later.');
        }

        RateLimiter::hit($throttleKey, self::CODE_TTL_SECONDS);

        $code = (string) random_int(100000, 999999);

        Cache::put($this->codeKey($request), [
            'code' => $code,
            'mobile' => SmsService::normalizeNumber($mobile),
            'attempts' => 0,
        ], self::CODE_TTL_SECONDS);

        // Send via the real SMS pipeline (queued, logged, duplicate-safe).
        $log = SmsService::sendOtp(
            student: $student,
            recipient: SmsService::normalizeNumber($mobile),
            code: $code
        );

        if ($log && $log->status === 'sent') {
            return back()->with('success', 'A 6-digit verification code was sent to ' . $mobile . '. It expires in 10 minutes.');
        }

        return back()->with('error', 'Could not send the verification code right now. Please try again later.');
    }

    /** Confirm the OTP and mark the number as verified. */
    public function confirm(Request $request)
    {
        $student = $request->user()->student;
        abort_unless($student, 403, 'Student profile not found.');

        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.digits' => 'Please enter the 6-digit code.',
        ]);

        $data = Cache::get($this->codeKey($request));

        if (!$data) {
            return back()->with('error', 'The verification code has expired. Please request a new one.');
        }

        if (($data['attempts'] ?? 0) >= self::MAX_ATTEMPTS) {
            Cache::forget($this->codeKey($request));
            return back()->with('error', 'Too many incorrect attempts. Please request a new code.');
        }

        if (!hash_equals((string) $data['code'], $validated['code'])) {
            $data['attempts']++;
            Cache::put($this->codeKey($request), $data, self::CODE_TTL_SECONDS);
            return back()->with('error', 'Incorrect code. Please try again.');
        }

        // Code correct — only valid for the number it was sent to.
        if (SmsService::normalizeNumber((string) $student->contact_number) !== $data['mobile']) {
            Cache::forget($this->codeKey($request));
            return back()->with('error', 'Your mobile number changed. Please request a new code.');
        }

        $student->forceFill(['mobile_verified_at' => now()])->save();
        Cache::forget($this->codeKey($request));
        RateLimiter::clear('otp-request:' . $request->user()->id);

        return back()->with('success', 'Your mobile number has been verified successfully. You will now receive SMS notifications.');
    }

    private function codeKey(Request $request): string
    {
        return 'mobile-otp:' . $request->user()->id;
    }
}
