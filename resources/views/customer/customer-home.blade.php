@extends('layouts.commonlayout')
@section('title', 'Account')
@section('content')
    <div class="container mt-5">
        <div class="row">

            <!-- Mobile Header Section (Visible on Mobile Only) -->
            <div class="col-12 d-md-none">
                <div class="mobile-header text-center p-3">
                    <div class="text-white mb-3 fw-semibold">
                        <iconify-icon icon="mdi:account-circle-outline" style="font-size: 28px;"></iconify-icon><br>
                        Hello {{ Auth::user()->name }}
                    </div>

                    <nav class="nav nav-tabs d-flex justify-content-between gap-2 mb-3" role="tablist">
                        <a class="mobile-tab-btn nav-link active flex-fill" data-bs-toggle="tab" href="#profile" role="tab">
                            <iconify-icon icon="mdi:account-outline"></iconify-icon><br>
                            My Profile
                        </a>
                        <a class="mobile-tab-btn nav-link flex-fill" data-bs-toggle="tab" href="#orders" role="tab">
                            <iconify-icon icon="mdi:file-document-outline"></iconify-icon><br>
                            My Orders
                        </a>
                        <a class="mobile-tab-btn nav-link flex-fill" data-bs-toggle="tab" href="#reviews" role="tab">
                            <iconify-icon icon="mdi:star-outline"></iconify-icon><br>
                            My Reviews
                        </a>
                    </nav>


                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <a href="route('logout')" onclick="event.preventDefault();
                                                                                        this.closest('form').submit();"
                            class="text-white small d-inline-flex align-items-center justify-content-center gap-1">
                            <iconify-icon icon="mdi:logout" style="font-size: 16px;"></iconify-icon> Logout
                        </a>
                    </form>
                </div>
            </div>



            <!-- Sidebar for Desktop -->
            <div class="col-md-2 sidebar d-none d-md-block">
                <div class="list-group list-group-flush" id="accountTabs" role="tablist">
                    <a class="list-group-item list-group-item-action nav-link active" data-bs-toggle="list" href="#profile"
                        role="tab">
                        <iconify-icon icon="mdi:account-outline"></iconify-icon> My Profile
                    </a>
                    <a class="list-group-item list-group-item-action nav-link" data-bs-toggle="list" href="#orders"
                        role="tab">
                        <iconify-icon icon="mdi:file-document-outline"></iconify-icon> My Orders
                    </a>
                    <a class="list-group-item list-group-item-action nav-link" data-bs-toggle="list" href="#reviews"
                        role="tab">
                        <iconify-icon icon="mdi:star-outline"></iconify-icon> My Reviews
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <a class=" list-group-item-action nav-link text-danger" href="route('logout')"
                            onclick="event.preventDefault();
                                                                                            this.closest('form').submit();">
                            <iconify-icon icon="mdi:logout"></iconify-icon> Logout
                        </a>
                    </form>
                </div>
            </div>

            <!-- Content -->
            <div class="col-12 col-md-10">
                <div class="tab-content" id="accountTabContent">
                    <!-- Profile Tab -->
                    <div class="tab-pane fade show active" id="profile" role="tabpanel">
                        <h5 class="mb-4"><strong>Hello {{ Auth()->user()->name }},</strong></h5>
                        <div class="profile-section" id="account-details-section">
                            <form action="{{ route('update.customer.accounts', Auth()->user()->id) }}" method="post">
                                @csrf
                                <div
                                    class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3">
                                    <span class="section-title">Account Details</span>
                                    <div class="mt-2 mt-sm-0">
                                        <button type="button" class="edit-btn" id="edit-account-btn">Edit</button>
                                        <button type="submit" class="edit-btn d-none" id="save-account-btn">Save</button>
                                        <button type="button" class="btn btn-link text-muted d-none"
                                            id="cancel-account-btn">Cancel</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 mb-3">
                                        <label>Full Name</label>
                                        <input type="text" name="name" class="form-control account-input"
                                            value="{{ old('name', Auth()->user()->name) }}" disabled>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-6 mb-3">
                                        <label>Phone Number</label>
                                        <input name="phone" value="{{ old('phone', Auth()->user()->phone) }}" type="text"
                                            class="form-control account-input" placeholder="Enter your phone number"
                                            disabled>
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    @if (Auth()->user()->google_id)
                                        <div class="col-sm-12 col-md-6 mb-3">
                                            <label>Email</label>
                                            <input name="email" type="email" class="form-control account-input"
                                                value="{{ old('email', Auth()->user()->email) }}" disabled data-google="1">
                                        </div>
                                    @else
                                        <div class="col-sm-12 col-md-6 mb-3">
                                            <label>Email</label>
                                            <input name="email" type="email" class="form-control account-input"
                                                value="{{ old('email', Auth()->user()->email) }}">
                                        </div>
                                    @endif

                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <div class="col-sm-12 col-md-6 mb-3">
                                        <label>Gender</label>
                                        <select class="form-select account-input" disabled>
                                            <option selected>Choose a Gender</option>
                                            <option>Male</option>
                                            <option>Female</option>
                                        </select>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="profile-section" id="security-section">
                            <div
                                class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3">
                                <span class="section-title">Security</span>
                                <form action="">
                                    <div class="mt-2 mt-sm-0">
                                        <button type="button" class="edit-btn" id="edit-security-btn">Edit</button>
                                        <button type="submit" class="edit-btn d-none" id="save-security-btn">Save</button>
                                        <button type="button" class="btn btn-link text-muted d-none"
                                            id="cancel-security-btn">Cancel</button>
                                    </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 col-md-6 mb-3">
                                    <label>Enter Current Password</label>
                                    <input name="" type="password" class="form-control security-input" value="" disabled>
                                </div>
                                <div class="col-sm-12 col-md-6 mb-3">
                                    <label>Enter New Password</label>
                                    <input name="" type="password" class="form-control security-input" value="" disabled>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Orders Tab -->
                    <div class="tab-pane fade" id="orders" role="tabpanel">
                        <h5 class="mb-4"><strong>Hello {{ auth()->user()->name }}</strong></h5>

                        <!-- Summary Boxes -->
                        <div class="row mb-4">
                            <div class="col-6 col-sm-6 col-md-3 mb-3">
                                <div class="order-summary-box text-center p-3 rounded bg-light">
                                    <strong>{{ $totalOrders }}</strong><br>Total Orders
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-3 mb-3">
                                <div class="order-summary-box text-center p-3 rounded bg-light">
                                    <strong>{{ $newOrders }}</strong><br>New Orders
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-3 mb-3">
                                <div class="order-summary-box text-center p-3 rounded bg-light">
                                    <strong></strong><br>Wish list
                                    <span class="iconify-icon">
                                        <iconify-icon icon="mdi:chevron-right"></iconify-icon>
                                    </span>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-3 mb-3">
                                <div class="order-summary-box text-center p-3 rounded bg-light">
                                    <strong></strong><br>Cart
                                    <span class="iconify-icon">
                                        <iconify-icon icon="mdi:chevron-right"></iconify-icon>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Status Buttons -->
                        <div class="mb-3">
                            <h6>Recent Order List</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="order-status-btn active" data-filter="all">All</button>
                                <button class="order-status-btn" data-filter="pending">In progress</button>
                                <button class="order-status-btn" data-filter="processing">Processing</button>
                                <button class="order-status-btn" data-filter="shipped">Shipped</button>
                                <button class="order-status-btn" data-filter="delivered">Delivered</button>
                                <button class="order-status-btn" data-filter="cancelled">Cancelled</button>
                                <button class="order-status-btn" data-filter="returned">Returned</button>
                            </div>
                        </div>

                        <!-- Dynamic Order Cards -->
                        @forelse ($orders as $order)
                            <div class="order-card mb-4" data-status="{{ strtolower($order->delivery_status) }}">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                                    <div>
                                        <div>
                                            <strong>Order ID {{ $order->id }}</strong>
                                            <span class="ms-3">Order Total: <strong>BDT
                                                    {{ number_format($order->total, 2) }}</strong></span>
                                            <span
                                                class="ms-2 {{ $order->payment_status == 'paid' ? 'text-success' : 'text-danger' }}">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </div>
                                        <div class="text-muted small mt-1">
                                            {{ $order->created_at->format('m/d/Y, g:i:s A') }}
                                            <span class="ms-3">Status: <span
                                                    class="text-success">{{ ucfirst($order->delivery_status) }}</span></span>
                                        </div>
                                    </div>
                                    <div class="mt-2 mt-md-0">
                                        <span class="iconify-icon" data-icon="mdi:dots-vertical"
                                            style="font-size: 20px; color: #777;"></span>
                                    </div>
                                </div>

                                @foreach ($order->items as $item)
                                    <div class="d-flex flex-column flex-md-row mt-3 align-items-start border rounded p-2">
                                        <img src="{{ asset('storage/' . $item->product->images->first()->featured_image) }}"
                                            alt="Product" class="me-3 rounded mb-2 mb-md-0" style="width: 80px; height: auto;">
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">{{ $item->product->name }} x {{ $item->quantity }}</div>
                                            <div class="d-flex flex-wrap align-items-center mt-1">
                                                <span class="me-2">Rating:</span>
                                                {{-- You can add stars here dynamically if you have ratings --}}
                                                <span class="iconify-icon" data-icon="mdi:star"
                                                    style="color: #fbc02d; font-size: 18px;"></span>
                                                <span class="iconify-icon" data-icon="mdi:star"
                                                    style="color: #fbc02d; font-size: 18px;"></span>
                                                <span class="iconify-icon" data-icon="mdi:star"
                                                    style="color: #fbc02d; font-size: 18px;"></span>
                                                <span class="iconify-icon" data-icon="mdi:star"
                                                    style="color: #fbc02d; font-size: 18px;"></span>
                                                <span class="iconify-icon" data-icon="mdi:star"
                                                    style="color: #fbc02d; font-size: 18px;"></span>
                                                <span class="ms-2 text-muted">(4.8)</span>
                                                <button class="edit-btn ms-2">Rate Now</button>
                                            </div>
                                            <div class="text-muted mt-1 small">Color: {{ $item->color ?? 'N/A' }} &nbsp;&nbsp; Size:
                                                {{ $item->size ?? 'N/A' }}
                                            </div>
                                        </div>
                                        <div class="text-end mt-2 mt-md-0" style="min-width: 90px;">
                                            <div class="text-muted small d-flex">Price:</div>
                                            <div class="fw-semibold text-secondary d-flex">BDT {{ number_format($item->price, 2) }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                            <p>No orders found.</p>
                        @endforelse
                    </div>


                    <!-- Reviews Tab -->
                    <div class="tab-pane fade" id="reviews" role="tabpanel">
                        <h5><strong>My Reviews</strong></h5>

                        @if ($user->reviews->isEmpty())
                            <p>No Reviews Found</p>
                        @else
                            @foreach ($user->reviews as $review)
                                <div class="mb-3 p-3 border rounded bg-light d-flex gap-3 align-items-start">
                                    {{-- Product Image --}}
                                    @if ($review->product && $review->product->firstImage)
                                        <a href="{{ route('product.details', $review->product->slug) }}">
                                            <img src="{{ asset('storage/' . $review->product->images?->first()->featured_image) }}"
                                                alt="Product Image" width="80" class="rounded">
                                        </a>
                                    @else
                                        <img src="{{ asset('default-product.png') }}" alt="No Image" width="80" class="rounded">
                                    @endif

                                    <div>
                                        {{-- Product Name --}}
                                        <a href="{{ route('product.details', $review->product->slug) }}">
                                            <h6 class="mb-1">{{ $review->product->name ?? 'Product Not Found' }}</h6>
                                        </a>

                                        {{-- Star Rating --}}
                                        <div class="mb-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $review->rating)
                                                    <iconify-icon icon="mdi:star" style="color: #ffc107;" width="18"></iconify-icon>
                                                @else
                                                    <iconify-icon icon="mdi:star-outline" style="color: #ccc;" width="18"></iconify-icon>
                                                @endif
                                            @endfor
                                        </div>

                                        {{-- Review Content --}}
                                        <p class="mb-0">{{ $review->review_txt }}</p>

                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>


                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script>
        document.querySelectorAll('.order-status-btn').forEach(button => {
            button.addEventListener('click', function () {
                // Remove active class from all buttons
                document.querySelectorAll('.order-status-btn').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');
                document.querySelectorAll('.order-card').forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-status') === filter) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endpush