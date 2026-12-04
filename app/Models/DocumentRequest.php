<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_no',
        'student_id',
        'document_type_id',
        'purpose',
        'quantity',
        'status',
        'admin_remarks',
        'processed_at',
        'released_at',
        'released_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'processed_at' => 'datetime',
            'released_at' => 'datetime',
        ];
    }

    /**
     * A document request belongs to one student.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * A document request belongs to one document type.
     */
    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    /**
     * A document request can have multiple payment records.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function smsLogs(): HasMany
    {
        return $this->hasMany(SmsLog::class);
    }

    /** Administrator who released the document (audit trail). */
    public function releasedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'released_by');
    }
}