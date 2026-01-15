<?php

namespace Modules\Auction\App\Services;

use App\Facades\Responder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\Auction\App\Http\Resources\OrganizationAuctionResource;
use Modules\Auction\App\Repositories\AuctionOfferRepository;
use Modules\Auction\App\Repositories\AuctionRepository;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Models\Auction;
use Modules\Auction\Notifications\AuctionStatusChangedNotification;
use Modules\Auction\Notifications\OfferAcceptedNotification;
use Modules\Company\App\Models\Company;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\GateWays\Services\GatewayManager;
use Modules\Notification\Notifications\PushNotificationMessage;
use Modules\Supplier\App\Models\SupplierFile;
use Modules\Wallet\Enums\TransactionStatus;
use Modules\Wallet\Enums\TransactionType;
use Modules\Wallet\Services\WalletService;

class AuctionService
{
    public function __construct(
        protected AuctionRepository $auctions,
        protected AuctionOfferRepository $offers,
        protected WalletService $walletService,
        protected GatewayManager $gatewayManager,

    ) {}

    /**
     * Generate Invoice PDF and return URL
     */
    public function generateInvoicePdf(Auction $auction): string
    {
        $config = [
            'title' => __('Invoice').' #'.$auction->id,
            'show_watermark_image' => true,
            'watermark_image_path' => public_path('supplier/images/logo.png'),
            'watermark_image_alpha' => 0.1,
            'watermark_image_size' => 'D',
        ];

        // Ensure relationships are loaded
        $auction->load(['organization', 'address', 'paymentMethod', 'offers.items.product', 'offers.items.variant']);

        $pdf = \Mccarlosen\LaravelMpdf\Facades\LaravelMpdf::loadView('auction::invoice', compact('auction'), [], $config);

        $fileName = 'auction-invoice-'.$auction->id.'.pdf';
        $path = 'invoices/'.$fileName;

        \Illuminate\Support\Facades\Storage::disk('public')->put($path, $pdf->output());

        return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
    }

    public function downloadInvoice(int $id, object $org): JsonResponse
    {
        $auction = $this->auctions->findForOrganization($id, $org);
        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }
        $url = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'auction.invoice',
            now()->addMinutes(30),
            ['id' => $auction->id]
        );

        return Responder::success(['invoice_url' => $url], __('Invoice link generated successfully'));
    }

    public function listForOrganization(object $org, string $order = 'desc'): JsonResponse
    {
        $list = $this->auctions->listByOrganization($org, $order, request('search'));

        return Responder::success(\Modules\Auction\App\Http\Resources\OrganizationAuctionResource::collection($list), __('Auctions retrieved successfully'));
    }

    public function showForOrganization(int $id, object $org): JsonResponse
    {
        $auction = $this->auctions->findForOrganization($id, $org);
        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        return Responder::success(new \Modules\Auction\App\Http\Resources\AuctionResource($auction), __('Auction retrieved successfully'));
    }

    public function storeForOrganization(object $org, array $data): JsonResponse
    {
        try {
            DB::beginTransaction();

            $auction = Auction::create([
                'organization_id' => $org->id,
                'organization_type' => get_class($org),
                'product_type' => is_array($data['product_type']) ? $data['product_type'] : [$data['product_type']],
                'payment_type' => $data['payment_type'] ?? null,
                'address_id' => $data['address_id'],
                'delivery_duration' => $data['delivery_duration'],
                'notes' => $data['notes'] ?? null,
                'status' => AuctionStatus::WAITING_FOR_OFFERS,
            ]);

            $this->auctions->addItems($auction, $data['items']);

            if (! empty($data['attachments'])) {
                foreach ($data['attachments'] as $file) {
                    $auction->addMedia($file)->toMediaCollection('attachments');
                }
            }

            DB::commit();

            // Notify suppliers who have pricing for all auction items
            try {
                $auction->load('items');
                $suppliersToNotify = \Modules\Supplier\App\Models\Supplier::query()
                    ->where('is_active', true)
                    ->canServeAuction($auction)
                    ->get();

                foreach ($suppliersToNotify as $supplier) {
                    $supplier->notify(new \Modules\Auction\Notifications\NewAuctionNotification($auction));
                    \Modules\Auction\Models\AuctionSupplier::firstOrCreate([
                        'auction_id' => $auction->id,
                        'supplier_id' => $supplier->id,
                        'supplier_type' => get_class($supplier),
                    ], [
                        'status' => \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS,
                    ]);
                    \Log::info('Auction supplier copy created', ['auction_id' => $auction->id, 'supplier_id' => $supplier->id]);
                }
            } catch (\Throwable $e) {
            }

            return Responder::success($auction->load('items'), __('Auction created successfully'));
        } catch (\Throwable $e) {
            DB::rollBack();

            return Responder::error($e->getMessage(), [], 500);
        }
    }

    public function acceptOffer(object $org, int $auctionId, array $data): JsonResponse
    {
        $auction = $this->auctions->findForOrganization($auctionId, $org);
        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if ($auction->supplier_id) {
            return Responder::error(__('Auction already has an accepted offer'), [], 400);
        }

        $offer = $this->offers->find($data['offer_id']);
        if (! $offer || $offer->auction_id !== $auction->id) {
            return Responder::error(__('Invalid Offer'), [], 400);
        }

        try {
            DB::beginTransaction();

            // Update Offer Status
            $this->offers->accept($offer);

            // Calculate fees and totals
            $base = (float) $offer->price;

            // Shipping
            $shipping = 0.0;
            if ($offer->shipping_company_id) {
                $shippingCompany = Company::find($offer->shipping_company_id);
                if ($shippingCompany && $shippingCompany->type === Company::TYPE_SHIPPING) {
                    $shipping = (float) $shippingCompany->fees;
                }
            }

            // Purchase Fee & Financial Ops -> Disabled for Auction as per requirement
            $purchaseFee = 0.0;
            $financialOps = 0.0;

            // Commission -> From Auction Settings
            $commissionPercent = (float) setting('fees_auction_commission_percent', setting('fees_supplier_commission_percent', 0));

            $commissionAmount = round(($base * $commissionPercent) / 100, 2);
            $subtotalForOrg = $base + $shipping + $purchaseFee + $financialOps; // Commission is supplier-side, not added
            $minOrder = (float) setting('fees_minimum_order', 0);
            $minAdjust = 0.0;
            if ($minOrder > 0 && $subtotalForOrg < $minOrder) {
                $minAdjust = round($minOrder - $subtotalForOrg, 2);
            }

            // VAT Calculation
            $vatPercent = (float) setting('fees_vat_percent', 15);
            // Taxable amount is base price (products) + other fees, but explicitly excluding shipping based on user requirement
            // If user wants VAT on products only:
            $taxableAmount = $base + $purchaseFee + $financialOps + $minAdjust;
            $vatAmount = round(($taxableAmount * $vatPercent) / 100, 2);

            $totalAmount = $subtotalForOrg + $minAdjust + $vatAmount; // subtotalForOrg already includes shipping
            $newStatus = AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT;
            $paymentLink = null;
            if (! empty($data['payment_method_id'])) {
                $paymentMethod = PaymentMethod::find($data['payment_method_id']);
                $paymentMethodName = $paymentMethod ? strtolower($paymentMethod->name) : '';

                // Always record transaction regardless of payment method
                // Check if wallet payment to deduct balance
                $isWalletPayment = in_array($paymentMethodName, ['wallet', 'المحفظة', 'محفظة']);

                if ($isWalletPayment) {
                    $balance = $this->walletService->getUserBalance($org);
                    if ($balance < $totalAmount) {
                        throw new \Exception(__('Insufficient wallet balance'));
                    }
                    $this->walletService->payment(
                        $org,
                        $totalAmount,
                        'دفع قيمة المزاد رقم #'.$auction->id,
                        [
                            'order_id' => $auction->id,
                            'auction_id' => $auction->id,
                            'payment_method_name' => $paymentMethod->name ?? 'Wallet',
                        ]
                    );
                    $newStatus = AuctionStatus::PAID_AND_PROCESSING;
                } else {
                    // For non-wallet payments (Cash, Visa, etc.), record transaction for history but don't deduct balance
                    // We use generateTransaction directly via a new helper or exposing it
                    // Or we can use deposit then payment to simulate flow? No, that affects balance.
                    // We need a way to record "Payment" that doesn't check/deduct wallet balance but shows in history.
                    // Let's assume we want to show it as a "Payment" type transaction.
                    // We'll use a custom method or just create the transaction record.
                    // Since WalletService::payment enforces balance check, we'll need to manually create the transaction record.

                    // We'll use the wallet service to get walletable info and then create transaction
                    // But WalletService::generateTransaction is public.
                    // However, we need balanceBefore/After. For external payment, balance doesn't change.
                    $balance = $this->walletService->getUserBalance($org);
                    $this->walletService->generateTransaction(
                        $org,
                        $totalAmount,
                        TransactionType::PAYMENT,
                        TransactionStatus::COMPLETED,
                        $balance, // Balance before
                        $balance, // Balance after (unchanged)
                        'دفع قيمة المزاد رقم #'.$auction->id.' عبر '.($paymentMethod->name ?? 'Unknown'),
                        [
                            'order_id' => $auction->id,
                            'auction_id' => $auction->id,
                            'payment_method_name' => $paymentMethod->name ?? 'Unknown',
                            'is_external_payment' => true,
                        ]
                    );

                    if ($paymentMethodName === 'cash') {
                        $newStatus = AuctionStatus::PAID_AND_PROCESSING;
                    } else {
                        $init = $this->initializeAuctionPayment($auction, $org, $totalAmount, (int) $data['payment_method_id']);
                        $paymentLink = (string) ($init['payment_link'] ?? '');
                        $newStatus = $init['new_status'] ?? AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE;
                    }
                }
            } elseif (! empty($data['bank_id']) || ! empty($data['company_id'])) {
                $newStatus = AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE;

                $balance = $this->walletService->getUserBalance($org);
                $paymentMethodName = 'Unknown';
                if (! empty($data['bank_id'])) {
                    $bank = \Modules\Dashboard\Models\Bank::find($data['bank_id']);
                    $paymentMethodName = $bank ? 'Bank Transfer - '.$bank->name : 'Bank Transfer';
                } elseif (! empty($data['company_id'])) {
                    $company = \Modules\Company\App\Models\Company::find($data['company_id']);
                    $paymentMethodName = $company ? 'Finance Company - '.$company->name : 'Finance Company';
                }

                $this->walletService->generateTransaction(
                    $org,
                    $totalAmount,
                    TransactionType::PAYMENT,
                    TransactionStatus::PENDING,
                    $balance,
                    $balance,
                    'دفع قيمة المزاد رقم #'.$auction->id.' عبر '.$paymentMethodName,
                    [
                        'order_id' => $auction->id,
                        'auction_id' => $auction->id,
                        'payment_method_name' => $paymentMethodName,
                        'is_external_payment' => true,
                    ]
                );
            }

            $auction->update([
                'status' => $newStatus,
                'supplier_id' => $offer->supplier_id,
                'payment_method_id' => $data['payment_method_id'] ?? null,
                'bank_id' => $data['bank_id'] ?? null,
                'company_id' => $data['company_id'] ?? null,
                'fees_shipping' => $shipping,
                'fees_purchase' => $purchaseFee,
                'fees_financial_operations' => $financialOps,
                'fees_platform_commission' => $commissionAmount,
                'fees_minimum_adjustment' => $minAdjust,
                'fees_vat' => $vatAmount,
                'total_amount' => $totalAmount,
                'shipping_company_id' => $offer->shipping_company_id,
                'insurance_company_id' => $offer->insurance_company_id,
            ]);

            // Save auction attachments to supplier files upon acceptance
            foreach ($auction->getMedia('attachments') as $media) {
                SupplierFile::firstOrCreate([
                    'supplier_id' => $offer->supplier_id,
                    'media_id' => $media->id,
                ]);
            }

            // Credit Supplier
            if ($newStatus === AuctionStatus::PAID_AND_PROCESSING && ! empty($data['payment_method_id']) && $offer->supplier) {
                $supplierAmount = $auction->total_amount - $auction->fees_platform_commission;
                $this->walletService->deposit(
                    $offer->supplier,
                    $supplierAmount,
                    'إيداع قيمة المزاد رقم #'.$auction->id,
                    'auction',
                    null,
                    null,
                    TransactionStatus::COMPLETED
                );
            }

            if ($offer->supplier) {
                $offer->supplier->notify(new OfferAcceptedNotification($offer));
            }

            \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                ->where('supplier_id', $offer->supplier_id)
                ->where('supplier_type', get_class($offer->supplier))
                ->update([
                    'status' => $newStatus,
                    'closed_at' => null,
                ]);

            // Reject all other offers and close their supplier copies
            \Modules\Auction\Models\AuctionOffer::where('auction_id', $auction->id)
                ->where('id', '!=', $offer->id)
                ->update(['status' => 'rejected']);

            \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                ->where(function ($q) use ($offer) {
                    $q->where('supplier_id', '!=', $offer->supplier_id)
                        ->orWhere('supplier_type', '!=', get_class($offer->supplier));
                })
                ->update([
                    'status' => \Modules\Auction\Enums\AuctionStatus::CLOSED,
                    'closed_at' => now(),
                ]);

            $rejectedOffers = \Modules\Auction\Models\AuctionOffer::where('auction_id', $auction->id)
                ->where('id', '!=', $offer->id)
                ->with('supplier')
                ->get();
            foreach ($rejectedOffers as $rej) {
                if ($rej->supplier) {
                    $tokens = method_exists($rej->supplier, 'deviceTokens') ? $rej->supplier->deviceTokens->pluck('token')->filter()->unique()->values()->all() : [];
                    $rej->supplier->notify(new PushNotificationMessage(
                        titleAr: 'تم رفض عرض السعر',
                        titleEn: 'Offer Rejected',
                        messageAr: "تم رفض عرض السعر الخاص بك للمزاد رقم #{$auction->id}",
                        messageEn: "Your offer for auction #{$auction->id} has been rejected.",
                        to: null,
                        tokens: $tokens,
                        type: 'offer_rejected',
                        additionalData: ['auction_id' => $auction->id, 'offer_id' => $rej->id]
                    ));
                }
            }

            DB::commit();

            $auction = $auction->refresh();
            $responseData = ['auction' => $auction];
            if (! empty($paymentLink)) {
                $responseData['payment_link'] = $paymentLink;
            }

            return Responder::success(new OrganizationAuctionResource($auction), __('Offer accepted successfully'));
        } catch (\Throwable $e) {
            DB::rollBack();

            return Responder::error($e->getMessage(), [], 500);
        }
    }

    protected function initializeAuctionPayment(Auction $auction, object $org, float $totalAmount, ?int $paymentMethodId): array
    {
        $driverRecord = \Modules\GateWays\App\Models\GatewaySetting::query()->where('is_default', true)->first();
        $driverName = $driverRecord ? (string) $driverRecord->driver : (string) config('gateways.default', 'paymob');
        $fullName = (string) ($org->name ?? 'Customer');
        $nameParts = preg_split('/\s+/', trim($fullName)) ?: [];
        $firstName = (string) ($nameParts[0] ?? 'Customer');
        $lastName = (string) (implode(' ', array_slice($nameParts, 1)) ?: 'Customer');
        $gateway = $this->gatewayManager->default();
        $payload = [
            'amount_cents' => (int) round($totalAmount * 100),
            'currency' => $driverName === 'myfatoorah' ? 'SAR' : 'EGP',
            'billing_data' => [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $org->email ?? 'email@example.com',
                'phone_number' => $org->phone ?? '0000000000',
                'apartment' => 'NA',
                'floor' => 'NA',
                'street' => 'NA',
                'building' => 'NA',
                'shipping_method' => 'NA',
                'postal_code' => '0000',
                'city' => 'NA',
                'country' => $driverName === 'myfatoorah' ? 'SA' : 'EG',
                'state' => 'NA',
            ],
            'merchant_order_id' => 'auction_'.$auction->id,
        ];

        if (in_array((int) $paymentMethodId, [2, 3, 4], true)) {
            $payload['user_defined_field'] = 'auction_payment';
        }

        $result = $gateway->createPaymentRequest($payload);
        $paymentLink = (string) ($result['redirect_url'] ?? '');
        $auction->update([
            'payment_driver' => $driverName,
            'gateway_order_id' => (string) ($result['order_id'] ?? ''),
            'payment_redirect_url' => $paymentLink,
        ]);

        $newStatus = in_array((int) $paymentMethodId, [2, 3, 4], true)
            ? $auction->status
            : AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE;

        return [
            'payment_link' => $paymentLink,
            'new_status' => $newStatus,
        ];
    }

    protected function initializePayment(Order $order): void
    {
        // dd(vars: $order);
        try {
            $paymentMethod = $order->paymentMethod;
            if (! $paymentMethod) {
                return;
            }

            // Skip cash-like methods
            $name = strtolower(trim($paymentMethod->name));
            if (in_array($name, ['cash', 'cod', 'cash on delivery'], true)) {
                return;
            }

            $gateway = $this->gatewayManager->default();
            $driverRecord = \Modules\GateWays\App\Models\GatewaySetting::query()->where('is_default', true)->first();
            $driverName = $driverRecord ? (string) $driverRecord->driver : (string) config('gateways.default', 'paymob');
            $fullName = (string) $order->user->name;
            $nameParts = preg_split('/\s+/', trim($fullName)) ?: [];
            $firstName = (string) ($nameParts[0] ?? 'Customer');
            $lastName = (string) (implode(' ', array_slice($nameParts, 1)) ?: 'Customer');

            $result = $gateway->createPaymentRequest([
                'amount_cents' => (int) round($order->total * 100),
                'currency' => $driverName === 'myfatoorah' ? 'SAR' : 'EGP',
                'billing_data' => [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $order->user->email,
                    'phone_number' => $order->user->phone ?? '0000000000',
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
                'merchant_order_id' => $order->order_number,
            ]);

            $order->update([
                'payment_driver' => $driverName,
                'gateway_order_id' => (string) ($result['order_id'] ?? ''),
                'payment_token' => (string) ($result['payment_token'] ?? ''),
                'payment_redirect_url' => (string) ($result['redirect_url'] ?? ''),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Order payment initialization failed', ['message' => $e->getMessage()]);
            // Do not fail order creation on payment init error; log separately if needed
        }
    }

    public function listForSuppliers(): JsonResponse
    {
        $list = $this->auctions->paginateAvailableForSuppliers();

        return Responder::success($list, __('Available auctions retrieved successfully'));
    }

    public function markReceived(object $org, int $auctionId): JsonResponse
    {
        $auction = Auction::where('id', $auctionId)
            ->where('organization_id', $org->id)
            ->where('organization_type', get_class($org))
            ->first();

        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if ($auction->status !== AuctionStatus::SHIPPED_AND_WAITING_DELIVERY) {
            return Responder::error(__('Invalid Status Transition'), [], 400);
        }

        $auction->update([
            'status' => AuctionStatus::RECEIVED,
            'closed_at' => now(),
        ]);

        if ($auction->supplier) {
            \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                ->where('supplier_id', $auction->supplier_id)
                ->where('supplier_type', get_class($auction->supplier))
                ->update([
                    'status' => AuctionStatus::RECEIVED,
                    'closed_at' => now(),
                ]);
            $auction->supplier->notify(new AuctionStatusChangedNotification($auction, AuctionStatus::RECEIVED));
        }

        return Responder::success($auction->refresh(), __('Auction marked as received'));
    }

    public function confirmPayment(object $org, int $auctionId, array $data): JsonResponse
    {
        $auction = Auction::where('id', $auctionId)
            ->where('organization_id', $org->id)
            ->where('organization_type', get_class($org))
            ->first();

        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if ($auction->status !== AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE) {
            return Responder::error(__('Invalid Status Transition'), [], 400);
        }

        try {
            DB::beginTransaction();

            if (! empty($data['attachments'])) {
                foreach ($data['attachments'] as $file) {
                    $auction->addMedia($file)->toMediaCollection('attachments');
                }
            }

            $auction->update([
                'status' => AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
            ]);

            if ($auction->supplier) {
                \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                    ->where('supplier_id', $auction->supplier_id)
                    ->where('supplier_type', get_class($auction->supplier))
                    ->update([
                        'status' => AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
                        'closed_at' => null,
                    ]);
                $auction->supplier->notify(new AuctionStatusChangedNotification($auction, AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL));
            }

            // Credit Supplier
            if ($auction->supplier) {
                $supplierAmount = $auction->total_amount - $auction->fees_platform_commission;
                $this->walletService->deposit(
                    $auction->supplier,
                    $supplierAmount,
                    'إيداع قيمة المزاد رقم #'.$auction->id,
                    'auction',
                    null,
                    null,
                    \Modules\Wallet\Enums\TransactionStatus::COMPLETED
                );
            }

            // Ensure new and existing auction attachments are in supplier files
            if ($auction->supplier_id) {
                foreach ($auction->getMedia('attachments') as $media) {
                    SupplierFile::firstOrCreate([
                        'supplier_id' => $auction->supplier_id,
                        'media_id' => $media->id,
                    ]);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            return Responder::error($e->getMessage(), [], 500);
        }

        return Responder::success($auction->refresh(), __('Payment confirmed'));
    }

    public function approveCancellationRequest(object $supplier, int $auctionId): JsonResponse
    {
        $auction = Auction::with('organization', 'supplier')
            ->where('id', $auctionId)
            ->where('supplier_id', $supplier->id)
            ->first();

        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if ($auction->cancellation_status !== 'pending') {
            return Responder::error(__('Invalid Status Transition'), [], 400);
        }

        $paidStatuses = [
            AuctionStatus::PAID_AND_PROCESSING,
            AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
            AuctionStatus::PROCESSED,
            AuctionStatus::SHIPPING,
            AuctionStatus::SHIPPED_AND_WAITING_DELIVERY,
        ];

        $isPaid = in_array($auction->status, $paidStatuses, true);
        $isCompanyPayment = ! is_null($auction->company_id);
        $paymentMethodName = strtolower(trim($auction->paymentMethod->name ?? ''));
        $isCashLike = in_array($paymentMethodName, ['cash', 'cod', 'cash on delivery'], true);
        $treatedAsCompanyPayment = $isCompanyPayment || $isCashLike;

        try {
            DB::beginTransaction();

            if ($isPaid && ! $treatedAsCompanyPayment && $auction->organization) {
                $meta = [
                    'auction_id' => $auction->id,
                    'reason_id' => $auction->reason_id,
                    'reason_notes' => $auction->reason_notes,
                    'source' => 'auction_cancel_approved_by_supplier',
                ];

                $this->walletService->refund(
                    $auction->organization,
                    $auction->total_amount,
                    'استرداد قيمة المزاد الملغي رقم #'.$auction->id,
                    $meta
                );
            }

            $auction->update([
                'status' => AuctionStatus::CANCELLED,
                'closed_at' => now(),
                'cancellation_status' => 'approved',
            ]);

            \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                ->update([
                    'status' => AuctionStatus::CANCELLED,
                    'closed_at' => now(),
                ]);

            DB::commit();

            return Responder::success($auction->refresh(), __('Auction cancellation approved'));
        } catch (\Throwable $e) {
            DB::rollBack();

            return Responder::error($e->getMessage(), [], 500);
        }
    }

    public function rejectCancellationRequest(object $supplier, int $auctionId): JsonResponse
    {
        $auction = Auction::where('id', $auctionId)
            ->where('supplier_id', $supplier->id)
            ->first();

        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if ($auction->cancellation_status !== 'pending') {
            return Responder::error(__('Invalid Status Transition'), [], 400);
        }

        try {
            DB::beginTransaction();

            $auction->update([
                'cancellation_status' => 'rejected',
            ]);

            DB::commit();

            return Responder::success($auction->refresh(), __('Auction cancellation rejected'));
        } catch (\Throwable $e) {
            DB::rollBack();

            return Responder::error($e->getMessage(), [], 500);
        }
    }

    public function cancelAuction(object $org, int $auctionId, array $data): JsonResponse
    {
        $auction = Auction::where('id', $auctionId)
            ->where('organization_id', $org->id)
            ->where('organization_type', get_class($org))
            ->first();

        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if (in_array($auction->status, [AuctionStatus::RECEIVED, AuctionStatus::CLOSED, AuctionStatus::CANCELLED], true)) {
            return Responder::error(__('Invalid Status Transition'), [], 400);
        }

        $reasonId = $data['reason_id'] ?? null;
        $reasonNotes = $data['reason_notes'] ?? null;

        try {
            DB::beginTransaction();

            $paidStatuses = [
                AuctionStatus::PAID_AND_PROCESSING,
                AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
                AuctionStatus::PROCESSED,
                AuctionStatus::SHIPPING,
                AuctionStatus::SHIPPED_AND_WAITING_DELIVERY,
            ];

            $isPaid = in_array($auction->status, $paidStatuses, true);
            $isCompanyPayment = ! is_null($auction->company_id);
            $paymentMethodName = strtolower(trim($auction->paymentMethod->name ?? ''));
            $isCashLike = in_array($paymentMethodName, ['cash', 'cod', 'cash on delivery'], true);
            $treatedAsCompanyPayment = $isCompanyPayment || $isCashLike;
            $hasSupplier = (bool) $auction->supplier_id;

            $requiresSupplierApproval = $isPaid && ! $treatedAsCompanyPayment && $hasSupplier;

            if ($requiresSupplierApproval) {
                $auction->update([
                    'cancellation_status' => 'pending',
                    'cancellation_previous_status' => $auction->status->value,
                    'reason_id' => $reasonId,
                    'reason_notes' => $reasonNotes,
                ]);

                if ($auction->supplier) {
                    try {
                        $tokens = method_exists($auction->supplier, 'deviceTokens')
                            ? $auction->supplier->deviceTokens->pluck('token')->filter()->unique()->values()->all()
                            : [];

                        $auction->supplier->notify(new PushNotificationMessage(
                            titleAr: 'طلب إلغاء مزاد',
                            titleEn: 'Auction cancellation requested',
                            messageAr: "تم إرسال طلب إلغاء للمزاد رقم #{$auction->id}",
                            messageEn: "A cancellation request has been sent for auction #{$auction->id}.",
                            to: null,
                            tokens: $tokens,
                            type: 'auction_cancellation_requested',
                            additionalData: [
                                'auction_id' => $auction->id,
                                'order_id' => $auction->id,
                            ]
                        ));
                    } catch (\Throwable $e) {
                    }
                }
            } else {
                if ($isPaid && ! $treatedAsCompanyPayment) {
                    $meta = [
                        'auction_id' => $auction->id,
                        'reason_id' => $reasonId,
                        'reason_notes' => $reasonNotes,
                        'source' => 'auction_cancel_immediate',
                    ];

                    $this->walletService->refund(
                        $org,
                        $auction->total_amount,
                        'استرداد قيمة المزاد الملغي رقم #'.$auction->id,
                        $meta
                    );
                }

                $auction->update([
                    'status' => AuctionStatus::CANCELLED,
                    'reason_id' => $reasonId,
                    'reason_notes' => $reasonNotes,
                    'closed_at' => now(),
                    'cancellation_status' => $isPaid ? 'approved' : null,
                    'cancellation_previous_status' => $isPaid ? $auction->status->value : null,
                ]);

                \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                    ->update([
                        'status' => AuctionStatus::CANCELLED,
                        'closed_at' => now(),
                    ]);

                if ($auction->supplier_id) {
                    if ($auction->supplier) {
                        $auction->supplier->notify(new AuctionStatusChangedNotification($auction, AuctionStatus::CANCELLED));
                    }
                } else {
                    $auctionSuppliers = \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)->get();
                    foreach ($auctionSuppliers as $auctionSupplier) {
                        if ($auctionSupplier->supplier) {
                            $auctionSupplier->supplier->notify(new AuctionStatusChangedNotification($auction, AuctionStatus::CANCELLED));
                        }
                    }
                }
            }

            DB::commit();

            return Responder::success($auction->refresh(), __('Auction cancelled successfully'));
        } catch (\Throwable $e) {
            DB::rollBack();

            return Responder::error($e->getMessage(), [], 500);
        }
    }

    public function rateAuction(object $org, int $id, array $data): JsonResponse
    {
        $auction = $this->auctions->findForOrganization($id, $org);
        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        try {
            DB::beginTransaction();

            foreach ($data['ratings'] as $ratingData) {
                $type = $ratingData['type'];
                $targetId = null;

                switch ($type) {
                    case \Modules\Auction\Models\AuctionRating::TYPE_SUPPLIER:
                        $targetId = $auction->supplier_id;
                        break;
                    case \Modules\Auction\Models\AuctionRating::TYPE_SHIPPING_COMPANY:
                        $targetId = $auction->shipping_company_id;
                        break;
                    case \Modules\Auction\Models\AuctionRating::TYPE_INSURANCE_COMPANY:
                        $targetId = $auction->insurance_company_id;
                        break;
                    case \Modules\Auction\Models\AuctionRating::TYPE_PLATFORM:
                    case \Modules\Auction\Models\AuctionRating::TYPE_CUSTOMER_SERVICE:
                    case \Modules\Auction\Models\AuctionRating::TYPE_SERVICES:
                        $targetId = null;
                        break;
                }

                // Skip if target is missing for specific types
                if (in_array($type, [
                    \Modules\Auction\Models\AuctionRating::TYPE_SUPPLIER,
                    \Modules\Auction\Models\AuctionRating::TYPE_SHIPPING_COMPANY,
                    \Modules\Auction\Models\AuctionRating::TYPE_INSURANCE_COMPANY,
                ]) && is_null($targetId)) {
                    continue;
                }

                \Modules\Auction\Models\AuctionRating::updateOrCreate(
                    [
                        'auction_id' => $auction->id,
                        'rater_type' => get_class($org),
                        'rater_id' => $org->id,
                        'rated_type' => $type,
                        'rated_target_id' => $targetId,
                    ],
                    [
                        'rating' => $ratingData['rating'],
                        'comment' => $ratingData['comment'] ?? null,
                    ]
                );
            }

            DB::commit();

            return Responder::success([], __('Ratings submitted successfully'));
        } catch (\Throwable $e) {
            DB::rollBack();

            return Responder::error($e->getMessage(), [], 500);
        }
    }
}
