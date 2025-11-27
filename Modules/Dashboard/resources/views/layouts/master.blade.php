<!DOCTYPE html>
<html dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('Dashboard')) - {{ setting('site_name', 'Dashboard') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ get_image_setting('favicon', asset('dashboard-assets/images/tasawk-logo-light.svg')) }}" />

    @include('dashboard::layouts.partials.styles')

    @stack('styles')
</head>

<body>
    @include('dashboard::layouts.partials.sidebar')

    <div class="main-wrapper">
        @include('dashboard::layouts.partials.header')

        <!-- Main Content -->
        <main class="main-content">
            <div class="container-fluid py-4">
                <!-- Breadcrumb & Tools -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">


                    <!-- Page Tools -->
                    <div class="d-flex gap-2 align-items-center">
                        @yield('page-tools')
                    </div>
                </div>

                <!-- Page Content -->
                @yield('content')
            </div>
        </main>

        @include('dashboard::layouts.partials.footer')
    </div>


    @include('dashboard::layouts.partials.scripts')

    @stack('scripts')
</body>
</html>
