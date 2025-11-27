<!-- Footer -->
<footer class="dashboard-footer">
    <div class="container-fluid">
        <div class="row align-items-center">
            <!-- Design and Developed Section -->
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <div class="footer-text d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                    @if(app()->getLocale() == 'ar')
                        <a href="https://tasawk.com" target="_blank" class="footer-logo-link">
                            <img src="{{ asset('dashboard-assets/images/tasawk-logo-light.svg') }}" alt="Tasawk Logo" class="footer-logo" />
                        </a>
                        <span class="footer-label">{{ __('Designed and Developed') }}</span>
                    @else
                        <span class="footer-label">{{ __('Designed and Developed') }}</span>
                        <a href="https://tasawk.com" target="_blank" class="footer-logo-link">
                            <img src="{{ asset('dashboard-assets/images/tasawk-logo-light.svg') }}" alt="Tasawk Logo" class="footer-logo" />
                        </a>
                    @endif
                </div>
            </div>

            <!-- Copyright Section -->
            <div class="col-md-6 text-center text-md-end">
                <div class="footer-copyright d-flex align-items-center justify-content-center justify-content-md-end gap-2">
                    @if(app()->getLocale() == 'ar')
                        <span class="copyright-text">{{ __('All Rights Reserved') }}</span>
                        <a href="https://tasawk.com" target="_blank" class="copyright-logo-link">
                            <img src="{{ asset('dashboard-assets/images/tasawk-logo-light.svg') }}" alt="Tasawk Logo" class="copyright-logo" />
                        </a>
                    @else
                        <span class="copyright-text">{{ __('All Rights Reserved') }}</span>
                        <a href="https://tasawk.com" target="_blank" class="copyright-logo-link">
                            <img src="{{ asset('dashboard-assets/images/tasawk-logo-light.svg') }}" alt="Tasawk Logo" class="copyright-logo" />
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Footer Styles */
    .dashboard-footer {
        background: #ffffffff;
        border-top: 1px solid #e9ecef;
        padding: 20px 0;
        position: fixed;
        bottom: 0;
        z-index: 1030;
        width: calc(100vw - var(--sidebar-width));
        /* height is controlled by padding; reserve space via --footer-height */
    }

    /* LTR footer offset (sidebar on left) */
    [dir="ltr"] .dashboard-footer {
        left: var(--sidebar-width);
        right: 0;
    }

    /* RTL footer offset (sidebar on right) */
    [dir="rtl"] .dashboard-footer {
        right: var(--sidebar-width);
        left: 0;
    }

    /* Design and Developed Section Styles */
    .footer-text {
        gap: 8px;
    }

    .footer-logo {
        height: 35px;
        width: auto;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .footer-logo-link {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        transition: opacity 0.3s ease;
    }

    .footer-logo-link:hover {
        opacity: 0.8;
    }

    .footer-logo-link:hover .footer-logo {
        transform: scale(1.05);
    }

    .footer-label {
        color: #6c757d;
        font-size: 15px;
        font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-weight: 500;
    }

    /* Copyright Section Styles */
    .footer-copyright {
        gap: 8px;
    }

    .copyright-text {
        color: #6c757d;
        font-size: 14px;
        font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-weight: 500;
    }

    .copyright-logo {
        height: 30px;
        width: auto;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .copyright-logo-link {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        transition: opacity 0.3s ease;
    }

    .copyright-logo-link:hover {
        opacity: 0.8;
    }

    .copyright-logo-link:hover .copyright-logo {
        transform: scale(1.05);
    }

    /* RTL Support */
    [dir="rtl"] .footer-text {
        flex-direction: row;
    }

    [dir="ltr"] .footer-text {
        flex-direction: row;
    }

    [dir="rtl"] .footer-copyright {
        flex-direction: row;
    }

    [dir="ltr"] .footer-copyright {
        flex-direction: row;
    }

    /* Responsive */
    @media (max-width: 767px) {
        .footer-text,
        .footer-copyright {
            justify-content: center !important;
        }
    }

    /* Mobile: footer spans full width */
    @media (max-width: 991.98px) {
        .dashboard-footer {
            left: 0 !important;
            right: 0 !important;
            width: 100vw;
        }
    }
</style>

