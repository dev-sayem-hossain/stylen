@extends('layouts.backendlayout')
@section('title', 'Message')
@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="{{ asset('backend/assets/css/filepond.css') }}" rel="stylesheet">
<link href="{{ asset('backend/assets/css/filepond-plugin-image-preview.css') }}" rel="stylesheet">
<link href="{{ asset('backend/assets/css/rte_theme_default.css') }}" rel="stylesheet">
@endsection

@section('backend')
<div class="card col-lg-7 m-auto mt-3">
    <div class="card-header">Update Message</div>
    <div class="card-body">

        @if(session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('backend.message.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="row my-2">
                <div class="form-group col-lg-6">
                    <label for="image">Image</label>
                    <input type="file" class="file-pond1" name="image" id="image">
                    @if(isset($messageData->image))
                    <img src="{{ asset("storage/".$messageData->image) }}" class="mt-2" width="400">
                    @endif
                    @error('image')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group col-lg-6">
                    <label for="logo">Logo</label>
                    <input type="file" class="file-pond2" name="logo" id="logo">
                    @if(isset($messageData->logo))
                    <img src="{{ asset("storage/".$messageData->logo) }}" class="mt-2" width="200">
                    @endif
                    @error('logo')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-group mt-3">
                <label for="message">Message</label>
                <textarea class="form-control" name="message" id="message" rows="4">{{ old('message', $messageData->message ?? '') }}</textarea>
                @error('message')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            @if ($messageData)
            <div class="form-check form-switch my-3">
                <input value="{{ true }}" name="status" class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" {{ $messageData?->status ? 'checked' : '' }}>
                <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
            </div>
            @endif

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('backend/assets/js/filepond.js') }}"></script>
<script src="{{ asset('backend/assets/js/filepond.jquery.js') }}"></script>
<script src="{{ asset('backend/assets/js/filepond-plugin-image-preview.js') }}"></script>
<script src="{{ asset('backend/assets/js/rte.js') }}"></script>

<script>
    $(document).ready(function() {
        let editor1 = new RichTextEditor("#message");

        FilePond.registerPlugin(FilePondPluginImagePreview);
        $('.file-pond1, .file-pond2').filepond({
            storeAsFile: true,
            allowReorder: true,
        });
    });
</script>
@endpush
@endsection