@extends('layouts.commonlayout')
@section('title', $product->name)
@section('css')
    @if (isset($product) && isset($product->productImage->featured_image))
        <link rel="preload" as="image" href="{{ asset('storage/' . $product->productImage->featured_image) }}"
            fetchpriority="high">
    @endif

    <style>
        .fly-img {
            position: absolute;
            z-index: 9999;
            border-radius: 8px;
            pointer-events: none;
            transition: transform 0.8s ease-in-out;
        }

        .cart-bounce {
            animation: bounce 0.3s ease;
        }

        @keyframes bounce {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Arrow Buttons */
        .arrow-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.4);
            color: #fff;
            border: none;
            font-size: 24px;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            z-index: 10;
        }

        .left-arrow {
            left: 10px;
        }

        .right-arrow {
            right: 10px;
        }

        /* Slide left animation */
        .slide-out-left {
            animation: slideOutLeft 0.2s forwards;
        }

        .slide-in-right {
            animation: slideInRight 0.2s forwards;
        }

        /* Slide right animation */
        .slide-out-right {
            animation: slideOutRight 0.2s forwards;
        }

        .slide-in-left {
            animation: slideInLeft 0.2s forwards;
        }

        @keyframes slideOutLeft {
            0% {
                transform: translateX(0);
                opacity: 1;
            }

            100% {
                transform: translateX(-100%);
                opacity: 0;
            }
        }

        @keyframes slideInRight {
            0% {
                transform: translateX(100%);
                opacity: 0;
            }

            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            0% {
                transform: translateX(0);
                opacity: 1;
            }

            100% {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        @keyframes slideInLeft {
            0% {
                transform: translateX(-100%);
                opacity: 0;
            }

            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 991.99px) {
            .row>* {
                padding-right: 0 !important;
                padding-left: 0 !important;
            }
            
            .modal_action_btns a {
                padding: 10px 100px;
            }

        }

        .call-us {
            list-style: none;
        }

        .call-us img {
            width: 200px;
            margin: 10px 0;
        }

        .fd-wa .wa {
            margin: 10px 15px;
        }

        .fd-wa li a {
            color: #818181;
        }

        .fd-wa li a iconify-icon {
            font-size: 30px;
        }

        .contact {
            margin-left: -50px;
        }

        @media(max-width: 991.99px) {
            .contact {
                margin-left: 12px !important;
            }
        }

        .contact {
            margin-left: -50px;
        }

        .description-text *,
        .description-text li,
        .description-text ul {
            list-style-type: disc !important;
        }

        @media (min-width: 992px) {
            .thumbnail-container {
                display: flex;
                gap: 10px;
                max-height: 500px;
                overflow-y: hidden;
                /* Allow scroll */
                align-items: center;
                margin-top: 20px;
                width: 140px;
                scroll-behavior: smooth;
                position: relative;
            }

            .thumb-img {
                width: 100px;
                height: auto;
                /*border: 1px solid #ddd;*/
                margin-bottom: 10px;
                cursor: pointer;
            }

            .thumb-scroll-arrow {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                z-index: 9;
                background: rgba(0, 0, 0, 0.3);
                color: white;
                padding: 0px 43px;
                font-size: 18px;
                border-radius: 4px;
                cursor: pointer;
                border: none;
            }

            .thumb-scroll-up {
                top: 20px;
                left: 77px;
            }

            .thumb-scroll-down {
                bottom: 5px;
                left: 77px;
            }
        }
        .image-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        padding-top: 60px;
        left: 0; top: 0;
        width: 100%; height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.9);
    }

    .image-modal .close {
        position: absolute;
        top: 20px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }

    .modal-content {
        margin: auto;
        display: block;
        max-width: 100%;
        height: auto;
    }

    /* Zoom on mobile with pinch */
    .modal-content {
        touch-action: pinch-zoom;
    }
    </style>

@endsection
@section('content')
    <section id="product_details">
        <div class="container py-5 pb-0">
            <div class="bread-cumb detail_bread-cumb">
                <a href="{{ route('index') }}">Home </a><span>/ <a href="{{ route('shop') }}">Shop</a> /
                    <a href="#"><span class="breadcumb_slug">{{ $product->name }}</span></a></span>
            </div>
            <div class="product_details_page">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="row">
                            <style>
                                @media (max-width: 991.99px) {
                                    .ml-responsive {
                                        margin-left: 20%;
                                    }
                                }
                            </style>
                            <!-- Thumbnail Images -->
                            @php
                                $images = [];
                                $decoded = json_decode($product->gallery_image, true);
                                $images = json_decode($decoded[0]['gallery_image'], true);

                            @endphp

                            <div
                                class="col-lg-4 col-12 d-none d-lg-flex justify-content-center order-1 order-lg-0 position-relative {{ count($images) == 0 ? 'd-none d-lg-flex' : '' }}">
                                @if (count($images) > 3)
                                <button class="thumb-scroll-arrow thumb-scroll-up d-none d-lg-block"
                                onclick="scrollThumbnails(-1)">&#9650;</button>
                                @endif
                                <div class="thumbnail-container row row-lg-none">

                                    <img class="thumb-img {{ count($images) > 3 ? 'ml-responsive' : '' }}"
                                        src="{{ asset('storage/' . $product->productImage->featured_image) }}"
                                        alt="{{ $product->name }}">

                                    @if ($product->gallery_image && $product->gallery_image->isNotEmpty())
                                        @foreach ($product->gallery_image as $image)
                                            @php $images = json_decode($image->gallery_image); @endphp
                                            @if (!empty($images))
                                                @foreach ($images as $img)
                                                    <img class="thumb-img lazy" data-src="{{ asset('storage/' . $img) }}"
                                                        alt="{{ $product->name }}">
                                                @endforeach
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                                @if (count($images) > 3)
                                    <button class="thumb-scroll-arrow thumb-scroll-down d-none d-lg-block"
                                        onclick="scrollThumbnails(1)">&#9660;</button>
                                @endif    

                            </div>


                            <!-- Image Modal for Mobile -->
                            <div id="mobileImageModal" class="image-modal d-lg-none">
                                <span class="close" onclick="closeImageModal()">&times;</span>
                                <img class="modal-content" id="modalImage">
                            </div>
                            <!-- Main Image + Zoom with Arrows (Only Mobile) -->
                            <div class="col-lg-8 col-12 order-0 order-lg-1">
                                <div class="main-image-wrapper position-relative text-center">
                                    <!-- Left Arrow (only on mobile) -->
                                    <button class="arrow-btn left-arrow d-lg-none {{ count($images) == 0 ? 'd-none' : '' }}"
                                        onclick="changeImage(-1)">
                                        &#10094;
                                    </button>

                                    <!-- Main Image -->
                                    <img id="main-image" onclick="openImageModal(this.src)" class="product-img fade-image lazy"
                                    data-src="{{ asset('storage/' . $product->productImage->featured_image) }}"
                                    alt="{{ $product->name }}">

                                    <!-- Right Arrow (only on mobile) -->
                                    <button
                                        class="arrow-btn right-arrow d-lg-none {{ count($images) == 0 ? 'd-none' : '' }}"
                                        onclick="changeImage(1)">
                                        &#10095;
                                    </button>

                                    <div id="zoom-lens" class="zoom-lens"></div>
                                    <div id="zoom-result" class="zoom-result"></div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="col-lg-5">
                        <div class="product_details_modal">
                            <h4>{{ $product->name }}</h4>
                            <p>
                                TK. <strong id="sellingPrice">{{ $product->selling_price }}</strong>
                                <span>TK. <span id="originalPrice">{{ $product->price }}</span></span>
                            </p>
                            
                            @if(count($reviews) > 5)
                            <div class="modal_product_review">
                                <div class="d-flex align-items-center">
                                    <p class="mb-0">{{ $averageRating }}</p>
                                    <span class="iconify-icon mb-1">
                                        <iconify-icon icon="typcn:star"></iconify-icon>
                                    </span>
                                    <p class="mb-0">| {{ $totalReviews }} {{ Str::plural('Review', $totalReviews) }}</p>
                                </div>
                            </div>
                            @endif

                        </div>

                        <div class="modal_details_line"></div>

                        <div class="modal_product_color">
                            @if($colors->isNotEmpty())
                                <div class="color_name d-flex">
                                    <h5>COLOR:</h5>
                                    <span class="color-name"></span>
                                </div>
                                <div class="color_image d-flex" style="flex-wrap: wrap;">
                                    @php
                                        $uniqueColors = $product->productVariants
                                            ->unique('color_id')
                                            ->filter(function ($variant) {
                                                return $variant->color && $variant->color_image;
                                            });
                                    @endphp

                                    @foreach($uniqueColors as $variant)
                                        <img class="thumb-img me-2 color-option lazy"
                                            data-src="{{ asset('storage/' . $variant->color_image) }}" alt="{{ $variant->color->name }}"
                                            data-color-id="{{ $variant->color->id }}" data-color-name="{{ $variant->color->name }}">
                                    @endforeach

                                </div>
                            @endif

                        </div>


                        @php
                            $firstSizeId = $sizes->first()->id ?? null;
                            $availableStock = \App\Models\ProductVariant::where('product_id', $product->id)
                                ->where('size_id', $firstSizeId)
                                ->sum('stock');
                        @endphp

                        <div class="modal_product_size">
                            <div class="modal_size_name d-flex">
                                <h5>Size:</h5>
                                <div class="size d-flex">
                                    @foreach($sizes as $size)
                                        <div class="size_btn {{ $loop->first ? 'active' : '' }}" data-size-id="{{ $size->id }}">
                                            <a href="#">{{ $size->name }}</a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="available">
                                <!-- <p><span id="availableStock">Loading...</span> Available</p> -->
                            </div>

                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                        </div>



                        <div class="modal_details_line"></div>
                        <div class="modal_action_btns d-flex">
                            <div class="modal_product_quantity">
                                <button class="qty-btn minus">-</button>
                                <input type="number" class="qty-input" value="1" min="1" max="{{ $product->stock }}"
                                    readonly>
                                <button class="qty-btn plus">+</button>
                            </div>

                            <div class="modal_product_add_to_cart">
                                <a href="#" class="add-to-cart-btn" data-product-id="{{ $product->id }}">Add To Cart</a>
                            </div>


                            <form id="buyNowForm" action="{{ route('checkout.page') }}" method="POST" style="display:none;">
                                @csrf
                                <input type="hidden" name="product_id" id="buy_product_id">
                                <input type="hidden" name="color_id" id="buy_color_id">
                                <input type="hidden" name="size_id" id="buy_size_id">
                                <input type="hidden" name="quantity" id="buy_quantity">
                            </form>

                            <div class="modal_product_buy">
                                <a href="#" data-product-id="{{ $product->id }}" id="buy_now_btn">Buy Now</a>
                            </div>



                        </div>
                        <div class="modal_whishlist">
                            <button class="add-to-wishlist-btn" data-product-id="{{ $product->id }}" style="    border: 0;
                                                            background: transparent;">
                                <div class="d-flex">
                                    <span class="iconify-icon">
                                        <iconify-icon
                                            icon="material-symbols-light:bookmark-heart-outline-rounded"></iconify-icon>
                                    </span>
                                    <span class="mt-1 fs-5">Add to wishlist</span>
                                </div>
                            </button>
                        </div>
                        <div class="contact">
                        <li class=" call-us">
                            <a href="tel:+8801601-929113">
                                <img data-src="{{ asset('frontend/assets/images/call-us.png') }}" class="lazy" alt="call">
                            </a>
                        </li>
                        <ul class="d-flex align-items-center fd-wa">
                            <li class="fd">
                                <a target="_blank" href="https://www.facebook.com/messages/t/461991297005090"><iconify-icon icon="ic:round-facebook"></iconify-icon></a>
                            </li>
                            <li class="wa">
                                <a target="_blank" href="https://wa.link/dusjux"><iconify-icon icon="ic:round-whatsapp"></iconify-icon></a>
                            </li>
                        </ul>
                    </div>
                        <!-- <div class="modal_product_full_details">
                                                      <div class="text-end">
                                                          <div class="btn">
                                                              <a href="">View Full Product Details >></a>
                                                          </div>
                                                      </div>
                                                  </div> -->

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="product_desc">
        <div class="container mb-2">
            <div class="tab-header d-flex">
                <a href="#" class="tab-link active" data-tab="description">DESCRIPTION</a>
                <a href="#" class="tab-link" data-tab="delivery">DELIVERY OPTIONS</a>
            </div>

            <div class="tab-content">
                <div id="description" class="tab-pane active">
                    <div class="description-text ms-2">
                        {!! $product->description !!}
                    </div>
                </div>


                <div id="delivery" class="tab-pane d-none">
                    <div class="p-3 bg-light rounded">
                        <!-- <h5>Delivery Information</h5> -->
                        <p>সারাদেশে আমাদের ক্যাশঅন ডেলিভারী করা হয়।কোনো অগ্রিম ছাড়া প্রোডাক্ট হাতে পেয়ে প্রোডাক্টের মূল্য পরিশোধ করবেন।
হোম ডেলিভারি সময়
ঢাকার মধ্যে ১-৩ দিন
ঢাকার বাইরে ২-৪ দিন
বিশেষ কারনে ডেলিভারি লেইট হতে পারে।
ডেলিভারী ম্যান এর সামনে প্রোডাক্ট চেক করে নিবেন।প্রোডক্টের কোনো ত্রুটি বা ড্যামেজ থাকলে অবশ্যই আমরা তা চেঞ্জ করে দিবো।প্রোডাক্ট রিটার্ন করলে অবশ্যই ডেলিভারি চার্জ প্রদান করতে হবে।
<br> <br>
<a href="{{ url('/shipping-information') }}" class="btn btn-outline-primary">Read more about our return & exchange policy</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="review">
        <div class="container">
            <div class="review-section">

                <div class="review-header d-flex justify-content-between align-items-center flex-wrap">
                    <h2 class="review-title">Customer Review of <strong>{{ $product->name }}</strong></h2>
                    @guest
                        <button class="write-review-btn btn btn-primary mt-3 mt-md-0 guest-review-btn" type="button">Write
                            Review</button>
                    @endguest

                    @auth
                        <button class="write-review-btn btn btn-primary mt-3 mt-md-0" data-bs-toggle="modal"
                            data-bs-target="#reviewModal">Write Review</button>
                    @endauth



                </div>

    @if(count($reviews) > 0)
                <div class="rating-summary d-flex flex-wrap mt-4">
                    <div class="rating-left">
                        <div class="rating-number">{{ $averageRating }}<small>/5</small></div>

                        <div class="stars mb-2">
                            @for ($i = 1; $i <= 5; $i++)
                                @if($averageRating >= $i)
                                    <span class="iconify-icon"><iconify-icon icon="typcn:star"></iconify-icon></span>
                                @elseif($averageRating >= $i - 0.5)
                                    <span class="iconify-icon"><iconify-icon icon="typcn:star-half-outline"></iconify-icon></span>
                                @else
                                    <span class="iconify-icon"><iconify-icon icon="typcn:star-outline"></iconify-icon></span>
                                @endif
                            @endfor
                        </div>

                        <small>({{ $averageRating }})</small>
                        <div class="verified mt-2">Verified Purchase</div>
                    </div>

                    <div class="rating-right flex-grow-1 mt-4 mt-md-0 ps-md-5">
                        @foreach ([5, 4, 3, 2, 1] as $star)
                            @php
                                $count = $ratingCounts[$star];
                                $percent = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                            @endphp
                            <div class="progress-group">
                                <span>{{ $star }}</span>
                                <div class="progress">
                                    <div class="progress-bar" style="width: {{ $percent }}%"></div>
                                </div>
                                <span>{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>


                <div class="product-reviews mt-5">
                    <h5 class="mb-4">Product Reviews</h5>

                    <div id="reviews-list">
                        @forelse($reviews as $review)
                            <div class="review-item">
                                <div class="review-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="iconify-icon">
                                            <iconify-icon
                                                icon="typcn:{{ $i <= $review->rating ? 'star' : 'star-outline' }}"></iconify-icon>
                                        </span>
                                    @endfor
                                    <span class="rating-number">({{ number_format($review->rating, 1) }})</span>
                                </div>
                                <h6>by {{ $review->user->name ?? 'Unknown' }}</h6>
                                <p>{{ $review->review_txt }}</p>
                            </div>
                        @empty
                            <p>No reviews yet.</p>
                        @endforelse
                    </div>


                    <nav aria-label="Review pagination" class="pagination-nav mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item prev-page"><a class="page-link" href="#">‹</a></li>
                            <li class="page-item next-page"><a class="page-link" href="#">›</a></li>
                        </ul>
                    </nav>
                </div>

            </div>
        </div>

    @endif
        <!-- Review Modal -->
        <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-3">
                    <div class="modal-header">
                        <div class="d-flex align-items-center">
                            <img data-src="{{ asset('storage/' . $product->productImage->featured_image) }}"
                                alt="{{ $product->name }}" class="me-2 lazy" width="50">
                            <div>
                                <h6 class="mb-0">Share Your Feedback</h6>
                                <small>
                                    {{ $product->name }}</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="reviewForm" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <label>Name<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required>

                            <label>Phone Number<span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" name="phone" required>

                            <label>Select Your Product Rating<span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center">
                                <span class="me-2">Bad</span>
                                <div class="rating-stars mx-2" id="ratingStars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="star" data-value="{{ $i }}">
                                            <iconify-icon icon="typcn:star-outline"></iconify-icon>
                                        </span>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" required>
                                <span class="ms-2">Good</span>
                            </div>

                            <!-- <label>Add Product Images</label>
                                                                                                                                            <input type="file" class="form-control" name="images[]" multiple> -->

                            <label>Share Your Thoughts</label>
                            <textarea class="form-control" name="review_txt" rows="3" placeholder="Write your review..."
                                required></textarea>

                            <button type="submit" class="submit-btn btn btn-primary mt-3">Submit</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

@if(count($relatedProducts) > 0)
    <section id="related_products">
        <div class="container">
            <div class="title text-lg-center mb-5">
                <h4>Related Products</h4>
                <div class="borders"></div>
            </div>
            <div class="swiper relatedProductsSwiper">
                <div class="swiper-wrapper">
                    @foreach ($relatedProducts as $related)
                        @php
                            $galleryImages = $related->productImage ? json_decode($related->productImage->gallery_image, true) : [];
                            $firstGalleryImage = count($galleryImages) > 0 ? asset('storage/' . $galleryImages[0]) : asset('storage/' . $related->productImage->featured_image);
                        @endphp
                        <div class="swiper-slide">
                            <div class="product mb-4">
                                <div class="product_image">
                                    <a href="{{ route('product.details', $related->slug) }}" class="primary_product_image">
                                        <img data-src="{{ asset('storage/' . $related->productImage->featured_image) }}"
                                            alt="{{ $related->name }}" class="img-fluid lazy">
                                    </a>
                                    {{-- If you have second image or gallery --}}
                                    <a href="{{ route('product.details', $related->slug) }}" class="second_product_image">
                                        <img data-src="{{  $firstGalleryImage }}" alt="{{ $related->name }}" class="img-fluid lazy">
                                    </a>
                                </div>
                                <div class="product_details">
                                    <h4>{{ Str::limit($related->name, 22) }}</h4>
                                    <p>
                                        TK. {{ number_format($related->selling_price) }}
                                        @if($related->price > $related->selling_price)
                                            <span>TK. {{ number_format($related->price) }}</span>
                                        @endif
                                    </p>
                                    <div class="button d-flex justify-content-center">
                                        <a href="{{ route('product.details', $related->slug) }}" class="open_quick_view">View
                                            Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Navigation Buttons -->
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


    <!-- Product id -->

    <input type="hidden" id="product_id" value="{{ $product->id }}">
    <input type="hidden" id="qty_input" value="1" min="1">
@if($youMayAlsoLikeProducts)
    <section id="related_products">
        <div class="container">
            <div class="title text-lg-center mb-5">
                <h4>You May Also Like</h4>
                <div class="borders"></div>
            </div>
            <div class="swiper relatedProductsSwiper">
                <div class="swiper-wrapper">
                    @foreach ($youMayAlsoLikeProducts as $items)
                        @php
                            $galleryImages = $items->productImage ? json_decode($items->productImage->gallery_image, true) : [];
                            $firstGalleryImage = count($galleryImages) > 0 ? asset('storage/' . $galleryImages[0]) : asset('storage/' . $items->productImage->featured_image);
                        @endphp
                        <div class="swiper-slide">
                            <div class="product mb-4">
                                <div class="product_image">
                                    <a href="{{ route('product.details', $items->slug) }}" class="primary_product_image">
                                        <img data-src="{{ asset('storage/' . $items->productImage->featured_image) }}"
                                            alt="{{ $items->name }}" class="img-fluid lazy">
                                    </a>
                                    <a href="{{ route('product.details', $items->slug) }}" class="second_product_image">
                                        <img data-src="{{  $firstGalleryImage }}" alt="{{ $items->name }}" class="img-fluid lazy">
                                    </a>
                                </div>
                                <div class="product_details">
                                    <h4>{{ \Illuminate\Support\Str::limit($items->name, 22) }}</h4>
                                    <p>TK. {{ $items->selling_price }}
                                        @if ($items->price > $items->selling_price)
                                            <span>TK. {{ $items->price }}</span>
                                        @endif
                                    </p>
                                    <div class="button d-flex justify-content-center">
                                        @if ($items->id !== $currentProduct->id)
                                            <a href="{{ route('product.details', $product->slug) }}" class="open_quick_view">View
                                                Details</a>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Navigation Buttons -->
                <div class="swiper-button-prev custom-nav">
                    <iconify-icon icon="mdi:chevron-left"></iconify-icon>
                </div>
                <div class="swiper-button-next custom-nav">
                    <iconify-icon icon="mdi:chevron-right"></iconify-icon>
                </div>
            </div>
        </div>
    </section>
    </div>
    @endif
@endsection
@push('scripts')
<script>
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({
    event: 'view_item',
    ecommerce: {
      currency: 'BDT',
      value: {{ $product->selling_price }},
      items: [{
        item_id: '{{ $product->id }}',
        item_name: '{{ $product->name }}',
        item_category: '{{ $product->category->name ?? "Uncategorized" }}',
        price: {{ $product->selling_price }},
      }]
    }
  });
</script>



    <script async defer>
        $(document).ready(function () {
            let selectedColorId = null;
            let selectedColorName = null;
            let selectedSizeId = $('.size_btn.active').data('size-id');
            const productId = $('input[name="product_id"]').val();

            $('.color-option').on('click', function () {
                $('.color-option').removeClass('selected');
                $(this).addClass('selected');
                selectedColorId = $(this).data('color-id');
                selectedColorName = $(this).data('color-name');
                $('.color-name').text(selectedColorName);
                updateVariant();
            });

            $('.size_btn').on('click', function (e) {
                e.preventDefault();
                $('.size_btn').removeClass('active');
                $(this).addClass('active');
                selectedSizeId = $(this).data('size-id');
                $('.color-name').text(selectedColorName);
                updateVariant();
            });

            function updateVariant() {
                if (!selectedColorId || !selectedSizeId || !selectedColorName) {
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
                        size_id: selectedSizeId,
                        color_name: selectedColorName,
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#availableStock').text(response.data.stock + ' pcs');
                            $('#sellingPrice').text(response.data.selling_price);
                            $('#originalPrice').text(response.data.price);
                            $('.color-name').text(response.data.color_name);
                        } else {
                            $('#availableStock').text('Out of stock');
                            $('#sellingPrice').text('--');
                            $('#originalPrice').text('--');
                            $('.color-name').text('N/A');
                        }
                    },

                    error: function () {
                        $('#availableStock').text('Error fetching data');
                    }
                });
            }
            $('.color-option').first().click();


            $('.add-to-cart-btn').on('click', function (e) {
window.dataLayer = window.dataLayer || [];
window.dataLayer.push({
  event: 'add_to_cart',
  ecommerce: {
    currency: 'BDT',
    value: {{ $product->selling_price }},
    items: [{
      item_id: '{{ $product->id }}',
      item_name: '{{ $product->name }}',
      item_category: '{{ $product->category->name ?? "Uncategorized" }}',
      price: {{ $product->selling_price }},
      quantity: 1
    }]
  }
});

                e.preventDefault();

                if (!selectedColorId || !selectedSizeId) {
                    Swal.fire({
                        icon: 'warning',
                        toast: true,
                        position: "top-end",
                        showConfirmButton: false,
                        timer: 2000,
                        text: 'Please select color and size first.'
                    });
                    return;
                }

                const button = $(this);
                const productId = button.data('product-id');
                const quantity = button.closest('.modal_action_btns').find('.qty-input').val() || 1;

                const productImg = $('#main-image');

                // Detect cart icon based on screen size
                let cartBox = $('#cartBox');
                if (window.innerWidth <= 768) {
                    cartBox = $('.mobile-footer.cart-icon'); // Mobile cart footer
                }

                if (productImg.length && cartBox.length) {
                    const imgOffset = productImg.offset();
                    const cartOffset = cartBox.offset();

                    const flyImg = productImg.clone()
                        .addClass('fly-img')
                        .css({
                            top: imgOffset.top,
                            left: imgOffset.left,
                            width: productImg.width(),
                            height: productImg.height(),
                            position: 'absolute',
                            zIndex: 9999,
                            opacity: 1
                        })
                        .appendTo('body');

                    flyImg.animate({
                        top: cartOffset.top + 10,
                        left: cartOffset.left + 10,
                        width: 30,
                        height: 30,
                        opacity: 0.1
                    }, 800, 'swing', function () {
                        $(this).remove();
                        cartBox.addClass('cart-bounce');
                        setTimeout(() => cartBox.removeClass('cart-bounce'), 300);
                    });
                }

                // AJAX call
                $.ajax({
                    url: '{{ route("cart.add") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: productId,
                        color_id: selectedColorId,
                        size_id: selectedSizeId,
                        quantity: quantity,
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                toast: true,
                                position: "top-end",
                                showConfirmButton: false,
                                timer: 2000,
                                timerProgressBar: true,
                                text: 'Product Added To Cart',
                            });
                            renderCartSlider();
                        } else {
                            Swal.fire({
                                icon: 'warning',
                                toast: true,
                                position: "top-end",
                                showConfirmButton: false,
                                timer: 2000,
                                text: response.message || 'Failed to add to cart'
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'warning',
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            timer: 2000,
                            text: 'Error adding product to cart'
                        });
                    }
                });
            });

            // রেটিং স্টার সিলেকশন
            $('.star').on('click', function () {
                selectedRating = $(this).data('value');
                $('#ratingInput').val(selectedRating);

                $('.star iconify-icon').attr('icon', 'typcn:star-outline');
                $('.star').each(function () {
                    if ($(this).data('value') <= selectedRating) {
                        $(this).find('iconify-icon').attr('icon', 'typcn:star');
                    }
                });
            });

            // গেস্ট রিভিউ বাটন alert
            const guestBtns = document.querySelectorAll('.guest-review-btn');
            guestBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    alert('Please login to write a review.');
                });
            });

            // রিভিউ সাবমিট
            $('#reviewForm').on('submit', function (e) {
                e.preventDefault();
                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('reviews.store') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (res) {
                        $('#reviewModal').modal('hide');
                        $('#reviewForm')[0].reset();
                        $('.star iconify-icon').attr('icon', 'typcn:star-outline');

                        $('#reviews-list').load(location.href + ' #reviews-list > *');
                        $('.rating-summary').load(location.href + ' .rating-summary > *');
                        $('.modal_product_review').load(location.href + ' .modal_product_review > *');

                        Swal.fire({
                            icon: 'success',
                            toast: true,
                            position: "top-end",
                            text: 'Your review has been successfully submitted.',
                            confirmButtonColor: '#3085d6',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'warning',
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            text: 'Something went wrong while submitting your review!',
                            confirmButtonColor: '#d33',
                            timer: 2000,
                        });
                    }
                });
            });


$('#buy_now_btn').on('click', function(e) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      event: "begin_checkout",
      ecommerce: {
        currency: "BDT",
        value: {{ $product->selling_price ?? $product->price }},
        items: [
          {
            item_id: "{{ $product->id }}",
            item_name: "{{ $product->name }}",
            item_category: "{{ $product->category->name ?? 'Uncategorized' }}",
            price: {{ $product->selling_price ?? $product->price }},
            quantity: 1
          }
        ]
      }
    });
// এখানেই function বন্ধ করা উচিত, কিন্তু নেই!


            e.preventDefault();

            const qtyInput = $('.modal_product_quantity .qty-input');
            const qty = parseInt(qtyInput.val()) || 1;

            // Validate selected color and size
            if (!selectedColorId || !selectedSizeId) {
                Swal.fire({
                    icon: 'warning',
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    text: 'Please select color and size first.'
                });
                return;
            }

            // Validate productId from a data attribute fallback
            const productId = $('#buy_now_btn').data('product-id') || window.productId;
            if (!productId) {
                alert("Product ID missing!");
                return;
            }

            // Set form values
            $('#buy_product_id').val(productId);
            $('#buy_color_id').val(selectedColorId);
            $('#buy_size_id').val(selectedSizeId);
            $('#buy_quantity').val(qty);

            // Submit the hidden form (action = /checkout, method=POST)
            $('#buyNowForm').submit();
        });


        });
    </script>
    <script async defer>
        $('#description .description-text img').addClass('img-fluid');
        const images = [
            "{{ asset('storage/' . $product->productImage->featured_image) }}",
            @foreach ($images as $img)
                "{{ asset('storage/' . $img) }}",
            @endforeach
                        ];


        let currentIndex = 0;
        const mainImage = document.getElementById('main-image');

        function changeImage(direction) {
            if (mainImage.classList.contains('animating')) return; // animation cholte thakle ar click bondho

            let newIndex = currentIndex + direction;
            if (newIndex < 0) newIndex = images.length - 1;
            if (newIndex >= images.length) newIndex = 0;

            // Add slide out animation
            if (direction === 1) {
                mainImage.classList.add('slide-out-left', 'animating');
            } else {
                mainImage.classList.add('slide-out-right', 'animating');
            }

            mainImage.addEventListener('animationend', function handler() {
                // Remove old image animation classes
                mainImage.classList.remove('slide-out-left', 'slide-out-right');

                // Change src
                mainImage.src = images[newIndex];

                // Add slide in animation
                if (direction === 1) {
                    mainImage.classList.add('slide-in-right');
                } else {
                    mainImage.classList.add('slide-in-left');
                }

                // After slide in animation end, cleanup
                mainImage.addEventListener('animationend', function handler2() {
                    mainImage.classList.remove('slide-in-right', 'slide-in-left', 'animating');
                    mainImage.removeEventListener('animationend', handler2);
                });

                // Remove listener to avoid multiple triggers
                mainImage.removeEventListener('animationend', handler);

                // Update index
                currentIndex = newIndex;
            });
        }
        function scrollThumbnails(direction) {
            const container = document.querySelector('.thumbnail-container');
            const scrollAmount = 100;
            container.scrollBy({
                top: direction * scrollAmount,
                behavior: 'smooth'
            });
        }
        
        var premiumShirtsSwiper = new Swiper(".relatedProductsSwiper", {
    loop: true,
    autoplay: {
        delay: 2700,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    breakpoints: {
        320: { slidesPerView: 2, spaceBetween: 10 },
        480: { slidesPerView: 2, spaceBetween: 15 },
        640: { slidesPerView: 3, spaceBetween: 20 },
        1024: { slidesPerView: 3, spaceBetween: 30 },
        1280: { slidesPerView: 4, spaceBetween: 30 },
    },
});

    </script>
    <script>
    function openImageModal(src) {
        // Only run on mobile
        if (window.innerWidth < 992) {
            var modal = document.getElementById("mobileImageModal");
            var modalImg = document.getElementById("modalImage");
            modal.style.display = "block";
            modalImg.src = src;
        }
    }

    function closeImageModal() {
        document.getElementById("mobileImageModal").style.display = "none";
    }

    // Disable zoom functionality on mobile
    document.addEventListener("DOMContentLoaded", function () {
        if (window.innerWidth < 992) {
            document.getElementById("zoom-lens")?.remove();
            document.getElementById("zoom-result")?.remove();
            let zoomable = document.querySelectorAll(".zoomable");
            zoomable.forEach(el => el.classList.remove("zoomable"));
        }
    });
</script>






@endpush