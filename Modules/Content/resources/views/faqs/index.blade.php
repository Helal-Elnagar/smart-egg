@extends('dashboard::layouts.master')

@section('title', __('FAQs') . ' - ' . __('List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.faqs.index') }}">{{ __('FAQs') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.faqs.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.faqs.index') }}"
    prefix="faqs"
    title="{{ __('FAQs') }}"
    icon="bi-question-circle"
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
    @include('content::faqs.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
