<ul id="side-menu">

    <li class="menu-title">Menu</li>

    <li>
        <a href="{{route('home')}}">
            <i data-feather="home"></i>
            <span> Dashboard </span>
        </a>
    </li>

    <li class="menu-title">Pages</li>

    <!--* Products  -->
    @php
    $isProductRoutes = request()->routeIs('backend.category*') || request()->routeIs('backend.subcategory*') || request()->routeIs('backend.size*') || request()->routeIs('backend.color*');
    $isCategoryRoutes = request()->routeIs('backend.category*') || request()->routeIs('backend.subcategory*');
    $isAttributeRoutes = request()->routeIs('backend.size*') || request()->routeIs('backend.color*');
    @endphp
    @canany(['view products', 'create products', 'edit products', 'delete products', 'manage product attributes', 'manage categories'])
    <!-- $isFeaturedProductRoute = request()->routeIs('backend.featured.product*'); -->
    <li class="{{ $isProductRoutes ? 'menuitem-active' : '' }}">
        <a href="#sidebarAuth" data-bs-toggle="collapse" aria-expanded="{{ $isProductRoutes ? 'true' : 'false' }}">
            <i data-feather="package"></i>
            <span> Products </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse {{ $isProductRoutes ? 'show' : '' }}" id="sidebarAuth">
            <ul class="nav-second-level">
                @can('view products')
                <li>
                    <a class="tp-link" href="{{ route('backend.product.index') }}">All Products</a>
                </li>
                @endcan
                @can('create products')
                <li>
                    <a class="tp-link" href="{{ route('backend.product.addProduct') }}">Add New Product</a>
                </li>
                @endcan
                @can('manage categories')
                <li class="{{ $isCategoryRoutes ? 'menuitem-active' : '' }}">
                    <a class="tp-link" href="#category" data-bs-toggle="collapse" aria-expanded="{{ $isCategoryRoutes ? 'true' : 'false' }}">
                        Categories
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse {{ $isCategoryRoutes ? 'show' : '' }}" id="category">
                        <ul class="nav-second-level">
                            <li>
                                <a class="tp-link {{ request()->routeIs('backend.category*') ? 'active' : '' }}" href="{{ route('backend.category.index') }}">
                                    Category
                                </a>
                            </li>
                            <li>
                                <a class="tp-link {{ request()->routeIs('backend.subcategory*') ? 'active' : '' }}" href="{{ route('backend.subcategory.index') }}">
                                    Sub Category
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan
                @can('manage product attributes')
                <li class="{{ $isAttributeRoutes ? 'menuitem-active' : '' }}">
                    <a class="tp-link" href="#Attributes" data-bs-toggle="collapse" aria-expanded="{{ $isAttributeRoutes ? 'true' : 'false' }}">
                        Attributes
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse {{ $isAttributeRoutes ? 'show' : '' }}" id="Attributes">
                        <ul class="nav-second-level">
                            <li>
                                <a class="tp-link {{ request()->routeIs('backend.size*') ? 'active' : '' }}" href="{{ route('backend.size.index') }}">
                                    Add Size
                                </a>
                            </li>
                            <li>
                                <a class="tp-link {{ request()->routeIs('backend.color*') ? 'active' : '' }}" href="{{ route('backend.color.index') }}">
                                    Add Color
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan

            </ul>
        </div>
    </li>
    @endcanany

    <!-- Featured  -->
    @canany(['manage homepage', 'manage banners'])
    <li>
        <a href="index.html#Featured" data-bs-toggle="collapse">
            <i data-feather="monitor"></i>
            <span> Featured </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Featured">
            <ul class="nav-second-level">
                @can('manage homepage')
                <li>
                    <a class="tp-link" href="{{ route('backend.videos.index') }}">
                        Video
                    </a>
                </li>
                @endcan
                @can('manage banners')
                <li>
                    <a class="tp-link" href="{{ route('backend.brand.image.index') }}">
                        Gallary Image
                    </a>
                </li>

                <li>
                    <a class="tp-link" href="{{ route('backend.add-section.index') }}">
                        Add Section
                    </a>
                </li>
                <li>
                    <a class="tp-link" href="{{ route('backend.section.index') }}">
                        Image Section
                    </a>
                </li>
                @endcan
            </ul>
        </div>
    </li>
    @endcanany
    <!-- Orders -->
    @canany(['view orders', 'edit orders', 'update order status', 'delete orders', 'generate invoices'])

    <li>
        <a href="index.html#sidebarError" data-bs-toggle="collapse">
            <i data-feather="list"></i>
            <span> Orders </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="sidebarError">
            <ul class="nav-second-level">
                @can('view orders')
                <li>
                    <a class='tp-link' href='{{ route('admin.orders.index') }}'>All Orders</a>
                </li>
                @endcan
                <li>
                    <a class='tp-link' href='{{ route('admin.orders.pending') }}'>Pending Orders</a>
                </li>
                <li>
                    <a class='tp-link' href='{{ route('admin.orders.processing') }}'>Processing Orders</a>
                </li>
                <li>
                    <a class='tp-link' href='{{ route('admin.orders.completed') }}'>Completed Orders</a>
                </li>
                <!-- <li>
                    <a class='tp-link' href='offline-page'>Cancelled / Returned</a>
                </li> -->
            </ul>
        </div>
    </li>
    @endcanany

    <!-- Customers -->
    @canany(['view customers', 'create users', 'edit customers', 'delete customers'])
    <li>
        <a href="index.html#sidebarExpages" data-bs-toggle="collapse">
            <i data-feather="users"></i>
            <span> Customers </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="sidebarExpages">
            <ul class="nav-second-level">
                @can('view customers')
                <li>
                    <a class='tp-link' href='{{route('backend.customer.index')}}'>All Customers</a>
                </li>
                @endcan
                @can('create users')
                <li>
                    <a class='tp-link' href='{{ route('backend.customer.create') }}'>Add Users</a>
                </li>
                @endcan
            </ul>
        </div>
    </li>
    @endcanany

    <!-- Payments -->
    @canany(['manage payment settings'])
    <li>
        <a href="index.html#Payments" data-bs-toggle="collapse">
            <i data-feather="credit-card"></i>
            <span> Payments </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Payments">
            <ul class="nav-second-level">
                <!--    <li>
                    <a class='tp-link' href='pages-starter'>Payment History</a>
                </li>
                <li>
                    <a class='tp-link' href='pages-profile'>Refund Requests</a>
                </li> -->
                <li>
                    <a class='tp-link' href='{{ route('payment.settings.index') }}'>Payment Settings</a>
                </li>
            </ul>
        </div>
    </li>
    @endcanany

    <!-- Coupons / Discounts -->
    @canany(['view coupons', 'create coupons', 'edit coupons', 'delete coupons'])
    <li>
        <a href="index.html#Coupons" data-bs-toggle="collapse">
            <i data-feather="percent"></i>
            <span> Coupons / Discounts </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Coupons">
            <ul class="nav-second-level">
                @canany(['view coupons', 'create coupons'])
                <li>
                    <a class='tp-link' href='{{ route('backend.coupons.index') }}'>All Coupons / Add Coupons</a>
                </li>
                @endcanany
                @can('view coupons')
                <li>
                    <a class='tp-link' href='{{ route('backend.coupons.indexActive') }}'>Active Coupons</a>
                </li>
                @endcan
                @can('view coupons')
                <li>
                    <a class='tp-link' href='{{ route('backend.coupons.indexExpire') }}'>Expired Coupons</a>
                </li>
                @endcan
            </ul>
        </div>
    </li>
    @endcanany

    <!-- Shipping -->
    <!--   <li>
        <a href="index.html#Shipping" data-bs-toggle="collapse">
            <i data-feather="shopping-cart"></i>
            <span> Shipping </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Shipping">
            <ul class="nav-second-level">
                <li>
                    <a class='tp-link' href='pages-starter'>Shipping Methods</a>
                </li>
                <li>
                    <a class='tp-link' href='pages-profile'>Shipping Zones</a>
                </li>
                <li>
                    <a class='tp-link' href='pages-pricing'>Delivery Charges</a>
                </li>
            </ul>
        </div>
    </li> -->

    <!-- Banners / Sliders -->
    @canany(['manage banners', 'manage sliders'])
    <li>
        <a href="index.html#Banners" data-bs-toggle="collapse">
            <i data-feather="image"></i>
            <span> Banners / Sliders </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Banners">
            <ul class="nav-second-level">
                @can('manage sliders')
                <li>
                    <a class='tp-link' href='{{ route('backend.banners.index') }}'>Homepage Banner</a>
                </li>
                @endcan
                @can('manage banners')
                <li>
                    <a class='tp-link' href='{{ route('backend.browse.category.browse.category') }}'>Browse Category</a>
                </li>
                @endcan
                @can('manage banners')
                <li>
                    <a class='tp-link' href='{{ route('backend.message.index') }}'>Message</a>
                </li>
                @endcan
                <!--  <li>
                    <a class='tp-link' href='#'>Promotional Popups</a>
                </li> -->
            </ul>
        </div>
    </li>
    @endcanany

    <!-- Reports / Analytics -->
    <!--     <li>
        <a href="index.html#Reports" data-bs-toggle="collapse">
            <i data-feather="bar-chart"></i>
            <span> Reports / Analytics </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Reports">
            <ul class="nav-second-level">
                <li>
                    <a class='tp-link' href='pages-starter'>Sales Report</a>
                </li>
                <li>
                    <a class='tp-link' href='pages-profile'> Product Performance</a>
                </li>
                <li>
                    <a class='tp-link' href='pages-profile'> Customer Reports</a>
                </li>
            </ul>
        </div>
    </li> -->

    <!-- Settings -->
    @can('manage site settings')
    <li>
        <a href="index.html#Settings" data-bs-toggle="collapse">
            <i data-feather="settings"></i>
            <span>Settings </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Settings">
            <ul class="nav-second-level">
                <li>
                    <a class='tp-link' href='{{ route('backend.setting.index') }}'>General Settings</a>
                </li>
                <!--     <li>
                    <a class='tp-link' href='#'>Currency / Language</a>
                </li>
                <li>
                    <a class='tp-link' href='#'>Email / SMS Settings</a>
                </li> -->
            </ul>
        </div>
    </li>
    @endcan

    <!-- User Management -->
    @canany(['view users', 'view roles'])
    <li>
        <a href="index.html#User" data-bs-toggle="collapse">
            <i data-feather="user-check"></i>
            <span>User Management </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="User">
            <ul class="nav-second-level">
                @can('view users')
                <li>
                    <a class='tp-link' href='{{ route('backend.customer.admin.index') }}'> Admin Users</a>
                </li>
                @endcan
                @can('view roles')
                <li>
                    <a class='tp-link' href='{{ route('backend.customer.role.index') }}'> Roles & Permissions</a>
                </li>
                @endcan
            </ul>
        </div>
    </li>
    @endcanany

    <!-- Reviews & Ratings -->
    @can('view reviews')
    <li>
        <a href="index.html#Reviews" data-bs-toggle="collapse">

            <i data-feather="star"></i>
            <span>Reviews & Ratings </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Reviews">
            <ul class="nav-second-level">
                <li>
                    <a class='tp-link' href='{{ route('backend.review.index') }}'>Product Reviews</a>
                </li>
                <!--   <li>
                    <a class='tp-link' href='#'>Manage Ratings</a>
                </li> -->
            </ul>
        </div>
    </li>
    @endcan
    <!-- Return Requests -->
    <!--     <li>
        <a href="index.html#Return" data-bs-toggle="collapse">
            <i data-feather="corner-up-left"></i>
            <span>Return Requests </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Return">
            <ul class="nav-second-level">
                <li>
                    <a class='tp-link' href='#'>All Requests</a>
                </li>
                <li>
                    <a class='tp-link' href='#'> Approved / Rejected</a>
                </li>
            </ul>
        </div>
    </li> -->

    <!-- Subscribers -->
    @can('view contact messages')
    <li>
        <a href="index.html#Subscribers" data-bs-toggle="collapse">
            <i data-feather="mail"></i>
            <span>Subscribers </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Subscribers">
            <ul class="nav-second-level">
                <li>
                    <a class='tp-link' href='{{ route('backend.subscribers.index') }}'> Email Subscribers</a>
                </li>
                <!--  <li>
                    <a class='tp-link' href='#'> SMS Subscribers</a>
                </li> -->
            </ul>
        </div>
    </li>
    @endcan
</ul>