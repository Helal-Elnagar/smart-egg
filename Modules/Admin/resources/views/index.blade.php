@extends('dashboard::layouts.master')

@section('title', __('Dashboard'))

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('Dashboard') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Welcome Message -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm welcome-card">
                <div class="card-body p-4">
                    <h3 class="mb-2 fw-bold">
                        <i class="bi bi-emoji-smile me-2"></i>
                        {{ __('Welcome back, Admin!') }}
                    </h3>
                    <p class="mb-0" style="opacity: 0.95;">
                        <i class="bi bi-calendar3 me-2"></i>
                        <span id="currentDate"></span>
                    </p>
                </div>  
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Suppliers Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">{{ __('Suppliers') }}</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['suppliers'] }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-shop text-primary fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('dashboard.suppliers.index') }}" class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-eye me-1"></i> {{ __('View Details') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Organizations Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">{{ __('Organizations') }}</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['organizations'] }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-building text-info fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('dashboard.organizations.index') }}" class="btn btn-sm btn-outline-info w-100">
                        <i class="bi bi-eye me-1"></i> {{ __('View Details') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Stores Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">{{ __('Stores') }}</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['stores'] }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-basket text-warning fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('dashboard.stores.index') }}" class="btn btn-sm btn-outline-warning w-100">
                        <i class="bi bi-eye me-1"></i> {{ __('View Details') }}
                    </a>
                </div>
            </div>
        </div>

    
    </div>

    <!-- Order Statistics Cards -->
    <h5 class="mb-3 fw-bold text-dark">{{ __('Order Statistics') }}</h5>
    <div class="row g-4 mb-4">
        <!-- Total Orders -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">{{ __('Total Orders') }}</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['orders_total'] }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-cart text-primary fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Pending Orders -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">{{ __('Pending Orders') }}</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['orders_pending'] }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-clock text-warning fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Completed Orders -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">{{ __('Completed Orders') }}</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['orders_completed'] }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-check-circle text-success fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Cancelled Orders -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">{{ __('Cancelled Orders') }}</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['orders_cancelled'] }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-x-circle text-danger fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Statistics Cards -->
    <h5 class="mb-3 fw-bold text-dark">{{ __('Product Statistics') }}</h5>
    <div class="row g-4 mb-4">
        <!-- Total Products -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">{{ __('Total Products') }}</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['products_total'] }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-box-seam text-info fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Active Products -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">{{ __('Active Products') }}</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['products_active'] }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-check2-square text-success fs-3"></i>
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
    // Display current date in localized format
    function displayCurrentDate() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        // Use app locale or fallback to browser
        const locale = '{{ app()->getLocale() === "ar" ? "ar-SA" : "en-US" }}';
        
        const dateString = now.toLocaleDateString(locale, options);
        document.getElementById('currentDate').textContent = dateString;
    }

    // Call on page load
    displayCurrentDate();
</script>
@endpush