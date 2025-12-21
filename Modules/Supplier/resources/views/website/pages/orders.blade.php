@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / طلباتي')
@section('header')
  @include('supplier::website.partials.top-header')
@endsection
@section('content')
  <div class="container">
    <div class="dashboard-section">
      @include('supplier::website.partials.sidebar')
      <div class="dashboard-content">
        <div class="dashboard-title-bar">
          <h2 class="dashboard-title"> المزادات </h2>
          <div class="search-div">
            <i class="las la-search search-icon"></i>
            <input type="text" class="form-input-1" placeholder="البحث برقم المزاد">
          </div>
        </div>
        <div class="sorting-bar">
          <span class="sort-note"> الترتيب حسب : </span>
          <div class="sorting-div">
            <i class="las la-angle-down arrow-icon"></i>
            <select class="form-input-1">
              <option>تاريخ الإنشاء من الأحدث إلى الأقدم </option>
            </select>
          </div>
        </div>
        @forelse($auctions as $auction)
        <a href="{{ route('supplier.website.orders.show', $auction->id) }}" class="order-block">
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-hashtag order-list-icon"></i> رقم المزاد </label> #{{ $auction->id }}
            </li>
            <li>
              <label class="order-label">
                <i class="las la-calendar order-list-icon"></i> تاريخ الإنشاء </label> {{ $auction->created_at->format('Y/m/d') }}
            </li>
          </ul>
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-credit-card order-list-icon"></i> طريقة الدفع </label> {{ $auction->paymentMethod->name ?? 'غير محدد' }}
              </label>
            </li>
            <li>
              <label class="order-label">
                <i class="las la-tag order-list-icon"></i> حالة المزاد </label> {{ $auction->status->label() }}
            </li>
          </ul>
        </a>
        @empty
        <div class="order-block" style="justify-content: center;">
             <p>لا توجد مزادات متاحة حالياً</p>
        </div>
        @endforelse
        <div class="pagination-div">
            {{ $auctions->links() }}
        </div>
      </div>
    </div>
  </div>
  @include('supplier::website.partials.footer')
@endsection
