<!-- File: resources/views/admin/incidents/index.blade.php -->
@extends('layouts.app')

@section('title', 'All Incidents - Admin - VAWC System')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                <i class="fas fa-file-alt fa-2x text-primary"></i>
            </div>
            <div>
                <h1 class="h3 mb-1 fw-bold text-gray-800">Incident Reports</h1>
                <p class="text-muted mb-0">Manage and monitor all reported incidents</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <!-- Export Dropdown -->
            <div class="btn-group">
                <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-file-export me-2"></i>Export Data
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li>
                        <h6 class="dropdown-header">Choose Export Format</h6>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); exportData('pdf')">
                            <i class="fas fa-file-pdf text-danger me-2"></i>Export as PDF
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Incidents</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $incidents->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pending Review</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $incidents->where('status', 'pending')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">In Progress</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $incidents->where('status', 'in_review')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-spinner fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Resolved</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $incidents->where('status', 'resolved')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Filters -->
    <div class="card shadow mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-filter me-2"></i>Advanced Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.incidents') }}" class="row g-3">
                <div class="col-lg-2 col-md-4">
                    <label for="status_filter" class="form-label small fw-bold">Status</label>
                    <select class="form-select form-select-sm" id="status_filter" name="status">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_review" {{ request('status') === 'in_review' ? 'selected' : '' }}>In Review</option>
                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="referred" {{ request('status') === 'referred' ? 'selected' : '' }}>Referred</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4">
                    <label for="type_filter" class="form-label small fw-bold">Type</label>
                    <select class="form-select form-select-sm" id="type_filter" name="type">
                        <option value="">All Types</option>
                        <option value="Physical Violence" {{ request('type') === 'Physical Violence' ? 'selected' : '' }}>Physical Violence</option>
                        <option value="Sexual Violence" {{ request('type') === 'Sexual Violence' ? 'selected' : '' }}>Sexual Violence</option>
                        <option value="Psychological Violence" {{ request('type') === 'Psychological Violence' ? 'selected' : '' }}>Psychological Violence</option>
                        <option value="Economic Abuse" {{ request('type') === 'Economic Abuse' ? 'selected' : '' }}>Economic Abuse</option>
                        <option value="Child Abuse" {{ request('type') === 'Child Abuse' ? 'selected' : '' }}>Child Abuse</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4">
                    <label for="date_from" class="form-label small fw-bold">Date From</label>
                    <input type="date" class="form-control form-control-sm" id="date_from" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div class="col-lg-2 col-md-4">
                    <label for="date_to" class="form-label small fw-bold">Date To</label>
                    <input type="date" class="form-control form-control-sm" id="date_to" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div class="col-lg-2 col-md-4">
                    <label for="assigned_filter" class="form-label small fw-bold">Assigned To</label>
                    <select class="form-select form-select-sm" id="assigned_filter" name="assigned_to">
                        <option value="">All Officials</option>
                        @foreach(\App\Models\User::where('role', 'barangay_official')->get() as $official)
                            <option value="{{ $official->id }}" {{ request('assigned_to') == $official->id ? 'selected' : '' }}>
                                {{ $official->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="fas fa-filter me-1"></i>Apply
                        </button>
                        <a href="{{ route('admin.incidents') }}" class="btn btn-outline-secondary btn-sm" title="Clear Filters">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Incidents Table -->
    <div class="card shadow">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-list me-2"></i>Incident Reports</h6>
            <span class="badge bg-primary rounded-pill">{{ $incidents->total() }} records</span>
        </div>
        <div class="card-body p-0">
            @if($incidents->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Case Details</th>
                                <th>Reporter</th>
                                <th>Location</th>
                                <th>Date & Time</th>
                                <th>Evidence</th>
                                <th>Status</th>
                                <th>Assigned To</th>
                                <th class="text-center pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($incidents as $incident)
                                <tr class="align-middle" data-incident-id="{{ $incident->id }}">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-start">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                                <i class="fas fa-file-medical text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-gray-800 mb-1">
                                                    Case #{{ str_pad($incident->id, 6, '0', STR_PAD_LEFT) }}
                                                </div>
                                                <span class="badge bg-{{ $incident->status_color }} mb-1">{{ $incident->incident_type }}</span>
                                                <div class="text-muted small">{{ Str::limit($incident->description, 60) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                {{ substr($incident->user->first_name, 0, 1) }}{{ substr($incident->user->last_name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-gray-800 small">{{ $incident->user->full_name }}</div>
                                                <div class="text-muted small">{{ $incident->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-gray-800 small">{{ Str::limit($incident->location, 25) }}</div>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($incident->created_at)->format('M d, Y') }}
                                    </td>
                                    <td>
                                    <!-- Evidence Display - FIXED -->
                                    @php
                                        // Handle different evidence data structures
                                        $evidenceData = $incident->evidence;
                                        
                                        // If evidence is a JSON string, decode it
                                        if (is_string($evidenceData)) {
                                            $evidenceData = json_decode($evidenceData, true);
                                        }
                                        
                                        // If evidence is an array, use it directly
                                        $evidenceArray = is_array($evidenceData) ? $evidenceData : [];
                                        
                                        // If evidence is a collection, convert to array
                                        if (is_object($evidenceData) && method_exists($evidenceData, 'toArray')) {
                                            $evidenceArray = $evidenceData->toArray();
                                        }
                                    @endphp

                                    @if(!empty($evidenceArray) && count($evidenceArray) > 0)
                                        <div class="evidence-preview">
                                            @foreach(array_slice($evidenceArray, 0, 2) as $evidence)
                                                @php
                                                    // Determine file type and path - FIXED PATH HANDLING
                                                    $filePath = $evidence['path'] ?? $evidence['file_path'] ?? $evidence['url'] ?? '';
                                                    $fileName = $evidence['name'] ?? $evidence['file_name'] ?? basename($filePath);
                                                    $fileType = $evidence['type'] ?? $evidence['file_type'] ?? 'unknown';
                                                    
                                                    // Determine if it's an image - IMPROVED CHECK
                                                    $isImage = $fileType === 'image' || 
                                                            in_array(strtolower(pathinfo($filePath, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg']);
                                                    
                                                    // Generate proper storage path
                                                    if ($filePath) {
                                                        // Remove 'public/' prefix if it exists and add storage path
                                                        $cleanPath = str_replace('public/', '', $filePath);
                                                        $storagePath = asset('storage/' . $cleanPath);
                                                    } else {
                                                        $storagePath = '';
                                                    }
                                                @endphp
                                                
                                                @if($isImage && $storagePath)
                                                    <img src="{{ $storagePath }}" 
                                                        class="evidence-thumbnail me-1 mb-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#evidenceModal{{ $incident->id }}"
                                                        title="Click to view evidence"
                                                        alt="Evidence Image"
                                                        onerror="this.style.display='none'; console.log('Image failed to load: {{ $storagePath }}')">
                                                @elseif($filePath && $storagePath)
                                                    <div class="evidence-file me-1 mb-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#evidenceModal{{ $incident->id }}"
                                                        title="Click to view evidence">
                                                        <i class="fas fa-file text-primary"></i>
                                                    </div>
                                                @endif
                                            @endforeach
                                            @if(count($evidenceArray) > 2)
                                                <span class="badge bg-secondary">+{{ count($evidenceArray) - 2 }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">No evidence</span>
                                    @endif
                                </td>
                                    <td>
                                        <span class="badge bg-{{ $incident->status_color }} rounded-pill status-badge px-3 py-2">
                                            <i class="fas fa-circle me-1 small"></i>
                                            {{ ucfirst(str_replace('_', ' ', $incident->status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($incident->assignedOfficer)
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    {{ substr($incident->assignedOfficer->first_name, 0, 1) }}{{ substr($incident->assignedOfficer->last_name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-gray-800 small">{{ $incident->assignedOfficer->full_name }}</div>
                                                    <div class="text-muted small">{{ $incident->assignedOfficer->role }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="badge bg-light text-muted rounded-pill px-3 py-2">
                                                <i class="fas fa-user-slash me-1"></i>Unassigned
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('incidents.show', $incident) }}" 
                                               class="btn btn-outline-primary rounded-start-2" 
                                               title="View Details"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($incident->status !== 'resolved')
                                                <button type="button"
                                                        class="btn btn-outline-warning"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#statusModal{{ $incident->id }}"
                                                        title="Update Status">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            @endif
                                            <button type="button" 
                                                    class="btn btn-outline-danger rounded-end-2" 
                                                    onclick="deleteIncident({{ $incident->id }})"
                                                    title="Delete Incident">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-white border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Showing {{ $incidents->firstItem() }} to {{ $incidents->lastItem() }} of {{ $incidents->total() }} entries
                        </div>
                        <div class="pagination pagination-sm">
                            {{ $incidents->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="py-5">
                        <i class="fas fa-file-alt fa-4x text-muted mb-4 opacity-50"></i>
                        <h4 class="text-muted fw-light">No incident reports found</h4>
                        <p class="text-muted mb-4">
                            @if(request()->hasAny(['status', 'type', 'date_from', 'date_to', 'assigned_to']))
                                Try adjusting your filters to see more results.
                            @else
                                No incident reports have been submitted yet.
                            @endif
                        </p>
                        @if(request()->hasAny(['status', 'type', 'date_from', 'date_to', 'assigned_to']))
                            <a href="{{ route('admin.incidents') }}" class="btn btn-primary">
                                <i class="fas fa-times me-1"></i>Clear Filters
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Evidence Modals -->
@foreach($incidents as $incident)
    @php
        $evidenceData = $incident->evidence;
        if (is_string($evidenceData)) {
            $evidenceData = json_decode($evidenceData, true);
        }
        $evidenceArray = is_array($evidenceData) ? $evidenceData : [];
        if (is_object($evidenceData) && method_exists($evidenceData, 'toArray')) {
            $evidenceArray = $evidenceData->toArray();
        }
    @endphp

    @if(!empty($evidenceArray))
        <div class="modal fade" id="evidenceModal{{ $incident->id }}" tabindex="-1">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-camera me-2"></i>Evidence - Case #{{ str_pad($incident->id, 6, '0', STR_PAD_LEFT) }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            @foreach($evidenceArray as $index => $evidence)
                                @php
                                    $filePath = $evidence['path'] ?? $evidence['file_path'] ?? $evidence['url'] ?? '';
                                    $fileName = $evidence['name'] ?? $evidence['file_name'] ?? basename($filePath);
                                    $fileType = $evidence['type'] ?? $evidence['file_type'] ?? 'unknown';
                                    $isImage = $fileType === 'image' || 
                                              in_array(strtolower(pathinfo($filePath, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg']);
                                    
                                    if ($filePath) {
                                        $cleanPath = str_replace('public/', '', $filePath);
                                        $storagePath = asset('storage/' . $cleanPath);
                                    } else {
                                        $storagePath = '';
                                    }
                                @endphp
                                
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header bg-light py-2">
                                            <small class="fw-bold">
                                                @if($isImage)
                                                    <i class="fas fa-image text-primary me-1"></i>Image {{ $index + 1 }}
                                                @else
                                                    <i class="fas fa-file text-success me-1"></i>Document {{ $index + 1 }}
                                                @endif
                                            </small>
                                        </div>
                                        <div class="card-body text-center p-3">
                                            @if($isImage && $storagePath)
                                                <img src="{{ $storagePath }}" 
                                                     class="img-fluid rounded evidence-modal-image" 
                                                     style="max-height: 300px; object-fit: contain;"
                                                     alt="Evidence Image"
                                                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'text-danger\'><i class=\'fas fa-exclamation-triangle fa-2x mb-2\'></i><p>Image not found</p></div>'">
                                            @elseif($storagePath)
                                                <div class="py-4">
                                                    <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                                                    <p class="mb-2 small text-muted">{{ $fileName }}</p>
                                                    <a href="{{ $storagePath }}" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       target="_blank" 
                                                       download="{{ $fileName }}">
                                                        <i class="fas fa-download me-1"></i>Download
                                                    </a>
                                                </div>
                                            @else
                                                <div class="py-4 text-muted">
                                                    <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                                                    <p>File not available</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<!-- Status Update Modals -->
@foreach($incidents as $incident)
    <div class="modal fade" id="statusModal{{ $incident->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Update Case Status - #{{ str_pad($incident->id, 6, '0', STR_PAD_LEFT) }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="statusForm{{ $incident->id }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="update_type" value="status">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status{{ $incident->id }}" class="form-label fw-bold">Status</label>
                                <select class="form-select" id="status{{ $incident->id }}" name="status" required>
                                    <option value="pending" {{ $incident->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_review" {{ $incident->status === 'in_review' ? 'selected' : '' }}>In Review</option>
                                    <option value="resolved" {{ $incident->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="referred" {{ $incident->status === 'referred' ? 'selected' : '' }}>Referred</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="assigned_to{{ $incident->id }}" class="form-label fw-bold">Assign To Official</label>
                                <select class="form-select" id="assigned_to{{ $incident->id }}" name="assigned_to">
                                    <option value="">Unassigned</option>
                                    @foreach(\App\Models\User::where('role', 'barangay_official')->get() as $official)
                                        <option value="{{ $official->id }}" {{ $incident->assigned_to == $official->id ? 'selected' : '' }}>
                                            {{ $official->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="status_notes{{ $incident->id }}" class="form-label fw-bold">Status Notes</label>
                            <textarea class="form-control" id="status_notes{{ $incident->id }}" name="status_notes" rows="4" placeholder="Add any notes about the status update...">{{ $incident->status_notes }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="button" class="btn btn-primary" onclick="submitStatusForm({{ $incident->id }})">
                            <i class="fas fa-save me-1"></i>Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection

@push('styles')
<style>
.avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
}

.avatar-sm {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
}

.table > :not(caption) > * > * {
    padding: 0.75rem 0.5rem;
}

.status-badge {
    font-size: 0.75rem;
    font-weight: 500;
}

.card {
    border: none;
    border-radius: 0.5rem;
}

.btn {
    border-radius: 0.375rem;
}

.form-select, .form-control {
    border-radius: 0.375rem;
}

.border-start {
    border-left-width: 4px !important;
}

/* Evidence Styles */
.evidence-thumbnail {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 4px;
    border: 2px solid #e9ecef;
    cursor: pointer;
    transition: all 0.2s ease;
}

.evidence-thumbnail:hover {
    border-color: #007bff;
    transform: scale(1.05);
}

.evidence-file {
    width: 40px;
    height: 40px;
    border: 2px solid #e9ecef;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #f8f9fa;
}

.evidence-file:hover {
    border-color: #007bff;
    background: #e3f2fd;
    transform: scale(1.05);
}

.evidence-preview {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
}

.evidence-modal-image {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
</style>
@endpush

@push('scripts')
<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});

// Submit status form
function submitStatusForm(incidentId) {
    const form = document.getElementById('statusForm' + incidentId);
    form.action = '/incidents/' + incidentId + '/status';
    form.submit();
}

// Delete single incident
function deleteIncident(incidentId) {
    if (confirm('Are you sure you want to delete this incident? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/incidents/' + incidentId;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Export data function - UPDATED
function exportData(format) {
    // Show loading indicator
    const originalContent = event.target.innerHTML;
    event.target.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Exporting...';
    event.target.disabled = true;
    
    // Build URL with current filters
    const params = new URLSearchParams(window.location.search);
    params.set('export', format);
    
    // Create download link - NOW USING CORRECT ROUTE
    const downloadUrl = '{{ route("admin.incidents.export") }}?' + params.toString();
    
    // Trigger download
    window.location.href = downloadUrl;
    
    // Reset button after a delay
    setTimeout(() => {
        event.target.innerHTML = originalContent;
        event.target.disabled = false;
    }, 2000);
}
</script>
@endpush