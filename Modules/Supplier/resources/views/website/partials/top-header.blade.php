<header>
  <div class="top-header">
    <div class="container">
      <div class="nav-header">
        <div class="img-logo">
          <a href="{{ route('supplier.website.home') }}">
            <img src="{{ asset('supplier/images/fav.png') }}" class="img-responsive" />
          </a>
        </div>
        <div class="header-icons-and-language">
          <ul class="top-header-list">
            <li>
              <a href="{{ route('supplier.website.notifications') }}">
                <div class="notification-icon">
                  <i class="las la-bell top-header-list-icon"></i>
                  @php($unreadCount = auth('supplier')->check() ? auth('supplier')->user()->unreadNotifications()->count() : 0)
                  @if($unreadCount > 0)
                  <span class="notification-no"></span>
                  @endif
                </div>
              </a>
            </li>
            <li>
              <div class="dropdown dropdown-div">
                <button class="dropbtn">
                  <i class="las la-user top-header-list-icon"></i>
                </button>
                <div class="dropdown-content">
                  <form action="{{ route('supplier.auth.logout') }}" method="post" style="margin:0;">
                    @csrf
                    <button type="submit" class="dropdown-link" style="background:none; border:0; padding:8px 12px; width:100%; text-align:right;">تسجيل خروج</button>
                  </form>
                  <a href="#" onclick="event.preventDefault(); document.getElementById('delete-account-modal').style.display='block';" style="color: red;"> حذف الحساب </a>
                </div>
              </div>
            </li>
            <li class="hidden-lg hidden-md">
              <i class="las la-bars top-header-list-icon menu-id"></i>
            </li>
          </ul>
          <a href="{{ request()->fullUrlWithQuery(['locale' => app()->getLocale() == 'ar' ? 'en' : 'ar']) }}" class="language-anchor hidden-xs hidden-sm">{{ app()->getLocale() == 'ar' ? 'English' : 'عربي' }}</a>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- Delete Account Modal -->
<div id="delete-account-modal" class="modal" style="display:none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
  <div class="modal-content" style="background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 80%; max-width: 500px; border-radius: 8px;">
    <div style="text-align: center;">
        <h4 style="margin-bottom: 15px; color: #dc3545;">تأكيد حذف الحساب</h4>
        <p style="margin-bottom: 20px;">هل أنت متأكد أنك تريد حذف حسابك؟ لا يمكن التراجع عن هذا الإجراء.</p>
        
        <div style="display: flex; justify-content: center; gap: 10px;">
            <button onclick="document.getElementById('delete-account-modal').style.display='none'" style="padding: 8px 16px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">إلغاء</button>
            
            <form action="{{ route('supplier.auth.delete_account') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" style="padding: 8px 16px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">حذف الحساب</button>
            </form>
        </div>
    </div>
  </div>
</div>
