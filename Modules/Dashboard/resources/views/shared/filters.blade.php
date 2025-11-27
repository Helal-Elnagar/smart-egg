@php
  // Reusable filters bar for tables
  // Props:
  // - $prefix: base id prefix (e.g., 'users')
  // - $statusOptions: array of {value,label}
  // - $extraFilters: array of { name, label, type: 'text'|'select'|'date', options?: [] }
  // - $showPerPage: bool
@endphp

<div class="card mb-3">
  <div class="card-body">
    <div class="row g-3 align-items-end">
      <div class="col-12 col-md-3">
        <label for="{{ $prefix }}-search" class="form-label small mb-1">@lang('Search')</label>
        <input id="{{ $prefix }}-search" type="text" class="form-control" placeholder="@lang('Search Placeholder')" />
      </div>

      @if(!empty($statusOptions))
      <div class="col-12 col-md-3">
        <label for="{{ $prefix }}-status" class="form-label small mb-1">@lang('Status')</label>
        <select id="{{ $prefix }}-status" class="form-select">
          @foreach($statusOptions as $opt)
            <option value="{{ $opt['value'] }}" {{ request('status', '') == $opt['value'] ? 'selected' : '' }}>{{ $opt['label'] }}</option>
          @endforeach
        </select>
      </div>
      @endif

      <div class="col-12 col-md-3">
        <label for="{{ $prefix }}-date-from" class="form-label small mb-1">@lang('From Date')</label>
        <input id="{{ $prefix }}-date-from" type="date" class="form-control" />
      </div>

      <div class="col-12 col-md-3">
        <label for="{{ $prefix }}-date-to" class="form-label small mb-1">@lang('To Date')</label>
        <input id="{{ $prefix }}-date-to" type="date" class="form-control" />
      </div>

      @foreach(($extraFilters ?? []) as $f)
        <div class="col-12 col-md-3">
          <label for="{{ $prefix }}-filter-{{ $f['name'] }}" class="form-label small mb-1">{{ $f['label'] }}</label>
          @if(($f['type'] ?? 'text') === 'select')
            <select id="{{ $prefix }}-filter-{{ $f['name'] }}" class="form-select">
              @foreach(($f['options'] ?? []) as $opt)
                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
              @endforeach
            </select>
          @elseif(($f['type'] ?? '') === 'date')
            <input id="{{ $prefix }}-filter-{{ $f['name'] }}" type="date" class="form-control" />
          @else
            <input id="{{ $prefix }}-filter-{{ $f['name'] }}" type="text" class="form-control" />
          @endif
        </div>
      @endforeach

      <div class="col-12 d-flex justify-content-between align-items-center gap-2">
        <button id="{{ $prefix }}-reset-filters" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-arrow-counterclockwise me-1"></i>
          @lang('Reset Filters')
        </button>
        <button id="{{ $prefix }}-delete-selected" class="btn btn-sm btn-outline-danger d-none">
          <i class="bi bi-trash me-1"></i>
          @lang('Delete Selected')
        </button>
      </div>
    </div>
  </div>
</div>