@php
  $headers = [
    ['label' => '', 'key' => 'select', 'sortable' => false],
    ['label' => '#', 'key' => 'id', 'sortable' => true],
    ['label' => __('Image'), 'key' => 'image', 'sortable' => false],
    ['label' => __('Title'), 'key' => 'title', 'sortable' => true],
    ['label' => __('Status'), 'key' => 'is_active', 'sortable' => true],
    ['label' => __('Author'), 'key' => 'author_id', 'sortable' => false],
    ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
  ];
@endphp

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="blogs-table">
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
    @forelse($blogs as $b)
      <tr>
        <td><input type="checkbox" class="row-select" value="{{ $b->id }}" /></td>
        <td>{{ $b->id }}</td>
        <td>
            @if($b->hasMedia('blogs'))
                <img src="{{ $b->getFirstMediaUrl('blogs', 'thumb') }}" alt="{{ $b->title }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
            @else
                <span class="text-muted">No Image</span>
            @endif
        </td>
        <td>{{ $b->title }}</td>
        <td>
                        {!! toggleBooleanView($b, route('dashboard.model.toggle', ['model' => 'Blog', 'id' => $b->id, 'field' => 'is_active', 'module' => 'Blog']), 'is_active', 1) !!}
                    </td>
        <td>{{ $b->author?->name }}</td>
        <td class="text-center">
          <div class="btn-group" role="group">
            <a href="{{ route('dashboard.blogs.edit', $b->id) }}" class="btn btn-sm btn-outline-primary" title="@lang('Edit')">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn btn-sm btn-outline-danger delete-one-btn" data-id="{{ $b->id }}" title="@lang('Delete')">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="{{ count($headers) }}" class="text-center text-muted">@lang('No Data Found')</td>
      </tr>
    @endforelse
    </tbody>
  </table>
</div>

<x-dashboard::pagination :items="$blogs" />

