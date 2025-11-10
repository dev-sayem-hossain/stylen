@extends('layouts.backendlayout')
@section('title', 'Size')

@section('backend')
<div class="row m-4 mt-5">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4>{{ $editeSize ? 'Edit Size' : 'Create Size' }}</h4>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('backend.size.storeAndUpdate', $editeSize?->id )}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Size Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $editeSize->name ?? old('name') }}">
                        @error('name')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($editeSize)
                    <div class="form-check form-switch mb-2">
                        <input value="{{ true }}" name="status" class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" {{ $editeSize?->status ? 'checked' : '' }}>
                        <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                    </div>
                    @endif
                    <button class="btn btn-primary" type="submit">{{ $editeSize ? 'Update' : 'Create' }}</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">


        <div class="card">
            <div class="card-header">
                <h5 class="text-center">All Sizes</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" width="60px">Sl.</th>
                            <th scope="col" class="text-start">Name</th>
                            <th scope="col" width="100px">Status</th>
                            <th scope="col" width="90px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sizes as $key => $size )
                        <tr>
                            <td>{{++$key }}</td>
                            <td class="text-start">{{strtoupper($size->name) }}</td>
                            <td>{!! general_status($size->status) !!}</td>
                            <td>
                                <a href="{{ route('backend.size.index', $size->id) }}" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">Size Not Found!</td>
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