<?php

namespace Modules\Auction\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Auction\App\Models\Auction;
use Modules\Auction\App\Models\AuctionOffer;
use Modules\Auction\Enums\AuctionStatus;
use App\Facades\Responder;

use Modules\Auction\App\Notifications\NewOfferReceivedNotification;

class SupplierAuctionController extends Controller
{
    public function index(Request $request)
    {
        // Suppliers see auctions waiting for offers
        // Filter by product type? Or just show all?
        // Maybe filter by product types the supplier provides.
        // For now, simple pagination.

        $auctions = Auction::where('status', AuctionStatus::WAITING_FOR_OFFERS)
            ->with(['items.product', 'items.variant', 'paymentMethod', 'organization.city']) // Show minimal info
            ->latest()
            ->paginate(10);

        return Responder::success($auctions, __('Available auctions retrieved successfully'));
    }

    public function show($id)
    {
        $auction = Auction::with(['items.product', 'items.variant', 'paymentMethod', 'address', 'media'])
            ->findOrFail($id);

        return Responder::success($auction, __('Auction retrieved successfully'));
    }

    public function submitOffer(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $auction = Auction::with('organization')->findOrFail($id);

        if ($auction->status !== AuctionStatus::WAITING_FOR_OFFERS) {
            return Responder::error(__('This auction is not accepting offers'), [], 400);
        }

        $user = auth()->user(); // Supplier
        // Ensure user is a supplier? 
        // If route is protected by supplier guard/middleware, it's fine.

        // Check if already offered
        $existingOffer = AuctionOffer::where('auction_id', $auction->id)
            ->where('supplier_id', $user->id)
            ->where('supplier_type', get_class($user))
            ->first();

        if ($existingOffer) {
            $existingOffer->update([
                'price' => $request->price,
                'notes' => $request->notes,
                'status' => 'pending' // Reset status if they update?
            ]);
            
            // Notify organization about update? Maybe not necessary or same notification.
            // For now, let's notify on new offers only or update too.
            // Let's notify on update too as it's a new price.
            if ($auction->organization) {
                $auction->organization->notify(new NewOfferReceivedNotification($existingOffer));
            }

            return Responder::success($existingOffer, __('Offer updated successfully'));
        }

        $offer = AuctionOffer::create([
            'auction_id' => $auction->id,
            'supplier_id' => $user->id,
            'supplier_type' => get_class($user),
            'price' => $request->price,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        if ($auction->organization) {
            $auction->organization->notify(new NewOfferReceivedNotification($offer));
        }

        return Responder::success($offer, __('Offer submitted successfully'));
    }
}
