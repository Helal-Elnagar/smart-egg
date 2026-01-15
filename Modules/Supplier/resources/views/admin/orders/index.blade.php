@extends('dashboard::layouts.master')

@section('title', __('Supplier Orders'))

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('Supplier Orders') }}</li>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.supplier-orders.index') }}"
    prefix="supplier_orders"
    title="{{ __('Supplier Orders') }}"
    icon="bi-receipt"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search by Order Number'),
            'placeholder' => __('Search by Order Number')
        ]
    ]"
>
    @include('supplier::admin.orders.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
