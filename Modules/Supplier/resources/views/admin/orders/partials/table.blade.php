@php
    $headers = [
        ['label' => __('Order Number'), 'key' => 'id', 'sortable' => true],
        ['label' => __('Created Date'), 'key' => 'created_at', 'sortable' => true],
        ['label' => __('Payment Method'), 'key' => 'payment_method_id', 'sortable' => false],
        ['label' => __('Company'), 'key' => 'company_id', 'sortable' => false],
        ['label' => __('Order Status'), 'key' => 'status', 'sortable' => true],
        ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
    ];
@endphp

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0" id="supplier-orders-table">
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
            @forelse($items as $item)
                <tr>
                    <td>#{{ $item->id }}</td>
                    <td>{{ $item->created_at->format('Y/m/d') }}</td>
                    <td>
                        @if($item->bank)
                            {{ __('Bank') }} - {{ $item->bank->name }}
                        @else
                            {{ $item->paymentMethod->name ?? __('Not Specified') }}
                        @endif
                    </td>
                    <td>{{ $item->company->name ?? '-' }}</td>
                    <td>
                        @php
                            $statusLabel = $item->status->label();
                            // If there is a winning supplier, try to show their specific status if available
                            if ($item->supplier_id) {
                                $supplierAuction = $item->supplierAuctions->where('supplier_id', $item->supplier_id)->first();
                                if ($supplierAuction && $supplierAuction->status) {
                                    $statusLabel = $supplierAuction->status->label();
                                }
                            }
                        @endphp
                        <span class="badge bg-secondary">{{ $statusLabel }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('dashboard.supplier-orders.show', $item->id) }}" class="btn btn-sm btn-outline-primary" title="@lang('Show')">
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
