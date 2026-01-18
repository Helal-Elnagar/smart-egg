@extends('dashboard::layouts.master')

@section('title', 'تعديل مدير')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.admins.index') }}">المديرين</a>
    </li>
    <li class="breadcrumb-item active">تعديل</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">تعديل مدير #{{ $admin->id }}</h5>
        <a href="{{ route('dashboard.admins.index') }}" class="btn btn-outline-secondary">
            عودة للقائمة
        </a>
    </div>

    <div class="card-body">
        <form
            class="needs-validation"
            novalidate
            action="{{ route('dashboard.admins.update', $admin->id) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="row g-3">
                {{-- الاسم --}}
                <div class="col-md-6">
                    <label class="form-label">الاسم</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $admin->name) }}"
                        required
                    >
                </div>

                {{-- الجوال (🇸🇦 فقط) --}}
                <div class="col-md-6">
                    <label class="form-label">الجوال</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', $admin->phone) }}"
                        placeholder="05XXXXXXXX"
                        required
                    >
                    <input type="hidden" name="country_code" value="+966">
                </div>

                {{-- البريد الإلكتروني --}}
                <div class="col-md-6">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $admin->email) }}"
                        required
                    >
                </div>

                {{-- المجموعة --}}
                <div class="col-md-6">
                    <label class="form-label">المجموعة</label>
                    <select name="role" class="form-select" required>
                        <option value="">اختر مجموعة...</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}"
                                {{ old('role', $admin->roles->first()?->name) == $role ? 'selected' : '' }}>
                                {{ $role }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- الحالة --}}
                <div class="col-md-6">
                    <label class="form-label">الحالة</label>
                    <select name="is_active" class="form-select">
                        <option value="1"
                            {{ old('is_active', $admin->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                            نشط
                        </option>
                        <option value="0"
                            {{ old('is_active', $admin->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                            غير نشط
                        </option>
                    </select>
                </div>

                {{-- كلمة المرور --}}
                <div class="col-md-6">
                    <label class="form-label">كلمة المرور (اختياري)</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="********"
                    >
                    <small class="text-muted">
                        اتركها فارغة إذا لا تريد تغييرها
                    </small>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">تحديث</button>
                <a href="{{ route('dashboard.admins.index') }}" class="btn btn-light">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css"
/>
<style>
    .iti {
        width: 100%;
        position: relative;
    }

    .iti__flag-container {
        left: 0;
        right: auto;
    }

    .iti input {
        padding-left: 80px;
        text-align: right;
        direction: ltr;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>

<script>
    const phoneInput = document.querySelector("#phone");

    window.intlTelInput(phoneInput, {
        initialCountry: "sa",      
        onlyCountries: ["sa"],     
        allowDropdown: false,      
        separateDialCode: true,    
        nationalMode: true
    });
</script>
@endpush
