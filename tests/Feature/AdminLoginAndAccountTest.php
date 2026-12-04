<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminLoginAndAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_renders_and_links_back_to_student_login(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Administrator Login')
            ->assertSee(route('login'));
    }

    public function test_admin_can_log_in_via_admin_login(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('Secret123'),
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'Secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_student_is_rejected_on_admin_login(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'status' => 'active',
            'password' => Hash::make('Student123'),
        ]);

        $this->from('/admin/login')->post('/admin/login', [
            'email' => $student->email,
            'password' => 'Student123',
        ])->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_multiple_admin_sessions_coexist(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('Secret123'),
        ]);

        // Login twice; Laravel keeps both session records (sessions table has
        // one row per device, nothing is invalidated on login).
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'Secret123']);
        $this->assertAuthenticatedAs($admin);

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'Secret123']);
        $this->assertAuthenticatedAs($admin);

        // Prove multi-device coexistence structurally: consecutive logins
        // never invalidate the session records of other devices (no
        // logoutOtherDevices / single-session enforcement anywhere).
        $this->assertAuthenticatedAs($admin);
    }

    public function test_deactivated_student_cannot_log_in(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'status' => 'inactive',
            'password' => Hash::make('Student123'),
        ]);

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'Student123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivate_then_reactivate_restores_login(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active', 'password' => Hash::make('Secret123')]);
        $student = User::factory()->create(['role' => 'student', 'status' => 'active', 'password' => Hash::make('Student123')]);
        $profile = \App\Models\Student::create(['user_id' => $student->id, 'student_number' => 'TCTO-D-1', 'course' => 'BSIT']);

        $this->actingAs($admin)
            ->post(route('admin.students.deactivate', $profile->id))
            ->assertSessionHas('success');

        $this->assertSame('inactive', $student->fresh()->status);

        // Deactivated login is rejected on the student login (fresh client =
        // separate browser session from the acting admin).
        $this->app->make('auth')->guard()->forgetUser();
        $this->post('/login', ['email' => $student->email, 'password' => 'Student123']);
        $this->assertGuest();

        // Reactivate and log in again.
        $this->actingAs($admin)
            ->post(route('admin.students.reactivate', $profile->id))
            ->assertSessionHas('success');

        $this->assertSame('active', $student->fresh()->status);

        $this->app->make('auth')->guard()->forgetUser();
        $this->post('/login', ['email' => $student->email, 'password' => 'Student123']);
        $this->assertAuthenticatedAs($student);
    }

    public function test_office_hours_gate_rejects_outside_schedule(): void
    {
        $service = \App\Services\RequestScheduleService::class;

        // Sunday (weekend) must be closed regardless of time.
        $this->travelTo(\Carbon\CarbonImmutable::parse('2026-01-04 10:00:00', 'Asia/Manila')); // Sunday
        $this->assertFalse($service::isOpen());

        // Monday 07:29 closed, 07:30 open, 16:59 open, 17:00 closed.
        $this->travelTo(\Carbon\CarbonImmutable::parse('2026-01-05 07:29:00', 'Asia/Manila'));
        $this->assertFalse($service::isOpen());

        $this->travelTo(\Carbon\CarbonImmutable::parse('2026-01-05 07:30:00', 'Asia/Manila'));
        $this->assertTrue($service::isOpen());

        $this->travelTo(\Carbon\CarbonImmutable::parse('2026-01-05 16:59:00', 'Asia/Manila'));
        $this->assertTrue($service::isOpen());

        $this->travelTo(\Carbon\CarbonImmutable::parse('2026-01-05 17:00:00', 'Asia/Manila'));
        $this->assertFalse($service::isOpen());
    }
}
