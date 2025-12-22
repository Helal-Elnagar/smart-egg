@extends('dashboard::layouts.master')

@section('content')
    <x-dashboard::data-table
        route="{{ route('dashboard.auctions.index') }}"
        prefix="auctions"
        title="{{ __('Auctions') }}"
        icon="bi-basket"
        :dateFilter="true"
        :searchFields="[
            'q' => [
                'type' => 'text',
                'label' => __('Search'),
                'placeholder' => __('Search by product type or notes')
            ],
            'status' => [
                'type' => 'select',
                'label' => __('Status'),
                'options' => collect(\Modules\Auction\Enums\AuctionStatus::cases())
                    ->mapWithKeys(fn($s) => [$s->value => $s->label()])
                    ->prepend(__('All'), '')
                    ->toArray()
            ]
        ]"
    >
        @include('auction::admin.partials.table', ['items' => $items])
    </x-dashboard::data-table>
@endsection
