<!-- File: resources/views/incidents/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit Incident Report - VAWC System')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Incident Report
                </h4>
                <p class="text-muted mb-0 mt-1">Update the details of your incident report</p>
            </div>
            <div class="card-body">
                <form action="{{ route('incidents.update', $incident) }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')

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
                                    <option value="Physical Violence" {{ old('incident_type', $incident->incident_type) === 'Physical Violence' ? 'selected' : '' }}>Physical Violence</option>
                                    <option value="Sexual Violence" {{ old('incident_type', $incident->incident_type) === 'Sexual Violence' ? 'selected' : '' }}>Sexual Violence</option>
                                    <option value="Psychological Violence" {{ old('incident_type', $incident->incident_type) === 'Psychological Violence' ? 'selected' : '' }}>Psychological Violence</option>
                                    <option value="Economic Abuse" {{ old('incident_type', $incident->incident_type) === 'Economic Abuse' ? 'selected' : '' }}>Economic Abuse</option>
                                    <option value="Child Abuse" {{ old('incident_type', $incident->incident_type) === 'Child Abuse' ? 'selected' : '' }}>Child Abuse</option>
                                    <option value="Stalking/Harassment" {{ old('incident_type', $incident->incident_type) === 'Stalking/Harassment' ? 'selected' : '' }}>Stalking/Harassment</option>
                                    <option value="Threats" {{ old('incident_type', $incident->incident_type) === 'Threats' ? 'selected' : '' }}>Threats</option>
                                    <option value="Other" {{ old('incident_type', $incident->incident_type) === 'Other' ? 'selected' : '' }}>Other</option>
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
                                       value="{{ old('incident_date', $incident->incident_date->format('Y-m-d\TH:i')) }}" 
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
                               value="{{ old('location', $incident->location) }}" 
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
                                  placeholder="Please provide a detailed description of what happened.">{{ old('description', $incident->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($incident->image_path)
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-image me-1"></i>Current Evidence
                            </label>
                            <div class="border rounded p-3">
                                <img src="{{ $incident->image_url }}" alt="Current evidence" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                <div class="mt-2">
                                    <small class="text-muted">Current file uploaded</small>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label for="image" class="form-label">
                            <i class="fas fa-image me-1"></i>
                            @if($incident->image_path)
                                Replace Supporting Evidence (Optional)
                            @else
                                Supporting Evidence (Optional)
                            @endif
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
                            <i class="fas fa-info-circle me-1"></i>
                            Maximum file size: 10MB. Supported formats: JPG, PNG, GIF.
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="alert-heading mb-2">Important Note</h6>
                                <p class="mb-0">You can only edit this report while it has a "Pending" status. Once it has been reviewed by officials, editing will no longer be possible.</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('incidents.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection