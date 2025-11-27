  <main class="mainBanner">
      <div class="mainBanner-parent">
        <a href="#about-sec" class="scroll-btn">
          <span></span>
        </a>
        <div class="container">
          <div class="banner-desc">
            <h1
              class="main-title"
              data-aos-duration="400"
              data-aos-easing="ease-out-cubic"
              data-aos="fade-down"
            >
              {{ $settings['hero_main_title'][app()->getLocale()] ?? 'كل اللي تحتاجه لمناسبتك ... في تطبيق واحد' }}
            </h1>
            <h3
              data-aos-delay="500"
              data-aos-duration="400"
              data-aos-easing="ease-out-cubic"
              data-aos="fade-down"
              class="second-title"
            >
              {{ $settings['hero_second_title'][app()->getLocale()] ?? 'احجز أفضل مزودي خدمات الحفلات من ديكور , تصوير , ضيافة وتنظيم بكل سهولة وفي ثواني' }}
            </h3>
            <div class="download-links">
              <a href="#">
                <img
                  class="google img-fluid"
                  src="{{ asset('landing-assets/images/google-play.svg') }}"
                  alt=""
                />
              </a>
              <a href="#">
                <img
                  class="apple img-fluid"
                  src="{{ asset('landing-assets/images/app-store.svg') }}"
                  alt=""
                />
              </a>
            </div>
          </div>
        </div>
        @php
          $heroImageUrl = \Modules\Landing\App\Models\LandingSetting::get('hero_image') ?: asset('landing-assets/images/hero-bg.png');
        @endphp
        <img
          class="hero-mobile"
          data-aos-easing="ease-out-cubic"
          data-aos-duration="500"
          data-aos="fade-right"
          data-aos-delay="800"
          src="{{ $heroImageUrl }}"
          alt=""
        />
      </div>
    </main>
