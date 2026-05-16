<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Incidents Report</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
        .table th, .table td { padding: 0.5rem; border: 1px solid #dee2e6; }
        .table th { background-color: #f8f9fa; }
        .header { margin-bottom: 2rem; }
        .footer { margin-top: 2rem; font-size: 0.8rem; color: #6c757d; }
    </style>
</head>
<body>
    <div class="header">
        <h2>VAWC Incident Reports</h2>
        <p>Generated on: {{ $generated_at->format('F d, Y h:i A') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Case #</th>
                <th>Type</th>
                <th>Reporter</th>
                <th>Location</th>
                <th>Date</th>
                <th>Status</th>
                <th>Assigned To</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incidents as $incident)
                <tr>
                    <td>{{ str_pad($incident->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $incident->incident_type }}</td>
                    <td>{{ $incident->user->full_name }}</td>
                    <td>{{ Str::limit($incident->location, 30) }}</td>
                    <td>{{ $incident->incident_date->format('M d, Y') }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $incident->status)) }}</td>
                    <td>{{ $incident->assignedOfficer ? $incident->assignedOfficer->full_name : 'Unassigned' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Applied Filters:</p>
        <ul>
            @foreach($filters as $key => $value)
                @if($value)
                    <li>{{ ucfirst(str_replace('_', ' ', $key)) }}: {{ $value }}</li>
                @endif
            @endforeach
        </ul>
    </div>
</body>
</html>