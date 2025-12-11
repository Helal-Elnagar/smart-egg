@extends('dashboard::layouts.master')

@section('title', 'لوحة التحكم')

@section('breadcrumb')
    <li class="breadcrumb-item active">لوحة التحكم</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Welcome Message -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm welcome-card">
                <div class="card-body p-4">
                    <h3 class="mb-2 fw-bold">
                        <i class="bi bi-emoji-smile me-2"></i>
                        مرحباً بك، المدير!
                    </h3>
                    <p class="mb-0" style="opacity: 0.95;">
                        <i class="bi bi-calendar3 me-2"></i>
                        <span id="currentDate"></span>
                    </p>
                </div>  
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Users Card -->
        {{-- <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">المستخدمين</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['users'] ?? 0 }}</h3>
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> 12% من الشهر الماضي
                            </small>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-people text-primary fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('dashboard.users.index') }}" class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-eye me-1"></i> عرض التفاصيل
                    </a>
                </div>
            </div>
        </div> --}}

        <!-- Admins Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">المديرين</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['admins'] ?? 0 }}</h3>
                            <small class="text-info">
                                <i class="bi bi-dash"></i> بدون تغيير
                            </small>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-person-badge text-success fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('dashboard.admins.index') }}" class="btn btn-sm btn-outline-success w-100">
                        <i class="bi bi-eye me-1"></i> عرض التفاصيل
                    </a>
                </div>
            </div>
        </div>

        <!-- Messages Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">الرسائل</p>
                            <h3 class="mb-0 fw-bold">{{ $stats['messages'] ?? 0 }}</h3>
                            <small class="text-warning">
                                <i class="bi bi-exclamation-circle"></i> {{ $stats['messages'] ?? 0 }} جديد
                            </small>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-envelope text-warning fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('dashboard.contact') }}" class="btn btn-sm btn-outline-warning w-100">
                        <i class="bi bi-eye me-1"></i> عرض التفاصيل
                    </a>
                </div>
            </div>
        </div>

        <!-- Revenue Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">الإيرادات</p>
                            <h3 class="mb-0 fw-bold">{{ number_format($stats['revenue'] ?? 0) }} ر.س</h3>
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> 8% من الشهر الماضي
                            </small>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-currency-dollar text-danger fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('dashboard.payments') }}" class="btn btn-sm btn-outline-danger w-100">
                        <i class="bi bi-eye me-1"></i> عرض التفاصيل
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Stats -->
    <div class="row g-4">
        <!-- Recent Activity -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-clock-history me-2 text-primary"></i>
                        النشاطات الأخيرة
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead style="background-color: #f8f9fa;">
                                <tr>
                                    <th class="fw-bold text-dark py-3 px-4">النشاط</th>
                                    <th class="fw-bold text-dark py-3 px-4">المستخدم</th>
                                    <th class="fw-bold text-dark py-3 px-4">التاريخ</th>
                                    <th class="fw-bold text-dark py-3 px-4">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="px-4">
                                        <i class="bi bi-person-plus text-success me-2"></i>
                                        <span class="text-dark">إضافة مستخدم جديد</span>
                                    </td>
                                    <td class="px-4 text-dark">أحمد محمد</td>
                                    <td class="px-4 text-muted">منذ 5 دقائق</td>
                                    <td class="px-4"><span class="badge bg-success">مكتمل</span></td>
                                </tr>
                                <tr>
                                    <td class="px-4">
                                        <i class="bi bi-pencil text-primary me-2"></i>
                                        <span class="text-dark">تعديل بيانات المدير</span>
                                    </td>
                                    <td class="px-4 text-dark">محمد علي</td>
                                    <td class="px-4 text-muted">منذ 15 دقيقة</td>
                                    <td class="px-4"><span class="badge bg-primary">مكتمل</span></td>
                                </tr>
                                <tr>
                                    <td class="px-4">
                                        <i class="bi bi-trash text-danger me-2"></i>
                                        <span class="text-dark">حذف رسالة</span>
                                    </td>
                                    <td class="px-4 text-dark">سعد أحمد</td>
                                    <td class="px-4 text-muted">منذ 30 دقيقة</td>
                                    <td class="px-4"><span class="badge bg-danger">محذوف</span></td>
                                </tr>
                                <tr>
                                    <td class="px-4">
                                        <i class="bi bi-file-earmark-text text-info me-2"></i>
                                        <span class="text-dark">إضافة صفحة جديدة</span>
                                    </td>
                                    <td class="px-4 text-dark">خالد سعيد</td>
                                    <td class="px-4 text-muted">منذ ساعة</td>
                                    <td class="px-4"><span class="badge bg-info">مكتمل</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-bar-chart me-2"></i>
                        إحصائيات سريعة
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">المستخدمين النشطين</span>
                            <strong class="text-success">85%</strong>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 85%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">المعاملات المكتملة</span>
                            <strong class="text-primary">70%</strong>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: 70%"></div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">الرسائل المقروءة</span>
                            <strong class="text-warning">60%</strong>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 60%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Display current date in Arabic
    function displayCurrentDate() {
        const days = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];
        const months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];

        const now = new Date();
        const dayName = days[now.getDay()];
        const day = now.getDate();
        const month = months[now.getMonth()];
        const year = now.getFullYear();

        const dateString = `${dayName}، ${day} ${month} ${year}`;
        document.getElementById('currentDate').textContent = dateString;
    }

    // Call on page load
    displayCurrentDate();
</script>
@endpush
