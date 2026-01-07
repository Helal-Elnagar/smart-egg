@extends('dashboard::layouts.master')

@section('title', __('Notifications'))

@section('breadcrumb')
    <li class="breadcrumb-item active">@lang('Notifications')</li>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="mb-0">@lang('Notifications')</h5>
                <span class="text-muted small">@lang('All push notifications sent to users')</span>
            </div>
            <div>
                <button type="button" class="btn btn-outline-secondary btn-sm js-mark-all-read">
                    <i class="bi bi-check2-all me-1"></i>@lang('Mark All as Read')
                </button>
            </div>
        </div>

        @if($notifications->isEmpty())
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                @lang('No notifications found')
            </div>
        @else
            <div class="notification-feed">
                @foreach($notifications as $notification)
                    @php
                        $data = json_decode($notification->data, true);
                        $isUnread = is_null($notification->read_at);
                        $type = $data['type'] ?? 'general';
                        $payloadData = $data['data'] ?? [];
                        $targetId = $payloadData['auction_id']
                            ?? ($data['auction_id'] ?? ($payloadData['order_id'] ?? ($data['order_id'] ?? ($payloadData['id'] ?? ($data['id'] ?? null)))));

                        $typeLabel = match ($type) {
                            'new_store' => __('New Store'),
                            'new_organization' => __('New Organization'),
                            'new_supplier' => __('New Supplier'),
                            'new_order' => __('New Order'),
                            'cancel_order' => __('Cancel Order'),
                            'report_order' => __('Reported Order'),
                            'new_auction' => __('New Auction'),
                            'auction_status_changed' => __('Auction Status Changed'),
                            'payment_confirmed' => __('Payment Confirmed'),
                            'contact_us' => __('Contact Us Message'),
                            'push_notification' => __('Push Notification'),
                            default => __($type),
                        };

                        $url = '#';
                        if ($targetId) {
                            switch ($type) {
                                case 'contact_us':
                                    if (Route::has('dashboard.contact-us.show')) {
                                        $url = route('dashboard.contact-us.show', $targetId);
                                    }
                                    break;
                                case 'new_order':
                                case 'cancel_order':
                                case 'report_order':
                                    if (Route::has('order.orders.show')) {
                                        $url = route('order.orders.show', $targetId);
                                    }
                                    break;
                                case 'new_auction':
                                case 'auction_status_changed':
                                case 'new_offer_received':
                                case 'payment_confirmed':
                                    if (Route::has('dashboard.auctions.show')) {
                                        $url = route('dashboard.auctions.show', $targetId);
                                    }
                                    break;
                                case 'new_supplier':
                                    if (Route::has('dashboard.suppliers.show')) {
                                        $url = route('dashboard.suppliers.show', $targetId);
                                    }
                                    break;
                                case 'new_organization':
                                    if (Route::has('dashboard.organizations.show')) {
                                        $url = route('dashboard.organizations.show', $targetId);
                                    }
                                    break;
                                case 'new_store':
                                    if (Route::has('dashboard.stores.show')) {
                                        $url = route('dashboard.stores.show', $targetId);
                                    }
                                    break;
                            }
                        }
                    @endphp
                    <div class="notification-item {{ $isUnread ? 'unread' : 'read' }} p-3 mb-3 rounded-3 border bg-white" data-id="{{ $notification->id }}" data-mark-url="{{ route('dashboard.notifications.mark-read', $notification->id) }}">
                        <div class="d-flex align-items-start">
                            @if($isUnread)
                                <span class="notif-dot bg-primary rounded-circle me-2" style="width: 8px; height: 8px; margin-top: 8px;"></span>
                            @endif
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1 position-relative">
                                        <a href="{{ $url }}" class="text-decoration-none text-reset stretched-link js-open-notification" data-id="{{ $notification->id }}" data-url="{{ $url }}">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <span class="badge bg-{{ $isUnread ? 'primary' : 'secondary' }}">
                                                    {{ $typeLabel }}
                                                </span>
                                                <small class="text-muted">
                                                    <i class="bi bi-clock me-1"></i>
                                                    {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                                </small>
                                            </div>
                                            <h6 class="mb-1 fw-bold">
                                                {{ __($data['title_' . app()->getLocale()] ?? $data['title_en'] ?? 'No Title') }}
                                            </h6>
                                            <p class="mb-0 text-muted">
                                                {{ __($data['message_' . app()->getLocale()] ?? $data['message_en'] ?? 'No message') }}
                                            </p>
                                        </a>
                                        
                                        @if(!empty($payloadData))
                                            <div class="mt-2 position-relative" style="z-index: 2;">
                                                <small class="text-muted">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    @foreach($payloadData as $key => $value)
                                                        <span class="badge bg-light text-dark me-1">{{ $key }}: {{ is_array($value) ? json_encode($value) : $value }}</span>
                                                    @endforeach
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="dropdown position-relative" style="z-index: 2;">
                                        <button class="btn btn-sm btn-link text-muted p-0" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            @if($isUnread)
                                                <li>
                                                    <a class="dropdown-item js-mark-read" href="#" data-id="{{ $notification->id }}">
                                                        <i class="bi bi-check me-2"></i>@lang('Mark as Read')
                                                    </a>
                                                </li>
                                            @endif
                                            <li>
                                                <a class="dropdown-item text-danger js-delete" href="#" data-id="{{ $notification->id }}">
                                                    <i class="bi bi-trash me-2"></i>@lang('Delete')
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="mt-2 d-flex align-items-center gap-3 small text-muted">
                                    <span>
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($notification->created_at)->format('Y-m-d H:i:s') }}
                                    </span>
                                    @if($notification->read_at)
                                        <span>
                                            <i class="bi bi-eye me-1"></i>
                                            @lang('Read') {{ \Carbon\Carbon::parse($notification->read_at)->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    document.querySelector('.js-mark-all-read')?.addEventListener('click', async function() {
        if (!confirm('@lang("Mark all notifications as read?")')) return;
        try {
            const response = await fetch('{{ route("dashboard.notifications.mark-all-read") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            if (response.ok) { location.reload(); }
        } catch (error) { console.error('Error:', error); }
    });

    document.querySelectorAll('.js-open-notification').forEach(link => {
        link.addEventListener('click', async function(e) {
            const parent = this.closest('.notification-item');
            const markUrl = parent?.dataset.markUrl;
            const targetUrl = this.dataset.url || this.getAttribute('href') || '#';
            if (markUrl) {
                try {
                    await fetch(markUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } });
                    parent?.classList.remove('unread');
                    const dot = parent?.querySelector('.notif-dot');
                    if (dot) dot.remove();
                } catch (error) { /* noop */ }
            }
            // Proceed to target page
            if (targetUrl && targetUrl !== '#') {
                e.preventDefault();
                window.location.href = targetUrl;
            }
        });
    });

    document.querySelectorAll('.js-mark-read').forEach(btn => {
        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            try {
                const response = await fetch(`{{ route('dashboard.notifications.mark-read', ':id') }}`.replace(':id', id), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                });
                if (response.ok) { location.reload(); }
            } catch (error) { console.error('Error:', error); }
        });
    });

    document.querySelectorAll('.js-delete').forEach(btn => {
        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            if (!confirm('@lang("Delete this notification?")')) return;
            const id = this.dataset.id;
            try {
                const response = await fetch(`{{ route('dashboard.notifications.destroy', ':id') }}`.replace(':id', id), {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                });
                if (response.ok) { location.reload(); }
            } catch (error) { console.error('Error:', error); }
        });
    });
</script>
@endpush
