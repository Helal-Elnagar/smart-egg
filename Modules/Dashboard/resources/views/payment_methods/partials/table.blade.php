@php
    $headers = [
        ['label' => '#', 'key' => 'id', 'sortable' => true],
        ['label' => __('Name'), 'key' => 'name', 'sortable' => true],
        ['label' => __('Image'), 'key' => 'image', 'sortable' => false],
        ['label' => __('Status'), 'key' => 'is_active', 'sortable' => true],
        ['label' => __('Created At'), 'key' => 'created_at', 'sortable' => true],
        ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
    ];
@endphp

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0" id="payment_methods-table">
        <thead>
            <tr>
                @foreach ($headers as $h)
                    <th scope="col" data-key="{{ $h['key'] }}" data-sortable="{{ $h['sortable'] ? 1 : 0 }}"
                        class="{{ $h['key'] === 'actions' ? 'text-center' : '' }}">
                        <div
                            class="d-flex align-items-center gap-2 {{ $h['key'] === 'actions' ? 'justify-content-center' : '' }}">
                            <span>{{ $h['label'] }}</span>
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
                    <td>{{ $i->id }}</td>
                    <td>{{ $i->name }}</td>
                    <td>
                        @if ($i->image_url)
                            <img src="{{ $i->image_url }}" alt="{{ $i->name }}" style="max-width: 100px; max-height: 100px; object-fit: contain;">
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        {!! toggleBooleanView($i, route('dashboard.model.toggle', ['model' => 'PaymentMethod', 'id' => $i->id, 'field' => 'is_active', 'module' => 'Dashboard']), 'is_active', 1) !!}
                    </td>
                    <td>{{ $i->created_at->format('Y-m-d H:i') }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('dashboard.payment_methods.edit', $i->id) }}"
                                class="btn btn-sm btn-outline-primary" title="@lang('Edit')">
                                <i class="bi bi-pencil"></i>
                            </a>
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
