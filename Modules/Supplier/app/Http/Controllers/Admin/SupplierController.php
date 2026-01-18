<?php

namespace Modules\Supplier\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Modules\Supplier\App\Http\Requests\Suppliers\StoreRequest;
use Modules\Supplier\App\Http\Requests\Suppliers\UpdateRequest;
use Modules\Supplier\App\Models\Supplier;
use Modules\Supplier\App\Notifications\SupplierReviewDecision;

class SupplierController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Supplier::class,
            'supplier::admin.suppliers.partials.table',
            'items'
        );
    }

    public function create()
    {
        $accountTypes = ['farm', 'factory', 'supplier'];
        $productTypes = ['poultry_meat', 'eggs', 'organic'];
        $cities = \Modules\Setting\Models\City::orderBy('name')->get(['id', 'name']);

        return view('supplier::admin.suppliers.create', compact('accountTypes', 'productTypes', 'cities'));
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        $accountTypes = ['farm', 'factory', 'supplier'];
        $productTypes = ['poultry_meat', 'eggs', 'organic'];
        $cities = \Modules\Setting\Models\City::orderBy('name')->get(['id', 'name', 'region_id']);
        $currentRegion = $supplier->region_id ? \Modules\Setting\Models\Region::find($supplier->region_id) : null;

        return view('supplier::admin.suppliers.edit', compact('supplier', 'accountTypes', 'productTypes', 'cities', 'currentRegion'));
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $digits = preg_replace('/\D+/', '', $data['phone'] ?? '');
        if (preg_match('/^5\d{8}$/', $digits)) {
            $data['phone'] = '0'.$digits;
        } elseif (preg_match('/^0?5\d{8}$/', $digits)) {
            $data['phone'] = $digits[0] === '0' ? $digits : ('0'.$digits);
        }

        foreach ([
            'logo',
            'commercial_document',
            'tax_certificate_image',
            'municipality_license_image',
            'phone_ownership_image',
        ] as $mediaField) {
            unset($data[$mediaField]);
        }

        $data['password'] = Hash::make($data['password']);
        $data['review_status'] = 'Approved';
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;

        $supplier = Supplier::create($data);
        $supplier->autoUploadMediaFromRequest();

        noty()->success(__('Supplier created successfully'));

        return to_route('dashboard.suppliers.index');
    }

    public function update(UpdateRequest $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        $originalIsActive = (bool) $supplier->is_active;
        $originalReviewStatus = (string) $supplier->review_status;
        $data = $request->validated();

        $digits = preg_replace('/\D+/', '', $data['phone'] ?? '');
        if (preg_match('/^5\d{8}$/', $digits)) {
            $data['phone'] = '0'.$digits;
        } elseif (preg_match('/^0?5\d{8}$/', $digits)) {
            $data['phone'] = $digits[0] === '0' ? $digits : ('0'.$digits);
        }

        foreach ([
            'logo',
            'commercial_document',
            'tax_certificate_image',
            'municipality_license_image',
            'phone_ownership_image',
        ] as $mediaField) {
            unset($data[$mediaField]);
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $supplier->update($data);
        $supplier->autoUploadMediaFromRequest();

        $reviewChanged = array_key_exists('review_status', $data) && (string) $supplier->review_status !== $originalReviewStatus;
        $activeChanged = array_key_exists('is_active', $data) && (bool) $supplier->is_active !== $originalIsActive;

        if ($activeChanged) {
            try {
                $supplier->notify((new \Modules\Supplier\App\Notifications\SupplierActivationChanged(isActive: (bool) $supplier->is_active))->locale(app()->getLocale()));
            } catch (\Throwable $e) {
            }
        }

        if ($reviewChanged) {
            try {
                $supplier->notify((new SupplierReviewDecision(status: (string) $supplier->review_status))->locale(app()->getLocale()));
            } catch (\Throwable $e) {
            }
        }

        noty()->success(__('Supplier updated successfully'));

        return to_route('dashboard.suppliers.index');
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Supplier::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Supplier::class);
    }

    public function show($id)
    {
        $supplier = Supplier::with(['city', 'region'])->findOrFail($id);

        return view('supplier::admin.suppliers.show', compact('supplier'));
    }

    public function approve($id): RedirectResponse
    {
        $supplier = Supplier::findOrFail((int) $id);
        $supplier->update(['review_status' => 'Approved']);

        try {
            $supplier->notify((new SupplierReviewDecision(status: 'Approved'))->locale(app()->getLocale()));
        } catch (\Throwable $e) {
        }

        noty()->success(__('Supplier Approved'));

        return to_route('dashboard.suppliers.index');
    }

    public function reject(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $supplier = Supplier::findOrFail((int) $id);
        $supplier->update(['review_status' => 'Rejected']);

        try {
            $supplier->notify((new SupplierReviewDecision(status: 'Rejected', reason: $request->input('reason')))->locale(app()->getLocale()));
        } catch (\Throwable $e) {
        }

        noty()->success(__('Supplier Rejected'));

        return to_route('dashboard.suppliers.index');
    }

    public function download($id, string $collection)
    {
        $supplier = Supplier::findOrFail((int) $id);
        $media = $supplier->getFirstMedia($collection);
        abort_unless($media, 404);

        return response()->download($media->getPath(), $media->file_name);
    }
}
