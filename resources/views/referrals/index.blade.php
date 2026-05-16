<!-- File: resources/views/official/referrals/index.blade.php -->
@extends('layouts.app')

@section('title', 'Referrals Management - VAWC System')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2"><i class="fas fa-share-square me-2"></i>Case Referrals</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('official.referrals.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>New Referral
            </a>
        </div>
    </div>
</div>

<!-- Referral Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Referrals</h6>
                        <h3 class="mb-0">{{ $referrals->total() }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-share-square fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Pending</h6>
                        <h3 class="mb-0">{{ \App\Models\Referral::where('status', 'pending')->count() }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Accepted</h6>
                        <h3 class="mb-0">{{ \App\Models\Referral::where('status', 'accepted')->count() }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Completed</h6>
                        <h3 class="mb-0">{{ \App\Models\Referral::where('status', 'completed')->count() }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Referrals List -->
<div class="card shadow">
    <div class="card-body">
        @if($referrals->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Case Details</th>
                            <th>Agency</th>
                            <th>Referred By</th>
                            <th>Date Referred</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($referrals as $referral)
                            <tr>
                                <td>
                                    <div>
                                        <strong>Case #{{ str_pad($referral->incident->id, 6, '0', STR_PAD_LEFT) }}</strong><br>
                                        <small class="text-muted">
                                            {{ $referral->incident->incident_type }}<br>
                                            Reporter: {{ $referral->incident->user->full_name }}
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $referral->agency_name }}</strong><br>
                                        @if($referral->agency_contact)
                                            <small class="text-muted">{{ $referral->agency_contact }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $referral->referredBy->full_name }}</strong><br>
                                        <small class="text-muted">{{ $referral->referredBy->email }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $referral->referred_at->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $referral->referred_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'accepted' => 'primary',
                                            'completed' => 'success'
                                        ];
                                        $statusColor = $statusColors[$referral->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $statusColor }} rounded-pill">
                                        {{ ucfirst($referral->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('official.referrals.show', $referral) }}" 
                                           class="btn btn-outline-primary" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($referral->document_path)
                                            <a href="{{ $referral->document_url }}" 
                                               class="btn btn-outline-success" 
                                               title="Download Document"
                                               target="_blank">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endif
                                        @if($referral->status !== 'completed')
                                            <button type="button" 
                                                    class="btn btn-outline-info" 
                                                    onclick="updateReferralStatus({{ $referral->id }})"
                                                    title="Update Status">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $referrals->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-share-square fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No referrals found</h4>
                <p class="text-muted mb-4">No cases have been referred to external agencies yet.</p>
                <a href="{{ route('official.referrals.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Create First Referral
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Referral Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalStatus" class="form-label">Status</label>
                        <select class="form-select" id="modalStatus" name="status" required>
                            <option value="pending">Pending</option>
                            <option value="accepted">Accepted</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="statusNotes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="statusNotes" name="notes" rows="3" 
                                  placeholder="Add any notes about the status update"></textarea>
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
@endsection

@push('scripts')
<script>
    function updateReferralStatus(referralId) {
        document.getElementById('statusForm').action = `/official/referrals/${referralId}/status`;
        new bootstrap.Modal(document.getElementById('statusModal')).show();
    }

    // Auto-refresh every 2 minutes to check for updates
    setInterval(function() {
        // You could implement real-time updates here
        console.log('Checking for referral updates...');
    }, 120000);
</script>
@endpush