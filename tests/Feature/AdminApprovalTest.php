<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminApprovalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private DocumentRequest $documentRequest;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);

        $student = User::factory()->create(['role' => 'student']);
        $student->student()->create(['student_number' => '2026-3000', 'course' => 'BSCS']);

        $documentType = DocumentType::create([
            'name' => 'Certificate of Registration (COR)',
            'processing_fee' => 30,
            'processing_days' => 2,
            'is_active' => true,
        ]);

        $this->documentRequest = DocumentRequest::create([
            'reference_no' => 'REQ-2026-009999',
            'student_id' => $student->student->id,
            'document_type_id' => $documentType->id,
            'purpose' => 'Admin workflow test',
            'quantity' => 1,
        ]);
    }

    public function test_admin_can_verify_payment(): void
    {
        $payment = $this->documentRequest->payments()->create([
            'amount' => 30,
            'payment_method' => 'online',
            'receipt_path' => 'receipts/test.png',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post("/admin/payments/{$payment->id}/verify", [
            'remarks' => 'Valid receipt',
        ]);

        $response->assertRedirect(route('admin.payments.index'));

        $payment->refresh();
        $this->assertSame('verified', $payment->status);
        $this->assertSame($this->admin->id, $payment->verified_by);
        $this->assertNotNull($payment->verified_at);

        // Audit log entry should be recorded.
        $this->assertDatabaseHas('audit_logs', ['action' => 'payment_verified']);

        // The student should be notified.
        $this->assertTrue(
            $this->documentRequest->student->user->notifications()->count() > 0
        );
    }

    public function test_admin_cannot_verify_payment_without_receipt_reason_on_rejection(): void
    {
        $payment = $this->documentRequest->payments()->create([
            'amount' => 30,
            'payment_method' => 'online',
            'receipt_path' => 'receipts/test.png',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post("/admin/payments/{$payment->id}/reject", []);

        $response->assertSessionHasErrors('remarks');
    }

    public function test_admin_can_approve_request(): void
    {
        $response = $this->actingAs($this->admin)->post("/admin/requests/{$this->documentRequest->id}/approve", [
            'remarks' => 'Requirements complete',
        ]);

        $response->assertRedirect();

        $this->documentRequest->refresh();
        $this->assertSame('approved', $this->documentRequest->status);
        $this->assertNotNull($this->documentRequest->processed_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'request_approved']);
    }

    public function test_admin_rejection_requires_a_reason(): void
    {
        $response = $this->actingAs($this->admin)->post("/admin/requests/{$this->documentRequest->id}/reject", []);

        $response->assertSessionHasErrors('remarks');
    }

    public function test_admin_can_update_processing_status_and_notify_readiness(): void
    {
        $this->documentRequest->update(['status' => 'approved']);

        $response = $this->actingAs($this->admin)->post("/admin/requests/{$this->documentRequest->id}/status", [
            'status' => 'ready_for_release',
        ]);

        $response->assertRedirect();

        $this->documentRequest->refresh();
        $this->assertSame('ready_for_release', $this->documentRequest->status);

        // Student should receive a "document ready" notification.
        $notifications = $this->documentRequest->student->user->notifications;
        $this->assertTrue($notifications->contains(fn ($n) => ($n->data['title'] ?? '') === 'Document Ready for Release'));
    }

    public function test_admin_dashboard_shows_real_statistics(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('totalRequests', 1);
        $response->assertViewHas('pendingRequests', 1);
    }

    public function test_document_type_management_crud_works(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/document-types', [
            'name' => 'Certificate of Honorable Dismissal',
            'description' => 'Test document',
            'processing_fee' => 75,
            'processing_days' => 5,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.document-types.index'));

        $documentType = DocumentType::where('name', 'Certificate of Honorable Dismissal')->first();
        $this->assertNotNull($documentType);
        $this->assertSame(75.0, (float) $documentType->processing_fee);

        // Update
        $response = $this->actingAs($this->admin)->put("/admin/document-types/{$documentType->id}", [
            'name' => 'Certificate of Honorable Dismissal',
            'description' => 'Updated description',
            'processing_fee' => 80,
            'processing_days' => 4,
            'is_active' => false,
        ]);

        $response->assertRedirect();
        $this->assertSame(80.0, (float) $documentType->fresh()->processing_fee);
        $this->assertFalse($documentType->fresh()->is_active);

        // Duplicate names should be rejected.
        $response = $this->actingAs($this->admin)->post('/admin/document-types', [
            'name' => 'Certificate of Registration (COR)',
            'processing_fee' => 10,
            'processing_days' => 1,
            'is_active' => true,
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_admin_can_export_report_as_csv(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/reports?export=csv');

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));

        $content = $response->streamedContent();
        $this->assertStringContainsString('Total Requests', $content);
        $this->assertStringContainsString('Verified Revenue (PHP)', $content);
        $this->assertStringContainsString('Requests by Document Type', $content);
    }
}
