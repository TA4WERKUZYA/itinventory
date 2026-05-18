<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Employee;
use App\Models\Hardware;
use Illuminate\Http\Request;

class PdfExportController extends Controller
{
    public function exportEmployee(Request $request, Office $office, Employee $employee)
    {
        $html = view('exports.employee-pdf', compact('employee', 'office'))->render();
        return $this->streamHtmlAsPdf($html, "employee-{$employee->id}.pdf");
    }

    public function exportHardwareReport(Request $request, Office $office)
    {
        $hardware = Hardware::where('office_id', $office->id)
            ->with('employee')
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => $hardware->count(),
            'assigned' => $hardware->whereNotNull('employee_id')->count(),
            'available' => $hardware->where('status', 'available')->count(),
            'repair' => $hardware->where('status', 'repair')->count(),
            'decommissioned' => $hardware->where('status', 'decommissioned')->count(),
        ];

        $html = view('exports.hardware-report-pdf', compact('hardware', 'office', 'stats'))->render();
        return $this->streamHtmlAsPdf($html, "hardware-report-{$office->slug}.pdf");
    }

    private function streamHtmlAsPdf(string $html, string $filename)
    {
        // Simple HTML-based PDF rendering using browser's print to PDF capability
        // For production, consider using dompdf/barryvdh-laravel-dompdf
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', "inline; filename=\"{$filename}\"");
    }
}
