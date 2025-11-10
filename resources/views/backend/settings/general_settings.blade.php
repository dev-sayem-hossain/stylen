@extends('layouts.backendlayout')
@section('title', 'General Settings')
@section('backend')
<div class="card col-lg-8 m-auto mt-4">
    <div class="card-header">
        <h5 class="card-title text-center">General Settings</h5>
    </div>
    <div class="card-body">
        <form action="{{ Route('backend.setting.storeAnUpdate',$editSetting->id ?? null) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="mb-3 col-lg-6">
                    <label for="site_name" class="form-label">Site Name</label>
                    <input type="text" class="form-control" id="site_name" name="site_name" value="{{ old('site_name',$editSetting->site_name ?? '') }}">
                    @error('site_name')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class=" mb-3 col-lg-6">
                    <label for="site_email" class="form-label">Site Email</label>
                    <input type="text" class="form-control" id="site_email" name="site_email" value="{{ old('site_email',$editSetting->site_email ?? '') }}">
                    @error('site_email')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="mb-3 col-lg-12">
                    <label for="site_name" class="form-label">Site Description</label>
                    <textarea type="text" class="form-control" id="site_description" name="site_description">{{ old('site_description',$editSetting->site_description ?? '') }}</textarea>
                    @error('site_description')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
            <div class="row">
                <div class="mb-3 col-lg-6">
                    <label for="site_phone" class="form-label">Site Phone</label>
                    <input type="text" class="form-control" id="site_phone" name="site_phone" value="{{ old('site_phone',$editSetting->site_phone ?? '') }}">
                    @error('site_phone')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3 col-lg-6">
                    <label for="site_worktime" class="form-label">Site Worktime</label>
                    <input type="text" class="form-control" id="site_worktime" name="site_worktime" value="{{ old('site_worktime',$editSetting->site_worktime ?? '') }}">
                    @error('site_worktime')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-3 ">
                <label for="site_address" class="form-label">Site Address</label>
                <textarea type="text" class="form-control" id="site_address" name="site_address"> {{ old('site_address',$editSetting->site_address ?? '') }}</textarea>
                @error('site_address')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row">
                <div class="mb-3 col-lg-6">
                    <label for="site_logo" class="form-label">Site Logo</label>
                    <input type="file" class="form-control mb-2" id="site_logo" name="site_logo">
                    <label for="site_logo">
                        <img width="200px" src="{{ asset($editSetting->site_logo) }}" alt="{{ $editSetting->site_name }}">
                    </label>
                    @error('site_logo')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3 col-lg-6">
                    <label for="site_favicon" class="form-label">Site Icon </label>
                    <input type="file" class="form-control" id="site_favicon" name="site_favicon">
                    <label for="site_favicon">
                        <img width="100px" src="{{ asset($editSetting->site_favicon) }}" alt="{{ $editSetting->site_name }}">
                    </label>
                    @error('site_favicon')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
            <label>Site Keywords (comma separated)</label>
            <input type="text" name="site_keywords" class="form-control" value="{{ old('keywords', $editSetting->site_keywords ?? '') }}">
            </div>
            <div class="mb-3">
                <label>Meta Pixel Code</label>
                <textarea name="meta_pixel_code" class="form-control">{{ old('meta_pixel_code',  $editSetting->meta_pixel_code ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label>GTM Code</label>
                <textarea name="gtm_code" class="form-control">{{ old('gtm_code',  $editSetting->gtm_code ?? '') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@include('layouts.sweet_success')
@endsection