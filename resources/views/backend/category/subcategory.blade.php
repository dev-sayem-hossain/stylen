@extends('layouts.backendlayout')
@section('title', 'Sub Categories')
@section('backend')
<div class="row m-4 mt-5">
    {{-- Form --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4>{{ $editedSubcategory ? 'Edit Category' : 'Create Category' }}</h4>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('backend.subcategory.storeAndUpdate', $editedSubcategory?->id) }}" method="post">
                    @csrf

                    {{-- Subcategory Name --}}
                    <div class="form-group mb-3">
                        <label for="name">Subcategory Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $editedSubcategory->name ?? '') }}" class="form-control">
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Parent Category --}}
                    <div class="form-group mb-3">
                        <label for="category_id">Category</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <option value="">-- Select Category --</option>
                            @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ (old('category_id', $editedSubcategory?->category_id) == $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status Toggle --}}
                    @if ($editedSubcategory)
                    <div class="form-check form-switch mb-3">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="status"
                            name="status"
                            value="1"
                            {{ $editedSubcategory->status ? 'checked' : '' }}>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                    @endif

                    <button type="submit" class="btn btn-sm btn-primary">
                        {{ $editedSubcategory ? 'Update' : 'Submit' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- List অংশ --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="text-center mb-0">All Sub Categories</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th width="60px">Sl.</th>
                            <th class="text-start">Category</th>
                            <th class="text-start">Sub Category</th>
                            <th width="100px">Status</th>
                            <th width="90px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subcategories as $key=>$subcategory)
                        <tr>
                            <td>{{ ++$key }}</td>
                            <td class="text-start">{{ucwords($subcategory->category->name)?? '—' }}</td>
                            <td class="text-start">{{ ucwords($subcategory->name) }}</td>
                            <td width="100px">{!! general_status($subcategory->status) !!}</td>
                            <td>
                                <a
                                    href="{{ route('backend.subcategory.index', $subcategory->id) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-pencil"></i>
                                </a>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">Sub Category Not Found!</td>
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