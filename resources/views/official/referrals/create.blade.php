<!-- File: resources/views/official/referrals/create.blade.php -->
@extends('layouts.app')

@section('title', 'Create Referral - VAWC System')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-share-square me-2"></i>Create Case Referral
                </h4>
                <p class="text-muted mb-0 mt-1">Refer case to appropriate agencies for specialized assistance</p>
            </div>
            <div class="card-body">
                <form action="{{ route('official.referrals.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf

                    @if($incident)
                        <input type="hidden" name="incident_id" value="{{ $incident->id }}">
                        
                        <!-- Case Information -->
                        <div class="alert alert-info">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Case #{{ str_pad($incident->id, 6, '0', STR_PAD_LEFT) }}</strong><br>
                                    {{ \Carbon\Carbon::parse($incident->created_at)->format('M d, Y') }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Reporter:</strong> {{ $incident->user->full_name }}<br>
                                    <small>{{ $incident->location }}</small>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="mb-3">
                            <label for="incident_id" class="form-label">
                                <i class="fas fa-file-alt me-1"></i>Select Incident Case <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('incident_id') is-invalid @enderror" 
                                    id="incident_id" 
                                    name="incident_id" 
                                    required>
                                <option value="">Select a case</option>
                                @foreach(\App\Models\Incident::whereIn('status', ['in_review', 'pending'])->get() as $case)
                                    <option value="{{ $case->id }}" {{ old('incident_id') == $case->id ? 'selected' : '' }}>
                                        Case #{{ str_pad($case->id, 6, '0', STR_PAD_LEFT) }} - {{ $case->incident_type }} ({{ $case->user->full_name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('incident_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="agency_name" class="form-label">
                                    <i class="fas fa-building me-1"></i>Referring Agency <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('agency_name') is-invalid @enderror" 
                                        id="agency_name" 
                                        name="agency_name" 
                                        required>
                                    <option value="">Select agency</option>
                                    @foreach($agencies as $agency)
                                        <option value="{{ $agency }}" {{ old('agency_name') === $agency ? 'selected' : '' }}>
                                            {{ $agency }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('agency_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="agency_contact" class="form-label">
                                    <i class="fas fa-phone me-1"></i>Agency Contact (Optional)
                                </label>
                                <input type="text" 
                                       class="form-control @error('agency_contact') is-invalid @enderror" 
                                       id="agency_contact" 
                                       name="agency_contact" 
                                       value="{{ old('agency_contact') }}" 
                                       placeholder="Phone number or email">
                                @error('agency_contact')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="referral_reason" class="form-label">
                            <i class="fas fa-question-circle me-1"></i>Reason for Referral <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('referral_reason') is-invalid @enderror" 
                                  id="referral_reason" 
                                  name="referral_reason" 
                                  rows="4" 
                                  required
                                  placeholder="Explain why this case needs to be referred to the selected agency">{{ old('referral_reason') }}</textarea>
                        @error('referral_reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <strong>Common reasons include:</strong><br>
                            • Case requires specialized investigation beyond barangay capacity<br>
                            • Legal expertise needed for prosecution<br>
                            • Victim requires professional counseling or medical care<br>
                            • Case involves criminal acts requiring law enforcement intervention
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="summary" class="form-label">
                            <i class="fas fa-file-alt me-1"></i>Case Summary <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('summary') is-invalid @enderror" 
                                  id="summary" 
                                  name="summary" 
                                  rows="6" 
                                  required
                                  placeholder="Provide a comprehensive summary of the case including key facts, actions taken, and current status">{{ old('summary') }}</textarea>
                        @error('summary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Include chronological events, evidence collected, interviews conducted, and any initial interventions.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="document" class="form-label">
                            <i class="fas fa-paperclip me-1"></i>Supporting Documents <span class="text-danger">*</span>
                        </label>
                        <input type="file" 
                               class="form-control @error('document') is-invalid @enderror" 
                               id="document" 
                               name="document" 
                               accept=".pdf,.doc,.docx,.jpg,.png">
                        @error('document')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Upload relevant documents, photos, or reports. Maximum file size: 10MB. 
                            Supported formats: PDF, DOC, DOCX.
                        </div>
                    </div>

                    <!-- Agency Contact Information -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="card-title"><i class="fas fa-address-book me-2"></i>Agency Contact Information</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary">Law Enforcement</h6>
                                    <p class="small mb-1"><strong>PNP Emergency:</strong> 911</p>
                                    <p class="small mb-1"><strong>PNP Women & Children:</strong> 8722-0650</p>
                                    <p class="small mb-3"><strong>NBI:</strong> 8525-4093</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary">Social Services</h6>
                                    <p class="small mb-1"><strong>DSWD:</strong> (02) 8931-8101</p>
                                    <p class="small mb-1"><strong>DOJ:</strong> 8523-8481</p>
                                    <p class="small mb-3"><strong>DOH:</strong> (02) 8651-7800</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legal Notice -->
                    <div class="alert alert-warning border-0">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="alert-heading mb-2">Referral Guidelines</h6>
                                <ul class="mb-2">
                                    <li>Ensure all case information is accurate and complete</li>
                                    <li>Follow up with the receiving agency within 3-5 business days</li>
                                    <li>Maintain confidentiality of all sensitive information</li>
                                    <li>Inform the victim/petitioner about the referral process</li>
                                    <li>Document all communications with the receiving agency</li>
                                </ul>
                                <p class="mb-0 small">
                                    <strong>Note:</strong> This referral will automatically update the case status to "Referred" 
                                    and notify the case reporter about the referral.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('official.referrals.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-share-square me-1"></i>Submit Referral
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Auto-populate case summary when incident is selected
        $('#incident_id').on('change', function() {
            const incidentId = $(this).val();
            if (incidentId) {
                // You can make an AJAX call to get incident details
                // For now, we'll use a placeholder
                $('#summary').focus();
            }
        });

        // Agency-specific contact auto-fill
        $('#agency_name').on('change', function() {
            const agency = $(this).val();
            const contacts = {
                'Philippine National Police (PNP)': '911 / 8722-0650',
                'Department of Social Welfare and Development (DSWD)': '(02) 8931-8101',
                'Department of Justice (DOJ)': '8523-8481',
                'Department of Health (DOH)': '(02) 8651-7800',
                'Women and Children Protection Center': '8722-0650'
            };
            
            if (contacts[agency]) {
                $('#agency_contact').val(contacts[agency]);
            }
        });

        // Dynamic reason suggestions based on agency
        $('#agency_name').on('change', function() {
            const agency = $(this).val();
            const reasons = {
                'Philippine National Police (PNP)': 'Case involves criminal acts that require police investigation and potential prosecution under criminal law.',
                'Department of Social Welfare and Development (DSWD)': 'Victim requires immediate social services, counseling, temporary shelter, or financial assistance.',
                'Department of Justice (DOJ)': 'Case requires legal expertise for prosecution and coordination with law enforcement agencies.',
                'Department of Health (DOH)': 'Victim requires immediate medical attention, psychological evaluation, or specialized healthcare services.',
                'Women and Children Protection Center': 'Case involves specialized protection services for women and children victims of violence.'
            };
            
            if (reasons[agency] && $('#referral_reason').val() === '') {
                $('#referral_reason').val(reasons[agency]);
            }
        });
    });
</script>
@endpush