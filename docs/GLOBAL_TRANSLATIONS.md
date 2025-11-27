# Global Translation System

## Overview

The application now uses a centralized JSON-based translation system where:
- **Keys are in English** (e.g., "Created Successfully")
- **Values are in Arabic** (e.g., "تم الإنشاء بنجاح")
- **No need for module-specific language files**
- **Use `__('key')` to get translations**

## File Structure

```
lang/
├── ar.json          # Arabic translations (key: English, value: Arabic)
└── en.json          # English translations (key: English, value: English)
```

## How It Works

### 1. **In Blade Templates**

```blade
<!-- Simple translation -->
<h1>{{ __('Dashboard') }}</h1>
<!-- Output when locale=ar: لوحة التحكم -->
<!-- Output when locale=en: Dashboard -->

<!-- Translation with HTML -->
<button>{{ __('Add New') }}</button>
<!-- Output when locale=ar: إضافة جديد -->

<!-- Translation in attributes -->
<input type="text" placeholder="{{ __('Search Placeholder') }}">
<!-- Output when locale=ar: ابحث هنا... -->
```

### 2. **In Controllers**

```php
// Success message
noty()->success(__('Created Successfully'));
// Output when locale=ar: تم الإنشاء بنجاح

// Error message
return response()->json([
    'ok' => false,
    'message' => __('Record Not Found')
]);
// Output when locale=ar: السجل غير موجود
```

### 3. **In Validation Messages**

```php
// In Form Request
public function messages()
{
    return [
        'name.required' => __('The :attribute field is required.', ['attribute' => __('Name')]),
        'email.email' => __('The :attribute must be a valid email address.', ['attribute' => __('Email')]),
    ];
}
```

### 4. **In JavaScript**

```javascript
// If you need translations in JS, pass them from Blade
const messages = {
    success: "{{ __('Created Successfully') }}",
    error: "{{ __('Error Occurred') }}",
    confirm: "{{ __('Are You Sure?') }}"
};

// Use in your code
alert(messages.success);
```

## Available Translation Keys

### Common Actions
- `Add New` → إضافة جديد
- `Edit` → تعديل
- `Delete` → حذف
- `Save` → حفظ
- `Cancel` → إلغاء
- `Search` → بحث
- `Filter` → تصفية
- `Export` → تصدير

### Status Messages
- `Created Successfully` → تم الإنشاء بنجاح
- `Updated Successfully` → تم التحديث بنجاح
- `Deleted Successfully` → تم الحذف بنجاح
- `Operation Failed` → فشلت العملية
- `Error Occurred` → حدث خطأ ما

### Form Fields
- `Name` → الاسم
- `Email` → البريد الإلكتروني
- `Password` → كلمة المرور
- `Phone` → رقم الهاتف
- `Address` → العنوان
- `Status` → الحالة
- `Active` → نشط
- `Inactive` → غير نشط

### Validation Messages
- `The :attribute field is required.` → حقل :attribute مطلوب.
- `The :attribute must be a valid email address.` → يجب أن يكون :attribute عنوان بريد إلكتروني صحيح.
- `The :attribute has already been taken.` → :attribute مستخدم بالفعل.

## Adding New Translations

### 1. **Edit `lang/ar.json`**

```json
{
    "Your New Key": "الترجمة العربية",
    "Another Key": "ترجمة أخرى"
}
```

### 2. **Edit `lang/en.json`** (optional, for English locale)

```json
{
    "Your New Key": "Your New Key",
    "Another Key": "Another Key"
}
```

### 3. **Clear Cache**

```bash
php artisan config:clear
php artisan cache:clear
```

### 4. **Use in Code**

```blade
{{ __('Your New Key') }}
```

## Migration from Old System

### Old Way (Module-specific)
```blade
{{ trans('dashboard::global.search') }}
{{ __('dashboard::messages.created_successfully') }}
```

### New Way (Global)
```blade
{{ __('Search') }}
{{ __('Created Successfully') }}
```

## Benefits

✅ **Centralized** - All translations in one place  
✅ **Simple** - Just use English keys  
✅ **No Namespaces** - No need for `dashboard::` or `product::`  
✅ **Easy to Maintain** - Update once, applies everywhere  
✅ **Clean Code** - Shorter, more readable  
✅ **Consistent** - Same keys across all modules  

## Notes

- Keys are **case-sensitive**: `"Name"` ≠ `"name"`
- Use **Title Case** for consistency: `"Created Successfully"` not `"created successfully"`
- For validation messages, use Laravel's standard format with `:attribute` placeholder
- The system automatically uses the current locale set by `SetLocale` middleware

