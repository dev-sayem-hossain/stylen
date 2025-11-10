@extends('layouts.backendlayout')
@section('title', 'Banners')
@section('css')
<link href="{{ asset('backend/assets/css/filepond.css') }}" rel="stylesheet">
<link href="{{ asset('backend/assets/css/filepond-plugin-image-preview.css') }}" rel="stylesheet">
<style>
    #featuredImagePreview img,
    #galleryImagesPreview img {
        max-width: 100px;
        max-height: 100px;
        object-fit: cover;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 2px;
    }

    .filepond--list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        /* ফাঁকা রাখবে */
    }

    .filepond--item {
        width: 250px !important;
        /* preview box width */
    }
</style>
@endsection
@section('backend')
<div class="card mt-3">
    <div class="card-header">
        <h5 class="card-title">Brand Image</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-6 m-auto">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="card-title">Add Image</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('backend.brand.image.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @isset($existingRecord)
                            <input type="hidden" name="id" value="{{ $existingRecord->id }}">
                            @endisset

                            {{-- Multiple Upload Field --}}
                            <label for="brandImage">Upload up to 3 images:</label>
                            <input type="file" name="brandImage[]" multiple accept="image/*" class="file-pond" />

                            @error('brandImage')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                            @error('brandImage.*')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                            @foreach ($gallaryInages as $key => $gallaryInage)
                            @php
                            $images = json_decode($gallaryInage->brand_image, true);
                            @endphp
                            @foreach ($images as $img)
                            <img src="{{ asset('storage/' . $img) }}" alt="brand image" width="200" class="me-2 mb-2">
                            @endforeach

                            @endforeach
                            @php
                            $firstImage = $gallaryInages->first();
                            @endphp

                            @if($firstImage)
                            <div class="form-check form-switch my-1">
                                <input value="1" name="status" class="form-check-input" type="checkbox" id="flexSwitchCheckChecked"
                                    {{ $firstImage->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                            </div>
                            @endif
                            
                            <button type="submit" class="btn btn-primary mt-2">
                                {{ isset($existingRecord) ? 'Update Images' : 'Upload Images' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @endsection
    @push('scripts')
    <script src="{{ asset('backend/assets/js/filepond.js') }}"></script>
    <script src="{{ asset('backend/assets/js/filepond.jquery.js') }}"></script>
    <script src="{{ asset('backend/assets/js/filepond-plugin-image-preview.js') }}"></script>
    <script>
        FilePond.registerPlugin(FilePondPluginImagePreview);
        $('.file-pond').filepond({
            storeAsFile: true,
            allowReorder: true,
            imageCropAspectRatio: '2:1',
        });
    </script>
    @endpush