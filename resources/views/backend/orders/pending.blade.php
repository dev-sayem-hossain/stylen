@extends('layouts.backendlayout')
@section('title', 'Pending Orders')

@section('backend')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h2 class="mb-0 d-flex align-items-center gap-2">
                <span class="iconify fs-3" data-icon="mdi:clock-outline"></span> Pending Orders
            </h2>
            <div>
                <span class="badge bg-warning text-dark fs-6 px-3 py-2">{{ $orders->total() }} Pending</span>
            </div>
        </div>

        {{-- Filter/Search --}}
        <form method="GET" action="{{ route('admin.orders.pending') }}" class="mb-3 d-flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Invoice, Name or Phone"
                class="form-control form-control-sm flex-grow-1">
            <select name="payment_status" class="form-select form-select-sm w-auto">
                <option value="">Payment Status</option>
                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm px-3">
                <span class="mdi mdi-magnify"></span> Search
            </button>
            <a href="{{ route('admin.orders.pending') }}" class="btn btn-outline-secondary btn-sm px-3">
                <span class="mdi mdi-filter-off"></span>
            </a>
        </form>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th>#Invoice</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Delivery</th>
                                <th>Created</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td><strong>{{ $order->invoice_no }}</strong></td>
                                    <td>{{ $order->name }}</td>
                                    <td>{{ $order->phone }}</td>
                                    <td>৳{{ number_format($order->total) }}</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'failed' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">{{ ucfirst($order->delivery_status) }}</span>
                                    </td>
                                    <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                    <td class="text-center" style="min-width: 220px;">
                                        {{-- View --}}
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="btn btn-sm btn-outline-primary me-1" title="View">
                                            <i class="mdi mdi-eye-outline"></i>
                                        </a>

                                        <!-- Edit order -->
                                        @can('edit orders')
                                            <a href="{{ route('admin.orders.edit', $order->id) }}"
                                                class="btn btn-sm btn-outline-secondary me-1" title="Edit Order">
                                                <span class="mdi mdi-pencil"></span></a>
                                        @endcan

                                        {{-- Invoice --}}
                                        @can('generate invoices')
                                            <a href="{{ route('admin.orders.invoice', $order->id) }}"
                                                class="btn btn-sm btn-outline-dark me-1" title="Invoice" target="_blank">
                                                <i class="mdi mdi-file-download-outline"></i>
                                            </a>
                                        @endcan

                                        {{-- Edit --}}

                                        {{-- Courier --}}
                                        <div class="btn-group me-1">
                                            <button type="button" class="btn btn-sm btn-outline-success dropdown-toggle"
                                                data-bs-toggle="dropdown" title="Send to Courier">
                                                <i class="mdi mdi-truck-outline"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <form action="{{ route('admin.orders.sendToCourier') }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                        <input type="hidden" name="courier" value="pathao">
                                                        <button type="submit" class="dropdown-item">
                                                            <span class="iconify me-2" data-icon="mdi:bike-fast"></span> Pathao
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.orders.sendToCourier') }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                        <input type="hidden" name="courier" value="steadfast">
                                                        <button type="submit" class="dropdown-item">
                                                            <span class="iconify me-2" data-icon="mdi:truck-delivery"></span>
                                                            Steadfast
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>

                                        {{-- Delivery Status --}}
                                        @can('update order status')
                                            <form action="{{ route('admin.orders.updateDeliveryStatus') }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                <select name="delivery_status" class="form-select form-select-sm d-inline w-auto"
                                                    onchange="this.form.submit()" title="Update Delivery Status">
                                                    <option value="">Change Status</option>
                                                    <option value="pending" {{ $order->delivery_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="processing" {{ $order->delivery_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                    <option value="delivered" {{ $order->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                    <option value="cancelled" {{ $order->delivery_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                </select>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <span class="iconify fs-2" data-icon="mdi:package-variant-remove"></span><br>
                                        No pending orders found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-end p-3">
                    {{ $orders->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
@endpush