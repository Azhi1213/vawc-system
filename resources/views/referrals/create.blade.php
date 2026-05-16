<!-- File: resources/views/official/referrals/create.blade.php -->
@extends('layouts.app')

@section('title', 'Create Referral - VAWC System')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Create Referral</h1>
            <p class="mb-0 text-muted">Create a new case referral</p>
        </div>
        <div>
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">Referral Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('referrals.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="agency" class="form-label">Referring Agency/Organization</label>
                        <input type="text" class="form-control" id="agency" name="agency" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="contact_person" class="form-label">Contact Person</label>
                        <input type="text" class="form-control" id="contact_person" name="contact_person" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contact_number" name="contact_number" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="reason" class="form-label">Reason for Referral</label>
                    <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="services_needed" class="form-label">Services Needed</label>
                    <textarea class="form-control" id="services_needed" name="services_needed" rows="3" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="referral_date" class="form-label">Referral Date</label>
                        <input type="date" class="form-control" id="referral_date" name="referral_date" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="priority_level" class="form-label">Priority Level</label>
                        <select class="form-select" id="priority_level" name="priority_level" required>
                            <option value="">Select Priority</option>
                            <option value="high">High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Create Referral
                    </button>
                    <button type="reset" class="btn btn-secondary ms-2">
                        <i class="fas fa-undo me-2"></i>Reset Form
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection