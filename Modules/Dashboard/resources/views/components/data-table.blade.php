@props([
    'route',
    'prefix',
    'title' => '',
    'icon' => 'bi-table',
    'createRoute' => null,
    'createLabel' => null,
    'deleteRoute' => null,
    'searchFields' => [],
    'dateFilter' => true,
    'perPageOptions' => [10, 25, 50, 100],
    'defaultPerPage' => 10,
    'extraButtons' => null,
    'showBulkDelete' => true,
])

@php
    // Build search fields configuration
    $searchConfig = [];
    foreach ($searchFields as $key => $config) {
        $searchConfig[$key] = array_merge([
            'type' => 'text',
            'label' => ucfirst(str_replace('_', ' ', $key)),
            'placeholder' => '',
            'options' => [],
        ], is_array($config) ? $config : ['label' => $config]);
    }
@endphp

<div class="row">
    <div class="col-12">
        <!-- Filters Section -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <!-- Search Fields -->
                    @foreach($searchConfig as $fieldName => $fieldConfig)
                        <div class="col-12 col-md-3">
                            <label for="{{ $prefix }}-{{ $fieldName }}" class="form-label small">
                                {{ $fieldConfig['label'] }}
                            </label>

                            @if($fieldConfig['type'] === 'select')
                                <select
                                    id="{{ $prefix }}-{{ $fieldName }}"
                                    name="{{ $fieldName }}"
                                    class="form-select search-input"
                                >
                                    @foreach($fieldConfig['options'] as $optValue => $optLabel)
                                        <option value="{{ is_array($optLabel) ? ($optLabel['id'] ?? $optValue) : $optValue }}">
                                            {{ is_array($optLabel) ? ($optLabel['name'] ?? $optLabel) : $optLabel }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input
                                    type="{{ $fieldConfig['type'] }}"
                                    id="{{ $prefix }}-{{ $fieldName }}"
                                    name="{{ $fieldName }}"
                                    class="form-control search-input"
                                    placeholder="{{ $fieldConfig['placeholder'] ?: $fieldConfig['label'] }}"
                                >
                            @endif
                        </div>
                    @endforeach

                    <!-- Date Filters -->
                    @if($dateFilter)
                        <div class="col-12 col-md-3">
                            <label for="{{ $prefix }}-date-from" class="form-label small">@lang('From Date')</label>
                            <input
                                type="date"
                                id="{{ $prefix }}-date-from"
                                name="date_from"
                                class="form-control search-input"
                            >
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="{{ $prefix }}-date-to" class="form-label small">@lang('To Date')</label>
                            <input
                                type="date"
                                id="{{ $prefix }}-date-to"
                                name="date_to"
                                class="form-control search-input"
                            >
                        </div>
                    @endif

                    <!-- Reset Button -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <button type="button" id="{{ $prefix }}-reset-filters" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                @lang('Reset Filters')
                            </button>

                            @if($showBulkDelete)
                                <button type="button" id="{{ $prefix }}-delete-selected" class="btn btn-sm btn-outline-danger d-none">
                                    <i class="bi bi-trash"></i>
                                    @lang('Delete Selected')
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="{{ $icon }}"></i>
                    <span class="fw-bold">{{ $title }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @if($createRoute)
                        <a href="{{ $createRoute }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>
                            {{ $createLabel ?? __('Create') }}
                        </a>
                    @endif

                    @if($extraButtons)
                        {{ $extraButtons }}
                    @endif

                    <label for="{{ $prefix }}-per-page" class="form-label small mb-0">@lang('Rows Per Page')</label>
                    <select id="{{ $prefix }}-per-page" name="per_page" class="form-select form-select-sm search-input" style="min-width: 80px;">
                        @foreach($perPageOptions as $option)
                            <option value="{{ $option }}" {{ $option == $defaultPerPage ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="{{ $prefix }}-table-wrapper" class="p-3 table-content-append">
                {{ $slot }}
            </div>
        </div>

        @include('dashboard::shared.confirm_modals')
    </div>
</div>

@push('scripts')
@include('dashboard::shared.delete_js')
<script src="{{ asset('dashboard/js/ajax-data-table.js') }}"></script>
<script>
    // Initialize DataTable
    if (typeof dt{{ Str::studly($prefix) }} === 'undefined') {
        window.dt{{ Str::studly($prefix) }} = new AjaxDataTable({
            prefix: '{{ $prefix }}',
            route: @json($route),
            deleteRoute: @json($deleteRoute),
        });

        // Initialize DeleteManager (AJAX, no full page reload)
        window.dm{{ Str::studly($prefix) }} = new DeleteManager({
            baseUrl: @json($route),
            bulkUrl: @json($deleteRoute ?? $route),
            wrapperSelector: '#{{ $prefix }}-table-wrapper',
            selectAllId: '#select-all',
            rowCheckboxClass: '.row-select',
            deleteOneBtnClass: '.delete-one-btn',
            bulkDeleteBtnId: '#{{ $prefix }}-delete-selected',
            // Re-fetch the table via AJAX and re-attach bindings
            refreshFn: async () => { await dt{{ Str::studly($prefix) }}.refresh(); dm{{ Str::studly($prefix) }}.attach(); },
            singleModalId: '#deleteOneModal',
            bulkModalId: '#deleteAllModal',
            singleConfirmId: '#confirmDeleteOne',
            bulkConfirmId: '#confirmDeleteAll'
        });
        dm{{ Str::studly($prefix) }}.attach();
    }
</script>
@endpush

