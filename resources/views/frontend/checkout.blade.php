@extends('layouts.commonlayout')
@section('title', 'Checkout')
@section('css')
    <style>
        .custom-quantity-box {
            display: flex;
            align-items: center;
            border: 1px solid #dee2e6;
            border-radius: 50px;
            overflow: hidden;
            width: fit-content;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .custom-quantity-box:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        }

        .custom-quantity-box .btn-qty {
            background-color: #f8f9fa;
            border: none;
            color: #333;
            font-size: 13px;
            padding: 6px 14px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .custom-quantity-box .btn-qty:focus {
            outline: none;
            background-color: #e2e6ea;
        }

        .custom-quantity-box .qty-input {
            width: 30px;
            text-align: center;
            border: none;
            outline: none;
            font-weight: bold;
            background: transparent;
            pointer-events: none;
        }

        #order-loading {
            display: none;
            /* Hide by default */
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }



        .loader {
            width: fit-content;
            height: fit-content;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .truckWrapper {
            width: 200px;
            height: 100px;
            display: flex;
            flex-direction: column;
            position: relative;
            align-items: center;
            justify-content: flex-end;
            overflow-x: hidden;
        }

        .truckBody {
            width: 130px;
            height: fit-content;
            margin-bottom: 6px;
            animation: motion 1s linear infinite;
        }

        @keyframes motion {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(3px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .truckTires {
            width: 130px;
            height: fit-content;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0px 10px 0px 15px;
            position: absolute;
            bottom: 0;
        }

        .truckTires svg {
            width: 24px;
        }

        .road {
            width: 100%;
            height: 1.5px;
            background-color: #282828;
            position: relative;
            bottom: 0;
            align-self: flex-end;
            border-radius: 3px;
        }

        .road::before {
            content: "";
            position: absolute;
            width: 20px;
            height: 100%;
            background-color: #282828;
            right: -50%;
            border-radius: 3px;
            animation: roadAnimation 1.4s linear infinite;
            border-left: 10px solid white;
        }

        .road::after {
            content: "";
            position: absolute;
            width: 10px;
            height: 100%;
            background-color: #282828;
            right: -65%;
            border-radius: 3px;
            animation: roadAnimation 1.4s linear infinite;
            border-left: 4px solid white;
        }

        .lampPost {
            position: absolute;
            bottom: 0;
            right: -90%;
            height: 90px;
            animation: roadAnimation 1.4s linear infinite;
        }

        @keyframes roadAnimation {
            0% {
                transform: translateX(0px);
            }

            100% {
                transform: translateX(-350px);
            }
        }
    </style>
@endsection

@section('content')
    <section id="checkout-section" style="font-family: var(--third);">
        <div class="container">
            <div class="row">
                <!-- Left Billing Section -->
                <div class="col-md-6 mb-2">
                    <div class="checkout-box">
                        <div class="coupon-section mt-4">
                            <p>
                                Have a Coupon Code?
                                <a href="#" id="toggle-coupon" style="text-decoration: underline;">Click here to enter your
                                    code</a>
                            </p>
                            <div id="coupon-box" style="display: none;">
                                <input type="text" id="coupon-code" class="form-control mb-2"
                                    placeholder="Enter your coupon code">
                                <button id="apply-coupon-btn" class="btn btn-sm btn-primary">Apply Coupon</button>
                                <div id="coupon-message" class="mt-2"></div>
                            </div>
                        </div>

                        <h5 class="checkout-title">BILLING & SHIPPING</h5>
                        <form action="{{ route('checkout.placeOrder') }}" method="POST" id="checkoutForm">
                            @csrf
                            <div class="mb-3">
                                <label>Enter Your Name</label>
                                <input type="text" value="{{old('name', session('checkout_data.name'))}}" name="name" class="form-control"
                                    placeholder="আপনার নাম লিখুন" required>
                            </div>
                            @error('name')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                            <div class="mb-3">
                                <label>Enter Your Email (Optional)</label>
                                <input type="email" name="email" class="form-control" value="{{old('email', session('checkout_data.email'))}}"
                                    placeholder="আপনার ইমেইল লিখুন" value="{{ Auth()->user()->email ?? '' }}">
                            </div>
                            @error('email')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                            <div class="mb-3">
                                <label>Enter Your Mobile Number</label>
                                <input type="text" value="{{old('phone', session('checkout_data.phone'))}}" name="phone" class="form-control"
                                    placeholder="আপনার মোবাইল নাম্বার লিখুন" required>
                            </div>
                            @error('phone')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                            <div class="mb-3">
                                <label>Enter Your Full Address</label>
                                <input value="{{old('address', session('checkout_data.address'))}}" type="text" name="address" class="form-control"
                                    placeholder="আপনার সম্পূর্ণ ঠিকানা লিখুন" required>
                            </div>
                            @error('address')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                            <div class="mb-3">
                                <label>Order Note (Optional)</label>
                                <textarea name="order_note" value="{{ old('order_note', session('checkout_data.order_note')) }}" class="form-control"></textarea>
                            </div>
                    </div>
                </div>

                <!-- Right Order Summary -->
                <div class="col-md-6">
                    <div class="mb-3 d-none d-lg-block">
                        <a href="#" class="btn btn-outline-primary w-100 fw-bold btn-add-more-products">
                            <i class="bi bi-cart-plus"></i> Add More Products
                        </a>

                    </div>
                    <div class="order-summary">
                        <h4>YOUR ORDER</h4>
                        <table class="summary-table w-100">
                            @php
                                $subtotal = 0;
                            @endphp

                            @foreach ($cart as $item)
                                @php
                                    $quantity = $item['quantity'];
                                    $price = $item['price'];
                                    $subtotal += $price * $quantity;
                                @endphp
                                <tr data-product-id="{{ $item['product_id'] }}">
                                    <td colspan="2">
                                        <div class="d-flex align-items-center">
                                            <img data-src="{{ asset('storage/' . ($item['image'] ?? 'placeholder.jpg')) }}"
                                                class="product-img me-2 lazy" alt="{{ $item['name'] }}"
                                                style="width:80px; height:80px; object-fit:cover;">
                                            <div>
                                                <div><strong>{{ $item['name'] }}</strong></div>
                                                <div><small>Color: {{ $item['color'] ?? 'N/A' }}, Size:
                                                        {{ $item['size'] ?? 'N/A' }}</small></div>

                                                <div class="custom-quantity-box mt-2 mb-2">
                                                    <button type="button" class="btn-qty btn-minus">−</button>
                                                    <input type="text" class="qty-input" value="{{ $quantity }}"
                                                        data-price="{{ $price }}" readonly>
                                                    <button type="button" class="btn-qty btn-plus">+</button>
                                                </div>

                                                <div>Price: ৳{{ number_format($price, 2) }}</div>
                                                <div class="item-subtotal">Subtotal: ৳{{ number_format($price * $quantity, 2) }}
                                                </div
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            <tr>
                                <td><strong>Subtotal</strong></td>
                                <td class="text-end subtotal">৳ {{ number_format($subtotal, 2) }}</td>
                            </tr>

                            <!-- Coupon Discount Row -->
                            @php
                                $discount = session('coupon')['discount'] ?? 0;
                                $discount_type = session('coupon')['type'] ?? null;
                                $couponCode = session('coupon')['code'] ?? null;
                                $formattedDiscount = '-' . number_format($discount, 2);
                                $formattedDiscount .= $discount_type == 'percent' ? '%' : '৳';
                            @endphp
                            <tr id="coupon-row" style="{{ $couponCode ? '' : 'display: none;' }}">
                                <td><strong>Coupon Applied: <span id="coupon-code-display"
                                            class="text-success">{{ $couponCode ?? '' }}</span></strong></td>
                                <td id="coupon-discount" class="text-end text-success">
                                    @if($couponCode)
                                        -{{ $discount_type == 'percent' ? $discount . '%' : '৳' . number_format($discount, 2) }}
                                    @endif
                                </td>
                            </tr>


                            <tr>
                                <td><strong>Shipping</strong><br>
                                    <div class="mt-1">
                                        @if ($payment_settings->delivery_fee_inside_dhaka_status === 1)
                                            <label style="font-size: 16px;">
                                                <input type="radio" name="shipping"
                                                    value="{{ $payment_settings?->delivery_fee_inside_dhaka }}" checked>
                                                Inside Dhaka / ঢাকার ভিতরে
                                            </label><br>
                                        @endif
                                        @if ($payment_settings->delivery_fee_dhaka_sub_urban_status === 1)
                                            <label style="font-size: 16px;">
                                                <input type="radio" name="shipping"
                                                    value="{{ $payment_settings?->delivery_fee_dhaka_sub_urban }}">

                                                Dhaka Sub Urban / ঢাকা উপশহর
                                            </label><br>
                                        @endif
                                        @if ($payment_settings->delivery_fee_outside_dhaka_status === 1)
                                            <label style="font-size: 16px;">
                                                <input type="radio" name="shipping"
                                                    value="{{ $payment_settings?->delivery_fee_outside_dhaka }}">
                                                Outside Dhaka / ঢাকার বাইরে
                                            </label>
                                        @endif
                                    </div>
                                </td>
                                @php
                                    $shipping = $payment_settings?->delivery_fee_inside_dhaka;
                                    if (old('shipping')) {
                                        $shipping = old('shipping');
                                    }
                                @endphp
                                <td class="text-end align-top shipping-cost">৳ {{ number_format($shipping, 2) }}</td>
                            </tr>

                            <tr>
                                <td><strong>Total</strong></td>
                                @php
                                    $total = $subtotal - $discount + $shipping;
                                @endphp
                                <td class="text-end total fw-bold text-primary">৳ {{ number_format($total, 2) }}</td>
                            </tr>

                        </table>

                        <!-- Payment Methods -->
                        <div class="payment-methods mt-4">
                            <strong>Payment Method</strong><br>
                            @if($payment_settings->cod === 1)
                                <label style="font-size: 16px; cursor: pointer;">
                                    <input type="radio" name="payment_method" value="cod" checked>
                                    Cash on Delivery <br>
                                    <img src="{{ asset('frontend/cash.png') }}" class="img-fluid" alt="cash on delivery"> <br>
                                </label> <br>
                            @endif
                            @if($payment_settings->bkash === 1)
                                <label><input type="radio" name="payment_method" value="bkash">Pay With Bkash</label><br>
                            @endif
                            @if ($payment_settings->nagad === 1)
                                <label><input type="radio" name="payment_method" value="nagad">Pay With Nagad</label>
                            @endif
                        </div>

                        <div class="mt-3 payment-info">Pay with cash upon delivery.</div>

                        <div class="mt-3 d-lg-none">
                            <a href="#" class="btn btn-outline-primary w-100 fw-bold btn-add-more-products">
                                <i class="bi bi-cart-plus"></i> Add More Products
                            </a>

                        </div>

                        <button type="submit" class="place-order-btn btn btn-primary w-100 py-2">PLACE ORDER</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Order Loading Overlay -->
    <div id="order-loading" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-60"
        style="display: none;">
        <div class="loader">
            <div class="truckWrapper">
                <div class="truckBody">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 198 93" class="trucksvg">
                        <path stroke-width="3" stroke="#282828" fill="#F83D3D"
                            d="M135 22.5H177.264C178.295 22.5 179.22 23.133 179.594 24.0939L192.33 56.8443C192.442 57.1332 192.5 57.4404 192.5 57.7504V89C192.5 90.3807 191.381 91.5 190 91.5H135C133.619 91.5 132.5 90.3807 132.5 89V25C132.5 23.6193 133.619 22.5 135 22.5Z">
                        </path>
                        <path stroke-width="3" stroke="#282828" fill="#7D7C7C"
                            d="M146 33.5H181.741C182.779 33.5 183.709 34.1415 184.078 35.112L190.538 52.112C191.16 53.748 189.951 55.5 188.201 55.5H146C144.619 55.5 143.5 54.3807 143.5 53V36C143.5 34.6193 144.619 33.5 146 33.5Z">
                        </path>
                        <path stroke-width="2" stroke="#282828" fill="#282828"
                            d="M150 65C150 65.39 149.763 65.8656 149.127 66.2893C148.499 66.7083 147.573 67 146.5 67C145.427 67 144.501 66.7083 143.873 66.2893C143.237 65.8656 143 65.39 143 65C143 64.61 143.237 64.1344 143.873 63.7107C144.501 63.2917 145.427 63 146.5 63C147.573 63 148.499 63.2917 149.127 63.7107C149.763 64.1344 150 64.61 150 65Z">
                        </path>
                        <rect stroke-width="2" stroke="#282828" fill="#FFFCAB" rx="1" height="7" width="5" y="63" x="187">
                        </rect>
                        <rect stroke-width="2" stroke="#282828" fill="#282828" rx="1" height="11" width="4" y="81" x="193">
                        </rect>
                        <rect stroke-width="3" stroke="#282828" fill="#DFDFDF" rx="2.5" height="90" width="121" y="1.5"
                            x="6.5"></rect>
                        <rect stroke-width="2" stroke="#282828" fill="#DFDFDF" rx="2" height="4" width="6" y="84" x="1">
                        </rect>
                    </svg>
                </div>
                <div class="truckTires">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 30 30" class="tiresvg">
                        <circle stroke-width="3" stroke="#282828" fill="#282828" r="13.5" cy="15" cx="15"></circle>
                        <circle fill="#DFDFDF" r="7" cy="15" cx="15"></circle>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 30 30" class="tiresvg">
                        <circle stroke-width="3" stroke="#282828" fill="#282828" r="13.5" cy="15" cx="15"></circle>
                        <circle fill="#DFDFDF" r="7" cy="15" cx="15"></circle>
                    </svg>
                </div>
                <div class="road"></div>

                <svg xml:space="preserve" viewBox="0 0 453.459 453.459" xmlns:xlink="http://www.w3.org/1999/xlink"
                    xmlns="http://www.w3.org/2000/svg" id="Capa_1" version="1.1" fill="#000000" class="lampPost">
                    <path d="M252.882,0c-37.781,0-68.686,29.953-70.245,67.358h-6.917v8.954c-26.109,2.163-45.463,10.011-45.463,19.366h9.993
                                                                c-1.65,5.146-2.507,10.54-2.507,16.017c0,28.956,23.558,52.514,52.514,52.514c28.956,0,52.514-23.558,52.514-52.514
                                                                c0-5.478-0.856-10.872-2.506-16.017h9.992c0-9.354-19.352-17.204-45.463-19.366v-8.954h-6.149C200.189,38.779,223.924,16,252.882,16
                                                                c29.952,0,54.32,24.368,54.32,54.32c0,28.774-11.078,37.009-25.105,47.437c-17.444,12.968-37.216,27.667-37.216,78.884v113.914
                                                                h-0.797c-5.068,0-9.174,4.108-9.174,9.177c0,2.844,1.293,5.383,3.321,7.066c-3.432,27.933-26.851,95.744-8.226,115.459v11.202h45.75
                                                                v-11.202c18.625-19.715-4.794-87.527-8.227-115.459c2.029-1.683,3.322-4.223,3.322-7.066c0-5.068-4.107-9.177-9.176-9.177h-0.795
                                                                V196.641c0-43.174,14.942-54.283,30.762-66.043c14.793-10.997,31.559-23.461,31.559-60.277C323.202,31.545,291.656,0,252.882,0z
                                                                M232.77,111.694c0,23.442-19.071,42.514-42.514,42.514c-23.442,0-42.514-19.072-42.514-42.514c0-5.531,1.078-10.957,3.141-16.017
                                                                h78.747C231.693,100.736,232.77,106.162,232.77,111.694z">
                    </path>
                </svg>
            </div>

        </div>
    </div>
    @include('layouts.sweet_success')
@endsection
@push('scripts')

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: "Error",
                    text: "{{ session('error') }}",
                    icon: "error"
                });
            });
        </script>
    @endif
    <script>
        let couponDiscount = `{{ $discount ?? 0 }}`;
        let discountType = `{{ $discount_type ?? "fixed" }}`;

        function updateTotals() {
            let subtotal = 0;

            $('.qty-input').each(function () {
                const qty = parseInt($(this).val());
                const price = parseFloat($(this).data('price'));
                subtotal += qty * price;
            });

            $('.subtotal').text('৳ ' + subtotal.toFixed(2));

            const shipping = parseFloat($('input[name="shipping"]:checked').val()) || 0;
            $('.shipping-cost').text('৳ ' + shipping.toFixed(2));

            // Calculate discount based on type
            let calculatedDiscount = 0;
            if (discountType === 'percent') {
                calculatedDiscount = subtotal * (couponDiscount / 100);
            } else {
                calculatedDiscount = couponDiscount;
            }

            const finalTotal = subtotal + shipping - calculatedDiscount;
            $('.total').text('৳ ' + finalTotal.toFixed(2));
        }

        function updateItemSubtotal($input) {
            const quantity = parseInt($input.val());
            const price = parseFloat($input.data('price'));
            const subtotal = price * quantity;
            $input.closest('tr').find('.item-subtotal').text('Subtotal: ৳' + subtotal.toFixed(2));
        }

        $(document).ready(function () {
            updateTotals();

            $('input[name="shipping"]').on('change', updateTotals);

            $('input[name="payment_method"]').on('change', function () {
                const val = $(this).val();
                const infoText = val === 'cod' ?
                    'Pay with cash upon delivery.' :
                    'You will be redirected to Bkash payment gateway.';
                $('.payment-info').text(infoText);
            });

            $(document).on('click', '.btn-plus, .btn-minus', function () {
                const $input = $(this).closest('td').find('.qty-input');
                let currentQty = parseInt($input.val());

                if ($(this).hasClass('btn-plus')) {
                    $input.val(currentQty + 1);
                } else if ($(this).hasClass('btn-minus') && currentQty > 1) {
                    $input.val(currentQty - 1);
                }

                updateItemSubtotal($input);
                updateTotals();
            });

            $('#checkoutForm').on('submit', function () {
                $('#order-loading').show();
            });

            $('#toggle-coupon').on('click', function (e) {
                e.preventDefault();
                $('#coupon-box').slideToggle();
            });

            $('#apply-coupon-btn').on('click', function () {
                const code = $('#coupon-code').val();
                const $messageEl = $('#coupon-message');

                if (!code) {
                    $messageEl.html('<span class="text-danger">Please enter a coupon code.</span>');
                    return;
                }

                $.ajax({
                    url: "{{ route('apply.coupon') }}",
                    type: "POST",
                    data: {
                        code: code,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (response) {
                        if (response.success) {
                            couponDiscount = parseFloat(response.discount);
                            discountType = response.type;

                            // Update coupon display
                            $('#coupon-row').show();
                            $('#coupon-code-display').text(code);

                            // Format discount display
                            let discountDisplay = '-' + (discountType === 'percent' ?
                                couponDiscount + '%' :
                                '৳' + couponDiscount.toFixed(2));

                            $('#coupon-discount').html(discountDisplay);
                            $messageEl.html('<span class="text-success">' + response.message + '</span>');
                        } else {
                            couponDiscount = 0;
                            $('#coupon-row').hide();
                            $messageEl.html('<span class="text-danger">' + response.message + '</span>');
                        }
                        updateTotals();
                    },
                    error: function () {
                        $messageEl.html('<span class="text-danger">Something went wrong. Try again.</span>');
                    }
                });
            });
        });
    </script>
    <script>
        $(document).on('click', '.btn-add-more-products', function (e) {
            e.preventDefault();

            const formData = {
                name: $('input[name="name"]').val(),
                email: $('input[name="email"]').val(),
                phone: $('input[name="phone"]').val(),
                address: $('input[name="address"]').val(),
                order_note: $('textarea[name="order_note"]').val(),
                _token: "{{ csrf_token() }}"
            };

            $.post("{{ route('checkout.saveSession') }}", formData, function () {
                window.location.href = "{{ route('index') }}"; // Redirect after saving
            });
        });

    </script>
@endpush