<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no"/>
    <title>لوحة اداره النظام - نسيت كلمة المرور</title>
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
                    <h1 class="auth-title">نسيت كلمة المرور</h1>
                    <p class="text-muted">أدخل بريدك الإلكتروني لإرسال رمز التحقق</p>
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

                <form action="{{ route('login.forgot.send') }}" method="post">
                    @csrf
                    <!-- Email Field -->
                    <div class="form-group">
                        <input type="email"
                               name="email"
                               class="form-control"
                               required
                               placeholder="البريد الالكتروني"
                               title="يرجى إدخال بريد إلكتروني صحيح">
                        <span class="label-title">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="form-submit">إرسال الرمز</button>
                </form>

                <div class="form-line mt-3">
                    <a href="{{ route('login') }}" class="auth-link">العودة لتسجيل الدخول</a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('dashboard-assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/main.js') }}"></script>
</body>
</html>