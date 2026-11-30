<?php

namespace App\Services;

use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Compile system report statistics for the administrator.
     */
    public static function compile(string $from, string $to): array
    {
        $range = function ($query, string $table) use ($from, $to) {
            return $query->whereBetween(DB::raw("DATE({$table}.created_at)"), [$from, $to]);
        };

        return [
            'from' => $from,
            'to' => $to,
            'total_requests' => $range(DocumentRequest::query(), 'document_requests')->count(),
            'approved_requests' => $range(DocumentRequest::query(), 'document_requests')->where('status', 'approved')->count(),
            'completed_requests' => $range(DocumentRequest::query(), 'document_requests')->where('status', 'completed')->count(),
            'rejected_requests' => $range(DocumentRequest::query(), 'document_requests')->where('status', 'rejected')->count(),
            'pending_requests' => $range(DocumentRequest::query(), 'document_requests')->where('status', 'pending')->count(),
            // Payments are filtered through the owning document request's
            // creation date, so the join is required for the raw column ref.
            'verified_revenue' => (float) $range(Payment::query()->join('document_requests', 'document_requests.id', '=', 'payments.document_request_id'), 'document_requests')->where('payments.status', 'verified')->sum('payments.amount'),
            'new_students' => $range(Student::query(), 'students')->count(),
            'by_document_type' => $range(DocumentRequest::query(), 'document_requests')
                ->select('document_types.name', DB::raw('COUNT(*) as total'))
                ->join('document_types', 'document_types.id', '=', 'document_requests.document_type_id')
                ->whereBetween(DB::raw('DATE(document_requests.created_at)'), [$from, $to])
                ->groupBy('document_types.name')
                ->orderByDesc('total')
                ->get(),
            'monthly' => $range(DocumentRequest::query(), 'document_requests')
                ->select(DB::raw(self::monthExpression('document_requests.created_at').' as month'), DB::raw('COUNT(*) as total'))
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
        ];
    }

    /**
     * A 'YYYY-MM' expression that works on both MySQL and SQLite.
     */
    private static function monthExpression(string $column): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "strftime('%Y-%m', {$column})",
            default => "DATE_FORMAT({$column}, '%Y-%m')",
        };
    }
}
