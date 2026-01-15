<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>{{ __('ID') }}</th>
                <th>{{ __('Account') }}</th>
                <th>{{ __('Type') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Balance After') }}</th>
                <th>{{ __('Date') }}</th>
                <th>{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->id }}</td>
                    <td>
                        @if($transaction->transactionable)
                            {{ $transaction->transactionable->full_name ?? $transaction->transactionable->establishment_name ?? '-' }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($transaction->transactionable_type === \Modules\Organiztion\App\Models\Organization::class)
                            {{ __('Organization') }}
                        @elseif($transaction->transactionable_type === \Modules\Stores\App\Models\Store::class)
                            {{ __('Shop') }}
                        @else
                            {{ class_basename($transaction->transactionable_type) }}
                        @endif
                    </td>
                    <td>{{ $transaction->amount }}</td>
                    <td>{{ $transaction->balance_after }}</td>
                    <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('wallet.manual-deposit.edit', $transaction->id) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-url="{{ route('wallet.manual-deposit.destroy', $transaction->id) }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">{{ __('No data available') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-end">
        {{ $transactions->links() }}
    </div>
</div>
