<?php

namespace Modules\Supplier\App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\Request;
use Modules\GateWays\Services\GatewayManager;
use Modules\Wallet\Enums\TransactionStatus;
use Modules\Wallet\Enums\TransactionType;
use Modules\Wallet\Services\WalletService;

use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService,
        protected GatewayManager $gatewayManager
    ) {}

    public function index(Request $request)
    {
        $user = auth()->user();
        $balance = $this->walletService->getUserBalance($user);
        
        $type = $request->get('type');
        $transactions = $this->walletService->getUserTransactions($user, 15, $type);

        if ($request->ajax()) {
            return view('supplier::website.pages.partials.wallet_transactions', compact('transactions'))->render();
        }

        $withdrawTaxPercent = (float) setting('fees_withdraw_tax_percent', 0);

        return view('supplier::website.pages.wallet', compact('balance', 'transactions', 'withdrawTaxPercent'));
    }

    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $user = auth()->user();
        $amount = $request->amount;

        try {
            Log::info("Initiating deposit for user {$user->id} with amount {$amount}");

            // 1. Initialize Payment with Gateway
            $gateway = $this->gatewayManager->default();
            $driverRecord = \Modules\GateWays\App\Models\GatewaySetting::query()->where('is_default', true)->first();
            $driverName = $driverRecord ? (string) $driverRecord->driver : (string) config('gateways.default', 'paymob');
            
            $fullName = (string) $user->name;
            $nameParts = preg_split('/\s+/', trim($fullName)) ?: [];
            $firstName = (string) ($nameParts[0] ?? 'Customer');
            $lastName = (string) (implode(' ', array_slice($nameParts, 1)) ?: 'Customer');

            $tempId = uniqid('wallet_deposit_', true);

            Log::info("Calling createPaymentRequest for ref {$tempId} with driver {$driverName}");

            $paymentRequest = $gateway->createPaymentRequest([
                'amount_cents' => (int) round($amount * 100),
                'currency' => $driverName === 'myfatoorah' ? 'SAR' : 'EGP',
                'billing_data' => [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $user->email,
                    'phone_number' => $user->phone ?? '0000000000',
                    'apartment' => 'NA',
                    'floor' => 'NA',
                    'street' => 'NA',
                    'building' => 'NA',
                    'shipping_method' => 'NA',
                    'postal_code' => '0000',
                    'city' => 'NA',
                    'country' => 'EG',
                    'state' => 'NA',
                ],
                'merchant_order_id' => $tempId,
            ]);

            Log::info("Payment request result", ['result' => $paymentRequest]);

            if (empty($paymentRequest['redirect_url'])) {
                throw new \Exception('Payment gateway did not return a redirect URL.');
            }

            $gatewayOrderId = (string) ($paymentRequest['order_id'] ?? $tempId);
            $paymentToken = (string) ($paymentRequest['payment_token'] ?? '');
            $redirectUrl = (string) ($paymentRequest['redirect_url'] ?? '');

            // 2. Create Pending Transaction
            $transaction = $this->walletService->deposit(
                $user,
                $amount,
                'إيداع عن طريق ' . ucfirst($driverName),
                $driverName, // channel
                null, // payment_method_id
                $gatewayOrderId, // gateway_reference
                TransactionStatus::PENDING // status
            );

            // 3. Update Transaction Meta with extra details
            $meta = $transaction->meta ?? [];
            $meta['payment_driver'] = $driverName;
            $meta['payment_token'] = $paymentToken;
            $meta['payment_redirect_url'] = $redirectUrl;
            $meta['merchant_order_id'] = $tempId;
            $meta['source'] = 'website';
            
            $transaction->update(['meta' => $meta]);

            return Responder::success(['redirect_url' => $redirectUrl], __('Payment initialized'));

        } catch (\Throwable $e) {
            Log::error("Deposit failed: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return Responder::error($e->getMessage());
        }
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $user = auth()->user();
        $amount = $request->amount;

        try {
            $this->walletService->withdraw($user, $amount, 'عمليه سحب رصيد بقيمه ' . $amount);
            
            return Responder::success([], __('Withdrawal request submitted successfully'));
        } catch (\Throwable $e) {
            return Responder::error($e->getMessage());
        }
    }
}
