@extends('dashboard::layouts.master')

@section('title', 'إضافة مدير')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.admins.index') }}">المديرين</a></li>
    <li class="breadcrumb-item active">إضافة</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">إضافة مدير</h5>
        <a href="{{ route('dashboard.admins.index') }}" class="btn btn-outline-secondary">عودة للقائمة</a>
    </div>
    <div class="card-body">
        <form class="needs-validation" novalidate action="{{ route('dashboard.admins.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="الاسم" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">الجوال</label>
                    <input type="tel" name="phone" class="form-control tel-input" value="{{ old('phone') }}" placeholder="05XXXXXXXX" required data-country-code="{{ ltrim(old('country_code', '+966'), '+') }}">
                    <input type="hidden" name="country_code" value="{{ old('country_code', '+966') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="example@mail.com" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">المجموعة</label>
                    <select class="form-select" name="role" required>
                        <option value="">اختر مجموعة...</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">الحالة</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>نشط</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" name="password" class="form-control" placeholder="********" required>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">حفظ</button>
                <a href="{{ route('dashboard.admins.index') }}" class="btn btn-light">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
