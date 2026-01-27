@extends('dashboard::layouts.master')

@section('title', 'إضافة مدير')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.admins.index') }}">المديرين</a>
    </li>
    <li class="breadcrumb-item active">إضافة</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">إضافة مدير</h5>
        <a href="{{ route('dashboard.admins.index') }}" class="btn btn-outline-secondary">
            عودة للقائمة
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('dashboard.admins.store') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            <div class="row g-3">
                {{-- الاسم --}}
                <div class="col-md-6">
                    <label class="form-label">الاسم</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                {{-- الجوال --}}
                <div class="col-md-6">
                    <label class="form-label">الجوال</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-control tel-input"
                        value="{{ old('phone') }}"
                        placeholder="05XXXXXXXX"
                        required
                    >
                    <input type="hidden" name="country_code" value="+966">
                </div>

                {{-- البريد --}}
                <div class="col-md-6">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                {{-- المجموعة --}}
                <div class="col-md-6">
                    <label class="form-label">المجموعة</label>
                    <select name="role" class="form-select" required>
                        <option value="">اختر مجموعة...</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>
                                {{ $role }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- الحالة --}}
                <div class="col-md-6">
                    <label class="form-label">الحالة</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>نشط</option>
                        <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>

                {{-- كلمة المرور --}}
                <div class="col-md-6">
                    <label class="form-label">كلمة المرور</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                        minlength="6"
                    >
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


