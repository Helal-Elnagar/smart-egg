<?php

namespace Modules\Auction\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Auction\Models\Auction;

class AuctionController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Auction::class,
            'auction::admin.partials.table',
            itemsKey: 'items',
            with: ['organization', 'paymentMethod', 'bank', 'company']
        );
    }

    public function show($id)
    {
        $auction = Auction::with(['organization', 'items.product', 'items.variant', 'offers.supplier', 'paymentMethod', 'bank', 'company', 'address'])
            ->findOrFail($id);

        return view('auction::admin.show', compact('auction'));
    }
}
