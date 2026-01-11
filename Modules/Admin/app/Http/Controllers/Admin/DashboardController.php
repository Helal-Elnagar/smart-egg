<?php

namespace Modules\Admin\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Models\Order;
use Modules\Organiztion\App\Models\Organization;
use Modules\Product\Models\Product;
use Modules\Setting\Models\Setting;
use Modules\Stores\App\Models\Store;
use Modules\Supplier\App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::client()->count(),
            'suppliers' => Supplier::count(),
            'organizations' => Organization::count(),
            'stores' => Store::count(),
            'deliveries' => User::delivery()->count(),
            'orders_total' => Order::count(),
            'orders_pending' => Order::whereIn('status', [OrderStatus::PENDING->value, OrderStatus::PROCESSING->value])->count(),
            'orders_completed' => Order::where('status', OrderStatus::DELIVERED->value)->count(),
            'orders_cancelled' => Order::whereIn('status', [OrderStatus::CANCELLED->value, OrderStatus::PROBLEM->value, OrderStatus::REQUEST_CANCEL->value])->count(),
            'products_total' => Product::count(),
            'products_active' => Product::where('is_active', true)->count(),
        ];

        return view('admin::index', compact('stats'));
    }

    public function forms()
    {
        return view('admin::examples.forms');
    }

    public function tables()
    {
        return view('admin::examples.tables');
    }

    public function modals()
    {
        return view('admin::examples.modals');
    }

    public function toasters()
    {
        return view('admin::examples.toasters');
    }

    public function payments()
    {
        return view('admin::payments');
    }

    public function contact()
    {
        return view('admin::contact');
    }

    public function settings()
    {
        $settingsData = Setting::all()->pluck('value', 'key')->toArray();

        return view('admin::settings', compact('settingsData'));
    }

    public function settingsUpdate()
    {
        $data = request()->except(['_token', '_method']);
        $trackKeys = [
            'auction_offer_timeout_hours',
            'auction_acceptance_timeout_hours',
            'fees_supplier_commission_percent',
            'fees_purchase_fee',
            'fees_fixed_shipping_fee',
            'fees_financial_operations_fee',
            'fees_minimum_order',
            'fees_vat_percent',
            // New Keys
            'fees_withdraw_tax_percent',
            'fees_auction_commission_percent',
        ];
        $before = \Modules\Setting\Models\Setting::all()->pluck('value', 'key')->toArray();

        $firebaseKeys = [
            'firebase_project_id',
            'firebase_api_key',
            'firebase_auth_domain',
            'firebase_storage_bucket',
            'firebase_messaging_sender_id',
            'firebase_app_id',
            'firebase_vapid_key',
            'firebase_service_account_json',
        ];
        
        // Removed the code that was unsetting firebase keys to allow updates
        /*
        // if (! config('firebase.show_settings_in_dashboard')) {
            $submittedFirebaseKeys = array_intersect(array_keys($data), $firebaseKeys);
            if (! empty($submittedFirebaseKeys)) {
                foreach ($submittedFirebaseKeys as $key) {
                    unset($data[$key]);
                }
                // noty()->warning(__('You do not have permission to modify Firebase settings'));
            }
        // }
        */

        if (request()->has('logo') || request()->has('favicon') || request()->has('footer_logo') || request()->has('login_background')) {
            $fileFields = ['logo', 'favicon', 'footer_logo', 'login_background'];
            foreach ($fileFields as $field) {
                if (request()->hasFile($field)) {
                    $file = request()->file($field);
                    $path = $file->store('settings', 'public');
                    $data[$field] = $path;
                }
            }
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value]
            );
        }

        clear_settings_cache();
        $after = \Modules\Setting\Models\Setting::all()->pluck('value', 'key')->toArray();
        $changes = [];
        foreach ($trackKeys as $k) {
            if (array_key_exists($k, $data)) {
                $old = $before[$k] ?? null;
                $new = $after[$k] ?? null;
                if ($old !== $new) {
                    $changes[$k] = ['old' => $old, 'new' => $new];
                }
            }
        }
        if (! empty($changes) && function_exists('activity')) {
            activity()
                ->causedBy(auth('dashboard')->user())
                ->withProperties(['changes' => $changes])
                ->log('updated fees & auction settings');
        }
        noty()->success('تم التعديل بنجاح');

        return to_route('dashboard.settings');
    }

    public function toggleBoolean(string $model, int $id, string $field, ?string $module = null)
    {
        $class = $module
            ? "Modules\\$module\\Models\\$model"
            : "App\\Models\\$model";

        if (! class_exists($class)) {
            noty()->error(__('Model not found'));

            return back();
        }

        $record = $class::find($id);
        if (! $record) {
            noty()->error(__('Record not found'));

            return back();
        }

        if (! array_key_exists($field, $record->getAttributes())) {
            noty()->error(__('Field not found'));

            return back();
        }

        $current = (bool) $record->{$field};
        $record->update([$field => ! $current]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => __('Updated Successfully')]);
        }

        noty()->success(__('Updated Successfully'));

        return back();
    }
}
