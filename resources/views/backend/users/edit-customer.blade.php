@extends('layouts.backendlayout')
@section('title', 'Customers')
@section('backend')
    <div class="container mt-2">
        <div class="row">
            <div class="col-lg-12">
            <button class="btn btn-danger mb-2 btn-sm" onclick="history.back()">Back</button>
                <div class="card">
                    <div class="card">
                        <div class="card-header">Add Users</div>
                        <div class="card-body">
                            <form action="{{ route('backend.customer.create-update', $user->id) }}" method="post">
                                @csrf
                                <input type="text" value="{{ $user->name }}" name="name" placeholder="User Name"
                                    class="form-control">
                                <div class="row mt-2">
                                    <div class="col-lg-6"><input value="{{ $user->phone }}" type="number" name="phone"
                                            placeholder="Phone (optional)" class="form-control"></div>
                                    <div class="col-lg-6"><input type="email" value="{{ $user->email }}" name="email"
                                            placeholder="Email" class="form-control"></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-lg-6">
                                        <input type="password" name="password"
                                            class="form-control" placeholder="Password">
                                    </div>
                                    <div class="col-lg-6">
                                        <select name="role" class="form-control">
                                            <option value="">--- Select Role ---</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                    {{ ucfirst($role->name) }}
                                                </option>
                                            @endforeach
                                        </select>


                                    </div>
                                </div>
                                <button class="btn btn-primary mt-2" type="submit">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection