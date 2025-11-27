 <header>
      <div class="container">
        <div class="header-content">
          <div class="logo">
            <a href="{{ route('landing.home') }}">
              <img class="logo-dark" src="{{ get_image_setting('logo', 'dashboard-assets/images/tasawk-logo-light.svg') }}" alt="logo" />
              <img class="logo-light" src="{{ get_image_setting('logo', 'dashboard-assets/images/tasawk-logo-light.svg') }}" alt="logo" />
            </a>
          </div>
          <div class="navigation">
            <ul class="big-menu list-unstyled">
              <li><a href="{{ route('landing.home') }}#about-sec">من نحن </a></li>
              <li><a href="{{ route('landing.home') }}#features-sec">مزايا التطبيق </a></li>
              <li><a href="{{ route('landing.home') }}#appScreens-sec"> صور التطبيق</a></li>
              <li><a href="{{ route('landing.home') }}#clientReview-sec"> آراء العملاء </a></li>
              <li><a href="{{ route('landing.home') }}#faq-sec">الأسئلة الشائعة </a></li>
              <li><a href="{{ route('landing.home') }}#contact-sec"> اتصل بنا </a></li>
              <li>
                @php($nextLocale = app()->getLocale() === 'ar' ? 'en' : 'ar')
                <a href="{{ route('locale.switch', ['locale' => $nextLocale]) }}">
                    {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}
                </a>
              </li>
            </ul>
          </div>
          <div class="links-bars-holder">
            <div class="header-links">
              <a href="{{ setting('google_play', '#') }}">
                <i class="fa-brands google fa-google-play icon"></i>
              </a>
              <a href="{{ setting('app_store', '#') }}">
                <i class="fa-brands apple fa-apple icon"></i>
              </a>
            </div>
            <button class="openBtn"><i class="fa-regular fa-bars"></i></button>
          </div>
        </div>
      </div>
    </header>
