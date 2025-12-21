@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / دخول')
@section('body_class','p-0')
@section('content')
    <div class="body-bg">
      <div class="login-text wow fadeInDown">
        <div class="login-text-content">
          <!-- logo section -->
          <div class="login-img-logo">
            <a href="#">
              <img src="images/logo.png" class="img-fluid login-logo" alt="logo" />
            </a>
          </div>
          <!-- end logo section -->
          <h2 class="form-title"> تسجيل دخول مورد الأعمال </h2>
          <form data-validate action="{{ route('supplier.auth.login.submit') }}" method="post">
            @csrf
            <div class="form-input-div">
              <input type="text" name="phone" class="form-input-1" placeholder="  5xxxxxxxxx" data-rules="required|saudiPhone">
              <i class="las la-phone form-icon"></i>
              <span class="country-code"> 966+ <img src="images/ksa.png" alt="ksa flag">
              </span>
            </div>
            <div class="form-input-div">
              <input type="password" name="password" class="form-input-1" id="pass" placeholder="   كلمة المرور " data-rules="required|minLength:8">
              <i class="las la-lock form-icon"></i>
              <a onclick="togglePassword2()">
                <i class="las la-eye-slash  password-icon" id="eye-slash"></i>
                <i class=" las la-eye password-icon" id="eye"></i>
              </a>
            </div>
            <a href="{{ route('supplier.auth.forget') }}" class="forget-password-link"> هل نسيت كلمة المرور؟ </a>
            <input type="hidden" name="device_token" id="device_token">
            <button class="submit-btn " type="submit"> دخول </button>
            <span class="form-note"> ليس لديك حساب؟ <a href="{{ route('supplier.auth.register.step1') }}" class="register-link"> سجل الآن </a>
            </span>
          </form>
          <span class="copy-right"> © مؤسسة البيضة الذكية 2023 - جميع الحقوق محفوظة </span>
        </div>
      </div>
      <div class="login-img">
        <img class="img-responsive login-image" src="images/login.png" alt="login image">
      </div>
    </div>
@endsection

@push('scripts')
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
@endpush
