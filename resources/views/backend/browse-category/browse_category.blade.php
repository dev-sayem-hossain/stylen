@extends('layouts.backendlayout')
@section('title', 'Category')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="{{ asset('backend/assets/css/filepond.css') }}" rel="stylesheet">
<link href="{{ asset('backend/assets/css/filepond-plugin-image-preview.css') }}" rel="stylesheet">
@endsection

@section('backend')
<div class="card mt-3">
    <div class="card-body">
        <div class="row ">
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header">
                        <h4 class="card-title">{{ isset($editedCategory) ? 'Edit' : 'Create' }} Browse Category</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('backend.browse.category.storeAndUpdate', $editedCategory->id ?? '') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="category_name">Category Name</label>
                                <input type="text"
                                    value="{{ old('category_name', $editedCategory->name ?? '') }}"
                                    name="category_name"
                                    id="category_name"
                                    class="form-control">
                                @error('category_name')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group my-3">
                                <label for="category_image">Category Image (480 x 320)</label>
                                <input type="file"
                                    name="category_image"
                                    id="category_image"
                                    class="file-pond">
                                @if (!empty($editedCategory?->image))
                                <img width="100px" class="mt-2"
                                    src="{{ asset($editedCategory->image) }}"
                                    alt="{{ $editedCategory->name }}">
                                @endif
                                @error('category_image')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="row mt-2">
                                <div class="col-lg-6">
                                    <label>Category</label>
                                    <select name="category_id"
                                        id="category_id"
                                        class="form-control select2">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ old('category_id', $editedCategory->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-lg-6">
                                    <label>Subcategory</label>
                                    <select name="subcategory_id"
                                        id="subcategory_id"
                                        class="form-control select2">
                                        <option value="">Select Subcategory</option>
                                    </select>
                                    @error('subcategory_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            @if ($editedCategory)
                            <div class="form-check form-switch mt-2">
                                <input type="checkbox" class="form-check-input" name="status"
                                    id="flexSwitchCheckChecked"
                                    {{ isset($editedCategory) ? ($editedCategory->status ? 'checked' : '') : 'checked' }}>
                                <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                            </div>
                            @endif
                            <button class="btn btn-primary mt-3">Save</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Category Table --}}
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="text-center">Browse Our Categories</h5>
                    </div>
                    <div class="card-body">
                        <table id="myTable" class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Sl.</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Sub Category</th>
                                    <th scope="col">Status</th>
                                    <th scope="col" width="150px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($browseCategories as $key => $browseCategory)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td width="100px">
                                        <img width="60px"
                                            src="{{ asset($browseCategory->image) }}"
                                            alt="">
                                    </td>
                                    <td>{{ $browseCategory->name }}</td>
                                    <td>{{ $browseCategory->category->name ?? '-' }}</td>
                                    <td>{{ $browseCategory->subcategory->name ?? '-' }}</td>
                                    <td>{!! general_status($browseCategory->status) !!}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('backend.browse.category.edit', $browseCategory->id) }}"
                                                class="btn btn-primary btn-sm">
                                                <span class="mdi mdi-pencil"></span>
                                            </a>
                                            <a onclick="return confirm('Are you sure you want to delete this category?');" href="{{ route('backend.browse.category.delete', $browseCategory->id) }}"
                                                class="btn btn-danger btn-sm">
                                                <span class="mdi mdi-delete"></span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                @empty
                                <tr>
                                    <td colspan="7">No Categories Found!</td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>
                        <div style="margin-top: 20px" ;>
                            {{ $browseCategories->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.sweet_success')
@endsection

@push('scripts')
<!-- FilePond  -->
<script src="{{ asset('backend/assets/js/filepond.js') }}"></script>
<script src="{{ asset('backend/assets/js/filepond.jquery.js') }}"></script>
<script src="{{ asset('backend/assets/js/filepond-plugin-image-preview.js') }}"></script>

<script>
    $(document).ready(function() {


        // FilePond
        FilePond.registerPlugin(FilePondPluginImagePreview);
        $('.file-pond').filepond({
            storeAsFile: true,
            allowReorder: true,
            imageCropAspectRatio: '2:1',
        });


        function loadSubcategories(categoryId, selectedSubId = null) {
            $('#subcategory_id').empty().append('<option value="">Loading...</option>');
            $.ajax({
                url: "{{ url('backend/dashboard/products/get-subcategories') }}/" + categoryId,
                method: "GET",
                success: function(data) {
                    let options = '<option value="">Select Subcategory</option>';
                    data.forEach(function(sub) {
                        let selected = selectedSubId == sub.id ? 'selected' : '';
                        options += `<option value="${sub.id}" ${selected}>${sub.name}</option>`;
                    });
                    $('#subcategory_id').html(options);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    $('#subcategory_id').html('<option value="">Something went wrong</option>');
                }
            });
        }

        $('#category_id').on('change', function() {
            let catId = $(this).val();
            if (catId) loadSubcategories(catId);
            else $('#subcategory_id').empty().append('<option value="">Select Subcategory</option>');
        });

        @if(old('category_id', $editedCategory->category_id ?? false))
        loadSubcategories(
            "{{ old('category_id', $editedCategory->category_id ?? '') }}",
            "{{ old('subcategory_id', $editedCategory->subcategory_id ?? '') }}"
        );
        @endif
    });
</script>
@endpush