<?php

namespace Modules\Company\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Modules\Company\App\Http\Requests\Company\CompanyStoreRequest;
use Modules\Company\App\Http\Requests\Company\CompanyUpdateRequest;
use Modules\Company\App\Models\Company;

class CompanyController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Company::class,
            'company::companies.partials.table',
            'companies'
        );
    }

    public function create()
    {
        $types = Company::types();

        return view('company::companies.create', compact('types'));
    }

    public function edit($id)
    {
        $company = Company::findOrFail($id);
        $types = Company::types();

        return view('company::companies.edit', array_merge(compact('company', 'types'), ['item' => $company]));
    }

    public function store(CompanyStoreRequest $request)
    {
        $data = Arr::except($request->validated(), keys: ['company_logo']);
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;
        Company::create($data);
        noty()->success(__('Created Successfully'));

        return to_route('dashboard.companies.index');
    }

    public function update(CompanyUpdateRequest $request, $id)
    {
        $company = Company::findOrFail($id);
        $data = Arr::except($request->validated(), keys: ['company_logo']);
        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }
        $company->update($data);
        noty()->success('تم تحديث بيانات الشركه بنجاح');

        return to_route('dashboard.companies.index');
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Company::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Company::class);
    }
}

