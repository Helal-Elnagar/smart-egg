<?php

namespace Modules\Auction\App\Services;

use App\Facades\Responder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\Auction\App\Repositories\AuctionOfferRepository;
use Modules\Auction\App\Repositories\AuctionRepository;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Models\Auction;
use Modules\Auction\Models\AuctionOffer;
use Modules\Auction\Notifications\NewOfferReceivedNotification;
use Modules\Auction\Notifications\OfferAcceptedNotification;
use Modules\Supplier\App\Models\SupplierFile;
use Modules\Wallet\Services\WalletService;
use Modules\Dashboard\Models\PaymentMethod;

class AuctionService
{
    public function __construct(
        protected AuctionRepository $auctions,
        protected AuctionOfferRepository $offers,
        protected WalletService $walletService
    ) {}

    public function listForOrganization(object $org): JsonResponse
    {
        $list = $this->auctions->paginateByOrganization($org);

        return Responder::success($list, __('Auctions retrieved successfully'));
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
                'product_type' => $data['product_type'],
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

            // Notify all active suppliers about the new auction
            try {
                $suppliers = \Modules\Supplier\App\Models\Supplier::where('is_active', true)->get(['id']);
                foreach ($suppliers as $supplier) {
                    $supplier->notify(new \Modules\Auction\Notifications\NewAuctionNotification($auction));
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
        $auction = Auction::where('id', $auctionId)
            ->where('organization_id', $org->id)
            ->where('organization_type', get_class($org))
            ->first();

        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if ($auction->status !== AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE) {
            return Responder::error(__('Auction is not open for accepting offers'), [], 400);
        }

        $offer = AuctionOffer::with('supplier')
            ->where('id', $data['offer_id'])
            ->where('auction_id', $auction->id)
            ->first();

        if (! $offer) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        try {
            DB::beginTransaction();

            $offer->update(['status' => 'accepted']);
            AuctionOffer::where('auction_id', $auction->id)
                ->where('id', '!=', $offer->id)
                ->update(['status' => 'rejected']);

            // Calculate fees and totals
            $base = (float) $offer->price;
            $shipping = (float) setting('fees_fixed_shipping_fee', 0);
            $purchaseFee = (float) setting('fees_purchase_fee', 0);
            $financialOps = (float) setting('fees_financial_operations_fee', 0);
            $commissionPercent = (float) setting('fees_supplier_commission_percent', 0);
            $commissionAmount = round(($base * $commissionPercent) / 100, 2);
            $subtotalForOrg = $base + $shipping + $purchaseFee + $financialOps; // Commission is supplier-side, not added
            $minOrder = (float) setting('fees_minimum_order', 0);
            $minAdjust = 0.0;
            if ($minOrder > 0 && $subtotalForOrg < $minOrder) {
                $minAdjust = round($minOrder - $subtotalForOrg, 2);
            }
            $totalAmount = $subtotalForOrg + $minAdjust;

            $newStatus = AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT;
            if (! empty($data['payment_method_id'])) {
                $paymentMethod = PaymentMethod::find($data['payment_method_id']);
                if ($paymentMethod && $paymentMethod->name === 'Wallet') {
                    // Check Balance and Pay
                    $balance = $this->walletService->getUserBalance($org);
                    if ($balance < $totalAmount) {
                        throw new \Exception(__('Insufficient wallet balance'));
                    }
                    $this->walletService->payment(
                        $org,
                        $totalAmount,
                        'دفع قيمة المزاد رقم #' . $auction->id
                    );
                }
                $newStatus = AuctionStatus::PAID_AND_PROCESSING;
            } elseif (! empty($data['bank_id']) || ! empty($data['company_id'])) {
                $newStatus = AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE;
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
                'total_amount' => $totalAmount,
            ]);

            // Save auction attachments to supplier files upon acceptance
            foreach ($auction->getMedia('attachments') as $media) {
                SupplierFile::firstOrCreate([
                    'supplier_id' => $offer->supplier_id,
                    'media_id' => $media->id,
                ]);
            }

            if ($offer->supplier) {
                $offer->supplier->notify(new OfferAcceptedNotification($offer));
            }

            DB::commit();

            return Responder::success($auction->refresh(), __('Offer accepted successfully'));
        } catch (\Throwable $e) {
            DB::rollBack();

            return Responder::error($e->getMessage(), [], 500);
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

    public function cancelAuction(object $org, int $auctionId, array $data): JsonResponse
    {
        $auction = Auction::where('id', $auctionId)
            ->where('organization_id', $org->id)
            ->where('organization_type', get_class($org))
            ->first();

        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if (in_array($auction->status, [AuctionStatus::RECEIVED, AuctionStatus::CLOSED], true)) {
            return Responder::error(__('Invalid Status Transition'), [], 400);
        }

        $reasonId = $data['reason_id'] ?? null;
        $reasonNotes = $data['reason_notes'] ?? null;

        $isGateway = (string) $auction->payment_type === 'gateway' || ! empty($auction->payment_method_id);
        $isBankOrCompany = (string) $auction->payment_type !== 'gateway' && empty($auction->payment_method_id);

        if ($isGateway) {
            if ($auction->status !== AuctionStatus::PAID_AND_PROCESSING) {
                return Responder::error(__('Only paid & processing auctions can be cancelled for online/cash payments'), [], 400);
            }
            try {
                DB::beginTransaction();
                $auction->update([
                    'status' => AuctionStatus::CANCELLED,
                    'reason_id' => $reasonId,
                    'reason_notes' => $reasonNotes,
                ]);

                // Refund total amount to organization wallet
                $organization = $auction->organization;
                if ($organization && (float) $auction->total_amount > 0) {
                    /** @var WalletService $wallet */
                    $wallet = app(WalletService::class);
                    $wallet->refund(
                        $organization,
                        (float) $auction->total_amount,
                        sprintf('Refund for cancellation of auction #%d', $auction->id)
                    );
                }

                // Reject all offers
                AuctionOffer::where('auction_id', $auction->id)->update(['status' => 'rejected']);

                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();

                return Responder::error($e->getMessage(), [], 500);
            }
        } elseif ($isBankOrCompany) {
            if ($auction->status !== AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE) {
                return Responder::error(__('Only finance-pending auctions can be cancelled for bank/company payments'), [], 400);
            }

            $auction->update([
                'status' => AuctionStatus::CANCELLED,
                'reason_id' => $reasonId,
                'reason_notes' => $reasonNotes,
            ]);

            AuctionOffer::where('auction_id', $auction->id)->update(['status' => 'rejected']);
        } else {
            return Responder::error(__('Unsupported payment configuration for cancellation'), [], 400);
        }

        return Responder::success($auction->refresh(), __('Auction cancelled'));
    }

    public function showForSupplier(int $id): JsonResponse
    {
        $auction = Auction::with([
                'items.product',
                'items.variant',
                'paymentMethod',
                'bank',
                'company',
                'address',
                'media',
                'offers.supplier',
                'offers.items.product',
                'offers.items.variant',
            ])
            ->find($id);
        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        return Responder::success(new \Modules\Auction\App\Http\Resources\AuctionResource($auction), __('Auction retrieved successfully'));
    }

    public function submitOffer(object $supplier, int $auctionId, array $data): JsonResponse
    {
        $auction = Auction::with('organization')->find($auctionId);
        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if ($auction->status !== AuctionStatus::WAITING_FOR_OFFERS) {
            return Responder::error(__('This auction is not accepting offers'), [], 400);
        }

        $existing = $this->offers->getSupplierOffer($auction->id, $supplier->id, get_class($supplier));

        if ($existing) {
            $existing->update([
                'price' => $data['price'],
                'notes' => $data['notes'] ?? null,
                'status' => 'pending',
            ]);

            if ($auction->organization) {
                $auction->organization->notify(new NewOfferReceivedNotification($existing));
            }

            return Responder::success($existing, __('Offer updated successfully'));
        }

        $offer = AuctionOffer::create([
            'auction_id' => $auction->id,
            'supplier_id' => $supplier->id,
            'supplier_type' => get_class($supplier),
            'price' => $data['price'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        if ($auction->organization) {
            $auction->organization->notify(new NewOfferReceivedNotification($offer));
        }

        return Responder::success($offer, __('Offer submitted successfully'));
    }

    public function markPaidAndProcessing(object $supplier, int $auctionId): JsonResponse
    {
        $auction = Auction::where('id', $auctionId)
            ->where('supplier_id', $supplier->id)
            ->first();

        if (! $auction) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if (! in_array($auction->status, [
            AuctionStatus::WAITING_FOR_SUPPLIER_ACCEPTANCE,
            AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
        ], true)) {
            return Responder::error(__('Invalid Status Transition'), [], 400);
        }

        $auction->update(['status' => AuctionStatus::PAID_AND_PROCESSING]);

        return Responder::success($auction->refresh(), __('Status updated to paid and processing'));
    }

    // Helper methods removed as they are now in AuctionResource

}
