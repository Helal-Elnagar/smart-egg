   <section class="app-screens" id="appScreens-sec">
      <h3
        class="title-text"
        data-aos="fade-up"
        data-aos-easing="ease-out-cubic"
        data-aos-duration="400"
      >
        {{ $settings['screens_section_title'][app()->getLocale()] ?? 'صور من التطبيق' }}
      </h3>
      <div class="mySwiper-parent">
        <div class="swiper">
          <div class="swiper-wrapper">
            @php
              $screenImages = \Modules\Landing\App\Models\ScreenImage::orderBy('sort_order')->get();
            @endphp
            @forelse($screenImages as $screen)
            <div class="swiper-slide">
              <div class="screenShot">
                <img src="{{ asset('storage/'.$screen->image) }}" alt="" />
              </div>
            </div>
            @empty
            <div class="swiper-slide">
              <div class="screenShot">
                <img src="{{ asset('landing-assets/images/screenshots/01.jpg') }}" alt="" />
              </div>
            </div>
            @endforelse
          </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="frame">
          <img src="{{ asset('landing-assets/images/frame.png') }}" alt="" />
        </div>
      </div>
    </section>
