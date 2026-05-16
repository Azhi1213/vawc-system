@extends('layouts.app')

@section('title', 'View Referral Details')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Referral Details</h1>
            <p class="mb-0 text-muted">View referral information</p>
        </div>
        <div>
            <a href="{{ route('official.referrals.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
            <a href="{{ route('official.referrals.edit', $referral) }}" class="btn btn-primary ms-2">
                <i class="fas fa-edit me-2"></i>Edit Referral
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">Referral Information</h6>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="fw-bold">Basic Information</h6>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Reference Number</dt>
                        <dd class="col-sm-8">{{ $referral->reference_number ?? 'N/A' }}</dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-{{ $referral->status_color }}">
                                {{ ucfirst($referral->status) }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">Created Date</dt>
                        <dd class="col-sm-8">
                            {{ \Carbon\Carbon::parse($referral->created_at)->format('M d, Y h:ia') }}
                        </dd>

                        <dt class="col-sm-4">Last Updated</dt>
                        <dd class="col-sm-8">
                            {{ \Carbon\Carbon::parse($referral->updated_at)->format('M d, Y h:ia') }}
                        </dd>
                    </dl>
                </div>

                <div class="col-md-6">
                    <h6 class="fw-bold">Referring Agency Details</h6>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Agency Name</dt>
                        <dd class="col-sm-8">{{ $referral->agency }}</dd>

                        <dt class="col-sm-4">Contact Person</dt>
                        <dd class="col-sm-8">{{ $referral->contact_person }}</dd>

                        <dt class="col-sm-4">Contact Number</dt>
                        <dd class="col-sm-8">{{ $referral->contact_number }}</dd>

                        <dt class="col-sm-4">Email Address</dt>
                        <dd class="col-sm-8">{{ $referral->email }}</dd>
                    </dl>
                </div>

                <div class="col-12">
                    <h6 class="fw-bold">Referral Details</h6>
                    <dl class="row mb-0">
                        <dt class="col-sm-2">Reason for Referral</dt>
                        <dd class="col-sm-10">{{ $referral->reason }}</dd>

                        <dt class="col-sm-2">Services Needed</dt>
                        <dd class="col-sm-10">{{ $referral->services_needed }}</dd>

                        <dt class="col-sm-2">Priority Level</dt>
                        <dd class="col-sm-10">
                            <span class="badge bg-{{ $referral->priority_color }}">
                                {{ ucfirst($referral->priority_level) }}
                            </span>
                        </dd>

                        <dt class="col-sm-2">Notes</dt>
                        <dd class="col-sm-10">{{ $referral->notes ?? 'No additional notes' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection