
<!-- File: resources/views/official/bpo/create.blade.php -->
@extends('layouts.app')

@section('title', 'Create BPO - VAWC System')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-gavel me-2"></i>Create Barangay Protection Order (BPO)
                </h4>
                <p class="text-muted mb-0 mt-1">Issue a legal protection order for the incident case</p>
            </div>
            <div class="card-body">
                <form action="{{ route('official.bpo.store') }}" method="POST" novalidate>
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
                                @foreach(\App\Models\Incident::where('status', 'in_review')->whereDoesntHave('bpo')->get() as $case)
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
                        <!-- Respondent Information -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3"><i class="fas fa-user me-1"></i>Respondent Information</h6>
                            
                            <div class="mb-3">
                                <label for="respondent_name" class="form-label">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('respondent_name') is-invalid @enderror" 
                                       id="respondent_name" 
                                       name="respondent_name" 
                                       value="{{ old('respondent_name') }}" 
                                       required
                                       placeholder="Enter respondent's full name">
                                @error('respondent_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="respondent_address" class="form-label">
                                    Address <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('respondent_address') is-invalid @enderror" 
                                          id="respondent_address" 
                                          name="respondent_address" 
                                          rows="3" 
                                          required
                                          placeholder="Enter respondent's complete address">{{ old('respondent_address') }}</textarea>
                                @error('respondent_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Petitioner Information -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3"><i class="fas fa-user-check me-1"></i>Petitioner Information</h6>
                            
                            <div class="mb-3">
                                <label for="petitioner_name" class="form-label">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('petitioner_name') is-invalid @enderror" 
                                       id="petitioner_name" 
                                       name="petitioner_name" 
                                       value="{{ old('petitioner_name', $incident ? $incident->user->full_name : '') }}" 
                                       required
                                       placeholder="Enter petitioner's full name">
                                @error('petitioner_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="petitioner_address" class="form-label">
                                    Address <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('petitioner_address') is-invalid @enderror" 
                                          id="petitioner_address" 
                                           <textarea class="form-control @error('petitioner_address') is-invalid @enderror" 
                                          id="petitioner_address" 
                                          name="petitioner_address" 
                                          rows="3" 
                                          required
                                          placeholder="Enter petitioner's complete address">{{ old('petitioner_address', $incident ? $incident->user->address : '') }}</textarea>
                                @error('petitioner_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- BPO Details -->
                    <h6 class="text-primary mb-3 mt-4"><i class="fas fa-gavel me-1"></i>Protection Order Details</h6>
                    
                    <div class="mb-3">
                        <label for="protection_orders" class="form-label">
                            Protection Orders <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('protection_orders') is-invalid @enderror" 
                                  id="protection_orders" 
                                  name="protection_orders" 
                                  rows="6" 
                                  required
                                  placeholder="Specify the protection orders that the respondent must comply with">{{ old('protection_orders') }}</textarea>
                        @error('protection_orders')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <strong>Common protection orders include:</strong><br>
                            • Prohibiting the respondent from threatening or harming the petitioner<br>
                            • Ordering the respondent to stay away from the petitioner's residence, school, or workplace<br>
                            • Prohibiting any form of contact (direct or indirect)<br>
                            • Ordering temporary custody arrangements if children are involved
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="effective_date" class="form-label">
                                    <i class="fas fa-calendar-check me-1"></i>Effective Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       class="form-control @error('effective_date') is-invalid @enderror" 
                                       id="effective_date" 
                                       name="effective_date" 
                                       value="{{ old('effective_date', now()->format('Y-m-d')) }}" 
                                       required
                                       min="{{ now()->format('Y-m-d') }}">
                                @error('effective_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="expiry_date" class="form-label">
                                    <i class="fas fa-calendar-times me-1"></i>Expiry Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       class="form-control @error('expiry_date') is-invalid @enderror" 
                                       id="expiry_date" 
                                       name="expiry_date" 
                                       value="{{ old('expiry_date', now()->addDays(30)->format('Y-m-d')) }}" 
                                       required
                                       min="{{ now()->addDay()->format('Y-m-d') }}">
                                @error('expiry_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="conditions" class="form-label">
                            <i class="fas fa-list-ul me-1"></i>Additional Conditions <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('conditions') is-invalid @enderror" 
                                  id="conditions" 
                                  name="conditions" 
                                  rows="4" 
                                  placeholder="Any additional conditions or special instructions">{{ old('conditions') }}</textarea>
                        @error('conditions')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Additional conditions such as counseling requirements, community service, or other rehabilitative measures.
                        </div>
                    </div>

                    <!-- Legal Notice -->
                    <div class="alert alert-warning border-0">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="alert-heading mb-2">Legal Notice</h6>
                                <p class="mb-2">By issuing this Barangay Protection Order, you certify that:</p>
                                <ul class="mb-2">
                                    <li>All information provided is accurate and complete</li>
                                    <li>The protection order is necessary for the safety of the petitioner</li>
                                    <li>You have the authority to issue this order under Republic Act 9262</li>
                                    <li>The respondent will be properly served with this order</li>
                                </ul>
                                <p class="mb-0 small">
                                    <strong>Important:</strong> Violation of a BPO is punishable under the law. Ensure proper documentation and follow-up.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('official.bpo.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-gavel me-1"></i>Issue BPO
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
        // Auto-populate common protection orders
        $('#protection_orders').on('focus', function() {
            if ($(this).val() === '') {
                $(this).val(`The respondent is hereby ORDERED to:

1. Refrain from committing any act of violence against the petitioner and/or his/her family members;

2. Stay away from the petitioner's residence, school, place of work, or any place frequented by the petitioner at a distance of at least 100 meters;

3. Refrain from personally or through another person threatening to cause bodily harm to the petitioner;

4. Refrain from harassing, following, or attempting to communicate with the petitioner through any means including but not limited to personal, telephone, cellular phone, e-mail, text messages, letters, or other forms of communication;

5. Surrender any licensed firearm and/or weapon in his/her possession for the duration of this protection order;

6. Stay away from the petitioner's children and refrain from removing them from the custody of the petitioner without written consent.`);
            }
        });

        // Validate expiry date is after effective date
        $('#effective_date, #expiry_date').on('change', function() {
            const effectiveDate = new Date($('#effective_date').val());
            const expiryDate = new Date($('#expiry_date').val());
            
            if (effectiveDate && expiryDate && expiryDate <= effectiveDate) {
                $('#expiry_date').addClass('is-invalid');
                if (!$('#expiry_date').next('.invalid-feedback').length) {
                    $('#expiry_date').after('<div class="invalid-feedback">Expiry date must be after effective date</div>');
                }
            } else {
                $('#expiry_date').removeClass('is-invalid');
                $('#expiry_date').next('.invalid-feedback').remove();
            }
        });
    });
</script>
@endpush