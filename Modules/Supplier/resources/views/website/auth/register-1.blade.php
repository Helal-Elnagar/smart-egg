
@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / تسجيل جديد')
@section('header')
    <header>
      <div class="top-header">
        <div class="container">
          <div class="nav-header">
            <div class="img-logo">
              <a href="#">
                <img src="images/fav.png" class="img-responsive" />
              </a>
            </div>
            <span class="login-note"> لديك حساب <a href="{{ route('supplier.auth.login') }}" class="login-link"> سجل دخول </a></span>
          </div>
        </div>
      </div>
    </header>
@endsection
@section('content')
    <div class="register-section">
      <div class="container">
        <div class="register-section-content">
          <h2 class="form-title-2"> إنشاء حساب جديد </h2>
          <form data-validate action="{{ route('supplier.auth.register.step1.submit') }}" method="post">
            @csrf
            <label class="form-label form-label-2"> نوع الحساب </label>
            <div class="radio-btns-div">
              <div class="radio-block">
                <label>
                  <input type="radio" class="radio-input" name="account_type" value="farm" {{ old('account_type') == 'farm' ? 'checked' : '' }}>
                  <span class="checkmark-2"></span>
                </label>
                <span class="radio-label"> مزرعة </span>
              </div>
              <div class="radio-block">
                <label>
                  <input type="radio" class="radio-input" name="account_type" value="factory" {{ old('account_type') == 'factory' ? 'checked' : '' }}>
                  <span class="checkmark-2"></span>
                </label>
                <span class="radio-label"> مصنع </span>
              </div>
              <div class="radio-block">
                <label>
                  <input type="radio" class="radio-input" name="account_type" value="supplier" {{ old('account_type') == 'supplier' ? 'checked' : '' }}>
                  <span class="checkmark-2"></span>
                </label>
                <span class="radio-label"> جهة توريد </span>
              </div>
            </div>
            <label class="form-label form-label-2"> نوع المنتجات </label>
            <div class="radio-btns-div">
              <div class="radio-block">
                <label>
                  <input type="checkbox" class="radio-input" name="product_types[]" value="poultry_meat" {{ is_array(old('product_types')) && in_array('poultry_meat', old('product_types')) ? 'checked' : '' }}>
                  <span class="checkmark-2"></span>
                </label>
                <span class="radio-label"> لحوم دواجن </span>
              </div>
              <div class="radio-block">
                <label>
                  <input type="checkbox" class="radio-input" name="product_types[]" value="eggs" {{ is_array(old('product_types')) && in_array('eggs', old('product_types')) ? 'checked' : '' }}>
                  <span class="checkmark-2"></span>
                </label>
                <span class="radio-label"> بيض </span>
              </div>
              <div class="radio-block">
                <label>
                  <input type="checkbox" class="radio-input" name="product_types[]" value="organic" {{ is_array(old('product_types')) && in_array('organic', old('product_types')) ? 'checked' : '' }}>
                  <span class="checkmark-2"></span>
                </label>
                <span class="radio-label"> منتجات عضوية </span>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> اسم المنشأة </label>
                <input type="text" name="name" class="form-input-1" placeholder="  " data-rules="required|alphanumeric" value="{{ old('name') }}">
              </div>
              <div class="form-block">
                <label class="form-label"> رقم الجوال </label>
                <div class="form-input-div">
                  <input type="text" name="phone" class="form-input-1" placeholder="  5xxxxxxxxx" data-rules="required|saudiMobile" value="{{ old('phone') }}">
                  <span class="country-code"> 966+ <img src="images/ksa.png" alt="ksa flag">
                  </span>
                </div>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> البريد الإلكتروني </label>
                <input type="email" name="email" class="form-input-1" placeholder="  " data-rules="required|email" value="{{ old('email') }}">
              </div>
              <div class="form-block">
                <label class="form-label"> كلمة المرور </label>
                <div class="form-input-div">
                  <input type="password" name="password" class="form-input-1" id="pass" placeholder="" data-rules="required|minLength:6|passwordStrong">
                  <span class="password-toggle" onclick="togglePassword()" style="cursor: pointer;">
                    <i class="las la-eye-slash password-icon" id="eye-slash"></i>
                    <i class="las la-eye password-icon" id="eye" style="display: none;"></i>
                  </span>
                </div>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> تأكيد كلمة المرور </label>
                <div class="form-input-div">
                  <input type="password" name="password_confirmation" class="form-input-1" id="pass-2" placeholder="   " data-rules="required|match:password">
                  <span class="password-toggle" onclick="togglePassword2()" style="cursor: pointer;">
                    <i class="las la-eye-slash password-icon" id="eye-slash-2"></i>
                    <i class="las la-eye password-icon" id="eye-2" style="display: none;"></i>
                  </span>
                </div>
              </div>
            </div>
            <button type="submit" class="submit-btn"> متابعة </button>
            <span class="form-note"> تسجيلك في تطبيق البيضة الذكية يعني موافقتك على <button type="button" class="register-link" data-toggle="modal" data-target="#termsModal"> الشروط والأحكام </button>
            </span>
          </form>
        </div>
      </div>
      <span class="copy-right"> © مؤسسة البيضة الذكية 2023 - جميع الحقوق محفوظة </span>
    </div>
    <!-- terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="termsModalLabel">الشروط والأحكام </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <p class="modal-text"> هنالك العديد من الأنواع المتوفرة لنصوص لوريم إيبسوم، ولكن الغالبية تم تعديلها بشكل ما عبر إدخال بعض النوادر أو الكلمات العشوائية إلى النص. إن كنت تريد أن تستخدم نص لوريم إيبسوم ما، عليك أن تتحقق أولاً أن ليس هناك أي كلمات أو عبارات محرجة أو غير لائقة مخبأة في هذا النص. بينما تعمل جميع مولّدات نصوص لوريم إيبسوم على الإنترنت على إعادة تكرار مقاطع من نص لوريم إيبسوم نفسه عدة مرات بما تتطلبه الحاجة، يقوم مولّدنا هذا باستخدام كلمات من قاموس يحوي على أكثر من 200 كلمة لا تينية، مضاف إليها مجموعة من الجمل النموذجية، لتكوين نص لوريم إيبسوم ذو شكل منطقي قريب إلى النص الحقيقي. وبالتالي يكون النص الناتح خالي من التكرار، أو أي كلمات أو عبارات غير لائقة أو ما شابه. وهذا ما يجعله أول مولّد نص لوريم إيبسوم حقيقي على الإنترنت. هناك حقيقة مثبتة منذ زمن طويل وهي أن المحتوى المقروء لصفحة ما سيلهي القارئ عن التركيز على الشكل الخارجي للنص أو شكل توضع الفقرات في الصفحة التي يقرأها. ولذلك يتم استخدام طريقة لوريم إيبسوم لأنها تعطي توزيعاَ طبيعياَ -إلى حد ما- للأحرف عوضاً عن استخدام "هنا يوجد محتوى نصي، هنا يوجد محتوى نصي" فتجعلها تبدو (أي الأحرف) وكأنها نص مقروء. العديد من برامح النشر المكتبي وبرامح تحرير صفحات الويب تستخدم لوريم إيبسوم بشكل إفتراضي كنموذج عن النص، وإذا قمت بإدخال "lorem ipsum" في أي محرك بحث ستظهر العديد من المواقع الحديثة العهد في نتائج البحث. على مدى السنين ظهرت نسخ جديدة ومختلفة من نص لوريم إيبسوم، أحياناً عن طريق الصدفة، وأحياناً عن عمد كإدخال بعض العبارات الفكاهية إليها هنالك العديد من الأنواع المتوفرة لنصوص لوريم إيبسوم، ولكن الغالبية تم تعديلها بشكل ما عبر إدخال بعض النوادر أو الكلمات العشوائية إلى النص. إن كنت تريد أن تستخدم نص لوريم إيبسوم ما، عليك أن تتحقق أولاً أن ليس هناك أي كلمات أو عبارات محرجة أو غير لائقة مخبأة في هذا النص. بينما تعمل جميع مولّدات نصوص لوريم إيبسوم على الإنترنت على إعادة تكرار مقاطع من نص لوريم إيبسوم نفسه عدة مرات بما تتطلبه الحاجة، يقوم مولّدنا هذا باستخدام كلمات من قاموس يحوي على أكثر من 200 كلمة لا تينية، مضاف إليها مجموعة من الجمل النموذجية، لتكوين نص لوريم إيبسوم ذو شكل منطقي قريب إلى النص الحقيقي. وبالتالي يكون النص الناتح خالي من التكرار، أو أي كلمات أو عبارات غير لائقة أو ما شابه. وهذا ما يجعله أول مولّد نص لوريم إيبسوم حقيقي على الإنترنت. هناك حقيقة مثبتة منذ زمن طويل وهي أن المحتوى المقروء لصفحة ما سيلهي القارئ عن التركيز على الشكل الخارجي للنص أو شكل توضع الفقرات في الصفحة التي يقرأها. ولذلك يتم استخدام طريقة لوريم إيبسوم لأنها تعطي توزيعاَ طبيعياَ -إلى حد ما- للأحرف عوضاً عن استخدام "هنا يوجد محتوى نصي، هنا يوجد محتوى نصي" فتجعلها تبدو (أي الأحرف) وكأنها نص مقروء. العديد من برامح النشر المكتبي وبرامح تحرير صفحات الويب تستخدم لوريم إيبسوم بشكل إفتراضي كنموذج عن النص، وإذا قمت بإدخال "lorem ipsum" في أي محرك بحث ستظهر العديد من المواقع الحديثة العهد في نتائج البحث. على مدى السنين ظهرت نسخ جديدة ومختلفة من نص لوريم إيبسوم، أحياناً عن طريق الصدفة، وأحياناً عن عمد كإدخال بعض العبارات الفكاهية إليها </p>
          </div>
        </div>
      </div>
    </div>
@endsection
