@extends('dashboard::layouts.master')

@section('title', 'المستخدمين - القائمة')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.users.index') }}" class="text-decoration-none">المستخدمين</a>
    </li>
    <li class="breadcrumb-item active">القائمة</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        إضافة جديد
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.users.index') }}"
    prefix="users"
    title="قائمة المستخدمين"
    icon="bi-people"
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
    @include('user::users.partials.table', ['users' => $users])
</x-dashboard::data-table>
@endsection
