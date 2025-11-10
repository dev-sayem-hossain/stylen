@extends('layouts.backendlayout')
@section('title', 'Active Coupons')
@section('backend')
<div class="container-fluid mt-2">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">Active Coupons</div>
                <div class="card-body">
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection