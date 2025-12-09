@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / نسيت كلمة المرور')
@section('body_class','p-0')
@section('content')
    <div class="body-bg">
      <div class="login-text wow fadeInDown">
        <div class="login-text-content">
          <!-- logo section -->
          <div class="logo-bar">
            <div class="small-logo">
              <a href="#">
                <img src="images/fav.png" class="img-fluid login-logo" alt="small logo" />
              </a>
            </div>
            <a href="{{ route('supplier.auth.login') }}" class="back-link">
              <i class="las la-arrow-right"></i> رجوع </a>
          </div>
          <!-- end logo section -->
          <h2 class="form-title-2"> هل نسيت كلمة المرور؟ </h2>
          <p class="form-p"> فضلا قم بإدخال رقم جوالك وسيتم إرسال كود التفعيل لإعادة تعيين كلمة المرور </p>
          <form data-validate action="{{ route('supplier.auth.forget.submit') }}" method="post">
            @csrf
            <div class="form-input-div">
              <input type="text" name="phone" class="form-input-1" placeholder="  5xxxxxxxxx" data-rules="required|saudiPhone">
              <i class="las la-phone form-icon"></i>
            </div>
            <button class="submit-btn" type="submit"> إرسال </button>
          </form>
          <span class="copy-right"> © مؤسسة البيضة الذكية 2023 - جميع الحقوق محفوظة </span>
        </div>
      </div>
      <div class="login-img">
        <img class="img-responsive login-image" src="images/forget-password.png" alt="forget password image">
      </div>
    </div>
@endsection
