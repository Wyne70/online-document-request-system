<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\User;
use App\Services\DocumentRequestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RealTimeSyncTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(): array
    {
        $user = User::factory()->create(['role' => 'student']);
        $student = \App\Models\Student::create([
            'user_id' => $user->id,
            'student_number' => 'TCTO-RT-' . uniqid(),
            'course' => 'BSIT',
        ]);
        return [$user, $student];
    }

    public function test_statuses_endpoint_returns_only_own_requests(): void
    {
        [$userA, $studentA] = $this->makeStudent();
        [$userB, $studentB] = $this->makeStudent();

        $type = DocumentType::create(['name' => 'TOR', 'processing_fee' => 50, 'is_active' => true]);
        $reqA = DocumentRequestService::create($studentA, $type, 'purpose A', 1);
        $reqB = DocumentRequestService::create($studentB, $type, 'purpose B', 1);

        $this->actingAs($userA)
            ->getJson(route('student.requests.statuses'))
            ->assertOk()
            ->assertJsonPath('requests.' . $reqA->reference_no . '.status', 'pending')
            ->assertJsonMissing(['requests' => [$reqB->reference_no => []]]);
    }

    public function test_statuses_reflect_admin_status_change(): void
    {
        [$user, $student] = $this->makeStudent();
        $admin = User::factory()->create(['role' => 'admin']);
        $type = DocumentType::create(['name' => 'COR', 'processing_fee' => 30, 'is_active' => true]);
        $req = DocumentRequestService::create($student, $type, 'purpose', 1);

        $this->actingAs($admin);
        DocumentRequestService::approve($req);
        DocumentRequestService::updateStatus($req, 'ready_for_release');

        $this->actingAs($user)
            ->getJson(route('student.requests.statuses'))
            ->assertOk()
            ->assertJsonPath('requests.' . $req->reference_no . '.status', 'ready_for_release')
            ->assertJsonPath('requests.' . $req->reference_no . '.ready_for_claiming', true);
    }

    public function test_guests_cannot_access_statuses(): void
    {
        $this->getJson(route('student.requests.statuses'))->assertUnauthorized();
    }

    public function test_admin_search_finds_requests_by_reference_and_name(): void
    {
        [$user, $student] = $this->makeStudent();
        $admin = User::factory()->create(['role' => 'admin']);
        $type = DocumentType::create(['name' => 'Good Moral', 'processing_fee' => 20, 'is_active' => true]);
        $req = DocumentRequestService::create($student, $type, 'purpose', 1);

        $this->actingAs($admin)
            ->get(route('admin.requests.index', ['search' => $req->reference_no]))
            ->assertOk()
            ->assertSee($req->reference_no);

        $this->actingAs($admin)
            ->get(route('admin.requests.index', ['search' => $user->name]))
            ->assertOk()
            ->assertSee($req->reference_no);

        $this->actingAs($admin)
            ->get(route('admin.requests.index', ['document_type' => $type->id]))
            ->assertOk()
            ->assertSee($req->reference_no);

        // Search that matches nothing.
        $this->actingAs($admin)
            ->get(route('admin.requests.index', ['search' => 'zzz-no-match']))
            ->assertOk()
            ->assertSee('No requests found');
    }
}
