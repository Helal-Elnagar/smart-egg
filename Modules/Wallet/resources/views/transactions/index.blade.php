@extends('dashboard::layouts.master')

@section('title', __('Transactions - List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('wallet.transactions.index') }}">{{ __('Transactions') }}</a></li>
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

    $typeOptions = [
        '' => __('All Types'),
    ];
    foreach (\Modules\Wallet\Enums\TransactionType::cases() as $type) {
        $typeOptions[$type->value] = $type->label();
    }

    $ownerTypeOptions = [
        '' => __('All Owners'),
        'Modules\\Stores\\App\\Models\\Store' => __('Store'),
        'Modules\\Supplier\\App\\Models\\Supplier' => __('Supplier'),
        'Modules\\Organiztion\\App\\Models\\Organization' => __('Organization'),
    ];
@endphp
<x-dashboard::data-table
    route="{{ route('wallet.transactions.index') }}"
    prefix="transactions"
    title="{{ __('Transactions List') }}"
    icon="bi-wallet2"
    :dateFilter="true"
    :searchFields="[
        'type' => [
            'type' => 'select',
            'label' => __('Type'),
            'options' => $typeOptions
        ],
        'status' => [
            'type' => 'select',
            'label' => __('Status'),
            'options' => $statusOptions
        ],
        'transactionable_type' => [
            'type' => 'select',
            'label' => __('Owner Type'),
            'options' => $ownerTypeOptions
        ],
        'transactionable_id' => [
            'type' => 'text',
            'label' => __('Owner ID'),
            'placeholder' => __('Owner ID')
        ]
    ]"
>
    @include('wallet::transactions.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
