@extends('dashboard::layouts.master')

@section('title', __('Withdrawals - List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('wallet.withdrawals.index') }}">{{ __('Withdrawals') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('content')
    @php
        $statusOptions = [
            '' => __('All Statuses'),
        ];
        foreach (\Modules\Wallet\Enums\TransactionStatus::cases() as $status) {
            $statusOptions[$status->value] = $status->label();
        }

        $ownerTypeOptions = [
            '' => __('All Owners'),
            'Modules\\Stores\\App\\Models\\Store' => __('Store'),
            'Modules\\Supplier\\App\\Models\\Supplier' => __('Supplier'),
            'Modules\\Organiztion\\App\\Models\\Organization' => __('Organization'),
        ];
    @endphp
    <x-dashboard::data-table route="{{ route('wallet.withdrawals.index') }}" prefix="withdrawals"
        title="{{ __('Withdrawals List') }}" icon="bi-wallet2" :dateFilter="true" :searchFields="[
            'status' => [
                'type' => 'select',
                'label' => __('Status'),
                'options' => $statusOptions,
            ],
            'transactionable_type' => [
                'type' => 'select',
                'label' => __('Owner Type'),
                'options' => $ownerTypeOptions,
            ],
            'transactionable_id' => [
                'type' => 'text',
                'label' => __('Owner ID'),
                'placeholder' => __('Owner ID'),
            ],
        ]">
        @include('wallet::withdrawals.partials.table', ['items' => $items])
    </x-dashboard::data-table>

    {{-- Confirmation Modal --}}
    <div class="modal fade" id="withdrawalConfirmationModal" tabindex="-1" aria-labelledby="withdrawalConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="withdrawalConfirmationModalLabel">{{ __('Confirm Action') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="withdrawalConfirmationMessage"></p>
                    <div class="mb-3" id="withdrawalReceiptWrapper" style="display: none;">
                        <label for="withdrawalReceipt" class="form-label">{{ __('Upload Receipt (optional)') }}</label>
                        <input type="file" class="form-control" id="withdrawalReceipt" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="confirmWithdrawalActionBtn">{{ __('Confirm') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
            $(document).ready(function() {
                let selectedId = null;
                let selectedStatus = null;
                let selectedBtn = null;

            // Handle accept withdrawal
            $(document).on('click', '.accept-withdrawal-btn', function() {
                selectedBtn = $(this);
                selectedId = selectedBtn.data('id');
                selectedStatus = 'completed';

                $('#withdrawalConfirmationModalLabel').text('{{ __('Accept Withdrawal') }}');
                $('#withdrawalConfirmationMessage').text('{{ __('Are you sure you want to accept this withdrawal?') }}');
                $('#confirmWithdrawalActionBtn').removeClass('btn-danger').addClass('btn-success').text('{{ __('Accept') }}');
                $('#withdrawalReceiptWrapper').show();
                $('#withdrawalReceipt').val('');
                
                new bootstrap.Modal(document.getElementById('withdrawalConfirmationModal')).show();
            });

            // Handle reject withdrawal
            $(document).on('click', '.reject-withdrawal-btn', function() {
                selectedBtn = $(this);
                selectedId = selectedBtn.data('id');
                selectedStatus = 'failed';

                $('#withdrawalConfirmationModalLabel').text('{{ __('Reject Withdrawal') }}');
                $('#withdrawalConfirmationMessage').text('{{ __('Are you sure you want to reject this withdrawal?') }}');
                $('#confirmWithdrawalActionBtn').removeClass('btn-success').addClass('btn-danger').text('{{ __('Reject') }}');
                $('#withdrawalReceiptWrapper').hide();
                $('#withdrawalReceipt').val('');

                new bootstrap.Modal(document.getElementById('withdrawalConfirmationModal')).show();
            });

            // Confirm Action
            $('#confirmWithdrawalActionBtn').on('click', function() {
                const modal = bootstrap.Modal.getInstance(document.getElementById('withdrawalConfirmationModal'));
                const confirmBtn = $(this);
                
                if (!selectedId || !selectedStatus) return;

                confirmBtn.prop('disabled', true);
                confirmBtn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

                if (selectedBtn) {
                     selectedBtn.prop('disabled', true);
                     selectedBtn.html('<i class="bi bi-hourglass-split"></i>');
                }

                const formData = new FormData();
                formData.append('status', selectedStatus);
                formData.append('_method', 'PUT');
                const receiptInput = document.getElementById('withdrawalReceipt');
                if (receiptInput && receiptInput.files.length > 0) {
                    formData.append('receipt', receiptInput.files[0]);
                }

                $.ajax({
                    url: '{{ route('wallet.withdrawals.index') }}/' + selectedId,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        modal.hide();
                        confirmBtn.prop('disabled', false);
                        confirmBtn.text(selectedStatus === 'completed' ? '{{ __('Accept') }}' : '{{ __('Reject') }}');

                        if (response.ok) {
                            showToast('success', response.message || '{{ __('Operation successful') }}');
                            // Reload the table
                            location.reload();
                        } else {
                            showToast('error', response.message || '{{ __('Operation failed') }}');
                            if (selectedBtn) {
                                selectedBtn.prop('disabled', false);
                                selectedBtn.html(selectedStatus === 'completed' ? '<i class="bi bi-check-circle"></i>' : '<i class="bi bi-x-circle"></i>');
                            }
                        }
                    },
                    error: function(xhr) {
                        modal.hide();
                        confirmBtn.prop('disabled', false);
                        confirmBtn.text(selectedStatus === 'completed' ? '{{ __('Accept') }}' : '{{ __('Reject') }}');

                        const errorMessage = xhr.responseJSON?.message || '{{ __('Error occurred') }}';
                        showToast('error', errorMessage);
                        if (selectedBtn) {
                            selectedBtn.prop('disabled', false);
                            selectedBtn.html(selectedStatus === 'completed' ? '<i class="bi bi-check-circle"></i>' : '<i class="bi bi-x-circle"></i>');
                        }
                    }
                });
            });
        });
    </script>
@endpush
