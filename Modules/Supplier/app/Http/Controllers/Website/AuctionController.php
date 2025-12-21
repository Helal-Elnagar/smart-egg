<?php

namespace Modules\Supplier\App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Auction\Models\Auction;
use Modules\Auction\Models\AuctionOffer;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Notifications\NewOfferReceivedNotification;

class AuctionController extends Controller
{
    public function index()
    {
        // Show all auctions where status is WAITING_FOR_OFFERS or where this supplier has made an offer
        $user = auth()->user();
        
        $auctions = Auction::where('status', AuctionStatus::WAITING_FOR_OFFERS)
            ->orWhereHas('offers', function($q) use ($user) {
                $q->where('supplier_id', $user->id)
                  ->where('supplier_type', get_class($user));
            })
            ->with(['organization', 'items.product', 'items.variant'])
            ->latest()
            ->paginate(10);

        return view('supplier::website.pages.orders', compact('auctions'));
    }

    public function show($id)
    {
        $auction = Auction::with(['organization', 'items.product', 'items.variant', 'paymentMethod', 'address', 'media'])
            ->findOrFail($id);
            
        $user = auth()->user();
        $myOffer = $auction->offers()
            ->where('supplier_id', $user->id)
            ->where('supplier_type', get_class($user))
            ->first();

        return view('supplier::website.pages.order', compact('auction', 'myOffer'));
    }

    public function submitOffer(Request $request, $id)
    {
        $request->validate([
            'price' => 'nullable|numeric|min:0',
            'prices' => 'nullable|array',
            'prices.*' => 'numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $price = $request->price;
        if ($request->has('prices')) {
            $price = array_sum($request->prices);
        }

        if ($price === null) {
             return back()->withErrors(['price' => 'السعر مطلوب']);
        }

        $auction = Auction::with('organization')->findOrFail($id);

        if ($auction->status !== AuctionStatus::WAITING_FOR_OFFERS) {
            return back()->with('error', 'هذا المزاد لا يقبل عروض أسعار حالياً');
        }

        $user = auth()->user();

        $existingOffer = AuctionOffer::where('auction_id', $auction->id)
            ->where('supplier_id', $user->id)
            ->where('supplier_type', get_class($user))
            ->first();

        if ($existingOffer) {
            $existingOffer->update([
                'price' => $price,
                'notes' => $request->notes,
                'status' => 'pending'
            ]);
            
            if ($auction->organization) {
                $auction->organization->notify(new NewOfferReceivedNotification($existingOffer));
            }

            return back()->with('success', 'تم تحديث عرض السعر بنجاح');
        }

        $offer = AuctionOffer::create([
            'auction_id' => $auction->id,
            'supplier_id' => $user->id,
            'supplier_type' => get_class($user),
            'price' => $price,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        if ($auction->organization) {
            $auction->organization->notify(new NewOfferReceivedNotification($offer));
        }

        return back()->with('success', 'تم إرسال عرض السعر بنجاح');
    }
}
