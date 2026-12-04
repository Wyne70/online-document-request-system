<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword as ResetNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_link_is_sent_and_rate_limited(): void
    {
        Notification::fake();
        $user = User::factory()->create(['role' => 'student']);

        $this->post('/forgot-password', ['email' => $user->email]);
        Notification::assertSentTo($user, ResetNotification::class);

        // 3 requests are allowed per email per window; the 4th is blocked.
        for ($i = 0; $i < 3; $i++) {
            $this->post('/forgot-password', ['email' => $user->email]);
        }
        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('error');
    }

    public function test_unknown_email_gets_neutral_response(): void
    {
        $this->post('/forgot-password', ['email' => 'nobody@example.test'])
            ->assertSessionHas('success'); // Never reveals account existence.
    }

    public function test_full_reset_flow_and_token_invalidation(): void
    {
        $user = User::factory()->create(['role' => 'student', 'password' => Hash::make('OldPass123')]);

        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPass123',
            'password_confirmation' => 'NewPass123',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('NewPass123', $user->fresh()->password));
        $this->assertFalse(Hash::check('OldPass123', $user->fresh()->password));

        // Token cannot be reused.
        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'Another123',
            'password_confirmation' => 'Another123',
        ])->assertSessionHas('error');
        $this->assertTrue(Hash::check('NewPass123', $user->fresh()->password));
    }

    public function test_expired_or_invalid_token_rejected(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->post('/reset-password', [
            'token' => 'bogus-token',
            'email' => $user->email,
            'password' => 'NewPass123',
            'password_confirmation' => 'NewPass123',
        ])->assertSessionHas('error');
    }
}
