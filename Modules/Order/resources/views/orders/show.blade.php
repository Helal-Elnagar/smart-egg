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
                        <a href="{{ route('order.orders.invoice', $item) }}" class="btn btn-sm btn-primary me-2" target="_blank">
                            <i class="bi bi-file-earmark-pdf"></i> {{ __('Download Invoice') }}
                        </a>
                        <a href="{{ route('order.orders.index') }}" class="btn btn-sm btn-outline-secondary">
                            {{ __('Back to List') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Top Info Section -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <h6 class="text-muted text-uppercase small fw-bold">{{ __('User') }}</h6>
                            <p class="mb-0">
                                @if($item->user)
                                    <strong>{{ $item->user->name }}</strong><br>
                                    <small class="text-muted">{{ $item->user->email }}</small><br>
                                    <small class="text-muted">{{ $item->user->phone ?? '' }}</small>
                                @else
                                    <span class="text-muted">{{ __('Guest') }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted text-uppercase small fw-bold">{{ __('Order Status') }}</h6>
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
                            @if(!in_array($currentStatusValue, [\Modules\Order\Enums\OrderStatus::PROBLEM->value, \Modules\Order\Enums\OrderStatus::REQUEST_CANCEL->value]))
                                <select id="change-status" class="form-select form-select-sm" data-id="{{ $item->id }}" data-current-status="{{ $currentStatusValue }}">
                                    @foreach ($statusOptions as $opt)
                                        <option value="{{ $opt['value'] }}"
                                            {{ $currentStatusValue == $opt['value'] ? 'selected' : '' }}>
                                            {{ $opt['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                @php
                                    $statusObj = \Modules\Order\Enums\OrderStatus::tryFrom($currentStatusValue);
                                @endphp
                                <span class="badge bg-{{ $statusObj?->badgeClass() ?? 'secondary' }}">
                                    {{ $statusObj?->label() ?? $currentStatusValue }}
                                </span>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted text-uppercase small fw-bold">{{ __('Payment Method') }}</h6>
                            <p class="mb-0">
                                {{ ($item->paymentMethod) ?  $item->paymentMethod->name : __('N/A') }}
                            </p>
                            <h6 class="text-muted text-uppercase small fw-bold mt-2">{{ __('Payment Status') }}</h6>
                            <p class="mb-0">
                                @if($item->paid_at)
                                    <span class="badge bg-success">{{ __('Paid') }}</span>
                                    <small class="text-muted d-block">{{ $item->paid_at->format('Y-m-d H:i') }}</small>
                                @else
                                    <span class="badge bg-warning text-dark">{{ __('Unpaid') }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted text-uppercase small fw-bold">{{ __('Date') }}</h6>
                            <p class="mb-0">
                                {{ $item->created_at->format('Y-m-d H:i') }}
                            </p>
                            @if ($item->coupon)
                                <h6 class="text-muted text-uppercase small fw-bold mt-2">{{ __('Coupon') }}</h6>
                                <span class="badge bg-info">{{ $item->coupon->code }}</span>
                            @endif
                        </div>
                    </div>

                    @if(in_array($item->status, [\Modules\Order\Enums\OrderStatus::REQUEST_CANCEL->value, \Modules\Order\Enums\OrderStatus::PROBLEM->value]))
                        <div class="alert alert-warning mb-4">
                            <h5 class="alert-heading">
                                {{ $item->status === \Modules\Order\Enums\OrderStatus::REQUEST_CANCEL->value ? __('Cancel Request') : __('Problem Reported') }}
                            </h5>
                            <p>
                                <strong>{{ __('Reason') }}:</strong> {{ $item->reason ? $item->reason->label : __('N/A') }} <br>
                                <strong>{{ __('Notes') }}:</strong> {{ $item->reason_notes ?? __('No notes provided') }}
                            </p>
                            <hr>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-success resolve-request-btn" data-action="accept" data-id="{{ $item->id }}">
                                    {{ __('Accept') }} ({{ __('Cancel Order') }})
                                </button>
                                <button type="button" class="btn btn-danger resolve-request-btn" data-action="reject" data-id="{{ $item->id }}">
                                    {{ __('Reject') }} ({{ __('Return to Previous Status') }})
                                </button>
                            </div>
                        </div>
                    @endif

                    <hr>

                    <!-- Order Items -->
                    <h5 class="mb-3">{{ __('Order Items') }}</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('Product') }}</th>
                                    <th>{{ __('Variant') }}</th>
                                    <th class="text-center">{{ __('Units/Pkg') }}</th>
                                    <th class="text-center">{{ __('Quantity') }}</th>
                                    <th class="text-end">{{ __('Unit Price') }}</th>
                                    <th class="text-end">{{ __('Total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($item->orderItems as $orderItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($orderItem->product && $orderItem->product->image)
                                                    <img src="{{ asset('storage/' . $orderItem->product->image) }}" 
                                                         alt="{{ $orderItem->product->name }}" 
                                                         class="rounded me-2" 
                                                         style="width: 40px; height: 40px; object-fit: cover;">
                                                @else
                                                    <div class="bg-secondary rounded me-2 d-flex align-items-center justify-content-center text-white" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="bi bi-box"></i>
                                                    </div>
                                                @endif
                                                <span>{{ $orderItem->product->name ?? __('Unknown Product') }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            {{ $orderItem->productVariant?->variant?->name ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $orderItem->productVariant?->units_per_package ?? '-' }}
                                        </td>
                                        <td class="text-center">{{ $orderItem->quantity }}</td>
                                        <td class="text-end">{{ number_format($orderItem->price, 2) }}</td>
                                        <td class="text-end">{{ number_format($orderItem->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <!-- Status History -->
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h6 class="card-title">{{ __('Status History') }}</h6>
                                    <div class="timeline">
                                        <ul class="list-group list-group-flush bg-transparent">
                                            @forelse($item->statusHistory->unique('status') as $history)
                                                <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        @php
                                                            $histStatus = \Modules\Order\Enums\OrderStatus::tryFrom($history->status);
                                                        @endphp
                                                        <span class="badge bg-{{ $histStatus?->badgeClass() ?? 'secondary' }} me-2">
                                                            {{ $histStatus?->label() ?? $history->status }}
                                                        </span>
                                                        <small class="text-muted">
                                                            {{ __('by') }} {{ $history->user?->name ?? __('System') }}
                                                        </small>
                                                    </div>
                                                    <small class="text-muted">
                                                        {{ $history->created_at->format('Y-m-d H:i') }}
                                                    </small>
                                                </li>
                                            @empty
                                                <li class="list-group-item bg-transparent px-0 text-muted">{{ __('No history available') }}</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Totals -->
                        <div class="col-md-6">
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>{{ __('Subtotal') }}</span>
                                        <strong>{{ number_format($item->subtotal, 2) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 text-success">
                                        <span>{{ __('Discount') }}</span>
                                        <strong>-{{ number_format($item->discount, 2) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>{{ __('VAT') }} (15%)</span>
                                        <strong>{{ number_format($item->vat_amount, 2) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 text-primary">
                                        <span>{{ __('Wallet Deduction') }}</span>
                                        <strong>-{{ number_format($item->wallet_deduction, 2) }}</strong>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-0 fs-5">
                                        <span class="fw-bold">{{ __('Total Due') }}</span>
                                        <span class="fw-bold text-primary">{{ number_format($item->total, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Status Change Confirmation Modal -->
    <div class="modal fade" id="statusConfirmationModal" tabindex="-1" aria-labelledby="statusConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusConfirmationModalLabel">{{ __('Confirm Status Change') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ __('Are you sure you want to change the status?') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="cancelStatusChange">{{ __('Cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="confirmStatusChange">{{ __('Confirm') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Resolve Request Confirmation Modal -->
    <div class="modal fade" id="resolveRequestModal" tabindex="-1" aria-labelledby="resolveRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resolveRequestModalLabel">{{ __('Confirm Action') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="resolveRequestMessage"></p>
                    <div id="refund-amount-container" class="d-none mb-3">
                        <label for="refund-amount" class="form-label">{{ __('Refund Amount') }}</label>
                        <input type="number" id="refund-amount" class="form-control" min="0" step="0.01" value="{{ $item->total }}">
                        <small class="text-muted">{{ __('Maximum refund amount: :total', ['total' => number_format($item->total, 2)]) }}</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="cancelResolveRequest">{{ __('Cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="confirmResolveRequest">{{ __('Confirm') }}</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            let selectedStatus;
            let orderId;
            let $selectElement;
            let isConfirmed = false;
            const statusModal = new bootstrap.Modal(document.getElementById('statusConfirmationModal'));
            let resolveAction = null;
            let resolveId = null;
            const resolveModalEl = document.getElementById('resolveRequestModal');
            const resolveModal = new bootstrap.Modal(resolveModalEl);
            const resolveMsgEl = document.getElementById('resolveRequestMessage');

            $('#change-status').on('change', function() {
                $selectElement = $(this);
                orderId = $(this).data('id');
                selectedStatus = $(this).val();
                isConfirmed = false;
                
                // Show the modal
                statusModal.show();
            });

            // Handle Cancel/Close/Backdrop to revert select
            $('#statusConfirmationModal').on('hidden.bs.modal', function () {
                if (!isConfirmed && $selectElement) {
                    $selectElement.val($selectElement.data('current-status'));
                }
            });

            $('#confirmStatusChange').on('click', function() {
                const $btn = $(this);
                $btn.prop('disabled', true);
                isConfirmed = true;
                statusModal.hide();

                $.ajax({
                    url: "{{ route('order.orders.update', ':id') }}".replace(':id', orderId),
                    type: 'POST', 
                    data: {
                        _token: "{{ csrf_token() }}",
                        _method: "PUT",
                        status: selectedStatus
                    },
                    success: function(response) {
                        toastr.success(response.message || "{{ __('Status updated successfully') }}");
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false);
                        toastr.error(xhr.responseJSON?.message || "{{ __('Error updating status') }}");
                        // Revert on error
                        $selectElement.val($selectElement.data('current-status'));
                    }
                });
            });

            // Handle Resolve Request Buttons
            $('.resolve-request-btn').on('click', function() {
                resolveAction = $(this).data('action');
                resolveId = $(this).data('id');
                const message = resolveAction === 'accept'
                    ? "{{ __('Are you sure you want to accept this request? The order will be cancelled.') }}"
                    : "{{ __('Are you sure you want to reject this request? The order will return to its previous status.') }}";
                resolveMsgEl.textContent = message;

                if (resolveAction === 'accept') {
                    $('#refund-amount-container').removeClass('d-none');
                } else {
                    $('#refund-amount-container').addClass('d-none');
                }

                resolveModal.show();
            });

            $('#confirmResolveRequest').on('click', function() {
                let refundAmount = null;
                if (resolveAction === 'accept') {
                    refundAmount = $('#refund-amount').val();
                    if (!refundAmount || parseFloat(refundAmount) < 0 || parseFloat(refundAmount) > {{ $item->total }}) {
                        toastr.error("{{ __('Invalid refund amount') }}");
                        return;
                    }
                }

                resolveModal.hide();
                if (!resolveAction || !resolveId) return;
                $.ajax({
                    url: "{{ route('order.orders.resolve_request', ':id') }}".replace(':id', resolveId),
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        action: resolveAction,
                        refund_amount: refundAmount
                    },
                    success: function(response) {
                        toastr.success(response.message || "{{ __('Request resolved successfully') }}");
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || "{{ __('Error resolving request') }}");
                    }
                });
            });
        });
    </script>
    @endpush
@endsection
