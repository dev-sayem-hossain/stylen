@extends('layouts.backendlayout')
@section('title', 'Roles')
@section('css')
    <link href="{{ asset('backend/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css')}}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-keytable-bs5/css/keyTable.bootstrap5.min.css')}}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css')}}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-select-bs5/css/select.bootstrap5.min.css')}}" rel="stylesheet"
        type="text/css" />
@endsection
@section('backend')
    <div class="container mt-2">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-end">
                    @can('create roles')
                    <a href="{{ route('backend.customer.role') }}" class="btn btn-primary mb-2">Add Roles</a>
                    @endcan
                </div>
                <div class="card">
                    <div class="card-header">Role Management</div>
                    <div class="card-body">
                        <div id="datatable_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table id="datatable"
                                        class="table table-bordered dt-responsive table-responsive nowrap dataTable no-footer dtr-inline"
                                        aria-describedby="datatable_info">
                                        <thead>
                                            <tr class="text-center">
                                                <th style="width: 20px;">Sl</th>
                                                <th class="sorting sorting_asc" tabindex="0" aria-controls="datatable"
                                                    rowspan="1" colspan="1" style="width: 80px;" aria-sort="ascending"
                                                    aria-label="Name: activate to sort column descending">Role Name</th>
                                                <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                    colspan="1" style="width: 300px;"
                                                    aria-label="Age: activate to sort column ascending">Permission</th>
                                                <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                    colspan="1" style="width: 120px;"
                                                    aria-label="Salary: activate to sort column ascending">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($roles as $index => $role)
                                                <tr class="text-center">
                                                    <td style="width: 30px;">{{ ++$index }}</td>
                                                    <td class="sorting_1 dtr-control" tabindex="0">{{ $role->name }}</td>
                                                    <td style="white-space: normal; word-wrap: break-word;">
                                                        <div class="d-flex flex-wrap gap-1 justify-content-center">
                                                            @forelse ($role->permissions as $permission)
                                                                <span class="badge bg-success">{{ $permission->name }}</span>
                                                            @empty
                                                                <span class="text-danger">No Permissions</span>
                                                            @endforelse
                                                        </div>
                                                    </td>

                                                    @php
                                                     $protectedRoles = ['admin', 'customer'];
                                                    @endphp


                                                    @if (in_array(strtolower($role->name), $protectedRoles))
                                                        <td>Protected Role</td>
                                                        @else
                                                        <td>
                                                            @can('edit roles')
                                                            <a href="{{ route('backend.customer.edit.role', $role->id) }}" class="btn btn-primary"><span
                                                            class="mdi mdi-pencil"></span></a>
                                                            @endcan
                                                            @can('delete roles')
                                                            <a href="{{ route('backend.customer.delete.role', $role->id) }}" class="btn btn-danger"><span
                                                            class="mdi mdi-delete"></span></a>
                                                            @endcan
                                                            @can('assign roles')
                                                            <a href="{{ route('update.permission', $role->id) }}" class="btn btn-warning"><span
                                                            class="mdi mdi-shield-account"></span></a>
                                                            @endcan
                                                        </td>
                                                    @endif
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4">No Role Found !</td>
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