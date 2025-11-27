@php
    $headers = [
        ['label' => '', 'key' => 'select', 'sortable' => false],
        ['label' => '#', 'key' => 'id', 'sortable' => true],
        ['label' => __('Code'), 'key' => 'code', 'sortable' => true],
        ['label' => __('Discount'), 'key' => 'discount', 'sortable' => false],
        ['label' => __('Minimum Purchase'), 'key' => 'min_purchase', 'sortable' => true],
        ['label' => __('Valid From'), 'key' => 'valid_from', 'sortable' => true],
        ['label' => __('Valid Until'), 'key' => 'valid_until', 'sortable' => true],
        ['label' => __('Usage Times'), 'key' => 'usage_times', 'sortable' => true],
        ['label' => __('Status'), 'key' => 'is_active', 'sortable' => true],
        ['label' => __('Created At'), 'key' => 'created_at', 'sortable' => true],
        ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
    ];
@endphp

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0" id="coupons-table">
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
                    <td><strong class="text-primary">{{ $i->code }}</strong></td>
                    <td>
                        @if ($i->discount_amount)
                            <span class="badge bg-info">{{ number_format($i->discount_amount, 2) }}</span>
                        @elseif ($i->discount_percent)
                            <span class="badge bg-success">{{ $i->discount_percent }}%</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ number_format($i->min_purchase, 2) }}</td>
                    <td>
                        @if ($i->valid_from)
                            {{ $i->valid_from->format('Y-m-d') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($i->valid_until)
                            {{ $i->valid_until->format('Y-m-d') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($i->usage_times == 0)
                            <span class="badge bg-secondary">{{ __('Unlimited') }}</span>
                        @else
                            <span class="badge bg-warning">{{ $i->usage_times }}</span>
                        @endif
                    </td>
                    <td>
                        {!! toggleBooleanView($i, route('dashboard.model.toggle', ['model' => 'Coupon', 'id' => $i->id, 'field' => 'is_active', 'module' => 'Coupon']), 'is_active', 1) !!}
                    </td>
                    <td>{{ $i->created_at->format('Y-m-d') }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('coupon.coupons.edit', $i->id) }}"
                                class="btn btn-sm btn-outline-primary" title="@lang('dashboard::global.edit')">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger delete-one-btn"
                                data-id="{{ $i->id }}" title="@lang('dashboard::global.delete')">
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

