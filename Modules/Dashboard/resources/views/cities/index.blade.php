@extends('dashboard::layouts.master')

@section('title', 'المدن - القائمة')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.cities.index') }}">المدن</a></li>
    <li class="breadcrumb-item active">القائمة</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.cities.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        إضافة جديد
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.cities.index') }}"
    prefix="cities"
    title="قائمة المدن"
    icon="bi-building"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ]
    ]"
>
    @include('dashboard::cities.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection

