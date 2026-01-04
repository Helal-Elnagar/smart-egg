@extends('dashboard::layouts.master')

@section('title', __('roles.roles') . ' - ' . __('roles.create'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.roles.index') }}">@lang('Roles')</a></li>
    <li class="breadcrumb-item active">@lang('Roles')</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">@lang('Roles')</h5>
            <a href="{{ route('dashboard.roles.index') }}" class="btn btn-outline-secondary">@lang('Roles')</a>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.roles.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">@lang('Name')</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                            placeholder="@lang('Name')" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3 mt-4">
                    <label class="form-label fw-bold">@lang('Permissions')</label>
                    <p class="text-muted small">@lang('Select Permissions')</p>

                    <div class="permissions-container">
                        @foreach ($groupedPermissions as $resource => $actions)
                            <div class="permission-group border rounded mb-3">
                                <div class="permission-header d-flex justify-content-between align-items-center p-3 bg-light">
                                    <div class="d-flex align-items-center gap-2"
                                         style="cursor: pointer; flex: 1;"
                                         data-bs-toggle="collapse"
                                         data-bs-target="#collapse-{{ $resource }}">
                                        <i class="bi bi-chevron-down transition-icon"></i>
                                        <h6 class="mb-0 text-capitalize fw-semibold">{{ ucfirst($resource) }}</h6>
                                        <span class="badge bg-secondary small">{{ count($actions) }}</span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="#" class="text-primary text-decoration-none small select-all-link" data-resource="{{ $resource }}" data-action="select">
                                            @lang('Select All')
                                        </a>
                                        <span class="text-muted small">|</span>
                                        <a href="#" class="text-danger text-decoration-none small deselect-all-link" data-resource="{{ $resource }}" data-action="deselect">
                                            @lang('Deselect All')
                                        </a>
                                    </div>
                                </div>
                                <div class="collapse show" id="collapse-{{ $resource }}">
                                    <div class="permission-body p-3 bg-white">
                                        <div class="row g-3">
                                            @foreach ($actions as $action => $permission)
                                                <div class="col-md-6 col-lg-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input permission-checkbox"
                                                               type="checkbox"
                                                               name="permissions[]"
                                                               value="{{ $permission }}"
                                                               id="permission-{{ $permission }}"
                                                               data-resource="{{ $resource }}"
                                                               {{ in_array($permission, old('permissions', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label d-flex align-items-center gap-2" for="permission-{{ $permission }}">
                                                            @if($action === 'view')
                                                                <i class="bi bi-eye text-info"></i>
                                                                <span>@lang('View')</span>
                                                            @elseif($action === 'create')
                                                                <i class="bi bi-plus-circle text-success"></i>
                                                                <span>@lang('Create')</span>
                                                            @elseif($action === 'edit')
                                                                <i class="bi bi-pencil text-warning"></i>
                                                                <span>@lang('Edit')</span>
                                                            @elseif($action === 'delete')
                                                                <i class="bi bi-trash text-danger"></i>
                                                                <span>@lang('Delete')</span>
                                                            @else
                                                                <i class="bi bi-gear text-secondary"></i>
                                                                <span>{{ $action }}</span>
                                                            @endif
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">@lang('Save')</button>
                    <a href="{{ route('dashboard.roles.index') }}" class="btn btn-light">@lang('Roles')</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .permission-group {
        transition: all 0.2s ease;
    }
    .permission-group:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .permission-header {
        transition: background-color 0.2s ease;
    }
    .permission-header:hover {
        background-color: #e9ecef !important;
    }
    .transition-icon {
        transition: transform 0.3s ease;
    }
    .collapsed .transition-icon {
        transform: rotate(-90deg);
    }
    .select-all-link {
        font-size: 0.875rem;
        padding: 0.25rem 0.5rem;
    }
    .select-all-link:hover {
        text-decoration: underline !important;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // Select all permissions for a specific resource
    document.querySelectorAll('.select-all-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const resource = this.dataset.resource;
            const checkboxes = document.querySelectorAll(`.permission-checkbox[data-resource="${resource}"]`);

            checkboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        });
    });

    // Deselect all permissions for a specific resource
    document.querySelectorAll('.deselect-all-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const resource = this.dataset.resource;
            const checkboxes = document.querySelectorAll(`.permission-checkbox[data-resource="${resource}"]`);

            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
        });
    });

    // Handle collapse icon rotation
    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(element => {
        const targetId = element.getAttribute('data-bs-target');
        const targetElement = document.querySelector(targetId);

        element.addEventListener('click', function() {
            this.classList.toggle('collapsed');
        });

        // Listen to Bootstrap collapse events
        if (targetElement) {
            targetElement.addEventListener('show.bs.collapse', function() {
                element.classList.remove('collapsed');
            });
            targetElement.addEventListener('hide.bs.collapse', function() {
                element.classList.add('collapsed');
            });
        }
    });

});
</script>
@endpush
