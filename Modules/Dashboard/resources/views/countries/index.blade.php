@extends('dashboard::layouts.master')

@section('title', 'الدول - القائمة')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.countries.index') }}">الدول</a></li>
    <li class="breadcrumb-item active">القائمة</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.countries.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        إضافة جديد
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.countries.index') }}"
    prefix="countries"
    title="قائمة الدول"
    icon="bi-table"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ]
    ]"
>
    @include('dashboard::countries.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection

