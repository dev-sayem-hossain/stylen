@extends('layouts.backendlayout')
@section('title', 'Products Reviews')
@section('backend')

<div class="card mt-2">

    <div class="card-header">
        <div class="card-title">videos</div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="card-title">Add Video</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{route('backend.videos.store',$editVideo?->id) }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input name="title" type="text" id="title" placeholder="Enter a title" class="form-control" value="{{ old('title',$editVideo?->title) }}">
                            </div>
                            <div class="form-group my-3">
                                <label for="video">Video URL</label>
                                <input name="video" type="url" id="video" placeholder="Enter a video" class="form-control" value="{{ old('video',$editVideo?->video) }}">
                            </div>

                            @if ($editVideo)
                            <div class="form-check form-switch mb-2">
                                <input value="{{ true }}" name="status" class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" {{ $editVideo?->status  ? 'checked' : '' }}>
                                <label for="flexSwitchCheckChecked">Status</label>
                            </div>
                            @endif

                            <button class="btn btn-primary">Update</button>
                        </form>

                    </div>
                </div>
            </div>
            <div class=" col-lg-8">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="text-center">All Videos</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Sl.</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Video</th>
                                    <th scope="col" width="150px">Status</th>
                                    <th scope="col" width="150px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($videos as $key=>$video )
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{$video->title }}</td>
                                    @php
                                    if (!function_exists('getYoutubeEmbedUrl')) {
                                    function getYoutubeEmbedUrl($url) {
                                    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^\&\?\/]+)/', $url, $id);
                                    return isset($id[1]) ? 'https://www.youtube.com/embed/' . $id[1] : null;
                                    }
                                    }
                                    @endphp

                                    <td>
                                        @php $embedUrl = getYoutubeEmbedUrl($video->video); @endphp

                                        @if($embedUrl)
                                        <iframe width="300" height="200"
                                            src="{{ $embedUrl }}"
                                            title="YouTube video player"
                                            frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen
                                            onerror="this.parentElement.innerHTML = '<span class=\'text-danger\'>Video embed failed</span>';">
                                        </iframe>
                                        @else
                                        <span class="text-danger">Invalid YouTube URL</span>
                                        @endif
                                    </td>
                                    <td>{!! general_status($video->status) !!}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a class="btn btn-primary btn-sm" href="{{ route('backend.videos.index',$video->id) }}">
                                                <span class="mdi mdi-pencil"></span>
                                            </a>
                                            <a class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this Review?');" href="{{ route('backend.videos.delete',$video->id) }}">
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
    </div>

    @include('layouts.sweet_success')
    @endsection