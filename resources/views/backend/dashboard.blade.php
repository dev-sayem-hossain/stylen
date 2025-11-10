@extends('layouts.backendlayout')
@section('title', 'Dashboard')
@section('backend')
    <!-- Start Content-->
    <div class="container-fluid">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Dashboard</h4>
            </div>
        </div>
        <!-- start row -->
        <div class="row">
            <div class="col-md-9 col-xl-9">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h5 class="card-title text-black mb-0">Sales Overview</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="daily-sales-overview" class="apex-charts"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-xl-3">
                <div class="row">



                    <div class="col-md-12  col-xl-12">
                        <div class="card mb-2">
                            <div class="card-body">
                                <div class="widget-first">

                                    <div class="d-flex align-items-center mb-2">
                                        <div
                                            class="p-2 border border-danger border-opacity-10 bg-danger-subtle rounded-pill me-2">
                                            <div class="bg-danger rounded-circle widget-size text-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24">
                                                    <path fill="#ffffff"
                                                        d="M7 15h2c0 1.08 1.37 2 3 2s3-.92 3-2c0-1.1-1.04-1.5-3.24-2.03C9.64 12.44 7 11.78 7 9c0-1.79 1.47-3.31 3.5-3.82V3h3v2.18C15.53 5.69 17 7.21 17 9h-2c0-1.08-1.37-2-3-2s-3 .92-3 2c0 1.1 1.04 1.5 3.24 2.03C14.36 11.56 17 12.22 17 15c0 1.79-1.47 3.31-3.5 3.82V21h-3v-2.18C8.47 18.31 7 16.79 7 15" />
                                                </svg>
                                            </div>
                                        </div>
                                        <h5 class="text-muted">Total Revenue</h5>
                                    </div>

                                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                                        {{-- Total Profit --}}
                                        <h3 class="mb-0 fs-4 text-black me-3">{{ number_format($totalProfit) }} tk</h3>

                                        {{-- Profit Growth --}}
                                        <div class="text-end">
                                            <span class="fs-6 text-primary me-2">
                                                <i class="mdi mdi-trending-up"></i> 12.8%
                                            </span>
                                            <p class="text-muted fs-6 mb-0">Last 7 days</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12  col-xl-12">
                        <div class="card mb-2">
                            <div class="card-body ">
                                <div class="widget-first">

                                    <div class="d-flex align-items-center mb-2">
                                        <div
                                            class="p-2 border border-dark border-opacity-10 bg-dark-subtle rounded-pill me-2">
                                            <div class="bg-dark rounded-circle widget-size text-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24">
                                                    <path fill="none" stroke="#ffffff" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="1.5"
                                                        d="M19 9H6.659c-1.006 0-1.51 0-1.634-.309c-.125-.308.23-.672.941-1.398L8.211 5M5 15h12.341c1.006 0 1.51 0 1.634.309c.125.308-.23.672-.941 1.398L15.789 19"
                                                        color="#ffffff" />
                                                </svg>
                                            </div>
                                        </div>
                                        <p class="mb-0 text-dark fs-15">Total Deals</p>
                                    </div>


                                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                                        {{-- Total Orders --}}
                                        <h3 class="mb-0 fs-4 text-black me-3">{{ $totalOrders }}</h3>

                                        {{-- Order Growth --}}
                                        <div class="text-end">
                                            <span class="fs-6 text-primary me-2">
                                                <i class="mdi mdi-trending-up"></i> 4.5%
                                            </span>
                                            <p class="text-muted fs-6 mb-0">Last 7 days</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 col-xl-12">
                        <div class="card mb-2">
                            <div class="card-body">
                                <div class="widget-first">

                                    <div class="d-flex align-items-center mb-2">
                                        <div
                                            class="p-2 border border-primary border-opacity-10 bg-primary-subtle rounded-pill me-2">
                                            <div class="bg-primary rounded-circle widget-size text-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24">
                                                    <path fill="#ffffff"
                                                        d="M12 4a4 4 0 0 1 4 4a4 4 0 0 1-4 4a4 4 0 0 1-4-4a4 4 0 0 1 4-4m0 10c4.42 0 8 1.79 8 4v2H4v-2c0-2.21 3.58-4 8-4" />
                                                </svg>
                                            </div>
                                        </div>
                                        <p class="mb-0 text-dark fs-15">Total Customers</p>
                                    </div>

                                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                                        {{-- Total Customers --}}
                                        <h3 class="mb-0 fs-4 text-black me-3">{{ number_format($totalCustomers) }}</h3>

                                        {{-- Growth Info --}}
                                        <div class="text-end">
                                            <span class="fs-6 {{ $customerGrowth >= 0 ? 'text-primary' : 'text-danger' }}">
                                                <i
                                                    class="mdi {{ $customerGrowth >= 0 ? 'mdi-trending-up' : 'mdi-trending-down' }}"></i>
                                                {{ abs($customerGrowth) }}%
                                            </span>
                                            <p class="text-muted fs-6 mb-0">Last 7 days</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 col-xl-12">
                        <div class="card mb-2">
                            <div class="card-body">
                                <div class="widget-first">

                                    <div class="d-flex align-items-center mb-2">
                                        <div
                                            class="p-2 border border-secondary border-opacity-10 bg-secondary-subtle rounded-pill me-2">
                                            <div class="bg-secondary rounded-circle widget-size text-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 640 512">
                                                    <path fill="#ffffff"
                                                        d="M96 224c35.3 0 64-28.7 64-64s-28.7-64-64-64s-64 28.7-64 64s28.7 64 64 64m448 0c35.3 0 64-28.7 64-64s-28.7-64-64-64s-64 28.7-64 64s28.7 64 64 64m32 32h-64c-17.6 0-33.5 7.1-45.1 18.6c40.3 22.1 68.9 62 75.1 109.4h66c17.7 0 32-14.3 32-32v-32c0-35.3-28.7-64-64-64m-256 0c61.9 0 112-50.1 112-112S381.9 32 320 32S208 82.1 208 144s50.1 112 112 112m76.8 32h-8.3c-20.8 10-43.9 16-68.5 16s-47.6-6-68.5-16h-8.3C179.6 288 128 339.6 128 403.2V432c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48v-28.8c0-63.6-51.6-115.2-115.2-115.2m-223.7-13.4C161.5 263.1 145.6 256 128 256H64c-35.3 0-64 28.7-64 64v32c0 17.7 14.3 32 32 32h65.9c6.3-47.4 34.9-87.3 75.2-109.4" />
                                                </svg>
                                            </div>
                                        </div>
                                        <p class="mb-0 text-dark fs-15">Active Customers</p>
                                    </div>

                                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                                        {{-- Active User Count --}}
                                        <h3 class="mb-0 fs-4 text-black me-3">{{ $activeUsers }}</h3>

                                        {{-- Percentage Info --}}
                                        <div class="text-end">
                                            <span class="fs-6 me-2 {{ $activeUsers > 0 ? 'text-primary' : 'text-danger' }}">
                                                <i
                                                    class="mdi {{ $activeUsers > 0 ? 'mdi-trending-up' : 'mdi-trending-down' }}"></i>
                                                {{ abs($activeUsers) }}%
                                            </span>
                                            <p class="text-muted fs-6 mb-0">Last 7 days</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">

                <div class="col-md-3 col-xl-3">
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="widget-first">
                                <div class="d-flex align-items-center mb-2">
                                    <div
                                        class="p-2 border border-primary border-opacity-10 bg-primary-subtle rounded-pill me-2">
                                        <div class="bg-primary rounded-circle widget-size text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24">
                                                <path fill="none" stroke="#ffffff" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="1.5"
                                                    d="M3 7L12 3l9 4v10l-9 4l-9-4V7zM12 3v18M3 7l9 4l9-4" />
                                            </svg>
                                        </div>
                                    </div>
                                    <p class="mb-0 text-dark fs-15">Total Active Products</p>
                                </div>
                                <div class="d-flex flex-wrap justify-content-between align-items-center">
                                    {{-- Total Orders --}}
                                    <h3 class="mb-0 fs-4 text-black me-3">{{ $activeProduct }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="widget-first">

                                <div class="d-flex align-items-center mb-2">
                                    <div
                                        class="p-2 border border-danger border-opacity-10 bg-danger-subtle rounded-pill me-2">
                                        <div class="bg-danger rounded-circle widget-size text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24">
                                                <path fill="none" stroke="#ffffff" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 7L12 3l9 4v10l-9 4l-9-4V7zM9 9l6 6m0-6l-6 6" />
                                            </svg>


                                        </div>
                                    </div>
                                    <p class="mb-0 text-dark fs-15">Total InActive Products</p>
                                </div>


                                <div class="d-flex flex-wrap justify-content-between align-items-center">
                                    {{-- Total Orders --}}
                                    <h3 class="mb-0 fs-4 text-black me-3">{{ $inActiveProduct }}</h3>

                                </div>


                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="widget-first">

                                <div class="d-flex align-items-center mb-2">
                                    <div
                                        class="p-2 border border-primary border-opacity-10 bg-primary-subtle rounded-pill me-2">
                                        <div class="bg-primary rounded-circle widget-size text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24">
                                                <path fill="none" stroke="#ffffff" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 7L12 3l9 4v10l-9 4l-9-4V7zM9 12l2 2l4-4" />
                                            </svg>

                                        </div>
                                    </div>
                                    <p class="mb-0 text-dark fs-15">Total Active Categories</p>
                                </div>


                                <div class="d-flex flex-wrap justify-content-between align-items-center">
                                    {{-- Total Orders --}}
                                    <h3 class="mb-0 fs-4 text-black me-3">{{ $activeCategory }}</h3>


                                </div>


                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="widget-first">

                                <div class="d-flex align-items-center mb-2">
                                    <div
                                        class="p-2 border border-danger border-opacity-10 bg-danger-subtle rounded-pill me-2">
                                        <div class="bg-danger rounded-circle widget-size text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24">
                                                <path fill="none" stroke="#ffffff" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 7L12 3l9 4v10l-9 4l-9-4V7zM9 9l6 6m0-6l-6 6" />
                                            </svg>

                                        </div>
                                    </div>
                                    <p class="mb-0 text-dark fs-15">Total InActive Categories</p>
                                </div>


                                <div class="d-flex flex-wrap justify-content-between align-items-center">
                                    {{-- Total Orders --}}
                                    <h3 class="mb-0 fs-4 text-black me-3">{{ $inActiveCategory }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@push('scripts')
    <script>
        var options = {
            series: [{
                name: "Profit",
                data: {!! json_encode($profitData) !!}
            }],
            chart: {
                type: "bar",
                height: 500,
                stacked: true,
                toolbar: {
                    show: false
                },
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: "30%",
                    borderRadius: 4,
                },
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: {!! json_encode($days) !!}
            },
            grid: {
                show: true,
                padding: {
                    top: -18,
                    right: 0,
                    bottom: 0
                },
                strokeDashArray: 4,
                xaxis: {
                    lines: {
                        show: true
                    }
                },
                yaxis: {
                    lines: {
                        show: false
                    }
                },
            },
            legend: {
                position: "bottom"
            },
            fill: {
                opacity: 1
            },
            colors: ["#287F71"],
        };

        var chart = new ApexCharts(document.querySelector("#daily-sales-overview"), options);
        chart.render();
    </script>
@endpush
