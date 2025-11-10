@extends('layouts.commonlayout')
@section('title', 'Home')
@section('css')
@section('banner-preload')
@php
    $firstBanner = $allBanners->first();
    $isMobile = request()->header('User-Agent') && preg_match('/Mobile|Android|iP(hone|od)/i', request()->header('User-Agent'));
    $firstBrowseImage = $allBrowseCategories->first()?->image ?? null;
@endphp

@if ($firstBanner)
    @php
        $preloadImage = $isMobile ? $firstBanner->image_mobile : $firstBanner->image_desktop;
    @endphp
    <link rel="preload" as="image" href="{{ asset('storage/' . $preloadImage) }}" fetchpriority="high">
@endif

@if($firstBrowseImage)
    <link rel="preload" as="image" href="{{ asset($firstBrowseImage) }}">
@endif



@endsection

<link rel="stylesheet" href="swiper.css" media="all" onload="this.media='all'">
<script src="swiper.js" defer></script>



<style>
    /* সার্ভিস বক্স */
    .service-box {
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        flex-direction: column;
    }

    .optim {
        width: 48px !important;
        height: 40px !important;
    }

    .service-box h6 {
        font-size: 1rem;
        margin: 0;
        line-height: 1.2;
    }

    /* ব্যানার */
    .banner .swiper-slide {
        position: relative;
        overflow: hidden;
        min-height: 300px;
        /* fallback height */
    }

    .banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    @media(max-width: 991.99px) {
        .service-box {
            height: 64px;
            width: 146px;
        }

        .services .service-box h6 {
            font-size: 11px;
        }

        .optim {
            font-size: 25px !important;
            width: 32px !important;
            height: 32px !important;
        }
    }

    /* মোবাইল */
    @media (max-width: 768px) {
        .banner .swiper-slide {
            min-height: 220px;
        }

        .banner img {
            height: auto;
            object-fit: cover;
        }
    }

    /* ট্যাবলেট এবং ডেস্কটপ */
    @media (min-width: 769px) {
        .banner img {
            max-height: 100%;
        }
    }

</style>
@endsection

@section('content')
        @if (count($allBanners) > 0)
<section id="banner" class="banner mt-5 mt-lg-0">
    <div class="container">
        <div class="swiper bannerSwiper">
            <div class="swiper-wrapper">
                @foreach($allBanners as $index => $banner)
                    @php
                        $desktop = asset('storage/' . $banner->image_desktop);
                        $mobile = asset('storage/' . $banner->image_mobile);
                    @endphp
                    <div class="swiper-slide">
                        <a href="{{ $banner->link }}">
                            <picture>
                                <source
                                    media="(max-width: 768px)"
                                    srcset="{{ asset('storage/' . $banner->image_mobile) }}"
                                    type="image/webp"
                                />
                                <source
                                    media="(min-width: 769px)"
                                    srcset="{{ asset('storage/' . $banner->image_desktop) }}"
                                    type="image/webp"
                                />
                                <img
                                    src="{{ asset('storage/' . ($isMobile ? $banner->image_mobile : $banner->image_desktop)) }}"
                                    alt="Banner"
                                    class="img-fluid w-100 {{ $index === 0 ? '' : 'lazy' }}"
                                    width="1280"
                                    height="720"
                                    style="aspect-ratio: 16 / 9; object-fit: cover;"
                                    loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                    fetchpriority="{{ $index === 0 ? 'high' : 'low' }}"
                                />
                            </picture>

                         </a>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
@endif


<!-- Our Services Section  -->
<section id="services" class="services d-lg-block d-none">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-6 mb-3 mb-lg-0">
                <div class="service-box">
                    <div class="text-center">
                        <iconify-icon icon="mdi:truck-fast-outline" class='optim'></iconify-icon>
                        <h6>FAST SHIPPING</h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 mb-3 mb-lg-0">
                <div class="service-box">
                    <div class="text-center">
                        <iconify-icon icon="mynaui:package-solid" class='optim'></iconify-icon>
                        <h6>100% cash on delivery </h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
                <div class="service-box">
                    <div class="text-center">
                        <iconify-icon class="optim" icon="vaadin:headset"></iconify-icon>
                        <h6>Support 24/7</h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
                <div class="service-box">
                    <div class="text-center">
                        <iconify-icon icon="hugeicons:delivery-return-02" class="optim"></iconify-icon>
                        <h6>Easy Return</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Browse our categories -->
@if (count($allBrowseCategories) > 0)
<section class="categoris mt-lg-0">
    <div class="container">
        <div class="categoriesTitle text-center">
            <h4>Browse Our Categories</h4>
            <div class="borders"></div>
        </div>
        <div class="swiper categoriesSwiper">
            <div class="swiper-wrapper">
@foreach($allBrowseCategories as $index => $item)
    <div class="swiper-slide">
        <a href="{{ route('productByCategory', 
            $item->subcategory_id 
                ? $item->subcategory->slug 
                : $item->category->slug) }}">
            <div class="slide-card">
                <img
                    width="300px"
                    height="200px"
                    @if ($index === 0)
                        data-src="{{ asset($item->image) }}"
                        fetchpriority="high"
                        class="lazy"
                    @else
                        class="lazy"
                        data-src="{{ asset($item->image) }}"
                    @endif
                    alt="{{ $item->category->slug ?? null }}">
                <div class="label text-center">
                    {{ $item->subcategory_id 
                        ? $item->subcategory->name 
                        : $item->category->name }}
                </div>
            </div>
        </a>
    </div>
@endforeach

            </div>


            <div class="swiper-button-prev custom-nav">
                <iconify-icon icon="mdi:chevron-left"></iconify-icon>
            </div>
            <div class="swiper-button-next custom-nav">
                <iconify-icon icon="mdi:chevron-right"></iconify-icon>
            </div>

        </div>
    </div>
</section>
@endif
<!-- Custom Section Top-->
@if (count($addSections) > 0)
@foreach ($addSections as $section)
@if ($section->position == 'top')
<section class="premiumShirts">
    <div class="container">
        <div class="categoriesTitle text-center">
            <div class="title text-lg-center text-start">
                <h4>{{ $section->title }}</h4>
                <a class="text-end" href="{{ route('backend.section-products.index', $section->id) }}">View All</a>
                <div class="borders"></div>
            </div>
        </div>

        <div class="swiper premiumShirtsSwiper mt-4">
            <div class="swiper-wrapper">
                @foreach ($section->products as $product)
                @php
                $galleryImages = json_decode($product->productImage->gallery_image ?? '[]', true);
                $firstGalleryImage = count($galleryImages) > 0 ? asset('storage/' . $galleryImages[0]) : asset('storage/' . $product->productImage->featured_image);
                @endphp
                <div class="swiper-slide">
                    <div class="product mb-4">
                        <div class="product_image">
                            <a href="{{ route('product.details', $product->slug) }}" class="primary_product_image">
                                <img data-src="{{ asset('storage/' . ($product->productImage->featured_image ?? 'images/default-product.png')) }}"
                                    alt="{{ $product->name }}" class="img-fluid lazy">
                            </a>
                            <a href="{{ route('product.details', $product->slug) }}" class="second_product_image">
                                <img data-src="{{ $firstGalleryImage }}"
                                    alt="{{ $product->name }}" class="img-fluid lazy">
                            </a>
                        </div>
                        <div class="product_details">
                            <h4>{{ Str::limit($product->name, 23) }}</h4>
                            <p>TK. {{ $product->selling_price ?? $product->price ?? 'N/A' }}
                                <span>TK. {{ $product->price ?? '' }}</span>
                            </p>
                            <div class="button d-flex justify-content-center">
                                <a href="{{ route('product.details', $product->slug) }}"
                                    class="open_quick_view"
                                    style="color: #fff; background: #BB9B82;">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="swiper-button-prev custom-nav">
                <iconify-icon icon="mdi:chevron-left"></iconify-icon>
            </div>
            <div class="swiper-button-next custom-nav">
                <iconify-icon icon="mdi:chevron-right"></iconify-icon>
            </div>
        </div>
    </div>
</section>
@endif
@endforeach
@endif
<!--Custom  Section Top -->

<!-- Video Section -->
@if (count($videos) > 0)
<section class="product-video">
    <div class="container">
        <div class="row">
            @foreach ($videos as $video )

            <div class="col-lg-6 col-12">
                <h6>{{ Str::limit($video->title, 65) }}</h6>
                @php
                if (!function_exists('getYoutubeEmbedUrl')) {
                function getYoutubeEmbedUrl($url) {
                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^\&\?\/]+)/', $url, $id);
                return isset($id[1]) ? 'https://www.youtube.com/embed/' . $id[1] : null;
                }
                }
                @endphp
                @php $embedUrl = getYoutubeEmbedUrl($video->video); @endphp
                @if($embedUrl)
                <iframe width="300" height="200"
                    data-src="{{ $embedUrl }}"
                    class="lazy"
                    title="YouTube video player"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    onerror="this.parentElement.innerHTML = '<span class=\'text-danger\'>Video embed failed</span>';">

                </iframe>
                @else
                <span class="text-danger">Invalid YouTube URL</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Lazy load script --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let lazyIframes = [].slice.call(document.querySelectorAll("iframe.lazy"));

        if ("IntersectionObserver" in window) {
            let iframeObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        let iframe = entry.target;
                        iframe.src = iframe.dataset.src;
                        iframe.classList.remove("lazy");
                        iframeObserver.unobserve(iframe);
                    }
                });
            });

            lazyIframes.forEach(function(iframe) {
                iframeObserver.observe(iframe);
            });
        } else {
            // Fallback: load all iframes immediately
            lazyIframes.forEach(function(iframe) {
                iframe.src = iframe.dataset.src;
                iframe.classList.remove("lazy");
            });
        }
    });
</script>
@endif

<!-- Featured Banner -->
<!-- <section class="featured-banner">
    <div class="container">
        <div class="">
            <img class="img-fluid lazy" data-src="{{ asset('frontend/assets/images/massege-bg.png')}}" alt="">
        </div>
    </div>
</section> -->
<!--All Products -->

@if (count($allProducts) > 0)
<section class="premiumShirts d-none">
    <div class="container">
        <div class="swiper premiumShirtsSwiper">
            <div class="swiper-wrapper">
                @foreach ($allProducts as $allProduct)
                @php
                $galleryImages = $allProduct->productImage ? json_decode($allProduct->productImage->gallery_image, true) : [];
                $firstGalleryImage = count($galleryImages) > 0 ? asset('storage/' . $galleryImages[0]) : asset('storage/' . $allProduct->productImage->featured_image);
                @endphp
                <div class="swiper-slide">
                    <div class="product mb-4">
                        <div class="product_image">
                            <a href="{{ route('product.details', $allProduct->slug) }}" class="primary_product_image">
                                <img loading="lazy" data-src="{{ $allProduct->productImage ? asset('storage/' . $allProduct->productImage->featured_image) : asset('images/default-product.png') }}"
                                    alt="pd-image" class="img-fluid lazy">
                            </a>

                            <a href="{{ route('product.details', $allProduct->slug) }}" class="second_product_image">
                                <img loading="lazy" data-src="{{ $firstGalleryImage}}" alt="pf-image" class="img-fluid lazy">
                            </a>
                        </div>
                        <div class="product_details">
                            <h4>{{Str::limit($allProduct->name, 23) }}</h4>
                            <p>TK. {{ $allProduct->selling_price }} <span>TK. {{ $allProduct->price }}</span></p>
                            <div class="button d-lg-flex justify-content-center">
                                <a href="{{ route('product.details', $allProduct->slug) }}" class="open_quick_view" style="color: #fff; background: #BB9B82;">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-button-prev custom-nav">
                <iconify-icon icon="mdi:chevron-left"></iconify-icon>
            </div>
            <div class="swiper-button-next custom-nav">
                <iconify-icon icon="mdi:chevron-right"></iconify-icon>
            </div>
        </div>
    </div>
</section>
@endif


<!-- message -->
@if (isset($messageData))
<section class="messageBg lazy-bg" data-bg="{{ asset('storage/'.$messageData->image) }}" style="padding: 50px 0;border-radius: 16px;
">

    <div class="container">
        <div class="d-flex justify-content-center align-items-center">
            <div class="message-content" style="padding: 20px 15px; background:rgba(210, 209, 209 , 0.95);">
                <div class="message-logo text-center">
                    <img style="width: 150px;
                        margin: 10px 0;"
                        data-src="{{ asset('storage/'.$messageData->logo) }}"
                        class="lazy"
                        alt="Logo">
                </div>
                <p style="font-size: 13px;">{!! $messageData->message !!}</p>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Custom Section Middle-->
@if (count($addSections) > 0)
@foreach ($addSections as $section)
@if ($section->position == 'middle')
<section class="premiumShirts">
    <div class="container">
        <div class="categoriesTitle text-center">
            <div class="title text-lg-center text-start">
                <h4>{{ $section->title }}</h4>
                <a class="text-end" href="{{ route('backend.section-products.index', $section->id) }}">View All</a>
                <div class="borders"></div>
            </div>
        </div>

        <div class="swiper premiumShirtsSwiper mt-4">
            <div class="swiper-wrapper">
                @foreach ($section->products as $product)
                @php
                $galleryImages = json_decode($product->productImage->gallery_image ?? '[]', true);
                $firstGalleryImage = count($galleryImages) > 0 ? asset('storage/' . $galleryImages[0]) : asset('storage/' . $product->productImage->featured_image);
                @endphp
                <div class="swiper-slide">
                    <div class="product mb-4">
                        <div class="product_image">
                            <a href="{{ route('product.details', $product->slug) }}" class="primary_product_image">
                                <img data-src="{{ asset('storage/' . ($product->productImage->featured_image ?? 'images/default-product.png')) }}"
                                    alt="{{ $product->name }}" class="img-fluid lazy">
                            </a>
                            <a href="{{ route('product.details', $product->slug) }}" class="second_product_image">
                                <img data-src="{{ $firstGalleryImage }}"
                                    alt="{{ $product->name }}" class="img-fluid lazy">
                            </a>
                        </div>
                        <div class="product_details">
                            <h4>{{ Str::limit($product->name, 23) }}</h4>
                            <p>TK. {{ $product->selling_price ?? $product->price ?? 'N/A' }}
                                <span>TK. {{ $product->price ?? '' }}</span>
                            </p>
                            <div class="button d-flex justify-content-center">
                                <a href="{{ route('product.details', $product->slug) }}"
                                    class="open_quick_view"
                                    style="color: #fff; background: #BB9B82;">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="swiper-button-prev custom-nav">
                <iconify-icon icon="mdi:chevron-left"></iconify-icon>
            </div>
            <div class="swiper-button-next custom-nav">
                <iconify-icon icon="mdi:chevron-right"></iconify-icon>
            </div>
        </div>
    </div>
</section>
@endif
@endforeach
@endif
<!--Custom  Section Middle -->


<!-- Custom Section With Image -->
@foreach ($sections as $section)
@if ($section->position == 'top')
<section class="luxury-panjabi">
    <div class="container">
        <div class="panjabi-box">
            <div class="row align-items-center">
                @if ($section->image_position == 'left')
                <div class="col-lg-4 col-12 order-1">
                    <a href="#">
                        <div class="luxury-panjabi-logo">
                            <img class="img-fluid d-lg-block d-none lazy"
                                data-src="{{ asset('storage/'.$section->banner1)}}" alt="">
                            <img class="img-fluid d-lg-none d-block lazy"
                                data-src="{{ asset('storage/'.$section->banner2)}}" alt="">
                        </div>
                    </a>
                </div>
                @endif

                <div class="col-lg-8 col-12 order-2 ">
                    <div class="swiper luxuryPanjabiSwiper">
                        <div class="swiper-wrapper">
                            @foreach($section->products as $product)
                            <div class="swiper-slide">
                                <div class="product mb-4">
                                    <div class="product_image">
                                        <a href="{{ route('product.details', $product->slug) }}" class="primary_product_image">
                                            <img data-src="{{ asset('storage/'.$product->firstImage->featured_image ?? 'frontend/assets/images/product/product1/product-1.png') }}"
                                                alt="{{ $product->name }}" class="img-fluid lazy">
                                        </a>
                                        <a href="{{ route('product.details', $product->slug) }}" class="second_product_image">
                                            <img data-src="{{ asset('storage/'.$product->firstImage->featured_image ?? 'frontend/assets/images/product/product1/product-2.png') }}"
                                                alt="{{ $product->name }}" class="img-fluid lazy">
                                        </a>
                                    </div>
                                    <div class="product_details">
                                        <h4>{{ Str::limit($product->name, 23) }}</h4>
                                        <p>TK. {{ $product->price ?? 'N/A' }} <span>TK. {{ $product->original_price ?? '' }}</span></p>
                                        <div class="button d-flex justify-content-center">
                                            <a href="{{ route('product.details', $product->slug) }}" class="open_quick_view" style="color: #fff; background: #BB9B82;">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="swiper-button-prev custom-nav">
                            <iconify-icon icon="mdi:chevron-left"></iconify-icon>
                        </div>
                        <div class="swiper-button-next custom-nav">
                            <iconify-icon icon="mdi:chevron-right"></iconify-icon>
                        </div>
                    </div>
                </div>

                @if ($section->image_position == 'right')
                <div class="col-lg-4 col-12 order-lg-2 order-1">
                    <a href="#">
                        <div class="luxury-panjabi-logo">
                            <img class="img-fluid d-lg-block d-none lazy" style="border-radius:0 5px 5px 0;"
                                data-src="{{ asset('storage/'.$section->banner1)}}" alt="banner">
                            <img class="img-fluid d-lg-none d-block lazy"
                                data-src="{{ asset('storage/'.$section->banner2)}}" alt="banner">
                        </div>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
@endforeach

<!-- Gallary Image -->
@if (isset($gallaryInages))
<section class="brand-image">
    <div class="container">
        <div class="brand-image-box">
            <div class="row align-items-center">
                @php
                $images = json_decode($gallaryInages->brand_image, true);
                @endphp
                <div class="col-lg-8 col-12">
                    @if(isset($images[0]))
                    <a href="#">
                        <img style="border-radius: 25px;" data-src="{{ asset('storage/' . $images[0]) }}" alt="banner" class="img-fluid lazy">
                    </a>
                    @endif
                </div>
                <div class="col-lg-4 col-12">
                    @if(isset($images[1]))
                    <a href="#">
                        <img style="border-radius: 15px; margin-bottom:17px;" data-src="{{ asset('storage/' . $images[1]) }}" alt="banner" class="img-fluid lazy">
                    </a>
                    @endif
                    @if(isset($images[2]))
                    <a href="#">
                        <img style="border-radius: 15px;" data-src="{{ asset('storage/' . $images[2]) }}" alt="banner" class="img-fluid lazy">
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Custom Section With Image Middle-->
@foreach ($sections as $section)
@if ($section->position == 'middle')
<section class="luxury-panjabi">
    <div class="container">
        <div class="panjabi-box">
            <div class="row align-items-center">
                @if ($section->image_position == 'left')
                <div class="col-lg-4 col-12  ">
                    <a href="#">
                        <div class="luxury-panjabi-logo">
                            <img class="img-fluid d-lg-block d-none lazy"
                                data-src="{{ asset('storage/'.$section->banner1)}}" alt="banner">
                            <img class="img-fluid d-lg-none d-block lazy"
                                data-src="{{ asset('storage/'.$section->banner2)}}" alt="banner">
                        </div>
                    </a>
                </div>
                @endif
                <div class="col-lg-8 col-12 order-2">
                    <div class="swiper luxuryPanjabiSwiper">
                        <div class="swiper-wrapper">
                            @foreach($section->products as $product)
                            <div class="swiper-slide">
                                <div class="product mb-4">
                                    <div class="product_image">
                                        <a href="{{ route('product.details', $product->slug) }}" class="primary_product_image">
                                            <img data-src="{{ asset('storage/'.$product->firstImage->featured_image ?? 'frontend/assets/images/product/product1/product-1.png') }}"
                                                alt="{{ $product->name }}" class="img-fluid lazy">
                                        </a>
                                        <a href="{{ route('product.details', $product->slug) }}" class="second_product_image">
                                            <img data-src="{{ asset('storage/'.$product->firstImage->featured_image ?? 'frontend/assets/images/product/product1/product-2.png') }}"
                                                alt="{{ $product->name }}" class="img-fluid lazy">
                                        </a>
                                    </div>
                                    <div class="product_details">
                                        <h4>{{ Str::limit($product->name, 23) }}</h4>
                                        <p>TK. {{ $product->price ?? 'N/A' }} <span>TK. {{ $product->original_price ?? '' }}</span></p>
                                        <div class="button d-flex justify-content-center">
                                            <a href="{{ route('product.details', $product->slug) }}" class="open_quick_view" style="color: #fff; background: #BB9B82;">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="swiper-button-prev custom-nav">
                            <iconify-icon icon="mdi:chevron-left"></iconify-icon>
                        </div>
                        <div class="swiper-button-next custom-nav">
                            <iconify-icon icon="mdi:chevron-right"></iconify-icon>
                        </div>
                    </div>
                </div>
                @if ($section->image_position == 'right')
                <div class="col-lg-4 col-12 order-lg-2 order-1">
                    <a href="#">
                        <div class="luxury-panjabi-logo">
                            <img class="img-fluid d-lg-block d-none lazy" style="border-radius:0 5px 5px 0;"
                                data-src="{{ asset('storage/'.$section->banner1)}}" alt="">
                            <img class="img-fluid d-lg-none d-block lazy"
                                data-src="{{ asset('storage/'.$section->banner2)}}" alt="">
                        </div>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>







</section>
@endif
@endforeach

<!-- Custom Section Bottom-->
@if (count($addSections) > 0)
@foreach ($addSections as $section)
@if ($section->position == 'bottom')
<section class="premiumShirts">
    <div class="container">
        <div class="categoriesTitle text-center">
            <div class="title text-lg-center text-start">
                <h4>{{ $section->title }}</h4>
                <a class="text-end" href="{{ route('backend.section-products.index', $section->id) }}">View All</a>
                <div class="borders"></div>
            </div>
        </div>

        <div class="swiper premiumShirtsSwiper mt-4">
            <div class="swiper-wrapper">
                @foreach ($section->products as $product)
                @php
                $galleryImages = json_decode($product->productImage->gallery_image ?? '[]', true);
                $firstGalleryImage = count($galleryImages) > 0 ? asset('storage/' . $galleryImages[0]) : asset('storage/' . $product->productImage->featured_image);
                @endphp
                <div class="swiper-slide">
                    <div class="product mb-4">
                        <div class="product_image">
                            <a href="{{ route('product.details', $product->slug) }}" class="primary_product_image">
                                <img data-src="{{ asset('storage/' . ($product->productImage->featured_image ?? 'images/default-product.png')) }}"
                                    alt="{{ $product->name }}" class="img-fluid lazy">
                            </a>
                            <a href="{{ route('product.details', $product->slug) }}" class="second_product_image">
                                <img data-src="{{ $firstGalleryImage }}"
                                    alt="{{ $product->name }}" class="img-fluid lazy">
                            </a>
                        </div>
                        <div class="product_details">
                            <h4>{{ Str::limit($product->name, 23) }}</h4>
                            <p>TK. {{ $product->selling_price ?? $product->price ?? 'N/A' }}
                                <span>TK. {{ $product->price ?? '' }}</span>
                            </p>
                            <div class="button d-flex justify-content-center">
                                <a href="{{ route('product.details', $product->slug) }}"
                                    class="open_quick_view"
                                    style="color: #fff; background: #BB9B82;">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="swiper-button-prev custom-nav">
                <iconify-icon icon="mdi:chevron-left"></iconify-icon>
            </div>
            <div class="swiper-button-next custom-nav">
                <iconify-icon icon="mdi:chevron-right"></iconify-icon>
            </div>
        </div>
    </div>
</section>
@endif
@endforeach
@endif
<!--Custom  Section  Bottom-->

<!-- Custom Section With Image Bottom-->
@foreach ($sections as $section)
@if ($section->position == 'bottom')
<section class="luxury-panjabi">
    <div class="container">
        <div class="panjabi-box">
            <div class="row align-items-center">
                @if ($section->image_position == 'left')
                <div class="col-lg-4 col-12  ">
                    <a href="#">
                        <div class="luxury-panjabi-logo">
                            <img class="img-fluid d-lg-block d-none lazy"
                                data-src="{{ asset('storage/'.$section->banner1)}}" alt="">
                            <img class="img-fluid d-lg-none d-block lazy"
                                data-src="{{ asset('storage/'.$section->banner2)}}" alt="">
                        </div>
                    </a>
                </div>
                @endif
                <div class="col-lg-8 col-12 order-2">
                    <div class="swiper luxuryPanjabiSwiper">
                        <div class="swiper-wrapper">
                            @foreach($section->products as $product)
                            <div class="swiper-slide">
                                <div class="product mb-4">
                                    <div class="product_image">
                                        <a href="{{ route('product.details', $product->slug) }}" class="primary_product_image">
                                            <img data-src="{{ asset('storage/'.$product->firstImage->featured_image ?? 'frontend/assets/images/product/product1/product-1.png') }}"
                                                alt="{{ $product->name }}" class="img-fluid lazy">
                                        </a>
                                        <a href="{{ route('product.details', $product->slug) }}" class="second_product_image">
                                            <img data-src="{{ asset('storage/'.$product->firstImage->featured_image ?? 'frontend/assets/images/product/product1/product-2.png') }}"
                                                alt="{{ $product->name }}" class="img-fluid lazy">
                                        </a>
                                    </div>
                                    <div class="product_details">
                                        <h4>{{ Str::limit($product->name, 23) }}</h4>
                                        <p>TK. {{ $product->price ?? 'N/A' }} <span>TK. {{ $product->original_price ?? '' }}</span></p>
                                        <div class="button d-flex justify-content-center">
                                            <a href="{{ route('product.details', $product->slug) }}" class="open_quick_view" style="color: #fff; background: #BB9B82;">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="swiper-button-prev custom-nav">
                            <iconify-icon icon="mdi:chevron-left"></iconify-icon>
                        </div>
                        <div class="swiper-button-next custom-nav">
                            <iconify-icon icon="mdi:chevron-right"></iconify-icon>
                        </div>
                    </div>
                </div>
                @if ($section->image_position == 'right')
                <div class="col-lg-4 col-12 order-lg-2 order-1">
                    <a href="#">
                        <div class="luxury-panjabi-logo">
                            <img class="img-fluid d-lg-block d-none lazy" style="border-radius:0 5px 5px 0;"
                                data-src="{{ asset('storage/'.$section->banner1)}}" alt="">
                            <img class="img-fluid d-lg-none d-block lazy"
                                data-src="{{ asset('storage/'.$section->banner2)}}" alt="">
                        </div>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
@endforeach

<!-- Customer Review -->
@if (count($reviews)>10)
<section class="review">
    <div class="container">
        <div class="review-title text-center">
            <h5>Customer Review</h5>
            <p>What our customer think about us</p>
        </div>
        <div class="review-box">
            <div class="swiper reviewSwiper mt-4">
                <div class="swiper-wrapper align-items-center">
                    @foreach ($reviews as $review )
                    <div class="swiper-slide">
                        <div class="review-Card">
                            <div class="review-img text-center">
                                <img class="img-fluid lazy" data-src="https://api.dicebear.com/9.x/initials/svg?seed={{ $review->user->name }}">
                            </div>
                            <div class="review-details text-center">
                                <ul class="d-flex justify-content-center">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <li>
                                        <iconify-icon
                                            icon="{{ $i <= $review->rating ? 'mdi:star' : 'material-symbols-light:star-rounded' }}"
                                            class="{{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}">
                                        </iconify-icon>
                                        </li>
                                        @endfor
                                </ul>
                                <h6>{{ $review->user->name }}</h6>
                                <p><span><img class="lazy" data-src="{{ asset('frontend/assets/images/right.png')}}" alt="qoute"></span>{{ $review->review_txt }}<span>
                                    <span
                                    class="lazy" data-src="{{ asset('frontend/assets/images/left.png')}}"
                                            alt="qoute"></span></p>

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-button-prev custom-nav">
                    <iconify-icon icon="mdi:chevron-left"></iconify-icon>
                </div>
                <div class="swiper-button-next custom-nav">
                    <iconify-icon icon="mdi:chevron-right"></iconify-icon>
                </div>
            </div>
        </div>
</section>
@endif

<!-- Join Our Newsletter To Get Offers -->
<section class="newsletter">
    <div class="container">
        <div class="newsletter-box">
            <div class="row align-items-center">
                <div class="newsletter-title col-lg-6 col-12">
                    <h5>Join Our Newsletter To Get Offers</h5>
                    <p>Subscribe to our newsletter and stay updated</p>
                </div>
                <div class="newsletter-input col-lg-6 col-12 text-lg-end text-center">
                    <form id="newsletter" class="d-flex align-items-center justify-content-center">
                        @csrf
                        <div class="input-box">
                            <input type="text" name="email" id="email" placeholder="Enter your email address" />
                        </div>
                        <div class="button-box">
                            <button type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script defer async>
    $(document).ready(function() {
        $('#newsletter').on('submit', function(e) {
            e.preventDefault();

            let email = $('#email').val();
            $.ajax({
                url: "{{ route('newsletter') }}",
                type: "POST",
                data: {
                    email: email,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        toast: true,
                        position: "top-end",
                        showConfirmButton: false,
                        timer: 2000,
                        text: response.message,
                    });
                    $('#newsletter')[0].reset();
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        Swal.fire({
                            icon: 'warning',
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            timer: 2000,
                            text: errors.email ? errors.email[0] : 'Validation error',
                        });
                        $('#newsletter')[0].reset();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            timer: 2000,
                            text: 'Something went wrong!',
                        });
                    }
                }
            });
        });
    });
</script>


@endpush

@endsection