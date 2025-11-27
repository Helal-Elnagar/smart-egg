  <div class="items">
          @foreach($settings['stats_items'] ?? [] as $index => $item)
          <div
            class="item"
            data-aos-easing="ease-out-cubic"
            data-aos-duration="400"
            data-aos="fade-up"
            data-aos-delay="{{ $index * 50 }}"
          >
            <i class="fa-light {{ $item['icon'] ?? 'fa-star' }} icon"></i>
            <h4 class="title">{{ $item['title'][app()->getLocale()] ?? '' }}</h4>
          </div>
          @endforeach
        </div>
