@extends('dashboard::layouts.master')

@section('title', __('Manual Deposit'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('wallet.manual-deposit.index') }}">{{ __('Manual Deposits') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Create Deposit') }}</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('Add Funds to Wallet') }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('wallet.manual-deposit.store') }}" method="POST">
                @csrf

                <div class="row">
                    {{-- Type Select --}}
                    <div class="col-md-6 mb-3">
                        <label for="type" class="form-label">{{ __('Account Type') }}</label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">{{ __('Select Account Type') }}</option>
                            <option value="organization" {{ old('type') == 'organization' ? 'selected' : '' }}>{{ __('Organization') }}</option>
                            <option value="shop" {{ old('type') == 'shop' ? 'selected' : '' }}>{{ __('Shop') }}</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Entity Select --}}
                    <div class="col-md-6 mb-3">
                        <label for="entity_id" class="form-label">{{ __('Select Account') }}</label>
                        <select name="entity_id" id="entity_id" class="form-select @error('entity_id') is-invalid @enderror" required disabled>
                            <option value="">{{ __('Select Type First') }}</option>
                        </select>
                        @error('entity_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div class="col-md-6 mb-3">
                        <label for="amount" class="form-label">{{ __('Amount') }}</label>
                        <input type="number" step="0.01" min="1" name="amount" id="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}" required>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">{{ __('Deposit') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('type');
        const entitySelect = document.getElementById('entity_id');
        const oldEntityId = "{{ old('entity_id') }}";

        // Function to load entities
        function loadEntities(type, selectedId = null) {
            if (!type) {
                entitySelect.innerHTML = '<option value="">{{ __("Select Type First") }}</option>';
                entitySelect.disabled = true;
                return;
            }

            entitySelect.disabled = true;
            entitySelect.innerHTML = '<option value="">{{ __("Loading...") }}</option>';

            fetch(`{{ route('wallet.manual-deposit.entities') }}?type=${type}`)
                .then(response => response.json())
                .then(data => {
                    entitySelect.innerHTML = '<option value="">{{ __("Select Account") }}</option>';
                    data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.id;
                        option.textContent = item.name;
                        if (selectedId && item.id == selectedId) {
                            option.selected = true;
                        }
                        entitySelect.appendChild(option);
                    });
                    entitySelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    entitySelect.innerHTML = '<option value="">{{ __("Error loading data") }}</option>';
                });
        }

        // Event Listener
        typeSelect.addEventListener('change', function() {
            loadEntities(this.value);
        });

        // Initial Load (if validation failed and old input exists)
        if (typeSelect.value) {
            loadEntities(typeSelect.value, oldEntityId);
        }
    });
</script>
@endpush
