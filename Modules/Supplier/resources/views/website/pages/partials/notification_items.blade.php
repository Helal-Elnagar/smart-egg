@foreach ($notifications as $notification)
    <a href="{{ route('supplier.website.notifications.read', $notification->id) }}" class="notification-block-link" style="text-decoration: none; color: inherit; display: block;">
        <div class="notification-block {{ is_null($notification->read_at) ? 'unread-block' : '' }}">
            
            <div class="notification-img">
                <img class="notification-image"
                     src="{{ asset('supplier/images/notification.png') }}"
                     alt="notification img">
            </div>

            <div class="notification-text">
                <h6 class="mb-1 fw-bold">
                    {{ $notification->data['title_' . app()->getLocale()] ?? $notification->data['title_ar'] ?? $notification->data['title_en'] ??$notification->data['title'] ?? $notification->data['title'] ?? '' }}
                </h6>
                <p class="notification-paragraph">
                    {{ $notification->data['message_' . app()->getLocale()] ?? $notification->data['message_ar'] ?? $notification->data['message_en'] ??$notification->data['message'] ?? $notification->data['message'] ?? '' }}
                </p>

                <span class="not-date">
                    {{ $notification->created_at->format('Y-m-d - H:i A') }}
                </span>
            </div>

        </div>
    </a>
@endforeach
