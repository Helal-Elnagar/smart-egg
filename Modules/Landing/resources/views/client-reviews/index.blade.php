@extends('dashboard::layouts.master')

@section('title', __('Client Reviews List'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.client-reviews.index') }}" class="text-decoration-none">{{ __('Client Reviews') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.client-reviews.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.client-reviews.index') }}"
    prefix="reviews"
    title="{{ __('Client Reviews List') }}"
    icon="bi-chat-quote"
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
    @include('landing::client-reviews.partials.table', ['reviews' => $reviews])
</x-dashboard::data-table>
@endsection
