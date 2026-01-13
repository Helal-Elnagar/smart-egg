<?php

namespace Modules\Dashboard\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Modules\Dashboard\Models\Bank;

class BankController extends Controller
{
    public function index()
    {
        $items = Bank::where('is_active', true)->orderBy('name')->get();
        $data = $items->map(fn (Bank $bank) => [
            'id' => $bank->id,
            'name' => $bank->name,
            'account_number' => $bank->account_number,
            'branch_address' => $bank->branch_address,
            'iban' => $bank->iban,
            'image_url' => $bank->image_url,
        ]);

        return Responder::success($data);
    }
}
