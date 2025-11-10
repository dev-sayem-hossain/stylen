@extends('layouts.backendlayout')
@section('title', 'Completed Orders')

@section('backend')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h2 class="mb-0 d-flex align-items-center gap-2">
                <span class="iconify fs-3" data-icon="mdi:check-circle-outline"></span> Completed Orders
            </h2>
            <div>
                <span class="badge bg-success fs-6 px-3 py-2">{{ $orders->total() }} Completed</span>
            </div>
        </div>

        {{-- Filter/Search --}}
        <form method="GET" action="{{ route('admin.orders.completed') }}" class="mb-3 d-flex gap-2 flex-wrap">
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
            <a href="{{ route('admin.orders.completed') }}" class="btn btn-outline-secondary btn-sm px-3">
                <span class="mdi mdi-filter-off"></span>
            </a>
        </form>

        {{-- Orders Table --}}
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
                                        <span class="badge bg-success">{{ ucfirst($order->delivery_status) }}</span>
                                    </td>
                                    <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                    <td class="text-center" style="min-width: 160px;">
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
                                        <a href="{{ route('admin.orders.invoice', $order->id) }}"
                                            class="btn btn-sm btn-outline-dark" title="Invoice" target="_blank">
                                            <i class="mdi mdi-file-download-outline"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <span class="iconify fs-2" data-icon="mdi:check-circle-off-outline"></span><br>
                                        No completed orders found.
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