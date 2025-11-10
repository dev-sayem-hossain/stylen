@extends('layouts.backendlayout')
@section('title', 'Add Role')
@section('backend')
<div class="container mt-2">
    <button class="btn btn-danger mb-2 btn-sm" onclick="history.back()">Back</button>
    <div class="row">
        <div class="card">
            <div class="card-header">Add Roles</div>
            <div class="card-body">
                <form action="{{ route('backend.customer.update.role', $role->id) }}" method="post">
                    @csrf
                    <input type="text" value="{{ $role->name }}" class="form-control" placeholder="Enter Role Name" Name="name">
                    @error('name')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <button class="btn btn-primary mt-2" type="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection