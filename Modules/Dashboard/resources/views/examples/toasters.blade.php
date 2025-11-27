@extends('dashboard::layouts.master')

@section('title', 'أمثلة الإشعارات (Toasts)')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none">أمثلة</a>
    </li>
    <li class="breadcrumb-item active">الإشعارات (Toasts)</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        <!-- Toastr Notifications -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-bell"></i> إشعارات Toastr</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">انقر على الأزرار لعرض أنواع مختلفة من الإشعارات</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-success" onclick="toastr.success('تمت العملية بنجاح!', 'نجاح')">
                            <i class="bi bi-check-circle"></i> إشعار نجاح
                        </button>
                        
                        <button class="btn btn-danger" onclick="toastr.error('حدث خطأ ما!', 'خطأ')">
                            <i class="bi bi-x-circle"></i> إشعار خطأ
                        </button>
                        
                        <button class="btn btn-warning" onclick="toastr.warning('يرجى الانتباه!', 'تحذير')">
                            <i class="bi bi-exclamation-triangle"></i> إشعار تحذير
                        </button>
                        
                        <button class="btn btn-info" onclick="toastr.info('معلومة مفيدة', 'معلومة')">
                            <i class="bi bi-info-circle"></i> إشعار معلومة
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap Toasts -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-chat-square-text"></i> إشعارات Bootstrap</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">إشعارات Bootstrap الأصلية</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" onclick="showBootstrapToast('primary')">
                            <i class="bi bi-info-circle"></i> إشعار أساسي
                        </button>
                        
                        <button class="btn btn-success" onclick="showBootstrapToast('success')">
                            <i class="bi bi-check-circle"></i> إشعار نجاح
                        </button>
                        
                        <button class="btn btn-danger" onclick="showBootstrapToast('danger')">
                            <i class="bi bi-x-circle"></i> إشعار خطر
                        </button>
                        
                        <button class="btn btn-warning" onclick="showBootstrapToast('warning')">
                            <i class="bi bi-exclamation-triangle"></i> إشعار تحذير
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Toastr Options -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> خيارات متقدمة</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">إشعارات مع خيارات مخصصة</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary" onclick="showPersistentToast()">
                            <i class="bi bi-pin"></i> إشعار دائم (بدون مؤقت)
                        </button>
                        
                        <button class="btn btn-outline-success" onclick="showProgressToast()">
                            <i class="bi bi-hourglass-split"></i> إشعار مع شريط تقدم
                        </button>
                        
                        <button class="btn btn-outline-warning" onclick="showClickableToast()">
                            <i class="bi bi-hand-index"></i> إشعار قابل للنقر
                        </button>
                        
                        <button class="btn btn-outline-danger" onclick="showLongToast()">
                            <i class="bi bi-clock"></i> إشعار طويل (10 ثواني)
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Position Options -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-arrows-move"></i> مواضع مختلفة</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">اختر موضع ظهور الإشعار</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-secondary" onclick="showToastPosition('toast-top-right')">
                            <i class="bi bi-arrow-up-right"></i> أعلى اليمين
                        </button>
                        
                        <button class="btn btn-outline-secondary" onclick="showToastPosition('toast-top-left')">
                            <i class="bi bi-arrow-up-left"></i> أعلى اليسار
                        </button>
                        
                        <button class="btn btn-outline-secondary" onclick="showToastPosition('toast-bottom-right')">
                            <i class="bi bi-arrow-down-right"></i> أسفل اليمين
                        </button>
                        
                        <button class="btn btn-outline-secondary" onclick="showToastPosition('toast-bottom-left')">
                            <i class="bi bi-arrow-down-left"></i> أسفل اليسار
                        </button>
                        
                        <button class="btn btn-outline-secondary" onclick="showToastPosition('toast-top-center')">
                            <i class="bi bi-arrow-up"></i> أعلى الوسط
                        </button>
                        
                        <button class="btn btn-outline-secondary" onclick="showToastPosition('toast-bottom-center')">
                            <i class="bi bi-arrow-down"></i> أسفل الوسط
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Multiple Toasts -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-stack"></i> إشعارات متعددة</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">عرض عدة إشعارات في نفس الوقت</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-secondary" onclick="showMultipleToasts()">
                            <i class="bi bi-layers"></i> عرض 5 إشعارات
                        </button>
                        
                        <button class="btn btn-outline-danger" onclick="toastr.clear()">
                            <i class="bi bi-x-lg"></i> مسح جميع الإشعارات
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Styled Toasts -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-palette"></i> إشعارات مخصصة</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">إشعارات بتصاميم مخصصة</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-dark" onclick="showCustomToast()">
                            <i class="bi bi-stars"></i> إشعار مخصص
                        </button>
                        
                        <button class="btn btn-outline-dark" onclick="showImageToast()">
                            <i class="bi bi-image"></i> إشعار مع أيقونة
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Toast Container -->
<div class="toast-container position-fixed top-0 start-0 p-3" id="toastContainer"></div>

@endsection

@push('scripts')
<script>
    // Show Bootstrap Toast
    function showBootstrapToast(type) {
        const colors = {
            'primary': { bg: 'bg-primary', icon: 'bi-info-circle', title: 'معلومة', message: 'هذا إشعار أساسي' },
            'success': { bg: 'bg-success', icon: 'bi-check-circle', title: 'نجاح', message: 'تمت العملية بنجاح!' },
            'danger': { bg: 'bg-danger', icon: 'bi-x-circle', title: 'خطأ', message: 'حدث خطأ ما!' },
            'warning': { bg: 'bg-warning text-dark', icon: 'bi-exclamation-triangle', title: 'تحذير', message: 'يرجى الانتباه!' }
        };
        
        const config = colors[type];
        const toastHtml = `
            <div class="toast align-items-center ${config.bg} text-white border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi ${config.icon}"></i> <strong>${config.title}:</strong> ${config.message}
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        const container = document.getElementById('toastContainer');
        container.insertAdjacentHTML('beforeend', toastHtml);
        const toastElement = container.lastElementChild;
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
        
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    // Show Persistent Toast
    function showPersistentToast() {
        toastr.options.timeOut = 0;
        toastr.options.extendedTimeOut = 0;
        toastr.info('هذا الإشعار لن يختفي تلقائياً. انقر على X لإغلاقه.', 'إشعار دائم');
        // Reset options
        setTimeout(() => {
            toastr.options.timeOut = 5000;
            toastr.options.extendedTimeOut = 1000;
        }, 100);
    }

    // Show Progress Toast
    function showProgressToast() {
        toastr.options.progressBar = true;
        toastr.success('جاري تحميل البيانات...', 'تقدم العملية');
    }

    // Show Clickable Toast
    function showClickableToast() {
        toastr.options.onclick = function() {
            alert('تم النقر على الإشعار!');
        };
        toastr.info('انقر على هذا الإشعار', 'إشعار قابل للنقر');
        setTimeout(() => {
            toastr.options.onclick = null;
        }, 100);
    }

    // Show Long Toast
    function showLongToast() {
        toastr.options.timeOut = 10000;
        toastr.warning('هذا الإشعار سيبقى لمدة 10 ثواني', 'إشعار طويل');
        setTimeout(() => {
            toastr.options.timeOut = 5000;
        }, 100);
    }

    // Show Toast at Different Position
    function showToastPosition(position) {
        const oldPosition = toastr.options.positionClass;
        toastr.options.positionClass = position;
        toastr.success('الإشعار في موضع: ' + position.replace('toast-', ''), 'موضع مخصص');
        setTimeout(() => {
            toastr.options.positionClass = oldPosition;
        }, 100);
    }

    // Show Multiple Toasts
    function showMultipleToasts() {
        toastr.success('الإشعار الأول', 'نجاح 1');
        setTimeout(() => toastr.info('الإشعار الثاني', 'معلومة 2'), 200);
        setTimeout(() => toastr.warning('الإشعار الثالث', 'تحذير 3'), 400);
        setTimeout(() => toastr.error('الإشعار الرابع', 'خطأ 4'), 600);
        setTimeout(() => toastr.success('الإشعار الخامس', 'نجاح 5'), 800);
    }

    // Show Custom Toast
    function showCustomToast() {
        toastr.options.closeButton = true;
        toastr.options.progressBar = true;
        toastr.options.timeOut = 7000;
        toastr.success(
            'هذا إشعار مخصص بتصميم خاص وخيارات متقدمة!<br><small>يمكنك تخصيص كل شيء</small>',
            '<i class="bi bi-stars"></i> إشعار مميز'
        );
        setTimeout(() => {
            toastr.options.timeOut = 5000;
        }, 100);
    }

    // Show Image Toast
    function showImageToast() {
        toastr.success(
            '<div class="d-flex align-items-center"><i class="bi bi-check-circle-fill me-2" style="font-size: 2rem;"></i><div>تم حفظ البيانات بنجاح في قاعدة البيانات</div></div>',
            'عملية ناجحة'
        );
    }
</script>
@endpush

