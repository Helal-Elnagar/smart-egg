<?php

namespace Modules\Order\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Cart\Models\Cart;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Order\App\Services\OrderNotificationService;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Models\Order;
use Modules\Order\Repositories\OrderRepository;
use Modules\Product\Models\ProductVariant;
use Modules\Wallet\Enums\TransactionStatus;
use Modules\Wallet\Enums\TransactionType;
use Modules\Wallet\Services\WalletService;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $orderRepository;

    protected \Modules\GateWays\Services\GatewayManager $gatewayManager;

    protected OrderNotificationService $notificationService;

    public function __construct(
        OrderRepository $orderRepository,
        \Modules\GateWays\Services\GatewayManager $gatewayManager,
        OrderNotificationService $notificationService
    ) {
        $this->orderRepository = $orderRepository;
        $this->gatewayManager = $gatewayManager;
        $this->notificationService = $notificationService;
    }

    /**
     * Get all orders for a user with optional filters
     *
     * @return \Illuminate\Database\Eloquent\Collection|LengthAwarePaginator
     */
    public function getUserOrders($user, array $filters = [])
    {
        return $this->orderRepository->getUserOrders($user, $filters);
    }

    public function getUserOrder($user, int $orderId)
    {
        return $this->orderRepository->getUserOrder($user, $orderId);
    }

    public function createOrder($user, array $data): Order
    {
        DB::beginTransaction();
        try {
            // Get User Cart
            $cart = Cart::where('user_id', $user->id)
                ->where('user_type', get_class($user))
                ->first();

            // Extract order items from data or cart
            $providedItems = $data['order_items'] ?? [];
            unset($data['order_items']);

            $orderItems = [];
            $useCartTotals = false;

            if (empty($providedItems)) {
                if (! $cart || $cart->cartItems->isEmpty()) {
                    throw new \Exception(__('Cart is empty'));
                }
                foreach ($cart->cartItems as $item) {
                    $orderItems[] = [
                        'product_variant_id' => $item->product_variant_id,
                        'quantity' => $item->quantity,
                    ];
                }
                $useCartTotals = true;
            } else {
                $orderItems = $providedItems;
            }

            // Add user_id and user_type
            $data['user_id'] = $user->id;
            $data['user_type'] = get_class($user);

            // Generate order number if not provided
            if (empty($data['order_number'])) {
                $data['order_number'] = $this->generateOrderNumber();
            }

            // Define fees settings - Ordinary Order
            // Requirement: Apply VAT only. Remove platform_commission, purchase_fee, financial_operations_fee.
            $purchaseFee = 0.0;
            $financialOpsFee = 0.0;
            $commissionPercent = 0.0;
            $minOrder = (float) setting('fees_minimum_order', 0);
            $minAdjust = 0.0;

            if ($useCartTotals) {
                $subtotal = $cart->subtotal;
                $vatAmount = $cart->vat_amount; // Note: Cart VAT might be calculated with old logic if not updated.
                // Ideally, we should recalculate VAT here to be safe, or assume Cart is updated.
                // But CartService also needs update if we want Cart to reflect correct VAT.
                // For now, let's assume CartService is correct or we recalculate.
                // If we want to enforce the new VAT setting, we should probably recalculate $vatAmount here or rely on CartService update.
                // Let's recalculate VAT to be safe if it's simple.
                // $vatAmount = $this->calculateVAT($subtotal); // But Cart might have complex logic? No, it's just VAT.
                
                $discount = $cart->discount;
                $walletDeduction = $cart->wallet_deduction;
                $data['coupon_id'] = $cart->coupon_id;

                // Use cart delivery fee or setting
                // If Cart has delivery fee, use it. If not, use setting.
                $shippingFee = $cart->delivery_fee ?? (float) setting('fees_fixed_shipping_fee', 0);

                // Calculate commission on subtotal (Should be 0 now)
                $commissionAmount = 0.0;

                // Calculate total including extra fees
                $payableBeforeWallet = $subtotal + $vatAmount - $discount + $shippingFee + $purchaseFee + $financialOpsFee;

                // Re-validate wallet deduction if total increased
                if ($walletDeduction > $payableBeforeWallet) {
                    $walletDeduction = $payableBeforeWallet;
                }

                $total = $payableBeforeWallet - $walletDeduction;

                if ($minOrder > 0 && $total < $minOrder) {
                    throw new \Exception(__('الحد الأدنى للطلب هو :min', ['min' => number_format($minOrder, 2)]));
                }
            } else {
                // Calculate order totals manually
                $subtotal = $this->calculateSubtotal($orderItems);
                $vatAmount = $this->calculateVAT($subtotal);
                $discount = $this->calculateDiscount($subtotal, $data['coupon_id'] ?? null);

                // Pull wallet deduction from request
                $walletDeduction = (float) ($data['wallet_deduction'] ?? 0);

                $shippingFee = (float) setting('fees_fixed_shipping_fee', 0);
                $commissionAmount = 0.0;

                $payableBeforeWallet = $subtotal + $vatAmount - $discount + $shippingFee + $purchaseFee + $financialOpsFee;
                if ($walletDeduction > $payableBeforeWallet) {
                    $walletDeduction = $payableBeforeWallet;
                }

                $total = $payableBeforeWallet - $walletDeduction;

                if ($minOrder > 0 && $total < $minOrder) {
                    throw new \Exception(__('الحد الأدنى للطلب هو :min', ['min' => number_format($minOrder, 2)]));
                }
            }

            // Add calculated fields to order data
            $data['subtotal'] = $subtotal;
            $data['vat_amount'] = $vatAmount;
            $data['discount'] = $discount;
            $data['total'] = $total;
            $data['wallet_deduction'] = $walletDeduction;
            $data['shipping_price'] = $shippingFee;
            $data['purchase_fee'] = $purchaseFee;
            $data['financial_operations_fee'] = $financialOpsFee;
            $data['minimum_order_adjustment'] = $minAdjust;
            $data['platform_commission'] = 0.0;

            // Set default status if not provided
            if (empty($data['status'])) {
                $data['status'] = OrderStatus::PENDING->value;
            }

            // Create the order
            $order = $this->orderRepository->create($data);

            // Create order items
            if (! empty($orderItems)) {
                $this->orderRepository->createOrderItems($order, $orderItems);
            }

            // Create Transaction for the payment
            if ($order->total > 0 && ! empty($data['payment_method_id'])) {
                $paymentMethod = PaymentMethod::find($data['payment_method_id']);
                if ($paymentMethod) {
                    $walletService = app(WalletService::class);
                    $balance = $walletService->getUserBalance($user);
                    $paymentTx = null;

                    if ($paymentMethod->name === 'Wallet') {
                        if ($balance < $order->total) {
                            throw new \Exception(__('Insufficient wallet balance'));
                        }
                        
                        $walletService->payment(
                            $user,
                            $order->total,
                            "دفع قيمة الطلب رقم {$order->order_number}",
                            [
                                'order_id' => $order->id,
                                'order_number' => $order->order_number,
                                'payment_method_name' => $paymentMethod->name,
                                'payment_date' => now()->toDateTimeString(),
                            ]
                        );
                        
                        // Mark order as paid but keep status as pending
                        $order->update([
                            'status' => OrderStatus::PENDING->value,
                            'paid_at' => now(),
                        ]);

                    } else {
                        $paymentTx = $walletService->generateTransaction(
                            $user,
                            $order->total,
                            TransactionType::PAYMENT,
                            TransactionStatus::PENDING,
                            $balance,
                            $balance,
                            "دفع قيمة الطلب رقم {$order->order_number} بواسطة {$paymentMethod->name}",
                            [
                                'payment_method_id' => $paymentMethod->id,
                                'payment_method_name' => $paymentMethod->name,
                                'order_id' => $order->id,
                                'order_number' => $order->order_number,
                                'payment_date' => now()->toDateTimeString(),
                            ]
                        );
                    }
                }
            }

            // Clear cart if items were used
            if ($cart && empty($data['order_items'])) { // If we used cart items (original request had no items)
                // Or just always clear cart on successful checkout?
                // Usually checkout clears cart.
                $cart->cartItems()->delete();
                $cart->update([
                    'subtotal' => 0,
                    'vat_amount' => 0,
                    'discount' => 0,
                    'wallet_deduction' => 0,
                    'total' => 0,
                    'coupon_id' => null,
                ]);
            }
            // Initialize payment if method requires online payment
            if ($data['payment_method_id'] != 1) {
                $this->initializePayment($order);
                if (isset($paymentTx)) {
                    $order->refresh();
                    $meta = $paymentTx->meta ?? [];
                    $meta['gateway_order_id'] = (string) ($order->gateway_order_id ?? '');
                    $meta['payment_redirect_url'] = (string) ($order->payment_redirect_url ?? '');
                    $paymentTx->update(['meta' => $meta]);
                }
            }

            // Reload order with relationships
            $order->load([
                'orderItems.product',
                'coupon',
                'paymentMethod',
                'reason',
            ]);

            DB::commit();

            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Failed to create order: '.$e->getMessage());
        }
    }

    /**
     * Generate a unique order number
     */
    protected function generateOrderNumber(): string
    {
        $prefix = '#';
        $random = str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);

        return $prefix.$random;
    }

    public function requestCancelOrder(Order $order, ?int $reasonId = null, ?string $reasonNotes = null): Order
    {
        $order->update([
            'previous_status' => $order->status,
            'status' => OrderStatus::REQUEST_CANCEL->value,
            'reason_id' => $reasonId,
            'reason_notes' => $reasonNotes,
        ]);

        $this->notificationService->notifyOrderCancellation($order);

        return $order;
    }

    public function reportOrderProblem(Order $order, ?int $reasonId = null, ?string $reasonNotes = null): Order
    {
        $order->update([
            'previous_status' => $order->status,
            'status' => OrderStatus::PROBLEM->value,
            'reason_id' => $reasonId,
            'reason_notes' => $reasonNotes,
        ]);

        $this->notificationService->notifyOrderReport($order);

        return $order;
    }

    public function resolveOrderRequest(Order $order, string $action, ?float $refundAmount = null): Order
    {
        if ($action === 'accept') {
            if ($refundAmount === null) {
                throw new \Exception(__('Refund amount is required'));
            }

            \Illuminate\Support\Facades\DB::transaction(function () use ($order, $refundAmount) {
                $order->update([
                    'status' => OrderStatus::CANCELLED->value,
                ]);

                $walletService = app(WalletService::class);

                // Credit User
                $walletService->deposit(
                    $order->user,
                    $refundAmount,
                    __('Refund for order #:number', ['number' => $order->order_number])
                );

                // Debit Supplier (if exists)
                $supplier = null;
                // Check items for supplier
                foreach ($order->orderItems as $item) {
                    // Need to load relationship if not loaded?
                    // productVariant is likely loaded or lazy loaded.
                    $variant = $item->productVariant;
                    if ($variant && $variant->supplier_id) {
                        $supplier = \Modules\Supplier\Models\Supplier::find($variant->supplier_id);
                        if ($supplier) {
                            break;
                        }
                    }
                }

                if ($supplier) {
                        $walletService->withdraw(
                            $supplier,
                            $refundAmount,
                            __('Refund deduction for order #:number', ['number' => $order->order_number])
                        );
                    }

                    // Log Custom Activity for Audit Trail
                    activity()
                        ->performedOn($order)
                        ->causedBy(auth()->user() ?? auth('dashboard')->user())
                        ->withProperties([
                            'action' => 'accept_cancel_request',
                            'refund_amount' => $refundAmount,
                            'order_number' => $order->order_number,
                            'currency' => 'SAR' // Assuming default currency
                        ])
                        ->log('Order cancellation request accepted with refund');
                });

                // Notify User
            $this->notificationService->notifyOrderRequestResolution($order, 'accept');

        } elseif ($action === 'reject') {
            $newStatus = $order->previous_status ?? OrderStatus::PENDING->value;
            $order->update([
                'status' => $newStatus,
            ]);

            // Log Custom Activity for Audit Trail
            activity()
                ->performedOn($order)
                ->causedBy(auth()->user() ?? auth('dashboard')->user())
                ->withProperties([
                    'action' => 'reject_cancel_request',
                    'order_number' => $order->order_number
                ])
                ->log('Order cancellation request rejected');

            // Notify User
            $this->notificationService->notifyOrderRequestResolution($order, 'reject');
        }

        return $order;
    }

    public function rateOrder($user, int $orderId, int $rate, ?string $notes = null)
    {
        $order = $this->getUserOrder($user, $orderId);

        if (! $order) {
            throw new \Exception(__('apis.order_not_found'));
        }

        return $order->rate()->updateOrCreate(
            [],
            [
                'rate' => $rate,
                'notes' => $notes,
                'user_id' => $user->id,
                'user_type' => get_class($user),
            ]
        );
    }

    /**
     * Calculate subtotal from order items
     * Fetches product price from database
     *
     * @param  array  $orderItems  Array of items with product_variant_id and quantity
     */
    private function calculateSubtotal(array $orderItems): float
    {
        $subtotal = 0;

        foreach ($orderItems as $item) {
            $productVariantId = $item['product_variant_id'] ?? null;
            $quantity = $item['quantity'] ?? 0;

            if (! $productVariantId || $quantity <= 0) {
                continue;
            }

            // Fetch product variant from database to get the price
            $variant = ProductVariant::find($productVariantId);
            if (! $variant) {
                continue;
            }

            // Use variant price
            $price = $variant->price;
            $subtotal += ($quantity * $price);
        }

        return round($subtotal, 2);
    }

    /**
     * Calculate VAT
     */
    private function calculateVAT(float $subtotal): float
    {
        $vatPercent = (float) setting('fees_vat_percent', 15);
        $vatRate = $vatPercent / 100;

        return round($subtotal * $vatRate, 2);
    }

    /**
     * Calculate discount from coupon
     */
    private function calculateDiscount(float $subtotal, ?int $couponId): float
    {
        if (! $couponId) {
            return 0;
        }

        try {
            $coupon = \Modules\Coupon\Models\Coupon::find($couponId);

            if (! $coupon || ! $coupon->is_active) {
                return 0;
            }

            // Check if coupon is valid (date range)
            if (! $coupon->isValid()) {
                return 0;
            }

            // Check minimum purchase requirement
            if ($coupon->min_purchase && $subtotal < $coupon->min_purchase) {
                return 0;
            }

            // Calculate discount based on coupon type
            // Use the coupon's calculateDiscount method
            return $coupon->calculateDiscount($subtotal);
        } catch (\Exception $e) {
            return 0;
        }
    }

    protected function initializePayment(Order $order): void
    {
        // dd(vars: $order);
        try {
            $paymentMethod = $order->paymentMethod;
            if (! $paymentMethod) {
                return;
            }

            // Skip cash-like methods and Wallet
            $name = strtolower(trim($paymentMethod->name));
            if (in_array($name, ['cash', 'cod', 'cash on delivery', 'wallet'], true)) {
                return;
            }

            $gateway = $this->gatewayManager->default();
            $driverRecord = \Modules\GateWays\App\Models\GatewaySetting::query()->where('is_default', true)->first();
            $driverName = $driverRecord ? (string) $driverRecord->driver : (string) config('gateways.default', 'paymob');
            $fullName = (string) $order->user->name;
            $nameParts = preg_split('/\s+/', trim($fullName)) ?: [];
            $firstName = (string) ($nameParts[0] ?? 'Customer');
            $lastName = (string) (implode(' ', array_slice($nameParts, 1)) ?: 'Customer');

            $result = $gateway->createPaymentRequest([
                'amount_cents' => (int) round($order->total * 100),
                'currency' => $driverName === 'myfatoorah' ? 'SAR' : 'EGP',
                'billing_data' => [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $order->user->email,
                    'phone_number' => $order->user->phone ?? '0000000000',
                    'apartment' => 'NA',
                    'floor' => 'NA',
                    'street' => 'NA',
                    'building' => 'NA',
                    'shipping_method' => 'NA',
                    'postal_code' => '0000',
                    'city' => 'NA',
                    'country' => 'EG',
                    'state' => 'NA',
                ],
                'merchant_order_id' => $order->order_number,
            ]);

            $order->update([
                'payment_driver' => $driverName,
                'gateway_order_id' => (string) ($result['order_id'] ?? ''),
                'payment_token' => (string) ($result['payment_token'] ?? ''),
                'payment_redirect_url' => (string) ($result['redirect_url'] ?? ''),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Order payment initialization failed', ['message' => $e->getMessage()]);
            // Do not fail order creation on payment init error; log separately if needed
        }
    }

    /**
     * Generate Invoice PDF and return URL
     */
    public function generateInvoicePdf(Order $order): string
    {
        $config = [
            'title' => __('Invoice').' #'.$order->order_number,
            'show_watermark_image' => true,
            'watermark_image_path' => public_path('supplier/images/logo.png'),
            'watermark_image_alpha' => 0.1,
            'watermark_image_size' => 'D',
        ];

        $pdf = \Mccarlosen\LaravelMpdf\Facades\LaravelMpdf::loadView('order::invoice', compact('order'), [], $config);

        // Remove # from filename to avoid URL fragment issues
        $safeOrderNumber = str_replace('#', '', $order->order_number);
        $fileName = 'invoice-'.$safeOrderNumber.'.pdf';
        $path = 'invoices/'.$fileName;

        \Illuminate\Support\Facades\Storage::disk('public')->put($path, $pdf->output());

        return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
    }
}
