@extends('layouts.app')

@section('title', 'View BPO Details')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center py-4">
        <h1 class="h3 mb-0">BPO Details</h1>
        <div>
            <a href="{{ route('bpo.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('bpo.edit', $bpo) }}" class="btn btn-primary ms-2">
                    <i class="fas fa-edit me-2"></i>Edit BPO
                </a>
            @endif
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="card-title mb-4">Basic Information</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 150px;">BPO Number:</th>
                            <td>{{ str_pad($bpo->id, 6, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge bg-{{ $bpo->status === 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($bpo->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Date Issued:</th>
                            <td>{{ $bpo->created_at->format('F d, Y') }}</td>
                        </tr>
                        <tr>
                            <th>Last Updated:</th>
                            <td>{{ $bpo->updated_at->format('F d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-6">
                    <h5 class="card-title mb-4">Additional Details</h5>
                    <div class="card bg-light">
                        <div class="card-body">
                            <p class="mb-0">{{ $bpo->details ?? 'No additional details available.' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($bpo->attachments)
            <div class="row mt-4">
                <div class="col-12">
                    <h5 class="card-title mb-4">Attachments</h5>
                    <div class="list-group">
                        @foreach(json_decode($bpo->attachments) as $attachment)
                            <a href="{{ Storage::url($attachment->path) }}" 
                               class="list-group-item list-group-item-action"
                               target="_blank">
                                <i class="fas fa-file me-2"></i>
                                {{ $attachment->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.table th {
    font-weight: 600;
    color: #6c757d;
}
</style>
@endpush