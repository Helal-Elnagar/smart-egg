<?php

namespace Modules\GateWays\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\GateWays\Services\GatewayManager;

class MyFatoorahController extends Controller
{
    public function __construct(private GatewayManager $manager) {}

    public function pay(Request $request): RedirectResponse
    {
        $request->validate([
            'amount_cents' => ['required', 'integer', 'min:100'],
            'currency' => ['nullable', 'string'],
        ]);

        $state = Str::uuid()->toString();
        $request->session()->put('gateway_state', $state);

        $gateway = $this->manager->driver('myfatoorah');
        try {
            $result = $gateway->createPaymentRequest([
                'amount_cents' => (int) $request->integer('amount_cents'),
                'currency' => (string) $request->string('currency', 'EGP'),
                'billing_data' => $request->input('billing_data', []),
            ]);
        } catch (\Throwable $e) {
            Log::error('MyFatoorah payment initiation failed', ['message' => $e->getMessage()]);

            return redirect()->route('payment.callback')->with('error', 'Unable to connect to payment gateway');
        }

        $request->session()->put('gateway_order_id', $result['order_id'] ?? null);
        $request->session()->put('gateway_payment_token', $result['payment_token'] ?? null);

        return redirect()->away((string) $result['redirect_url']);
    }

    public function webhook(Request $request)
    {
        $gateway = $this->manager->driver('myfatoorah');
        $outcome = $gateway->handleWebhook($request);

        if (($outcome['valid'] ?? false) !== true) {
            return response()->json(['message' => 'invalid signature'], 400);
        }

        $success = (bool) ($outcome['success'] ?? false);
        $orderInfo = (array) ($outcome['order'] ?? []);
        $gatewayOrderId = (string) ($orderInfo['id'] ?? '');

        if ($success && $gatewayOrderId !== '') {
            try {
                $order = \Modules\Order\Models\Order::query()->where('gateway_order_id', $gatewayOrderId)->first();
                if ($order && ! $order->paid_at) {
                    $order->update(['paid_at' => now()]);
                } else {
                    $auction = \Modules\Auction\Models\Auction::query()->where('gateway_order_id', $gatewayOrderId)->first();
                    if ($auction && $auction->status !== \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING) {
                        \Illuminate\Support\Facades\DB::transaction(function () use ($auction) {
                            $auction->update(['status' => \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING]);

                            if ($auction->supplier) {
                                \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                                    ->where('supplier_id', $auction->supplier_id)
                                    ->where('supplier_type', get_class($auction->supplier))
                                    ->update([
                                        'status' => \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING,
                                        'closed_at' => null,
                                    ]);

                                $walletService = app(\Modules\Wallet\Services\WalletService::class);
                                $supplierAmount = $auction->total_amount - $auction->fees_platform_commission;
                                $walletService->deposit(
                                    $auction->supplier,
                                    $supplierAmount,
                                    'إيداع قيمة المزاد رقم #'.$auction->id,
                                    'auction',
                                    null,
                                    null,
                                    \Modules\Wallet\Enums\TransactionStatus::COMPLETED
                                );
                            }
                        });
                    } elseif (! $order && ! $auction) {
                        $transaction = \Modules\Wallet\Models\Transaction::query()
                            ->where('type', \Modules\Wallet\Enums\TransactionType::DEPOSIT)
                            ->where('status', \Modules\Wallet\Enums\TransactionStatus::PENDING)
                            ->where('meta->gateway_reference', $gatewayOrderId)
                            ->first();

                        if ($transaction) {
                            \Illuminate\Support\Facades\DB::transaction(function () use ($transaction) {
                                $wallet = \Modules\Wallet\Models\Wallet::where('walletable_type', $transaction->transactionable_type)
                                    ->where('walletable_id', $transaction->transactionable_id)
                                    ->lockForUpdate()
                                    ->first();

                                if ($wallet) {
                                    $balanceBefore = $wallet->balance;
                                    $balanceAfter = $balanceBefore + $transaction->amount;

                                    $wallet->update(['balance' => $balanceAfter]);

                                    $transaction->update([
                                        'status' => \Modules\Wallet\Enums\TransactionStatus::COMPLETED,
                                        'description' => __('Wallet deposit successful'),
                                        'balance_before' => $balanceBefore,
                                        'balance_after' => $balanceAfter,
                                    ]);
                                } else {
                                    // Fallback if wallet somehow doesn't exist (shouldn't happen for deposit usually as it's created on init)
                                    $transaction->update([
                                        'status' => \Modules\Wallet\Enums\TransactionStatus::COMPLETED,
                                        'description' => __('Wallet deposit successful'),
                                    ]);
                                }
                            });
                        }
                    }
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('MyFatoorah webhook order update failed', ['message' => $e->getMessage()]);
            }
        }

        return response()->json(['message' => 'ok']);
    }

    public function callback(Request $request)
    {
        $orderId = (string) $request->query('order', $request->query('order_id'));
        if ($orderId === '') {
            $orderId = (string) ($request->session()->get('gateway_order_id') ?? '');
        }

        if ($orderId === '') {
            $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);

            return view('gateways::error');
        }

        $order = \Modules\Order\Models\Order::query()->where('gateway_order_id', $orderId)->first();
        if ($order && $order->paid_at) {
            $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);

            return view('gateways::success');
        }

        $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);

        return view('gateways::error');
    }

    public function success(Request $request)
    {
        $paymentId = (string) $request->query('paymentId', $request->query('PaymentId', $request->query('id', $request->query('Id'))));
        $invoiceIdParam = (string) $request->query('InvoiceId', $request->query('invoiceId', ''));
        $sessionInvoiceId = (string) ($request->session()->get('gateway_order_id') ?? '');

        try {
            if ($paymentId !== '') {
                $override = \Modules\GateWays\App\Models\GatewaySetting::query()->where('driver', 'myfatoorah')->first();
                $baseUrl = $override && $override->test_mode ? 'https://apitest.myfatoorah.com' : (($override && $override->base_url) ? $override->base_url : 'https://api-sa.myfatoorah.com');
                $gateway = new \Modules\GateWays\Gateways\MyFatoorahGateway([
                    'base_url' => $baseUrl,
                    'api_key' => (string) ($override->api_key ?? ''),
                    'payment_method_id' => 2,
                    'callback_url' => url('success/callback'),
                    'error_url' => url('error/callback'),
                    'status_key_type' => 'PaymentId',
                ]);

                $status = (array) $gateway->checkTransactionStatus($paymentId);
                $data = (array) ($status['Data'] ?? []);
                $invoiceId = (string) ($data['InvoiceId'] ?? '');
                $invoiceStatus = (string) ($data['InvoiceStatus'] ?? '');

                if ($invoiceId !== '' && strtolower($invoiceStatus) === 'paid') {
                    $order = \Modules\Order\Models\Order::query()->where('gateway_order_id', $invoiceId)->first();
                    if ($order && ! $order->paid_at) {
                        $order->update(['paid_at' => now()]);
                        $tx = \Modules\Wallet\Models\Transaction::query()
                            ->where('type', \Modules\Wallet\Enums\TransactionType::PAYMENT)
                            ->where('status', \Modules\Wallet\Enums\TransactionStatus::PENDING)
                            ->where('meta->order_id', $order->id)
                            ->first();
                        if ($tx) {
                            $meta = $tx->meta ?? [];
                            $meta['payment_date'] = now()->toDateTimeString();
                            $tx->update([
                                'status' => \Modules\Wallet\Enums\TransactionStatus::COMPLETED,
                                'meta' => $meta,
                            ]);
                        }
                    } else {
                        $auction = \Modules\Auction\Models\Auction::query()->where('gateway_order_id', $invoiceId)->first();
                        if ($auction && $auction->status !== \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING) {
                            \Illuminate\Support\Facades\DB::transaction(function () use ($auction) {
                                $auction->update(['status' => \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING, 'is_paid' => 1]);

                                if ($auction->supplier) {
                                    \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                                        ->where('supplier_id', $auction->supplier_id)
                                        ->where('supplier_type', get_class($auction->supplier))
                                        ->update([
                                            'status' => \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING,
                                            'closed_at' => null,
                                        ]);

                                    $walletService = app(\Modules\Wallet\Services\WalletService::class);
                                    $supplierAmount = $auction->total_amount - $auction->fees_platform_commission;
                                    $walletService->deposit(
                                        $auction->supplier,
                                        $supplierAmount,
                                        'إيداع قيمة المزاد رقم #'.$auction->id,
                                        'auction',
                                        null,
                                        null,
                                        \Modules\Wallet\Enums\TransactionStatus::COMPLETED
                                    );
                                }
                            });
                        } elseif (! $order && ! $auction) {
                            $transaction = \Modules\Wallet\Models\Transaction::query()
                                ->where('type', \Modules\Wallet\Enums\TransactionType::DEPOSIT)
                                ->where('status', \Modules\Wallet\Enums\TransactionStatus::PENDING)
                                ->where('meta->gateway_reference', $invoiceId)
                                ->first();

                            if ($transaction) {
                                \Illuminate\Support\Facades\DB::transaction(function () use ($transaction) {
                                    $wallet = \Modules\Wallet\Models\Wallet::where('walletable_type', $transaction->transactionable_type)
                                        ->where('walletable_id', $transaction->transactionable_id)
                                        ->lockForUpdate()
                                        ->first();

                                    if ($wallet) {
                                        $balanceBefore = $wallet->balance;
                                        $balanceAfter = $balanceBefore + $transaction->amount;

                                        $wallet->update(['balance' => $balanceAfter]);

                                        $transaction->update([
                                            'status' => \Modules\Wallet\Enums\TransactionStatus::COMPLETED,
                                            'description' => __('Wallet deposit successful'),
                                            'balance_before' => $balanceBefore,
                                            'balance_after' => $balanceAfter,
                                        ]);
                                    } else {
                                        $transaction->update([
                                            'status' => \Modules\Wallet\Enums\TransactionStatus::COMPLETED,
                                            'description' => __('Wallet deposit successful'),
                                        ]);
                                    }
                                });

                                if (isset($transaction->meta['source']) && $transaction->meta['source'] === 'website') {
                                    $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);
                                    if (function_exists('noty')) {
                                        noty()->success(__('Wallet deposit successful'));
                                    }

                                    return redirect()->route('supplier.website.wallet');
                                }
                            }
                        }
                    }

                    $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);

                    return view('gateways::success');
                }
            }

            $invoiceId = $invoiceIdParam !== '' ? $invoiceIdParam : $sessionInvoiceId;
            if ($invoiceId === '') {
                $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);

                return view('gateways::error');
            }

            $gateway = $this->manager->driver('myfatoorah');
            $status = (array) $gateway->checkTransactionStatus($invoiceId);
            $data = (array) ($status['Data'] ?? []);
            $invoiceStatus = (string) ($data['InvoiceStatus'] ?? '');

            if (strtolower($invoiceStatus) === 'paid') {
                $order = \Modules\Order\Models\Order::query()->where('gateway_order_id', $invoiceId)->first();
                if ($order && ! $order->paid_at) {
                    $order->update(['paid_at' => now()]);
                    $tx = \Modules\Wallet\Models\Transaction::query()
                        ->where('type', \Modules\Wallet\Enums\TransactionType::PAYMENT)
                        ->where('status', \Modules\Wallet\Enums\TransactionStatus::PENDING)
                        ->where('meta->order_id', $order->id)
                        ->first();
                    if ($tx) {
                        $meta = $tx->meta ?? [];
                        $meta['payment_date'] = now()->toDateTimeString();
                        $tx->update([
                            'status' => \Modules\Wallet\Enums\TransactionStatus::COMPLETED,
                            'meta' => $meta,
                        ]);
                    }
                } else {
                    $auction = \Modules\Auction\Models\Auction::query()->where('gateway_order_id', $invoiceId)->first();
                    if ($auction && $auction->status !== \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING) {
                        \Illuminate\Support\Facades\DB::transaction(function () use ($auction) {
                            $auction->update(['status' => \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING]);

                            if ($auction->supplier) {
                                \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                                    ->where('supplier_id', $auction->supplier_id)
                                    ->where('supplier_type', get_class($auction->supplier))
                                    ->update([
                                        'status' => \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING,
                                        'closed_at' => null,
                                    ]);

                                $walletService = app(\Modules\Wallet\Services\WalletService::class);
                                $supplierAmount = $auction->total_amount - $auction->fees_platform_commission;
                                $walletService->deposit(
                                    $auction->supplier,
                                    $supplierAmount,
                                    'إيداع قيمة المزاد رقم #'.$auction->id,
                                    'auction',
                                    null,
                                    null,
                                    \Modules\Wallet\Enums\TransactionStatus::COMPLETED
                                );
                            }
                        });
                    } elseif (! $order && ! $auction) {
                        $transaction = \Modules\Wallet\Models\Transaction::query()
                            ->where('type', \Modules\Wallet\Enums\TransactionType::DEPOSIT)
                            ->where('status', \Modules\Wallet\Enums\TransactionStatus::PENDING)
                            ->where('meta->gateway_reference', $invoiceId)
                            ->first();

                        if ($transaction) {
                            \Illuminate\Support\Facades\DB::transaction(function () use ($transaction) {
                                $wallet = \Modules\Wallet\Models\Wallet::where('walletable_type', $transaction->transactionable_type)
                                    ->where('walletable_id', $transaction->transactionable_id)
                                    ->lockForUpdate()
                                    ->first();

                                if ($wallet) {
                                    $balanceBefore = $wallet->balance;
                                    $balanceAfter = $balanceBefore + $transaction->amount;

                                    $wallet->update(['balance' => $balanceAfter]);

                                    $transaction->update([
                                        'status' => \Modules\Wallet\Enums\TransactionStatus::COMPLETED,
                                        'balance_before' => $balanceBefore,
                                        'balance_after' => $balanceAfter,
                                    ]);
                                } else {
                                    $transaction->update(['status' => \Modules\Wallet\Enums\TransactionStatus::COMPLETED]);
                                }
                            });

                            if (isset($transaction->meta['source']) && $transaction->meta['source'] === 'website') {
                                $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);
                                if (function_exists('noty')) {
                                    noty()->success(__('Wallet deposit successful'));
                                }

                                return redirect()->route('supplier.website.wallet');
                            }
                        }
                    }
                }

                $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);

                return view('gateways::success');
            }
        } catch (\Throwable $e) {
            Log::error('MyFatoorah success handling failed', ['message' => $e->getMessage()]);
        }

        $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);

        return view('gateways::error');
    }

    public function error(Request $request)
    {
        $request->session()->forget(['gateway_state', 'gateway_order_id', 'gateway_payment_token']);

        return view('gateways::error');
    }

    public function diagnostics(Request $request): View
    {
        $gateway = $this->manager->driver('myfatoorah');
        $status = 'ok';
        $message = null;

        try {
            $gateway->authenticate();
        } catch (\Throwable $e) {
            $status = 'error';
            $message = $e->getMessage();
        }

        return view('gateways::diagnostics', [
            'status' => $status,
            'message' => $message,
            'config' => \Modules\GateWays\App\Models\GatewaySetting::query()->where('driver', 'myfatoorah')->first(),
            'runtime' => [
                'curl' => function_exists('curl_version') ? curl_version() : null,
                'openssl' => defined('OPENSSL_VERSION_TEXT') ? OPENSSL_VERSION_TEXT : null,
                'http_proxy' => env('HTTP_PROXY'),
                'https_proxy' => env('HTTPS_PROXY'),
            ],
        ]);
    }
}
