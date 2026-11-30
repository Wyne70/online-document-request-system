<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'processing_fee',
        'processing_days',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'processing_fee' => 'decimal:2',
            'processing_days' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * A document type can have many requests.
     */
    public function documentRequests(): HasMany
    {
        return $this->hasMany(DocumentRequest::class);
    }
}