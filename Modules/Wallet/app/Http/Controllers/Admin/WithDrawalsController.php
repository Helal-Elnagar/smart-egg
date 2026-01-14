<?php

namespace Modules\Wallet\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Wallet\Enums\TransactionStatus;
use Modules\Wallet\Enums\TransactionType;
use Modules\Wallet\Http\Requests\Withdrawal\UpdateRequest;
use Modules\Wallet\Models\Transaction;
use Modules\Wallet\Services\WalletService;

class WithDrawalsController extends Controller
{
    use HasDataTable;

    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Transaction::class,
            'wallet::withdrawals.partials.table',
            'items',
            ['user', 'transactionable'],
            function ($query) {
                return $query->where('type', TransactionType::WITHDRAWAL)
                    ->whereIn('status', [TransactionStatus::PENDING, TransactionStatus::FAILED, TransactionStatus::COMPLETED])
                    ->orderBy('created_at', 'desc');
            }
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        try {
            $status = TransactionStatus::from($request['status']);

            $transaction = $this->walletService->updateWithdrawalStatus($id, $status);

            if ($request->hasFile('receipt')) {
                $transaction
                    ->addMediaFromRequest('receipt')
                    ->toMediaCollection('receipts');
            }

            return response()->json([
                'ok' => true,
                'message' => __('Withdrawal updated successfully'),
            ]);
        } catch (\Exception $e) {
            $statusCode = $e->getCode() && $e->getCode() >= 400 && $e->getCode() < 600
                ? $e->getCode()
                : 500;

            return response()->json([
                'ok' => false,
                'message' => $e->getMessage() ?: __('Failed to update withdrawal'),
            ], $statusCode);
        }
    }
}
