@extends('layouts.backendlayout')
@section('title', 'Banners')

@section('css')
<link href="{{ asset('backend/assets/css/filepond.css') }}" rel="stylesheet">
<link href="{{ asset('backend/assets/css/filepond-plugin-image-preview.css') }}" rel="stylesheet">
@endsection
@section('backend')
        <div class="card mt-3">
            <div class="card-body ">
                <div class="card shadow">
                    <div class="card-header">Add Banner</div>
                    <div class="card-body">
                        <form action="{{ route('backend.banners.store', $editBanner->id ?? '') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <label class="form-label fw-semibold">Banner Image</label>
                                    <input type="file" name="image" class="file-pond" onchange="previewBannerImage(event)">
                                    <img id="bannerPreview" src="{{ isset($editBanner) ? asset('storage/' . $editBanner->image) : '' }}"
                                        class="mt-2"
                                        style="{{ isset($editBanner) ? 'display:block;' : 'display:none;' }} max-width: 300px; border: 1px solid #ccc; padding: 5px;" />
                                    @error('image')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label class="form-label fw-semibold mt-3">Redirect Link</label>
                                    <input type="text" name="link" class="form-control" value="{{ old('link', $editBanner->link ?? '') }}"
                                        placeholder="Enter Redirect Link">
                                    @error('link')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            @if(isset($editBanner))
                                <label class="form-label fw-semibold mt-3">Status</label>
                                <select name="status" class="form-select">
                                    <option value="1" {{ $editBanner->status ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ !$editBanner->status ? 'selected' : '' }}>Inactive</option>
                                </select>
                            @endif
                            <button type="submit" class="btn btn-primary mt-3">
                                {{ isset($editBanner) ? 'Update' : 'Submit' }}
                            </button>
                            @if(isset($editBanner))
                                <a href="{{ route('backend.banners.index') }}" class="btn btn-secondary mt-3 ms-2">Cancel</a>
                            @endif
                        </form>
                    </div>
                </div>
                <div class="card shadow">
                    <div class="card-header">All Banners</div>
                    <div class="card-body">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>#</th>
                                    <th>Banner</th>
                                    <th>Redirect Link</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($banners as $index => $banner)
                                    <tr class="text-center">
                                        <td>{{ ++$index }}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $banner->image) }}" alt="Banner"
                                                class="img-thumbnail rounded" style="width: 100px; height: auto;">
                                        </td>
                                        <td>
                                            <a href="{{ $banner->link }}" target="_blank" class="text-decoration-underline">
                                                {{ Str::limit($banner->link, 40) }}
                                            </a>
                                        </td>
                                        <td>
                                            @if ($banner->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('backend.banners.edit', $banner->id) }}" class="btn btn-sm btn-primary"
                                                    title="Edit Banner">
                                                    <span class="mdi mdi-pencil"></span>
                                                </a>
                                                <a onclick="return confirm('Are you sure you want to delete this category?');" href="{{ route('backend.banners.delete', $banner->id) }}"
                                                    class="btn btn-sm btn-danger" title="Delete Banner">
                                                    <span class="mdi mdi-delete"></span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="text-center">
                                        <td colspan="5">No Banners Found!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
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
        storeAsFile:true,
        allowReorder:true,
        
    });

        function previewBannerImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('bannerPreview');

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
@endpush