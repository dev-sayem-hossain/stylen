@extends('layouts.backendlayout')
@section('title', 'Color')

@section('backend')
<div class="row m-4 mt-5">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4>{{ $editecolor ? 'Edit Color' : 'Create Color' }}</h4>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('backend.color.storeAndUpdate', $editecolor?->id ) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Name --}}
                    <div class="mb-3">
                        <label>Color Name</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $editecolor->name ?? '') }}">
                        @error('name')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Image Upload --}}
                    <!-- <div class="mb-3">
                        <label>Color Image</label>
                        <input type="file" name="image" id="imageInput" class="form-control">
                    </div> -->

                    {{-- Status (only on edit) --}}
                    @if($editecolor)
                    <div class="form-check form-switch mb-3">
                        <input name="status" class="form-check-input" type="checkbox"
                            id="flexSwitchCheckChecked"
                            {{ $editecolor->status ? 'checked' : '' }}>
                        <label class="form-check-label"
                            for="flexSwitchCheckChecked">Status</label>
                    </div>
                    @endif

                    <button class="btn btn-primary mb-3" type="submit">
                        {{ $editecolor ? 'Update' : 'Create' }}
                    </button>

                    <!--    {{-- Preview --}}
                    <div class="mb-3">
                        <label for="imageInput">
                            @if($editecolor && $editecolor->image)
                            <img id="previewImage"
                                src="{{ asset('storage/images/color/' . $editecolor->image) }}"
                                alt="Preview" style="max-width:150px;display:block;">
                            @else
                            <img id="previewImage" src="#" alt="Preview"
                                style="max-width:150px;display:none;">
                            @endif
                        </label>
                        @error('image')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div> -->
                </form>




            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="text-center">All Colors</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" width="60px">Sl.</th>
                            <!-- <th scope="col" width="70px">Image</th> -->
                            <th scope="col" class="text-start">Name</th>
                            <th scope="col" width="100px">Status</th>
                            <th scope="col" width="90px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($colors as $key => $color )
                        <tr>
                            <td>{{++$key }}</td>
                            <!--  <td class="text-start">
                                <img src="{{ asset('storage/images/color/'.$color->image) }}"
                                    alt="Current Image" width="60">
                            </td> -->
                            <td class="text-start">{{ucwords($color->name) }}</td>
                            <td>{!! general_status($color->status) !!}</td>
                            <td>
                                <a href="{{ route('backend.color.index', $color->id) }}" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">Color Not Found!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
@include('layouts.sweet_success')
{{-- jQuery Preview Script --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#imageInput').change(function() {
        const [file] = this.files;
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                $('#previewImage')
                    .attr('src', e.target.result)
                    .show();
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection