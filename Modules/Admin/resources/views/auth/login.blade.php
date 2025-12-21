
<!DOCTYPE html>
<html dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no" />
    <title>{{ setting('site_name', 'لوحة اداره النظام') }} - {{ __('Login') }}</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ get_image_setting('favicon', asset('dashboard-assets/images/tasawk-logo-light.svg')) }}" />

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/bootstrap.rtl.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/fontawesome.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/main.css') }}" />

    <style>
        /* Text Logo Fallback Styles */
        .text-logo {
            font-size: 28px;
            font-weight: 700;
            color: #2563eb;
            text-align: center;
            padding: 20px;
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            letter-spacing: 1px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .text-logo-main {
            font-size: 32px;
            font-weight: 800;
            color: #1e40af;
            text-align: center;
            padding: 15px 30px;
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            letter-spacing: 1.5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            border: 3px solid transparent;
            border-radius: 12px;
            background-image: linear-gradient(white, white), linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-origin: border-box;
            background-clip: padding-box, border-box;
            -webkit-background-clip: padding-box, border-box;
        }

        .logo-cont .text-logo-main {
            display: inline-block;
            min-width: 200px;
        }

        /* Fix logo size issue */
        .logo-cont {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-cont .logo {
            display: inline-block;
        }

        .logo-cont .logo img {
            max-width: 200px;
            height: auto;
            min-height: 50px;
            width: auto;
        }

        /* Login Copyright Section Styles */
        .login-copyright-section {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e9ecef;
        }

        .login-copyright-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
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
            vertical-align: middle;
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

        /* RTL Support for Copyright */
        [dir="rtl"] .login-copyright-content {
            flex-direction: row;
        }

        [dir="ltr"] .login-copyright-content {
            flex-direction: row;
        }

        /* Submit Button with Global Color */
        .form-submit {
            background: var(--primary-color, #1c3abbff) !important;
            border-color: var(--primary-color, #3b5df2ff) !important;
        }

        .form-submit:hover {
            background: var(--primary-color, #3b5df2ff) !important;
            opacity: 0.9;
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="preloader-flex">
            <div class="preloader-logo-cont">
                <div class="colored">
                    <img src="{{ get_image_setting('logo', asset('dashboard-assets/images/tasawk-logo-light.svg')) }}" class="img-fluid" alt="Logo" />
                </div>
                <div class="filterd">
                    <img src="{{ get_image_setting('logo', asset('dashboard-assets/images/tasawk-logo-light.svg')) }}" class="img-fluid" alt="Logo" />
                </div>
            </div>
        </div>
    </div>

    <!-- Auth Page -->
    <div class="auth-page">
        <div class="auth-content">
            <div class="auth-card">
                <div class="logo-cont">
                    <a href="{{ route('dashboard.index') }}" class="logo">
                        <img src="{{ get_image_setting('logo', asset('dashboard-assets/images/tasawk-logo-light.svg')) }}" alt="Logo" />
                    </a>
                </div>
                <div class="auth-head">
                    <h1 class="auth-title">{{ __('Login') }}</h1>
                </div>
                
                <form action="{{ route('login.store') }}" method="post">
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
                            <i class="fa-regular fa-user"></i>
                        </span>
                    </div>
                    
                    <!-- Password Field -->
                    <div class="form-group">
                        <button type="button" class="showPass" onclick="togglePass(this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required
                               placeholder="{{ __('Password') }}"
                               style="text-transform: none;">
                        <span class="label-title">
                            <i class="fa-solid fa-beat-fade fa-lock"></i>
                        </span>
                    </div>
                    
                    <!-- Remember Me & Forgot Password -->
                    <div class="form-line">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" id="basic_checkbox_1">
                            <span class="mark">
                                <i class="fa-solid fa-beat-fade fa-check"></i>
                            </span>
                            <span class="text">{{ __('Remember Me') }}</span>
                        </label>
                        <a href="{{ route('login.forgot') }}" class="auth-link">{{ __('Forgot Password?') }}</a>
                    </div>

                    <input type="hidden" name="device_token" id="device_token">

                    <!-- Submit Button -->
                    <button type="submit" class="form-submit">{{ __('Login') }}</button>
                </form>

                <!-- Copyright Text with Logo -->
                <div class="login-copyright-section">
                    <div class="login-copyright-content">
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
    </div>

    <script src="{{ asset('dashboard-assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/main.js') }}"></script>
    <script src="{{ asset('dashboard-assets/js/auth.js') }}"></script>
    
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
    </script>

    <!-- Firebase v10 compat to match service worker -->
    <script src="https://www.gstatic.com/firebasejs/10.14.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.14.0/firebase-messaging-compat.js"></script>
    <script>
        (async function() {
            const tokenInput = document.getElementById('device_token');
            
            // Config from DB settings
            const firebaseConfig = {
                apiKey: "{{ setting('firebase_api_key') }}",
                authDomain: "{{ setting('firebase_auth_domain') }}",
                projectId: "{{ setting('firebase_project_id') }}",
                storageBucket: "{{ setting('firebase_storage_bucket') }}",
                messagingSenderId: "{{ setting('firebase_messaging_sender_id') }}",
                appId: "{{ setting('firebase_app_id') }}",
            };
            const vapidKey = "{{ setting('firebase_vapid_key') }}";

            async function registerServiceWorker() {
                // Construct URL with query parameters
                const swUrl = new URL('/firebase-messaging-sw.js', window.location.origin);
                for (const [key, value] of Object.entries(firebaseConfig)) {
                    if (value) swUrl.searchParams.append(key, value);
                }
                
                return await navigator.serviceWorker.register(swUrl.href);
            }

            async function initializeFirebase() {
                try {
                    // 1. Initialize Firebase (Before SW registration, matching device-token logic)
                    if (!firebase.apps.length) {
                        firebase.initializeApp(firebaseConfig);
                    }
                    
                    // 2. Register Service Worker
                    let registration;
                    if ('serviceWorker' in navigator) {
                         try {
                            registration = await registerServiceWorker();
                            console.log('Service Worker registered:', registration);
                         } catch (swError) {
                            console.error('Service Worker registration failed:', swError);
                         }
                    }

                    const messaging = firebase.messaging();

                    // Request permission
                    const permission = await Notification.requestPermission();
                    if (permission === 'granted') {
                        console.log('Notification permission granted');
                        
                        // 3. Get token using the registration
                        const token = await messaging.getToken({ 
                            vapidKey: vapidKey,
                            serviceWorkerRegistration: registration 
                        });
                        
                        if (token) {
                            console.log('Device Token:', token);
                            tokenInput.value = token;
                            localStorage.setItem('device_id', token);
                        }
                    } else {
                        console.warn('Notification permission denied');
                    }
                } catch (error) {
                    console.error('Firebase initialization error:', error);
                }
            }

            initializeFirebase();
        })();
    </script>
</body>
</html>

