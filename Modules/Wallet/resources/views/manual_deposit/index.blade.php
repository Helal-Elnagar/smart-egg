@extends('dashboard::layouts.master')

@section('title', __('Manual Deposits'))

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('Manual Deposits') }}</li>
@endsection

@section('content')
    <x-dashboard::data-table 
        :route="route('wallet.manual-deposit.index')" 
        :createRoute="route('wallet.manual-deposit.create')"
        prefix="manual_deposit"
    />
@endsection
