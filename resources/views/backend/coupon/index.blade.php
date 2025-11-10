@extends('layouts.backendlayout')
@section('title', 'Coupons')
@section('backend')
<div class="container py-4">
    <h4>Coupon Management</h4>

    @can('create coupons')
    <form action="{{ route('backend.coupons.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="row">
            <div class="col-md-2">
                <input type="text" name="code" class="form-control" placeholder="Coupon Code" required>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-control" required>
                    <option value="fixed">Fixed</option>
                    <option value="percent">Percent</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" name="value" class="form-control" placeholder="Value" required>
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" name="min_purchase" class="form-control" placeholder="Min Purchase">
            </div>
            <div class="col-md-2">
                <input type="date" name="expires_at" class="form-control">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Add Coupon</button>
            </div>
        </div>
    </form>
    @endcan

    @can('view coupons')
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Code</th>
                <th>Type</th>
                <th>Value</th>
                <th>Min Purchase</th>
                <th>Expires</th>
                <th>Status</th>
                @can('edit coupons')
                <th>Action</th>
                @endcan
            </tr>
        </thead>
        <tbody>
            @foreach($coupons as $coupon)
            <tr>
                <td>{{ $coupon->code }}</td>
                <td>{{ ucfirst($coupon->type) }}</td>
                <td>{{ $coupon->type == 'percent' ? $coupon->value . '%' : '৳' . $coupon->value }}</td>
                <td>৳{{ $coupon->min_purchase }}</td>
                <td>{{ $coupon->expires_at?->format('Y-m-d') ?? '-' }}</td>
                <td>
                    <span class="badge bg-{{ $coupon->status ? 'success' : 'secondary' }}">
                        {{ $coupon->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                @can('edit coupons')
                <td>
                    <form method="POST" action="{{ route('backend.coupons.toggle', $coupon->id) }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-{{ $coupon->status ? 'danger' : 'success' }}">
                            {{ $coupon->status ? 'Disable' : 'Enable' }}
                        </button>
                    </form>
                </td>
                @endcan
            </tr>
            @endforeach
        </tbody>
    </table>
    @endcan
</div>
@endsection
