@extends('landing::layout')

@section('title', $title ?? 'الأسئلة الشائعة')

@section('content')
 <section class="breadcrumb-sec">
        <div class="container">
            <ol class="breadcrumb">
                <li class="item-home">
                    <a class="bread-link " href="{{ route('landing.home') }}">الرئيسية </a>
                </li>
                <li class="active">
                    <span class="bread-current"> الأسئلة الشائعة </span>
                </li>
            </ol>
        </div>
    </section>


<section class="page-faq-sec page-general-sec">
        <div class="container">
            <h3 class="page-sec-head wow  animate__fadeInDown animate__animated">الأسئلة الشائعة </h3>
            @if(isset($faqs) && $faqs->count())
            <div class="questions-parent">
                @foreach($faqs as $idx => $faq)
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      {{ str_pad($idx+1, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h3 class="ques-text">{{ $faq->getTranslation('question', app()->getLocale()) }}</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    {!! $faq->getTranslation('answer', app()->getLocale()) !!}
                  </div>
                </div>
                @endforeach
            </div>
            @elseif(isset($content))
                <div class="page-sec-para">{!! $content !!}</div>
            @else
            <div class="questions-parent">
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      01
                    </div>
                    <h3 class="ques-text">هل التطبيق مجاني؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    نعم، تطبيق "الحفلة" مجاني بالكامل للتحميل والتصفح، وتدفع فقط عند حجزك لخدمة من مزود معين.
                  </div>
                </div>
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      02
                    </div>
                    <h3 class="ques-text">هل يمكنني التواصل مباشرة مع مزود الخدمة؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    نعم، يمكنك إرسال رسائل مباشرة لأي مزود خدمة من داخل التطبيق والاستفسار عن التفاصيل قبل الحجز.
                  </div>
                </div>
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      03
                    </div>
                    <h3 class="ques-text">كيف أضمن جودة مزودي الخدمات؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    جميع المزودين يمرّون بعملية تحقق، كما يمكنك الاطلاع على تقييماتهم وتعليقات العملاء السابقين قبل الحجز.
                  </div>
                </div>
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      04
                    </div>
                    <h3 class="ques-text">هل توجد باقات جاهزة أم أختار كل خدمة بشكل منفصل؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    يمكنك اختيار خدمات فردية أو حجز باقات متكاملة يقدمها بعض المزودين، حسب رغبتك وميزانيتك.
                  </div>
                </div>
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      05
                    </div>
                    <h3 class="ques-text">هل أستطيع إلغاء الحجز؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    نعم، يمكنك إلغاء الحجز حسب سياسة الإلغاء الخاصة بكل مزود خدمة، والتي تكون واضحة في صفحة المزود.
                  </div>
                </div>
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      06
                    </div>
                    <h3 class="ques-text">هل أستطيع تقييم مزود الخدمة بعد انتهاء المناسبة؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    بالتأكيد، التطبيق يتيح لك تقييم الخدمة بعد الانتهاء، وهذا يساعد المستخدمين الآخرين في اختيار الأفضل.
                  </div>
                </div>
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      07
                    </div>
                    <h3 class="ques-text">هل يشمل التطبيق كل مدن السعودية؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    حالياً، التطبيق يغطي المدن الرئيسية مثل الرياض، جدة، الدمام، الخبر، والمدينة، ونعمل على التوسع بشكل مستمر.
                  </div>
                </div>
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      08
                    </div>
                    <h3 class="ques-text">ما نوع المناسبات التي يمكنني تنظيمها عبر التطبيق؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    يمكنك استخدام التطبيق لتنظيم حفلات زفاف، ملكة، تخرج، أعياد ميلاد، مناسبات عائلية، فعاليات شركات، والمزيد.
                  </div>
                </div>
          
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      09
                    </div>
                    <h3 class="ques-text">هل يمكنني متابعة حالة طلبي؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    نعم، ستتلقى إشعارات فورية بحالة الحجز، تأكيد الخدمة، أو أي تحديث من المزود.
                  </div>
                </div>
                <div class="main-question ">
                  <div class="ques-details">
                    <div class="ques-num">
                      10
                    </div>
                    <h3 class="ques-text">هل يوجد دعم فني في حال واجهت مشكلة؟</h3>
                    <i class="fa-regular icon fa-plus"></i>
                  </div>
                  <div class="ques-answer">
                    أكيد، فريق الدعم متوفر من داخل التطبيق لمساعدتك في أي وقت عبر الدردشة أو البريد الإلكتروني.
                  </div>
                </div>
          
              </div>
            @endif
        </div>
    </section>

 @include('landing::partials.download')
       @include('landing::partials.contact')


@endsection
