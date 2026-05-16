<!-- File: resources/views/incidents/create.blade.php -->
@extends('layouts.app')

@section('title', 'Report Incident - VAWC System')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Report New Incident
                </h4>
                <p class="text-muted mb-0 mt-1">Provide details about the incident to help us assist you better</p>
            </div>
            <div class="card-body">
                <form action="{{ route('incidents.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="incident_type" class="form-label">
                                    <i class="fas fa-tag me-1"></i>Incident Type <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('incident_type') is-invalid @enderror" 
                                        id="incident_type" 
                                        name="incident_type" 
                                        required>
                                    <option value="">Select incident type</option>
                                    <option value="Physical Violence" {{ old('incident_type') === 'Physical Violence' ? 'selected' : '' }}>Physical Violence</option>
                                    <option value="Sexual Violence" {{ old('incident_type') === 'Sexual Violence' ? 'selected' : '' }}>Sexual Violence</option>
                                    <option value="Psychological Violence" {{ old('incident_type') === 'Psychological Violence' ? 'selected' : '' }}>Psychological Violence</option>
                                    <option value="Economic Abuse" {{ old('incident_type') === 'Economic Abuse' ? 'selected' : '' }}>Economic Abuse</option>
                                    <option value="Child Abuse" {{ old('incident_type') === 'Child Abuse' ? 'selected' : '' }}>Child Abuse</option>
                                    <option value="Stalking/Harassment" {{ old('incident_type') === 'Stalking/Harassment' ? 'selected' : '' }}>Stalking/Harassment</option>
                                    <option value="Threats" {{ old('incident_type') === 'Threats' ? 'selected' : '' }}>Threats</option>
                                    <option value="Other" {{ old('incident_type') === 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('incident_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="incident_date" class="form-label">
                                    <i class="fas fa-calendar me-1"></i>Date and Time of Incident <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" 
                                       class="form-control @error('incident_date') is-invalid @enderror" 
                                       id="incident_date" 
                                       name="incident_date" 
                                       value="{{ old('incident_date') }}" 
                                       required
                                       max="{{ now()->format('Y-m-d\TH:i') }}">
                                @error('incident_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">
                            <i class="fas fa-map-marker-alt me-1"></i>Location of Incident <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('location') is-invalid @enderror" 
                               id="location" 
                               name="location" 
                               value="{{ old('location') }}" 
                               required
                               placeholder="Enter the location where the incident occurred">
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-1"></i>Description of Incident <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="6" 
                                  required
                                  placeholder="Please provide a detailed description of what happened. Include any relevant details that might help in addressing the incident.">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            The more details you provide, the better we can help you. Include names, relationships, and specific actions if comfortable sharing.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label">
                            <i class="fas fa-image me-1"></i>Supporting Evidence <span class="text-danger">*</span>
                        </label>
                        <input type="file" 
                               class="form-control @error('image') is-invalid @enderror" 
                               id="image" 
                               name="image" 
                               accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-shield-alt me-1 text-success"></i>
                            Photos or documents that support your report. Maximum file size: 10MB. Supported formats: JPG, PNG, GIF.
                        </div>
                    </div>

                    <!-- Privacy Notice -->
                    <div class="alert alert-info border-0 mb-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-shield-alt fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="alert-heading mb-2">Privacy and Confidentiality</h6>
                                <p class="mb-2">Your report will be handled with the utmost confidentiality. Information will only be shared with authorized personnel and relevant agencies as necessary for your protection and case resolution.</p>
                                <p class="mb-0 small">
                                    <strong>Important:</strong> If you are in immediate danger, please call 911 or your local emergency number immediately.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i>Submit Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Emergency Contact Modal -->
<div class="modal fade" id="emergencyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Emergency Contacts
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row text-center">
                    <div class="col-12 mb-3">
                        <h6 class="text-danger">If you are in immediate danger, contact:</h6>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 border rounded">
                            <i class="fas fa-phone fa-2x text-danger mb-2"></i>
                            <h6>Emergency</h6>
                            <strong>911</strong>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 border rounded">
                            <i class="fas fa-phone fa-2x text-primary mb-2"></i>
                            <h6>Hotline</h6>
                            <strong>8888</strong>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 border rounded">
                            <i class="fas fa-sms fa-2x text-success mb-2"></i>
                            <h6>Text HELP</h6>
                            <strong>2366</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Set default date to current time
        if (!$('#incident_date').val()) {
            const now = new Date();
            const offset = now.getTimezoneOffset() * 60000;
            const localISOTime = (new Date(now - offset)).toISOString().slice(0, -8);
            $('#incident_date').val(localISOTime);
        }

        // Show emergency modal if specific incident types are selected
        $('#incident_type').change(function() {
            const criticalTypes = ['Physical Violence', 'Sexual Violence', 'Threats'];
            if (criticalTypes.includes($(this).val())) {
                $('#emergencyModal').modal('show');
            }
        });

        // File upload preview
        $('#image').change(function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Create preview if needed
                    console.log('File selected:', file.name);
                }
                reader.readAsDataURL(file);
            }
        });

        // Form validation
        $('form').on('submit', function(e) {
            let isValid = true;
            
            // Check required fields
            $('[required]').each(function() {
                if (!$(this).val()) {
                    $(this).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: $('.is-invalid').first().offset().top - 100
                }, 500);
            }
        });
    });
</script>
@endpush