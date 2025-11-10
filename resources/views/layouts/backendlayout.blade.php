<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>@yield('title') - {{ env('APP_NAME') ?? 'Stylen' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="" />
    <meta name="author" content="Zoyothemes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <link rel="shortcut icon" href="{{ asset('frontend/assets/images/icon.png') }}">
    @yield('css')
    <link href="{{ asset('backend/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('backend/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/css/dataTables.dataTables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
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
    </style>

</head>

<!-- body start -->

<body data-menu-color="light" data-sidebar="default">
        <div class="loader-container">
        <img src="{{ asset('frontend/assets/images/icon.webp') }}" alt="LogoLoader" class="loader-icon">
    </div>
    <div id="app-layout">
        <!-- Topbar Start -->
        <div class="topbar-custom">
            <div class="container-fluid">
                <div class="d-flex justify-content-between">
                    <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                        <li>
                            <button class="button-toggle-menu nav-link">
                                <i data-feather="menu" class="noti-icon"></i>
                            </button>
                        </li>
                        @php
                        $hour = now()->hour;
                        if ($hour >= 5 && $hour < 12) {
                            $greeting='Good Morning' ;
                            } elseif ($hour>= 12 && $hour < 17) {
                                $greeting='Good Afternoon' ;
                                } elseif ($hour>= 17 && $hour < 21) {
                                    $greeting='Good Evening' ;
                                    } else {
                                    $greeting='Good Night' ;
                                    }
                                    @endphp

                                    <li class="d-none d-lg-block">
                                    <h5 class="mb-0">{{ $greeting }}, {{ auth()->user()->name }}</h5>
                                    </li>
                    </ul>

                    <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">


                        <li class="d-none d-sm-flex">
                            <button type="button" class="btn nav-link" data-toggle="fullscreen">
                                <i data-feather="maximize" class="align-middle fullscreen noti-icon"></i>
                            </button>
                        </li>


                        <li class="dropdown notification-list topbar-dropdown">
                            <a class="nav-link dropdown-toggle nav-user me-0" data-bs-toggle="dropdown"
                                href="index.html#" role="button" aria-haspopup="false" aria-expanded="false">
                                <img src="https://api.dicebear.com/9.x/initials/svg?seed={{ auth()->user()->name }}"
                                    alt="user-image" class="rounded-circle">
                                <span class="pro-user-name ms-1">
                                    {{ auth()->user()->name }} <i class="mdi mdi-chevron-down"></i>
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                                <!-- item-->
                                <div class="dropdown-header noti-title">
                                    <h6 class="text-overflow m-0">Welcome {{ Auth()->user()->name ?? null }} !</h6>
                                </div>

                                <div class="dropdown-divider"></div>

                                <!-- item-->

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a class='dropdown-item notify-item' href="route('logout')" onclick="event.preventDefault();
                                        this.closest('form').submit();">
                                        <i class="mdi mdi-location-exit fs-16 align-middle"></i>
                                        <span>Logout</span>
                                    </a>
                                </form>

                            </div>
                        </li>

                    </ul>
                </div>

            </div>

        </div>
        <!-- end Topbar -->

        <!-- Left Sidebar Start -->
        <div class="app-sidebar-menu">
            <div class="h-100" data-simplebar>

                <!--- Sidemenu -->
                <div id="sidebar-menu">

                    <div class="logo-box">
                        <a class='logo logo-light' href='{{ url('/') }}'>
                            <span class="logo-sm">
                                <img src="{{ asset('frontend/assets/images/logo.png')}}" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('frontend/assets/images/logo.png')}}" alt="" height="24">
                            </span>
                        </a>
                        <a class='logo logo-dark' href='{{ url('/') }}'>
                            <span class="logo-sm">
                                <img src="{{ asset('frontend/assets/images/logo.png')}}" alt="" height="50">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('frontend/assets/images/logo.png')}}" alt="" height="50">
                            </span>
                        </a>
                    </div>

                    @include('layouts.main_menu')

                </div>
                <!-- End Sidebar -->

                <div class="clearfix"></div>

            </div>
        </div>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                @yield('backend')

            </div> <!-- content -->

            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col fs-13 text-muted text-center">
                            &copy;
                            <script>
                                document.write(new Date().getFullYear())
                            </script> - Made with <span class="mdi mdi-heart text-danger"></span> by <a
                                href="https://www.facebook.com/techitnext" class="text-reset fw-semibold">TechitNext</a>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    <!-- Vendor -->
    <script src="{{ asset('backend/assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="https://apexcharts.com/samples/assets/stock-prices.js"></script>
    <script src="{{ asset('backend/assets/js/pages/crm-dashboard.init.js') }}"></script>
    <script src="{{ asset('backend/assets/js/app.js') }}"></script>
    <script src="{{asset('backend/assets/js/dataTables.min.js')}}"></script>
    <script src=" https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"> </script>

    @stack('scripts')
        <script async defer>
        document.addEventListener("DOMContentLoaded", function() {
            const lazyImages = document.querySelectorAll("img.lazy");

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove("lazy");
                        observer.unobserve(img);
                    }
                });
            });

            lazyImages.forEach(img => {
                observer.observe(img);
            });
        });
                    document.addEventListener("DOMContentLoaded", function () {
      $(window).on('load', function () {
        $('.loader-container').fadeOut(500, function () {
          $('.main').fadeIn(300);
        });
      });
    });
    </script>

</body>

</html>