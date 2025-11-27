@extends('dashboard::layouts.master')

@section('title', 'المديرين - القائمة')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.admins.index') }}" class="text-decoration-none">المديرين</a>
    </li>
    <li class="breadcrumb-item active">القائمة</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.admins.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        إضافة جديد
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.admins.index') }}"
    prefix="admins"
    title="قائمة المديرين"
    icon="bi-shield-lock"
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
    @include('dashboard::admins.partials.table', ['admins' => $admins])
</x-dashboard::data-table>
@endsection

