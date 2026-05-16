<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Incident Reports</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px; }
        th { background: #f2f2f2; text-align: left; }
        h2 { margin: 0 0 10px 0; }
        .muted { color: #666; }
    </style>
    </head>
<body>
    <h2>Incident Reports</h2>
    <div class="muted">Generated: {{ date('Y-m-d H:i') }}</div>
    <table>
        <thead>
            <tr>
                <th>Case ID</th>
                <th>Type</th>
                <th>Description</th>
                <th>Location</th>
                <th>Date</th>
                <th>Status</th>
                <th>Reporter</th>
                <th>Assigned</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incidents as $incident)
                @php
                    $incidentDate = $incident->incident_date;
                    if (is_string($incidentDate)) {
                        $incidentDate = \Carbon\Carbon::parse($incidentDate);
                    }
                @endphp
                <tr>
                    <td>{{ 'CASE-' . str_pad($incident->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $incident->incident_type }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($incident->description, 80) }}</td>
                    <td>{{ $incident->location }}</td>
                    <td>{{ $incidentDate->format('Y-m-d H:i') }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $incident->status)) }}</td>
                    <td>{{ $incident->user->full_name ?? 'N/A' }}</td>
                    <td>{{ $incident->assignedOfficer->full_name ?? 'Unassigned' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Incidents Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #4472C4;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #4472C4;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #4472C4;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 9px;
        }
        td {
            padding: 6px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 8px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            color: white;
            font-size: 7px;
            display: inline-block;
        }
        .badge-warning { background-color: #ffc107; }
        .badge-info { background-color: #17a2b8; }
        .badge-success { background-color: #28a745; }
        .badge-secondary { background-color: #6c757d; }
        .badge-danger { background-color: #dc3545; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>VAWC INCIDENT REPORTS</h1>
        <p>Violence Against Women and Children Management System</p>
        <p>Generated on: {{ date('F d, Y h:i A') }}</p>
        <p>Total Records: {{ count($incidents) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Case ID</th>
                <th>Type</th>
                <th>Description</th>
                <th>Location</th>
                <th>Date</th>
                <th>Status</th>
                <th>Reporter</th>
                <th>Assigned To</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incidents as $incident)
            <tr>
                <td><strong>{{ 'CASE-' . str_pad($incident->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                <td>{{ $incident->incident_type }}</td>
                <td>{{ Str::limit($incident->description, 50) }}</td>
                <td>{{ Str::limit($incident->location, 30) }}</td>
                <div class="text-gray-800 small">{{ \Carbon\Carbon::parse($incident->incident_date)->format('M d, Y') }}</div>
                <td>
                    @php
                        $statusClass = match($incident->status) {
                            'pending' => 'badge-warning',
                            'in_review' => 'badge-info',
                            'resolved' => 'badge-success',
                            'referred' => 'badge-secondary',
                            default => 'badge-secondary'
                        };
                    @endphp
                    <span class="badge {{ $statusClass }}">
                        {{ ucfirst(str_replace('_', ' ', $incident->status)) }}
                    </span>
                </td>
                <td>{{ $incident->user->full_name ?? 'N/A' }}</td>
                <td>{{ $incident->assignedOfficer->full_name ?? 'Unassigned' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This is a computer-generated report from the VAWC Management System</p>
        <p>Confidential Document - Handle with Care</p>
    </div>
</body>
</html>