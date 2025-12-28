@extends('dashboard::layouts.master')

@section('title', trans('order::orders.edit_order', ['id' => $item->id]))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('order.orders.index') }}">{{ trans('order::orders.plural') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('order::orders.edit') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ trans('order::orders.edit_order', ['id' => $item->id]) }}</h5>
            <a href="{{ route('order.orders.index') }}"
                class="btn btn-outline-secondary">{{ trans('order::orders.back_to_list') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('order.orders.update', $item->id) }}" method="post" id="orderForm">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ trans('order::orders.user') }} <span class="text-danger">*</span></label>
                        <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                            <option value="">{{ trans('order::orders.select_user') }}</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $item->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ trans('order::orders.order_number') }}</label>
                        <input type="text" name="order_number" class="form-control @error('order_number') is-invalid @enderror"
                            placeholder="{{ trans('order::orders.order_number_placeholder') }}" value="{{ old('order_number', $item->order_number) }}">
                        <small class="form-text text-muted">{{ trans('order::orders.order_number_hint') }}</small>
                        @error('order_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ trans('order::orders.status') }} <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach($statuses as $status)
                                @php
                                    $currentStatusValue = is_string($item->status) ? $item->status : $item->status->value;
                                @endphp
                                <option value="{{ $status->value }}" {{ old('status', $currentStatusValue) == $status->value ? 'selected' : '' }}>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ trans('dashboard::orders.payment_method') }}</label>
                        <select name="payment_method_id" class="form-select @error('payment_method_id') is-invalid @enderror">
                            <option value="">{{ trans('dashboard::orders.select_payment_method') }}</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method->id }}" {{ old('payment_method_id', $item->payment_method_id) == $method->id ? 'selected' : '' }}>
                                    {{ $method->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_method_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ trans('order::orders.coupon') }}</label>
                        <select name="coupon_id" class="form-select @error('coupon_id') is-invalid @enderror" id="couponSelect">
                            <option value="">{{ trans('order::orders.select_coupon') }}</option>
                            @foreach($coupons as $coupon)
                                <option value="{{ $coupon->id }}" 
                                    data-discount-amount="{{ $coupon->discount_amount }}"
                                    data-discount-percent="{{ $coupon->discount_percent }}"
                                    data-min-purchase="{{ $coupon->min_purchase }}"
                                    {{ old('coupon_id', $item->coupon_id) == $coupon->id ? 'selected' : '' }}>
                                    {{ $coupon->code }} 
                                    @if($coupon->discount_percent)
                                        ({{ $coupon->discount_percent }}%)
                                    @elseif($coupon->discount_amount)
                                        ({{ number_format($coupon->discount_amount, 2) }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('coupon_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">{{ trans('order::orders.order_items') }}</h6>
                                <button type="button" class="btn btn-sm btn-primary" id="addItemBtn">
                                    <i class="bi bi-plus-circle"></i> {{ trans('order::orders.add_item') }}
                                </button>
                            </div>
                            <div class="card-body">
                                <div id="orderItemsContainer">
                                    <!-- Order items will be added here dynamically -->
                                </div>
                                <div class="mt-3 border-top pt-3">
                                    <div class="row">
                                        <div class="col-md-6 offset-md-6">
                                            <div class="d-flex justify-content-between mb-2">
                                                <strong>{{ trans('order::orders.subtotal') }}:</strong>
                                                <span id="subtotalAmount">0.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <strong>{{ trans('order::orders.vat_amount') }}:</strong>
                                                <span id="vatAmount">0.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <strong>{{ trans('order::orders.discount') }}:</strong>
                                                <span id="discountAmount">0.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between border-top pt-2">
                                                <strong>{{ trans('order::orders.total') }}:</strong>
                                                <strong><span id="totalAmount">0.00</span></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check-circle me-1"></i> {{ trans('order::orders.update') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <template id="orderItemTemplate">
        <div class="row g-3 mb-3 order-item">
            <div class="col-md-4">
                <label class="form-label">{{ trans('order::orders.product') }} <span class="text-danger">*</span></label>
                <select name="order_items[__INDEX__][product_id]" class="form-select product-select" required>
                    <option value="">{{ trans('order::orders.select_product') }}</option>
                    {{-- Options will be populated by JS --}}
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">{{ trans('order::orders.quantity') }} <span class="text-danger">*</span></label>
                <input type="number" name="order_items[__INDEX__][quantity]" class="form-control quantity-input" min="1" value="1" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">{{ trans('order::orders.price') }} <span class="text-danger">*</span></label>
                <input type="number" name="order_items[__INDEX__][price]" class="form-control price-input" step="0.01" min="0" value="" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">{{ trans('order::orders.item_total') }}</label>
                <input type="text" class="form-control item-total" readonly value="0.00">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-sm btn-danger remove-item-btn">
                    <i class="bi bi-trash"></i> {{ trans('order::orders.remove_item') }}
                </button>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
@php
    $mappedProducts = $products->mapWithKeys(function($product) {
        $name = is_array($product->name) ? (data_get($product->name, app()->getLocale()) ?? data_get($product->name, 'ar') ?? 'N/A') : $product->name;
        return [$product->id => [
            'id' => $product->id,
            'name' => $name,
            'base_price' => $product->base_price,
            'discount_percentage' => $product->discount_percentage ?? 0,
        ]];
    });
@endphp
<script>
    let itemIndex = 0;
    const products = @json($mappedProducts);

    const existingItems = @json($item->orderItems->map(function($orderItem) {
        return [
            'product_id' => $orderItem->product_id,
            'quantity' => $orderItem->quantity,
            'price' => $orderItem->price,
        ];
    }));

    document.getElementById('addItemBtn').addEventListener('click', function() {
        addOrderItem();
    });

    function addOrderItem(item = null) {
        const template = document.getElementById('orderItemTemplate').innerHTML;
        const itemHtml = template.replace(/__INDEX__/g, itemIndex);

        const container = document.getElementById('orderItemsContainer');
        const tempWrapper = document.createElement('div');
        tempWrapper.innerHTML = itemHtml.trim();
        const itemDiv = tempWrapper.firstChild;
        itemDiv.dataset.index = itemIndex;

        container.appendChild(itemDiv);

        const productSelect = itemDiv.querySelector('.product-select');
        Object.values(products).forEach(p => {
            const option = document.createElement('option');
            option.value = p.id;
            option.textContent = p.name;
            option.dataset.price = p.base_price;
            option.dataset.discount = p.discount_percentage;
            productSelect.appendChild(option);
        });

        if (item) {
            productSelect.value = item.product_id || '';
            itemDiv.querySelector('.quantity-input').value = item.quantity || 1;
            itemDiv.querySelector('.price-input').value = item.price || '';
        }

        const quantityInput = itemDiv.querySelector('.quantity-input');
        const priceInput = itemDiv.querySelector('.price-input');
        const removeBtn = itemDiv.querySelector('.remove-item-btn');

        productSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                const price = parseFloat(selectedOption.dataset.price || 0);
                priceInput.value = price.toFixed(2);
                calculateItemTotal(itemDiv);
            }
        });

        quantityInput.addEventListener('input', () => calculateItemTotal(itemDiv));
        priceInput.addEventListener('input', () => calculateItemTotal(itemDiv));
        removeBtn.addEventListener('click', function() {
            itemDiv.remove();
            calculateOrderTotals();
        });

        calculateItemTotal(itemDiv);
        itemIndex++;
    }

    function calculateItemTotal(itemDiv) {
        const quantity = parseFloat(itemDiv.querySelector('.quantity-input').value) || 0;
        const price = parseFloat(itemDiv.querySelector('.price-input').value) || 0;
        const total = quantity * price;
        itemDiv.querySelector('.item-total').value = total.toFixed(2);
        calculateOrderTotals();
    }

    const vatRate = {{ setting('fees_vat_percent', 15) }}; // Default VAT rate from settings

    function calculateOrderTotals() {
        let subtotal = 0;
        document.querySelectorAll('.order-item').forEach(item => {
            const itemTotal = parseFloat(item.querySelector('.item-total').value) || 0;
            subtotal += itemTotal;
        });

        const vatAmount = subtotal * vatRate / 100;
        
        // Calculate discount from coupon
        let discount = 0;
        const couponSelect = document.getElementById('couponSelect');
        if (couponSelect && couponSelect.value) {
            const selectedOption = couponSelect.options[couponSelect.selectedIndex];
            const minPurchase = parseFloat(selectedOption.dataset.minPurchase || 0);
            if (subtotal >= minPurchase) {
                const discountAmount = parseFloat(selectedOption.dataset.discountAmount || 0);
                const discountPercent = parseFloat(selectedOption.dataset.discountPercent || 0);
                if (discountAmount) {
                    discount = Math.min(discountAmount, subtotal);
                } else if (discountPercent) {
                    discount = (subtotal * discountPercent) / 100;
                }
            }
        }

        const total = subtotal + vatAmount - discount;

        document.getElementById('subtotalAmount').textContent = subtotal.toFixed(2);
        document.getElementById('vatAmount').textContent = vatAmount.toFixed(2);
        document.getElementById('discountAmount').textContent = discount.toFixed(2);
        document.getElementById('totalAmount').textContent = total.toFixed(2);
    }

    // Coupon change event
    document.getElementById('couponSelect')?.addEventListener('change', function() {
        calculateOrderTotals();
    });

    // Load existing items
    existingItems.forEach(item => {
        addOrderItem(item);
    });

    // If no existing items, add one empty item
    if (existingItems.length === 0) {
        addOrderItem();
    }
</script>
@endpush
