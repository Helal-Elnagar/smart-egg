@extends('dashboard::layouts.master')

@section('title', __('Products - List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('product.products.index') }}">{{ __('Products') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('product.products.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('product.products.index') }}"
    prefix="products"
    title="{{ __('Products List') }}"
    icon="bi-box-seam"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ],
        'is_active' => [
            'type' => 'select',
            'label' => __('Status'),
            'options' => [
                '' => __('All'),
                '1' => __('Active'),
                '0' => __('Inactive')
            ]
        ]
    ]"
>
    @include('product::products.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection

