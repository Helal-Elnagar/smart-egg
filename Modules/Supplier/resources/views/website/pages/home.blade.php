@extends('supplier::website.partials.master')
@section('title', __('Smart Egg / Statistics'))
@section('header')
  @include('supplier::website.partials.top-header')
@endsection
@section('content')
  <div class="container">
    <div class="dashboard-section">
      @include('supplier::website.partials.sidebar')
      <div class="dashboard-content">
        <div class="branches-statistics-grid">
          <div class="branch-block">
            <i class="las la-coins branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Total Sales') }} </h2>
            <span class="statistic-no"> {{ number_format($totalSales, 2) }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-coins branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Total Profits') }} </h2>
            <span class="statistic-no"> {{ number_format($totalProfit, 2) }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-handshake branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Platform Commission') }} </h2>
            <span class="statistic-no"> {{ number_format($platformCommissionTotal, 2) }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-shopping-cart branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Total New Orders') }} </h2>
            <span class="statistic-no"> {{ $newOrdersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-spinner branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Total Ongoing Orders') }} </h2>
            <span class="statistic-no"> {{ $ongoingOrdersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-check-circle branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Total Completed Orders') }} </h2>
            <span class="statistic-no"> {{ $completedOrdersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-box branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Total Ended Orders') }} </h2>
            <span class="statistic-no"> {{ $endedOrdersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-times-circle branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Total Canceled Orders') }} </h2>
            <span class="statistic-no"> {{ $canceledOrdersCount }} </span>
          </div>
          {{-- <div class="branch-block">
            <i class="las la-exclamation-triangle branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Total Problem Orders') }} </h2>
            <span class="statistic-no"> 1500 </span>
          </div> --}}
          <div class="branch-block">
            <i class="las la-hand-holding-usd branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Total Receivables') }} </h2>
            <span class="statistic-no"> {{ number_format($receivablesTotal, 2) }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-check-circle branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Accepted Price Offers') }} </h2>
            <span class="statistic-no"> {{ $acceptedOffersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-times-circle branch-block-icon"></i>
            <h2 class="statistic-title"> {{ __('Rejected Price Offers') }} </h2>
            <span class="statistic-no"> {{ $rejectedOffersCount }} </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  @include('supplier::website.partials.footer')
@endsection
