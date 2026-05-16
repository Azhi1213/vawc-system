@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mb-4 p-4 rounded-3 text-white" style="background: linear-gradient(135deg, #4a154b, #8e44ad);">
        <div class="d-flex align-items-center">
            <div class="me-3" style="font-size: 2rem;"><i class="fas fa-user-shield"></i></div>
            <div>
                <h1 class="h3 mb-1">Privacy Policy</h1>
                <div class="small opacity-75">Your privacy and data security are our priority.</div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Overview</h2>
                    <p class="text-muted mb-0">We collect only the data necessary to process incident reports and provide support. Data is stored securely and accessed only by authorized personnel.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3"><i class="fas fa-database me-2 text-primary"></i>Information We Collect</h2>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex mb-3">
                            <span class="text-primary me-3"><i class="fas fa-check-circle"></i></span>
                            <div>
                                <strong>Account details</strong>
                                <div class="text-muted small">Name, email, and authentication data for secure access.</div>
                            </div>
                        </li>
                        <li class="d-flex mb-3">
                            <span class="text-primary me-3"><i class="fas fa-check-circle"></i></span>
                            <div>
                                <strong>Incident reports</strong>
                                <div class="text-muted small">Information provided to create and manage reports.</div>
                            </div>
                        </li>
                        <li class="d-flex">
                            <span class="text-primary me-3"><i class="fas fa-check-circle"></i></span>
                            <div>
                                <strong>System metadata</strong>
                                <div class="text-muted small">Logs to improve reliability and security.</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3"><i class="fas fa-shield-alt me-2 text-primary"></i>How We Protect Your Data</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="fw-semibold mb-1"><i class="fas fa-lock me-2"></i>Access Controls</div>
                                <div class="text-muted small">Strict role-based access for authorized personnel only.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="fw-semibold mb-1"><i class="fas fa-file-signature me-2"></i>Data Integrity</div>
                                <div class="text-muted small">Audit trails and activity logs to ensure accountability.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3"><i class="fas fa-user-lock me-2 text-primary"></i>Your Rights</h2>
                    <p class="text-muted">You may request access, correction, or deletion of your personal data as permitted by law. For assistance, please contact your barangay office.</p>
                    <div class="d-flex align-items-center text-muted small">
                        <i class="far fa-clock me-2"></i>Last updated: {{ now()->format('F d, Y') }}
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('welcome') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </a>
                <a href="{{ route('terms') }}" class="btn btn-primary">
                    <i class="fas fa-file-contract me-2"></i>View Terms of Service
                </a>
            </div>
        </div>
    </div>
    </div>
@endsection


