<!-- File: resources/views/incidents/show.blade.php -->
@extends('layouts.app')

@section('title', 'Incident Details - VAWC System')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Incident Report Details
                    </h4>
                    <span class="badge bg-{{ $incident->status_color }} fs-6">
                        {{ ucfirst(str_replace('_', ' ', $incident->status)) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Report Information</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="fw-bold">Report ID:</td>
                                <td>#{{ str_pad($incident->id, 6, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Type:</td>
                                <td>{{ $incident->incident_type }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Date of Incident:</td>
                                {{ \Carbon\Carbon::parse($incident->created_at)->format('M d, Y') }}
                            </tr>
                            <tr>
                                <td class="fw-bold">Location:</td>
                                <td>{{ $incident->location }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Reported on:</td>
                                <td>{{ \Carbon\Carbon::parse($incident->created_at)->format('F d, Y h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-muted">Case Management</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="fw-bold">Status:</td>
                                <td>
                                    <span class="badge bg-{{ $incident->status_color }}">
                                        {{ ucfirst(str_replace('_', ' ', $incident->status)) }}
                                    </span>
                                </td>
                            </tr>
                            @if($incident->assignedOfficer)
                                <tr>
                                    <td class="fw-bold">Assigned to:</td>
                                    <td>{{ $incident->assignedOfficer->full_name }}</td>
                                </tr>
                            @endif
                            @if(auth()->user()->isBarangayOfficial() || auth()->user()->isAdmin())
                                <tr>
                                    <td class="fw-bold">Reporter:</td>
                                    <td>{{ $incident->user->full_name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Contact:</td>
                                    <td>{{ $incident->user->email }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td class="fw-bold">Last Updated:</td>
                                <td>{{ $incident->updated_at->format('F d, Y h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="text-muted">Incident Description</h6>
                    <div class="bg-light p-3 rounded">
                        <p class="mb-0">{{ $incident->description }}</p>
                    </div>
                </div>

                @if($incident->status_notes)
                    <div class="mb-4">
                        <h6 class="text-muted">Status Notes</h6>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0">{{ $incident->status_notes }}</p>
                        </div>
                    </div>
                @endif

                @if($incident->image_path)
                    <div class="mb-4">
                        <h6 class="text-muted">Supporting Evidence</h6>
                        <div class="text-center">
                            <img src="{{ $incident->image_url }}" 
                                 alt="Evidence" 
                                 class="img-fluid rounded shadow" 
                                 style="max-height: 400px; cursor: pointer;"
                                 data-bs-toggle="modal" 
                                 data-bs-target="#imageModal">
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-between">
                    <a href="{{ route('incidents.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Reports
                    </a>
                    
                    <div>
                        @if(auth()->user()->isResident() && $incident->user_id === auth()->id() && $incident->status === 'pending')
                            <a href="{{ route('incidents.edit', $incident) }}" class="btn btn-outline-primary">
                                <i class="fas fa-edit me-1"></i>Edit Report
                            </a>
                        @endif
                        
                        @if(auth()->user()->isBarangayOfficial() || auth()->user()->isAdmin())
                            @if($incident->status !== 'resolved')
                                <button type="button" 
                                        class="btn btn-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#statusModal">
                                    <i class="fas fa-edit me-1"></i>Update Status
                                </button>
                            @endif
                            
                            @if($incident->status === 'in_review' && !$incident->bpo)
                                <a href="{{ route('official.bpo.create', ['incident_id' => $incident->id]) }}" 
                                   class="btn btn-warning">
                                    <i class="fas fa-gavel me-1"></i>Create BPO
                                </a>
                            @endif
                            
                            @if($incident->status === 'in_review')
                                <a href="{{ route('official.referrals.create', ['incident_id' => $incident->id]) }}" 
                                   class="btn btn-info">
                                    <i class="fas fa-share-square me-1"></i>Refer Case
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Case Timeline -->
        <div class="card shadow mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-history me-2"></i>Case Timeline
                </h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Report Submitted</h6>
                            <p class="timeline-text">Initial incident report was submitted</p>
                            <small class="text-muted">{{ $incident->created_at->format('M d, Y h:i A') }}</small>
                        </div>
                    </div>

                    @if($incident->status !== 'pending')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Status Updated</h6>
                                <p class="timeline-text">Case status changed to {{ ucfirst(str_replace('_', ' ', $incident->status)) }}</p>
                                <small class="text-muted">{{ $incident->updated_at->format('M d, Y h:i A') }}</small>
                            </div>
                        </div>
                    @endif

                    @if($incident->bpo)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">BPO Issued</h6>
                                <p class="timeline-text">Barangay Protection Order issued</p>
                                <small class="text-muted">{{ $incident->bpo->created_at->format('M d, Y h:i A') }}</small>
                            </div>
                        </div>
                    @endif

                    @if($incident->referrals->count() > 0)
                        @foreach($incident->referrals as $referral)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Case Referred</h6>
                                    <p class="timeline-text">Referred to {{ $referral->agency_name }}</p>
                                    <small class="text-muted">{{ $referral->created_at->format('M d, Y h:i A') }}</small>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Related Documents -->
        @if($incident->bpo || $incident->referrals->count() > 0)
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-paperclip me-2"></i>Related Documents
                    </h6>
                </div>
                <div class="card-body">
                    @if($incident->bpo)
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-gavel fa-2x text-warning me-3"></i>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Barangay Protection Order</h6>
                                <small class="text-muted">BPO #{{ $incident->bpo->bpo_number }}</small>
                            </div>
                            <div>
                                <a href="{{ route('official.bpo.download', $incident->bpo) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </div>
                    @endif

                    @foreach($incident->referrals as $referral)
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-share-square fa-2x text-info me-3"></i>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Referral Document</h6>
                                <small class="text-muted">{{ $referral->agency_name }}</small>
                            </div>
                            @if($referral->document_path)
                                <div>
                                    <a href="{{ $referral->document_url }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       target="_blank">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Image Modal -->
@if($incident->image_path)
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Supporting Evidence</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ $incident->image_url }}" alt="Evidence" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Status Update Modal -->
@if(auth()->user()->isBarangayOfficial() || auth()->user()->isAdmin())
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Case Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('incidents.update-status', $incident) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" {{ $incident->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_review" {{ $incident->status === 'in_review' ? 'selected' : '' }}>In Review</option>
                                <option value="resolved" {{ $incident->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="referred" {{ $incident->status === 'referred' ? 'selected' : '' }}>Referred</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status_notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="status_notes" name="status_notes" rows="3">{{ $incident->status_notes }}</textarea>
                            <div class="form-text">Provide additional information about the status update</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="assigned_to" class="form-label">Assign To</label>
                            <select class="form-select" id="assigned_to" name="assigned_to">
                                <option value="">Unassigned</option>
                                @foreach(\App\Models\User::where('role', 'barangay_official')->get() as $official)
                                    <option value="{{ $official->id }}" {{ $incident->assigned_to == $official->id ? 'selected' : '' }}>
                                        {{ $official->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@push('styles')
<style>
    .timeline {
        position: relative;
        padding: 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        top: 0;
        left: 15px;
        height: 100%;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item {
        position: relative;
        padding-left: 50px;
        padding-bottom: 30px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: 6px;
        top: 0;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 3px #dee2e6;
    }

    .timeline-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .timeline-text {
        font-size: 0.85rem;
        margin-bottom: 0.25rem;
        color: #6c757d;
    }
</style>
@endpush