 <section class="download-app">
      <div class="download-bg">
        <div class="container">
          <div class="download-parent">
            @php
              $downloadImageUrl = \Modules\Landing\App\Models\LandingSetting::get('download_image') ?: asset('landing-assets/images/cta-mobile.png');
            @endphp
            <img
              data-aos="fade-left"
              data-aos-easing="ease-out-cubic"
              data-aos-duration="500"
              class="cta-mob"
              src="{{ $downloadImageUrl }}"
              alt=""
            />
            <div
              class="content"
              data-aos="fade-down"
              data-aos-easing="ease-out-cubic"
              data-aos-duration="500"
              data-aos-delay="300"
            >
              <h3 class="head">حمل التطبيق الآن</h3>
              <p class="para">سجل وابدأ بتنظيم مناسبتك بكل سهولة</p>
              <div class="download-links">
                <a href="{{ setting('google_play', '#') }}">
                  <img class="img-fluid" src="{{ asset('landing-assets/images/google-play.svg') }}" alt="" />
                </a>
                <a href="{{ setting('app_store', '#') }}">
                  <img class="img-fluid" src="{{ asset('landing-assets/images/app-store.svg') }}" alt="" />
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
