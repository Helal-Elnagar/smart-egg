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
            <form action="{{ route('supplier.website.notifications.delete_all') }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete all notifications?') }}');">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-all-btn">
                  <i class="las la-trash trash-icon"></i> {{ __('Delete All') }} 
                </button>
            </form>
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
