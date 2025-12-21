<div class="navgition">
  <i class="las la-times menu-id bars-icon hidden-lg hidden-md"></i>
  <ul class="my-account-list big-menu list-unstyled">
    <li class="{{ request()->routeIs('supplier.website.home') ? 'active' : '' }}">
      <i class="las la-chart-pie nav-icon"></i>
      <a href="{{ route('supplier.website.home') }}"> الإحصائيات </a>
    </li>
    <li class="{{ request()->routeIs('supplier.website.orders') ? 'active' : '' }}">
      <i class="las la-clipboard-list nav-icon"></i>
      <a href="{{ route('supplier.website.orders') }}"> طلباتي </a>
    </li>
  

    <li class="{{ request()->routeIs('supplier.products.index') && request()->query('product_type') == 'egg' ? 'active' : '' }}">
        <i class="las la-egg nav-icon"></i>
        <a href="{{ route('supplier.products.index', ['product_type' => 'egg']) }}"> {{ __('Eggs') }} </a>
    </li>
    <li class="{{ request()->routeIs('supplier.products.index') && request()->query('product_type') == 'meat' ? 'active' : '' }}">
        <i class="las la-drumstick-bite nav-icon"></i>
        <a href="{{ route('supplier.products.index', ['product_type' => 'meat']) }}"> {{ __('Meat') }} </a>
    </li>
    <li class="{{ request()->routeIs('supplier.products.index') && request()->query('product_type') == 'organics' ? 'active' : '' }}">
        <i class="las la-leaf nav-icon"></i>
        <a href="{{ route('supplier.products.index', ['product_type' => 'organics']) }}"> {{ __('Organics') }} </a>
    </li>

    <li class="{{ request()->routeIs('supplier.market.prices') ? 'active' : '' }}">
        <i class="las la-tags nav-icon"></i>
        <a href="{{ route('supplier.market.prices') }}"> {{ __('Market Prices') }} </a>
    </li>

    <li class="{{ request()->routeIs('supplier.website.files') ? 'active' : '' }}">
      <i class="las la-file nav-icon"></i>
      <a href="{{ route('supplier.website.files') }}"> ملفاتي </a>
    </li>
    <li class="{{ request()->routeIs('supplier.website.notifications') ? 'active' : '' }}">
      <i class="las la-bell nav-icon"></i>
      <a href="{{ route('supplier.website.notifications') }}"> الإشعارات </a>
    </li>
    <li class="{{ request()->routeIs('supplier.website.wallet') ? 'active' : '' }}">
      <i class="las la-wallet nav-icon"></i>
      <a href="{{ route('supplier.website.wallet') }}"> المحفظة الإلكترونية </a>
    </li>
  </ul>
  <a href="#" class="language-anchor hidden-lg hidden-md">English</a>
</div>
