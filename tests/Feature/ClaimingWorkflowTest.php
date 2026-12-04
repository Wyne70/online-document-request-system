<?php

namespace Tests\Feature;

use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Models\User;
use App\Services\DocumentRequestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClaimingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_reference_number_format_and_uniqueness(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $studentUser = User::factory()->create(['role' => 'student']);
        $student = \App\Models\Student::create([
            'user_id' => $studentUser->id,
            'student_number' => 'TCTO-0001',
            'course' => 'BSIT',
        ]);
        $type = DocumentType::create(['name' => 'TOR', 'processing_fee' => 50, 'is_active' => true]);

        $this->actingAs($admin)->get(route('admin.claiming.search'))->assertOk();

        $a = DocumentRequestService::create($student, $type, 'purpose', 1);
        $b = DocumentRequestService::create($student, $type, 'purpose', 1);

        $this->assertMatchesRegularExpression('/^MSUTCTO-\d{4}-\d{6}$/', $a->reference_no);
        $this->assertNotSame($a->reference_no, $b->reference_no);

        // No duplicates in the whole table.
        $dupes = DocumentRequest::selectRaw('reference_no, COUNT(*) c')
            ->groupBy('reference_no')->havingRaw('c > 1')->count();
        $this->assertSame(0, $dupes);
    }

    public function test_release_workflow_records_releaser_and_blocks_duplicates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $studentUser = User::factory()->create(['role' => 'student']);
        $student = \App\Models\Student::create([
            'user_id' => $studentUser->id,
            'student_number' => 'TCTO-0002',
            'course' => 'BSIT',
        ]);
        $type = DocumentType::create(['name' => 'Diploma', 'processing_fee' => 100, 'is_active' => true]);
        $request = DocumentRequestService::create($student, $type, 'purpose', 1);

        $this->actingAs($admin); // Release records the authenticated admin.

        // A pending request can never be released.
        DocumentRequestService::updateStatus($request, 'released');
        $this->assertSame('pending', $request->fresh()->status);

        DocumentRequestService::approve($request);
        DocumentRequestService::updateStatus($request, 'ready_for_release');
        DocumentRequestService::updateStatus($request, 'released');

        $request->refresh();
        $this->assertSame('completed', $request->status);
        $this->assertNotNull($request->released_at);
        $this->assertSame($admin->id, $request->released_by);

        // Duplicate release attempt is a no-op and does not change the timestamp.
        $firstReleasedAt = $request->released_at;
        DocumentRequestService::updateStatus($request, 'released');
        $request->refresh();
        $this->assertTrue($firstReleasedAt->equalTo($request->released_at));
    }

    public function test_claim_search_shows_request_and_release_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $studentUser = User::factory()->create(['role' => 'student']);
        $student = \App\Models\Student::create([
            'user_id' => $studentUser->id,
            'student_number' => 'TCTO-0003',
            'course' => 'BSIT',
        ]);
        $type = DocumentType::create(['name' => 'Cert of Enrollment', 'processing_fee' => 30, 'is_active' => true]);
        $request = DocumentRequestService::create($student, $type, 'purpose', 1);

        DocumentRequestService::approve($request);
        DocumentRequestService::updateStatus($request, 'ready_for_release');

        $this->actingAs($admin)
            ->get(route('admin.claiming.search', ['reference_no' => $request->reference_no]))
            ->assertOk()
            ->assertSee($request->reference_no)
            ->assertSee('Mark as Released');
    }
}
