@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mb-4 p-4 rounded-3 text-white" style="background: linear-gradient(135deg, #4a154b, #8e44ad);">
        <div class="d-flex align-items-center">
            <div class="me-3" style="font-size: 2rem;"><i class="fas fa-file-contract"></i></div>
            <div>
                <h1 class="h3 mb-1">Terms of Service</h1>
                <div class="small opacity-75">Understand your responsibilities when using the platform.</div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3"><i class="fas fa-scale-balanced me-2 text-primary"></i>Acceptable Use</h2>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex mb-3">
                            <span class="text-primary me-3"><i class="fas fa-check-circle"></i></span>
                            <div>
                                <strong>Accurate information</strong>
                                <div class="text-muted small">Provide truthful details when creating reports and updates.</div>
                            </div>
                        </li>
                        <li class="d-flex mb-3">
                            <span class="text-primary me-3"><i class="fas fa-check-circle"></i></span>
                            <div>
                                <strong>Respectful conduct</strong>
                                <div class="text-muted small">Use language and behavior appropriate for a public service platform.</div>
                            </div>
                        </li>
                        <li class="d-flex">
                            <span class="text-primary me-3"><i class="fas fa-check-circle"></i></span>
                            <div>
                                <strong>Security awareness</strong>
                                <div class="text-muted small">Keep your account secure and report suspicious activity.</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3"><i class="fas fa-user-shield me-2 text-primary"></i>User Responsibilities</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="fw-semibold mb-1"><i class="fas fa-id-card me-2"></i>Account Security</div>
                                <div class="text-muted small">Maintain the confidentiality of your login credentials at all times.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="fw-semibold mb-1"><i class="fas fa-triangle-exclamation me-2"></i>Prohibited Actions</div>
                                <div class="text-muted small">No abusive use, false reports, or attempts to compromise the system.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3"><i class="fas fa-gavel me-2 text-primary"></i>Changes and Enforcement</h2>
                    <p class="text-muted">We may update these terms to improve the platform and ensure compliance with relevant policies. Violations may result in warnings, restrictions, or account suspension.</p>
                    <div class="d-flex align-items-center text-muted small">
                        <i class="far fa-clock me-2"></i>Last updated: {{ now()->format('F d, Y') }}
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('welcome') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </a>
                <a href="{{ route('privacy') }}" class="btn btn-primary">
                    <i class="fas fa-user-shield me-2"></i>View Privacy Policy
                </a>
            </div>
        </div>
    </div>
    </div>
@endsection


