<!-- Modern Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header p-4 text-center border-bottom border-light border-opacity-10">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; overflow: hidden; padding: 5px;">
                    @if(get_image_setting('logo'))
                        <img src="{{ get_image_setting('logo') }}" alt="Logo" class="img-fluid" style="max-width: 100%; max-height: 100%; object-fit: contain;" />
                    @else
                        <img src="{{ asset('dashboard-assets/images/tasawk-logo-light.svg') }}" alt="Tasawk Logo" class="img-fluid" style="max-width: 100%; max-height: 100%; object-fit: contain;" />
                    @endif
                </div>
                <h4 class="text-white mb-0">@lang('Dashboard')</h4>
            </div>
            <!-- Close button for mobile -->
            <button type="button" class="btn btn-link text-white d-lg-none p-0 sidebar-close" aria-label="Close">
                <i class="bi bi-x-lg fs-4"></i>
            </button>
        </div>
    </div>

    <div class="sidebar-content p-3">
        <ul class="nav flex-column gap-2">
            <!-- Dashboard (single link) -->
            <li class="nav-item">
                <a href="{{ route('dashboard.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.index') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                    <i class="bi bi-house-door"></i>
                    <span class="me-2">@lang('Home')</span>
                </a>
            </li>

            <!-- Catalog Section: Categories, Products -->
            @php($catalogActive = request()->routeIs('dashboard.categories.*') || request()->routeIs('product.products.*'))
            @php($catalogVisible = \Illuminate\Support\Facades\Route::has('dashboard.categories.index') || (\Illuminate\Support\Facades\Route::has('product.products.index') && (class_exists('Nwidart\\Modules\\Facades\\Module') ? Nwidart\Modules\Facades\Module::isEnabled('Product') : false)))
            @if($catalogVisible)
            <li class="nav-item">
                <button class="nav-link text-white w-100 d-flex justify-content-between align-items-center {{ $catalogActive ? 'bg-white bg-opacity-10 rounded' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secCatalog" aria-expanded="{{ $catalogActive ? 'true' : 'false' }}" aria-controls="secCatalog">
                    <span><i class="bi bi-box-seam"></i> <span class="me-2">@lang('Catalog')</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div id="secCatalog" class="collapse {{ $catalogActive ? 'show' : '' }}">
                    <ul class="nav flex-column ms-3 mt-1">
                        @canViewResource('categories')
                        @moduleEnabled('Category')
                        @routeExists('dashboard.categories.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.categories.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.categories.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-grid"></i>
                                <span class="me-2">@lang('Categories')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endmoduleEnabled
                        @endcanViewResource

                        @canViewResource('products')
                        @moduleEnabled('Product')
                        @routeExists('product.products.index')
                        <!-- Eggs -->
                        <li class="nav-item">
                            <a href="{{ route('product.products.index', ['product_type' => 'egg']) }}" class="nav-link text-white {{ (request()->routeIs('product.products.*') && request('product_type') == 'egg') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-egg"></i>
                                <span class="me-2">@lang('Eggs')</span>
                            </a>
                        </li>
                        <!-- Meat -->
                        <li class="nav-item">
                            <a href="{{ route('product.products.index', ['product_type' => 'meat']) }}" class="nav-link text-white {{ (request()->routeIs('product.products.*') && request('product_type') == 'meat') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-basket"></i>
                                <span class="me-2">@lang('Meat')</span>
                            </a>
                        </li>
                        <!-- Organics -->
                        <li class="nav-item">
                            <a href="{{ route('product.products.index', ['product_type' => 'organics']) }}" class="nav-link text-white {{ (request()->routeIs('product.products.*') && request('product_type') == 'organics') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-flower1"></i>
                                <span class="me-2">@lang('Organics')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endmoduleEnabled
                        @endcanViewResource
                        @routeExists('product.market.prices')
                        @canAccessRoute('product.market.prices')
                        <li class="nav-item">
                            <a href="{{ route('product.market.prices') }}" class="nav-link text-white {{ request()->routeIs('product.market.prices') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-graph-up"></i>
                                <span class="me-2">{{ __('Market Prices') }}</span>
                            </a>
                        </li>
                        @endcanAccessRoute
                        @endrouteExists
                        
                        @routeExists('product.market.observation')
                        @canAccessRoute('product.market.observation')
                        <li class="nav-item">
                            <a href="{{ route('product.market.observation') }}" class="nav-link text-white {{ request()->routeIs('product.market.observation') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-eye"></i>
                                <span class="me-2">{{ __('Market Observation') }}</span>
                            </a>
                        </li>
                        @endcanAccessRoute
                        @endrouteExists
                    </ul>
                </div>
            </li>
            @endif

            <!-- People Section: Admins, Users, Delivery -->
            @php($peopleActive = request()->routeIs('dashboard.admins.*') || request()->routeIs('dashboard.users.*') || request()->routeIs('delivery.deliveries.*') || request()->routeIs('dashboard.suppliers.*'))
            @php($peopleVisible = \Illuminate\Support\Facades\Route::has('dashboard.admins.index') || \Illuminate\Support\Facades\Route::has('dashboard.users.index') || \Illuminate\Support\Facades\Route::has('dashboard.suppliers.index') || (\Illuminate\Support\Facades\Route::has('delivery.deliveries.index') && (class_exists('Nwidart\\Modules\\Facades\\Module') ? Nwidart\Modules\Facades\Module::isEnabled('Delivery') : false)))
            @if($peopleVisible)
            <li class="nav-item">
                <button class="nav-link text-white w-100 d-flex justify-content-between align-items-center {{ $peopleActive ? 'bg-white bg-opacity-10 rounded' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secPeople" aria-expanded="{{ $peopleActive ? 'true' : 'false' }}" aria-controls="secPeople">
                    <span><i class="bi bi-people"></i> <span class="me-2">@lang('People')</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div id="secPeople" class="collapse {{ $peopleActive ? 'show' : '' }}">
                    <ul class="nav flex-column ms-3 mt-1">
                        @canViewResource('admins')
                        @routeExists('dashboard.admins.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.admins.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.admins.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-person-badge"></i>
                                <span class="me-2">@lang('Admins')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('stores')
                        @routeExists('dashboard.stores.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.stores.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.stores.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-shop"></i>
                                <span class="me-2">@lang('Stores')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('suppliers')
                        @routeExists('dashboard.suppliers.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.suppliers.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.suppliers.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-briefcase"></i>
                                <span class="me-2">@lang('Suppliers')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource

                        @routeExists('dashboard.supplier-orders.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.supplier-orders.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.supplier-orders.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-receipt"></i>
                                <span class="me-2">@lang('Supplier Orders')</span>
                            </a>
                        </li>
                        @endrouteExists

                        @canViewResource('users')
                        @routeExists('dashboard.users.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.users.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.users.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-people"></i>
                                <span class="me-2">@lang('Users')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('organizations')
                        @routeExists('dashboard.organizations.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.organizations.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.organizations.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-building"></i>
                                <span class="me-2">@lang('Organizations')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('deliveries')
                        @moduleEnabled('Delivery')
                        @routeExists('delivery.deliveries.index')
                        <li class="nav-item">
                            <a href="{{ route('delivery.deliveries.index') }}" class="nav-link text-white {{ request()->routeIs('delivery.deliveries.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-truck"></i>
                                <span class="me-2">@lang('Delivery')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endmoduleEnabled
                        @endcanViewResource
                    </ul>
                </div>
            </li>
            @endif

            @canViewResource('companies')
            @routeExists('dashboard.companies.index')
            <li class="nav-item">
                <a href="{{ route('dashboard.companies.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.companies.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                    <i class="bi bi-building"></i>
                    <span class="me-2">@lang('Companies')</span>
                </a>
            </li>
            @endrouteExists
            @endcanViewResource


                {{-- @canViewResource('banks') --}}
                        @routeExists('dashboard.banks.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.banks.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.banks.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-bank"></i>
                                <span class="me-2">@lang('Banks')</span>
                            </a>
                        </li>
                        @endrouteExists
                        {{-- @endcanViewResource --}}

            <!-- Geography Section: Regions, Countries, Cities -->
            @php($geoActive = request()->routeIs('dashboard.regions.*') || request()->routeIs('dashboard.countries.*') || request()->routeIs('dashboard.cities.*'))
            @php($geoVisible = \Illuminate\Support\Facades\Route::has('dashboard.regions.index') || \Illuminate\Support\Facades\Route::has('dashboard.countries.index') || \Illuminate\Support\Facades\Route::has('dashboard.cities.index'))
            @if($geoVisible)
            <li class="nav-item">
                <button class="nav-link text-white w-100 d-flex justify-content-between align-items-center {{ $geoActive ? 'bg-white bg-opacity-10 rounded' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secGeo" aria-expanded="{{ $geoActive ? 'true' : 'false' }}" aria-controls="secGeo">
                    <span><i class="bi bi-map"></i> <span class="me-2">@lang('Geography')</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div id="secGeo" class="collapse {{ $geoActive ? 'show' : '' }}">
                    <ul class="nav flex-column ms-3 mt-1">
                        @canViewResource('regions')
                        @routeExists('dashboard.regions.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.regions.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.regions.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-folder"></i>
                                <span class="me-2">@lang('Regions')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('countries')
                        @routeExists('dashboard.countries.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.countries.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.countries.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-folder"></i>
                                <span class="me-2">@lang('Countries')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('cities')
                        @routeExists('dashboard.cities.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.cities.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.cities.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-folder"></i>
                                <span class="me-2">@lang('Cities')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                    </ul>
                </div>
            </li>
            @endif


            <!-- Sales Section: Orders, Coupons, Reasons -->
            @php($salesActive = request()->routeIs('order.orders.*') || request()->routeIs('dashboard.orders.*') || request()->routeIs('coupon.coupons.*') || request()->routeIs('dashboard.reasons.*') || request()->routeIs('dashboard.auctions.*'))
            @php($salesVisible = \Illuminate\Support\Facades\Route::has('order.orders.index') || \Illuminate\Support\Facades\Route::has('dashboard.orders.index') || (\Illuminate\Support\Facades\Route::has('coupon.coupons.index') && (class_exists('Nwidart\\Modules\\Facades\\Module') ? Nwidart\Modules\Facades\Module::isEnabled('Coupon') : false)) || \Illuminate\Support\Facades\Route::has('dashboard.reasons.index') || \Illuminate\Support\Facades\Route::has('dashboard.auctions.index'))
            @if($salesVisible)
            <li class="nav-item">
                <button class="nav-link text-white w-100 d-flex justify-content-between align-items-center {{ $salesActive ? 'bg-white bg-opacity-10 rounded' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secSales" aria-expanded="{{ $salesActive ? 'true' : 'false' }}" aria-controls="secSales">
                    <span><i class="bi bi-bag"></i> <span class="me-2">@lang('Sales')</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div id="secSales" class="collapse {{ $salesActive ? 'show' : '' }}">
                    <ul class="nav flex-column ms-3 mt-1">
                        @canViewResource('orders')
                        @if(\Illuminate\Support\Facades\Route::has('order.orders.index'))
                        <li class="nav-item">
                            <a href="{{ route('order.orders.index') }}" class="nav-link text-white {{ request()->routeIs('order.orders.index') && !request()->has('status') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-file-earmark-text"></i>
                                <span class="me-2">@lang('Orders')</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('order.orders.cancel_requests') }}" class="nav-link text-white {{ request()->routeIs('order.orders.cancel_requests') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-x-circle"></i>
                                <span class="me-2">@lang('Cancel Requests')</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('order.orders.reported_problems') }}" class="nav-link text-white {{ request()->routeIs('order.orders.reported_problems') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-exclamation-octagon"></i>
                                <span class="me-2">@lang('Reported Problems')</span>
                            </a>
                        </li>
                        @elseif(\Illuminate\Support\Facades\Route::has('dashboard.orders.index'))
                        <li class="nav-item">
                            <a href="{{ route('dashboard.orders.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.orders.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-file-earmark-text"></i>
                                <span class="me-2">@lang('Orders')</span>
                            </a>
                        </li>
                        @endif
                        @endcanViewResource
                        @canViewResource('auctions')
                        @routeExists('dashboard.auctions.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.auctions.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.auctions.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-basket"></i>
                                <span class="me-2">@lang('Auctions')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('coupons')
                        @moduleEnabled('Coupon')
                        @routeExists('coupon.coupons.index')
                        <li class="nav-item">
                            <a href="{{ route('coupon.coupons.index') }}" class="nav-link text-white {{ request()->routeIs('coupon.coupons.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-ticket-perforated"></i>
                                <span class="me-2">@lang('Coupons')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endmoduleEnabled
                        @endcanViewResource
                        @canViewResource('reasons')
                        @routeExists('dashboard.reasons.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.reasons.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.reasons.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-exclamation-triangle"></i>
                                <span class="me-2">@lang('Reasons')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                    </ul>
                </div>
            </li>
            @endif

            <!-- Content Section: Pages, Banners -->
            @php($contentActive = request()->routeIs('dashboard.pages.*') || request()->routeIs('dashboard.banners.*') || request()->routeIs('dashboard.faqs.*') || request()->routeIs('dashboard.blogs.*'))
            @php($contentVisible = \Illuminate\Support\Facades\Route::has('dashboard.pages.index') || \Illuminate\Support\Facades\Route::has('dashboard.banners.index') || \Illuminate\Support\Facades\Route::has('dashboard.faqs.index') || \Illuminate\Support\Facades\Route::has('dashboard.blogs.index'))
            @if($contentVisible)
            <li class="nav-item">
                <button class="nav-link text-white w-100 d-flex justify-content-between align-items-center {{ $contentActive ? 'bg-white bg-opacity-10 rounded' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secContent" aria-expanded="{{ $contentActive ? 'true' : 'false' }}" aria-controls="secContent">
                    <span><i class="bi bi-layout-text-window"></i> <span class="me-2">@lang('Content')</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div id="secContent" class="collapse {{ $contentActive ? 'show' : '' }}">
                    <ul class="nav flex-column ms-3 mt-1">
                        @canViewResource('pages')
                        @routeExists('dashboard.pages.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.pages.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.pages.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-file-earmark-text"></i>
                                <span class="me-2">@lang('Pages')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('faqs')
                        @routeExists('dashboard.faqs.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.faqs.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.faqs.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-question-circle"></i>
                                <span class="me-2">@lang('FAQs')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('banners')
                        @routeExists('dashboard.banners.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.banners.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.banners.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-image"></i>
                                <span class="me-2">@lang('Banners')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('blogs')
                        @routeExists('dashboard.blogs.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.blogs.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.blogs.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-journal-text"></i>
                                <span class="me-2">@lang('Blogs')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                    </ul>
                </div>
            </li>
            @endif

            <!-- Communication Section: Contact Us, Messages, Notifications -->
            @php($commActive = request()->routeIs('dashboard.contact-us.*') || request()->routeIs('dashboard.contact') || request()->routeIs('dashboard.notifications') || request()->routeIs('dashboard.push.*'))
            @php($commVisible = \Illuminate\Support\Facades\Route::has('dashboard.contact-us.index') || \Illuminate\Support\Facades\Route::has('dashboard.contact') || \Illuminate\Support\Facades\Route::has('dashboard.notifications') || \Illuminate\Support\Facades\Route::has('dashboard.push.create'))
            @if($commVisible)
            <li class="nav-item">
                <button class="nav-link text-white w-100 d-flex justify-content-between align-items-center {{ $commActive ? 'bg-white bg-opacity-10 rounded' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secComm" aria-expanded="{{ $commActive ? 'true' : 'false' }}" aria-controls="secComm">
                    <span><i class="bi bi-chat-text"></i> <span class="me-2">@lang('Communication')</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div id="secComm" class="collapse {{ $commActive ? 'show' : '' }}">
                    <ul class="nav flex-column ms-3 mt-1">
                        @canViewResource('contact-us')
                        @routeExists('dashboard.contact-us.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.contact-us.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.contact-us.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-envelope"></i>
                                <span class="me-2">@lang('Contact Us')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        {{-- @routeExists('dashboard.contact')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.contact') }}" class="nav-link text-white {{ request()->routeIs('dashboard.contact') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-envelope"></i>
                                <span class="me-2">@lang('Messages')</span>
                                <span class="badge bg-danger rounded-pill">3</span>
                            </a>
                        </li>
                        @endrouteExists --}}
                        @routeExists('dashboard.notifications')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.notifications') }}" class="nav-link text-white {{ request()->routeIs('dashboard.notifications') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-bell"></i>
                                <span class="me-2">@lang('Notifications')</span>
                                {{-- <span class="badge bg-warning rounded-pill">5</span> --}}
                            </a>
                        </li>
                        @endrouteExists
                        @routeExists('dashboard.push.create')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.push.create') }}" class="nav-link text-white {{ request()->routeIs('dashboard.push.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-send"></i>
                                <span class="me-2">@lang('Push Notification')</span>
                            </a>
                        </li>
                        @endrouteExists
                    </ul>
                </div>
            </li>
            @endif

            <!-- Finance Section: Payment Methods, Payments -->
            @php($finActive = request()->routeIs('dashboard.payment_methods.*') || request()->routeIs('dashboard.payments') || request()->routeIs('wallet.transactions.*') || request()->routeIs('wallet.withdrawals.*'))
            @php($finVisible = \Illuminate\Support\Facades\Route::has('dashboard.payment_methods.index') || \Illuminate\Support\Facades\Route::has('dashboard.payments') || (\Illuminate\Support\Facades\Route::has('wallet.transactions.index') && (class_exists('Nwidart\\Modules\\Facades\\Module') ? Nwidart\Modules\Facades\Module::isEnabled('Wallet') : false)) || (\Illuminate\Support\Facades\Route::has('wallet.withdrawals.index') && (class_exists('Nwidart\\Modules\\Facades\\Module') ? Nwidart\Modules\Facades\Module::isEnabled('Wallet') : false)))
            @if($finVisible)
            <li class="nav-item">
                <button class="nav-link text-white w-100 d-flex justify-content-between align-items-center {{ $finActive ? 'bg-white bg-opacity-10 rounded' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secFinance" aria-expanded="{{ $finActive ? 'true' : 'false' }}" aria-controls="secFinance">
                    <span><i class="bi bi-cash-stack"></i> <span class="me-2">@lang('Finance')</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div id="secFinance" class="collapse {{ $finActive ? 'show' : '' }}">
                    <ul class="nav flex-column ms-3 mt-1">
                        @canViewResource('payment_methods')
                        @routeExists('dashboard.payment_methods.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.payment_methods.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.payment_methods.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-credit-card-2-front"></i>
                                <span class="me-2">@lang('Payment Methods')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        @canViewResource('transactions')
                        @moduleEnabled('Wallet')
                        @routeExists('wallet.transactions.index')
                        <li class="nav-item">
                            <a href="{{ route('wallet.transactions.index') }}" class="nav-link text-white {{ request()->routeIs('wallet.transactions.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-wallet"></i>
                                <span class="me-2">@lang('Transactions')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endmoduleEnabled
                        @endcanViewResource
                        @canViewResource('withdrawals')
                        @moduleEnabled('Wallet')
                        @routeExists('wallet.withdrawals.index')
                        <li class="nav-item">
                            <a href="{{ route('wallet.withdrawals.index') }}" class="nav-link text-white {{ request()->routeIs('wallet.withdrawals.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-wallet"></i>
                                <span class="me-2">@lang('Withdrawals')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endmoduleEnabled
                        @endcanViewResource
                        {{-- @canViewResource('manual-deposit') --}}
                        @routeExists('wallet.manual-deposit.index')
                        <li class="nav-item">
                            <a href="{{ route('wallet.manual-deposit.index') }}" class="nav-link text-white {{ request()->routeIs('wallet.manual-deposit.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-plus-circle"></i>
                                <span class="me-2">@lang('Manual Deposits')</span>
                            </a>
                        </li>
                        @endrouteExists
                        {{-- @endcanViewResource --}}
                        <li class="nav-item">
                            <a href="{{ route('dashboard.payments') }}" class="nav-link text-white {{ request()->routeIs('dashboard.payments') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-credit-card"></i>
                                <span class="me-2">@lang('Payments')</span>
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </li>
            @endif

            {{-- <!-- UI Examples Section -->
            @php($uiActive = request()->routeIs('dashboard.forms') || request()->routeIs('dashboard.tables') || request()->routeIs('dashboard.modals') || request()->routeIs('dashboard.toasters'))
            <li class="nav-item">
                <button class="nav-link text-white w-100 d-flex justify-content-between align-items-center {{ $uiActive ? 'bg-white bg-opacity-10 rounded' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secUI" aria-expanded="{{ $uiActive ? 'true' : 'false' }}" aria-controls="secUI">
                    <span><i class="bi bi-ui-checks"></i> <span class="me-2">@lang('UI Examples')</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div id="secUI" class="collapse {{ $uiActive ? 'show' : '' }}">
                    <ul class="nav flex-column ms-3 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('dashboard.forms') }}" class="nav-link text-white {{ request()->routeIs('dashboard.forms') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-input-cursor-text"></i>
                                <span class="me-2">@lang('Forms')</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dashboard.tables') }}" class="nav-link text-white {{ request()->routeIs('dashboard.tables') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-table"></i>
                                <span class="me-2">@lang('Tables')</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dashboard.modals') }}" class="nav-link text-white {{ request()->routeIs('dashboard.modals') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-window"></i>
                                <span class="me-2">@lang('Modals')</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dashboard.toasters') }}" class="nav-link text-white {{ request()->routeIs('dashboard.toasters') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-chat-square-text"></i>
                                <span class="me-2">@lang('Toasts')</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li> --}}

             <!-- Settings Section: Dashboard, Landing, Integrations -->
            @php($settingsActive = request()->routeIs('dashboard.settings') || request()->routeIs('dashboard.landing-settings.*') || request()->routeIs('dashboard.integrations.*'))
            @php($settingsVisible = \Illuminate\Support\Facades\Route::has('dashboard.settings') || \Illuminate\Support\Facades\Route::has('dashboard.landing-settings.edit') || \Illuminate\Support\Facades\Route::has('dashboard.integrations.index'))
            @if($settingsVisible)
            <li class="nav-item">
                <button class="nav-link text-white w-100 d-flex justify-content-between align-items-center {{ $settingsActive ? 'bg-white bg-opacity-10 rounded' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secSettings" aria-expanded="{{ $settingsActive ? 'true' : 'false' }}" aria-controls="secSettings">
                    <span><i class="bi bi-gear"></i> <span class="me-2">@lang('Settings')</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div id="secSettings" class="collapse {{ $settingsActive ? 'show' : '' }}">
                    <ul class="nav flex-column ms-3 mt-1">
                        @canAccessRoute('dashboard.settings')
                        @routeExists('dashboard.settings')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.settings') }}" class="nav-link text-white {{ request()->routeIs('dashboard.settings') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-sliders"></i>
                                <span class="me-2">@lang('General Settings')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanAccessRoute

                        @canEditResource('landing-settings')
                        @routeExists('dashboard.landing-settings.edit')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.landing-settings.edit') }}" class="nav-link text-white {{ request()->routeIs('dashboard.landing-settings.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-palette"></i>
                                <span class="me-2">@lang('Landing Page')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanEditResource

                        @canViewResource('integrations')
                        @routeExists('dashboard.integrations.index')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.integrations.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.integrations.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                                <i class="bi bi-plug"></i>
                                <span class="me-2">@lang('Integrations')</span>
                            </a>
                        </li>
                        @endrouteExists
                        @endcanViewResource
                        
                    </ul>
                </div>
            </li>
            @endif

            <!-- Client Reviews -->
            @canViewResource('client-reviews')
            @routeExists('dashboard.client-reviews.index')
            <li class="nav-item">
                <a href="{{ route('dashboard.client-reviews.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.client-reviews.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                    <i class="bi bi-chat-quote"></i>
                    <span class="me-2">@lang('Client Reviews')</span>
                </a>
            </li>
            @endrouteExists
            @endcanViewResource


            <!-- Roles (single) -->
            @canViewResource('roles')
            @routeExists('dashboard.roles.index')
            <li class="nav-item">
                <a href="{{ route('dashboard.roles.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.roles.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                    <i class="bi bi-diagram-3"></i>
                    <span class="me-2">@lang('Roles')</span>
                </a>
            </li>
            @endrouteExists
            @endcanViewResource

            <!-- System (Activity Log) -->
            <li class="nav-item">
                <a href="{{ route('dashboard.activity.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.activity.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                    <i class="bi bi-clipboard-data"></i>
                    <span class="me-2">@lang('System Log')</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Logout Button at Bottom -->
    <div class="sidebar-footer p-3 border-top border-light border-opacity-10 mt-auto">
        <form action="{{ route('login.destroy', 1) }}" method="POST">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-left"></i>
                <span class="me-2">تسجيل الخروج</span>
            </button>
        </form>
    </div>
</aside>
