@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / الإشعارات')
@section('header')
  @include('supplier::website.partials.top-header')
@endsection
@section('content')
    <!--  dashboard -->
    <div class="container">
      <div class="dashboard-section">
        @include('supplier::website.partials.sidebar')
        <div class="dashboard-content">
          <div class="dashboard-title-bar">
            <h2 class="dashboard-title"> الإشعارات </h2>
            <button class="delete-all-btn">
              <i class="las la-trash trash-icon"></i> حذف الكل </button>
          </div>
          <div class="notification-block">
            <div class="notification-img">
              <img class="notification-image" src="{{ asset('supplier/images/notification.png') }}" alt="notification img">
            </div>
            <div class="notification-text">
              <p class="notification-paragraph"> هناك حقيقة مثبتة منذ زمن طويل وهي أن المحتوى المقروء لصفحة ما </p>
              <span class="not-date"> 2023-03-02 - 09:45 </span>
            </div>
          </div>
          <div class="notification-block">
            <div class="notification-img">
              <img class="notification-image" src="{{ asset('supplier/images/notification.png') }}" alt="notification img">
            </div>
            <div class="notification-text">
              <p class="notification-paragraph"> هناك حقيقة مثبتة منذ زمن طويل وهي أن المحتوى المقروء لصفحة ما </p>
              <span class="not-date"> 2023-03-02 - 09:45 </span>
            </div>
          </div>
          <div class="notification-block unread-block">
            <div class="notification-img">
              <img class="notification-image" src="{{ asset('supplier/images/notification.png') }}" alt="notification img">
            </div>
            <div class="notification-text">
              <p class="notification-paragraph"> هناك حقيقة مثبتة منذ زمن طويل وهي أن المحتوى المقروء لصفحة ما </p>
              <span class="not-date"> 2023-03-02 - 09:45 </span>
            </div>
          </div>
          <div class="notification-block unread-block">
            <div class="notification-img">
              <img class="notification-image" src="images/notification.png" alt="notification img">
            </div>
            <div class="notification-text">
              <p class="notification-paragraph"> هناك حقيقة مثبتة منذ زمن طويل وهي أن المحتوى المقروء لصفحة ما </p>
              <span class="not-date"> 2023-03-02 - 09:45 </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  @include('supplier::website.partials.footer')
@endsection
