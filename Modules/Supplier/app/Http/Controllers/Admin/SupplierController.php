<?php

namespace Modules\Supplier\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Modules\Supplier\App\Http\Requests\Suppliers\StoreRequest;
use Modules\Supplier\App\Http\Requests\Suppliers\UpdateRequest;
use Modules\Supplier\App\Models\Supplier;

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
        $data['review_status'] = 'Pending';
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : false;

        $supplier = Supplier::create($data);
        $supplier->autoUploadMediaFromRequest();

        noty()->success(__('Supplier created successfully'));

        return to_route('dashboard.suppliers.index');
    }

    public function update(UpdateRequest $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        $data = $request->validated();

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
}
