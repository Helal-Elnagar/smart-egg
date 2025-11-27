<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar','ar_SA']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>@yield('title', setting('site_name', config('app.name')))</title>

    <meta name="description" content="@yield('meta_description', '')">
    <meta name="keywords" content="@yield('meta_keywords', '')">
    <meta name="author" content="@yield('meta_author', '')">

    <link rel="icon" href="{{ get_image_setting('favicon', 'dashboard-assets/images/tasawk-logo-light.svg') }}" type="image/webp" />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('landing-assets/style/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('landing-assets/style/all.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" integrity="sha512-1cK78a1o+ht2JcaW6g8OXYwqpev9+6GqOkz9xmBN9iUUhIndKtxwILGWYOSibOKjLsEdjyjZvYDq/cZwNeak0w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('landing-assets/style/bootstrap.rtl.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('landing-assets/style/main.css') }}" />

    @php
        $landingSettings = \Modules\Landing\App\Models\LandingSetting::getAllSettings();
    @endphp

    <style>
        :root {
            --primary-color: {{ $landingSettings['primary_color'] ?? '#6366f1' }};
            --secondary-color: {{ $landingSettings['secondary_color'] ?? '#8b5cf6' }};
            --accent-color: {{ $landingSettings['accent_color'] ?? '#ec4899' }};
            --text-color: {{ $landingSettings['text_color'] ?? '#1f2937' }};
            --background-color: {{ $landingSettings['background_color'] ?? '#ffffff' }};
        }
    </style>

    @yield('head')
</head>
<body class="{{ request()->routeIs('landing.home') ? '' : 'pages-body' }}">

@include('landing::partials.header')

<main>
@yield('content')
</main>

@include('landing::partials.footer')

<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
    <div id="globalToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script src="{{ asset('landing-assets/js/jquery-3.7.0.min.js') }}"></script>
<script src="{{ asset('landing-assets/js/swiper-bundle.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js" integrity="sha512-9p/L4acAjbjIaaGXmZf0Q2bV42HetlCLbv8EP0z3rLbQED2TAFUlDvAezy7kumYqg5T8jHtDdlm1fgIsr5QzKg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('landing-assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js" integrity="sha512-A7AYk1fGKX6S2SsHywmPkrnzTZHrgiVT7GcQkLGDe2ev0aWb8zejytzS8wjo7PGEXKqJOrjQ4oORtnimIRZBtw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('landing-assets/js/main.js') }}"></script>
@yield('scripts')
</body>
</html>
