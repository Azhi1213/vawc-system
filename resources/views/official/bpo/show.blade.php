@extends('layouts.app')

@section('title', 'BPO Details - VAWC System')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center py-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                <i class="fas fa-file-contract fa-2x text-primary"></i>
            </div>
            <div>
                <h1 class="h3 mb-1 fw-bold text-gray-800">BPO Details</h1>
                <p class="text-muted mb-0">View Barangay Protection Order information</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('official.bpo.download', $bpo->id) }}" class="btn btn-success">
                <i class="fas fa-download me-2"></i>Download
            </a>
            <a href="{{ route('official.bpo.print', $bpo->id) }}" class="btn btn-primary">
                <i class="fas fa-print me-2"></i>Print
            </a>
            <a href="{{ route('official.bpo.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-info-circle me-2"></i>BPO Information
            </h6>
        </div>
        <div class="card-body">
            <!-- Add your BPO details content here -->
            <div class="row">
                <div class="col-md-6">
                    <p><strong>BPO ID:</strong> {{ $bpo->id }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $bpo->status_color }}">
                            {{ ucfirst($bpo->status) }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6">
                    <p><strong>Created:</strong> {{ $bpo->created_at->format('M d, Y') }}</p>
                    <p><strong>Last Updated:</strong> {{ $bpo->updated_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection