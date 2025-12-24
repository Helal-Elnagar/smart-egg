<?php

namespace Modules\Wallet\Http\Controllers\Api;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Wallet\Http\Requests\API\DepositRequest;
use Modules\Wallet\Http\Requests\API\TransferRequest;
use Modules\Wallet\Http\Requests\API\WithdrawRequest;
use Modules\Wallet\Services\WalletService;
use Modules\Wallet\Transformers\TransactionResource;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService,
    ) {}

    protected function getUser()
    {
        return auth('sanctum')->user();
    }

    public function balance(Request $request)
    {
        $balance = $this->walletService->getUserBalance($this->getUser());

        return Responder::success([
            'balance' => number_format($balance, 2),
        ]);
    }

    public function transactions(Request $request)
    {
        $perPage = $request->input('per_page', 15);

        $transactions = $this->walletService->getUserTransactions($this->getUser(), $perPage);

        return Responder::success(
            TransactionResource::collection($transactions)
        );
    }

    public function show($id)
    {
        $transaction = $this->walletService->getTransaction($id, $this->getUser());

        return Responder::success(
            $transaction ? new TransactionResource($transaction) : null,
            code: $transaction ? 200 : 404,
        );
    }

    public function withdraw(WithdrawRequest $request)
    {
        try {
            $transaction = $this->walletService->withdraw(
                $this->getUser(),
                $request->amount,
                $request->description
            );

            return Responder::success(
                new TransactionResource($transaction)
            );
        } catch (\Exception $e) {
            Log::channel('stack')->error('Wallet deposit failed', [
                'user_id' => optional($this->getUser())->id,
                'amount' => $request->amount,
                'channel' => $request->input('channel'),
                'payment_method_id' => $request->input('payment_method_id'),
                'error' => $e->getMessage(),
            ]);
            return Responder::error($e->getMessage());
        }
    }

    public function deposit(DepositRequest $request)
    {
        try {
            $transaction = $this->walletService->deposit(
                $this->getUser(),
                $request->amount,
                $request->description,
                $request->input('channel'),
                $request->input('payment_method_id'),
                $request->input('gateway_reference')
            );

            if ($request->hasFile('receipt')) {
                try {
                    $transaction
                        ->addMediaFromRequest('receipt')
                        ->usingName('wallet-deposit-receipt-'.$transaction->reference)
                        ->toMediaCollection('receipts');
                } catch (\Throwable $e) {
                    Log::channel('stack')->warning('Failed to attach receipt to transaction', [
                        'transaction_id' => $transaction->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            return Responder::success(
                new TransactionResource($transaction),
            );
        } catch (\Exception $e) {
            return Responder::error($e->getMessage());
        }
    }

    public function transfer(TransferRequest $request)
    {
        try {
            $transaction = $this->walletService->transfer(
                $this->getUser(),
                $request->to_user_id,
                $request->amount,
                $request->description
            );

            return Responder::success(
                $transaction ? new TransactionResource($transaction) : null,
                code: $transaction ? 200 : 404,
            );
        } catch (\Exception $e) {
            return Responder::error($e->getMessage());
        }
    }
}
