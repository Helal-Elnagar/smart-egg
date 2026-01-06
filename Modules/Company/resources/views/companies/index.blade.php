@extends('dashboard::layouts.master')

@section('title', __('Companies') . ' - ' . __('List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.companies.index') }}">{{ __('Companies') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.companies.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.companies.index') }}"
    prefix="companies"
    title="{{ __('Companies List') }}"
    icon="bi-building"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ],
        'type' => [
            'type' => 'select',
            'label' => __('Type'),
            'options' => array_merge(
                ['' => __('All')],
                array_combine(
                    \Modules\Company\App\Models\Company::types(),
                    array_map(function ($t) { return __('company.types.' . $t); }, \Modules\Company\App\Models\Company::types())
                )
            )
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
    @include('company::companies.partials.table', ['companies' => $companies])
</x-dashboard::data-table>
@endsection
