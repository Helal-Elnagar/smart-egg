<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Dashboard\App\Http\Requests\Bank\StoreRequest;
use Modules\Dashboard\App\Http\Requests\Bank\UpdateRequest;
use Modules\Dashboard\Models\Bank;

class BankController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Bank::class,
            'dashboard::banks.partials.table',
            'items'
        );
    }

    public function create()
    {
        return view('dashboard::banks.create');
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? true);
        Bank::create($data);
        noty()->success(__('Created Successfully'));

        return to_route('dashboard.banks.index');
    }

    public function edit($id)
    {
        $item = Bank::findOrFail($id);

        return view('dashboard::banks.edit', compact('item'));
    }

    public function update(UpdateRequest $request, $id)
    {
        $item = Bank::findOrFail($id);
        $data = $request->validated();
        $item->update($data);
        noty()->success(__('Updated Successfully'));

        return to_route('dashboard.banks.index');
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Bank::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Bank::class);
    }
}
