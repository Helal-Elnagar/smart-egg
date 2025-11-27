@extends('dashboard::layouts.master')

@section('title', 'أمثلة النماذج')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none">أمثلة</a>
    </li>
    <li class="breadcrumb-item active">النماذج</li>
@endsection

@section('page-tools')
    <button type="button" class="btn btn-primary" onclick="showToast('success', 'تم حفظ النموذج بنجاح!')">
        <i class="bi bi-check-circle"></i> اختبار Toast
    </button>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        <!-- Basic Form -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> نموذج أساسي</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" placeholder="أدخل الاسم الكامل" required>
                            <div class="form-text">يرجى إدخال الاسم الثلاثي على الأقل</div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" placeholder="example@domain.com">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">رقم الجوال</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                <input type="tel" class="form-control" id="phone" placeholder="05xxxxxxxx">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">كلمة المرور</label>
                            <input type="password" class="form-control" id="password" placeholder="••••••••">
                        </div>

                        <div class="mb-3">
                            <label for="gender" class="form-label">الجنس</label>
                            <select class="form-select" id="gender">
                                <option selected disabled>اختر الجنس</option>
                                <option value="male">ذكر</option>
                                <option value="female">أنثى</option>
                            </select>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms">
                            <label class="form-check-label" for="terms">
                                أوافق على الشروط والأحكام
                            </label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> إرسال
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise"></i> إعادة تعيين
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Advanced Form -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-sliders"></i> نموذج متقدم</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="select2" class="form-label">اختيار متعدد (Select2)</label>
                            <select class="form-select select2" id="select2" multiple>
                                <option value="1">الخيار الأول</option>
                                <option value="2">الخيار الثاني</option>
                                <option value="3">الخيار الثالث</option>
                                <option value="4">الخيار الرابع</option>
                                <option value="5">الخيار الخامس</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="datepicker" class="form-label">التاريخ</label>
                            <input type="text" class="form-control datepicker" id="datepicker" placeholder="اختر التاريخ">
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">رفع ملف</label>
                            <input class="form-control" type="file" id="file">
                        </div>

                        <div class="mb-3">
                            <label for="range" class="form-label">المدى (Range)</label>
                            <input type="range" class="form-range" id="range" min="0" max="100" value="50">
                            <div class="d-flex justify-content-between">
                                <small>0</small>
                                <small>50</small>
                                <small>100</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="color" class="form-label">اختيار اللون</label>
                            <input type="color" class="form-control form-control-color" id="color" value="#0d6efd">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الحالة</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="status" checked>
                                <label class="form-check-label" for="status">
                                    نشط
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="textarea" class="form-label">الوصف</label>
                            <textarea class="form-control" id="textarea" rows="3" placeholder="أدخل الوصف هنا..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> حفظ البيانات
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Floating Labels Form -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-input-cursor-text"></i> نموذج بعناوين عائمة</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="floatingName" placeholder="الاسم">
                            <label for="floatingName">الاسم الكامل</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="floatingEmail" placeholder="name@example.com">
                            <label for="floatingEmail">البريد الإلكتروني</label>
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-select" id="floatingSelect">
                                <option selected>اختر...</option>
                                <option value="1">الخيار 1</option>
                                <option value="2">الخيار 2</option>
                                <option value="3">الخيار 3</option>
                            </select>
                            <label for="floatingSelect">القسم</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" placeholder="اترك تعليقاً هنا" id="floatingTextarea" style="height: 100px"></textarea>
                            <label for="floatingTextarea">التعليقات</label>
                        </div>

                        <button type="submit" class="btn btn-info w-100">
                            <i class="bi bi-save"></i> حفظ
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Validation Form -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-shield-check"></i> نموذج مع التحقق</h5>
                </div>
                <div class="card-body">
                    <form class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="validationName" class="form-label">الاسم</label>
                            <input type="text" class="form-control" id="validationName" required>
                            <div class="valid-feedback">
                                يبدو جيداً!
                            </div>
                            <div class="invalid-feedback">
                                يرجى إدخال الاسم.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="validationEmail" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="validationEmail" required>
                            <div class="invalid-feedback">
                                يرجى إدخال بريد إلكتروني صحيح.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="validationAge" class="form-label">العمر</label>
                            <input type="number" class="form-control" id="validationAge" min="18" max="100" required>
                            <div class="invalid-feedback">
                                يجب أن يكون العمر بين 18 و 100.
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="validationCheck" required>
                                <label class="form-check-label" for="validationCheck">
                                    أوافق على الشروط والأحكام
                                </label>
                                <div class="invalid-feedback">
                                    يجب الموافقة قبل الإرسال.
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-warning w-100" type="submit">
                            <i class="bi bi-check2-square"></i> إرسال النموذج
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Form validation
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                } else {
                    event.preventDefault()
                    showToast('success', 'تم التحقق من النموذج بنجاح!', 'نجاح');
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
@endpush

