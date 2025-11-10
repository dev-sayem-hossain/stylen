@extends('layouts.backendlayout')
@section('title', 'Customers')
@section('css')
    <link href="{{ asset('backend/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-keytable-bs5/css/keyTable.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css')}}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-select-bs5/css/select.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('backend')
    <div class="container mt-2">
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title mb-0">Customers Datatable</h5>
                    </div><!-- end card header -->

                    <div class="card-body">
                        <div id="datatable_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table id="datatable"
                                        class="table table-bordered dt-responsive table-responsive nowrap dataTable no-footer dtr-inline"
                                        aria-describedby="datatable_info">
                                        <thead>
                                            <tr class="text-center">
                                                <th style="width: 30px;">Sl</th>
                                                <th class="sorting sorting_asc" tabindex="0" aria-controls="datatable"
                                                    rowspan="1" colspan="1" style="width: 148px;" aria-sort="ascending"
                                                    aria-label="Name: activate to sort column descending">Name</th>
                                                <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                    colspan="1" style="width: 200px;"
                                                    aria-label="Position: activate to sort column ascending">Email</th>
                                                <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                    colspan="1" style="width: 128px;"
                                                    aria-label="Office: activate to sort column ascending">Phone</th>
                                                <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                    colspan="1" style="width: 100px;"
                                                    aria-label="Age: activate to sort column ascending">Role</th>
                                                <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                    colspan="1" style="width: 54px;"
                                                    aria-label="Start date: activate to sort column ascending">Account Created At
                                                </th>
                                                @canany(['edit customers', 'delete customers'])
                                                <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                    colspan="1" style="width: 120px;"
                                                    aria-label="Salary: activate to sort column ascending">Actions</th>
                                                @endcanany
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($customers as $index=>$customer)
                                            <tr class="text-center">
                                                <td style="width: 30px;">{{ ++$index }}</td>
                                                <td class="sorting_1 dtr-control" tabindex="0">{{ $customer->name }}</td>
                                                <td>{{ $customer->email }}</td>
                                                <td>{{ $customer->phone }}</td>
                                                <td>{{ $customer->getRoleNames() }}</td>
                                                <td>{{ $customer->created_at }}</td>
                                                @canany(['edit customers', 'delete customers'])
                                                <td>
                                                    @can('edit customers')
                                                    <a href="{{ route('backend.customer.edit', $customer->id) }}" class="btn btn-primary"><span class="mdi mdi-pencil"></span></a>
                                                    @endcan
                                                    @can('delete customers')
                                                    <a href="{{ route('backend.customer.delete', $customer->id) }}" class="btn btn-danger"><span class="mdi mdi-delete"></span></a>
                                                    @endcan
                                                </td>
                                                @endcanany
                                            </tr>
                                            @empty
                                                <tr class="text-center">
                                                    <td colspan="7">No Customer Found!</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')

        <!-- Datatables js -->
        <script src="{{ asset('backend/assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>

        <!-- dataTables.bootstrap5 -->
        <script src="{{ asset('backend/assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
        <script>
    $(document).ready(function () {
        $('#datatable').DataTable();
    });
</script>

    @endpush
@endsection