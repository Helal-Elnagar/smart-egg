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

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService,
        protected \Modules\GateWays\Services\GatewayManager $gatewayManager,
    ) {}

    protected function getUser()
    {
        return auth('sanctum')->user();
    }

    public function balance(Request $request)
    {
        $balance = $this->walletService->getUserBalance($this->getUser());
        $withdrawTaxPercent = (float) setting('fees_withdraw_tax_percent', 0);

        return Responder::success([
            'balance' => number_format($balance, 2),
            'withdraw_tax_percent' => $withdrawTaxPercent,
        ]);
    }

public function transactions(Request $request)
{
    $perPage = $request->input('per_page', 15);
    $type = $request->input('type'); // deposit / withdraw / ...

    $transactions = $this->walletService->getUserTransactions(
        $this->getUser(),
        $perPage,
        $type
    );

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
            return Responder::error($e->getMessage());
        }
    }

    public function deposit(DepositRequest $request)
    {
        try {
            $user = $this->getUser();
            $paymentMethodId = $request->input('payment_method_id');

            if ($paymentMethodId) {
                // 1. Create Pending Transaction
                $transaction = $this->walletService->deposit(
                    $user,
                    $request->amount,
                    __('Wallet deposit successful'),
                    'online_pending',
                    $paymentMethodId,
                    null,
                    \Modules\Wallet\Enums\TransactionStatus::PENDING
                );

                // 2. Initiate Gateway
                $mfId = config('gateways.drivers.paymob.myfatoorah.payment_method_id', 2);
                if ($paymentMethodId == $mfId) {
                    $gateway = $this->gatewayManager->driver('myfatoorah');
                } else {
                    $gateway = $this->gatewayManager->default();
                }
                
                $nameParts = explode(' ', $user->name ?? 'User', 2);
                $billingData = [
                    'first_name' => $nameParts[0],
                    'last_name' => $nameParts[1] ?? 'User',
                    'email' => $user->email ?? 'email@example.com',
                    'phone_number' => $user->phone ?? '0000000000',
                ];

                $paymentResult = $gateway->createPaymentRequest([
                    'amount_cents' => (int) round($request->amount * 100),
                    'currency' => 'SAR', 
                    'billing_data' => $billingData,
                ]);

                // 3. Update Transaction with Gateway Reference
                $meta = $transaction->meta ?? [];
                $meta['gateway_reference'] = $paymentResult['order_id'] ?? null;
                $meta['gateway_url'] = $paymentResult['redirect_url'] ?? null;
                $transaction->update(['meta' => $meta]);

                return Responder::success([
                    'transaction' => new TransactionResource($transaction),
                    'invoice_url' => $paymentResult['redirect_url']
                ]);
            }

            $transaction = $this->walletService->deposit(
                $user,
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
