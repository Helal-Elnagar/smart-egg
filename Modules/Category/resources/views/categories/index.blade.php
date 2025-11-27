@extends('dashboard::layouts.master')

@section('title', __('Categories') . ' - ' . __('Categories'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.categories.index') }}">{{ __('Categories') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Categories') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.categories.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.categories.index') }}"
    prefix="categories"
    title="{{ __('Categories') }}"
    icon="bi-folder"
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
    @include('category::categories.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
