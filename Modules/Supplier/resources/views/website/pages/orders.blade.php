@extends('supplier::website.partials.master')
@section('title', __('Smart Egg / My Orders'))
@section('header')
  @include('supplier::website.partials.top-header')
@endsection
@section('content')
  <div class="container">
    <div class="dashboard-section">
      @include('supplier::website.partials.sidebar')
      <div class="dashboard-content">
        <div class="dashboard-title-bar">
          <h2 class="dashboard-title"> {{ __('Orders') }} </h2>
          <div class="search-div">
            <i class="las la-search search-icon"></i>
            <input type="text" id="searchOrderInput" class="form-input-1" value="{{ request('q') }}" placeholder="{{ __('Search by Order Number') }}">
          </div>
        </div>
        <div class="sorting-bar">
          <span class="sort-note"> {{ __('Sort By :') }} </span>
          <div class="sorting-div">
            <i class="las la-angle-down arrow-icon"></i>
            <select id="sortDirectionSelect" class="form-input-1">
              <option value="desc" {{ request('direction', 'desc') === 'desc' ? 'selected' : '' }}>{{ __('Created Date: Newest to Oldest') }}</option>
              <option value="asc" {{ request('direction') === 'asc' ? 'selected' : '' }}>{{ __('Created Date: Oldest to Newest') }}</option>
            </select>
          </div>
        </div>
        <div id="ordersContainer">
          @forelse($auctions as $auction)
          <a href="{{ route('supplier.website.orders.show', $auction->id) }}" class="order-block">
            <ul class="order-list">
              <li>
                <label class="order-label">
                  <i class="las la-hashtag order-list-icon"></i> {{ __('Order Number') }} </label> #{{ $auction->id }}
              </li>
              <li>
                <label class="order-label">
                  <i class="las la-calendar order-list-icon"></i> {{ __('Created Date') }} </label> {{ $auction->created_at->format('Y/m/d') }}
              </li>
            </ul>
            <ul class="order-list">
              <li>
                <label class="order-label">
                  <i class="las la-credit-card order-list-icon"></i> {{ __('Payment Method') }} </label>
                  @if($auction->bank)
                    {{ __('Bank') }} - {{ $auction->bank->name }}
                  @else
                    {{ $auction->paymentMethod->name ?? __('Not Specified') }}
                  @endif
              </li>
              @if($auction->company)
              <li>
                <label class="order-label">
                  <i class="las la-building order-list-icon"></i> {{ __('Company') }} </label> {{ $auction->company->name }}
              </li>
              @endif
              <li>
                <label class="order-label">
                  <i class="las la-tag order-list-icon"></i> {{ __('Order Status') }} </label>
                  @php
                    $copy = $auction->supplierAuctions->first();
                    $label = ($copy && $copy->status) ? $copy->status->label() : $auction->status->label();
                  @endphp
                  {{ $label }}
              </li>
            </ul>
          </a>
          @empty
          <div class="order-block" style="justify-content: center;">
               <p>{{ __('No orders available at the moment') }}</p>
          </div>
          @endforelse
          <div class="pagination-div">
              {{ $auctions->links() }}
          </div>
        </div>
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            var input = document.getElementById('searchOrderInput');
            var select = document.getElementById('sortDirectionSelect');
            var container = document.getElementById('ordersContainer');
            var timer = null;
            var controller = null;
            function trigger() {
              var q = input.value.trim();
              var dir = select.value;
              var params = new URLSearchParams();
              if (q) params.set('q', q);
              if (dir) params.set('direction', dir);
              if (controller) controller.abort();
              controller = new AbortController();
              fetch("{{ route('supplier.website.orders') }}?" + params.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal
              }).then(function (r) { return r.text(); }).then(function (html) {
                var tmp = document.createElement('div');
                tmp.innerHTML = html;
                var next = tmp.querySelector('#ordersContainer');
                if (next) {
                  container.replaceWith(next);
                  container = next;
                }
              }).catch(function () {});
            }
            input.addEventListener('input', function () {
              if (timer) clearTimeout(timer);
              timer = setTimeout(trigger, 400);
            });
            select.addEventListener('change', trigger);
          });
        </script>
      </div>
    </div>
  </div>
  @include('supplier::website.partials.footer')
@endsection
