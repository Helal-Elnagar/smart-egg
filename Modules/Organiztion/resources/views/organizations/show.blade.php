@extends('dashboard::layouts.master')

@section('title', __('Organization Details'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.organizations.index') }}">{{ __('Organizations') }}</a></li>
    <li class="breadcrumb-item active">#{{ $organization->id }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0">{{ $organization->full_name }}</h5>
            @php $statusMap = ['pending'=>__('Pending Review'),'reviewed'=>__('Reviewed'),'approved'=>__('Approved'),'rejected'=>__('Rejected')]; @endphp
            <span class="badge text-bg-secondary text-capitalize">{{ $statusMap[$organization->account_status] ?? $organization->account_status }}</span>
        </div>
        <div class="d-flex gap-2">
            @if($organization->account_status !== 'approved')
                <form method="POST" action="{{ route('dashboard.organizations.approve', $organization->id) }}">
                    @csrf
                    <button class="btn btn-success">{{ __('Approve') }}</button>
                </form>
            @endif
            @if($organization->account_status !== 'rejected')
                <button class="btn btn-danger" type="button" data-bs-toggle="collapse" data-bs-target="#rejectForm" aria-expanded="false" aria-controls="rejectForm">{{ __('Reject') }}</button>
            @endif
            <a href="{{ route('dashboard.organizations.edit', $organization->id) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> {{ __('Edit') }}
            </a>
            <a href="{{ route('dashboard.organizations.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
    </div>
    <div class="card-body">
        <div id="rejectForm" class="collapse mb-3">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">{{ __('Provide Rejection Reason') }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dashboard.organizations.reject', $organization->id) }}" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label">{{ __('Reason') }}</label>
                            <textarea name="reason" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-danger">{{ __('Submit Rejection') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <ul class="nav nav-tabs" id="orgTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-personal" data-bs-toggle="tab" data-bs-target="#pane-personal" type="button" role="tab">{{ __('Personal Information') }}</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-org" data-bs-toggle="tab" data-bs-target="#pane-org" type="button" role="tab">{{ __('Organization Information') }}</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-images" data-bs-toggle="tab" data-bs-target="#pane-images" type="button" role="tab">{{ __('Images') }}</button>
            </li>
        </ul>
        <div class="tab-content mt-3" id="orgTabsContent">
            <div class="tab-pane fade show active" id="pane-personal" role="tabpanel" aria-labelledby="tab-personal">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Full Name') }}</label>
                        <div class="fw-semibold">{{ $organization->full_name }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Email') }}</label>
                        <div class="fw-semibold">{{ $organization->email }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Mobile Number') }}</label>
                        <input type="tel" class="form-control tel-input" value="{{ $organization->mobile_number }}" disabled>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Account Type') }}</label>
                        @php $typeMap = ['government'=>__('Government'),'institution'=>__('Institution'),'factory'=>__('Factory'),'company'=>__('Company'),'hospital'=>__('Hospital')]; @endphp
                        <div class="fw-semibold text-capitalize">{{ $typeMap[$organization->account_type] ?? $organization->account_type }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Status') }}</label>
                        <div class="fw-semibold text-capitalize">{{ $statusMap[$organization->account_status] ?? $organization->account_status }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Verified') }}</label>
                        <div class="fw-semibold">{{ $organization->otp_verified ? __('Yes') : __('No') }}</div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="pane-org" role="tabpanel" aria-labelledby="tab-org">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Establishment Name') }}</label>
                        <div class="fw-semibold">{{ $organization->establishment_name }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Commercial Registration Number') }}</label>
                        <div class="fw-semibold">{{ $organization->commercial_registration_number }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Commercial Issue Date') }}</label>
                        <div class="fw-semibold">{{ optional($organization->registration_issue_date)->format('Y-m-d') }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Commercial Expiry Date') }}</label>
                        <div class="fw-semibold">{{ optional($organization->registration_expiry_date)->format('Y-m-d') }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Tax Number') }}</label>
                        <div class="fw-semibold">{{ $organization->tax_number }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Legal Agent Name') }}</label>
                        <div class="fw-semibold">{{ $organization->legal_agent_name }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Region') }}</label>
                        <div class="fw-semibold">{{ optional($organization->region)->name ?? $organization->region }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('City') }}</label>
                        <div class="fw-semibold">{{ optional($organization->city)->name }}</div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="pane-images" role="tabpanel" aria-labelledby="tab-images">
                <div class="row g-4">
                    @php
                        $logoUrl = $organization->getFirstMediaUrl('organization_logo');
                        $crUrl = $organization->getFirstMediaUrl('organization_commercial_document');
                        $agencyUrl = $organization->getFirstMediaUrl('organization_agency_document');
                    @endphp
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header fw-semibold">{{ __('Organization Logo') }}</div>
                            <div class="card-body text-center">
                                @if($logoUrl)
                                    <a href="{{ $logoUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $logoUrl }}" alt="logo" class="img-fluid rounded border" />
                                    </a>
                                @else
                                    <p class="text-muted">{{ __('No Image') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header fw-semibold">{{ __('Commercial Registration Image') }}</div>
                            <div class="card-body text-center">
                                @if($crUrl)
                                    <a href="{{ $crUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $crUrl }}" alt="commercial" class="img-fluid rounded border" />
                                    </a>
                                @else
                                    <p class="text-muted">{{ __('No Image') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header fw-semibold">{{ __('Legal Agency Image') }}</div>
                            <div class="card-body text-center">
                                @if($agencyUrl)
                                    <a href="{{ $agencyUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $agencyUrl }}" alt="agency" class="img-fluid rounded border" />
                                    </a>
                                @else
                                    <p class="text-muted">{{ __('No Image') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
