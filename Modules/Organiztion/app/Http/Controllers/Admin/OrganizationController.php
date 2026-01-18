<?php

namespace Modules\Organiztion\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Modules\Organiztion\App\Http\Requests\Admin\OrganizationStoreRequest;
use Modules\Organiztion\App\Http\Requests\Admin\OrganizationUpdateRequest;
use Modules\Organiztion\App\Models\Organization;
use Modules\Organiztion\App\Notifications\OrganizationReviewDecision;
use Modules\Organiztion\App\Services\OrganizationService;

class OrganizationController extends Controller
{
    use HasDataTable;

    public function __construct(public OrganizationService $service) {}

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Organization::class,
            'organiztion::organizations.partials.table',
            'items'
        );
    }

    public function pending(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Organization::class,
            'organiztion::organizations.partials.table',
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
            Organization::class,
            'organiztion::organizations.partials.table',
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
            Organization::class,
            'organiztion::organizations.partials.table',
            'items',
            [],
            function ($query) {
                return $query->where('account_status', 'rejected');
            }
        );
    }

    public function create()
    {
        $accountTypes = ['government', 'institution', 'factory', 'company', 'hospital'];
        $cities = \Modules\Setting\Models\City::orderBy('name')->get(['id', 'name']);

        return view('organiztion::organizations.create', compact('accountTypes', 'cities'));
    }

    public function edit($id)
    {
        $organization = Organization::findOrFail($id);
        $accountTypes = ['government', 'institution', 'factory', 'company', 'hospital'];
        $cities = \Modules\Setting\Models\City::orderBy('name')->get(['id', 'name']);

        return view('organiztion::organizations.edit', compact('organization', 'accountTypes', 'cities'));
    }

    public function show($id)
    {
        $organization = Organization::with(['city', 'region'])->findOrFail($id);

        return view('organiztion::organizations.show', compact('organization'));
    }

    public function store(OrganizationStoreRequest $request)
    {
        $data = $request->validated();

        foreach ([
            'establishment_logo',
            'commercial_registration_image',
            'agency_document_image',
        ] as $mediaField) {
            unset($data[$mediaField]);
        }

        if (array_key_exists('password', $data)) {
            $pwd = (string) ($data['password'] ?? '');
            if ($pwd === '') {
                unset($data['password']);
            } else {
                $data['password'] = Hash::make($pwd);
            }
        }

        $data['password'] = Hash::make($data['password']);
        $data['account_status'] = 'approved';
        $data['otp_verified'] = true;

        $organization = Organization::create($data);
        $organization->autoUploadMediaFromRequest();

        noty()->success(__('Organization created successfully'));

        return to_route('dashboard.organizations.index');
    }

    public function update(OrganizationUpdateRequest $request, $id)
    {
        $organization = Organization::findOrFail((int) $id);
        $originalIsActive = (bool) ($organization->is_active ?? false);
        $originalStatus = (string) $organization->account_status;
        $data = $request->validated();

        foreach ([
            'establishment_logo',
            'commercial_registration_image',
            'agency_document_image',
        ] as $mediaField) {
            unset($data[$mediaField]);
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $organization->update($data);
        $organization->autoUploadMediaFromRequest();

        $activeChanged = array_key_exists('is_active', $data) && (bool) $organization->is_active !== $originalIsActive;
        $statusChanged = array_key_exists('account_status', $data) && (string) $organization->account_status !== $originalStatus;

        if ($activeChanged) {
            try {
                $organization->notify((new \Modules\Organiztion\App\Notifications\OrganizationActivationChanged(isActive: (bool) $organization->is_active))->locale(app()->getLocale()));
            } catch (\Throwable $e) {
            }
        }

        if ($statusChanged) {
            try {
                $organization->notify((new \Modules\Organiztion\App\Notifications\OrganizationReviewDecision(status: (string) $organization->account_status))->locale(app()->getLocale()));
            } catch (\Throwable $e) {
            }
        }

        noty()->success(__('Organization updated successfully'));

        return to_route('dashboard.organizations.index');
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Organization::class);
    }

    public function bulkDestroy(Request $request): JsonResponse
    {
        return $this->handleBulkDelete($request, Organization::class);
    }

    public function approve($id): RedirectResponse
    {
        $organization = Organization::findOrFail((int) $id);
        $this->service->updateStatus((int) $id, 'approved');

        try {
            $organization->notify((new OrganizationReviewDecision(status: 'approved'))->locale(app()->getLocale()));
        } catch (\Throwable $e) {
        }

        noty()->success(__('Organization Approved'));

        return to_route('dashboard.organizations.index');
    }

    public function reject(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $organization = Organization::findOrFail((int) $id);
        $this->service->updateStatus((int) $id, 'rejected');

        try {
            $organization->notify((new OrganizationReviewDecision(status: 'rejected', reason: $request->input('reason')))->locale(app()->getLocale()));
        } catch (\Throwable $e) {
        }

        noty()->success(__('Organization Rejected'));

        return to_route('dashboard.organizations.index');
    }

    public function download($id, string $collection)
    {
        $organization = Organization::findOrFail($id);
        $media = $organization->getFirstMedia($collection);
        abort_unless($media, 404);

        return response()->download($media->getPath(), $media->file_name);
    }
}
