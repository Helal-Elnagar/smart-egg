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
                  <span class="notification-no"></span>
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
                  <a href="#"> حذف الحساب </a>
                </div>
              </div>
            </li>
            <li class="hidden-lg hidden-md">
              <i class="las la-bars top-header-list-icon menu-id"></i>
            </li>
          </ul>
          <a href="#" class="language-anchor hidden-xs hidden-sm">English</a>
        </div>
      </div>
    </div>
  </div>
</header>
