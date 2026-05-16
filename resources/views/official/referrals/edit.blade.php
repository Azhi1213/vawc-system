@extends('layouts.app')

@section('title', 'Edit Referral - VAWC System')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Referral</h4>
                    <small class="text-muted">Update details for Referral #{{ str_pad($referral->id, 6, '0', STR_PAD_LEFT) }}</small>
                </div>
                <div>
                    <a href="{{ route('official.referrals.show', $referral) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('official.referrals.update', $referral) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="agency_name" class="form-label">Referring Agency</label>
                                <select id="agency_name" name="agency_name" class="form-select @error('agency_name') is-invalid @enderror" required>
                                    <option value="">Select agency</option>
                                    @foreach($agencies as $agency)
                                        <option value="{{ $agency }}" {{ old('agency_name', $referral->agency_name) === $agency ? 'selected' : '' }}>{{ $agency }}</option>
                                    @endforeach
                                </select>
                                @error('agency_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="agency_contact" class="form-label">Agency Contact</label>
                                <input type="text" id="agency_contact" name="agency_contact" class="form-control @error('agency_contact') is-invalid @enderror" value="{{ old('agency_contact', $referral->agency_contact) }}" placeholder="Phone number or email">
                                @error('agency_contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="referral_reason" class="form-label">Reason for Referral</label>
                        <textarea id="referral_reason" name="referral_reason" rows="4" class="form-control @error('referral_reason') is-invalid @enderror" required>{{ old('referral_reason', $referral->referral_reason) }}</textarea>
                        @error('referral_reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="summary" class="form-label">Case Summary</label>
                        <textarea id="summary" name="summary" rows="6" class="form-control @error('summary') is-invalid @enderror">{{ old('summary', $referral->summary) }}</textarea>
                        @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                                    @foreach(['pending','accepted','completed'] as $status)
                                        <option value="{{ $status }}" {{ old('status', $referral->status) === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="agency_feedback" class="form-label">Agency Feedback</label>
                                <textarea id="agency_feedback" name="agency_feedback" rows="3" class="form-control @error('agency_feedback') is-invalid @enderror">{{ old('agency_feedback', $referral->agency_feedback) }}</textarea>
                                @error('agency_feedback')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="document" class="form-label">Replace Supporting Document (optional)</label>
                        <input type="file" id="document" name="document" accept=".pdf,.doc,.docx,.jpg,.png" class="form-control @error('document') is-invalid @enderror">
                        @error('document')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if($referral->document_path)
                            <small class="text-muted">Current file: {{ basename($referral->document_path) }}</small>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('official.referrals.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


