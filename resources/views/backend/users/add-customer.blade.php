@extends('layouts.backendlayout')
@section('title', 'Customers')
@section('backend')
    <div class="container mt-2">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">Add Users</div>
                    <div class="card-body">
                        <form action="{{ route('backend.customer.create-update') }}" method="post">
                            @csrf
                            <input type="text" name="name" placeholder="User Name" class="form-control">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <div class="row mt-2">
                                <div class="col-lg-6"><input type="number" name="phone" placeholder="Phone (optional)"
                                        class="form-control"></div>
                                @error('phone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <div class="col-lg-6"><input type="email" name="email" placeholder="Email"
                                        class="form-control"></div>
                                @error('phone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="row mt-2">
                                <div class="col-lg-6">
                                    <input type="password" name="password" class="form-control" placeholder="Password">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-lg-6">

                                    <select name="role" class="form-control">
                                        <option value="">---Select Role---</option>
                                        @forelse($roles as $role)
                                            @if($role->name === 'admin' && !auth()->user()->getRoleNames()->contains('admin'))
                                                @continue
                                            @endif
                                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                                        @empty
                                            <option value="">---No Role Found---</option>
                                        @endforelse
                                    </select>



                                    @error('role')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <button class="btn btn-primary mt-2" type="submit">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection