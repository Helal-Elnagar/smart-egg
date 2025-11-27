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
        ]
    ]"
>
    @include('wallet::transactions.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection

