 <section class="client-reviews" id="clientReview-sec">
      <div class="container">
        <div class="row">
          <div class="col-md-6 col-sm-12 col-lg-4">
            <div class="content">
              <h4
                class="sub-title"
                data-aos="fade-down"
                data-aos-duration="400"
                data-aos-easing="ease-out-cubic"
              >
                آراء العملاء
              </h4>
              <h2 class="general-title">
                تجارب الآخرين قد تساعدك على إتخاذ القرارت المناسبة
              </h2>
              <div class="swiper-buttons">
                <div class="swiper-button-prev">
                  <i class="fa-light fa-arrow-right"></i>
                </div>
                <div class="swiper-button-next">
                  <i class="fa-light fa-arrow-left"></i>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-8 col-sm-12">
            <div class="mySwiper-parent">
              <div class="swiper">
                <div class="swiper-wrapper">
                  @php
                    $reviews = \Modules\Landing\App\Models\ClientReview::where('is_active', true)
                      ->orderBy('sort_order')
                      ->get();
                  @endphp
                  @forelse($reviews as $review)
                  <div class="swiper-slide">
                    <div class="item">
                      <i class="fa-sharp fa-light icon fa-quote-right"></i>
                      <p class="quote-text">
                        {{ $review->body }}
                      </p>
                      <div class="reviewer">
                        <div class="reviewer-img">
                          @if($review->image)
                            <img src="{{ asset('storage/'.$review->image) }}" alt="{{ $review->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                          @else
                            <i class="fa-light fa-user"></i>
                          @endif
                        </div>
                        <span class="name">{{ $review->name }}</span>
                      </div>
                    </div>
                  </div>
                  @empty
                  <div class="swiper-slide">
                    <div class="item">
                      <i class="fa-sharp fa-light icon fa-quote-right"></i>
                      <p class="quote-text">
                        وفّر علي وقت وجهد كثير، لقيت كل الخدمات اللي احتاجها
                        لتنظيم حفلة زواجي في مكان واحد، والتطبيق كان سهل وسريع،
                        وما واجهت أي مشاكل من وقت الحجز إلى يوم المناسبة
                      </p>
                      <div class="reviewer">
                        <div class="reviewer-img">
                          <i class="fa-light fa-user"></i>
                        </div>
                        <span class="name">صفوان أحمد</span>
                      </div>
                    </div>
                  </div>
                  @endforelse
                </div>
              </div>
              <div class="swiper-pagination"></div>
            </div>
          </div>
        </div>
      </div>
    </section>
