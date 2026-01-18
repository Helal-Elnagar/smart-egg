<?php

namespace Modules\Stores\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Modules\Stores\App\Http\Requests\Admin\StoreStoreRequest;
use Modules\Stores\App\Http\Requests\Admin\StoreUpdateRequest;
use Modules\Stores\App\Models\Store;
use Modules\Stores\App\Notifications\StoreReviewDecision;
use Modules\Stores\App\Services\StoreService;

class StoreController extends Controller
{
    use HasDataTable;

    public function __construct(public StoreService $service) {}

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Store::class,
            'stores::stores.partials.table',
            'items'
        );
    }

    public function pending(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Store::class,
            'stores::stores.partials.table',
            'items',
            [],
            function ($query) {
                return $query->where('account_status', 'pending');
            }
        );
    }

    public function approved(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Store::class,
            'stores::stores.partials.table',
            'items',
            [],
            function ($query) {
                return $query->where('account_status', 'approved');
            }
        );
    }

    public function rejected(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Store::class,
            'stores::stores.partials.table',
            'items',
            [],
            function ($query) {
                return $query->where('account_status', 'rejected');
            }
        );
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Store::class);
    }

    public function bulkDestroy(Request $request): JsonResponse
    {
        return $this->handleBulkDelete($request, Store::class);
    }

    public function approve($id): RedirectResponse
    {
        $store = Store::findOrFail((int) $id);
        $this->service->updateStatus((int) $id, 'approved');

        try {
            $store->notify((new StoreReviewDecision(status: 'approved'))->locale(app()->getLocale()));
        } catch (\Throwable $e) {
        }

        noty()->success(__('Store Approved'));

        return to_route('dashboard.stores.index');
    }

    public function reject(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $store = Store::findOrFail((int) $id);
        $this->service->updateStatus((int) $id, 'rejected');

        try {
            $store->notify((new StoreReviewDecision(status: 'rejected', reason: $request->input('reason')))->locale(app()->getLocale()));
        } catch (\Throwable $e) {
        }

        noty()->success(__('Store Rejected'));

        return to_route('dashboard.stores.index');
    }

    public function create()
    {
        $accountTypes = ['grocery', 'poultry_shop', 'supermarket'];
        $regions = \Modules\Setting\Models\Region::orderBy('name')->get(['id', 'name']);
        $cities = \Modules\Setting\Models\City::orderBy('name')->get(['id', 'name']);

        return view('stores::stores.create', compact('accountTypes', 'regions', 'cities'));
    }

    public function edit($id)
    {
        $store = Store::findOrFail($id);
        $accountTypes = ['grocery', 'poultry_shop', 'supermarket'];
        $regions = \Modules\Setting\Models\Region::orderBy('name')->get(['id', 'name']);
        $cities = \Modules\Setting\Models\City::orderBy('name')->get(['id', 'name']);

        return view('stores::stores.edit', compact('store', 'accountTypes', 'regions', 'cities'));
    }

    public function show($id)
    {
        $store = Store::with(['city', 'region'])->findOrFail($id);

        return view('stores::stores.show', compact('store'));
    }

    public function store(StoreStoreRequest $request)
    {
        $data = $request->validated();

        foreach ([
            'commercial_registration_image',
        ] as $mediaField) {
            unset($data[$mediaField]);
        }

        $data['password'] = Hash::make($data['password']);
        $data['account_status'] = 'approved';
        $data['otp_verified'] = true;

        $store = Store::create($data);
        $store->autoUploadMediaFromRequest();

        noty()->success(__('Store created successfully'));

        return to_route('dashboard.stores.index');
    }

    public function update(StoreUpdateRequest $request, $id)
    {
        $store = Store::findOrFail((int) $id);
        $data = $request->validated();

        foreach ([
            'commercial_registration_image',
        ] as $mediaField) {
            unset($data[$mediaField]);
        }

        $store->update($data);
        $store->autoUploadMediaFromRequest();

        noty()->success(__('Store updated successfully'));

        return to_route('dashboard.stores.index');
    }
}
