@extends('dashboard::layouts.master')

@section('title', __('Order Details') . ' #' . $item->order_number)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('order.orders.index') }}">{{ __('Orders') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Order Details') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ __('Order Details') }} #{{ $item->order_number }}</h5>
                    <div>
                        {{-- <a href="{{ route('order.orders.edit', $item->id) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil"></i> {{ __('Edit') }}
                        </a> --}}
                        <a href="{{ route('order.orders.index') }}" class="btn btn-sm btn-outline-secondary">
                            {{ __('Back to List') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>{{ __('User') }}</h6>
                            <p>
                                <strong>{{ $item->user->name }}</strong><br>
                                <small class="text-muted">{{ $item->user->email }}</small>
                            </p>
                        </div>
                        <div class="col-md-6">
                            {{-- <h6>{{ __('Order Status') }}</h6> --}}
                            @php
                                $statusOptions = [];
                                $currentStatusValue = is_string($item->status) ? $item->status : $item->status->value;
                                foreach (\Modules\Order\Enums\OrderStatus::cases() as $status) {
                                    $statusOptions[] = [
                                        'value' => $status->value,
                                        'label' => $status->label(),
                                    ];
                                }
                            @endphp
                            <div class="col-12 col-md-3">
                                <label for="change-status" class="form-label small mb-1">{{ __('Order Status') }}</label>
                                <select id="change-status" class="form-select form-select-sm">
                                    @foreach ($statusOptions as $opt)
                                        <option value="{{ $opt['value'] }}"
                                            {{ $currentStatusValue == $opt['value'] ? 'selected' : '' }}>
                                            {{ $opt['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- <p>
                                @php
                                    $orderStatus = $item->status instanceof \Modules\Order\Enums\OrderStatus 
                                        ? $item->status 
                                        : \Modules\Order\Enums\OrderStatus::fromValue($item->status);
                                @endphp
                                @if ($orderStatus)
                                    <span class="badge bg-{{ $orderStatus->badgeClass() }}">
                                        {{ $orderStatus->label() }}
                                    </span>
                                @endif
                            </p> --}}
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('Payment Method') }}</h6>
                            <p>
                                {{ ($item->paymentMethod) ?  $item->paymentMethod->name : 'N/A' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('Coupon') }}</h6>
                            <p>
                                @if ($item->coupon)
                                    <span class="badge bg-info">{{ $item->coupon->code }}</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('orders.delivery_person') ?? 'مندوب التوصيل' }}</h6>
                            <p data-delivery-name>
                                @if ($item->delivery_id && $item->delivery)
                                    <span class="badge bg-success">{{ $item->delivery->name }}</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('Subtotal') }}</h6>
                            <p><strong>{{ number_format($item->subtotal, 2) }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('VAT Amount') }}</h6>
                            <p><strong>{{ number_format($item->vat_amount, 2) }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('Discount') }}</h6>
                            <p><strong>{{ number_format($item->discount, 2) }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('Total') }}</h6>
                            <p><strong>{{ number_format($item->total, 2) }}</strong></p>
                        </div>
                        @if ($item->paid_at)
                            <div class="col-md-6">
                                <h6>{{ __('Paid At') }}</h6>
                                <p>{{ $item->paid_at->format('Y-m-d H:i:s') }}</p>
                            </div>
                        @endif
                        <div class="col-md-6">
                            <h6>{{ __('Created At') }}</h6>
                            <p>{{ $item->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Order Items') }} ({{ $item->orderItems->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('Product') }}</th>
                                    <th>{{ __('Quantity') }}</th>
                                    <th>{{ __('Price') }}</th>
                                    <th>{{ __('Item Total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($item->orderItems as $index => $orderItem)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($orderItem->product)
                                                {{ is_array($orderItem->product->name) ? $orderItem->product->name[app()->getLocale()] ?? ($orderItem->product->name['ar'] ?? 'N/A') : $orderItem->product->name }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $orderItem->quantity }}</td>
                                        <td>{{ number_format($orderItem->price, 2) }}</td>
                                        <td><strong>{{ number_format($orderItem->total, 2) }}</strong></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">{{ __('No Data Available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>{{ __('Subtotal') }}:</strong></td>
                                    <td><strong>{{ number_format($item->subtotal, 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>{{ __('VAT Amount') }}:</strong></td>
                                    <td><strong>{{ number_format($item->vat_amount, 2) }}</strong></td>
                                </tr>
                                @if($item->discount > 0)
                                <tr>
                                    <td colspan="4" class="text-end"><strong>{{ __('Discount') }}:</strong></td>
                                    <td><strong>-{{ number_format($item->discount, 2) }}</strong></td>
                                </tr>
                                @endif
                                <tr>
                                    <td colspan="4" class="text-end"><strong>{{ __('Total') }}:</strong></td>
                                    <td><strong>{{ number_format($item->total, 2) }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delivery Assignment Modal -->
    <div class="modal fade" id="deliveryModal" tabindex="-1" aria-labelledby="deliveryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deliveryModalLabel">{{ __('orders.assign_delivery_person') ?? 'تعيين مندوب التوصيل' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="deliveryError" class="alert alert-danger d-none"></div>
                    <label for="deliveryUserSelect" class="form-label">{{ __('orders.select_delivery_person') ?? 'اختر مندوب التوصيل' }} <span class="text-danger">*</span></label>
                    <select id="deliveryUserSelect" class="form-select">
                        <option value="">{{ __('orders.select_delivery_person') ?? 'اختر مندوب التوصيل' }}</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="confirmDeliveryBtn">{{ __('Confirm') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script>
    let deliveryModal;

    $(document).ready(function () {
        deliveryModal = new bootstrap.Modal(document.getElementById('deliveryModal'));
        const selectElement = $('#change-status');

        selectElement.data('previous-value', selectElement.val());

        selectElement.on('change', function () {
            const status = $(this).val();
            const previousValue = $(this).data('previous-value');

            if (status === 'assigned_to_delivery') {
                loadDeliveryUsers();
                deliveryModal.show();
                selectElement.val(previousValue);
                return;
            }

            selectElement.prop('disabled', true);

            $.ajax({
                url: "{{ route('order.orders.update', $item->id) }}",
                type: 'POST',
                data: {
                    _method: 'PUT',
                    _token: '{{ csrf_token() }}',
                    status: status
                },
                success: function (response) {
                    if (response.ok) {
                        showToast('success', response.message || @json(__('Order Status Updated Successfully')));
                        selectElement.data('previous-value', status);
                    } else {
                        showToast('error', response.message || @json(__('Error Updating Order Status')));
                        selectElement.val(previousValue);
                    }
                },
                error: function (xhr) {
                    showToast('error', xhr?.responseJSON?.message || @json(__('Error Updating Order Status')));
                    selectElement.val(previousValue);
                },
                complete: function () {
                    selectElement.prop('disabled', false);
                }
            });
        });

        $('#confirmDeliveryBtn').on('click', function () {
            const deliveryUserId = $('#deliveryUserSelect').val();
            if (!deliveryUserId) {
                $('#deliveryError').text(@json(__('orders.select_delivery_person_required'))).removeClass('d-none');
                return;
            }
            assignDelivery(deliveryUserId);
        });
    });

    function loadDeliveryUsers() {
fetch('{{ route("order.delivery-users") }}')
            .then(res => res.json())
            .then(data => {
                if (!data.ok) {
                    throw new Error(data.message || 'Error loading delivery users');
                }

                const users = data.data;
                const select = document.getElementById('deliveryUserSelect');

                select.innerHTML = `
                    <option value="">{{ __('orders.select_delivery_person') }}</option>
                `;

                users.forEach(user => {
                    const option = document.createElement('option');
                    option.value = user.id;
                    option.textContent = user.name;
                    select.appendChild(option);
                });

                document.getElementById('deliveryError').classList.add('d-none');
            })
            .catch(err => {
                console.error(err);
                document.getElementById('deliveryError').textContent =
                    @json(__('orders.error_loading_delivery_users'));
                document.getElementById('deliveryError').classList.remove('d-none');
            });
    }



    function assignDelivery(deliveryUserId) {
        fetch(`{{ route('order.assign-delivery', $item->id) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ delivery_user_id: deliveryUserId })
        })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    $('#deliveryError').text(data.message || 'Error assigning delivery person')
                        .removeClass('d-none');
                    return;
                }

                showToast('success', data.message || 'تم تعيين مندوب التوصيل بنجاح');
                deliveryModal.hide();
                setTimeout(() => location.reload(), 800);
            })
            .catch(err => {
                $('#deliveryError').text('Error assigning delivery person').removeClass('d-none');
            });
    }
</script>


@endpush
