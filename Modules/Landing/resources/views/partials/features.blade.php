 <section class="features" id="features-sec">
      <div class="container">
        <div class="features-parent">
          <div class="features-cont">
            <div class="titles-parent">
              <h4 class="sub-title">{{ $settings['features_section_title'][app()->getLocale()] ?? 'بعض المزايا الرائعة' }}</h4>
              <h2 class="general-title">
                {{ $settings['features_section_subtitle'][app()->getLocale()] ?? 'احجز أفضل مزودي خدمات الحفلات بكل سهولة في المملكة' }}
              </h2>
            </div>
            <div class="features-list">
              @foreach($settings['features_items'] ?? [] as $item)
              <div class="list-item">
                <div class="icon-circle">
                  <i class="fa-light {{ $item['icon'] ?? 'fa-star' }} icon"></i>
                </div>
                <h4 class="item-title">{{ $item['title'][app()->getLocale()] ?? '' }}</h4>
              </div>
              @endforeach
            </div>
          </div>
          <div
            class="mobile-hand-img"
            data-aos-anchor=".list-item"
            data-aos-duration="400"
            data-aos-delay="0"
            data-aos="fade-right"
            data-aos-easing="ease-out-cubic"
          >
            @php
              $featuresImageUrl = \Modules\Landing\App\Models\LandingSetting::get('features_image') ?: asset('landing-assets/images/features-bg.png');
            @endphp
            <img src="{{ $featuresImageUrl }}" alt="" />
          </div>
        </div>
      </div>
    </section>
