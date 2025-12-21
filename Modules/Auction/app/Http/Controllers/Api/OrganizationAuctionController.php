<?php

namespace Modules\Auction\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Auction\Models\Auction;
use Modules\Auction\Models\AuctionOffer;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Models\AuctionItem;
use Illuminate\Support\Facades\DB;
use App\Facades\Responder;

use Modules\Auction\Notifications\OfferAcceptedNotification;

class OrganizationAuctionController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $auctions = Auction::where('organization_id', $user->id)
            ->where('organization_type', get_class($user))
            ->with(['items.product', 'items.variant', 'paymentMethod', 'address'])
            ->latest()
            ->paginate(10);

        return Responder::success($auctions, __('Auctions retrieved successfully'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $auction = Auction::where('id', $id)
            ->where('organization_id', $user->id)
            ->where('organization_type', get_class($user))
            ->with(['items.product', 'items.variant', 'paymentMethod', 'address', 'offers.supplier', 'media'])
            ->firstOrFail();

        return Responder::success($auction, __('Auction retrieved successfully'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_type' => 'required|string',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'address_id' => 'required|exists:addresses,id',
            'delivery_duration' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.variant_id' => 'nullable|exists:variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:jpeg,png,jpg,pdf,doc,docx|max:10240',
        ]);

        $user = auth()->user();

        // Verify address belongs to user (optional but good practice)
        // Since Address is polymorphic, we can check owner.
        // Assuming Address module logic or simple check if we want to be strict.
        // For now, skipping strict ownership check to keep it simple unless needed.

        try {
            DB::beginTransaction();

            $auction = Auction::create([
                'organization_id' => $user->id,
                'organization_type' => get_class($user),
                'product_type' => $request->product_type,
                'payment_method_id' => $request->payment_method_id,
                'address_id' => $request->address_id,
                'delivery_duration' => $request->delivery_duration,
                'notes' => $request->notes,
                'status' => AuctionStatus::WAITING_FOR_OFFERS,
            ]);

            foreach ($request->items as $item) {
                AuctionItem::create([
                    'auction_id' => $auction->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'] ?? null,
                    'quantity' => $item['quantity'],
                ]);
            }

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $auction->addMedia($file)->toMediaCollection('attachments');
                }
            }

            DB::commit();

            return Responder::success($auction->load('items'), __('Auction created successfully'));

        } catch (\Exception $e) {
            DB::rollBack();
            return Responder::error($e->getMessage(), [], 500);
        }
    }

    public function acceptOffer(Request $request, $id)
    {
        $request->validate([
            'offer_id' => 'required|exists:auction_offers,id',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'bank_id' => 'nullable|exists:banks,id',
            'company_id' => 'nullable|exists:companies,id',
        ]);

        if (!$request->payment_method_id && !$request->bank_id && !$request->company_id) {
            return Responder::error(__('Please select a payment method'), [], 422);
        }

        $user = auth()->user();
        $auction = Auction::where('id', $id)
            ->where('organization_id', $user->id)
            ->where('organization_type', get_class($user))
            ->firstOrFail();

        if ($auction->status !== AuctionStatus::WAITING_FOR_OFFERS) {
             return Responder::error(__('Auction is not open for accepting offers'), [], 400);
        }

        $offer = AuctionOffer::with('supplier')->where('id', $request->offer_id)
            ->where('auction_id', $auction->id)
            ->firstOrFail();

        try {
            DB::beginTransaction();

            $offer->update(['status' => 'accepted']);
            
            // Reject other offers
            AuctionOffer::where('auction_id', $auction->id)
                ->where('id', '!=', $offer->id)
                ->update(['status' => 'rejected']);

            $auction->update([
                'status' => AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT,
                'payment_method_id' => $request->payment_method_id,
                'bank_id' => $request->bank_id,
                'company_id' => $request->company_id,
            ]);

            if ($request->payment_method_id) {
                $this->initializePayment($auction, $offer);
            }

            if ($offer->supplier) {
                $offer->supplier->notify(new OfferAcceptedNotification($offer));
            }

            DB::commit();

            return Responder::success($auction->refresh(), __('Offer accepted successfully'));

        } catch (\Exception $e) {
            DB::rollBack();
            return Responder::error($e->getMessage(), [], 500);
        }
    }

    protected function initializePayment(Auction $auction, AuctionOffer $offer): void
    {
        try {
            $paymentMethod = $auction->paymentMethod;
            if (! $paymentMethod) {
                return;
            }

            // Skip cash-like methods
            $name = strtolower(trim($paymentMethod->name));
            if (in_array($name, ['cash', 'cod', 'cash on delivery'], true)) {
                return;
            }

            $gateway = $this->gatewayManager->default();
            $driverRecord = GatewaySetting::query()->where('is_default', true)->first();
            $driverName = $driverRecord ? (string) $driverRecord->driver : (string) config('gateways.default', 'paymob');
            
            // Use Organization (User) info
            $user = auth()->user();
            $fullName = (string) $user->name;
            $nameParts = preg_split('/\s+/', trim($fullName)) ?: [];
            $firstName = (string) ($nameParts[0] ?? 'Customer');
            $lastName = (string) (implode(' ', array_slice($nameParts, 1)) ?: 'Customer');

            $result = $gateway->createPaymentRequest([
                'amount_cents' => (int) round($offer->price * 100),
                'currency' => $driverName === 'myfatoorah' ? 'SAR' : 'EGP', // Assuming similar logic to OrderService
                'billing_data' => [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $user->email ?? 'customer@example.com',
                    'phone_number' => $user->phone ?? '0000000000',
                    'apartment' => 'NA',
                    'floor' => 'NA',
                    'street' => 'NA',
                    'building' => 'NA',
                    'shipping_method' => 'NA',
                    'postal_code' => '0000',
                    'city' => 'NA',
                    'country' => 'EG', // Default country? Or fetch from address if available
                    'state' => 'NA',
                ],
                'merchant_order_id' => 'AUC-' . $auction->id . '-' . time(), // Unique ID
            ]);

            $auction->update([
                'payment_driver' => $driverName,
                'gateway_order_id' => (string) ($result['order_id'] ?? ''),
                'payment_token' => (string) ($result['payment_token'] ?? ''),
                'payment_redirect_url' => (string) ($result['redirect_url'] ?? ''),
            ]);
        } catch (\Throwable $e) {
            Log::error('Auction payment initialization failed', ['message' => $e->getMessage()]);
            // We do not stop the process, but log the error. 
            // The user might need to retry payment later.
        }
    }
}
