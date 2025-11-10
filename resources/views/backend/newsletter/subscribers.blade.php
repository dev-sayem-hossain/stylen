@extends('layouts.backendlayout')
@section('title', 'Subscriders')
@section('backend')
<div class="card col-6 m-auto mt-5">
    <div class="card-header">
        <h5 class="text-center">All Subscribers</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Sl.</th>
                    <th class="text-centre" scope="col">Email</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($emails as $key=>$email )
                <tr>
                    <td>{{ ++$key }}</td>
                    <td class="text-start">{{$email->email }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">No Email Found!</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection