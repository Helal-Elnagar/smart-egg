<!DOCTYPE html>
<html dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no"/>
    <title>{{ setting('site_name', 'لوحة اداره النظام') }} - {{ __('Reset Link Sent') }}</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ get_image_setting('favicon', asset('dashboard-assets/images/tasawk-logo-light.svg')) }}" />

    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/bootstrap.rtl.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/fontawesome.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/main.css') }}" />
</head>
<body>
    <div class="auth-page">
        <div class="auth-content">
            <div class="auth-card text-center">
                <div class="logo-cont">
                    <a href="{{ route('dashboard.index') }}" class="logo">
                        <img src="{{ get_image_setting('logo', asset('dashboard-assets/images/tasawk-logo-light.svg')) }}" alt="Logo" />
                    </a>
                </div>
                <div class="auth-head">
                    <h1 class="auth-title">{{ __('Reset Link Sent') }}</h1>
                    <p class="text-muted">{{ __('Please check your email for the password reset link') }}</p>
                </div>

                <div class="mt-3">
                    <a href="{{ route('login') }}" class="auth-link">{{ __('Back to Login') }}</a>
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
