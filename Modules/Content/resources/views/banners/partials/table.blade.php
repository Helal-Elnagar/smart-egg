@php
    $headers = [
        ['label' => '', 'key' => 'select', 'sortable' => false],
        ['label' => '#', 'key' => 'id', 'sortable' => true],
        ['label' => __('Banner (Arabic)'), 'key' => 'banner_ar', 'sortable' => false],
        ['label' => __('Banner (English)'), 'key' => 'banner_en', 'sortable' => false],
        ['label' => __('Link'), 'key' => 'link', 'sortable' => true],
        ['label' => __('Status'), 'key' => 'is_active', 'sortable' => true],
        ['label' => __('Created At'), 'key' => 'created_at', 'sortable' => true],
        ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
    ];
@endphp

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0" id="banners-table">
        <thead>
            <tr>
                @foreach ($headers as $h)
                    <th scope="col" data-key="{{ $h['key'] }}" data-sortable="{{ $h['sortable'] ? 1 : 0 }}"
                        class="{{ $h['key'] === 'actions' ? 'text-center' : '' }}">
                        <div
                            class="d-flex align-items-center gap-2 {{ $h['key'] === 'actions' ? 'justify-content-center' : '' }}">
                            @if ($h['key'] === 'select')
                                <input type="checkbox" id="select-all" />
                            @else
                                <span>{{ $h['label'] }}</span>
                            @endif
                            @if ($h['sortable'])
                                <span class="text-nowrap">
                                    <a href="#" class="text-secondary sort-asc" title="@lang('Sort Ascending')"><i
                                            class="bi bi-arrow-up"></i></a>
                                    <a href="#" class="text-secondary sort-desc" title="@lang('Sort Descending')"><i
                                            class="bi bi-arrow-down"></i></a>
                                </span>
                            @endif
                        </div>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i)
                <tr>
                    <td><input type="checkbox" class="row-select" value="{{ $i->id }}" /></td>
                    <td>{{ $i->id }}</td>
                    <td>
                        @if ($i->banner_ar_url)
                            <img src="{{ $i->banner_ar_url }}" alt="Banner AR" style="max-width: 100px; max-height: 100px;">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if ($i->banner_en_url)
                            <img src="{{ $i->banner_en_url }}" alt="Banner EN" style="max-width: 100px; max-height: 100px;">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $i->link }}</td>
                    <td>
                        {!! toggleBooleanView($i, route('dashboard.model.toggle', ['model' => 'Banner', 'id' => $i->id, 'field' => 'is_active', 'module' => 'Content']), 'is_active', 1) !!}
                    </td>
                    <td>{{ $i->created_at->format('Y-m-d') }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('dashboard.banners.edit', $i->id) }}"
                                class="btn btn-sm btn-outline-primary" title="@lang('Edit')">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger delete-one-btn"
                                data-id="{{ $i->id }}" title="@lang('Delete')">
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
