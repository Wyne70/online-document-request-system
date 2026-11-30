<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_loads_with_document_types(): void
    {
        DocumentType::create([
            'name' => 'Transcript of Records (TOR)',
            'processing_fee' => 50,
            'processing_days' => 3,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Transcript of Records');
        $response->assertSee('Login');
    }

    public function test_student_can_register_and_is_redirected_to_login(): void
    {
        $response = $this->post('/register', [
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'student_number' => '2026-0001',
            'course' => 'BSCS',
        ]);

        $response->assertRedirect(route('login'));

        $user = User::where('email', 'juan@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('student', $user->role);
        $this->assertNotNull($user->student);
        $this->assertSame('2026-0001', $user->student->student_number);
    }

    public function test_student_login_redirects_to_student_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $user->student()->create([
            'student_number' => '2026-0002',
            'course' => 'BSIT',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('student.dashboard'));
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_seeded_default_admin_can_login(): void
    {
        // Seed the admin with the ADMIN_* env vars neutralized, so the fixed
        // default credentials from AdminSeeder::DEFAULTS are used.
        $_ENV['ADMIN_NAME'] = null;
        $_ENV['ADMIN_EMAIL'] = null;
        $_ENV['ADMIN_PASSWORD'] = null;
        putenv('ADMIN_NAME');
        putenv('ADMIN_EMAIL');
        putenv('ADMIN_PASSWORD');

        $this->seed('Database\Seeders\AdminSeeder');

        $this->assertDatabaseHas('users', ['email' => 'admin@registry.test', 'role' => 'admin']);

        $response = $this->post('/login', [
            'email' => 'admin@registry.test',
            'password' => 'Admin@12345',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        // And the dashboard renders for them.
        $this->get('/admin/dashboard')->assertStatus(200);
    }

    public function test_students_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_admins_cannot_access_student_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/student/dashboard');

        $response->assertStatus(403);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/student/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }
}
