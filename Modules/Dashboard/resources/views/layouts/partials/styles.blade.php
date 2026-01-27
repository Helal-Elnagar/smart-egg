<!-- CSS Files -->
<!-- Bootstrap 5.3.3 - Dynamic RTL/LTR -->
@if(app()->getLocale() == 'ar')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet" integrity="sha384-dpuaG1suU0eT09tx5plTaGMLBsfDLzUCCUXOY2j/LSvXYuG6Bqs43ALlhIqAJVRb" crossorigin="anonymous">
@else
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
@endif

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@if(app()->getLocale() == 'ar')
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" rel="stylesheet" />
@else
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endif

<!-- DataTables Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<!-- Flatpickr (Modern Date Picker) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/css/intlTelInput.css">

<!-- Custom Dashboard Styles -->
<link rel="stylesheet" href="{{ asset('dashboard-assets/css/main.css') }}" />

<style>
    :root {
        /* Sync vendor primary with Bootstrap primary */
        --primary-color: var(--bs-primary);
        --bs-primary: #0d6efd;
        --bs-primary-rgb: 13, 110, 253; /* used for focus ring */
        --bs-secondary: #6c757d;
        --bs-success: #198754;
        --bs-info: #0dcaf0;
        --bs-warning: #ffc107;
        --bs-danger: #dc3545;
        --bs-link-color: var(--bs-primary);
        --bs-link-hover-color: #0b5ed7; /* default hover, updated by JS */
        --sidebar-darker: var(--bs-primary); /* used in gradient */
        --sidebar-width: 260px;
        --header-height: 70px;
        --footer-height: 64px;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Cairo', sans-serif;
        background-color: #f8f9fa;
        overflow-x: hidden;
    }

    .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        position: fixed;
        top: 0;
        background: linear-gradient(180deg, var(--sidebar-darker) 0%, var(--bs-primary) 100%);
        z-index: 1050;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .sidebar .nav-link {
        color: #ffffff;
        border: 1px solid transparent;
        border-radius: 10px;
        padding: 0.6rem 0.85rem;
        transition: background-color 0.2s, border-color 0.2s, box-shadow 0.2s, transform 0.2s;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link:focus {
        background-color: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.35);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        color: #ffffff;
    }

    .sidebar .nav-link.active,
    .sidebar .nav-link.active:hover,
    .sidebar .nav-link.active:focus {
        background-color: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.5);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        color: #ffffff;
    }

    /* RTL: Sidebar on right */
    [dir="rtl"] .sidebar {
        right: 0;
        box-shadow: -2px 0 10px rgba(0,0,0,0.1);
    }

    /* LTR: Sidebar on left */
    [dir="ltr"] .sidebar {
        left: 0;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: var(--bs-primary);
        border-radius: 3px;
    }

    .sidebar {
        scrollbar-color: var(--bs-primary) rgba(255, 255, 255, 0.1);
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.5);
    }

    .main-wrapper {
        min-height: 100vh;
        padding-top: var(--header-height);
    }

    /* RTL: Content margin on right */
    [dir="rtl"] .main-wrapper {
        margin-right: var(--sidebar-width);
        margin-left: 0;
    }

    /* LTR: Content margin on left */
    [dir="ltr"] .main-wrapper {
        margin-left: var(--sidebar-width);
        margin-right: 0;
    }

    .main-content {
        min-height: calc(100vh - var(--header-height));
        background-color: #f8f9fa;
        padding-bottom: var(--footer-height);
    }

    .header {
        height: var(--header-height);
        background: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        position: fixed;
        top: 0;
        z-index: 1040;
        width: calc(100vw - var(--sidebar-width));
    }

    /* LTR header offset (sidebar on left) */
    [dir="ltr"] .header {
        left: var(--sidebar-width);
        right: 0;
    }

    /* RTL header offset (sidebar on right) */
    [dir="rtl"] .header {
        right: var(--sidebar-width);
        left: 0;
    }

    /* Breadcrumb Styles */
    .breadcrumb {
        margin-bottom: 0;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "‹";
        font-size: 1.2rem;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .btn {
        border-radius: 8px;
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-primary {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
    }
    .btn-primary:hover, .btn-primary:focus {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
        opacity: 0.9;
    }

    .btn-outline-primary {
        color: var(--bs-primary);
        border-color: var(--bs-primary);
    }
    .btn-outline-primary:hover {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
        color: #fff;
    }

    /* Ensure form submit buttons pick up primary even without explicit classes */
    button[type="submit"].btn,
    input[type="submit"].btn {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
        color: #fff;
    }
    button[type="submit"].btn:hover,
    button[type="submit"].btn:focus,
    input[type="submit"].btn:hover,
    input[type="submit"].btn:focus {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
        opacity: 0.9;
        color: #fff;
    }

    /* Global anchors pick up primary color */
    a { color: var(--bs-link-color); }
    a:hover { color: var(--bs-link-hover-color); }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #dee2e6;
        padding: 0.625rem 0.875rem;
    }

    /* Align intl-tel-input with form controls */
    .iti { width: 100%; }
    .iti--allow-dropdown input, .iti--separate-dial-code input { width: 100%; }
    
    /* Force Left-to-Right layout for phone inputs globally */
    .iti__flag-container,
    [dir="rtl"] .iti__flag-container {
        left: 0 !important;
        right: auto !important;
    }

    .iti__selected-flag,
    [dir="rtl"] .iti__selected-flag {
        border-radius: 8px 0 0 8px !important;
    }

    input[type="tel"],
    .iti--allow-dropdown input[type="tel"],
    .iti--separate-dial-code input[type="tel"],
    [dir="rtl"] input[type="tel"] {
        direction: ltr !important;
        text-align: right !important;
        padding-left: 90px !important;
        padding-right: 12px !important;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.15);
    }

    .table {
        border-radius: 8px;
        overflow: hidden;
    }

    .table thead th {
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0;
        border-bottom: 2px solid #dee2e6;
    }

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }

    .badge {
        padding: 0.5em 0.85em;
        border-radius: 6px;
        font-weight: 500;
    }

    /* DataTables Styling */
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        margin-right: 0.5rem;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        margin: 0 0.5rem;
    }

    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        padding: 1rem;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 6px;
        margin: 0 2px;
    }

    /* RTL: Border on right */
    [dir="rtl"] .stat-card {
        border-right: 4px solid var(--bs-primary);
        border-left: none;
    }

    /* LTR: Border on left */
    [dir="ltr"] .stat-card {
        border-left: 4px solid var(--bs-primary);
        border-right: none;
    }

    [dir="rtl"] .stat-card.success {
        border-right-color: var(--bs-success);
    }

    [dir="ltr"] .stat-card.success {
        border-left-color: var(--bs-success);
    }

    [dir="rtl"] .stat-card.warning {
        border-right-color: var(--bs-warning);
    }

    [dir="ltr"] .stat-card.warning {
        border-left-color: var(--bs-warning);
    }

    [dir="rtl"] .stat-card.danger {
        border-right-color: var(--bs-danger);
    }

    [dir="ltr"] .stat-card.danger {
        border-left-color: var(--bs-danger);
    }

    [dir="rtl"] .stat-card.info {
        border-right-color: var(--bs-info);
    }

    [dir="ltr"] .stat-card.info {
        border-left-color: var(--bs-info);
    }

    /* Sidebar Backdrop */
    .sidebar-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1040;
        animation: fadeIn 0.3s ease;
    }

    /* Responsive Styles */
    @media (max-width: 991.98px) {
        /* RTL: Slide from right */
        [dir="rtl"] .sidebar {
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        /* LTR: Slide from left */
        [dir="ltr"] .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .main-wrapper {
            margin-right: 0;
            margin-left: 0;
        }

        /* On mobile, header spans full width */
        .header {
            left: 0 !important;
            right: 0 !important;
            width: 100vw;
        }

        .header .input-group {
            width: 200px !important;
        }
    }

    @media (max-width: 575.98px) {
        .header .input-group {
            display: none;
        }
    }

    /* Loading Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .main-content {
        animation: fadeIn 0.3s ease;
    }

    /* Welcome Card Gradient Fix */
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }

    .welcome-card h3,
    .welcome-card p,
    .welcome-card i {
        color: #ffffff !important;
    }

    /* Notifications feed */
    .notification-feed .notification-item {
        box-shadow: none;
        transition: background-color 0.15s ease;
    }
    .notification-feed .notification-item:hover {
        background-color: rgba(0,0,0,0.02);
    }
    .notif-avatar {
        width: 36px;
        height: 36px;
        object-fit: cover;
        margin-inline: 12px;
    }
    .notif-dot {
        width: 8px;
        height: 8px;
        display: inline-block;
        margin-top: 8px;
        margin-inline-end: 8px;
    }
    .notification-item.unread {
        background-color: #eef2ff; /* light indigo tint for emphasis */
        border-color: #cfe2ff;
    }
    .notification-item.read {
        background-color: #ffffff;
        border-color: #e9ecef;
    }
    .notif-day {
        padding: 0.25rem 0.5rem;
        font-weight: 600;
    }
    /* Compact mode */
    .notification-feed.compact .notification-item { padding: 0.75rem !important; }
    .notification-feed.compact .notif-avatar { width: 28px; height: 28px; margin-inline: 8px; }
    .notification-feed.compact .mt-3 { margin-top: 0.5rem !important; }
    .notification-feed.compact .mt-2 { margin-top: 0.25rem !important; }

    /* Reply box */
    .reply-box textarea { resize: vertical; }

    /* Focus states for accessibility */
    .notification-feed .btn:focus { box-shadow: 0 0 0 0.2rem rgba(102,126,234,.25); }

    /* Skeleton shimmer */
    .notif-skeleton {
        position: relative;
        overflow: hidden;
        background: #fff;
    }
    .notif-skeleton::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(0,0,0,0.04) 50%, rgba(255,255,255,0) 100%);
        transform: translateX(-100%);
        animation: shimmer 1.2s infinite;
    }
    @keyframes shimmer { to { transform: translateX(100%); } }

    /* Settings Page Tabs */
    .nav-tabs-custom {
        border-bottom: 2px solid #dee2e6;
        flex-wrap: nowrap;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
    }

    .nav-tabs-custom::-webkit-scrollbar {
        height: 4px;
    }

    .nav-tabs-custom::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .nav-tabs-custom::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .nav-tabs-custom::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .nav-tabs-custom .nav-item {
        white-space: nowrap;
    }

    .nav-tabs-custom .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #6c757d;
        padding: 1rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s ease;
        background: transparent;
    }

    .nav-tabs-custom .nav-link:hover {
        color: #0d6efd;
        border-bottom-color: #0d6efd;
        background: rgba(13, 110, 253, 0.05);
    }

    .nav-tabs-custom .nav-link.active {
        color: #0d6efd;
        border-bottom-color: #0d6efd;
        background: rgba(13, 110, 253, 0.05);
    }

    .nav-tabs-custom .nav-link i {
        font-size: 1.1rem;
    }

    .tab-content {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .tab-pane {
        min-height: 400px;
    }

    @media (max-width: 768px) {
        .nav-tabs-custom .nav-link {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }

        .nav-tabs-custom .nav-link i {
            font-size: 1rem;
        }
    }
</style>

@stack('styles')
