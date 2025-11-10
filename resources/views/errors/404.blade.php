<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>@yield('title') - {{ env('APP_NAME') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="" />
    <meta name="author" content="Zoyothemes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <link rel="shortcut icon" href="{{ asset('backend/assets/images/favicon.ico') }}">
    @yield('css')
    <link href="{{ asset('backend/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('backend/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body>
    <div class="maintenance-pages">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-xl-12 align-self-center">
                    <div class="row">
                        <div class="col-md-5 mx-auto">
                            <div class="card p-3 mb-0">
                                <div class="card-body">
                                    <div class="text-center">
                                        <div class="mb-4">
                                            <a class="auth-logo" href="index.html">
                                                <img src="{{ asset('backend/assets/images/logo-dark.png') }}" alt="logo-dark" class="mx-auto" height="28">
                                            </a>
                                        </div>

                                        <div class="maintenance-img">
                                            <img src="{{ asset('backend/assets/images/svg/404-error.svg') }}" class="img-fluid" alt="coming-soon">
                                        </div>

                                        <div class="">
                                            <h3 class="mt-5 fw-semibold text-dark text-capitalize">Oops!, Page Not Found</h3>
                                            <p class="text-dark">This pages you are trying to access does not exits or has been moved. <br> Try going back to our homepage.</p>
                                        </div>

                                        <a class="btn btn-primary mt-3 me-1" href="{{ url()->previous() }}">Back to Home</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>