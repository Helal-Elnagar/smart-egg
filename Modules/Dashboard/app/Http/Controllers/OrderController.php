<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Dashboard\App\Http\Requests\Order\StoreRequest;
use Modules\Dashboard\App\Http\Requests\Order\UpdateRequest;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Models\Order;
use Modules\Order\Models\OrderItem;
use Modules\Product\Models\Product;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::query()->with(['user', 'paymentMethod', 'orderItems'])->search($request);

        // Sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortDir = $request->get('sort_dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $allowedSort = ['id', 'order_number', 'status', 'total_amount', 'created_at'];
        if (! in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'id';
        }
        $query->orderBy($sortBy, $sortDir);

        // Pagination
        $perPage = (int) $request->get('per_page', 10);
        $items = $query->paginate($perPage)->appends($request->query());

        if ($request->ajax()) {
            $html = view('dashboard::orders.partials.table', compact('items'))->render();

            return response()->json(['html' => $html]);
        }

        return view('dashboard::orders.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = \App\Models\User::where('is_active', true)->get();
        $statuses = OrderStatus::cases();
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();

        return view('dashboard::orders.create', compact('users', 'statuses', 'paymentMethods', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        // Generate order number if not provided
        if (empty($data['order_number'])) {
            $data['order_number'] = 'ORD-'.strtoupper(uniqid());
        }

        // Extract order items
        $orderItems = $data['order_items'] ?? [];
        unset($data['order_items']);

        // Calculate total amount from items
        if (! empty($orderItems)) {
            $totalAmount = 0;
            foreach ($orderItems as $item) {
                $totalAmount += ($item['unit_price'] * $item['quantity']) - ($item['discount_amount'] ?? 0);
            }
            $data['total_amount'] = $totalAmount;
        }

        $order = Order::create($data);

        // Create order items
        if (! empty($orderItems)) {
            foreach ($orderItems as $item) {
                $item['order_id'] = $order->id;
                $item['total'] = ($item['unit_price'] * $item['quantity']) - ($item['discount_amount'] ?? 0);
                OrderItem::create($item);
            }
        }

        noty()->success('تم إنشاء الطلب بنجاح');

        return to_route('dashboard.orders.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = Order::with(['user', 'paymentMethod', 'orderItems.product'])->findOrFail($id);
        $users = \App\Models\User::where('is_active', true)->get();
        $statuses = OrderStatus::cases();
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();

        return view('dashboard::orders.edit', compact('item', 'users', 'statuses', 'paymentMethods', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        $item = Order::findOrFail($id);
        $data = $request->validated();

        // Extract order items
        $orderItems = $data['order_items'] ?? [];
        unset($data['order_items']);

        // Calculate total amount from items
        if (! empty($orderItems)) {
            $totalAmount = 0;
            foreach ($orderItems as $itemData) {
                $totalAmount += ($itemData['unit_price'] * $itemData['quantity']) - ($itemData['discount_amount'] ?? 0);
            }
            $data['total_amount'] = $totalAmount;
        }

        $item->update($data);

        // Update order items (delete old and create new)
        if (! empty($orderItems)) {
            $item->orderItems()->delete();
            foreach ($orderItems as $itemData) {
                $itemData['order_id'] = $item->id;
                $itemData['total'] = ($itemData['unit_price'] * $itemData['quantity']) - ($itemData['discount_amount'] ?? 0);
                OrderItem::create($itemData);
            }
        }

        noty()->success('تم تحديث الطلب بنجاح');

        return to_route('dashboard.orders.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = Order::with(['user', 'paymentMethod', 'orderItems.product'])->findOrFail($id);

        return view('dashboard::orders.show', compact('item'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = Order::find($id);
        if (! $item) {
            return response()->json(['ok' => false, 'message' => 'الطلب غير موجود'], 404);
        }
        $item->delete();

        return response()->json(['ok' => true]);
    }

    public function bulkDestroy(Request $request)
    {
        $ids = (array) $request->input('ids', []);
        $ids = array_filter(array_map('intval', $ids), fn ($n) => $n > 0);
        if (count($ids) === 0) {
            return response()->json(['ok' => false, 'message' => 'يرجى تحديد العناصر المراد حذفها'], 422);
        }
        Order::whereIn('id', $ids)->delete();

        return response()->json(['ok' => true, 'deleted' => count($ids)]);
    }
}
