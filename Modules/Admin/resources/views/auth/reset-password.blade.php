<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no"/>
    <title>لوحة اداره النظام - إعادة تعيين كلمة المرور</title>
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
                    <h1 class="auth-title">إعادة تعيين كلمة المرور</h1>
                    <p class="text-muted">أدخل كلمة المرور الجديدة</p>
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

                <form action="{{ route('login.reset.perform') }}" method="post">
                    @csrf
                    @if (!empty($email))
                        <div class="alert alert-info" role="alert" style="margin-bottom: 1rem;">
                            البريد الإلكتروني: <strong>{{ $email }}</strong> تم التحقق منه
                        </div>
                    @endif

                    <!-- Password Field -->
                    <div class="form-group">
                        <button type="button" class="showPass" onclick="togglePass(this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required
                               placeholder="كلمة المرور الجديدة"
                               style="text-transform: none;">
                        <span class="label-title">
                            <i class="fa-solid fa-beat-fade fa-lock"></i>
                        </span>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="form-group">
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               required
                               placeholder="تأكيد كلمة المرور"
                               style="text-transform: none;">
                        <span class="label-title">
                            <i class="fa-solid fa-beat-fade fa-lock"></i>
                        </span>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="form-submit">تحديث كلمة المرور</button>
                </form>

                <div class="form-line mt-3">
                    <a href="{{ route('login.verify', ['email' => $email]) }}" class="auth-link">العودة لصفحة التحقق</a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('dashboard-assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/main.js') }}"></script>

    <script>
        // Toggle password visibility
        function togglePass(button) {
            const input = button.nextElementSibling;
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // No countdown on reset page; handled on verify page
    </script>
</body>
</html>