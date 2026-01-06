; (function ($) {
  function extensionsFromAccept(accept) {
    if (!accept) return 'jpg|jpeg|png|gif|webp|svg|bmp';
    accept = accept.toLowerCase();
    if (accept.includes('image/*')) return 'jpg|jpeg|png|gif|webp|svg|bmp';
    var map = { 'image/jpeg': 'jpg|jpeg', 'image/png': 'png', 'image/gif': 'gif', 'image/webp': 'webp', 'image/svg+xml': 'svg', 'image/bmp': 'bmp' };
    var all = [];
    accept.split(',').forEach(function (m) { m = m.trim(); if (map[m]) { all = all.concat(map[m].split('|')); } else if (m.startsWith('.')) { all.push(m.slice(1)); } });
    return (all.length ? all : ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']).join('|');
  }

  function addMethods() {
    $.validator.addMethod('saudiMobile', function (value) {
      if (!value) return true;
      var clean = (value || '').replace(/\D/g, '');
      return /^0?5[0-9]{8}$/.test(clean);
    }, 'رقم الجوال يجب أن يبدأ بـ 5 أو 05 ويتكون من 9 أو 10 أرقام');
    $.validator.addMethod('saudiCR', function (value) { if (!value) return true; return /^[0-9]{10}$/.test(value); }, 'رقم السجل التجاري يجب أن يكون 10 أرقام');
    $.validator.addMethod('saudiVAT', function (value) { if (!value) return true; return /^3[0-9]{14}$/.test(value); }, 'الرقم الضريبي يجب أن يكون 15 رقماً ويبدأ بـ 3');
    $.validator.addMethod('baladiyaLicense', function (value) { if (!value) return true; return /^[0-9]{8,12}$/.test(value); }, 'رقم رخصة البلدية بين 8 و 12 رقماً');
    $.validator.addMethod('accountNumber', function (value) { if (!value) return true; return /^[0-9]{8,20}$/.test(value); }, 'رقم الحساب بين 8 و 20 رقماً');
    $.validator.addMethod('saudiIBAN', function (value) { if (!value) return true; return /^SA[0-9]{22}$/i.test(value); }, 'رقم الآيبان يجب أن يبدأ بـ SA وبطول 24 حرفاً');
    $.validator.addMethod('afterField', function (value, element, selector) { var other = $(selector).val(); if (!value || !other) return true; return new Date(value) > new Date(other); }, 'التاريخ يجب أن يكون بعد التاريخ السابق');
    $.validator.addMethod('inList', function (value, element, list) { if (!value) return true; var arr = Array.isArray(list) ? list : ('' + list).split(',').map(function (v) { return v.trim(); }); if (Array.isArray(value)) { return value.every(function (v) { return arr.includes(v); }); } return arr.includes(value); }, 'اختيار غير صالح');
    $.validator.addMethod('filesize', function (value, element, maxBytes) { if (element.files && element.files.length > 0) { return element.files[0].size <= maxBytes; } return true; }, function (params) { var mb = Math.round(parseInt(params, 10) / (1024 * 1024)); return 'يجب أن يكون حجم الملف أقل من ' + mb + ' ميغابايت'; });
  }

  function buildRules($form) {
    var rules = {};
    $form.find('input, select, textarea').each(function () {
      var $el = $(this); var name = $el.attr('name'); if (!name) return;
      var isRequired = $el.prop('required') || $el.attr('aria-required') === 'true' || $el.data('required') === true || $el.data('required') === 'true';
      var type = ($el.attr('type') || '').toLowerCase(); var maxlength = $el.attr('maxlength');
      if (type === 'file') {
        var accept = $el.attr('accept'); var ext = extensionsFromAccept(accept);
        rules[name] = Object.assign({}, rules[name], { extension: ext });
        var maxMB = parseInt($el.data('maxSize')); if (!isNaN(maxMB)) { rules[name].filesize = maxMB * 1024 * 1024; }
        if (isRequired) { rules[name].required = true; }
      } else {
        if (isRequired) { rules[name] = Object.assign({}, rules[name], { required: true }); }
        if (maxlength) { rules[name] = Object.assign({}, rules[name], { maxlength: parseInt(maxlength, 10) }); }
        if (type === 'email') { rules[name] = Object.assign({}, rules[name], { email: true }); }
        if (name === 'phone') { rules[name] = Object.assign({}, rules[name], { saudiMobile: true }); }
        if (name === 'commercial_registration_number') { rules[name] = Object.assign({}, rules[name], { saudiCR: true }); }
        if (name === 'tax_number') { rules[name] = Object.assign({}, rules[name], { saudiVAT: true }); }
        if (name === 'municipality_license_number') { rules[name] = Object.assign({}, rules[name], { baladiyaLicense: true }); }
        if (name === 'account_number') { rules[name] = Object.assign({}, rules[name], { accountNumber: true }); }
        if (name === 'iban') { rules[name] = Object.assign({}, rules[name], { saudiIBAN: true }); }
        if (name === 'municipality_expiry_date') { rules[name] = Object.assign({}, rules[name], { afterField: '[name="municipality_issue_date"]' }); }
        if (name === 'commercial_expiry_date') { rules[name] = Object.assign({}, rules[name], { afterField: '[name="commercial_issue_date"]' }); }
        if (name === 'account_type') { rules[name] = Object.assign({}, rules[name], { inList: ['farm', 'factory', 'supplier'] }); }
        if (name === 'product_types[]') { rules[name] = Object.assign({}, rules[name], { inList: ['poultry_meat', 'eggs', 'organic'] }); }
      }
    });
    return rules;
  }

  function errorPlacer(error, element) {
    var name = element.attr('name'); var $form = element.closest('form');
    var $container = $form.find('[data-error-for="' + name + '"]').first();
    if ($container.length) { $container.html(error); return; }
    if (element.attr('type') === 'file') { error.appendTo(element.closest('.image-upload-wrapper')); return; }
    var feedback = element.closest('.col-md-6, .col-12, .form-group').find('.invalid-feedback');
    if (feedback.length) { feedback.first().html(error); } else { error.insertAfter(element); }
  }

  $(function () {
    addMethods();
    $('form[data-validated="true"]').each(function () {
      var $form = $(this); var rules = buildRules($form);
      var validator = $form.data('validator') || $form.validate({
        ignore: [], focusInvalid: false, errorElement: 'div', errorClass: 'invalid-feedback d-block', onsubmit: false,
        highlight: function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); if (el.type === 'file') { $(el).closest('.image-upload-wrapper').find('.image-upload-container').addClass('border-danger'); } },
        unhighlight: function (el) { $(el).removeClass('is-invalid').addClass('is-valid'); if (el.type === 'file') { $(el).closest('.image-upload-wrapper').find('.image-upload-container').removeClass('border-danger'); } },
        errorPlacement: errorPlacer,
        rules: rules,
        messages: {
          required: 'هذا الحقل مطلوب',
          maxlength: 'يجب ألا يزيد عن :count حرفاً',
          email: 'يرجى إدخال بريد إلكتروني صالح',
          extension: 'يجب أن يكون الملف من نوع صالح'
        }
      });
      $form.on('submit', function (e) { if (!validator.form()) { e.preventDefault(); e.stopPropagation(); } });
    });
    document.addEventListener('submit', function (e) { var form = e.target; if (form && form.matches('form[data-validated="true"]')) { var $f = $(form); var v = $f.data('validator') || $f.validate({ onsubmit: false }); if (!v.form()) { e.preventDefault(); e.stopPropagation(); } } }, true);
  });
})(jQuery);
