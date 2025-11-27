@php
  $headers = [
    ['label' => '', 'key' => 'select', 'sortable' => false],
    ['label' => '#', 'key' => 'id', 'sortable' => true],
    ['label' => __('Image'), 'key' => 'image', 'sortable' => false],
    ['label' => __('Name'), 'key' => 'name', 'sortable' => true],
    ['label' => __('Review'), 'key' => 'body', 'sortable' => false],
    ['label' => __('Sort Order'), 'key' => 'sort_order', 'sortable' => true],
    ['label' => __('Status'), 'key' => 'is_active', 'sortable' => true],
    ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
  ];
@endphp

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="reviews-table">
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
                  <a href="#" class="text-secondary sort-asc" title="@lang('Sort Ascending')"><i class="bi bi-arrow-up"></i></a>
                  <a href="#" class="text-secondary sort-desc" title="@lang('Sort Descending')"><i class="bi bi-arrow-down"></i></a>
                </span>
              @endif
            </div>
          </th>
        @endforeach
      </tr>
    </thead>
    <tbody>
    @forelse($reviews as $review)
      <tr>
        <td><input type="checkbox" class="row-select" value="{{ $review->id }}" /></td>
        <td>{{ $review->id }}</td>
        <td>
          @if($review->image)
          <img src="{{ asset('storage/'.$review->image) }}" alt="{{ $review->name }}"
               class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
          @else
          <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center"
               style="width: 50px; height: 50px;">
            <i class="bi bi-person text-white"></i>
          </div>
          @endif
        </td>
        <td>{{ $review->name }}</td>
        <td>{{ Str::limit($review->body, 50) }}</td>
        <td>{{ $review->sort_order }}</td>
        <td>
                        {!! toggleBooleanView($review, route('dashboard.model.toggle', ['model' => 'ClientReview', 'id' => $review->id, 'field' => 'is_active', 'module' => 'ClientReview']), 'is_active', 1) !!}
                    </td>
        <td class="text-center">
          <div class="btn-group" role="group">
            <a href="{{ route('dashboard.client-reviews.edit', $review->id) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn btn-sm btn-outline-danger delete-one-btn" data-id="{{ $review->id }}" title="{{ __('Delete') }}">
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

<x-dashboard::pagination :items="$reviews" />
