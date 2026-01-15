@extends('dashboard::layouts.master')

@section('title', __('Edit Deposit'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('wallet.manual-deposit.index') }}">{{ __('Manual Deposits') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit Deposit') }}</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('Edit Deposit') }} #{{ $transaction->id }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('wallet.manual-deposit.update', $transaction->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Account Info (Readonly) --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Account') }}</label>
                        <input type="text" class="form-control" value="{{ $transaction->transactionable->full_name ?? $transaction->transactionable->establishment_name ?? '-' }} ({{ class_basename($transaction->transactionable_type) }})" disabled>
                    </div>

                    {{-- Amount --}}
                    <div class="col-md-6 mb-3">
                        <label for="amount" class="form-label">{{ __('Amount') }}</label>
                        <input type="number" step="0.01" min="1" name="amount" id="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $transaction->amount) }}" required>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                    <a href="{{ route('wallet.manual-deposit.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
