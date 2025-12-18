<!-- Modern Header -->
<header class="header d-flex align-items-center justify-content-between px-5 py-2">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <!-- Mobile Menu Toggle -->
        <button class="btn btn-link text-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="bi bi-list fs-4"></i>
        </button>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="d-none d-md-block">
            <ol class="breadcrumb  p-2 mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard.index') }}" class="text-decoration-none">
                        <i class="bi bi-house-door me-1"></i>
                        @lang('Home')
                    </a>
                </li>
                @yield('breadcrumb')
            </ol>
        </nav>
    </div>

    <div class="d-flex align-items-center gap-3">
        <!-- Notifications Dropdown -->
        @if(Route::has('dashboard.notifications'))
            <a href="{{ route('dashboard.notifications') }}" class="btn btn-link text-dark position-relative">
                <i class="bi bi-bell fs-5"></i>
                @php
                    $unreadCount = auth()->user() ? auth()->user()->unreadNotifications()->count() : 0;
                @endphp
                @if($unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                @endif
            </a>
        @endif

        <!-- Language Switcher -->
        <div class="dropdown">
            <button class="btn btn-link text-dark d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-translate fs-5"></i>
                <span class="d-none d-md-inline">{{ app()->getLocale() == 'ar' ? 'العربية' : 'English' }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li>
                    <a class="dropdown-item {{ app()->getLocale() == 'ar' ? 'active' : '' }}" href="{{ url()->current() }}?locale=ar">
                        <i class="bi bi-check2 me-2 {{ app()->getLocale() == 'ar' ? '' : 'invisible' }}"></i>
                        العربية
                    </a>
                </li>
                <li>
                    <a class="dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ url()->current() }}?locale=en">
                        <i class="bi bi-check2 me-2 {{ app()->getLocale() == 'en' ? '' : 'invisible' }}"></i>
                        English
                    </a>
                </li>
            </ul>
        </div>

        <!-- User Profile Dropdown -->
        <div class="dropdown">
            <button class="btn btn-link text-dark d-flex align-items-center gap-2 text-decoration-none" type="button" data-bs-toggle="dropdown">
                <div class="text-end d-none d-md-block">
                    <div class="fw-bold small">{{ auth()->user()->name ?? __('Admin') }}</div>
                    <div class="text-muted small">@lang('System Admin')</div>
                </div>
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="bi bi-person-fill"></i>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li>
                    <a class="dropdown-item" href="{{ route('dashboard.profile') }}">
                        <i class="bi bi-person me-2"></i> @lang('Profile')
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('dashboard.settings') }}">
                        <i class="bi bi-gear me-2"></i> @lang('Settings')
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('login.destroy', 1) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-left me-2"></i> @lang('Logout')
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
