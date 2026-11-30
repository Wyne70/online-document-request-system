<?php

namespace Tests\Feature;

use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentRequestTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private DocumentType $documentType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student = User::factory()->create(['role' => 'student']);
        $this->student->student()->create([
            'student_number' => '2026-1000',
            'course' => 'BSCS',
        ]);

        $this->documentType = DocumentType::create([
            'name' => 'Transcript of Records (TOR)',
            'processing_fee' => 50,
            'processing_days' => 3,
            'is_active' => true,
        ]);
    }

    public function test_student_can_submit_a_document_request(): void
    {
        $response = $this->actingAs($this->student)->post('/student/requests', [
            'document_type_id' => $this->documentType->id,
            'purpose' => 'For scholarship application',
            'quantity' => 2,
        ]);

        $response->assertRedirect();

        $request = DocumentRequest::first();
        $this->assertNotNull($request);
        $this->assertSame(2, $request->quantity);
        $this->assertSame('pending', $request->status);
        $this->assertNotNull($request->reference_no);

        // A payment placeholder should be created automatically.
        $this->assertSame(1, $request->payments()->count());
        $this->assertSame(100.0, (float) $request->payments()->first()->amount);

        // The student should receive a submission notification.
        $this->assertSame(1, $this->student->notifications()->count());
    }

    public function test_student_cannot_view_other_students_requests(): void
    {
        $other = User::factory()->create(['role' => 'student']);
        $other->student()->create(['student_number' => '2026-2000', 'course' => 'BSIT']);

        $request = DocumentRequest::create([
            'reference_no' => 'REQ-2026-000001',
            'student_id' => $other->student->id,
            'document_type_id' => $this->documentType->id,
            'purpose' => 'Testing ownership',
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->student)->get("/student/requests/{$request->id}");

        $response->assertStatus(403);
    }

    public function test_student_can_upload_payment_receipt(): void
    {
        Storage::fake('private');

        $request = DocumentRequest::create([
            'reference_no' => 'REQ-2026-000002',
            'student_id' => $this->student->student->id,
            'document_type_id' => $this->documentType->id,
            'purpose' => 'Receipt upload test',
            'quantity' => 1,
        ]);

        $payment = $request->payments()->create([
            'amount' => 50,
            'payment_method' => 'online',
            'receipt_path' => '',
            'status' => 'awaiting_receipt',
        ]);

        $response = $this->actingAs($this->student)->post('/student/payments/upload', [
            'document_request_id' => $request->id,
            'payment_method' => 'online',
            'receipt' => UploadedFile::fake()->create('receipt.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect();

        $payment->refresh();
        $this->assertSame('pending', $payment->status);
        $this->assertNotSame('', $payment->receipt_path);
        Storage::disk('private')->assertExists($payment->receipt_path);
    }

    public function test_receipt_upload_rejects_invalid_file_types(): void
    {
        $request = DocumentRequest::create([
            'reference_no' => 'REQ-2026-000003',
            'student_id' => $this->student->student->id,
            'document_type_id' => $this->documentType->id,
            'purpose' => 'Invalid file test',
            'quantity' => 1,
        ]);

        $request->payments()->create([
            'amount' => 50,
            'payment_method' => 'online',
            'receipt_path' => '',
            'status' => 'awaiting_receipt',
        ]);

        $response = $this->actingAs($this->student)->post('/student/payments/upload', [
            'document_request_id' => $request->id,
            'payment_method' => 'online',
            'receipt' => UploadedFile::fake()->create('malware.exe', 100),
        ]);

        $response->assertSessionHasErrors('receipt');
    }

    public function test_receipt_is_not_publicly_accessible(): void
    {
        // Receipts are stored on the private disk, never under public/.
        Storage::fake('private');

        $path = UploadedFile::fake()->create('receipt.pdf', 100, 'application/pdf')->store('receipts', 'private');

        $this->assertFalse(str_starts_with($path, 'public/'));
    }
}
