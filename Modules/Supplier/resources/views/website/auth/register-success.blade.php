@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / تم تسجيل الدخول بنجاح')
@section('header')
    <header>
      <div class="top-header">
        <div class="container">
          <div class="nav-header success-page">
            <div class="img-logo">
              <a href="#">
                <img src="{{ asset('supplier/images/logo.png') }}" class="img-responsive" />
              </a>
            </div>
          </div>
        </div>
      </div>
    </header>
@endsection
@section('content')
    <div class="register-section">
      <div class="container">
        <div class="register-section-content success-section">
          <i class="las la-check-circle success-icon"></i>
          <h2 class="form-title"> تم تسجيل حسابكم بنجاح </h2>
          <p class="form-p2"> يمكنك تسجيل الدخول الآن والإستمتاع بخدمات تطبيق البيضة الذكية </p>
          <form action="{{ route('supplier.auth.login') }}" method="get">
            <button type="submit" class="submit-btn "> تسجيل دخول </button>
          </form>
        </div>
      </div>
      <span class="copy-right"> © مؤسسة البيضة الذكية 2023 - جميع الحقوق محفوظة </span>
    </div>
@endsection
