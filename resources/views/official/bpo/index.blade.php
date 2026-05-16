<!-- File: resources/views/official/bpo/index.blade.php -->
@extends('layouts.app')

@section('title', 'BPO Management - VAWC System')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2"><i class="fas fa-gavel me-2"></i>Barangay Protection Orders (BPO)</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('official.bpo.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>New BPO
            </a>
        </div>
    </div>
</div>

<!-- BPO Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Active BPOs</h6>
                        <h3 class="mb-0">{{ \App\Models\BPO::where('status', 'active')->count() }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-shield-alt fa-2x opacity-75"></i>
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
                        <h6 class="card-title">Expiring Soon</h6>
                        <h3 class="mb-0">{{ \App\Models\BPO::where('status', 'active')->where('expiry_date', '<=', now()->addDays(7))->count() }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Expired</h6>
                        <h3 class="mb-0">{{ \App\Models\BPO::where('status', 'expired')->count() }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-times fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Revoked</h6>
                        <h3 class="mb-0">{{ \App\Models\BPO::where('status', 'revoked')->count() }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-ban fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BPO List -->
<div class="card shadow">
    <div class="card-body">
        @if($bpos->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>BPO Number</th>
                            <th>Case Details</th>
                            <th>Respondent</th>
                            <th>Petitioner</th>
                            <th>Validity Period</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bpos as $bpo)
                            <tr class="{{ $bpo->isExpired() ? 'table-warning' : '' }}">
                                <td>
                                    <strong>{{ $bpo->bpo_number }}</strong><br>
                                    <small class="text-muted">{{ $bpo->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div>
                                        <strong>Case #{{ str_pad($bpo->incident->id, 6, '0', STR_PAD_LEFT) }}</strong><br>
                                        <small class="text-muted">{{ $bpo->incident->incident_type }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $bpo->respondent_name }}</strong><br>
                                        <small class="text-muted">{{ Str::limit($bpo->respondent_address, 40) }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $bpo->petitioner_name }}</strong><br>
                                        <small class="text-muted">{{ Str::limit($bpo->petitioner_address, 40) }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $bpo->effective_date->format('M d, Y') }}</strong><br>
                                        <small class="text-muted">to {{ $bpo->expiry_date->format('M d, Y') }}</small>
                                        @if($bpo->expiry_date <= now()->addDays(7) && $bpo->status === 'active')
                                            <br><small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Expires soon</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'active' => 'success',
                                            'expired' => 'secondary',
                                            'revoked' => 'danger'
                                        ];
                                        $statusColor = $statusColors[$bpo->status] ?? 'secondary';
                                        if ($bpo->isExpired() && $bpo->status === 'active') {
                                            $statusColor = 'warning';
                                        }
                                    @endphp
                                    <span class="badge bg-{{ $statusColor }} rounded-pill">
                                        {{ ucfirst($bpo->status) }}
                                        @if($bpo->isExpired() && $bpo->status === 'active')
                                            (Expired)
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('official.bpo.show', $bpo) }}" 
                                           class="btn btn-outline-primary" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('official.bpo.download', $bpo) }}" 
                                           class="btn btn-outline-success" 
                                           title="Download PDF">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <a href="{{ route('official.bpo.print', $bpo) }}" 
                                           class="btn btn-outline-info" 
                                           title="Print"
                                           target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        @if($bpo->status === 'active')
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    onclick="updateBPOStatus({{ $bpo->id }}, 'revoked')"
                                                    title="Revoke BPO">
                                                <i class="fas fa-ban"></i>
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
                {{ $bpos->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-gavel fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No BPOs found</h4>
                <p class="text-muted mb-4">No Barangay Protection Orders have been issued yet.</p>
                <a href="{{ route('official.bpo.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Create First BPO
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateBPOStatus(bpoId, status) {
        if (confirm('Are you sure you want to ' + status + ' this BPO? This action cannot be undone.')) {
            fetch(`/official/bpo/${bpoId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error updating BPO status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating BPO status');
            });
        }
    }

    // Auto-refresh every 5 minutes to update expired status
    setInterval(function() {
        window.location.reload();
    }, 300000);
</script>
@endpush