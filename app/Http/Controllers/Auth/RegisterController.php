<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Display the student registration page.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Register a new student.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'student_number' => [
                'required',
                'string',
                'max:50',
                'unique:students,student_number',
            ],
            'course' => ['required', 'string', 'max:100'],
            'year_level' => ['nullable', 'string', 'max:20'],
            'college' => ['nullable', 'string', 'max:150'],
            // Philippine mobile number, format-validated and normalized so
            // 09171234567 / +639171234567 / 639171234567 are all the same.
            'contact_number' => [
                'nullable', 'string', 'max:30',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (empty($value)) {
                        return;
                    }
                    $normalized = \App\Services\SmsService::normalizeNumber((string) $value);

                    if ($normalized === '') {
                        $fail('Please enter a valid Philippine mobile number (e.g. 09171234567 or +639171234567).');
                        return;
                    }

                    // Duplicate check across ALL formats of the same number.
                    $exists = \App\Models\Student::query()
                        ->get()
                        ->contains(fn ($s) => \App\Services\SmsService::normalizeNumber((string) $s->contact_number) === $normalized);

                    if ($exists) {
                        $fail('This mobile number is already registered to another account.');
                    }
                },
            ],
        ]);

        // Normalize the mobile number to canonical 09XXXXXXXXX before storing.
        if (!empty($validated['contact_number'])) {
            $validated['contact_number'] = \App\Services\SmsService::normalizeNumber($validated['contact_number']);
        }

        DB::transaction(function () use ($validated) {

            // Create the student user account.
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            // Assign the student role securely.
            $user->forceFill([
                'role' => 'student',
            ])->save();

            // Create the student's academic profile.
            // Fire-and-forget: administrators are told about the new account
            // (no personal data in the push payload).
            \App\Services\AdminNotificationService::newRegistration($user);

            $user->student()->create([
                'student_number' => $validated['student_number'],
                'course' => $validated['course'],
                'year_level' => $validated['year_level'] ?? null,
                'college' => $validated['college'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
            ]);
        });

        return redirect()
            ->route('login')
            ->with('success', 'Your student account has been created successfully. You can now log in.');
    }
}