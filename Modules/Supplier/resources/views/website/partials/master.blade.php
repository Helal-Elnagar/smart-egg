<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','البيضة الذكية')</title>
    <link rel="icon" href="{{ asset('supplier/images/fav.png') }}" type="image/png" />
    <link rel="stylesheet" href="{{ asset('supplier/css/line-awesome.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('supplier/css/bootstrap.css') }}" />
    @if(app()->getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('supplier/css/bootstrap-rtl.min.css') }}" />
    @endif
    <link rel="stylesheet" href="{{ asset('supplier/css/fonts.css') }}" />
    <link rel="stylesheet" href="{{ asset('supplier/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('supplier/css/style.css') }}" />
    @stack('styles')
  </head>
  <body class="@yield('body_class')">
    <div class="preloader">
      <div class="progress">
        <div class="progress-bar"></div>
      </div>
    </div>

    @yield('header')

    @yield('content')

    <script>
      function togglePassword() {
        var x = document.getElementById('pass');
        var eyeSlash = document.getElementById('eye-slash');
        var eye = document.getElementById('eye');
        if (!x) { return; }
        if (x.type === 'password') {
          x.type = 'text';
          if (eyeSlash) { eyeSlash.style.display = 'none'; }
          if (eye) { eye.style.display = 'block'; }
        } else {
          x.type = 'password';
          if (eyeSlash) { eyeSlash.style.display = 'block'; }
          if (eye) { eye.style.display = 'none'; }
        }
      }

      function togglePassword2() {
        var x = document.getElementById('pass2') || document.getElementById('pass-2');
        var eyeSlash = document.getElementById('eye-slash2') || document.getElementById('eye-slash-2');
        var eye = document.getElementById('eye2') || document.getElementById('eye-2');
        if (!x) { return; }
        if (x.type === 'password') {
          x.type = 'text';
          if (eyeSlash) { eyeSlash.style.display = 'none'; }
          if (eye) { eye.style.display = 'block'; }
        } else {
          x.type = 'password';
          if (eyeSlash) { eyeSlash.style.display = 'block'; }
          if (eye) { eye.style.display = 'none'; }
        }
      }

      function togglePassword4() {
        var x = document.getElementById('pass4');
        var eyeSlash = document.getElementById('eye-slash4');
        var eye = document.getElementById('eye4');
        if (!x) { return; }
        if (x.type === 'password') {
          x.type = 'text';
          if (eyeSlash) { eyeSlash.style.display = 'none'; }
          if (eye) { eye.style.display = 'block'; }
        } else {
          x.type = 'password';
          if (eyeSlash) { eyeSlash.style.display = 'block'; }
          if (eye) { eye.style.display = 'none'; }
        }
      }

      document.addEventListener('click', function (e) {
        var t = e.target;
        if (t && t.classList && t.classList.contains('password-icon')) {
          var wrapper = t.closest('.form-input-div');
          var input = wrapper ? (wrapper.querySelector('input[type="password"]') || wrapper.querySelector('input[type="text"]')) : null;
          if (!input) { return; }
          input.type = input.type === 'password' ? 'text' : 'password';
          var icons = wrapper.querySelectorAll('.password-icon');
          icons.forEach(function (icon) {
            var isEye = icon.classList.contains('la-eye');
            var isSlash = icon.classList.contains('la-eye-slash');
            if (input.type === 'password') {
              if (isEye) { icon.style.display = 'none'; }
              if (isSlash) { icon.style.display = 'block'; }
            } else {
              if (isEye) { icon.style.display = 'block'; }
              if (isSlash) { icon.style.display = 'none'; }
            }
          });
          e.preventDefault();
        }
      });
    </script>
    <script src="{{ asset('supplier/js/jquery-2.1.1.js') }}"></script>
    <script src="{{ asset('supplier/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('supplier/js/wow.min.js') }}"></script>
    <script src="{{ asset('supplier/js/script.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/form-vali.js') }}"></script>
    @stack('scripts')
  </body>
</html>
