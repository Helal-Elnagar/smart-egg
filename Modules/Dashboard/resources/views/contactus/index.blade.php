@extends('dashboard::layouts.master')

@section('title', __('Contact Us'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.contact-us.index') }}">{{ __('Contact Us') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Contact Us List') }}</li>
@endsection

@section('page-tools')
    {{-- Add button if needed --}}
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.contact-us.index') }}"
    prefix="contact-us"
    title="{{ __('Contact Us List') }}"
    icon="bi-envelope"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ]
    ]"
>
    @include('dashboard::contactus.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
