@extends('dashboard::layouts.master')

@section('title', 'أمثلة الجداول')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none">أمثلة</a>
    </li>
    <li class="breadcrumb-item active">الجداول</li>
@endsection

@section('page-tools')
    <button type="button" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> إضافة جديد
    </button>
    <button type="button" class="btn btn-outline-primary">
        <i class="bi bi-download"></i> تصدير
    </button>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        <!-- Basic Table -->
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-table"></i> جدول أساسي</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الدور</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>أحمد محمد</td>
                                    <td>ahmed@example.com</td>
                                    <td><span class="badge bg-primary">مدير</span></td>
                                    <td><span class="badge bg-success">نشط</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="عرض">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="تعديل">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="حذف">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>فاطمة علي</td>
                                    <td>fatima@example.com</td>
                                    <td><span class="badge bg-info">محرر</span></td>
                                    <td><span class="badge bg-success">نشط</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-info"><i class="bi bi-eye"></i></button>
                                        <button class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>خالد سعيد</td>
                                    <td>khaled@example.com</td>
                                    <td><span class="badge bg-secondary">مستخدم</span></td>
                                    <td><span class="badge bg-warning">معلق</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-info"><i class="bi bi-eye"></i></button>
                                        <button class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>سارة أحمد</td>
                                    <td>sara@example.com</td>
                                    <td><span class="badge bg-info">محرر</span></td>
                                    <td><span class="badge bg-danger">محظور</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-info"><i class="bi bi-eye"></i></button>
                                        <button class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Striped Table -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> جدول مخطط</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>المنتج</th>
                                <th>السعر</th>
                                <th>الكمية</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>منتج 1</td>
                                <td>100 ريال</td>
                                <td>50</td>
                            </tr>
                            <tr>
                                <td>منتج 2</td>
                                <td>200 ريال</td>
                                <td>30</td>
                            </tr>
                            <tr>
                                <td>منتج 3</td>
                                <td>150 ريال</td>
                                <td>75</td>
                            </tr>
                            <tr>
                                <td>منتج 4</td>
                                <td>300 ريال</td>
                                <td>20</td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th>الإجمالي</th>
                                <th>750 ريال</th>
                                <th>175</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Small Table -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-grid-3x3"></i> جدول صغير</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>التاريخ</th>
                                <th>العملية</th>
                                <th>المبلغ</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>2025-10-30</td>
                                <td>شراء</td>
                                <td class="text-danger">-500 ريال</td>
                                <td><span class="badge bg-success">مكتمل</span></td>
                            </tr>
                            <tr>
                                <td>2025-10-29</td>
                                <td>إيداع</td>
                                <td class="text-success">+1000 ريال</td>
                                <td><span class="badge bg-success">مكتمل</span></td>
                            </tr>
                            <tr>
                                <td>2025-10-28</td>
                                <td>سحب</td>
                                <td class="text-danger">-200 ريال</td>
                                <td><span class="badge bg-warning">قيد المعالجة</span></td>
                            </tr>
                            <tr>
                                <td>2025-10-27</td>
                                <td>شراء</td>
                                <td class="text-danger">-350 ريال</td>
                                <td><span class="badge bg-danger">ملغي</span></td>
                            </tr>
                            <tr>
                                <td>2025-10-26</td>
                                <td>إيداع</td>
                                <td class="text-success">+750 ريال</td>
                                <td><span class="badge bg-success">مكتمل</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- DataTable -->
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-database"></i> جدول بيانات متقدم (DataTable)</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover data-table">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>القسم</th>
                                <th>المدينة</th>
                                <th>تاريخ التسجيل</th>
                                <th>الراتب</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i = 1; $i <= 50; $i++)
                            <tr>
                                <td>{{ $i }}</td>
                                <td>موظف {{ $i }}</td>
                                <td>{{ ['المبيعات', 'التسويق', 'التطوير', 'الموارد البشرية', 'المالية'][rand(0, 4)] }}</td>
                                <td>{{ ['الرياض', 'جدة', 'الدمام', 'مكة', 'المدينة'][rand(0, 4)] }}</td>
                                <td>{{ date('Y-m-d', strtotime('-' . rand(1, 365) . ' days')) }}</td>
                                <td>{{ number_format(rand(5000, 20000), 0) }} ريال</td>
                                <td>
                                    @php
                                        $statuses = [
                                            ['text' => 'نشط', 'class' => 'success'],
                                            ['text' => 'معلق', 'class' => 'warning'],
                                            ['text' => 'محظور', 'class' => 'danger']
                                        ];
                                        $status = $statuses[rand(0, 2)];
                                    @endphp
                                    <span class="badge bg-{{ $status['class'] }}">{{ $status['text'] }}</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button class="btn btn-outline-info" onclick="showToast('info', 'عرض الموظف #{{ $i }}')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning" onclick="showToast('warning', 'تعديل الموظف #{{ $i }}')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" onclick="if(confirmDelete()) showToast('success', 'تم حذف الموظف #{{ $i }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

