@extends('dashboard::layouts.master')

@section('title', __('Blogs') . ' - ' . __('List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.blogs.index') }}">{{ __('Blogs') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.blogs.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.blogs.index') }}"
    prefix="blogs"
    title="{{ __('Blogs List') }}"
    icon="bi-journal-text"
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
    @include('blog::blogs.partials.table', ['blogs' => $blogs])
</x-dashboard::data-table>
@endsection

