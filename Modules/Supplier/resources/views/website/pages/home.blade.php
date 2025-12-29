@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / الإحصائيات')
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
            <h2 class="statistic-title"> إجمالي المبيعات </h2>
            <span class="statistic-no"> {{ number_format($totalSales, 2) }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-coins branch-block-icon"></i>
            <h2 class="statistic-title"> إجمالي الأرباح </h2>
            <span class="statistic-no"> {{ number_format($totalProfit, 2) }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-handshake branch-block-icon"></i>
            <h2 class="statistic-title"> عمولة المنصة </h2>
            <span class="statistic-no"> {{ number_format($platformCommissionTotal, 2) }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-shopping-cart branch-block-icon"></i>
            <h2 class="statistic-title"> إجمالي عدد الطلبات الجديدة </h2>
            <span class="statistic-no"> {{ $newOrdersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-spinner branch-block-icon"></i>
            <h2 class="statistic-title"> إجمالي عدد الطلبات الجارية </h2>
            <span class="statistic-no"> {{ $ongoingOrdersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-check-circle branch-block-icon"></i>
            <h2 class="statistic-title"> إجمالي عدد الطلبات المكتملة </h2>
            <span class="statistic-no"> {{ $completedOrdersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-box branch-block-icon"></i>
            <h2 class="statistic-title"> إجمالي عدد الطلبات المنتهية </h2>
            <span class="statistic-no"> {{ $endedOrdersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-times-circle branch-block-icon"></i>
            <h2 class="statistic-title"> إجمالي عدد الطلبات الملغية </h2>
            <span class="statistic-no"> {{ $canceledOrdersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-exclamation-triangle branch-block-icon"></i>
            <h2 class="statistic-title"> إجمالي عدد الطلبات بها مشكلة </h2>
            <span class="statistic-no"> 1500 </span>
          </div>
          <div class="branch-block">
            <i class="las la-hand-holding-usd branch-block-icon"></i>
            <h2 class="statistic-title"> إجمالي قيمة المستحقات </h2>
            <span class="statistic-no"> {{ number_format($receivablesTotal, 2) }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-check-circle branch-block-icon"></i>
            <h2 class="statistic-title"> عروض الأسعار المقبولة </h2>
            <span class="statistic-no"> {{ $acceptedOffersCount }} </span>
          </div>
          <div class="branch-block">
            <i class="las la-times-circle branch-block-icon"></i>
            <h2 class="statistic-title"> عروض الأسعار المرفوضة </h2>
            <span class="statistic-no"> {{ $rejectedOffersCount }} </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  @include('supplier::website.partials.footer')
@endsection
