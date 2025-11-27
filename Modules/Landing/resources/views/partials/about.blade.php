 <section class="about" id="about-sec">
      <div class="container">
        <h4 class="sub-title">من نحن؟</h4>
        @if(isset($aboutContent))
        <div class="para">{!! $aboutContent !!}</div>
        @else
        <p class="para">
          "الحفلة" هو تطبيق سعودي ذكي مصمم لتسهيل عملية تنظيم المناسبات بجميع
          أنواعها - من حفلات الزفاف والتخرج إلى أعياد الميلاد والملكة . يجمع لك
          التطبيق نخبة من مزودي الخدمات المعتمدين في مكان واحد . ويتيح لك تصفح
          الخدمات , مقارنة الأسعار , الحجز , التقييم , والتواصل المباشر مع مقدمي
          الخدمات بضغطة زر .
        </p>
        @endif
        <div class="readmore-holder">
          <a href="{{ route('landing.about') }}" class="read-more"> اقرأ المزيد</a>
        </div>
           @include('landing::partials.items')
      </div>
    </section>
