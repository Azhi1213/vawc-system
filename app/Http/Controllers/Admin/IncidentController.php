<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    // ... your existing methods ...

    /**
     * Export incidents data
     */
    public function export(Request $request)
    {
        try {
            $format = $request->get('export', 'csv');
            
            // Apply filters same as adminIndex method
            $query = Incident::with(['user', 'assignedOfficer']);

            // Apply filters
            if ($request->has('status') && $request->status != '') {
                $query->where('status', $request->status);
            }

            if ($request->has('type') && $request->type != '') {
                $query->where('incident_type', $request->type);
            }

            if ($request->has('date_from') && $request->date_from != '') {
                $query->whereDate('incident_date', '>=', $request->date_from);
            }

            if ($request->has('date_to') && $request->date_to != '') {
                $query->whereDate('incident_date', '<=', $request->date_to);
            }

            if ($request->has('assigned_to') && $request->assigned_to != '') {
                $query->where('assigned_to', $request->assigned_to);
            }

            $incidents = $query->get();

            if ($format === 'pdf') {
                return $this->exportPdf($incidents);
            }

            // Default to CSV
            return $this->exportCsv($incidents);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Simple CSV Export
     */
    private function exportCsv($incidents)
    {
        $fileName = 'incident-reports-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($incidents) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Headers
            fputcsv($file, [
                'Case ID',
                'Type',
                'Reporter',
                'Location', 
                'Date',
                'Status',
                'Assigned To',
                'Description'
            ]);

            // Data
            foreach ($incidents as $incident) {
                fputcsv($file, [
                    '#' . str_pad($incident->id, 6, '0', STR_PAD_LEFT),
                    $incident->incident_type,
                    $incident->user->full_name ?? 'N/A',
                    $incident->location,
                    $incident->incident_date->format('M d, Y h:i A'),
                    ucfirst(str_replace('_', ' ', $incident->status)),
                    $incident->assignedOfficer ? $incident->assignedOfficer->full_name : 'Unassigned',
                    $incident->description
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * PDF Export (Basic implementation)
     */
    private function exportPdf($incidents)
    {
        // For now, redirect to CSV until PDF is implemented
        return $this->exportCsv($incidents);
        
        // Future PDF implementation would go here
        // You'll need to install a PDF package like dompdf or barryvdh/laravel-dompdf
    }
}