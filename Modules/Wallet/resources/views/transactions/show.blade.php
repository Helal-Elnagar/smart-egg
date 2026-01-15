@extends('dashboard::layouts.master')

@section('title', __('Transaction Details'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('wallet.transactions.index') }}">{{ __('Transactions') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Details') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ __('Transaction Details') }}</h5>
                <a href="{{ route('wallet.transactions.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>
                    {{ __('Back to List') }}
                </a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">{{ __('Reference') }}</label>
                        <div class="fw-bold">
                            <code class="fs-5">{{ $transaction->reference }}</code>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label text-muted">{{ __('Status') }}</label>
                        <div>
                            <span class="badge bg-{{ $transaction->status->color() }} fs-6">
                                {{ $transaction->status->label() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label text-muted">{{ __('User') }}</label>
                        <div class="fw-bold">{{ $transaction->user?->name }}</div>
                        <small class="text-muted">{{ __('ID') }}: {{ $transaction->user_id }}</small>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label text-muted">{{ __('Type') }}</label>
                        <div>
                            @php
                                $typeColors = [
                                    'deposit' => 'success',
                                    'withdrawal' => 'warning',
                                    'transfer' => 'info',
                                    'payment' => 'primary',
                                    'refund' => 'secondary'
                                ];
                                $typeColor = $typeColors[$transaction->type->value] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $typeColor }} fs-6">
                                {{ $transaction->type->label() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Amount') }}</label>
                        <div class="fs-4 fw-bold">
                            @if($transaction->type->isCredit())
                                <span class="text-success">+{{ number_format($transaction->amount, 2) }}</span>
                            @else
                                <span class="text-danger">-{{ number_format($transaction->amount, 2) }}</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Balance Before') }}</label>
                        <div class="fs-5 fw-bold">{{ number_format($transaction->balance_before, 2) }}</div>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label text-muted">{{ __('Balance After') }}</label>
                        <div class="fs-5 fw-bold text-primary">{{ number_format($transaction->balance_after, 2) }}</div>
                    </div>
                    
                    @if($transaction->description)
                    <div class="col-12">
                        <label class="form-label text-muted">{{ __('Description') }}</label>
                        <div class="alert alert-light">{{ $transaction->description }}</div>
                    </div>
                    @endif

                    @if($transaction->type->value === 'withdrawal')
                        @php
                            $meta = $transaction->meta ?? [];
                        @endphp
                        <div class="col-12">
                            <label class="form-label text-muted">{{ __('Bank Details') }}</label>
                            <div class="border rounded p-3 bg-light">
                                <div class="row g-2">
                                    @if(!empty($meta['iban']))
                                        <div class="col-md-6">
                                            <div class="text-muted small">{{ __('IBAN Number') }}</div>
                                            <div class="fw-bold">{{ $meta['iban'] }}</div>
                                        </div>
                                    @endif
                                    @if(!empty($meta['bank_account_number']))
                                        <div class="col-md-6">
                                            <div class="text-muted small">{{ __('Bank Account Number') }}</div>
                                            <div class="fw-bold">{{ $meta['bank_account_number'] }}</div>
                                        </div>
                                    @endif
                                    @if(!empty($meta['bank_name']))
                                        <div class="col-md-6">
                                            <div class="text-muted small">{{ __('Bank Name') }}</div>
                                            <div class="fw-bold">{{ $meta['bank_name'] }}</div>
                                        </div>
                                    @endif
                                    @if(!empty($meta['beneficiary_name']))
                                        <div class="col-md-6">
                                            <div class="text-muted small">{{ __('Beneficiary Name') }}</div>
                                            <div class="fw-bold">{{ $meta['beneficiary_name'] }}</div>
                                        </div>
                                    @endif
                                    @if(!empty($meta['branch_name']))
                                        <div class="col-md-6">
                                            <div class="text-muted small">{{ __('Branch Name') }}</div>
                                            <div class="fw-bold">{{ $meta['branch_name'] }}</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="col-md-6">
                        <label class="form-label text-muted">{{ __('Created At') }}</label>
                        <div class="fw-bold">{{ $transaction->created_at->format('Y-m-d H:i:s') }}</div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label text-muted">{{ __('Updated At') }}</label>
                        <div class="fw-bold">{{ $transaction->updated_at->format('Y-m-d H:i:s') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">{{ __('User / Owner Information') }}</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small">{{ __('Name') }}</label>
                        <div class="fw-bold">
                            @if($transaction->user)
                                {{ $transaction->user->name }}
                            @elseif($transaction->transactionable)
                                {{ $transaction->transactionable->full_name ?? $transaction->transactionable->name ?? __('N/A') }}
                            @else
                                {{ __('N/A') }}
                            @endif
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">{{ __('Email') }}</label>
                        <div>
                            @if($transaction->user)
                                {{ $transaction->user->email }}
                            @elseif($transaction->transactionable)
                                {{ $transaction->transactionable->email ?? __('N/A') }}
                            @else
                                {{ __('N/A') }}
                            @endif
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">{{ __('Phone') }}</label>
                        <div>
                            @if($transaction->user)
                                {{ $transaction->user->phone }}
                            @elseif($transaction->transactionable)
                                {{ $transaction->transactionable->mobile_number ?? $transaction->transactionable->phone ?? __('N/A') }}
                            @else
                                {{ __('N/A') }}
                            @endif
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-muted small">{{ __('Current Balance') }}</label>
                        <div class="fs-5 fw-bold text-success">
                            @if($transaction->user)
                                {{ number_format($transaction->user->balance ?? 0, 2) }}
                            @elseif($transaction->transactionable)
                                {{ number_format($transaction->transactionable->wallet?->balance ?? 0, 2) }}
                            @else
                                0.00
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
@endsection
