<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>{{ __('ID') }}</th>
                <th>{{ __('Reference') }}</th>
                <th>{{ __('User') }}</th>
                <th>{{ __('Type') }}</th>
                <th>{{ __('Owner') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Balance After') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Date') }}</th>
                <th class="text-center">{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>
                        <code>{{ $item->reference }}</code>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $item->user?->name }}</div>
                                <small class="text-muted">{{ __('ID') }}: {{ $item->user_id }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        @php
                            $typeColors = [
                                'deposit' => 'success',
                                'withdrawal' => 'warning',
                                'transfer' => 'info',
                                'payment' => 'primary',
                                'refund' => 'secondary'
                            ];
                            $typeColor = $typeColors[$item->type->value] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $typeColor }}">
                            {{ __($item->type->label()) }}
                        </span>
                    </td>
                    <td>
                        <div class="small text-muted">
                            <div>
                                @if($item->transactionable_type == 'Modules\Stores\App\Models\Store')
                                    {{ __('Store') }}
                                @elseif($item->transactionable_type == 'Modules\Supplier\App\Models\Supplier')
                                    {{ __('Supplier') }}
                                @elseif($item->transactionable_type == 'Modules\Organiztion\App\Models\Organization')
                                    {{ __('Organization') }}
                                @else
                                    {{ __(class_basename($item->transactionable_type)) }}
                                @endif
                            </div>
                            <div>{{ __('ID') }}: {{ $item->transactionable_id }}</div>
                        </div>
                    </td>
                    <td>
                        @php
                            $balance = \Modules\Wallet\Models\Wallet::query()
                                ->where('walletable_type', $item->transactionable_type)
                                ->where('walletable_id', $item->transactionable_id)
                                ->value('balance');
                        @endphp
                        {{ number_format($balance ?? 0, 2) }}
                    </td>
                    <td>
                        @if($item->type->isCredit())
                            <span class="text-success fw-bold">+{{ number_format($item->amount, 2) }}</span>
                        @else
                            <span class="text-danger fw-bold">-{{ number_format($item->amount, 2) }}</span>
                        @endif
                    </td>
                    <td>{{ number_format($item->balance_after, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $item->status->color() }}">
                            {{ __($item->status->label()) }}
                        </span>
                    </td>
                    <td>
                        <small>{{ $item->created_at->format('Y-m-d H:i') }}</small>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('wallet.transactions.show', $item->id) }}" 
                               class="btn btn-outline-primary" 
                               title="{{ __('View') }}">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($item->status->value === 'pending')
                                <button type="button" 
                                        class="btn btn-outline-success accept-withdrawal-btn" 
                                        data-id="{{ $item->id }}"
                                        title="{{ __('Accept') }}">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-outline-danger reject-withdrawal-btn" 
                                        data-id="{{ $item->id }}"
                                        title="{{ __('Reject') }}">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="bi bi-inbox display-4 text-muted"></i>
                        <p class="mt-2">{{ __('No transactions found') }}</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<x-dashboard::pagination :items="$items" />
