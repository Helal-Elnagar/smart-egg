@extends('dashboard::layouts.master')

@section('title', __('الملف الشخصي'))

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('الملف الشخصي') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
       
        <div class="card-body">
            <form action="{{ route('dashboard.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('الاسم') }}</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" placeholder="{{ __('الاسم') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('الجوال') }}</label>
                        <input type="tel" name="phone" class="form-control tel-input" value="{{ old('phone', $admin->phone) }}" placeholder="05XXXXXXXX" required data-country-code="{{ ltrim(old('country_code', $admin->country_code ?? '+966'), '+') }}">
                        <input type="hidden" name="country_code" value="{{ old('country_code', $admin->country_code ?? '+966') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('البريد الإلكتروني') }}</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" placeholder="example@mail.com" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">{{ __('كلمة المرور (اختياري)') }}</label>
                        <input type="password" name="password" class="form-control" placeholder="********">
                        <small class="text-muted">{{ __('اتركها فارغة إذا لا تريد تغييرها') }}</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('تأكيد كلمة المرور') }}</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="********">
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('تحديث') }}</button>
                    <a href="{{ route('dashboard.index') }}" class="btn btn-light">{{ __('إلغاء') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
