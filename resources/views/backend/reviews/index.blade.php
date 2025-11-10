@extends('layouts.backendlayout')
@section('title', 'Products Reviews')
@section('backend')
<div class="card">
    <div class="card-header">
        <h5 class="text-center">All Reviews</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th width="50px" scope="col">Sl.</th>
                    <th width="150px" scope="col">Product Image</th>
                    <th scope="col" class="text-start">Product Name</th>
                    <th scope="col">User Name</th>
                    <th scope="col">Review</th>
                    @can('delete reviews')
                    <th scope="col" width="150px">Action</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $key=>$review )
                <tr>
                    <td>{{ ++$key }}</td>
                    <td>
                        <img width="80px" src="{{ asset('storage/' . $review->product->firstImage->featured_image) }}" alt="">
                    </td>

                    <td width="300px" class="text-start">{{$review->product->name }}</td>
                    <td width="200px">{{$review->user->name }}</td>
                    <td>{{$review->review_txt }}</td>
                    @can('delete reviews')
                    <td width="50px">
                        <a onclick="return confirm('Are you sure you want to delete this Review?');" href="{{ route('backend.review.delete',$review->id) }}" class="btn btn-danger btn-sm">
                            <span class="mdi mdi-delete"></span>
                        </a>
                    </td>
                    @endcan

                </tr>
                @empty
                <tr>
                    <td colspan="6">Not Product Found!</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection