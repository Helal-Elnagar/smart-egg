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
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Handle accept withdrawal
            $(document).on('click', '.accept-withdrawal-btn', function() {
                const btn = $(this);
                const id = btn.data('id');

                if (!confirm('{{ __('Are you sure you want to accept this withdrawal?') }}')) {
                    return;
                }

                btn.prop('disabled', true);
                btn.html('<i class="bi bi-hourglass-split"></i>');

                $.ajax({
                    url: '{{ route('wallet.withdrawals.index') }}/' + id,
                    type: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    data: {
                        status: 'completed'
                    },
                    success: function(response) {
                        if (response.ok) {
                            showToast('success', response.message ||
                                '{{ __('Withdrawal accepted successfully') }}');
                            // Reload the table
                            location.reload();
                        } else {
                            showToast('error', response.message ||
                                '{{ __('Failed to accept withdrawal') }}');
                            btn.prop('disabled', false);
                            btn.html('<i class="bi bi-check-circle"></i>');
                        }
                    },
                    error: function(xhr) {
                        const errorMessage = xhr.responseJSON?.message ||
                            '{{ __('Error occurred') }}';
                        showToast('error', errorMessage);
                        btn.prop('disabled', false);
                        btn.html('<i class="bi bi-check-circle"></i>');
                    }
                });
            });

            // Handle reject withdrawal
            $(document).on('click', '.reject-withdrawal-btn', function() {
                const btn = $(this);
                const id = btn.data('id');

                if (!confirm('{{ __('Are you sure you want to reject this withdrawal?') }}')) {
                    return;
                }

                btn.prop('disabled', true);
                btn.html('<i class="bi bi-hourglass-split"></i>');

                $.ajax({
                    url: '{{ route('wallet.withdrawals.index') }}/' + id,
                    type: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    data: {
                        status: 'failed'
                    },
                    success: function(response) {
                        if (response.ok) {
                            showToast('success', response.message ||
                                '{{ __('Withdrawal rejected successfully') }}');
                            // Reload the table
                            location.reload();
                        } else {
                            showToast('error', response.message ||
                                '{{ __('Failed to reject withdrawal') }}');
                            btn.prop('disabled', false);
                            btn.html('<i class="bi bi-x-circle"></i>');
                        }
                    },
                    error: function(xhr) {
                        const errorMessage = xhr.responseJSON?.message ||
                            '{{ __('Error occurred') }}';
                        showToast('error', errorMessage);
                        btn.prop('disabled', false);
                        btn.html('<i class="bi bi-x-circle"></i>');
                    }
                });
            });
        });
    </script>
@endpush
