<?php

namespace Modules\Wallet\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Wallet\Models\Transaction;

class TransactionController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Transaction::class,
            'wallet::transactions.partials.table',
            'items',
            ['user', 'transactionable'] // Eager load relationships
        );
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $transaction = Transaction::with('user')->findOrFail($id);

        return view('wallet::transactions.show', compact('transaction'));
    }
}
