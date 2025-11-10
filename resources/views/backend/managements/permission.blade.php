@extends('layouts.backendlayout')
@section('title', 'Update Role')
@section('backend')
<div class="container py-4">
        <form action="{{ route('store.permission', $role->id) }}" method="POST">
    <div class="row">
        <div class="col-lg-6"><a href="{{ route('backend.customer.role.index') }}" class="btn btn-danger mb-2 btn-sm" >Back</a></div>
        <div class="col-lg-6 text-end"><button type="submit" class="btn btn-primary">Save Permissions</button></div>
    </div>

        <h2 class="mb-4">Assign Permissions</h2>

            @csrf

            {{-- SECTION START --}}
            @php
                $sections = [
                    'User & Role Management' => [
                        'view users',
                        'create users',
                        'edit users',
                        'delete users',
                        'assign roles',
                        'view roles',
                        'create roles',
                        'edit roles',
                        'delete roles',
                    ],
                    'Product Management' => [
                        'view products',
                        'create products',
                        'edit products',
                        'delete products',
                        'manage product attributes',
                        'manage categories',
                        'manage stock',
                    ],
                    'Order Management' => [
                        'view orders',
                        'edit orders',
                        'update order status',
                        'delete orders',
                        'generate invoices',
                        'manage returns'
                    ],
                    'Customer Management' => [
                        'view customers',
                        'edit customers',
                        'delete customers'
                    ],
                    'Reports' => [
                        'view sales report',
                        'view customer report',
                        'view product performance'
                    ],
                    'Content Management' => [
                        'manage banners',
                        'manage homepage',
                        'manage pages',
                        'manage blogs',
                        'manage testimonials',
                        'manage sliders'
                    ],
                    'Coupon & Discounts' => [
                        'view coupons',
                        'create coupons',
                        'edit coupons',
                        'delete coupons'
                    ],
                    'Settings' => [
                        'manage site settings',
                        'manage payment settings',
                        'manage shipping settings',
                        'manage tax settings',
                        'manage SEO settings'
                    ],
                    'Reviews & Ratings' => [
                        'view reviews',
                        'approve reviews',
                        'delete reviews'
                    ],
                    'Messages / Contact / Enquiries' => [
                        'view contact messages',
                        'reply to messages',
                        'delete messages'
                    ]
                ];
            @endphp

            @foreach ($sections as $title => $permissions)
                @php $sectionId = \Illuminate\Support\Str::slug($title); @endphp
                <div class="card mb-4 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                        {{ $title }}
                        <div class="form-check">
                            <input class="form-check-input select-all" type="checkbox" id="select-all-{{ $sectionId }}"
                                data-section="{{ $sectionId }}">
                            <label class="form-check-label" for="select-all-{{ $sectionId }}">Select All</label>
                        </div>
                    </div>
                    <div class="card-body row permission-section" data-section="{{ $sectionId }}">
                        @foreach ($permissions as $permission)
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission }}"
                                        id="{{ \Illuminate\Support\Str::slug($permission) }}" {{ in_array($permission, $rolePermissions) ? 'checked' : '' }}>

                                    <label class="form-check-label" for="{{ \Illuminate\Support\Str::slug($permission) }}">
                                        {{ ucfirst($permission) }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
            {{-- SECTION END --}}

        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.select-all').forEach(selectAllCheckbox => {
                selectAllCheckbox.addEventListener('change', function () {
                    const section = this.getAttribute('data-section');
                    const checkboxes = document.querySelectorAll(`.permission-section[data-section="${section}"] input[type="checkbox"]`);
                    checkboxes.forEach(cb => cb.checked = this.checked);
                });
            });
        });
    </script>
@endpush