<div class="navgition">
  <i class="las la-times menu-id bars-icon hidden-lg hidden-md"></i>
  <ul class="my-account-list big-menu list-unstyled">
    <li class="{{ request()->routeIs('supplier.website.home') ? 'active' : '' }}">
      <i class="las la-chart-pie nav-icon"></i>
      <a href="{{ route('supplier.website.home') }}"> {{ __('Statistics') }} </a>
    </li>
    <li class="{{ request()->routeIs('supplier.website.orders') ? 'active' : '' }}">
      <i class="las la-clipboard-list nav-icon"></i>
      <a href="{{ route('supplier.website.orders') }}"> {{ __('My Orders') }} </a>
    </li>

    @php
        $supplierProductTypes = auth('supplier')->user()->product_types ?? [];
    @endphp

    @if(in_array('eggs', $supplierProductTypes))
    <li class="{{ request()->routeIs('supplier.products.index') && request()->query('product_type') == 'egg' ? 'active' : '' }}">
        <i class="las la-egg nav-icon"></i>
        <a href="{{ route('supplier.products.index', ['product_type' => 'egg']) }}"> {{ __('Eggs') }} </a>
    </li>
    @endif

    @if(in_array('poultry_meat', $supplierProductTypes))
    <li class="{{ request()->routeIs('supplier.products.index') && request()->query('product_type') == 'meat' ? 'active' : '' }}">
        <i class="las la-drumstick-bite nav-icon"></i>
        <a href="{{ route('supplier.products.index', ['product_type' => 'meat']) }}"> {{ __('Meat') }} </a>
    </li>
    @endif

    @if(in_array('organic', $supplierProductTypes))
    <li class="{{ request()->routeIs('supplier.products.index') && request()->query('product_type') == 'organics' ? 'active' : '' }}">
        <i class="las la-leaf nav-icon"></i>
        <a href="{{ route('supplier.products.index', ['product_type' => 'organics']) }}"> {{ __('Organics') }} </a>
    </li>
    @endif

    <li class="{{ request()->routeIs('supplier.market.prices') ? 'active' : '' }}">
        <i class="las la-tags nav-icon"></i>
        <a href="{{ route('supplier.market.prices') }}"> {{ __('Market Prices') }} </a>
    </li>

    <li class="{{ request()->routeIs('supplier.website.files') ? 'active' : '' }}">
      <i class="las la-file nav-icon"></i>
      <a href="{{ route('supplier.website.files') }}"> {{ __('My Files') }} </a>
    </li>
    <li class="{{ request()->routeIs('supplier.website.notifications') ? 'active' : '' }}">
      <i class="las la-bell nav-icon"></i>
      <a href="{{ route('supplier.website.notifications') }}"> {{ __('Notifications') }} </a>
    </li>
    <li class="{{ request()->routeIs('supplier.website.wallet') ? 'active' : '' }}">
      <i class="las la-wallet nav-icon"></i>
      <a href="{{ route('supplier.website.wallet') }}"> {{ __('E-Wallet') }} </a>
    </li>
  </ul>
  <a href="{{ request()->fullUrlWithQuery(['locale' => app()->getLocale() == 'ar' ? 'en' : 'ar']) }}" class="language-anchor hidden-lg hidden-md">{{ app()->getLocale() == 'ar' ? 'English' : 'عربي' }}</a>
</div>
