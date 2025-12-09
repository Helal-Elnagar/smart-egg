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
          <h2 class="dashboard-title"> طلباتي </h2>
          <div class="search-div">
            <i class="las la-search search-icon"></i>
            <input type="text" class="form-input-1" placeholder="البحث برقم الطلب">
          </div>
        </div>
        <div class="sorting-bar">
          <span class="sort-note"> الترتيب حسب : </span>
          <div class="sorting-div">
            <i class="las la-angle-down arrow-icon"></i>
            <select class="form-input-1">
              <option>تاريخ الإنشاء من الأحدث إلى الأقدم </option>
              <option>تاريخ الإنشاء من الأحدث إلى الأقدم </option>
              <option>تاريخ الإنشاء من الأحدث إلى الأقدم </option>
              <option>تاريخ الإنشاء من الأحدث إلى الأقدم </option>
            </select>
          </div>
        </div>
        <a href="#" class="order-block">
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-hashtag order-list-icon"></i> رقم الطلب </label> #123
            </li>
            <li>
              <label class="order-label">
                <i class="las la-calendar order-list-icon"></i> تاريخ الإنشاء </label> 2023/03/01
            </li>
          </ul>
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-credit-card order-list-icon"></i> طريقة الدفع </label> كاش
              </label>
            </li>
            <li>
              <label class="order-label">
                <i class="las la-tag order-list-icon"></i> حالة الطلب </label> في انتظار عروض الأسعار
            </li>
          </ul>
        </a>
        <a href="#" class="order-block">
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-hashtag order-list-icon"></i> رقم الطلب </label> #123
            </li>
            <li>
              <label class="order-label">
                <i class="las la-calendar order-list-icon"></i> تاريخ الإنشاء </label> 2023/03/01
            </li>
          </ul>
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-credit-card order-list-icon"></i> طريقة الدفع </label> كاش
            </li>
            <li>
              <label class="order-label">
                <i class="las la-tag order-list-icon"></i> حالة الطلب </label> تم إرسال عرض سعر
            </li>
          </ul>
        </a>
        <a href="#" class="order-block">
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-hashtag order-list-icon"></i> رقم الطلب </label> #123
            </li>
            <li>
              <label class="order-label">
                <i class="las la-calendar order-list-icon"></i> تاريخ الإنشاء </label> 2023/03/01
            </li>
          </ul>
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-credit-card order-list-icon"></i> طريقة الدفع </label> كاش
            </li>
            <li>
              <label class="order-label">
                <i class="las la-tag order-list-icon"></i> حالة الطلب </label> في انتظار التأكيد والدفع
            </li>
          </ul>
        </a>
        <a href="#" class="order-block">
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-hashtag order-list-icon"></i> رقم الطلب </label> #123
            </li>
            <li>
              <label class="order-label">
                <i class="las la-calendar order-list-icon"></i> تاريخ الإنشاء </label> 2023/03/01
            </li>
          </ul>
          <ul class="order-list">
            <li>
              <label class="order-label">
                <i class="las la-credit-card order-list-icon"></i> طريقة الدفع </label> كاش
            </li>
            <li>
              <label class="order-label">
                <i class="las la-tag order-list-icon"></i> حالة الطلب </label> في انتظار عروض الأسعار
            </li>
          </ul>
        </a>
      </div>
    </div>
  </div>
  @include('supplier::website.partials.footer')
@endsection
