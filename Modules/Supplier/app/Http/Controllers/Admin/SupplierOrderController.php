<?php

namespace Modules\Supplier\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Auction\Models\Auction;

class SupplierOrderController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Auction::class,
            'supplier::admin.orders.partials.table',
            itemsKey: 'items',
            with: ['organization', 'paymentMethod', 'bank', 'company', 'supplier', 'supplierAuctions']
        );
    }

    public function show($id)
    {
        $auction = Auction::with([
            'organization',
            'items.product',
            'items.variant',
            'paymentMethod',
            'bank',
            'company',
            'address',
            'media',
            'reason',
            'ratings',
            'offers.items.product',
            'offers.items.variant',
        ])->findOrFail($id);

        $myOffer = null;
        if ($auction->supplier_id && $auction->supplier_type) {
            $myOffer = $auction->offers()
                ->where('supplier_id', $auction->supplier_id)
                ->where('supplier_type', $auction->supplier_type)
                ->first();
        } else {
            $myOffer = $auction->offers()->latest()->first();
        }

        $supplierCopy = null;
        if ($auction->supplier_id && $auction->supplier_type) {
            $supplierCopy = \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                ->where('supplier_id', $auction->supplier_id)
                ->where('supplier_type', $auction->supplier_type)
                ->first();
        }

        return view('supplier::admin.orders.show', compact('auction', 'myOffer', 'supplierCopy'));
    }
}
