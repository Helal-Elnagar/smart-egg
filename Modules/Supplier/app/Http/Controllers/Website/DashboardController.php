<?php

namespace Modules\Supplier\App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Models\Auction;
use Modules\Auction\Models\AuctionOffer;
use Modules\Wallet\Services\WalletService;

class DashboardController extends Controller
{
    public function index()
    {
        $supplier = auth('supplier')->user();

        $assignedQuery = Auction::query()->where('supplier_id', $supplier->id);

        $ongoingStatuses = [
            AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT,
            AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE,
            AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
            AuctionStatus::PAID_AND_PROCESSING,
            AuctionStatus::PROCESSED,
            AuctionStatus::SHIPPING,
            AuctionStatus::SHIPPED_AND_WAITING_DELIVERY,
            AuctionStatus::RECEIVED,

        ];

        $totalSales = (float) Auction::query()
            ->where('supplier_id', $supplier->id)
            ->whereIn('status', $ongoingStatuses)
            ->sum('total_amount');

        $platformCommissionTotal = (float) Auction::query()
            ->where('supplier_id', $supplier->id)
                        ->whereIn('status', $ongoingStatuses)

            ->sum('fees_platform_commission');

        $acceptedOffers = AuctionOffer::query()
            ->where('supplier_id', $supplier->id)
            ->where('supplier_type', get_class($supplier))
            ->where('status', 'accepted')
            ->with('auction')
            ->get();

        $totalProfit = max(0.0, $totalSales - $platformCommissionTotal);

        $newOrdersCount = (int) Auction::query()
            ->where('status', AuctionStatus::WAITING_FOR_OFFERS)
            ->availableForSupplier($supplier)
            ->count();

        $ongoingOrdersCount = (int) $assignedQuery->clone()->whereIn('status', $ongoingStatuses)->count();
        $completedOrdersCount = (int) $assignedQuery->clone()->where('status', AuctionStatus::RECEIVED)->count();
        $endedOrdersCount = (int) $assignedQuery->clone()->where('status', AuctionStatus::CLOSED)->count();
        $canceledOrdersCount = (int) $assignedQuery->clone()->where('status', AuctionStatus::CANCELLED)->count();

        $receivableStatuses = [
            AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT,
            AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE,
            AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
        ];

        $receivablesTotal = (float) app(WalletService::class)->getUserBalance($supplier);

        $acceptedOffersCount = (int) AuctionOffer::query()
            ->where('supplier_id', $supplier->id)
            ->where('supplier_type', get_class($supplier))
            ->where('status', 'accepted')
            ->count();

        $rejectedOffersCount = (int) AuctionOffer::query()
            ->where('supplier_id', $supplier->id)
            ->where('supplier_type', get_class($supplier))
            ->where('status', 'rejected')
            ->count();

        return view('supplier::website.pages.home', compact(
            'totalSales',
            'totalProfit',
            'platformCommissionTotal',
            'newOrdersCount',
            'ongoingOrdersCount',
            'completedOrdersCount',
            'endedOrdersCount',
            'canceledOrdersCount',
            'receivablesTotal',
            'acceptedOffersCount',
            'rejectedOffersCount'
        ));
    }
}
