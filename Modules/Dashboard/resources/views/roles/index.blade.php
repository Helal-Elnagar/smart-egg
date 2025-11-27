@extends('dashboard::layouts.master')

@section('title', 'الصلاحيات - القائمة')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.roles.index') }}" class="text-decoration-none">الصلاحيات</a>
    </li>
    <li class="breadcrumb-item active">القائمة</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.roles.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        إضافة جديد
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.roles.index') }}"
    prefix="roles"
    title="قائمة الصلاحيات"
    icon="bi-shield-check"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ]
    ]"
>
    @include('dashboard::roles.partials.table', ['roles' => $roles])
</x-dashboard::data-table>
@endsection

