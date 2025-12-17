@php
    $headers = [
        ['label' => '', 'key' => 'collapse', 'sortable' => false],
        ['label' => '', 'key' => 'select', 'sortable' => false],
        ['label' => '#', 'key' => 'id', 'sortable' => true],
        ['label' => __('Name'), 'key' => 'name', 'sortable' => true],
        ['label' => __('Status'), 'key' => 'is_active', 'sortable' => true],
        ['label' => __('Created At'), 'key' => 'created_at', 'sortable' => true],
        ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
    ];
@endphp

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0" id="products-table">
        <thead>
            <tr>
                @foreach ($headers as $h)
                    <th scope="col" data-key="{{ $h['key'] }}" data-sortable="{{ $h['sortable'] ? 1 : 0 }}"
                        class="{{ $h['key'] === 'actions' ? 'text-center' : '' }}">
                        <div
                            class="d-flex align-items-center gap-2 {{ $h['key'] === 'actions' ? 'justify-content-center' : '' }}">
                            @if ($h['key'] === 'select')
                                <input type="checkbox" id="select-all" />
                            @elseif ($h['key'] === 'collapse')
                                <!-- Collapse Column Header -->
                            @else
                                <span>{{ $h['label'] }}</span>
                            @endif
                            @if ($h['sortable'])
                                <span class="text-nowrap">
                                    <a href="#" class="text-secondary sort-asc" title="@lang('dashboard::global.sort_asc')"><i
                                            class="bi bi-arrow-up"></i></a>
                                    <a href="#" class="text-secondary sort-desc" title="@lang('dashboard::global.sort_desc')"><i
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
                <tr class="product-row" data-id="{{ $i->id }}">
                    <td>
                        <button class="btn btn-sm btn-outline-secondary toggle-variants" data-url="{{ route('product.products.variants.index', $i->id) }}">
                            <i class="bi bi-chevron-down"></i>
                        </button>
                    </td>
                    <td><input type="checkbox" class="row-select" value="{{ $i->id }}" /></td>
                    <td>{{ $i->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            @if($i->image_url)
                                <img src="{{ $i->image_url }}" alt="" class="rounded me-2" style="width: 32px; height: 32px; object-fit: cover;">
                            @endif
                            <div>
                                <div>{{ $i->name }}</div>
                                <small class="text-muted">{{ __($i->product_type) }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        {!! toggleBooleanView($i, route('dashboard.model.toggle', ['model' => 'Product', 'id' => $i->id, 'field' => 'is_active', 'module' => 'Product']), 'is_active', 1) !!}
                    </td>
                
                    <td>{{ $i->created_at->format('Y-m-d') }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('product.products.edit', $i->id) }}"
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
                <!-- Variant Row Container (Hidden by default, injected via JS) -->
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="text-center text-muted">@lang('No Data Available')</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<x-dashboard::pagination :items="$items" />
