<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Incidents Report - Barangay Management System</title>
    <style>
        body { 
            font-family: 'DejaVu Sans', Arial, sans-serif; 
            font-size: 12px; 
            line-height: 1.4;
        }
        .header { 
            text-align: center; 
            margin-bottom: 25px; 
            border-bottom: 2px solid #333; 
            padding-bottom: 15px; 
        }
        .header h1 { 
            margin: 0; 
            color: #2c3e50; 
            font-size: 24px;
        }
        .header p { 
            margin: 5px 0; 
            color: #7f8c8d;
        }
        .summary { 
            margin-bottom: 20px; 
            background: #f8f9fa; 
            padding: 15px; 
            border-radius: 5px;
        }
        .summary p { 
            margin: 5px 0; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px;
            font-size: 10px;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px 6px; 
            text-align: left; 
        }
        th { 
            background-color: #34495e; 
            color: white; 
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .status-pending { color: #e74c3c; font-weight: bold; }
        .status-in_review { color: #f39c12; font-weight: bold; }
        .status-resolved { color: #27ae60; font-weight: bold; }
        .status-referred { color: #3498db; font-weight: bold; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Incidents Report</h1>
        <p>Barangay Management System</p>
        <p>Generated on: {{ date('F j, Y g:i A') }}</p>
    </div>

    <div class="summary">
        <p><strong>Total Incidents:</strong> {{ $incidents->count() }}</p>
        <p><strong>Pending:</strong> {{ $incidents->where('status', 'pending')->count() }}</p>
        <p><strong>In Review:</strong> {{ $incidents->where('status', 'in_review')->count() }}</p>
        <p><strong>Resolved:</strong> {{ $incidents->where('status', 'resolved')->count() }}</p>
        <p><strong>Referred:</strong> {{ $incidents->where('status', 'referred')->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Description</th>
                <th>Location</th>
                <th>Reporter</th>
                <th>Status</th>
                <th>Incident Date</th>
                <th>Assigned Officer</th>
            </tr>
        </thead>
        <tbody>
            @forelse($incidents as $incident)
            <tr>
                <td>#{{ $incident->id }}</td>
                <td>{{ $incident->incident_type }}</td>
                <td>{{ Str::limit($incident->description, 80) }}</td>
                <td>{{ $incident->location }}</td>
                <td>{{ $incident->user->full_name ?? 'N/A' }}</td>
                <td class="status-{{ $incident->status }}">
                    {{ ucfirst(str_replace('_', ' ', $incident->status)) }}
                </td>
                <td>{{ $incident->incident_date->format('M j, Y') }}</td>
                <td>{{ $incident->assignedOfficer->full_name ?? 'Not Assigned' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">No incidents found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Confidential Document - Barangay Management System</p>
        <p>Page 1 of 1</p>
    </div>
</body>
</html>