@extends('dashboard::layouts.master')

@section('title', 'سجل النظام')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.activity.index') }}" class="text-decoration-none">سجل النظام</a>
    </li>
    <li class="breadcrumb-item active">القائمة</li>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.activity.index') }}"
    prefix="activity"
    title="سجل النظام"
    icon="bi-clipboard-data"
    :dateFilter="true"
    :showBulkDelete="false"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ],
        'event' => [
            'type' => 'select',
            'label' => __('Event'),
            'options' => [
                '' => __('All'),
                'created' => __('created'),
                'updated' => __('updated'),
                'deleted' => __('deleted'),
            ]
        ]
    ]"
>
    @include('dashboard::activity.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
