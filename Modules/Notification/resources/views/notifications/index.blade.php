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
                    @endphp
                    <div class="notification-item {{ $isUnread ? 'unread' : 'read' }} p-3 mb-3 rounded-3 border bg-white" data-id="{{ $notification->id }}">
                        <div class="d-flex align-items-start">
                            @if($isUnread)
                                <span class="notif-dot bg-primary rounded-circle me-2" style="width: 8px; height: 8px; margin-top: 8px;"></span>
                            @endif
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="badge bg-{{ $isUnread ? 'primary' : 'secondary' }}">
                                                {{ $data['type'] ?? 'general' }}
                                            </span>
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </small>
                                        </div>
                                        <h6 class="mb-1">
                                            <i class="bi bi-translate me-1 text-primary"></i>
                                            {{ $data['title_en'] ?? 'No Title' }}
                                        </h6>
                                        <h6 class="mb-2 text-muted" dir="rtl">
                                            <i class="bi bi-translate me-1"></i>
                                            {{ $data['title_ar'] ?? 'لا يوجد عنوان' }}
                                        </h6>
                                        <div class="mt-2 bg-light rounded p-2">
                                            <p class="mb-1 small">
                                                <strong>EN:</strong> {{ $data['message_en'] ?? 'No message' }}
                                            </p>
                                            <p class="mb-0 small" dir="rtl">
                                                <strong>AR:</strong> {{ $data['message_ar'] ?? 'لا توجد رسالة' }}
                                            </p>
                                        </div>
                                        @if(!empty($data['data']))
                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    @foreach($data['data'] as $key => $value)
                                                        <span class="badge bg-light text-dark me-1">{{ $key }}: {{ is_array($value) ? json_encode($value) : $value }}</span>
                                                    @endforeach
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="dropdown">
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

    document.querySelectorAll('.js-mark-read').forEach(btn => {
        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            try {
                const response = await fetch(`/dashboard/notifications/${id}/mark-read`, {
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
                const response = await fetch(`/dashboard/notifications/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                });
                if (response.ok) { location.reload(); }
            } catch (error) { console.error('Error:', error); }
        });
    });
</script>
@endpush

