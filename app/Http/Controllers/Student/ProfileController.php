<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the student's profile and academic information.
     */
    public function index(Request $request): View
    {
        $student = $request->user()->student;

        abort_unless($student, 403, 'Student profile not found.');

        return view('student.profile.index', [
            'student' => $student,
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the student's contact/profile information.
     */
    public function update(Request $request)
    {
        $student = $request->user()->student;

        abort_unless($student, 403, 'Student profile not found.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Philippine mobile number: 09XXXXXXXXX, +639XXXXXXXXX, etc.
            'contact_number' => [
                'nullable', 'string', 'max:30',
                function (string $attribute, mixed $value, \Closure $fail) use ($student) {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $normalized = \App\Services\SmsService::normalizeNumber((string) $value);

                    if ($normalized === '') {
                        $fail('Please enter a valid Philippine mobile number (e.g. 09123456789 or +639123456789).');
                        return;
                    }

                    // Same number cannot be claimed by another account — all
                    // formats (09…, +63…, 63…) resolve to one canonical form.
                    $taken = \App\Models\Student::query()
                        ->where('id', '!=', $student->id)
                        ->get()
                        ->contains(fn ($s) => \App\Services\SmsService::normalizeNumber((string) $s->contact_number) === $normalized);

                    if ($taken) {
                        $fail('This mobile number is already registered to another account.');
                    }
                },
            ],
            'year_level' => ['nullable', 'string', 'max:20'],
            'college' => ['nullable', 'string', 'max:150'],
        ]);

        // Store normalized (09XXXXXXXXX) form.
        if (!empty($validated['contact_number'])) {
            $validated['contact_number'] = \App\Services\SmsService::normalizeNumber($validated['contact_number']);
        }

        DB::transaction(function () use ($request, $student, $validated) {
            $request->user()->update(['name' => $validated['name']]);

            $student->update([
                'contact_number' => $validated['contact_number'],
                'year_level' => $validated['year_level'],
                'college' => $validated['college'],
            ]);
        });

        return back()->with('success', 'Your profile has been updated successfully.');
    }

    /**
     * Update the student's account password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Your password has been changed successfully.');
    }
}
