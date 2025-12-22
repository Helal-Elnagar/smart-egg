@extends('dashboard::layouts.master')

@section('title', __('Banks') . ' - ' . __('List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.banks.index') }}">{{ __('Banks') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.banks.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.banks.index') }}"
    prefix="banks"
    title="{{ __('Banks') }}"
    icon="bi-bank"
    deleteRoute="{{ route('dashboard.banks.bulkDestroy') }}"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search by name...')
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
    @include('dashboard::banks.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
