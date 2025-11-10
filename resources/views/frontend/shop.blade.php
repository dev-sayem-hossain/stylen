@extends('layouts.commonlayout')
@section('title', 'Shop')
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@if(isset($products[0]))
    @php
        $featuredImage = asset('storage/' . $products[0]->productImage->featured_image);
    @endphp
    <link rel="preload" as="image" href="{{ $featuredImage }}" fetchpriority="high">
@endif

<style>
    .filter-section {
        margin-bottom: 25px;
    }

    .filter-section h4 {
        font-size: 18px;
        color: #222;
    }

    .filter-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
    }

    .filter-item input[type="checkbox"],
    .filter-item input[type="radio"] {
        margin-right: 8px;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    .filter-item label {
        cursor: pointer;
        font-size: 15px;
        color: #555;
    }

    /* Hover effect */
    .filter-item label:hover {
        color: #000;
    }

    .color-box {
        display: inline-block;
        width: 20px;
        height: 20px;
        margin-right: 8px;
        border: 1px solid #ccc;
        vertical-align: middle;
        border-radius: 3px;
    }

    .skeleton-card {
        width: 100%;
        max-width: 300px;
        /* যদি তোমার কার্ডের width ফিক্সড হয় */
        height: 380px;
        /* প্রোডাক্ট কার্ডের আনুমানিক height */
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 37%, #f0f0f0 63%);
        background-size: 400% 100%;
        animation: shimmer 1.4s ease infinite;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .skeleton-image {
        width: 100%;
        height: 200px;
        background-color: #ddd;
        border-radius: 8px 8px 0 0;
        margin-bottom: 12px;
    }

    .skeleton-text {
        height: 20px;
        width: 80%;
        background-color: #ddd;
        border-radius: 4px;
        margin-bottom: 10px;
    }

    .skeleton-text.short {
        width: 50%;
    }

    .skeleton-button {
        width: 120px;
        height: 35px;
        background-color: #ddd;
        border-radius: 20px;
        margin: 10px auto 0;
    }

    /* Shimmer animation */
    @keyframes shimmer {
        0% {
            background-position: 100% 0;
        }

        100% {
            background-position: -100% 0;
        }
    }

    #skeleton-loader {
        display: none;
        /* ডিফল্টে hide, Ajax start হলে দেখানো হবে */
    }

    #reset-filters {
        color: #fff;
        border: none;
        cursor: pointer;
        border-radius: 4px;
        font-size: 14px;
        margin-left: 10px;
        background: transparent;
    }

    #reset-filters iconify-icon {
        font-size: 28px;
        vertical-align: middle;
        color: #000;
    }
</style>
@endsection
@section('content')
<div class="container">
    <div class="bread-cumb">
        <a href="{{route('index')}}">Home </a><span>/ SHOP</span>
    </div>
</div>
@if ($products->isEmpty())
<div class="card-body">
    <div class="text-center">
        <div class="maintenance-img">
            <img width="300px" src="{{ asset('backend/assets/images/svg/404-error.svg') }}" class="img-fluid" alt="coming-soon">
        </div>
        <div class="">
            <h3 class="mt-5 fw-semibold text-dark text-capitalize">Oops!, Product Not Found</h3>

        </div>
        <a class="btn btn-primary mt-3 me-1" href="{{ url('/') }}">Back to Home</a>
    </div>
</div>
@elseif($products->count()>0)
<section class="shop">
    <div class="container">
        <div class="row">
            <!-- SideBar Desktop Section -->
            <div class="col-lg-3 left_side d-none d-lg-block">
                <div id="heading">
                    <h4 class="d-inline-block">FILTER BY</h4>
                    <div class="line"></div>
                </div>

                <!-- Desktop Filters -->
                <form id="filter-form" class="filter-form">

                    {{-- Hidden Category/Subcategory ID --}}
                    @if(isset($selectedCategory))
                    <input type="hidden" name="selected_category" value="{{ $selectedCategory }}">
                    @endif
                    @if(isset($selectedSubcategory))
                    <input type="hidden" name="selected_subcategory" value="{{ $selectedSubcategory }}">
                    @endif

                    <!-- Color -->
                    <div class="filter-section">
                        <div id="heading">
                            <h4>COLOR</h4>
                        </div>
                        @foreach ($colors as $color)
                        <div class="filter-item">
                            <input type="checkbox" value="{{ $color->id }}" id="color_{{ $color->id }}" name="color[]" class="filter-checkbox">
                            <span class="color-box" style="background: {{ $color->name }}; border-radius: 50%;"></span>
                            <label for="color_{{ $color->id }}">{{ $color->name }}</label>
                        </div>
                        @endforeach
                    </div>

                    <!-- Price Range -->
                    <div class="filter-section">
                        <div class="heading">
                            <h4>PRICE</h4>
                        </div>
                        @foreach ([
                        '100-300' => '100 To 300',
                        '301-500' => '301 To 500',
                        '501-1000' => '501 To 1000',
                        '1001-2500' => '1001 To 2500',
                        '2501-5000' => '2501 To 5000',
                        '5001-10000' => '5001 To 10000'
                        ] as $value => $label)
                        <div class="filter-item">
                            <input type="checkbox" name="price_range[]" id="price_{{ str_replace('-', '_', $value) }}" value="{{ $value }}" class="filter-checkbox">
                            <label for="price_{{ str_replace('-', '_', $value) }}">{{ $label }}</label>
                        </div>
                        @endforeach
                    </div>

                    <!-- Size -->
                    <div class="filter-section">
                        <div class="heading">
                            <h4>SIZE</h4>
                        </div>
                        @foreach ($sizes as $size)
                        <div class="filter-item">
                            <input type="checkbox" value="{{ $size->id }}" id="size_{{ $size->id }}" name="size[]" class="filter-checkbox">
                            <label for="size_{{ $size->id }}">{{ $size->name }}</label>
                        </div>
                        @endforeach
                    </div>

                    <!-- Category -->
                    <div class="filter-section">
                        <div class="heading">
                            <h4>CATEGORY</h4>
                        </div>
                        @foreach ($categories as $category)
                        <div class="filter-item">
                            <input type="checkbox" value="{{ $category->id }}" id="category_{{ $category->id }}" name="category[]" class="filter-checkbox">
                            <label for="category_{{ $category->id }}">{{ $category->name }}</label>
                        </div>
                        @endforeach
                    </div>

                </form>


            </div>


            <!-- Mobile filter Sidebar Start-->
            <div class="row d-lg-none d-flex">
                <div class="col-3 filter">
                    <a data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
                        aria-controls="offcanvasExample">
                        <p>Filter
                            <span class="iconify-icon">
                                <iconify-icon icon="hugeicons:filter"></iconify-icon>
                            </span>
                        </p>
                    </a>
                </div>

                <div class="col-9 d-lg-none">
                    <div class="SortBy text-end">
                        <span>Sort By</span>

                        <select id="mobileSort" name="sort_by" data-category="{{ $selectedCategoryId ?? '' }}" data-subcategory="{{ $selectedSubcategoryId ?? '' }}">
                            <option value="default">Default</option>
                            <option value="latest">Latest</option>
                            <option value="price_low_high">Price Low To High</option>
                            <option value="price_high_low">Price High To Low</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="offcanvas offcanvas-start " tabindex="-1" id="offcanvasExample"
                aria-labelledby="offcanvasExampleLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasExampleLabel">
                        <div id="heading">
                            <h4 class="d-inline-block">FILTER BY</h4>
                            <div class="line"></div>
                        </div>
                    </h5>
                    <button type="button" class="btn-close "></button>
                </div>
                <div class="offcanvas-body">

                    <form id="filter-form-mobile" class="filter-form">

                        {{-- Hidden Category/Subcategory ID --}}
                        @if(isset($selectedCategory))
                        <input type="hidden" name="selected_category" value="{{ $selectedCategory }}">
                        @endif
                        @if(isset($selectedSubcategory))
                        <input type="hidden" name="selected_subcategory" value="{{ $selectedSubcategory }}">
                        @endif

                        <!-- Color -->
                        <div class="filter-section">
                            <div id="heading">
                                <h4>COLOR</h4>
                            </div>
                            @foreach ($colors as $color)
                            <div class="filter-item">
                                <input type="checkbox" value="{{ $color->id }}" id="color_{{ $color->id }}" name="color[]" class="filter-checkbox">
                                <span class="color-box" style="background: {{ $color->name }}; border-radius: 50%;"></span>
                                <label for="color_{{ $color->id }}">{{ $color->name }}</label>
                            </div>
                            @endforeach
                        </div>

                        <!-- Price Range -->
                        <div class="filter-section">
                            <div class="heading">
                                <h4>PRICE</h4>
                            </div>
                            @foreach ([
                            '100-300' => '100 To 300',
                            '301-500' => '301 To 500',
                            '501-1000' => '501 To 1000',
                            '1001-2500' => '1001 To 2500',
                            '2501-5000' => '2501 To 5000',
                            '5001-10000' => '5001 To 10000'
                            ] as $value => $label)
                            <div class="filter-item">
                                <input type="checkbox" name="price_range[]" id="price_{{ str_replace('-', '_', $value) }}" value="{{ $value }}" class="filter-checkbox">
                                <label for="price_{{ str_replace('-', '_', $value) }}">{{ $label }}</label>
                            </div>
                            @endforeach
                        </div>

                        <!-- Size -->
                        <div class="filter-section">
                            <div class="heading">
                                <h4>SIZE</h4>
                            </div>
                            @foreach ($sizes as $size)
                            <div class="filter-item">
                                <input type="checkbox" value="{{ $size->id }}" id="size_{{ $size->id }}" name="size[]" class="filter-checkbox">
                                <label for="size_{{ $size->id }}">{{ $size->name }}</label>
                            </div>
                            @endforeach
                        </div>

                        <!-- Category -->
                        <div class="filter-section">
                            <div class="heading">
                                <h4>CATEGORY</h4>
                            </div>
                            @foreach ($categories as $category)
                            <div class="filter-item">
                                <input type="checkbox" value="{{ $category->id }}" id="category_{{ $category->id }}" name="category[]" class="filter-checkbox">
                                <label for="category_{{ $category->id }}">{{ $category->name }}</label>
                            </div>
                            @endforeach
                        </div>

                    </form>
                </div>
            </div>
            <!-- filter Sidebar End -->
            <div class="col-lg-9">
                <div class="row">
                    <div class="sortBy text-end mb-3 d-none d-lg-block">
                        <span>Sort By</span>
                        <select id="sortBySelect" name="sort_by" data-category="{{ $selectedCategoryId ?? '' }}" data-subcategory="{{ $selectedSubcategoryId ?? '' }}">
                            <option value="default">Default</option>
                            <option value="latest">Latest</option>
                            <option value="price_low_high">Price Low To High</option>
                            <option value="price_high_low">Price High To Low</option>
                        </select>
                    </div>
                    <div id="skeleton-loader">
                        <div class="row">
                            @for($i = 0; $i < 6; $i++)
                                <div class="col-lg-4 col-6">
                                <div class="skeleton-card">
                                    <div class="skeleton-image"></div>
                                    <div class="skeleton-text"></div>
                                    <div class="skeleton-text short"></div>
                                    <div class="skeleton-button"></div>
                                </div>
                        </div>
                        @endfor
                    </div>
                </div>
                <div id="product-list">
                    @include('partials.product-list', ['products' => $products])
                </div>
                <div style="margin-top: 20px" ;>
                     {{ $products->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
</section>
@endif


@endsection
@push('scripts')


<script>
    $(document).ready(function() {

        function applyFilters() {
            let formData = $('#filter-form,#filter-form-mobile').serialize();

            $('#skeleton-loader').show();
            $('#product-list').hide();

            $.ajax({
                url: " {{ route('product.filter') }}",
                method: "GET",
                data: formData,
                success: function(response) {
                    $('#product-list').html(response);
                    $('#skeleton-loader').hide();
                    $('#product-list').show();
                },
                error: function() {
                    alert('Something went wrong!');
                    $('#skeleton-loader').hide();
                    $('#product-list').show();
                }
            });
        }

        // Filter change events
        $('.filter-checkbox').on('change', function() {
            applyFilters();
        });

        function sort_by() {
            let sortBy;

            if ($('#mobileSort').is(':visible')) {
                sortBy = $('#mobileSort').val();
            } else {
                sortBy = $('#sortBySelect').val();
            }

            // selectedCategory ও selectedSubcategory এর জন্য সঠিক ভ্যালু নিতে হবে,
            // এখানে if/else তে ভুল ছিল। নিচের মতো ঠিক করো:
            let selectedCategory = $('#mobileSort').is(':visible') ?
                $('#mobileSort').data('category') || '' :
                $('#sortBySelect').data('category') || '';

            let selectedSubcategory = $('#mobileSort').is(':visible') ?
                $('#mobileSort').data('subcategory') || '' :
                $('#sortBySelect').data('subcategory') || '';

            $.ajax({
                url: "{{ route('product.sort') }}",
                method: "GET",
                data: {
                    sort_by: sortBy,
                    selectedCategory: selectedCategory, // Controller এ এভাবে expect করছো
                    selectedSubcategory: selectedSubcategory, // Controller এ এভাবে expect করছো
                },
                success: function(response) {
                    $("#product-list").html(response);
                },
                error: function() {
                    alert('Something went wrong!');
                }
            });
        }

        $('#mobileSort').on('change', function() {
            sort_by();
        });

        $('#sortBySelect').on('change', function() {
            sort_by();
        });



    });
</script>
@endpush