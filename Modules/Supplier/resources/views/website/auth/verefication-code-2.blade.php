@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / كود التفعيل')
@section('header')
    <header>
      <div class="top-header">
        <div class="container">
          <div class="nav-header">
            <div class="back-bar">
              <a href="{{ route('supplier.auth.register.step2') }}" class="back-link-2">
                <i class="las la-arrow-right"></i>
              </a>
              <div class="img-logo">
                <a href="#">
                  <img src="images/fav.png" class="img-responsive" />
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>
@endsection
@section('content')
    <div class="register-section">
      <div class="container">
        <div class="register-section-content">
          <h2 class="form-title"> ادخل كود التفعيل </h2>
          <p class="form-p"> قم بإدخال كود التفعيل المرسل على رقم جوالك لتتمكن من إتمام عملية التسجيل </p>
          <form action="{{ route('supplier.auth.verification.submit') }}" method="post" id="otpForm">
            @csrf
            <div class="verification-code-list">
              <input type="text" name="codes[]" class="inputs verification-no" placeholder="0" maxlength="1">
              <input type="text" name="codes[]" class="inputs verification-no" placeholder="0" maxlength="1">
              <input type="text" name="codes[]" class="inputs verification-no" placeholder="0" maxlength="1">
              <input type="text" name="codes[]" class="inputs verification-no" placeholder="0" maxlength="1">
              <input type="text" name="codes[]" class="inputs verification-no" placeholder="0" maxlength="1">
            </div>
            @error('codes')
              <div class="error-text" style="color:#e3342f; margin-top:8px;">{{ $message }}</div>
            @enderror
            <div id="codesError" class="error-text" style="display:none; color:#e3342f; margin-top:8px;"></div>
            <button type="submit" class="submit-btn "> تأكيد </button>
          </form>
          <span id="timer" class="timer"></span>
        </div>
      </div>
      <span class="copy-right"> © مؤسسة البيضة الذكية 2023 - جميع الحقوق محفوظة </span>
    </div>
@push('scripts')
<script>
  let timerOn = true;
  function timer(remaining) {
    var m = Math.floor(remaining / 60);
    var s = remaining % 60;
    m = m < 10 ? '0' + m : m;
    s = s < 10 ? '0' + s : s;
    var t = document.getElementById('timer');
    if (t) { t.innerHTML = m + ':' + s; }
    remaining -= 1;
    if (remaining >= 0 && timerOn) {
      setTimeout(function() { timer(remaining); }, 1000);
      return;
    }
    if (!timerOn) { return; }
    alert('Timeout for verification code');
  }
  timer(60);

  (function(){
    const form = document.getElementById('otpForm');
    if (!form) return;
    const inputs = form.querySelectorAll('input[name="codes[]"]');
    const err = document.getElementById('codesError');
    form.addEventListener('submit', function(ev){
      const code = Array.from(inputs).map(i => (i.value || '').trim()).join('');
      const valid = /^[0-9]{5}$/.test(code);
      if (!valid) {
        ev.preventDefault();
        if (err) {
          err.textContent = 'يرجى إدخال كود تفعيل صحيح مكون من 5 أرقام';
          err.style.display = 'block';
        }
      } else if (err) {
        err.style.display = 'none';
      }
    });
  })();
</script>
@endpush
@endsection
