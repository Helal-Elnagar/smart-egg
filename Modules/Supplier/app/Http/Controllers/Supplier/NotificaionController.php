<?php

namespace Modules\Supplier\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class NotificaionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $notifications = auth()->user()
            ->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(perPage: 10);

        if ($request->ajax()) {
            $html = view('supplier::website.pages.partials.notification_items', compact('notifications'))->render();

            return response()->json([
                'html' => $html,
                'has_more' => $notifications->hasMorePages(),
                'next_page_url' => $notifications->nextPageUrl(),
            ]);
        }

        return view('supplier::website.pages.notifications', compact('notifications'));
    }

    public function deleteAll()
    {
        $user = auth()->user();
        if ($user) {
            $user->notifications()->delete();
        }
        return redirect()->route('supplier.website.notifications');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function read(string $id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        // Redirect based on notification type/data
        if (isset($notification->data['order_id'])) {
            return redirect()->route('supplier.website.orders.show', $notification->data['order_id']);
        }

        if (isset($notification->data['auction_id'])) {
            return redirect()->route('supplier.website.orders.show', $notification->data['auction_id']);
        }

        return back();
    }

    public function readAll(Request $request)
    {
        auth()->user()->unreadNotifications->markAsRead();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => __('All notifications marked as read')]);
        }

        return back()->with('success', __('All notifications marked as read'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('supplier::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('supplier::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('supplier::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
