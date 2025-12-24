<?php

namespace Modules\Supplier\App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Models\Auction;
use Modules\Auction\Models\AuctionOffer;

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
        ];

        $totalSales = (float) Auction::query()
            ->where('supplier_id', $supplier->id)
            ->whereIn('status', $ongoingStatuses)
            ->sum('total_amount');

        $platformCommissionTotal = (float) Auction::query()
            ->where('supplier_id', $supplier->id)
            ->sum('fees_platform_commission');

        $acceptedOffers = AuctionOffer::query()
            ->where('supplier_id', $supplier->id)
            ->where('supplier_type', get_class($supplier))
            ->where('status', 'accepted')
            ->with('auction')
            ->get();

        $totalProfit = (float) $acceptedOffers->sum(function ($offer) {
            $commission = (float) ($offer->auction->fees_platform_commission ?? 0);
            return max(0.0, (float) $offer->price - $commission);
        });

        $newOrdersCount = (int) Auction::query()
            ->where('status', AuctionStatus::WAITING_FOR_OFFERS)
            ->count();

        $ongoingOrdersCount = (int) $assignedQuery->clone()->whereIn('status', $ongoingStatuses)->count();
        $completedOrdersCount = (int) $assignedQuery->clone()->where('status', AuctionStatus::RECEIVED)->count();
        $endedOrdersCount = (int) $assignedQuery->clone()->where('status', AuctionStatus::CLOSED)->count();

        $receivableStatuses = [
            AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT,
            AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE,
            AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
        ];

        $receivablesTotal = (float) $acceptedOffers->filter(function ($offer) use ($receivableStatuses) {
            return in_array($offer->auction->status, $receivableStatuses, true);
        })->sum(function ($offer) {
            $commission = (float) ($offer->auction->fees_platform_commission ?? 0);
            return max(0.0, (float) $offer->price - $commission);
        });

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
            'receivablesTotal',
            'acceptedOffersCount',
            'rejectedOffersCount'
        ));
    }
}

