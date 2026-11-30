<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admin_pages_render(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $pages = [
            '/admin/dashboard',
            '/admin/requests',
            '/admin/requests/pending',
            '/admin/payments',
            '/admin/document-types',
            '/admin/document-types/create',
            '/admin/students',
            '/admin/users',
            '/admin/reports',
            '/admin/audit-logs',
            '/admin/settings',
        ];

        foreach ($pages as $page) {
            $response = $this->actingAs($admin)->get($page);
            $this->assertSame(200, $response->status(), "Page failed: {$page}");
        }

        // CSV export returns a streamed CSV response, not a view.
        $csv = $this->actingAs($admin)->get('/admin/reports?export=csv');
        $this->assertSame(200, $csv->getStatusCode());
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));
    }

    public function test_all_student_pages_render(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $user->student()->create(['student_number' => '2026-5555', 'course' => 'BSCS']);

        $pages = [
            '/student/dashboard',
            '/student/requests',
            '/student/requests/create',
            '/student/requests/history',
            '/student/payments/upload',
            '/student/notifications',
            '/student/profile',
        ];

        foreach ($pages as $page) {
            $response = $this->actingAs($user)->get($page);
            $this->assertSame(200, $response->status(), "Page failed: {$page}");
        }
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/login', '/register'] as $page) {
            $this->get($page)->assertStatus(200);
        }
    }
}
