@extends('dashboard::layouts.master')

@section('title', 'أمثلة النوافذ المنبثقة')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none">أمثلة</a>
    </li>
    <li class="breadcrumb-item active">النوافذ المنبثقة</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        <!-- Basic Modals -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-window"></i> نوافذ أساسية</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#basicModal">
                            <i class="bi bi-box-arrow-up-right"></i> نافذة أساسية
                        </button>
                        
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#successModal">
                            <i class="bi bi-check-circle"></i> نافذة نجاح
                        </button>
                        
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#warningModal">
                            <i class="bi bi-exclamation-triangle"></i> نافذة تحذير
                        </button>
                        
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#dangerModal">
                            <i class="bi bi-x-circle"></i> نافذة خطر
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sized Modals -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-arrows-angle-expand"></i> أحجام مختلفة</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#smallModal">
                            <i class="bi bi-arrows-angle-contract"></i> نافذة صغيرة
                        </button>
                        
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#largeModal">
                            <i class="bi bi-arrows-fullscreen"></i> نافذة كبيرة
                        </button>
                        
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#xlModal">
                            <i class="bi bi-aspect-ratio"></i> نافذة كبيرة جداً
                        </button>
                        
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#fullscreenModal">
                            <i class="bi bi-fullscreen"></i> نافذة ملء الشاشة
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Special Modals -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> نوافذ خاصة</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#formModal">
                            <i class="bi bi-file-earmark-text"></i> نافذة بنموذج
                        </button>
                        
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#scrollModal">
                            <i class="bi bi-arrows-vertical"></i> نافذة قابلة للتمرير
                        </button>
                        
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#centeredModal">
                            <i class="bi bi-align-center"></i> نافذة في المنتصف
                        </button>
                        
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#staticModal">
                            <i class="bi bi-lock"></i> نافذة ثابتة
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Confirmation Modals -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-question-circle"></i> نوافذ التأكيد</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="bi bi-trash"></i> تأكيد الحذف
                        </button>
                        
                        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#saveModal">
                            <i class="bi bi-save"></i> تأكيد الحفظ
                        </button>
                        
                        <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="bi bi-box-arrow-right"></i> تأكيد تسجيل الخروج
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Basic Modal -->
<div class="modal fade" id="basicModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">نافذة أساسية</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هذه نافذة منبثقة أساسية تحتوي على محتوى بسيط.</p>
                <p>يمكنك إضافة أي محتوى تريده هنا.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary">حفظ التغييرات</button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle"></i> نجاح</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                <h4 class="mt-3">تمت العملية بنجاح!</h4>
                <p class="text-muted">تم حفظ البيانات بنجاح في قاعدة البيانات.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">تم</button>
            </div>
        </div>
    </div>
</div>

<!-- Warning Modal -->
<div class="modal fade" id="warningModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> تحذير</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-exclamation-triangle text-warning" style="font-size: 4rem;"></i>
                <h4 class="mt-3">تحذير!</h4>
                <p class="text-muted">هذا الإجراء قد يؤثر على البيانات الموجودة.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-warning">متابعة</button>
            </div>
        </div>
    </div>
</div>

<!-- Danger Modal -->
<div class="modal fade" id="dangerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-x-circle"></i> خطر</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-x-circle text-danger" style="font-size: 4rem;"></i>
                <h4 class="mt-3">عملية خطرة!</h4>
                <p class="text-muted">هذا الإجراء لا يمكن التراجع عنه.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger">تأكيد</button>
            </div>
        </div>
    </div>
</div>

<!-- Small Modal -->
<div class="modal fade" id="smallModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">نافذة صغيرة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                محتوى النافذة الصغيرة
            </div>
        </div>
    </div>
</div>

<!-- Large Modal -->
<div class="modal fade" id="largeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">نافذة كبيرة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هذه نافذة كبيرة تحتوي على مساحة أكبر للمحتوى.</p>
                <p>يمكنك إضافة جداول، نماذج، أو أي محتوى آخر هنا.</p>
            </div>
        </div>
    </div>
</div>

<!-- Extra Large Modal -->
<div class="modal fade" id="xlModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">نافذة كبيرة جداً</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هذه نافذة كبيرة جداً مناسبة للمحتوى الكبير.</p>
            </div>
        </div>
    </div>
</div>

<!-- Fullscreen Modal -->
<div class="modal fade" id="fullscreenModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">نافذة ملء الشاشة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هذه نافذة تملأ الشاشة بالكامل.</p>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal -->
<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">نموذج في نافذة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الرسالة</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary" onclick="showToast('success', 'تم إرسال النموذج!')">إرسال</button>
            </div>
        </div>
    </div>
</div>

<!-- Scrollable Modal -->
<div class="modal fade" id="scrollModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">نافذة قابلة للتمرير</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @for($i = 1; $i <= 20; $i++)
                <p>هذا محتوى طويل - سطر {{ $i }}</p>
                @endfor
            </div>
        </div>
    </div>
</div>

<!-- Centered Modal -->
<div class="modal fade" id="centeredModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">نافذة في المنتصف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                هذه النافذة تظهر في منتصف الشاشة عمودياً.
            </div>
        </div>
    </div>
</div>

<!-- Static Modal -->
<div class="modal fade" id="staticModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">نافذة ثابتة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                لا يمكن إغلاق هذه النافذة بالنقر خارجها أو بزر Escape.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">فهمت</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-trash"></i> تأكيد الحذف</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف هذا العنصر؟</p>
                <p class="text-danger"><strong>تحذير:</strong> لا يمكن التراجع عن هذا الإجراء!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="showToast('success', 'تم الحذف بنجاح!')">
                    <i class="bi bi-trash"></i> حذف
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Save Confirmation Modal -->
<div class="modal fade" id="saveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-save"></i> تأكيد الحفظ</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل تريد حفظ التغييرات؟</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-success" data-bs-dismiss="modal" onclick="showToast('success', 'تم الحفظ بنجاح!')">
                    <i class="bi bi-save"></i> حفظ
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-box-arrow-right"></i> تأكيد تسجيل الخروج</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من تسجيل الخروج؟</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal" onclick="showToast('info', 'تم تسجيل الخروج')">
                    <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

