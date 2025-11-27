@extends('dashboard::layouts.master')

@section('title', __('Reasons') . ' - ' . __('List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.reasons.index') }}">{{ __('Reasons') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.reasons.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.reasons.index') }}"
    prefix="reasons"
    title="{{ __('Reasons') }}"
    icon="bi-folder"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ],
        'type' => [
            'type' => 'select',
            'label' => __('Reason Type'),
            'options' => [
                '' => __('All'),
                'refund' => __('Refund'),
                'cancel' => __('Cancelled'),
                'problem' => __('Problem')
            ]
        ]
    ]"
>
    @include('dashboard::reasons.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
