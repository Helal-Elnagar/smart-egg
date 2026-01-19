@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / إعادة تعيين كلمة المرور')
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
              <i class="las la-arrow-left"></i></a>
          </div>
          <!-- end logo section -->
          <h2 class="form-title-2"> إعادة تعيين كلمة المرور </h2>
          <form data-validate action="{{ route('supplier.auth.new_password.submit') }}" method="post">
            @csrf
            <div class="form-input-div" style="margin-bottom: 20px;">
              <input type="password" name="password" class="form-input-1" id="pass" placeholder="   كلمة المرور الجديدة" data-rules="required|minLength:6|passwordStrong">
              <i class="las la-lock form-icon"></i>
              <span class="password-toggle" onclick="togglePassword()" style="cursor: pointer;">
                <i class="las la-eye-slash password-icon" id="eye-slash"></i>
                <i class="las la-eye password-icon" id="eye" style="display: none;"></i>
              </span>
            </div>
            <div class="form-input-div" style="margin-bottom: 20px;">
              <input type="password" name="password_confirmation" class="form-input-1" id="pass2" placeholder="  تأكيد كلمة المرور الجديدة" data-rules="required|match:password">
              <i class="las la-lock form-icon"></i>
              <span class="password-toggle" onclick="togglePassword2()" style="cursor: pointer;">
                <i class="las la-eye-slash password-icon" id="eye-slash2"></i>
                <i class="las la-eye password-icon" id="eye2" style="display: none;"></i>
              </span>
            </div>
            <button class="submit-btn " type="submit"> إعادة تعيين </button>
          </form>
          <span class="copy-right"> © مؤسسة البيضة الذكية 2023 - جميع الحقوق محفوظة </span>
        </div>
      </div>
      <div class="login-img">
        <img class="img-responsive login-image" src="images/forget-password.png" alt="forget password image">
      </div>
    </div>
        
@endsection
