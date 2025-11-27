@php
  // expects $deliveries (LengthAwarePaginator)
  $headers = [
    ['label' => '', 'key' => 'select', 'sortable' => false],
    ['label' => '#', 'key' => 'id', 'sortable' => true],
    ['label' => __('Name'), 'key' => 'name', 'sortable' => true],
    ['label' => __('Phone'), 'key' => 'phone', 'sortable' => false],
    ['label' => __('Email'), 'key' => 'email', 'sortable' => true],
    ['label' => __('Status'), 'key' => 'is_active', 'sortable' => true],
    ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
  ];
  $query = request()->query();
@endphp

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="deliveries-table">
    <thead>
      <tr>
        @foreach($headers as $h)
          <th scope="col" data-key="{{ $h['key'] }}" data-sortable="{{ $h['sortable'] ? 1 : 0 }}" class="{{ $h['key'] === 'actions' ? 'text-center' : '' }}">
            <div class="d-flex align-items-center gap-2 {{ $h['key'] === 'actions' ? 'justify-content-center' : '' }}">
              @if($h['key'] === 'select')
                <input type="checkbox" id="select-all" />
              @else
                <span>{{ $h['label'] }}</span>
              @endif
              @if($h['sortable'])
                <span class="text-nowrap">
                  <a href="#" class="text-secondary sort-asc" title="{{ __('Sort Ascending') }}"><i class="bi bi-arrow-up"></i></a>
                  <a href="#" class="text-secondary sort-desc" title="{{ __('Sort Descending') }}"><i class="bi bi-arrow-down"></i></a>
                </span>
              @endif
            </div>
          </th>
        @endforeach
      </tr>
    </thead>
    <tbody>
    @forelse($items as $delivery)
      <tr>
        <td><input type="checkbox" class="row-select" value="{{ $delivery->id }}" /></td>
        <td>{{ $delivery->id }}</td>
        <td>{{ $delivery->name }}</td>
        <td>{{ $delivery->phone }}</td>
        <td>{{ $delivery->email }}</td>
        <td>
          <span class="badge {{ $delivery->is_active ? 'bg-success' : 'bg-danger' }}">
            {{ $delivery->is_active ? __('Active') : __('Inactive') }}
          </span>
        </td>
        <td class="text-center">
          <div class="btn-group" role="group">
            <a href="{{ route('delivery.deliveries.edit', $delivery->id) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn btn-sm btn-outline-danger delete-one-btn" data-id="{{ $delivery->id }}" title="{{ __('Delete') }}">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="{{ count($headers) }}" class="text-center text-muted">{{ __('No Data Available') }}</td>
      </tr>
    @endforelse
    </tbody>
  </table>
</div>

<x-dashboard::pagination :items="$items" />
