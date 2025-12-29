@extends('dashboard::layouts.master')

@section('title', __('Settings'))

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('Settings') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Tab Navigation -->
    <div class="card mb-3">
        <div class="card-body p-0">
            <ul class="nav nav-tabs nav-tabs-custom" id="settingsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
                        <i class="bi bi-gear me-2"></i>
                        @lang('General Settings')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab">
                        <i class="bi bi-telephone me-2"></i>
                        @lang('Contact Information')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="media-tab" data-bs-toggle="tab" data-bs-target="#media" type="button" role="tab">
                        <i class="bi bi-image me-2"></i>
                        @lang('Logos & Images')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="social-tab" data-bs-toggle="tab" data-bs-target="#social" type="button" role="tab">
                        <i class="bi bi-share me-2"></i>
                        @lang('Social Media')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="apps-tab" data-bs-toggle="tab" data-bs-target="#apps" type="button" role="tab">
                        <i class="bi bi-phone me-2"></i>
                        @lang('Apps')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo" type="button" role="tab">
                        <i class="bi bi-search me-2"></i>
                        @lang('SEO')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="business-tab" data-bs-toggle="tab" data-bs-target="#business" type="button" role="tab">
                        <i class="bi bi-building me-2"></i>
                        @lang('Company Information')
                    </button>
                </li>
                {{-- @if(config('firebase.show_settings_in_dashboard')) --}}
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="firebase-tab" data-bs-toggle="tab" data-bs-target="#firebase" type="button" role="tab">
                        <i class="bi bi-bell me-2"></i>
                        Firebase
                    </button>
                </li>
                {{-- @endif --}}
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button" role="tab">
                        <i class="bi bi-sliders me-2"></i>
                        @lang('System Settings')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="fees-tab" data-bs-toggle="tab" data-bs-target="#fees" type="button" role="tab">
                        <i class="bi bi-cash-stack me-2"></i>
                        @lang('Fees & Auctions')
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <form action="{{ route('dashboard.settingsUpdate') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Tab Content -->
        <div class="tab-content" id="settingsTabContent">
            <!-- General Settings Tab -->
            <div class="tab-pane fade show active" id="general" role="tabpanel">
                <!-- General Settings -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-gear me-2"></i>
                    @lang('General Settings')
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="theme_primary_color" class="form-label">@lang('Theme Primary Color')</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" id="theme_primary_color" name="theme_primary_color" class="form-control form-control-color theme-color-picker" value="{{ $settingsData['theme_primary_color'] ?? '#667eea' }}" title="@lang('Choose Color')" style="width: 48px; height: 36px; padding: 0;" />
                            <input type="text" class="form-control" id="theme_primary_color_text" value="{{ $settingsData['theme_primary_color'] ?? '#667eea' }}" placeholder="#667eea" />
                        </div>
                        <small class="text-muted">@lang('Affects primary color in interface and sidebar')</small>
                    </div>
                    <!-- Site Name -->
                    <div class="col-md-6">
                        <label for="site_name" class="form-label">@lang('Site Name')</label>
                        <input type="text" class="form-control" id="site_name" name="site_name" placeholder="@lang('Site Name')" value="{{ $settingsData['site_name'] ?? '' }}">
                    </div>

                    <!-- Site Name (English) -->
                    <div class="col-md-6">
                        <label for="site_name_en" class="form-label">@lang('Site Name (English)')</label>
                        <input type="text" class="form-control" id="site_name_en" name="site_name_en" placeholder="@lang('Site Name')" value="{{ $settingsData['site_name_en'] ?? '' }}">
                    </div>

                    <!-- Site Description -->
                    <div class="col-12">
                        <label for="site_description" class="form-label">@lang('Site Description')</label>
                        <textarea class="form-control" id="site_description" name="site_description" rows="3" placeholder="@lang('Brief description of the site')">{{ $settingsData['site_description'] ?? '' }}</textarea>
                    </div>

                    <!-- Site Keywords -->
                    <div class="col-12">
                        <label for="site_keywords" class="form-label">@lang('Keywords')</label>
                        <input type="text" class="form-control" id="site_keywords" name="site_keywords" placeholder="@lang('word1, word2, word3')" value="{{ $settingsData['site_keywords'] ?? '' }}">
                        <small class="text-muted">@lang('Separate keywords with comma')</small>
                    </div>
                </div>
            </div>
        </div>
            </div>
            <!-- End General Settings Tab -->

            <!-- Contact Information Tab -->
            <div class="tab-pane fade" id="contact" role="tabpanel">
        <!-- Contact Information -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-telephone me-2"></i>
                    @lang('Contact Information')
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label">@lang('Phone')</label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="+966 50 000 0000" value="{{ $settingsData['phone'] ?? '' }}">
                    </div>

                    <!-- WhatsApp -->
                    <div class="col-md-6">
                        <label for="whatsapp" class="form-label">@lang('WhatsApp')</label>
                        <input type="text" class="form-control" id="whatsapp" name="whatsapp" placeholder="+966 50 000 0000" value="{{ $settingsData['whatsapp'] ?? '' }}">
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label for="email" class="form-label">@lang('Email')</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="info@example.com" value="{{ $settingsData['email'] ?? '' }}">
                    </div>

                    <!-- Support Email -->
                    <div class="col-md-6">
                        <label for="support_email" class="form-label">@lang('Support Email')</label>
                        <input type="email" class="form-control" id="support_email" name="support_email" placeholder="support@example.com" value="{{ $settingsData['support_email'] ?? '' }}">
                    </div>

                    <!-- Address -->
                    <div class="col-12">
                        <label for="address" class="form-label">@lang('Address')</label>
                        <input type="text" class="form-control" id="address" name="address" placeholder="@lang('City, District, Street')" value="{{ $settingsData['address'] ?? '' }}">
                    </div>

                    <!-- Location (Google Maps Link) -->
                    <div class="col-12">
                        <label for="location" class="form-label">@lang('Location (Google Maps Link)')</label>
                        <input type="url" class="form-control" id="location" name="location" placeholder="https://maps.google.com/..." value="{{ $settingsData['location'] ?? '' }}">
                        <small class="text-muted">@lang('Paste Google Maps link')</small>
                    </div>
                </div>
            </div>
        </div>
            </div>
            <!-- End Contact Information Tab -->

            <!-- Media Tab -->
            <div class="tab-pane fade" id="media" role="tabpanel">
        <!-- Logos & Images -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-image me-2"></i>
                    @lang('Logos & Images')
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Logo -->
                    <div class="col-md-6">
                        <label for="logo" class="form-label">@lang('Site Logo')</label>
                        <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                        <small class="text-muted">@lang('Recommended Size: 200x60 px')</small>
                        <div class="mt-2" id="logo_preview">
                            <!-- Preview will be shown here -->
                        </div>
                    </div>

                    <!-- Favicon -->
                    <div class="col-md-6">
                        <label for="favicon" class="form-label">@lang('Favicon')</label>
                        <input type="file" class="form-control" id="favicon" name="favicon" accept="image/*">
                        <small class="text-muted">@lang('Recommended Size: 32x32 px')</small>
                        <div class="mt-2" id="favicon_preview">
                            <!-- Preview will be shown here -->
                        </div>
                    </div>

                    <!-- Footer Logo -->
                    <div class="col-md-6">
                        <label for="footer_logo" class="form-label">@lang('Footer Logo')</label>
                        <input type="file" class="form-control" id="footer_logo" name="footer_logo" accept="image/*">
                        <small class="text-muted">@lang('Recommended Size: 200x60 px')</small>
                    </div>

                    <!-- Login Page Background -->
                    <div class="col-md-6">
                        <label for="login_background" class="form-label">@lang('Login Page Background')</label>
                        <input type="file" class="form-control" id="login_background" name="login_background" accept="image/*">
                        <small class="text-muted">@lang('Recommended Size: 1920x1080 px')</small>
                    </div>
                </div>
            </div>
        </div>
            </div>
            <!-- End Media Tab -->

            <!-- Social Media Tab -->
            <div class="tab-pane fade" id="social" role="tabpanel">
        <!-- Social Media Links -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-share me-2"></i>
                    @lang('Social Media Links')
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Facebook -->
                    <div class="col-md-6">
                        <label for="facebook" class="form-label">
                            <i class="bi bi-facebook text-primary me-1"></i>
                            @lang('Facebook')
                        </label>
                        <input type="url" class="form-control" id="facebook" name="facebook" placeholder="https://facebook.com/..." value="{{ $settingsData['facebook'] ?? '' }}">
                    </div>

                    <!-- Twitter (X) -->
                    <div class="col-md-6">
                        <label for="twitter" class="form-label">
                            <i class="bi bi-twitter-x me-1"></i>
                            @lang('Twitter (X)')
                        </label>
                        <input type="url" class="form-control" id="twitter" name="twitter" placeholder="https://twitter.com/..." value="{{ $settingsData['twitter'] ?? '' }}">
                    </div>

                    <!-- Instagram -->
                    <div class="col-md-6">
                        <label for="instagram" class="form-label">
                            <i class="bi bi-instagram text-danger me-1"></i>
                            @lang('Instagram')
                        </label>
                        <input type="url" class="form-control" id="instagram" name="instagram" placeholder="https://instagram.com/..." value="{{ $settingsData['instagram'] ?? '' }}">
                    </div>

                    <!-- LinkedIn -->
                    <div class="col-md-6">
                        <label for="linkedin" class="form-label">
                            <i class="bi bi-linkedin text-primary me-1"></i>
                            @lang('LinkedIn')
                        </label>
                        <input type="url" class="form-control" id="linkedin" name="linkedin" placeholder="https://linkedin.com/..." value="{{ $settingsData['linkedin'] ?? '' }}">
                    </div>

                    <!-- YouTube -->
                    <div class="col-md-6">
                        <label for="youtube" class="form-label">
                            <i class="bi bi-youtube text-danger me-1"></i>
                            @lang('YouTube')
                        </label>
                        <input type="url" class="form-control" id="youtube" name="youtube" placeholder="https://youtube.com/..." value="{{ $settingsData['youtube'] ?? '' }}">
                    </div>

                    <!-- TikTok -->
                    <div class="col-md-6">
                        <label for="tiktok" class="form-label">
                            <i class="bi bi-tiktok me-1"></i>
                            @lang('TikTok')
                        </label>
                        <input type="url" class="form-control" id="tiktok" name="tiktok" placeholder="https://tiktok.com/..." value="{{ $settingsData['tiktok'] ?? '' }}">
                    </div>

                    <!-- Snapchat -->
                    <div class="col-md-6">
                        <label for="snapchat" class="form-label">
                            <i class="bi bi-snapchat text-warning me-1"></i>
                            @lang('Snapchat')
                        </label>
                        <input type="url" class="form-control" id="snapchat" name="snapchat" placeholder="https://snapchat.com/..." value="{{ $settingsData['snapchat'] ?? '' }}">
                    </div>

                    <!-- Telegram -->
                    <div class="col-md-6">
                        <label for="telegram" class="form-label">
                            <i class="bi bi-telegram text-info me-1"></i>
                            @lang('Telegram')
                        </label>
                        <input type="url" class="form-control" id="telegram" name="telegram" placeholder="https://t.me/..." value="{{ $settingsData['telegram'] ?? '' }}">
                    </div>
                </div>
            </div>
        </div>
            </div>
            <!-- End Social Media Tab -->

            <!-- Apps Tab -->
            <div class="tab-pane fade" id="apps" role="tabpanel">
        <!-- Mobile Apps -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-phone me-2"></i>
                    @lang('App Links')
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- App Store -->
                    <div class="col-md-6">
                        <label for="app_store" class="form-label">
                            <i class="bi bi-apple me-1"></i>
                            @lang('App Store Link')
                        </label>
                        <input type="url" class="form-control" id="app_store" name="app_store" placeholder="https://apps.apple.com/..." value="{{ $settingsData['app_store'] ?? '' }}">
                        <small class="text-muted">@lang('App on App Store')</small>
                    </div>

                    <!-- Google Play -->
                    <div class="col-md-6">
                        <label for="google_play" class="form-label">
                            <i class="bi bi-google-play me-1"></i>
                            @lang('Google Play Link')
                        </label>
                        <input type="url" class="form-control" id="google_play" name="google_play" placeholder="https://play.google.com/..." value="{{ $settingsData['google_play'] ?? '' }}">
                        <small class="text-muted">@lang('App on Google Play')</small>
                    </div>

                    <!-- Huawei AppGallery -->
                    <div class="col-md-6">
                        <label for="huawei_appgallery" class="form-label">
                            <i class="bi bi-phone me-1"></i>
                            @lang('Huawei AppGallery Link')
                        </label>
                        <input type="url" class="form-control" id="huawei_appgallery" name="huawei_appgallery" placeholder="https://appgallery.huawei.com/..." value="{{ $settingsData['huawei_appgallery'] ?? '' }}">
                        <small class="text-muted">@lang('App on Huawei AppGallery')</small>
                    </div>
                </div>
            </div>
        </div>
            </div>
            <!-- End Apps Tab -->

            <!-- SEO Tab -->
            <div class="tab-pane fade" id="seo" role="tabpanel">
        <!-- SEO Settings -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-search me-2"></i>
                    @lang('SEO Settings')
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Google Analytics -->
                    <div class="col-md-6">
                        <label for="google_analytics" class="form-label">@lang('Google Analytics ID')</label>
                        <input type="text" class="form-control" id="google_analytics" name="google_analytics" placeholder="G-XXXXXXXXXX" value="{{ $settingsData['google_analytics'] ?? '' }}">
                        <small class="text-muted">@lang('Google Analytics ID')</small>
                    </div>

                    <!-- Google Tag Manager -->
                    <div class="col-md-6">
                        <label for="google_tag_manager" class="form-label">@lang('Google Tag Manager ID')</label>
                        <input type="text" class="form-control" id="google_tag_manager" name="google_tag_manager" placeholder="GTM-XXXXXXX" value="{{ $settingsData['google_tag_manager'] ?? '' }}">
                        <small class="text-muted">@lang('Google Tag Manager ID')</small>
                    </div>

                    <!-- Facebook Pixel -->
                    <div class="col-md-6">
                        <label for="facebook_pixel" class="form-label">@lang('Facebook Pixel ID')</label>
                        <input type="text" class="form-control" id="facebook_pixel" name="facebook_pixel" placeholder="000000000000000" value="{{ $settingsData['facebook_pixel'] ?? '' }}">
                        <small class="text-muted">@lang('Facebook Pixel ID')</small>
                    </div>

                    <!-- Google Search Console -->
                    <div class="col-md-6">
                        <label for="google_search_console" class="form-label">@lang('Google Search Console Verification')</label>
                        <input type="text" class="form-control" id="google_search_console" name="google_search_console" placeholder="verification code" value="{{ $settingsData['google_search_console'] ?? '' }}">
                        <small class="text-muted">@lang('Google Search Console Verification')</small>
                    </div>
                </div>
            </div>
        </div>
            </div>
            <!-- End SEO Tab -->

            <!-- Business Tab -->
            <div class="tab-pane fade" id="business" role="tabpanel">
        <!-- Business Settings -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-building me-2"></i>
                    @lang('Company Information')
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Company Name -->
                    <div class="col-md-6">
                        <label for="company_name" class="form-label">@lang('Company Name')</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" placeholder="@lang('Company Name')" value="{{ $settingsData['company_name'] ?? '' }}">
                    </div>

                    <!-- Tax Number -->
                    <div class="col-md-6">
                        <label for="tax_number" class="form-label">@lang('Tax Number')</label>
                        <input type="text" class="form-control" id="tax_number" name="tax_number" placeholder="000000000000000" value="{{ $settingsData['tax_number'] ?? '' }}">
                    </div>

                    <!-- Commercial Registration -->
                    <div class="col-md-6">
                        <label for="commercial_registration" class="form-label">@lang('Commercial Registration Number')</label>
                        <input type="text" class="form-control" id="commercial_registration" name="commercial_registration" placeholder="0000000000" value="{{ $settingsData['commercial_registration'] ?? '' }}">
                    </div>

                    <!-- Working Hours -->
                    <div class="col-md-6">
                        <label for="working_hours" class="form-label">@lang('Working Hours')</label>
                        <input type="text" class="form-control" id="working_hours" name="working_hours" placeholder="@lang('9 AM to 5 PM')" value="{{ $settingsData['working_hours'] ?? '' }}">
                    </div>
                </div>
            </div>
        </div>
            </div>
            <!-- End Business Tab -->

            <!-- Fees & Auctions Tab -->
            <div class="tab-pane fade" id="fees" role="tabpanel">
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="bi bi-cash-stack me-2"></i>
                            @lang('Fees & Auction Settings')
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Auction Timings -->
                        <h6 class="fw-bold mb-3 text-primary">@lang('Auction Timings')</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="auction_offer_timeout_hours" class="form-label">@lang('Auction Offer Timeout (Minutes)')</label>
                                <input type="number" min="1" class="form-control" id="auction_offer_timeout_hours" name="auction_offer_timeout_hours" value="{{ $settingsData['auction_offer_timeout_hours'] ?? 24 }}">
                            </div>
                            <div class="col-md-6">
                                <label for="auction_acceptance_timeout_hours" class="form-label">@lang('Offer Acceptance Timeout (Minutes)')</label>
                                <input type="number" min="1" class="form-control" id="auction_acceptance_timeout_hours" name="auction_acceptance_timeout_hours" value="{{ $settingsData['auction_acceptance_timeout_hours'] ?? 48 }}">
                            </div>
                        </div>

                        <hr>

                        <!-- General Fees -->
                        <h6 class="fw-bold mb-3 text-success">@lang('General Fees')</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="fees_vat_percent" class="form-label">@lang('VAT Percent')</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="fees_vat_percent" name="fees_vat_percent" value="{{ $settingsData['fees_vat_percent'] ?? 15 }}">
                            </div>
                            <div class="col-md-6">
                                <label for="fees_fixed_shipping_fee" class="form-label">@lang('Fixed Shipping Fee')</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="fees_fixed_shipping_fee" name="fees_fixed_shipping_fee" value="{{ $settingsData['fees_fixed_shipping_fee'] ?? 0 }}">
                            </div>
                            <div class="col-md-6">
                                <label for="fees_withdraw_tax_percent" class="form-label">@lang('Withdrawal Tax Percent')</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="fees_withdraw_tax_percent" name="fees_withdraw_tax_percent" value="{{ $settingsData['fees_withdraw_tax_percent'] ?? 0 }}">
                            </div>
                        </div>

                        <hr>

                        <!-- Auction Specific Fees -->
                        <h6 class="fw-bold mb-3 text-warning">@lang('Auction Specific Fees')</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fees_auction_commission_percent" class="form-label">@lang('Platform Commission from Supplier (%)')</label>
                                <input type="number" step="0.1" min="0" class="form-control" id="fees_auction_commission_percent" name="fees_auction_commission_percent" value="{{ $settingsData['fees_auction_commission_percent'] ?? ($settingsData['fees_supplier_commission_percent'] ?? 0) }}">
                            </div>
                             <div class="col-12">
                                <div class="alert alert-light border">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        @lang('Note: Auction shipping fees stopped (0), VAT unified.')
                                    </small>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Firebase Tab -->
            {{-- @if(config('firebase.show_settings_in_dashboard')) --}}
            <div class="tab-pane fade" id="firebase" role="tabpanel">
                <!-- Firebase Settings -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="bi bi-bell me-2"></i>
                            @lang('Firebase Push Notifications Settings')
                        </h5>
                    </div>
                    <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    @lang('Configure Firebase Cloud Messaging for push notifications. Get these values from your Firebase Console.')
                </div>

                <div class="row g-3">
                    <!-- Firebase Project ID -->
                    <div class="col-md-6">
                        <label for="firebase_project_id" class="form-label">
                            @lang('Firebase Project ID')
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="firebase_project_id" name="firebase_project_id"
                               placeholder="test-33d57"
                               value="{{ $settingsData['firebase_project_id'] ?? '' }}">
                        <small class="text-muted">@lang('Your Firebase project ID from Firebase Console')</small>
                    </div>

                    <!-- Firebase API Key -->
                    <div class="col-md-6">
                        <label for="firebase_api_key" class="form-label">
                            @lang('Firebase API Key')
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="firebase_api_key" name="firebase_api_key"
                               placeholder="AIzaSy..."
                               value="{{ $settingsData['firebase_api_key'] ?? '' }}">
                        <small class="text-muted">@lang('Web API Key from Firebase Console')</small>
                    </div>

                    <!-- Firebase Auth Domain -->
                    <div class="col-md-6">
                        <label for="firebase_auth_domain" class="form-label">
                            @lang('Firebase Auth Domain')
                        </label>
                        <input type="text" class="form-control" id="firebase_auth_domain" name="firebase_auth_domain"
                               placeholder="test-33d57.firebaseapp.com"
                               value="{{ $settingsData['firebase_auth_domain'] ?? '' }}">
                        <small class="text-muted">@lang('Authentication domain')</small>
                    </div>

                    <!-- Firebase Storage Bucket -->
                    <div class="col-md-6">
                        <label for="firebase_storage_bucket" class="form-label">
                            @lang('Firebase Storage Bucket')
                        </label>
                        <input type="text" class="form-control" id="firebase_storage_bucket" name="firebase_storage_bucket"
                               placeholder="test-33d57.firebasestorage.app"
                               value="{{ $settingsData['firebase_storage_bucket'] ?? '' }}">
                        <small class="text-muted">@lang('Cloud Storage bucket')</small>
                    </div>

                    <!-- Firebase Messaging Sender ID -->
                    <div class="col-md-6">
                        <label for="firebase_messaging_sender_id" class="form-label">
                            @lang('Firebase Messaging Sender ID')
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="firebase_messaging_sender_id" name="firebase_messaging_sender_id"
                               placeholder="99905345620"
                               value="{{ $settingsData['firebase_messaging_sender_id'] ?? '' }}">
                        <small class="text-muted">@lang('Cloud Messaging sender ID')</small>
                    </div>

                    <!-- Firebase App ID -->
                    <div class="col-md-6">
                        <label for="firebase_app_id" class="form-label">
                            @lang('Firebase App ID')
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="firebase_app_id" name="firebase_app_id"
                               placeholder="1:99905345620:web:..."
                               value="{{ $settingsData['firebase_app_id'] ?? '' }}">
                        <small class="text-muted">@lang('Web App ID from Firebase Console')</small>
                    </div>

                    <!-- Firebase VAPID Key -->
                    <div class="col-md-12">
                        <label for="firebase_vapid_key" class="form-label">
                            @lang('Firebase VAPID Key (Web Push Certificate)')
                            <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control font-monospace" id="firebase_vapid_key" name="firebase_vapid_key"
                                  rows="2"
                                  placeholder="BGyW9pkruZJfpJKmLBZIkWfHJHMuLG3a7sNhM3m1Q2tc...">{{ $settingsData['firebase_vapid_key'] ?? '' }}</textarea>
                        <small class="text-muted">@lang('VAPID key for web push notifications (Cloud Messaging > Web configuration)')</small>
                    </div>

                    <!-- Firebase Service Account JSON -->
                    <div class="col-md-12">
                        <label for="firebase_service_account_json" class="form-label">
                            @lang('Firebase Service Account JSON')
                            <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control font-monospace" id="firebase_service_account_json" name="firebase_service_account_json"
                                  rows="8"
                                  placeholder='{"type": "service_account", "project_id": "...", "private_key_id": "...", ...}'>{{ $settingsData['firebase_service_account_json'] ?? '' }}</textarea>
                        <small class="text-muted">
                            @lang('Complete service account JSON from Firebase Console > Project Settings > Service Accounts > Generate New Private Key')
                        </small>
                    </div>
                </div>
            </div>
                </div>
        </div>
            {{-- @endif --}}
            <!-- End Firebase Tab -->

            <!-- System Tab -->
            <div class="tab-pane fade" id="system" role="tabpanel">
        <!-- System Settings -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-sliders me-2"></i>
                    @lang('System Settings')
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Maintenance Mode -->
                    <div class="col-md-6">
                        <label class="form-label">@lang('Maintenance Mode')</label>
                        <div class="form-check form-switch">
                            <input type="hidden" name="maintenance_mode" value="0">
                            <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" value="1" {{ ($settingsData['maintenance_mode'] ?? '0') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="maintenance_mode">
                                @lang('Enable Maintenance Mode')
                            </label>
                        </div>
                        <small class="text-muted">@lang('Site will be hidden from visitors')</small>
                    </div>

                    <!-- User Registration -->
                    <div class="col-md-6">
                        <label class="form-label">@lang('User Registration')</label>
                        <div class="form-check form-switch">
                            <input type="hidden" name="allow_registration" value="0">
                            <input class="form-check-input" type="checkbox" id="allow_registration" name="allow_registration" value="1" {{ ($settingsData['allow_registration'] ?? '1') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="allow_registration">
                                @lang('Allow New User Registration')
                            </label>
                        </div>
                        <small class="text-muted">@lang('Allow users to create new accounts')</small>
                    </div>

                    <!-- Default Language -->
                    <div class="col-md-6">
                        <label for="default_language" class="form-label">@lang('Default Language')</label>
                        <select class="form-select" id="default_language" name="default_language">
                            <option value="ar" {{ ($settingsData['default_language'] ?? 'ar') == 'ar' ? 'selected' : '' }}>@lang('Arabic')</option>
                            <option value="en" {{ ($settingsData['default_language'] ?? 'ar') == 'en' ? 'selected' : '' }}>@lang('English')</option>
                        </select>
                    </div>

                    <!-- Timezone -->
                    <div class="col-md-6">
                        <label for="timezone" class="form-label">@lang('Timezone')</label>
                        <select class="form-select" id="timezone" name="timezone">
                            <option value="Asia/Riyadh" {{ ($settingsData['timezone'] ?? 'Asia/Riyadh') == 'Asia/Riyadh' ? 'selected' : '' }}>@lang('Riyadh (GMT+3)')</option>
                            <option value="Asia/Dubai" {{ ($settingsData['timezone'] ?? 'Asia/Riyadh') == 'Asia/Dubai' ? 'selected' : '' }}>@lang('Dubai (GMT+4)')</option>
                            <option value="Africa/Cairo" {{ ($settingsData['timezone'] ?? 'Asia/Riyadh') == 'Africa/Cairo' ? 'selected' : '' }}>@lang('Cairo (GMT+2)')</option>
                            <option value="UTC" {{ ($settingsData['timezone'] ?? 'Asia/Riyadh') == 'UTC' ? 'selected' : '' }}>@lang('UTC (GMT+0)')</option>
                        </select>
                    </div>

                    <!-- Currency -->
                    <div class="col-md-6">
                        <label for="currency" class="form-label">@lang('Currency')</label>
                        <select class="form-select" id="currency" name="currency">
                            <option value="SAR" {{ ($settingsData['currency'] ?? 'SAR') == 'SAR' ? 'selected' : '' }}>@lang('Saudi Riyal (SAR)')</option>
                            <option value="AED" {{ ($settingsData['currency'] ?? 'SAR') == 'AED' ? 'selected' : '' }}>@lang('UAE Dirham (AED)')</option>
                            <option value="EGP" {{ ($settingsData['currency'] ?? 'SAR') == 'EGP' ? 'selected' : '' }}>@lang('Egyptian Pound (EGP)')</option>
                            <option value="USD" {{ ($settingsData['currency'] ?? 'SAR') == 'USD' ? 'selected' : '' }}>@lang('US Dollar (USD)')</option>
                        </select>
                    </div>

                    <!-- Items Per Page -->
                    <div class="col-md-6">
                        <label for="items_per_page" class="form-label">@lang('Items Per Page')</label>
                        <input type="number" class="form-control" id="items_per_page" name="items_per_page" value="{{ $settingsData['items_per_page'] ?? '10' }}" min="5" max="100">
                        <small class="text-muted">@lang('Number of items displayed per page')</small>
                    </div>
                </div>
            </div>
        </div>
            </div>
            <!-- End System Tab -->
        </div>
        <!-- End Tab Content -->

        <!-- Form Actions -->
        <div class="card mt-3" id="settings-actions-card">
            <div class="card-body">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-check-circle me-2"></i>
                        @lang('Save Settings')
                    </button>
                    <button type="reset" class="btn btn-secondary flex-fill">
                        <i class="bi bi-arrow-clockwise me-2"></i>
                        @lang('Reset')
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const actionsCard = document.getElementById('settings-actions-card');
        const tabContent = document.getElementById('settingsTabContent');

        function getActivePane() {
            return (
                tabContent?.querySelector('.tab-pane.active.show') ||
                tabContent?.querySelector('.tab-pane.active') ||
                tabContent?.querySelector('.tab-pane.show') ||
                tabContent?.querySelector('.tab-pane')
            );
        }

        function placeActions() {
            if (!actionsCard || !tabContent) { return; }
            const pane = getActivePane();
            if (!pane) { return; }
            const cards = pane.querySelectorAll('.card');
            const lastCard = cards[cards.length - 1];
            if (lastCard) {
                lastCard.insertAdjacentElement('afterend', actionsCard);
            } else if (actionsCard.parentElement !== pane) {
                pane.appendChild(actionsCard);
            }
            actionsCard.classList.remove('d-none');
        }

        placeActions();

        document.querySelectorAll('#settingsTabs button[data-bs-toggle="tab"]').forEach(btn => {
            btn.addEventListener('shown.bs.tab', placeActions);
        });
    });

    // Image Preview Function
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.innerHTML = `
                    <div class="position-relative d-inline-block">
                        <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" onclick="clearImage('${input.id}', '${previewId}')">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                `;
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    // Clear Image Function
    function clearImage(inputId, previewId) {
        document.getElementById(inputId).value = '';
        document.getElementById(previewId).innerHTML = '';
    }

    // Add event listeners for image inputs
    document.getElementById('logo').addEventListener('change', function() {
        previewImage(this, 'logo_preview');
    });

    document.getElementById('favicon').addEventListener('change', function() {
        previewImage(this, 'favicon_preview');
    });

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        // You can add custom validation here if needed
        console.log('Form submitted');
    });

    // Tab persistence - remember last active tab
    document.addEventListener('DOMContentLoaded', function() {
        // Get the last active tab from localStorage
        const lastActiveTab = localStorage.getItem('settingsActiveTab');

        if (lastActiveTab) {
            const tabTrigger = document.querySelector(`button[data-bs-target="${lastActiveTab}"]`);
            if (tabTrigger) {
                const tab = new bootstrap.Tab(tabTrigger);
                tab.show();
            }
        }

        // Save active tab to localStorage when changed
        const tabButtons = document.querySelectorAll('#settingsTabs button[data-bs-toggle="tab"]');
        tabButtons.forEach(button => {
            button.addEventListener('shown.bs.tab', function(event) {
                const targetTab = event.target.getAttribute('data-bs-target');
                localStorage.setItem('settingsActiveTab', targetTab);
            });
        });

        // Smooth scroll to top when switching tabs
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    });
</script>
@endpush
@endsection
