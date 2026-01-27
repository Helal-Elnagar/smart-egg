@extends('dashboard::layouts.master')

@section('title', __('Supplier Details'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.suppliers.index') }}">{{ __('Suppliers') }}</a></li>
    <li class="breadcrumb-item active">#{{ $supplier->id }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0">{{ $supplier->name }}</h5>
            @php $statusMap = ['pending'=>__('Pending'),'approved'=>__('Approved'),'rejected'=>__('Rejected')]; @endphp
            <span class="badge text-bg-secondary text-capitalize">{{ $statusMap[strtolower($supplier->review_status)] ?? $supplier->review_status }}</span>
        </div>
        <div class="d-flex gap-2">
            @if(strtolower($supplier->review_status) !== 'approved')
                <form method="POST" action="{{ route('dashboard.suppliers.approve', $supplier->id) }}">
                    @csrf
                    <button class="btn btn-success">{{ __('Approve') }}</button>
                </form>
            @endif
            @if(strtolower($supplier->review_status) !== 'rejected')
                <button class="btn btn-danger" type="button" data-bs-toggle="collapse" data-bs-target="#rejectForm" aria-expanded="false" aria-controls="rejectForm">{{ __('Reject') }}</button>
            @endif
            <a href="{{ route('dashboard.suppliers.edit', $supplier->id) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> {{ __('Edit') }}
            </a>
            <a href="{{ route('dashboard.suppliers.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
    </div>
    <div class="card-body">
        <div id="rejectForm" class="collapse mb-3">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">{{ __('Provide Rejection Reason') }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dashboard.suppliers.reject', $supplier->id) }}" class="row g-3">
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

        <ul class="nav nav-tabs" id="supplierTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-personal" data-bs-toggle="tab" data-bs-target="#pane-personal" type="button" role="tab">{{ __('Personal Information') }}</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-business" data-bs-toggle="tab" data-bs-target="#pane-business" type="button" role="tab">{{ __('Business Information') }}</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-bank" data-bs-toggle="tab" data-bs-target="#pane-bank" type="button" role="tab">{{ __('Bank Information') }}</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-images" data-bs-toggle="tab" data-bs-target="#pane-images" type="button" role="tab">{{ __('Images') }}</button>
            </li>
        </ul>
        <div class="tab-content mt-3" id="supplierTabsContent">
            <div class="tab-pane fade show active" id="pane-personal" role="tabpanel" aria-labelledby="tab-personal">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Name') }}</label>
                        <div class="fw-semibold">{{ $supplier->name }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Email') }}</label>
                        <div class="fw-semibold">{{ $supplier->email }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Phone') }}</label>
                        <input type="tel" class="form-control tel-input" value="{{ $supplier->phone }}" disabled>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Account Type') }}</label>
                        <div class="fw-semibold text-capitalize">{{ __($supplier->account_type) }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Review Status') }}</label>
                        <div class="fw-semibold text-capitalize">{{ $statusMap[strtolower($supplier->review_status)] ?? $supplier->review_status }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Active') }}</label>
                        <div class="fw-semibold">{{ $supplier->is_active ? __('Yes') : __('No') }}</div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label text-muted">{{ __('Product Types') }}</label>
                        <div class="fw-semibold">{{ implode(', ', array_map(fn($type) => __($type), (array) ($supplier->product_types ?? []))) }}</div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="pane-business" role="tabpanel" aria-labelledby="tab-business">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Commercial Registration Number') }}</label>
                        <div class="fw-semibold">{{ $supplier->commercial_registration_number }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Commercial Issue Date') }}</label>
                        <div class="fw-semibold">{{ optional($supplier->commercial_issue_date)->format('Y-m-d') }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Commercial Expiry Date') }}</label>
                        <div class="fw-semibold">{{ optional($supplier->commercial_expiry_date)->format('Y-m-d') }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Tax Number') }}</label>
                        <div class="fw-semibold">{{ $supplier->tax_number }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Municipality License Number') }}</label>
                        <div class="fw-semibold">{{ $supplier->municipality_license_number }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Municipality Issue Date') }}</label>
                        <div class="fw-semibold">{{ optional($supplier->municipality_issue_date)->format('Y-m-d') }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Municipality Expiry Date') }}</label>
                        <div class="fw-semibold">{{ optional($supplier->municipality_expiry_date)->format('Y-m-d') }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Region') }}</label>
                        <div class="fw-semibold">{{ optional($supplier->region)->name }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('City') }}</label>
                        <div class="fw-semibold">{{ optional($supplier->city)->name }}</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted">{{ __('Map Location') }}</label>
                        <div class="fw-semibold">{{ $supplier->map_location }}</div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="pane-bank" role="tabpanel" aria-labelledby="tab-bank">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Bank Name') }}</label>
                        <div class="fw-semibold">{{ $supplier->bank_name }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Beneficiary Name') }}</label>
                        <div class="fw-semibold">{{ $supplier->beneficiary_name }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Account Number') }}</label>
                        <div class="fw-semibold">{{ $supplier->account_number }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('IBAN') }}</label>
                        <div class="fw-semibold">{{ $supplier->iban }}</div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="pane-images" role="tabpanel" aria-labelledby="tab-images">
                <div class="row g-4">
                    @php
                        $logoUrl = $supplier->getFirstMediaUrl('supplier_logo');
                        $crUrl = $supplier->getFirstMediaUrl('supplier_commercial_document');
                        $taxUrl = $supplier->getFirstMediaUrl('supplier_tax_certificate');
                        $municipalityUrl = $supplier->getFirstMediaUrl('supplier_municipality_license');
                        $phoneOwnershipUrl = $supplier->getFirstMediaUrl('supplier_phone_ownership');
                    @endphp
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header fw-semibold">{{ __('Logo') }}</div>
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
                                        <img src="{{ $crUrl }}" alt="cr" class="img-fluid rounded border" />
                                    </a>
                                @else
                                    <p class="text-muted">{{ __('No Image') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header fw-semibold">{{ __('Tax Certificate Image') }}</div>
                            <div class="card-body text-center">
                                @if($taxUrl)
                                    <a href="{{ $taxUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $taxUrl }}" alt="tax" class="img-fluid rounded border" />
                                    </a>
                                @else
                                    <p class="text-muted">{{ __('No Image') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header fw-semibold">{{ __('Municipality License Image') }}</div>
                            <div class="card-body text-center">
                                @if($municipalityUrl)
                                    <a href="{{ $municipalityUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $municipalityUrl }}" alt="municipality" class="img-fluid rounded border" />
                                    </a>
                                @else
                                    <p class="text-muted">{{ __('No Image') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header fw-semibold">{{ __('Phone Ownership Image') }}</div>
                            <div class="card-body text-center">
                                @if($phoneOwnershipUrl)
                                    <a href="{{ $phoneOwnershipUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $phoneOwnershipUrl }}" alt="phone ownership" class="img-fluid rounded border" />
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

