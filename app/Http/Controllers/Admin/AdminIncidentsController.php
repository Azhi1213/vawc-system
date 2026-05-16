<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminIncidentsController extends Controller
{
    /**
     * Display a listing of incidents
     */
    public function index(Request $request)
    {
        $query = Incident::with(['user', 'assignedOfficer']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('incident_type', $request->type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('incident_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('incident_date', '<=', $request->date_to);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Order by latest
        $query->orderBy('created_at', 'desc');

        // Paginate
        $incidents = $query->paginate(15);

        return view('admin.incidents.index', compact('incidents'));
    }

    /**
     * Export incidents data
     */
    public function export(Request $request)
    {
        $format = $request->get('export', 'excel');
        
        // Get incidents with filters applied
        $query = Incident::with(['user', 'assignedOfficer']);

        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('incident_type', $request->type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('incident_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('incident_date', '<=', $request->date_to);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $incidents = $query->orderBy('created_at', 'desc')->get();

        // Route to appropriate export method
        switch ($format) {
            case 'pdf':
                return $this->exportPDF($incidents);
            case 'excel':
                return $this->exportExcel($incidents);
            case 'csv':
                return $this->exportCSV($incidents);
            default:
                return back()->with('error', 'Invalid export format');
        }
    }

    /**
     * Export as PDF
     */
    private function exportPDF($incidents)
    {
        $pdf = Pdf::loadView('admin.incidents.exports.pdf', compact('incidents'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('incidents_report_' . date('Y-m-d_His') . '.pdf');
    }

    /**
     * Export as Excel
     */
    private function exportExcel($incidents)
    {
        $filename = 'incidents_report_' . date('Y-m-d_His') . '.xlsx';
        
        // Create Excel file using PhpSpreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set headers
        $headers = [
            'Case ID',
            'Incident Type',
            'Description',
            'Location',
            'Incident Date',
            'Status',
            'Reporter Name',
            'Reporter Email',
            'Assigned Officer',
            'Created At',
            'Updated At'
        ];
        
        $sheet->fromArray($headers, null, 'A1');
        
        // Style header row
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ];
        $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);
        
        // Add data rows
        $row = 2;
        foreach ($incidents as $incident) {
            $sheet->fromArray([
                'CASE-' . str_pad($incident->id, 6, '0', STR_PAD_LEFT),
                $incident->incident_type,
                $incident->description,
                $incident->location,
                $incident->incident_date->format('Y-m-d H:i:s'),
                ucfirst(str_replace('_', ' ', $incident->status)),
                $incident->user->full_name ?? 'N/A',
                $incident->user->email ?? 'N/A',
                $incident->assignedOfficer->full_name ?? 'Unassigned',
                $incident->created_at->format('Y-m-d H:i:s'),
                $incident->updated_at->format('Y-m-d H:i:s'),
            ], null, 'A' . $row);
            $row++;
        }
        
        // Auto-size columns
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Create writer and download
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Export as CSV
     */
    private function exportCSV($incidents)
    {
        $filename = 'incidents_report_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($incidents) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'Case ID',
                'Incident Type',
                'Description',
                'Location',
                'Incident Date',
                'Status',
                'Reporter Name',
                'Reporter Email',
                'Reporter Phone',
                'Assigned Officer',
                'Status Notes',
                'Created At',
                'Updated At'
            ]);
            
            // Add data rows
            foreach ($incidents as $incident) {
                fputcsv($file, [
                    'CASE-' . str_pad($incident->id, 6, '0', STR_PAD_LEFT),
                    $incident->incident_type,
                    $incident->description,
                    $incident->location,
                    $incident->incident_date->format('Y-m-d H:i:s'),
                    ucfirst(str_replace('_', ' ', $incident->status)),
                    $incident->user->full_name ?? 'N/A',
                    $incident->user->email ?? 'N/A',
                    $incident->user->phone ?? 'N/A',
                    $incident->assignedOfficer->full_name ?? 'Unassigned',
                    $incident->status_notes ?? '',
                    $incident->created_at->format('Y-m-d H:i:s'),
                    $incident->updated_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}