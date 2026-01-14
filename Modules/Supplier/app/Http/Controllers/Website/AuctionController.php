<?php

namespace Modules\Supplier\App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\App\Services\AuctionService;
use Modules\Auction\Models\Auction;
use Modules\Auction\Models\AuctionOffer;
use Modules\Auction\Models\AuctionOfferItem;
use Modules\Auction\Notifications\NewOfferReceivedNotification;
use Modules\Company\App\Models\Company;
use Modules\Product\Models\ProductVariant;
use Modules\Setting\Models\Setting;

class AuctionController extends Controller
{
    public function __construct(protected AuctionService $auctionService)
    {
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $direction = $request->get('direction', 'desc');
        $direction = in_array($direction, ['asc', 'desc'], true) ? $direction : 'desc';
        $search = trim((string) $request->get('q'));
        $query = Auction::where(function ($q) use ($user) {
            $q->where(function ($w) use ($user) {
                $w->where('status', AuctionStatus::WAITING_FOR_OFFERS)
                    ->availableForSupplier($user);
            })
                ->orWhere(function ($w) use ($user) {
                    $w->where('status', AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE)
                        ->availableForSupplier($user)
                        ->whereDoesntHave('offers', function ($q2) use ($user) {
                            $q2->where('supplier_id', $user->id)
                                ->where('supplier_type', get_class($user));
                        });
                })
            // Removed blanket CANCELLED permission
                ->orWhereHas('offers', function ($q2) use ($user) {
                    $q2->where('supplier_id', $user->id)
                        ->where('supplier_type', get_class($user));
                })
                ->orWhereHas('supplierAuctions', function ($q3) use ($user) {
                    $q3->where('supplier_id', $user->id)
                        ->where('supplier_type', get_class($user));
                });
        });
        if ($search !== '') {
            $query->where('id', (int) $search);
        }
        $auctions = $query->with([
            'organization',
            'items.product',
            'items.variant',
            'paymentMethod',
            'bank',
            'company',
            'supplierAuctions' => function ($q) use ($user) {
                $q->where('supplier_id', $user->id)
                    ->where('supplier_type', get_class($user));
            },
        ])
            ->withCount('offers')
            ->withCount(['offers as my_offers_count' => function ($q) use ($user) {
                $q->where('supplier_id', $user->id)
                    ->where('supplier_type', get_class($user));
            }])
            ->orderBy('created_at', $direction)
            ->paginate(10)
            ->appends(['q' => $search, 'direction' => $direction]);
        if ($request->ajax()) {
            return view('supplier::website.pages.orders', compact('auctions'));
        }

        return view('supplier::website.pages.orders', compact('auctions'));
    }

    public function show($id)
    {
        $auction = Auction::with(['organization', 'items.product', 'items.variant', 'paymentMethod', 'bank', 'company', 'address', 'media', 'reason'])
            ->findOrFail($id);

        $user = auth()->user();
        $myOffer = $auction->offers()
            ->where('supplier_id', $user->id)
            ->where('supplier_type', get_class($user))
            ->first();

        $offerTimeoutMinutes = (int) (Setting::where('key', 'auction_offer_timeout_hours')->value('value') ?? 24);
        $acceptanceTimeoutMinutes = (int) (Setting::where('key', 'auction_acceptance_timeout_hours')->value('value') ?? 48);

        $offerEndAt = $auction->created_at ? $auction->created_at->copy()->addMinutes($offerTimeoutMinutes) : null;
        $diffSeconds = $offerEndAt ? Carbon::now()->diffInSeconds($offerEndAt, false) : 0;
        $remainingSecs = $offerEndAt ? max(0, $diffSeconds) : 0;
        $offerRemaining = $offerEndAt ? sprintf('%02d:%02d', intdiv($remainingSecs, 60), $remainingSecs % 60) : null;

        $acceptanceEndAt = ($myOffer && $myOffer->created_at)
            ? $myOffer->created_at->copy()->addMinutes($acceptanceTimeoutMinutes)
            : null;
        $acceptanceDiffSeconds = $acceptanceEndAt ? Carbon::now()->diffInSeconds($acceptanceEndAt, false) : 0;
        $acceptanceRemainingSecs = $acceptanceEndAt ? max(0, $acceptanceDiffSeconds) : 0;
        $acceptanceRemaining = $acceptanceEndAt ? sprintf('%02d:%02d', intdiv($acceptanceRemainingSecs, 60), $acceptanceRemainingSecs % 60) : null;

        $offerWindowExpired = $offerEndAt ? Carbon::now()->greaterThan($offerEndAt) : false;
        $acceptanceWindowExpired = $acceptanceEndAt ? $acceptanceDiffSeconds <= 0 : false;

        if ($auction->status === AuctionStatus::WAITING_FOR_OFFERS && $offerWindowExpired) {
            $hasOffers = $auction->offers()->exists();
            if ($hasOffers) {
                $auction->update(['status' => AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE]);
            } else {
                $auction->update([
                    'status' => AuctionStatus::CANCELLED,
                    'reason_notes' => 'تم الالغاء لعدم وصول عروض اسعار',
                ]);
            }
            $auction->refresh();
        }

        if ($auction->status === AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && $acceptanceWindowExpired) {
            $auction->update([
                'status' => AuctionStatus::CANCELLED,
                'reason_notes' => 'تم الالغاء لانتهاء مهلة قبول العرض',
            ]);

            \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
                ->update([
                    'status' => AuctionStatus::CANCELLED->value,
                    'closed_at' => now(),
                ]);

            $auction->refresh();
        }

        $offerCreatedText = $myOffer && $myOffer->created_at ? $myOffer->created_at->format('H:i - d-m-Y') : null;
        $proposalDeadline = $myOffer && $myOffer->created_at ? $myOffer->created_at->copy()->addMinutes($acceptanceTimeoutMinutes) : null;

        $shippingCompanies = Company::where('type', Company::TYPE_SHIPPING)->where('is_active', true)->get();
        $insuranceCompanies = Company::where('type', Company::TYPE_INSURANCE)->where('is_active', true)->get();

        $supplierCopy = \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
            ->where('supplier_id', $user->id)
            ->where('supplier_type', get_class($user))
            ->first();

        return view('supplier::website.pages.order', compact('auction', 'myOffer', 'offerRemaining', 'offerCreatedText', 'proposalDeadline', 'offerWindowExpired', 'acceptanceRemaining', 'shippingCompanies', 'insuranceCompanies', 'supplierCopy'));
    }

    public function approveCancellation($id)
    {
        $supplier = auth()->user();

        $response = $this->auctionService->approveCancellationRequest($supplier, (int) $id);

        $data = $response->getData(true);
        $status = (int) ($data['status'] ?? $response->getStatusCode());
        $message = $data['message'] ?? __('حدث خطأ ما');

        if ($status !== 200) {
            return back()->with('error', $message);
        }

        return back()->with('success', __('تم قبول طلب إلغاء المزاد'));
    }

    public function rejectCancellation($id)
    {
        $supplier = auth()->user();

        $response = $this->auctionService->rejectCancellationRequest($supplier, (int) $id);

        $data = $response->getData(true);
        $status = (int) ($data['status'] ?? $response->getStatusCode());
        $message = $data['message'] ?? __('حدث خطأ ما');

        if ($status !== 200) {
            return back()->with('error', $message);
        }

        return back()->with('success', __('تم رفض طلب إلغاء المزاد'));
    }

    public function submitOffer(Request $request, $id)
    {
        $request->validate([
            'price' => 'nullable|numeric|min:0',
            'prices' => 'nullable|array',
            'prices.*' => 'numeric|min:0',
            'notes' => 'nullable|string',
            'shipping_company_id' => 'required|exists:companies,id',
            'insurance_company_id' => 'required|exists:companies,id',
        ], [], [
            'shipping_company_id' => 'شركة الشحن',
            'insurance_company_id' => 'شركة التأمين',
            'prices' => 'الأسعار',
            'price' => 'السعر',
            'notes' => 'الملاحظات',
        ]);

        $auction = Auction::with('organization', 'items.product', 'items.variant')->findOrFail($id);
        $user = auth()->user();

        // Validation: Check if offer price is lower than supplier's product pricing
        if ($request->has('prices')) {
            foreach ($auction->items as $item) {
                if (isset($request->prices[$item->id])) {
                    // Treat input as unit price; convert to total for validation
                    $offerItemTotal = (float) $request->prices[$item->id] * (int) $item->quantity;
                    // Calculate unit price from offer (Offer Total / Quantity)
                    $offerUnitPrice = $item->quantity > 0 ? ($offerItemTotal / $item->quantity) : 0;

                    // Get Supplier's Pricing for this product variant
                    $supplierVariant = ProductVariant::where('product_id', $item->product_id)
                        ->where('variant_id', $item->variant_id)
                        ->where('supplier_id', $user->id)
                        ->first();

                    if ($supplierVariant) {
                        // Check if offer unit price is lower than supplier's set price
                        // "price must be lower that the price that the supplier added"
                        // Assuming supplier price is the ceiling/max price? Or simply a reference?
                        // "price must be lower that the price that the supplier added" -> Strict check.
                        if ($offerUnitPrice >= $supplierVariant->price) {
                            $variantName = $item->variant ? ' - '.__($item->variant->name) : '';

                            return back()->withErrors(['prices' => "سعر العرض للمنتج {$item->product->name}{$variantName} يجب أن يكون أقل من سعرك المحدد ({$supplierVariant->price})"])->withInput();
                        }
                    } else {
                        // If product not in supplier pricing, they shouldn't have received this auction.
                        // But if they did, prevent offer.
                        return back()->withErrors(['prices' => "المنتج {$item->product->name} غير موجود في قائمة تسعيرك"])->withInput();
                    }
                }
            }
        }

        $price = $request->price;
        if ($request->has('prices')) {
            // Sum unit price * quantity for all items present
            $total = 0.0;
            foreach ($auction->items as $aItem) {
                if (isset($request->prices[$aItem->id])) {
                    $total += ((float) $request->prices[$aItem->id]) * (int) $aItem->quantity;
                }
            }
            $price = $total;
        }

        if ($price === null) {
            return back()->withErrors(['price' => 'السعر مطلوب'])->withInput();
        }

        if ($auction->supplier_id) {
            return back()->with('error', 'تم قبول عرض لهذا المزاد بالفعل');
        }
        if (! in_array($auction->status, [AuctionStatus::WAITING_FOR_OFFERS, AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE], true)) {
            return back()->with('error', 'هذا المزاد لا يقبل عروض أسعار حالياً');
        }

        $user = auth()->user();

        $existingOffer = AuctionOffer::where('auction_id', $auction->id)
            ->where('supplier_id', $user->id)
            ->where('supplier_type', get_class($user))
            ->first();

        $supplierCopy = \Modules\Auction\Models\AuctionSupplier::firstOrCreate([
            'auction_id' => $auction->id,
            'supplier_id' => $user->id,
            'supplier_type' => get_class($user),
        ], [
            'status' => \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS,
        ]);
        if (in_array($supplierCopy->status, [
            \Modules\Auction\Enums\AuctionStatus::CLOSED,
            \Modules\Auction\Enums\AuctionStatus::CANCELLED,
        ], true)) {
            return back()->with('error', 'لا يمكنك تعديل هذا العرض');
        }

        if ($existingOffer) {
            $existingOffer->update([
                'price' => $price,
                'notes' => $request->notes,
                'status' => 'pending',
                'shipping_company_id' => $request->shipping_company_id,
                'insurance_company_id' => $request->insurance_company_id,
            ]);
            \Log::info('Supplier offer updated', ['auction_id' => $auction->id, 'supplier_id' => $user->id]);

            // Sync per-item prices (store total = unit price * quantity)
            $prices = $request->input('prices', []);
            foreach ($auction->items as $aItem) {
                if (array_key_exists($aItem->id, $prices)) {
                    AuctionOfferItem::updateOrCreate(
                        [
                            'auction_offer_id' => $existingOffer->id,
                            'auction_item_id' => $aItem->id,
                        ],
                        [
                            'product_id' => $aItem->product_id,
                            'variant_id' => $aItem->variant_id,
                            'quantity' => $aItem->quantity,
                            'price' => ((float) $prices[$aItem->id]) * (int) $aItem->quantity,
                        ]
                    );
                }
            }
            $supplierCopy->update(['status' => \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE]);

            if ($auction->organization) {
                $auction->organization->notify(new NewOfferReceivedNotification($existingOffer));
            }

            return back()->with('success', 'تم تحديث عرض السعر بنجاح');
        }

        $hadOffers = $auction->offers()->exists();
        $offer = AuctionOffer::create([
            'auction_id' => $auction->id,
            'supplier_id' => $user->id,
            'supplier_type' => get_class($user),
            'price' => $price,
            'notes' => $request->notes,
            'status' => 'pending',
            'shipping_company_id' => $request->shipping_company_id,
            'insurance_company_id' => $request->insurance_company_id,
        ]);
        \Log::info('Supplier offer created', ['auction_id' => $auction->id, 'supplier_id' => $user->id]);

        // Save per-item prices (store total = unit price * quantity)
        $prices = $request->input('prices', []);
        foreach ($auction->items as $aItem) {
            if (array_key_exists($aItem->id, $prices)) {
                AuctionOfferItem::updateOrCreate(
                    [
                        'auction_offer_id' => $offer->id,
                        'auction_item_id' => $aItem->id,
                    ],
                    [
                        'product_id' => $aItem->product_id,
                        'variant_id' => $aItem->variant_id,
                        'quantity' => $aItem->quantity,
                        'price' => ((float) $prices[$aItem->id]) * (int) $aItem->quantity,
                    ]
                );
            }
        }

        $supplierCopy->update(['status' => \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE]);
        if (! $hadOffers) {
            $auction->update(['status' => AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE]);
        }

        if ($auction->organization) {
            $auction->organization->notify(new NewOfferReceivedNotification($offer));
        }

        return back()->with('success', 'تم إرسال عرض السعر بنجاح');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $auction = Auction::with('offers')->findOrFail($id);

        $user = auth()->user();

        $accepted = $auction->offers()
            ->where('supplier_id', $user->id)
            ->where('supplier_type', get_class($user))
            ->where('status', 'accepted')
            ->exists();

        if (! $accepted) {
            return back()->with('error', 'لا يمكنك تحديث حالة هذا المزاد');
        }

        $supplierCopy = \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
            ->where('supplier_id', $user->id)
            ->where('supplier_type', get_class($user))
            ->first();
        if ($supplierCopy && in_array($supplierCopy->status, [AuctionStatus::CLOSED, AuctionStatus::CANCELLED], true)) {
            return back()->with('error', 'هذه النسخة مغلقة ولا يمكن تغيير حالتها');
        }

        $current = $auction->status->value;
        $targetVal = $request->input('status');
        $target = AuctionStatus::tryFrom($targetVal);
        if (! $target) {
            return back()->withErrors(['status' => 'حالة غير صحيحة']);
        }

        $allowed = [
            AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT->value => [AuctionStatus::PAID_AND_PROCESSING->value],
            AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL->value => [AuctionStatus::PAID_AND_PROCESSING->value],
            AuctionStatus::PAID_AND_PROCESSING->value => [AuctionStatus::PROCESSED->value],
            AuctionStatus::PROCESSED->value => [AuctionStatus::SHIPPING->value],
            AuctionStatus::SHIPPING->value => [AuctionStatus::SHIPPED_AND_WAITING_DELIVERY->value],
            AuctionStatus::SHIPPED_AND_WAITING_DELIVERY->value => [AuctionStatus::RECEIVED->value],
        ];

        if (! isset($allowed[$current]) || ! in_array($targetVal, $allowed[$current], true)) {
            return back()->with('error', 'لا يمكن الانتقال لهذه الحالة من الحالة الحالية');
        }

        $auction->update(['status' => AuctionStatus::from($targetVal)]);

        \Modules\Auction\Models\AuctionSupplier::where('auction_id', $auction->id)
            ->where('supplier_id', $user->id)
            ->where('supplier_type', get_class($user))
            ->update([
                'status' => AuctionStatus::from($targetVal),
                'closed_at' => null,
            ]);

        try {
            $targetStatus = AuctionStatus::from($targetVal);

            $currentLocale = app()->getLocale();
            app()->setLocale('ar');
            $statusAr = $targetStatus->label();
            app()->setLocale('en');
            $statusEn = $targetStatus->label();
            app()->setLocale($currentLocale);

            $user->notify(new PushNotificationMessage(
                titleAr: 'تم تحديث حالة المزاد',
                titleEn: 'Auction Status Updated',
                messageAr: "تم تغيير حالة المزاد رقم #{$auction->id} إلى: {$statusAr}",
                messageEn: "Auction #{$auction->id} status changed to: {$statusEn}",
                type: 'auction_status_changed',
                additionalData: ['auction_id' => $auction->id, 'order_id' => $auction->id]
            ));
        } catch (\Throwable $e) {
            \Log::error('Failed to notify supplier of status update: '.$e->getMessage());
        }

        return back()->with('success', 'تم تحديث حالة المزاد');
    }
}
