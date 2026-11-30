<?php

namespace App\Services;

use App\Models\DocumentRequest;

class ReferenceNumberService
{
    /**
     * Generate the next unique reference number (e.g. REQ-2026-000123).
     */
    public static function next(): string
    {
        $year = now()->format('Y');

        $count = DocumentRequest::whereYear('created_at', $year)->count() + 1;

        return sprintf('REQ-%s-%06d', $year, $count);
    }
}
