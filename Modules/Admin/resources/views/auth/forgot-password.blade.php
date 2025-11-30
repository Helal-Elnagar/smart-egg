<!DOCTYPE html>
<html dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no"/>
    <title>{{ setting('site_name', 'لوحة اداره النظام') }} - {{ __('Forgot Password') }}</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ get_image_setting('favicon', asset('dashboard-assets/images/tasawk-logo-light.svg')) }}" />

    <!-- CSS Files -->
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
                    <h1 class="auth-title">{{ __('Forgot Password') }}</h1>
                    <p class="text-muted">{{ __('Enter your email to receive the reset link') }}</p>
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
                               placeholder="{{ __('Email') }}"
                               title="{{ __('Email') }}">
                        <span class="label-title">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="form-submit">{{ __('Send Link') }}</button>
                </form>

                <div class="form-line mt-3">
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
