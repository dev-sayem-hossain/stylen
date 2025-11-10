<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $editSetting->site_description ?? '' }}">
    <meta name="keywords" content="{{ $editSetting->site_keywords ?? '' }}">
    <meta name="author" content="{{ $editSetting->site_name ?? '' }}">
    <meta name="theme-color" content="#ffffff">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}" />
    <link rel="alternate" href="{{ url()->current() }}" hreflang="en" />
    <link rel="alternate" href="{{ url()->current() }}" hreflang="x-default" />
    <title>@yield('title') - {{ env('APP_NAME') ?? 'Stylen'}}</title>
    @yield('banner-preload')
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('title') - {{ env('APP_NAME') ?? 'Stylen' }}" />
    <meta property="og:description" content="{{ $editSetting->site_description ?? '' }}" />
    <meta property="og:image" content="{{ asset($editSetting->site_logo) }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    
    <script>
        window.dataLayer = window.dataLayer || [];
    </script>




    <!-- Google Tag Manager -->
    {!! $editSetting->gtm_code ?? '' !!}
    
    {!! $editSetting->meta_pixel_code ?? '' !!}
    




    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('title') - {{ env('APP_NAME') ?? 'Stylen' }}" />
    <meta property="og:description" content="{{ $editSetting->site_description ?? '' }}" />
    <meta property="og:image" content="{{ asset($editSetting->site_logo) }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />


    <!-- DNS Prefetch -->
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">

    <!-- Preconnect for Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts - Deferred load -->
    <link
        href="https://fonts.googleapis.com/css?family=Montserrat:100,200,300,regular,500,600,700,800,900,100italic,200italic,300italic,italic,500italic,600italic,700italic,800italic,900italic|Roboto:100,200,300,regular,500,600,700,800,900,100italic,200italic,300italic,italic,500italic,600italic,700italic,800italic,900italic&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css?family=Montserrat:100,200,300,regular,500,600,700,800,900,100italic,200italic,300italic,italic,500italic,600italic,700italic,800italic,900italic|Roboto:100,200,300,regular,500,600,700,800,900,100italic,200italic,300italic,italic,500italic,600italic,700italic,800italic,900italic&display=swap"
            rel="stylesheet">
    </noscript>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset($editSetting->site_favicon) }}" type="image/x-icon">

    <!-- SweetAlert2 CSS - deferred -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.0/dist/sweetalert2.min.css"
        media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.0/dist/sweetalert2.min.css">
    </noscript>
    

    <!-- Main CSS files -->
    <link rel="stylesheet" defer media="print" onload="this.media='all'" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" defer media="print" onload="this.media='all'"  href="{{ asset('frontend/assets/css/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}" />
    <link rel="stylesheet" media="print" onload="this.media='all'" href="{{ asset('frontend/assets/css/responsive.css') }}" />
    <noscript><link rel="stylesheet" href="{{ asset('frontend/assets/css/swiper-bundle.min.css') }}"></noscript>
    <style>
        .swal2-container {
            z-index: 20000 !important;
        }

        @keyframes scalePulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 rgba(255, 193, 7, 0);
            }

            50% {
                transform: scale(1.1);
                box-shadow: 0 0 15px 5px rgba(255, 193, 7, 0.6);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 0 0 rgba(255, 193, 7, 0);
            }
        }

        .cart-box.animate-add {
            animation: scalePulse 0.6s ease forwards;
            border-radius: 10px;
        }

        #search-suggestions {
            max-height: 250px;
            overflow-y: auto;
            border: 1px solid #ddd;
            background: #fff;
        }

        #search-suggestions .list-group-item {
            cursor: pointer;
            padding: 8px 12px;
        }

        #search-suggestions .list-group-item:hover {
            background: #f1f1f1;
        }

        #search-suggestions {
            max-height: 250px;
            overflow-y: auto;
        }

        .loader-container {
            background: #ffffff;
            width: 100vw;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 999999999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .loader-icon {
            width: 150px;
            height: 150px;
            animation: spin 2s linear infinite, pulse 1.5s ease-in-out infinite alternate;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            100% {
                transform: scale(1.1);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .loader-container {
            background: #ffffff;
            width: 100vw;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 999999999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .loader-icon {
            width: 150px;
            height: 150px;
            animation: spin 2s linear infinite, pulse 1.5s ease-in-out infinite alternate;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            100% {
                transform: scale(1.1);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }
        
        .main {
            display: none;
        }

    </style>
    @yield('css')
</head>

<body>
            <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-XXXXXXX"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=3694071057561075&ev=PageView&noscript=1"
/></noscript>
    <div class="loader-container">
        <img src="{{ asset('frontend/assets/images/icon.webp') }}" alt="LogoLoader" class="loader-icon">
    </div>
    <div >
    <!-- Header Start -->
    <header>
        <div class="container">
            <nav>
                <!-- *Desktop View -->
                <div class="desktop d-lg-block d-none">
                    <div class="top_menu">
                        <div class="container">
                            <div class="row align-items-center justify-content-between">
                                <!--* main menu  -->
                                <div class="col-lg-5 col-md-5 search_box">
                                    <div class="search-container">
                                        <div class="search-container position-relative">
                                            <form id="home-search-form">
                                                <input type="text" autocomplete="off" id="home-search-input" class="form-control shadow-none" placeholder="Search for products...">
                                                <button type="submit">
                                                    <iconify-icon icon="mynaui:search"></iconify-icon>
                                                </button>
                                            </form>

                                            <!-- Suggestion Box -->
                                            <div id="search-suggestions"
                                                class="list-group mt-1"
                                                style="position: absolute; top: 100%; left: 0; right: 0; z-index: 9999; display: none;">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--* logo  -->
                                <div class="col-lg-3 col-md-3 logo">
                                    <a href="{{ route('index') }}">
                                        <img class="lazy" data-src="{{ asset($editSetting->site_logo) }}"
                                            alt="Stylen Logo" />
                                    </a>
                                </div>
                                <!--* quick menu  -->
                                <div class="col-lg-4 col-md-2 quick_menu">
                                    <div class="icon-container">
                                        <a href="tel:01829428784">
                                            <span class="iconify-icon">
                                                <iconify-icon icon="ic:baseline-phone" width="26"
                                                    height="26"></iconify-icon>
                                            </span>
                                        </a>
                                        <div class="icon-wrapper wishlist">
                                            <span class="iconify-icon">
                                                <iconify-icon icon="mdi:heart-outline" width="26"
                                                    height="26"></iconify-icon>
                                            </span>
                                            <span class="wishlist-count badge">{{ $wishlistCount ?? 0 }}</span>
                                        </div>
                                        <div class="icon-wrapper profile">
                                            @php
                                            $user = Auth::user();
                                            $url = route('login');
                                            $title = 'Login';

                                            if ($user) {
                                            if ($user->hasRole('customer')) {
                                            $url = route('dashbaord');
                                            $title = 'My Dashboard';
                                            } else {
                                            $url = route('home');
                                            $title = 'Admin Dashboard';
                                            }
                                            }
                                            @endphp

                                            <a href="{{ $url }}" title="{{ $title }}">
                                                <span class="iconify-icon">
                                                    <iconify-icon icon="mdi:account-outline" width="26"
                                                        height="26"></iconify-icon>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="main_menu text-start">
                        <div class="top-menu">
                            <div class="container">
                                <ul class="d-flex justify-content-center align-items-center">
                                    <li class="me-3 position-relative dropdown">
                                        <a href="{{ route('index') }}">Home</a>
                                    </li>
                                    <li class="me-3 position-relative dropdown">
                                        <a href="{{ route('shop') }}">Shop</a>
                                    </li>
                                    @foreach($categories as $category)
                                    <li class="me-3 position-relative dropdown">
                                        <a href="{{ route('productByCategory', $category->slug) }}">
                                            {{ $category->name }}
                                            @if($category->subcategories->isNotEmpty())
                                            <span class="iconify-icon">
                                                <iconify-icon icon="iconamoon:arrow-down-2-thin"></iconify-icon>
                                            </span>
                                            @endif
                                        </a>

                                        @if($category->subcategories->isNotEmpty())
                                        <ul class="sub_menu text-start position-absolute bg-white shadow-sm p-2">
                                            @foreach($category->subcategories as $sub)

                                            <li>
                                                <a href="{{ route('productByCategory', $sub->slug) }}">
                                                    {{ $sub->name }}
                                                </a>
                                            </li>
                                            @endforeach
                                        </ul>
                                        @endif
                                    </li>
                                    @endforeach
                                    @if (empty($categories) || $categories->isEmpty())
                                    <li style="text-transform:capitalize; font-size: 16px;">Category Not Found!</li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- *Mobile View -->
                <div class="mobile d-lg-none d-block">
                    <div class="row align-content-center shadow">
                        <div class="col-12 d-flex justify-content-between align-items-center">
                            <!--* main menu  -->
                            <div class="menu-icon">
                                <span class="iconify-icon menuBtn">
                                    <iconify-icon icon="material-symbols:menu"></iconify-icon>
                                </span>
                            </div>
                            <!--* logo  -->
                            <div class="col-lg-3 col-md-3 logo">
                                <a href="{{ route('index') }}">
                                    <img class="img-fluid" src="{{ asset($editSetting->site_logo) }}"
                                        alt="Stylen Logo" />
                                </a>
                            </div>
                            <!--* User Profile -->
                            <div class="user-icon profile">
                                @php
                                $user = Auth::user();
                                $url = route('login');
                                $title = 'Login';

                                if ($user) {
                                if ($user->hasRole('customer')) {
                                $url = route('dashbaord');
                                $title = 'My Dashboard';
                                } else {
                                $url = route('home');
                                $title = 'Admin Dashboard';
                                }
                                }
                                @endphp

                                <a href="{{ $url }}" title="{{ $title }}">
                                    <span class="iconify-icon">
                                        <iconify-icon icon="mdi:account-outline"></iconify-icon>
                                    </span>
                                </a>
                            </div>

                            <!-- *Mobile menu Footer -->
                            <div class="buttom-menu">
                                <div class="container">
                                    <div class="row">
                                        <a href="{{ route('index') }}" class="col">
                                            <div
                                                class="mobile-footer d-flex flex-column align-items-center justify-content-center">
                                                <div class="iconify-icon">
                                                    <iconify-icon icon="mdi-light:home"></iconify-icon>
                                                </div>
                                                <div>Home</div>
                                            </div>
                                        </a>
                                        <a href="{{ route('shop') }}" class="col">
                                            <div
                                                class="mobile-footer d-flex flex-column align-items-center justify-content-center">
                                                <div class="iconify-icon">
                                                    <iconify-icon icon="mage:shop"></iconify-icon>
                                                </div>
                                                <div>Shop</div>
                                            </div>
                                        </a>

                                        <div
                                            class="col mobile-footer search-icon d-flex flex-column align-items-center justify-content-center">
                                            <div class="iconify-icon">
                                                <iconify-icon icon="mage:search"></iconify-icon>
                                            </div>
                                            <div>Search</div>
                                        </div>
                                        <div
                                            class="cart-icon col mobile-footer d-flex flex-column align-items-center justify-content-center">
                                            <p id="cartItemCountMObile" class="badge-cart">0</p>
                                            <div class="iconify-icon">
                                                <iconify-icon icon="ion:cart-outline"></iconify-icon>
                                            </div>
                                            <div>Cart</div>
                                        </div>
                                        <div
                                            class="wishlist col mobile-footer d-flex flex-column align-items-center justify-content-center">
                                            <span class="wishlist-count badge">{{ $wishlistCount ?? 0 }}</span>
                                            <div class="iconify-icon">
                                                <iconify-icon icon="mdi:heart-outline"></iconify-icon>
                                            </div>
                                            <div>Wishlist</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- *All slider Popup's -->
                <div class="overlay-menu"></div>
                <div class="mobile_menu">
                    <span class="iconify-icon closeBtn">
                        <iconify-icon icon="material-symbols:close"></iconify-icon>
                    </span>
                    <div class="mt-5">
                        <ul class="mobile-menu-links list-unstyled p-0 m-0 ">
                            @forelse($categories as $category)
                            <li class="border-bottom">
                                <div class=" d-flex align-items-center justify-content-between py-2 px-3 toggle-submenu" style="cursor: pointer;">
                                    <a href="{{ route('productByCategory', $category->slug) }}" class="text-decoration-none text-dark">
                                        {{ $category->name }}
                                    </a>
                                    @if($category->subcategories->isNotEmpty())
                                    <span class="iconify-icon sub-menu-arrow">
                                        <iconify-icon icon="iconamoon:arrow-down-2-thin" width="24" height="24"></iconify-icon>
                                    </span>
                                    @endif
                                </div>
                                @if($category->subcategories->isNotEmpty())
                                <ul class="sub-menu-mobile list-unstyled ps-4">
                                    @foreach($category->subcategories as $sub)
                                    <li class="py-1">
                                        <a href="{{ route('productByCategory', $sub->slug) }}" class="text-decoration-none text-muted">
                                            {{ $sub->name }}
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                                @endif
                            </li>
                            @empty
                            <li class="px-3 py-2">Category Not Found!</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <!--* User Login popup -->
                <!-- <div class="overlay-login-popup "></div>
                <div class="user-login-popup activ">
                    <div class="user-icon-close">
                        <span class="iconify-icon">
                            <iconify-icon icon="material-symbols:close"></iconify-icon>
                        </span>
                    </div>
                    <h4 class="text-center">Register Ro LogIn</h4>
                    <form action="" method="post" class="login-form">
                        <h3 class="text-center">LogIn</h3> -->
                <!-- Email input -->
                <!-- <div t class="form-outline mb-4">
                            <label class="form-label" for="email">Email address</label>
                            <input type="email" name="email" id="email" class="form-control" />
                        </div> -->

                <!-- Password input -->
                <!-- <div class="form-outline mb-4">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" />
                        </div> -->
                <!-- <div class="row ">
                            <div class="col-6">
                                <a href="#" class="forgot-password">Forgot Password?</a>
                            </div>
                            <div class="col-6 text-end">
                                <a href="#" class="register">Create an account</a>
                            </div>
                        </div>
                        <div class="login-btn text-center">
                            <button type="submit">LogIn</button>
                        </div>
                        <hr>
                        <div class="text-center">
                            <p>Or</p>
                        </div>
                        <div class="social-login text-center">
                            <button type="button" class="btn btn-primary btn-lg btn-block">
                                <iconify-icon icon="fa-brands:facebook-f" class="me-2"></iconify-icon>
                                Login with Facebook</button>
                            <button type="button" class="btn btn-danger btn-lg btn-block">
                                <iconify-icon icon="fa-brands:google" class="me-2"></iconify-icon>
                                Login with Google</button>
                        </div>
                    </form>
                </div> -->
                <!--* wishlist Form mobile view -->
                <div class="wishlist-overlay"></div>
                <div class="wishlist-popup">
                    <div class="header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4>Wish List Items</h4>
                            <span class="iconify-icon wishlist-close"> Close </span>
                        </div>
                    </div>
                    <div class="wishlist-body" id="wishlist-container">

                    </div>
                </div>
                <!--* Cart Form mobile view -->
                <div class="cart-box cart-icon d-lg-block d-none" id="cartBox">
                    <div class="cart-top">
                        <span class="iconify-icon">
                            <iconify-icon icon="material-symbols-light:shopping-bag-sharp"></iconify-icon>
                        </span>
                    </div>
                    <span id="cartItemCount" class="cCount" style="font-size:14px">0</span>
                    <div class="cart-bottom">
                        <span class="iconify-icon">
                            <iconify-icon icon="fa6-solid:bangladeshi-taka-sign"></iconify-icon>
                        </span>
                        <span id="cartTotalAmount" style="font-size: 12px;">0.00</span>
                    </div>
                </div>

                <div class="cart-overlay"></div>

                <!--* Cart Slider -->
                <div class="cart-slider" id="cartSlider">
                    <div class="cart-header">
                        <span><i class="icon"><img src="{{ asset('frontend/shop-icon.png') }}" alt="shop-icon"
                                    width="20px"></i> <strong><span id="cartItemCount">0</span></strong></span>
                        <button id="cartClose">Close</button>
                    </div>

                    <div class="cart-body" id="cartBody">
                        <!-- Cart items will be injected via AJAX -->
                    </div>

                    <div class="cart-footer d-flex justify-content-between align-items-center">
                        <button id="goToCheckout" class="place-order card-btn" data-animation-type="shake">
                            <span>Place Order</span>
                            <span class="total"> <span id="cartTotal">0</span></span>
                        </button>

                    </div>

                </div>

                <!--* Search slider  -->
                <div class="search-overlay"></div>

                <div class="search-slider">
                    <div class="search-container-mobile">
                        <form id="home-search-form-mobile">
                            <div class="search-body d-flex align-items-center justify-content-between">
                                <div class="search-box">
                                    <input type="text" placeholder="Search for products . . ." id="home-search-input-mobile">
                                </div>
                                <div class="search-btn">
                                    <button type="submit"> <!-- ✅ fixed -->
                                        <iconify-icon icon="ri:search-line"></iconify-icon>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Suggestion Box -->
                        <div id="search-suggestions-mobile"
                            class="list-group mt-1"
                            style="position: absolute; top: 92%; left: 0; right: 0; z-index: 9999; display: none;">
                        </div>
                    </div>
                </div>

                <!-- <div class="serch-close">-->
                <!--   <span class="iconify-icon">
                        <iconify-icon icon="material-symbols:close"></iconify-icon>
                    </span> -->
        </div>
        </div>
        </nav>

        </div>
    </header>
    <!-- Main Start -->
    <main>
        @yield('content')
    </main>
    <div class="messanger">
        <ul class="messanger-icon-list" id="iconList">
            <li>
                <a target="_blank" href="https://wa.link/dusjux">
                    <iconify-icon icon="logos:whatsapp-icon"></iconify-icon>
                </a>
            </li>
            <li>
                <a target="_blank" href="https://www.facebook.com/messages/t/461991297005090">
                    <iconify-icon icon="fe:messanger"></iconify-icon>
                </a>
            </li>
            <li>
                <a target="_blank" href="tel:01601-929113">
                    <iconify-icon icon="fe:phone"></iconify-icon>
                </a>
            </li>
        </ul>

        <div class="messanger-icon" id="messangerToggle">
            <iconify-icon icon="stash:headset"></iconify-icon>
        </div>
    </div>
    <footer>
        <div class="container">
            <div class="row  align-items-center">
                <div class="col-lg-3 col-12 text-lg-start text-center">
                    <div class="logo text-lg-start text-center">
                        <!-- <img src="{{ asset('frontend/assets/images/logo.png" alt="">') }} -->
                        <h2 style="text-transform: uppercase;">{{ $editSetting->site_name ?? '' }}</h2>
                    </div>
                    <a href="tel:{{ $editSetting->site_phone ?? '' }}">
                        <div class="number">
                            <p>{{ $editSetting->site_phone ?? '' }}</p>
                        </div>
                    </a>
                    <div class="worktime">
                        <p><span>Worktime :</span> {{ $editSetting->site_worktime ?? '' }}</p>
                    </div>
                    <div class="social-icon text-start">
                        <ul class="d-flex align-items-center justify-content-start">
                            <li><a href="#"><iconify-icon icon="basil:facebook-solid"></iconify-icon></a></li>
                            <li><a href="#"><iconify-icon icon="prime:instagram"></iconify-icon></a></li>
                            <li><a href="#"><iconify-icon icon="ic:twotone-whatsapp"></iconify-icon></a></li>
                            <li><a href="#"><iconify-icon icon="ph:messenger-logo-light"></iconify-icon></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-12 text-lg-start text-center">
                    <h5>Information</h5>
                    <ul class="footer-menu text-lg-start text-center">
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('privacyPolicy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('termsAndConditions') }}">Terms and Conditions</a></li>
                        <li><a href="{{ route('shippingInformation') }}">Shipping Information</a></li>
                        <li><a href="{{ route('returnAndExchangePolicy') }}">Return & Exchange Policy</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('faqs') }}">FAQs</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mt-lg-0 mt-3 col-12 contact-info text-lg-start text-center">
                    <h5>Contact Info</h5>
                    <p>{{ $editSetting->site_address ?? '' }}</p>
                    <span>{{ $editSetting->site_email ?? '' }}</span>
                    <a href="tel:{{ $editSetting->site_phone ?? '' }}">
                        <div class="numbers">
                            {{ $editSetting->site_phone ?? '' }}
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-12 mt-lg-0 mt-3 d-lg-block d-none">
                    <div class="footer-card">
                        <div class="fb-page" data-href="https://www.facebook.com/profile.php?id=61569813661941" data-tabs="" data-width="" data-height="" data-small-header="false" data-adapt-container-width="false" data-hide-cover="false" data-show-facepile="false">
                            <blockquote cite="https://www.facebook.com/profile.php?id=61569813661941" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/profile.php?id=61569813661941">Stylen</a></blockquote>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom text-center ">
                    <p>Copyright &copy; 2025 <span>{{ $editSetting->site_name }}</span> . All Rights Reserved. <br> Developed By <a href="https://www.facebook.com/techitnext">TechitNext</a>
                    </p>
                    <div class="d-lg-flex justify-content-center">
                        <h6 style="margin-right: 10px; color: #fff;">Payment Partners:</h6>
                        <ul class="payment d-flex justify-content-center align-items-center">
                            <li>
                                <img class="lazy" data-src="{{ asset('frontend/assets/images/Payment/bkash-logo.png')}}" alt="logo">
                            </li>
                            <li>
                                <img class="lazy" data-src="{{ asset('frontend/assets/images/Payment/Nagad-logo.png')}}" alt="logo">
                            <li>
                                <img data-src="{{ asset('frontend/assets/images/Payment/visa-logo.png') }}" alt="logo" class="lazy">
                            </li>
                        </ul>
                        <h6 style="margin-left: 30%; margin-right: 10px; color: #fff;" class="d-none d-lg-block">Delivery Partners:</h6>
                        <h6 class="mt-2 d-lg-none" style="margin-right: 10px; color: #fff;">Delivery Partners:</h6>
                        <ul class="payment d-flex justify-content-center align-items-center">
                            <li>
                                <img class="lazy" width="150" data-src="{{ asset('frontend/assets/images/Payment/Pathao-New-Logo-removebg-preview.png')}}" alt="logo">
                            </li>
                            <li>
                                <img class="lazy" data-src="{{ asset('frontend/assets/images/Payment/images-removebg-preview.png')}}" alt="logo">
                            </li>
                        </ul>
                    </div>
                </div>

    </footer>
    </div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v23.0&appId=471282381526842"></script>
    <script async defer src="{{ asset('frontend/assets/js/bootstrap.bundle.min.js')}}"></script>
    <script async defer src="{{ asset('frontend/assets/js/iconify-icon.min.js')}}"></script>
    <script async defer src="{{ asset('frontend/assets/js/swiper-bundle.min.js')}}"></script>
    <script src="{{ asset('frontend/assets/js/jquery-3.7.1.min.js')}}"></script>
    <script async defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.0/dist/sweetalert2.min.js"></script>
    @if (Request::is('/'))
    <script async defer src="{{ asset('frontend/assets/js/home.js') }}"></script>
    @else
    <script async defer src="{{ asset('frontend/assets/js/main.js') }}"></script>
    @endif
    <script async defer>
        document.addEventListener("sweet.success", event => {
            Swal.fire({
                icon: 'success',
                text: event.detail.message,
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
        });
        document.addEventListener("sweet.danger", event => {
            Swal.fire({
                icon: 'error',
                text: event.detail.message,
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
        });
    </script>

    <!-- cart slider -->
    <script defer async>
        function renderCartSlider() {
            $.ajax({
                url: '{{ route("cart.items") }}',
                method: 'GET',
                success: function(data) {
                    let cartBody = $('#cartBody');
                    let cartItemCount = $('#cartItemCount');
                    let cartTotal = $('#cartTotal');
                    let totalAmount = $('#cartTotalAmount');

                    cartBody.empty();

                    if (data.items.length === 0) {
                        cartBody.append('<p>Your cart is empty.</p>');
                        cartItemCount.text('0 items');
                        cartTotal.text('0.00');
                        totalAmount.text('0.00');
                        return;
                    }

                    data.items.forEach(function(item) {
                        let itemHtml = `
                        <div class="cart-item d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage') }}/${item.image}" alt="${item.name}" width="60" class="me-3 rounded border" />
                                <div>
                                    <h6 class="mb-1">${item.name}</h6>
                                    <small class="text-muted">Color: ${item.color}, Size: ${item.size}</small><br>
                                    <small class="text-muted">Price: TK. ${item.price} x ${item.quantity}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <strong class="d-block mb-1">TK. ${(item.price * item.quantity).toFixed(2)}</strong>
                                <button class="remove-cart-item btn btn-sm btn-danger" data-id="${item.key}" title="Remove">
                                    &times;
                                </button>
                            </div>
                        </div>
                        `;
                        cartBody.append(itemHtml);
                    });

                    // Show item count with singular/plural
                    let countText = data.itemCount;
                    cartItemCount.text(countText);
                    $('#cartSlider #cartItemCount ,#cartItemCountMObile').text(countText);


                    // Show total with currency prefix and 2 decimals
                    cartTotal.text('TK. ' + data.totalPrice.toFixed(2));
                    $('#cartTotalAmount').text(data.totalPrice.toFixed(2));

                    // Animate cart box to highlight changes
                    let cartBox = $('#cartBox');
                    cartBox.addClass('animate-add');
                    setTimeout(() => cartBox.removeClass('animate-add'), 500);
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                    });
                }
            });
        }


        const REMOVE_CART_ROUTE = "{{ route('cart.remove') }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";

        $(document).on('click', '.remove-cart-item', function() {
            let itemId = $(this).data('id');

            $.ajax({
                url: REMOVE_CART_ROUTE,
                method: 'POST',
                data: {
                    _token: CSRF_TOKEN,
                    id: itemId
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                            text: 'Item removed successfully!',
                        });
                        renderCartSlider();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to remove item.'
                        });
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error removing item.'
                    });
                }
            });
        });
        

        $(document).on('click', '#goToCheckout', function() {
            // Redirect to checkout page
            fbq('track', 'InitiateCheckout');
            window.location.href = '{{ route("checkout.page") }}';
        });
        
        $(document).ready(function() {
            renderCartSlider();
        });

    </script>

    <!-- Wishlist Scripts -->
    <script defer async>
        $(document).ready(function() {
            loadWishlist();

            // ✅ Load Wishlist Items
            function loadWishlist() {
                $.get('{{ route("wishlist.ajax.list") }}', function(response) {
                    if (response.success) {
                        $('#wishlist-container').html(response.html);
                        updateWishlistCount(response.count);
                    } else {
                        $('#wishlist-container').html('<p>Please login to see your wishlist.</p>');
                        updateWishlistCount(0);
                    }
                }).fail(function() {
                    $('#wishlist-container').html('<p>Please login to see your wishlist.</p>');
                });
            }

            // ✅ Update Count Utility
            function updateWishlistCount(count) {
                $('.wishlist-count').text(count ?? 0);
            }

            // ✅ Add to Wishlist
            $(document).on('click', '.add-to-wishlist-btn', function(e) {
                e.preventDefault();

                const productId = $(this).data('product-id');

                $.post('{{ route("wishlist.ajax.add") }}', {
                    product_id: productId,
                    _token: '{{ csrf_token() }}'
                }, function(response) {
                    if (response.exists) {
                        showToast('info', 'Already in wishlist');
                    } else if (response.success) {
                        showToast('success', 'Added to wishlist');
                    }

                    if (response.count !== undefined) {
                        updateWishlistCount(response.count);
                    }

                    loadWishlist();
                }).fail(function() {
                    showToast('error', 'Please login to add to wishlist');
                });
            });

            // ✅ Remove from Wishlist
            $(document).on('click', '.remove-wishlist-item', function(e) {
                e.preventDefault();

                const button = $(this);
                const wishlistId = button.data('id');

                $.ajax({
                    url: '/wishlist/ajax/' + wishlistId,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            button.closest('.wishlist-item').remove();
                            updateWishlistCount(response.count);
                            showToast('success', 'Removed from wishlist');
                        } else {
                            showToast('error', 'Something went wrong!');
                        }
                    },
                    error: function() {
                        showToast('error', 'Error removing item');
                    }
                });
            });

            // ✅ Reusable Toast Function
            function showToast(icon, message) {
                Swal.fire({
                    icon: icon,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    text: message
                });
            }
            let selectedColorId = null;
            let selectedSizeId = $('.size_btn.active').data('size-id');
            const productId = $('input[name="product_id"]').val();

            $('.color-option').on('click', function() {
                $('.color-option').removeClass('selected');
                $(this).addClass('selected');
                selectedColorId = $(this).data('color-id');
                updateVariant();
            });

            $('.size_btn').on('click', function(e) {
                e.preventDefault();
                $('.size_btn').removeClass('active');
                $(this).addClass('active');
                selectedSizeId = $(this).data('size-id');
                updateVariant();
            });

            function updateVariant() {
                if (!selectedColorId || !selectedSizeId) {
                    $('#availableStock').text('Please select color and size');
                    return;
                }

                $.ajax({
                    url: '{{ route("product.variant.info") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: productId,
                        color_id: selectedColorId,
                        size_id: selectedSizeId
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#availableStock').text(response.data.stock + ' pcs');
                            $('#sellingPrice').text(response.data.selling_price);
                            $('#originalPrice').text(response.data.price);
                        } else {
                            $('#availableStock').text('Out of stock');
                            $('#sellingPrice').text('--');
                            $('#originalPrice').text('--');
                        }
                    },

                    error: function() {
                        $('#availableStock').text('Error fetching data');
                    }
                });
            }



        });
    </script>

    <script async defer>
        $('#home-search-form, #home-search-form-mobile').on('submit', function(e) {
            e.preventDefault();

            // শুধুমাত্র এই ফর্মের ভিতরের ইনপুট নাও
            let search = $(this).find('input[type="text"]').val();

            if (search.trim() === '') return;

            // Redirect with query
            window.location.href = "{{ route('search.redirect') }}" + "?q=" + encodeURIComponent(search);
        });

        $('#home-search-input,#home-search-input-mobile').on('keyup', function() {
            let query = $(this).val().trim();

            if (query.length > 1) {
                $.ajax({
                    url: "{{ route('search.suggestions') }}",
                    type: "GET",
                    data: {
                        q: query
                    },
                    success: function(data) {
                        let suggestionBox = $('#search-suggestions, #search-suggestions-mobile');
                        suggestionBox.empty();

                        if (data.length > 0) {
                            data.forEach(function(item) {
                                if (item.type === 'product') {
                                    suggestionBox.append(`
                                    <a href="/product/${item.slug}" class="list-group-item d-flex align-items-center gap-2">
                                        <img src="/storage/${item.featured_image}" width="40" height="40" style="object-fit: cover; border-radius: 5px;">
                                        <span>${item.name}</span>
                                    </a>
                                `);
                                } else if (item.type === 'category') {
                                    suggestionBox.append(`
                                    <a href="/category/${item.slug}" class="list-group-item d-flex align-items-center gap-2">
                                        <iconify-icon icon="mdi:folder-outline"></iconify-icon>
                                        <span>${item.name}</span>
                                    </a>
                                `);
                                }
                            });
                            suggestionBox.show();
                        } else {
                            suggestionBox.append('<div class="list-group-item disabled">No results found</div>');
                            suggestionBox.show();
                        }
                    }
                });
            } else {
                $('#search-suggestions, #search-suggestions-mobile').hide();
            }
        });

        $(document).on('click', '.list-group-item', function(e) {
            let text = $(this).text().trim();
            if (text !== 'No results found') {
                $('#home-search-input').val(text);
            }
            $('#search-suggestions,#search-suggestions-mobile').hide();
        });

        // ⛳️ এই লাইনে পরিবর্তন হয়েছে: `.search-container` → `.search-slider`
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.search-slider,.search-slider-mobile').length) {
                $('#search-suggestions,#search-suggestions-mobile').hide();
            }
        });
    </script>

    <script async defer>
        document.addEventListener("DOMContentLoaded", function() {
            const lazyImages = [].slice.call(document.querySelectorAll("img.lazy"));
            const lazyBackgrounds = [].slice.call(document.querySelectorAll(".lazy-bg"));

            if ("IntersectionObserver" in window) {
                // Image observer
                const imageObserver = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.remove("lazy");
                            observer.unobserve(img);
                        }
                    });
                });

                lazyImages.forEach(function(img) {
                    imageObserver.observe(img);
                });

                // Background observer
                const bgObserver = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            const el = entry.target;
                            el.style.backgroundImage = 'url(' + el.dataset.bg + ')';
                            el.classList.remove("lazy-bg");
                            observer.unobserve(el);
                        }
                    });
                });

                lazyBackgrounds.forEach(function(el) {
                    bgObserver.observe(el);
                });

            } else {
                // Fallback for older browsers
                lazyImages.forEach(img => {
                    img.src = img.dataset.src;
                    img.classList.remove("lazy");
                });

                lazyBackgrounds.forEach(el => {
                    el.style.backgroundImage = 'url(' + el.dataset.bg + ')';
                    el.classList.remove("lazy-bg");
                });
            }
        });
    </script>
<script async defer>
    document.addEventListener("DOMContentLoaded", function() {
        $(window).on('load', function() {
            $('.loader-container').fadeOut(500, function() {
                $('.main').fadeIn(300);
            });
        });
    });
</script>


    @stack('scripts')
</body>

</html>