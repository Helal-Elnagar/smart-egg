@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / دخول')
@section('body_class','p-0')
@section('content')
    <div class="body-bg">
      <div class="login-text wow fadeInDown">
        <div class="login-text-content">
          <!-- logo section -->
          <div class="login-img-logo">
            <a href="#">
              <img src="images/logo.png" class="img-fluid login-logo" alt="logo" />
            </a>
          </div>
          <!-- end logo section -->
          <h2 class="form-title"> تسجيل دخول مورد الأعمال </h2>
          <form data-validate action="{{ route('supplier.auth.login.submit') }}" method="post">
            @csrf
            <div class="form-input-div">
              <input type="text" name="phone" class="form-input-1" placeholder="  5xxxxxxxxx" data-rules="required|saudiPhone">
              <i class="las la-phone form-icon"></i>
              <span class="country-code"> 966+ <img src="images/ksa.png" alt="ksa flag">
              </span>
            </div>
            <div class="form-input-div">
              <input type="password" name="password" class="form-input-1" id="pass" placeholder="   كلمة المرور " data-rules="required|minLength:8|passwordStrong">
              <i class="las la-lock form-icon"></i>
              <a onclick="togglePassword2()">
                <i class="las la-eye-slash  password-icon" id="eye-slash"></i>
                <i class=" las la-eye password-icon" id="eye"></i>
              </a>
            </div>
            <a href="{{ route('supplier.auth.forget') }}" class="forget-password-link"> هل نسيت كلمة المرور؟ </a>
            <button class="submit-btn " type="submit"> دخول </button>
            <span class="form-note"> ليس لديك حساب؟ <a href="{{ route('supplier.auth.register.step1') }}" class="register-link"> سجل الآن </a>
            </span>
          </form>
          <span class="copy-right"> © مؤسسة البيضة الذكية 2023 - جميع الحقوق محفوظة </span>
        </div>
      </div>
      <div class="login-img">
        <img class="img-responsive login-image" src="images/login.png" alt="login image">
      </div>
    </div>
@endsection
