@extends('layouts.backendlayout')
@section('title', 'Products Reviews')
@section('css')
<link href="{{ asset('backend/assets/css/filepond.css') }}" rel="stylesheet">
<link href="{{ asset('backend/assets/css/filepond-plugin-image-preview.css') }}" rel="stylesheet">
@endsection
@section('backend')
<div class="card mt-3">
    <div class="card-body">
        <div class="card shadow col-lg-11 m-auto">
            <form action="{{ route('backend.section.store',$editedSection?->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h5 class="card-title"> Add Section</h5>
                        </div>
                        <div class="col-lg-6 text-end">
                            <button type="submit" class="btn btn-primary">{{$editedSection ? 'Update Section' :'Add Section'}}</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Section Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Section Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $editedSection->title ?? '') }}" class="form-control">
                        @error('title')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <!-- Desktop Image -->
                            <div class="mb-3">
                                <label for="banner1" class="form-label">Desktop Image (400 x 510)</label>
                                <input type="file" name="banner1" id="banner1" class="file-pond1">
                                @if(isset($editedSection) && $editedSection->banner1)
                                <img data-src="{{ asset('storage/' . $editedSection->banner1) }}" alt="banner-image" class="img-fluid mt-2 lazy" width="100">
                                @endif
                                @error('banner1')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <!-- Mobile Image -->
                            <div class="mb-3">
                                <label for="banner2" class="form-label">Mobile Image (2518 x 1078)</label>
                                <input type="file" name="banner2" id="banner2" class="file-pond2">
                                @if(isset($editedSection) && $editedSection->banner2)
                                <img data-src="{{ asset('storage/' . $editedSection->banner2) }}" alt="banner-image" class="img-fluid mt-2 lazy" width="100">
                                @endif
                                @error('banner2')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <!-- Position -->
                            <div class="mb-3">
                                <label for="position" class="form-label">Position</label>
                                <select name="position" id="position" class="form-control" required>
                                    @foreach(['top', 'middle', 'bottom'] as $option)
                                    <option value="{{ $option }}" {{ old('position', $editedSection->position ?? '') == $option ? 'selected' : '' }}>
                                        {{ ucfirst($option) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label for="image_position" class="form-label">Image Position</label>
                            <select name="image_position" class="form-control" required>
                                @foreach(['left' => 'Image Left', 'right' => 'Image Right'] as $value => $label)
                                <option value="{{ $value }}" {{ old('image_position', $editedSection->image_position ?? '') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Products Multi-select -->
                    <div class="mb-3">
                        <label class="form-label">Select Products</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach($products as $product)
                            @php
                            $selectedProducts = old('product_ids', $editedSection?->products->pluck('id')->toArray() ?? []);
                            @endphp
                            <div class="card" style="width: 120px; cursor: pointer;">
                                <div class="card-body p-2 d-flex flex-column align-items-center">
                                    <input
                                        type="checkbox"
                                        name="product_ids[]"
                                        value="{{ $product->id }}"
                                        id="product_{{ $product->id }}"
                                        class="form-check-input mb-2"
                                        style="width: 20px; height: 20px;"
                                        {{ in_array($product->id, $selectedProducts) ? 'checked' : '' }}>
                                    <label for="product_{{ $product->id }}" class="d-flex flex-column align-items-center mb-0" style="cursor: pointer;">
                                        <img class="lazy"
                                            data-src="{{ asset('storage/' . ($product->firstImage->featured_image ?? 'default.png')) }}"
                                            alt="{{ $product->name }}"
                                            style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; margin-bottom: 5px;">
                                        <span style="font-size: 14px; text-align: center;">{{ $product->name }}</span>
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    @if (isset($editedSection))
                    <div class="form-check form-switch mt-2">
                        <input type="checkbox" class="form-check-input" name="status" value="1"
                            id="flexSwitchCheckChecked"
                            {{ $editedSection->status  ? 'checked' : '' }}>
                        <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                    </div>
                    @endif
                </div>

                <div style="margin-top: 20px; margin-right:10px;">
                    {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
                </div>

            </form>
        </div>

        <div class="card shadow mt-4">
            <div class="card-header">
                <h5 class="text-center">All Image Section</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th width="50px" scope="col">Sl.</th>
                            <th scope="col">Desktop Image</th>
                            <th scope="col">Title</th>
                            <th scope="col">Mobile Image</th>
                            <th scope="col">Position</th>
                            <th scope="col">Status</th>
                            <th width="50px" scope="col" width="150px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($allSections as $key=>$section )
                        <tr>
                            <td>{{ ++$key }}</td>

                            <td>
                                <img src="{{ asset('storage/' . $section->banner1) }}" alt="" width="100">

                            </td>
                            <td>
                                <img src="{{ asset('storage/' . $section->banner2) }}" alt="" width="100">

                            </td>
                            <td>{{ $section->title}}</td>
                            <td>{{ $section->position}}</td>
                            <td>{!! general_status($section->status) !!}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('backend.section.index',$section->id) }}" class="btn btn-primary btn-sm">
                                        <span class="mdi mdi-pencil"></span>
                                    </a>
                                    <a onclick="return confirm('Are you sure you want to delete this Review?');" href="{{ route('backend.section.delete',$section->id) }}" class="btn btn-danger btn-sm">
                                        <span class="mdi mdi-delete"></span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">No Found!</td>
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

@push('scripts')
<!-- FilePond  -->
<script src="{{ asset('backend/assets/js/filepond.js') }}"></script>
<script src="{{ asset('backend/assets/js/filepond.jquery.js') }}"></script>
<script src="{{ asset('backend/assets/js/filepond-plugin-image-preview.js') }}"></script>
<script>
    // FilePond
    FilePond.registerPlugin(FilePondPluginImagePreview);
    $('.file-pond1,.file-pond2').filepond({
        storeAsFile: true,
        allowReorder: true,
        imageCropAspectRatio: '2:1',
    });
</script>
@endpush