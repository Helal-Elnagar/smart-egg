@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / تسجيل جديد')
@section('header')
    <header>
        <div class="top-header">
            <div class="container">
                <div class="nav-header">
                    <div class="img-logo">
                        <a href="#">
                            <img src="{{ asset('supplier/images/fav.png') }}" class="img-responsive" />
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
          <form data-validate action="{{ route('supplier.auth.register.step2.submit') }}" method="post" enctype="multipart/form-data">
            @csrf
            @if($errors->any())
              <div class="invalid-feedback d-block" style="margin-bottom:16px;">
                {{ $errors->first() }}
              </div>
            @endif
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> شعار المنشأة </label>
                <div class="upload__btn-box">
                  <label class="upload__btn">
                    <p class="upload-images">إضافة ملف</p>
                    <span class="file-name"></span>
                    <input type="file" name="logo" class="upload__inputfile" accept="image/*" data-rules="required">
                  </label>
                </div>
              </div>
              <div class="form-block">
                <label class="form-label"> رقم السجل التجاري </label>
                <div class="form-input-div">
                  <input type="text" name="commercial_registration_number" class="form-input-1" placeholder="  " data-rules="required|saudiCR">
                </div>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> صورة السجل التجاري </label>
                <div class="upload__btn-box">
                  <label class="upload__btn">
                    <p class="upload-images">إضافة ملف</p>
                    <span class="file-name"></span>
                    <input type="file" name="commercial_document" class="upload__inputfile" accept="image/*" data-rules="required">
                  </label>
                </div>
              </div>
              <div class="form-block">
                <label class="form-label"> تاريخ إصدار السجل التجاري </label>
                <div class="form-input-div date-div">
                  <input type="date" name="commercial_issue_date" class="form-input-1 date-input" placeholder="  " data-rules="required">
                </div>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> تاريخ إنتهاء السجل التجاري </label>
                <div class="form-input-div date-div">
                  <input type="date" name="commercial_expiry_date" class="form-input-1 date-input" placeholder="  " data-rules="required|afterField:commercial_issue_date">
                </div>
              </div>
              <div class="form-block">
                <label class="form-label"> الرقم الضريبي </label>
                <div class="form-input-div">
                  <input type="text" name="tax_number" class="form-input-1" placeholder="" data-rules="required|saudiVAT">
                </div>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> صورة من شهادة الضريبة </label>
                <div class="upload__btn-box">
                  <label class="upload__btn">
                    <p class="upload-images">إضافة ملف</p>
                    <span class="file-name"></span>
                    <input type="file" name="tax_certificate_image" class="upload__inputfile" accept="image/*" data-rules="required">
                  </label>
                </div>
              </div>
              <div class="form-block">
                <label class="form-label"> صورة من ملكية رقم الجوال </label>
                <div class="upload__btn-box">
                  <label class="upload__btn">
                    <p class="upload-images">إضافة ملف</p>
                    <span class="file-name"></span>
                    <input type="file" name="phone_ownership_image" class="upload__inputfile" accept="image/*" data-rules="required">
                  </label>
                </div>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> صورة من رخصة البلدية </label>
                <div class="upload__btn-box">
                  <label class="upload__btn">
                    <p class="upload-images">إضافة ملف</p>
                    <span class="file-name"></span>
                    <input type="file" name="municipality_license_image" class="upload__inputfile" accept="image/*" data-rules="required">
                  </label>
                </div>
              </div>
              <div class="form-block">
                <label class="form-label"> رقم رخصة البلدية </label>
                <div class="form-input-div">
                  <input type="text" name="municipality_license_number" class="form-input-1" placeholder="  " data-rules="required|baladiyaLicense">
                </div>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> تاريخ إصدار رخصة البلدية </label>
                <div class="form-input-div date-div">
                  <input type="date" name="municipality_issue_date" class="form-input-1 date-input" placeholder="  " data-rules="required">
                </div>
              </div>
              <div class="form-block">
                <label class="form-label"> تاريخ إنتهاء رخصة البلدية </label>
                <div class="form-input-div date-div">
                  <input type="date" name="municipality_expiry_date" class="form-input-1 date-input" placeholder="  " data-rules="required|afterField:municipality_issue_date">
                </div>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label"> المنطقة </label>
                <div class="form-input-div">
                  <i class="las la-angle-down arrow-icon"></i>
                  <select class="form-input-1" name="region_id" id="region_id" data-rules="required">
                    <option value="">المنطقة</option>
                    @foreach(($regions ?? []) as $region)
                      <option value="{{ $region->id }}" {{ old('region_id', $stepOne['region_id'] ?? null) == $region->id ? 'selected' : '' }}>{{ $region->name }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="form-block">
                <label class="form-label"> المدينة </label>
                <div class="form-input-div">
                  <i class="las la-angle-down arrow-icon"></i>
                  <select class="form-input-1" name="city_id" id="city_id" data-rules="required">
                    <option value="">المدينة</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="form-row">
              <label class="form-label"> الموقع على الخريطة </label>
              <div class="form-input-div map-input-div" style="cursor: pointer;" onclick="$('#mapModal').modal('show');">
                <button type="button" class="map-icon" data-toggle="modal" data-target="#mapModal" style="position:absolute; inset-inline-start:20px; top:50%; transform:translateY(-50%);">
                  <i class="las la-map"></i>
                </button>
                <input type="text" name="map_location" id="map_location" class="form-input-1" placeholder="اختر الموقع من الخريطة" data-rules="required" readonly style="cursor: pointer;">
              </div>
            </div>
            <label class="form-label"> بيانات الحساب البنكي </label>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label form-label-3"> اسم البنك </label>
                <div class="form-input-div ">
                  <input type="text" name="bank_name" class="form-input-1 date-input" placeholder="  " data-rules="required">
                </div>
              </div>
              <div class="form-block">
                <label class="form-label form-label-3"> اسم المستفيد </label>
                <div class="form-input-div">
                  <input type="text" name="beneficiary_name" class="form-input-1 date-input" placeholder="  " data-rules="required">
                </div>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-block">
                <label class="form-label form-label-3"> رقم الحساب </label>
                <div class="form-input-div ">
                  <input type="text" name="account_number" class="form-input-1 date-input" placeholder="  " data-rules="required|accountNumber">
                </div>
              </div>
              <div class="form-block">
                <label class="form-label form-label-3"> رقم الايبان </label>
                <div class="form-input-div">
                  <input type="text" name="iban" class="form-input-1 date-input" placeholder="  " data-rules="required|saudiIBAN">
                </div>
              </div>
            </div>
            <button type="submit" class="submit-btn"> تسجيل </button>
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
    <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="mapModalLabel">اختيار الموقع على الخريطة</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div id="leaflet-map" style="width: 100%; height: 500px;"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
          </div>
        </div>
      </div>
    </div>
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
  .map-input-div{ display:block; width:100%; }
</style>
@endpush
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  const regionSelect = document.getElementById('region_id');
  const citySelect = document.getElementById('city_id');
  const citiesUrl = '{{ url('api/cities') }}';
  const preselectedCityId = '{{ old('city_id', $stepOne['city_id'] ?? '') }}';
  let citiesPage = 1;
  let citiesHasMore = false;
  document.querySelectorAll('.upload__inputfile').forEach(function(inp){
    inp.addEventListener('change', function(){
      const nameSpan = inp.closest('.upload__btn').querySelector('.file-name');
      if(nameSpan){ nameSpan.textContent = inp.files && inp.files[0] ? inp.files[0].name : ''; }
    });
  });
  if (regionSelect.value) {
    setTimeout(function(){ loadCities(regionSelect.value); }, 0);
  }
  function appendLoadMoreOption(){
    const moreOpt = document.createElement('option');
    moreOpt.value = '__load_more__';
    moreOpt.textContent = 'تحميل المزيد...';
    citySelect.appendChild(moreOpt);
  }
  async function loadCities(regionId, reset = true){
    if (reset) {
      citySelect.innerHTML = '<option value="">المدينة</option>';
      citiesPage = 1;
      citiesHasMore = false;
    }
    if(!regionId){ return; }
    try{
      const url = `${citiesUrl}?region_id=${encodeURIComponent(regionId)}&per_page=50&page=${citiesPage}`;
      const res = await fetch(url);
      const json = await res.json();
      const payload = Array.isArray(json) ? { cities: json, has_more: false } : (json?.data ?? json);
      const list = payload?.cities ?? [];
      list.forEach(function(item){
        const opt = document.createElement('option');
        opt.value = item.id;
        opt.textContent = item.name || (item.translation && item.translation.name) || 'المدينة';
        if (preselectedCityId && String(preselectedCityId) === String(opt.value)) { opt.selected = true; }
        citySelect.appendChild(opt);
      });
      citiesHasMore = !!payload?.has_more;
      const nextPage = payload?.next_page;
      if (citiesHasMore && nextPage) {
        citiesPage = nextPage;
        appendLoadMoreOption();
      }
    } catch(_) {
      citySelect.innerHTML = '<option value="">المدينة</option>';
    }
  }
  regionSelect.addEventListener('change', function(){
    loadCities(regionSelect.value, true);
    if (window.TaraValidator) {
      try {
        window.TaraValidator.validateField(regionSelect);
        window.TaraValidator.updateSubmitButton(regionSelect.form);
      } catch(e) {}
    }
  });
  citySelect.addEventListener('change', function(e){
    if (citySelect.value === '__load_more__') {
      e.preventDefault();
      // remove the sentinel before loading next chunk
      const idx = Array.from(citySelect.options).findIndex(o => o.value === '__load_more__');
      if (idx >= 0) { citySelect.remove(idx); }
      // load next page and reopen dropdown
      loadCities(regionSelect.value, false).then(function(){
        citySelect.focus();
        try { citySelect.dispatchEvent(new MouseEvent('mousedown', { bubbles: true })); } catch(_) {}
      });
    }
  });
  let mapInst;
  $('#mapModal').on('shown.bs.modal', function(){
    if(!mapInst){
      mapInst = L.map('leaflet-map').setView([24.7136, 46.6753], 6);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(mapInst);
      let marker;
      mapInst.on('click', function(e){
        const latlng = e.latlng.lat.toFixed(6)+','+e.latlng.lng.toFixed(6);
        const mapInput = document.getElementById('map_location');
        mapInput.value = latlng;
        try {
          mapInput.dispatchEvent(new Event('input', { bubbles: true }));
          mapInput.dispatchEvent(new Event('blur', { bubbles: true }));
        } catch(_) {}
        if (window.TaraValidator) {
          try {
            window.TaraValidator.validateField(mapInput);
            window.TaraValidator.updateSubmitButton(mapInput.form);
          } catch(e) {}
        }
        if(marker){ marker.setLatLng(e.latlng); } else { marker = L.marker(e.latlng).addTo(mapInst); }
      });
    } else {
      mapInst.invalidateSize();
    }
  });
  citySelect.addEventListener('change', function(){
    if (window.TaraValidator) {
      try {
        window.TaraValidator.validateField(citySelect);
        window.TaraValidator.updateSubmitButton(citySelect.form);
      } catch(e) {}
    }
  });
</script>
@endpush
@endsection
