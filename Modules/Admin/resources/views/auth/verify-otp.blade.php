<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no"/>
    <title>لوحة اداره النظام - التحقق من الرمز</title>
    <link rel="shortcut icon" type="img/png" href="{{ asset('dashboard-assets/images/logo.png') }}" />

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/bootstrap.rtl.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/fontawesome.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/main.css') }}" />
</head>

<body>
    <div class="auth-page">
        <div class="auth-content">
            <div class="auth-card">
                <div class="logo-cont">
                    <a href="{{ route('dashboard.index') }}" class="logo">
                        <img src="{{ get_image_setting('logo') ?? asset('dashboard-assets/images/logo.png') }}" />
                    </a>
                </div>
                <div class="auth-head">
                    <h1 class="auth-title">التحقق من الرمز</h1>
                    <p class="text-muted">أدخل البريد الإلكتروني والرمز الذي تم إرساله</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert" style="margin-bottom: 1rem;">
                        <ul style="margin:0; padding-left: 1rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.verify.perform') }}" method="post">
                    @csrf
                    <!-- Email Field -->
                    <div class="form-group">
                        <input type="email"
                               name="email"
                               class="form-control"
                               required
                               value="{{ old('email', $email ?? '') }}"
                               placeholder="البريد الالكتروني">
                        <span class="label-title">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                    </div>

                    <!-- OTP Field -->
                    <div class="form-group">
                        <input type="text"
                               name="otp"
                               class="form-control"
                               required
                               minlength="6"
                               maxlength="6"
                               placeholder="رمز التحقق (6 أرقام)"
                               title="أدخل رمز التحقق المكون من 6 أرقام">
                        <span class="label-title">
                            <i class="fa-solid fa-key"></i>
                        </span>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="form-submit">تحقق</button>
                </form>

                <!-- Resend OTP Section with 2-minute countdown -->
                <div class="form-line mt-3" style="display:flex; align-items:center; gap:10px;">
                    <form id="resendOtpForm" action="{{ route('login.forgot.send') }}" method="post" style="display:inline;">
                        @csrf
                        <input type="hidden" name="email" value="{{ old('email', $email ?? '') }}">
                        <button type="submit" id="resendBtn" class="auth-link btn btn-link p-0" disabled>
                            إعادة الإرسال
                        </button>
                    </form>
                    <span id="countdownText" class="text-muted" style="font-size:0.9rem;"></span>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('dashboard-assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/main.js') }}"></script>

    <script>
        // Resend countdown logic
        (function() {
            var remaining = {{ isset($resendWaitSeconds) ? (int) $resendWaitSeconds : 120 }};
            var btn = document.getElementById('resendBtn');
            var text = document.getElementById('countdownText');

            function formatTime(sec) {
                var m = Math.floor(sec / 60);
                var s = sec % 60;
                return (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
            }

            function update() {
                if (remaining > 0) {
                    btn.setAttribute('disabled', 'disabled');
                    text.textContent = 'يمكنك إعادة الإرسال بعد: ' + formatTime(remaining);
                    remaining--;
                } else {
                    btn.removeAttribute('disabled');
                    text.textContent = 'يمكنك الآن إعادة إرسال الرمز';
                    clearInterval(timer);
                }
            }

            update();
            var timer = setInterval(update, 1000);

            var form = document.getElementById('resendOtpForm');
            form.addEventListener('submit', function() {
                btn.setAttribute('disabled', 'disabled');
            });
        })();
    </script>
</body>
</html>