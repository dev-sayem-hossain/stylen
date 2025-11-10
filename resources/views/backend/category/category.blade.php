@extends('layouts.backendlayout')
@section('title', 'Category')
@section('backend')
<div class="row m-4 mt-5">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4>
                        {{ $editedCategory ? 'Edit Category' : 'Create Category' }}
                    </h4>

                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('backend.category.storeAndUpdate', $editedCategory?->id) }}" method="post">
                    @csrf
                    <div class="form-group">
                        <label for="Name">Category name</label>
                        <input type="text" id="Name" value="{{ $editedCategory->name ?? null }}" name="name" class="form-control my-2">
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    @if ($editedCategory)
                    <div class="form-check form-switch mb-2">
                        <input value="{{ true }}" name="status" class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" {{ $editedCategory?->status ? 'checked' : '' }}>
                        <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                    </div>
                    @endif
                    <button class="btn-primary btn btn-sm my-2">{{ $editedCategory ? 'Update' : 'Submit' }}</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="text-center">All Categories</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" width="60px">Sl.</th>
                            <th scope="col" class="text-start">Category</th>
                            <th scope="col" class="text-start" width="100px">Status</th>
                            <th scope="col" width="90px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $key=>$category )
                        <tr>
                            <td>{{++$key }}</td>
                            <td class="text-start">{{ucwords($category->name) }}</td>
                            <td class="text-center">{!! general_status($category->status) !!}</td>
                            <td>
                                <a href="{{ route('backend.category.index', $category->id) }}" class="btn btn-primary btn-sm">
                                    <span class="mdi mdi-pencil"></span>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">Category Not Found!</td>

                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
@include('layouts.sweet_success')
@endsection