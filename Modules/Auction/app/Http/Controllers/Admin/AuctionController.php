<?php

namespace Modules\Auction\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\Auction\App\Models\Auction;
use Illuminate\Http\Request;

class AuctionController extends Controller
{
    public function index()
    {
        $auctions = Auction::with(['organization', 'items.product', 'items.variant'])
            ->latest()
            ->paginate(15);
            
        return view('auction::admin.index', compact('auctions'));
    }

    public function show($id)
    {
        $auction = Auction::with(['organization', 'items.product', 'items.variant', 'offers.supplier', 'paymentMethod', 'address'])
            ->findOrFail($id);
            
        return view('auction::admin.show', compact('auction'));
    }
}
