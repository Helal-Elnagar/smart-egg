@extends('supplier::website.partials.master')
@section('title', __('Smart Egg / Notifications'))
@section('header')
  @include('supplier::website.partials.top-header')
@endsection
@section('content')
    <!--  dashboard -->
    <div class="container">
      <div class="dashboard-section">
        @include('supplier::website.partials.sidebar')
        <div class="dashboard-content">
          <div class="dashboard-title-bar">
            <h2 class="dashboard-title"> {{ __('Notifications') }} </h2>
            <div style="display: flex; align-items: center; gap: 10px;">
                <form action="{{ route('supplier.website.notifications.delete_all') }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete all notifications?') }}');" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-all-btn">
                    <i class="las la-trash trash-icon"></i> {{ __('Delete All') }} 
                    </button>
                </form>

                <div class="dropdown-wrapper" style="position: relative;">
                    <button id="toggle-read-options" class="dots-btn" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #555; padding: 0 5px; transition: color 0.3s;">
                        <i class="las la-ellipsis-v"></i>
                    </button>
                    <div id="read-options-menu" class="read-options-menu" style="display: none; position: absolute; left: 0; top: 100%; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 4px; z-index: 10; min-width: 180px; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s ease;">
                        <button id="mark-all-read-btn" style="display: block; width: 100%; padding: 10px 15px; text-align: right; background: none; border: none; cursor: pointer; font-size: 14px; color: #333; transition: background 0.2s;">
                            {{ __('Mark all as read') }}
                        </button>
                    </div>
                </div>
            </div>
          </div>
          
          <div id="notifications-container">
            @if($notifications->isEmpty())
                <p class="text-center no-notifications">{{ __('No notifications') }}</p>
            @else
                @include('supplier::website.pages.partials.notification_items')
            @endif
          </div>

          @if($notifications->hasMorePages())
            <div class="text-center mt-4">
                <button id="load-more-btn" class="main-btn" data-next-page="{{ $notifications->nextPageUrl() }}">
                     {{ __('Show More') }}
                </button>
            </div>
          @endif
        
        </div>
      </div>
    </div>
  @include('supplier::website.partials.footer')
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle menu logic
        const toggleBtn = document.getElementById('toggle-read-options');
        const menu = document.getElementById('read-options-menu');
        const markAllBtn = document.getElementById('mark-all-read-btn');

        if (toggleBtn && menu) {
            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (menu.style.display === 'none') {
                    menu.style.display = 'block';
                    // Trigger reflow
                    void menu.offsetWidth;
                    menu.style.opacity = '1';
                    menu.style.transform = 'translateY(0)';
                } else {
                    menu.style.opacity = '0';
                    menu.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        menu.style.display = 'none';
                    }, 300);
                }
            });

            // Close when clicking outside
            document.addEventListener('click', function(e) {
                if (!menu.contains(e.target) && e.target !== toggleBtn && !toggleBtn.contains(e.target)) {
                    menu.style.opacity = '0';
                    menu.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        menu.style.display = 'none';
                    }, 300);
                }
            });
        }

        // Hover effect for dots
        if (toggleBtn) {
            toggleBtn.addEventListener('mouseover', function() {
                this.style.color = '#000';
            });
            toggleBtn.addEventListener('mouseout', function() {
                this.style.color = '#555';
            });
        }

        // Hover effect for button
        if (markAllBtn) {
            markAllBtn.addEventListener('mouseover', function() {
                this.style.backgroundColor = '#f5f5f5';
            });
            markAllBtn.addEventListener('mouseout', function() {
                this.style.backgroundColor = 'transparent';
            });

            markAllBtn.addEventListener('click', function() {
                // AJAX call to mark all as read
                fetch('{{ route("supplier.website.notifications.read_all") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Hide menu
                        menu.style.opacity = '0';
                        menu.style.transform = 'translateY(-10px)';
                        setTimeout(() => {
                            menu.style.display = 'none';
                        }, 300);

                        // Update UI: Remove unread styling
                        const unreadBlocks = document.querySelectorAll('.unread-block');
                        unreadBlocks.forEach(block => {
                            block.classList.remove('unread-block');
                        });

                        // Optional: Update header notification count if exists
                        const notifCount = document.querySelector('.notification-no');
                        if (notifCount) {
                            notifCount.style.display = 'none';
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        }

        const loadMoreBtn = document.getElementById('load-more-btn');
        const container = document.getElementById('notifications-container');

        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function() {
                const url = this.getAttribute('data-next-page');
                if (!url) return;

                // Disable button and show loading state
                const originalText = this.innerText;
                this.disabled = true;
                this.innerText = '{{ __('Loading...') }}';

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'include' // Important for auth cookies
                })
                .then(response => response.json())
                .then(data => {
                    // Append new notifications
                    container.insertAdjacentHTML('beforeend', data.html);

                    // Update or remove load more button
                    if (data.has_more && data.next_page_url) {
                        this.setAttribute('data-next-page', data.next_page_url);
                        this.disabled = false;
                        this.innerText = originalText;
                    } else {
                        this.remove();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.disabled = false;
                    this.innerText = originalText;
                });
            });
        }
    });
</script>
@endpush
