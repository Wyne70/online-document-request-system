<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display system reports for a date range.
     */
    public function index(Request $request): \Illuminate\Contracts\View\View|\Symfony\Component\HttpFoundation\StreamedResponse
    {
        $from = $request->query('from', now()->startOfMonth()->toDateString());
        $to = $request->query('to', now()->toDateString());

        // Sanitize dates to valid Y-m-d strings.
        $from = preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) ? $from : now()->startOfMonth()->toDateString();
        $to = preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) ? $to : now()->toDateString();

        $report = ReportService::compile($from, $to);

        if ($request->query('export') === 'csv') {
            return $this->exportCsv($report);
        }

        return view('admin.reports.index', ['report' => $report]);
    }

    /**
     * Stream the report as a CSV download.
     */
    private function exportCsv(array $report)
    {
        $filename = "report_{$report['from']}_to_{$report['to']}.csv";

        $rows = [
            ['Metric', 'Value'],
            ['Period', "{$report['from']} to {$report['to']}"],
            ['Total Requests', $report['total_requests']],
            ['Pending Requests', $report['pending_requests']],
            ['Approved Requests', $report['approved_requests']],
            ['Completed Requests', $report['completed_requests']],
            ['Rejected Requests', $report['rejected_requests']],
            ['Verified Revenue (PHP)', number_format($report['verified_revenue'], 2, '.', '')],
            ['New Students', $report['new_students']],
            [],
            ['Requests by Document Type', ''],
        ];

        foreach ($report['by_document_type'] as $row) {
            $rows[] = [$row->name, $row->total];
        }

        $rows[] = [];
        $rows[] = ['Requests by Month', ''];

        foreach ($report['monthly'] as $row) {
            $rows[] = [$row->month, $row->total];
        }

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Cache-Control' => 'no-store',
        ]);
    }
}
