@forelse($transactions as $transaction)
<div class="wallet-block-2">
    <div class="wallet-details-2">
        <div class="date-bar">
            <span class="not-date"> #{{ $transaction->id }} </span>
            <span class="not-date"> {{ $transaction->created_at->format('Y-m-d - H:i') }} </span>
        </div>
        <div class="wallet-info-2">
            {{ __('Transaction #') }} {{ $transaction->id }}
            <span class="wallet-price {{ $transaction->type == \Modules\Wallet\Enums\TransactionType::DEPOSIT ? 'text-success' : 'text-danger' }}">
            {{ number_format($transaction->amount, 2) }} {{ __('SAR') }}
            </span>
        </div>
        <div class="wallet-info-2">
            <span class="wallet-note-2">
                @if($transaction->type == \Modules\Wallet\Enums\TransactionType::WITHDRAWAL && $transaction->status != \Modules\Wallet\Enums\TransactionStatus::COMPLETED)
                    <span class="badge badge-{{ $transaction->status == \Modules\Wallet\Enums\TransactionStatus::PENDING ? 'warning' : 'danger' }}">
                        {{ __($transaction->status->label()) }}
                    </span>
                @else
                    {{ __('Balance') }}
                @endif
            </span>
            <span class="wallet-price-2">
            {{ number_format($transaction->balance_after, 2) }} {{ __('SAR') }}
            </span>
        </div>
    </div>
    <p class="wallet-p">
        {{ $transaction->description }}
    </p>
</div>
@empty
<div class="alert alert-info">{{ __('No transactions found') }}</div>
@endforelse

<div class="mt-3">
    {{ $transactions->withQueryString()->links() }}
</div>
