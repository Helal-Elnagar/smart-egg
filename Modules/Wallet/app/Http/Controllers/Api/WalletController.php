<?php

namespace Modules\Wallet\Http\Controllers\Api;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use App\Models\User;
use Illuminate\Http\Request;
use Modules\Wallet\Http\Requests\API\DepositRequest;
use Modules\Wallet\Http\Requests\API\TransferRequest;
use Modules\Wallet\Http\Requests\API\WithdrawRequest;
use Modules\Wallet\Services\WalletService;
use Modules\Wallet\Transformers\TransactionResource;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService,
        public User $user
    ) {
        $this->user = auth('sanctum')->user();
    }

    public function balance(Request $request)
    {
        $balance = $this->walletService->getUserBalance($this->user->id);

        return Responder::success([
            'balance' => number_format($balance, 2)
        ]);
    }

    public function transactions(Request $request)
    {
        $perPage = $request->input('per_page', 15);

        $transactions = $this->walletService->getUserTransactions($this->user->id, $perPage);

        return Responder::success(
            TransactionResource::collection($transactions)
        );
    }

    public function show($id)
    {
        $transaction = $this->walletService->getTransaction($id, $this->user->id);

        return Responder::success(
            $transaction ? new TransactionResource($transaction) : null,
            code:  $transaction ? 200 : 404,
        );
    }

    public function withdraw(WithdrawRequest $request)
    {
        try {
            $transaction = $this->walletService->withdraw(
                $this->user->id,
                $request->amount,
                $request->description
            );

            return Responder::success(
                new TransactionResource($transaction)
            );
        } catch (\Exception $e) {
            return Responder::error($e->getMessage());
        }
    }

    public function deposit(DepositRequest $request)
    {
        try {
            $transaction = $this->walletService->deposit(
                $this->user->id,
                $request->amount,
                $request->description
            );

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
                $this->user->id,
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
