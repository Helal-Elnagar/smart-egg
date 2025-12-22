@php
    $headers = [
        ['label' => '#', 'key' => 'id', 'sortable' => true],
        ['label' => __('Organization'), 'key' => 'organization', 'sortable' => false],
        ['label' => __('Product Type'), 'key' => 'product_type', 'sortable' => true],
        ['label' => __('Total'), 'key' => 'total_amount', 'sortable' => true],
        ['label' => __('Status'), 'key' => 'status', 'sortable' => true],
        ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
    ];
@endphp

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0" id="auctions-table">
        <thead>
            <tr>
                @foreach ($headers as $h)
                    <th scope="col" data-key="{{ $h['key'] }}" data-sortable="{{ $h['sortable'] ? 1 : 0 }}"
                        class="{{ $h['key'] === 'actions' ? 'text-center' : '' }}">
                        <div class="d-flex align-items-center gap-2 {{ $h['key'] === 'actions' ? 'justify-content-center' : ''}}">
                            <span>{{ $h['label'] }}</span>
                            @if ($h['sortable'])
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
            @forelse($items as $i)
                <tr>
                    <td>{{ $i->id }}</td>
                    <td>{{ $i->organization?->name ?? $i->organization?->full_name ?? '-' }}</td>
                    <td>{{ $i->product_type }}</td>
                    <td>{{ number_format((float)$i->total_amount, 2) }}</td>
                    <td>
                        <span class="badge bg-secondary">{{ $i->status?->label() }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('dashboard.auctions.show', $i->id) }}" class="btn btn-sm btn-outline-primary" title="@lang('Show')">
                            <i class="bi bi-eye"></i>
                        </a>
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
