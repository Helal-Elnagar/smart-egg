@php
    $headers = [
        ['label' => '', 'key' => 'select', 'sortable' => false],
        ['label' => '#', 'key' => 'id', 'sortable' => true],
        ['label' => __('Name'), 'key' => 'name', 'sortable' => false],
        ['label' => __('Reason Type'), 'key' => 'type', 'sortable' => true],
        ['label' => __('Created At'), 'key' => 'created_at', 'sortable' => true],
        ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
    ];
@endphp

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0" id="reasons-table">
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
                        <div>
                            <div class="fw-bold">{{ $i->getTranslation('name', 'ar') }}</div>
                            <small class="text-muted">{{ $i->getTranslation('name', 'en') }}</small>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-{{ $i->type->badgeClass() }}">
                            {{ $i->type->label() }}
                        </span>
                    </td>
                    <td>{{ $i->created_at->format('Y-m-d H:i') }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('dashboard.reasons.edit', $i->id) }}"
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
