@extends('admin.layouts.global')
@section('content')
    <div class = "page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard.index') }}">Dashboard</a>
                </li>
                {{-- <li class="breadcrumb-item">
                    <a href="#">Users</a>
                </li> --}}
                <li class="breadcrumb-item active" aria-current="page">Kelola User</li>
            </ol>
        </nav>

        <div class="flex-wrap d-flex justify-content-between align-items-center grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">Data User</h4>
            </div>
            <div class="flex-wrap d-flex align-items-center text-nowrap">
                <a href="{{ route('kelola-user.create') }}" class="btn btn-primary">
                    + Tambah Data Users
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar User</h6>
                        <p class="mb-3 text-muted"></p>
                        @if(session('deactivate'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('deactivate') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button>
                            </div>
                        @endif
                        <div class="table-responsive">
                            <table id="table" class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('script')

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: true,
            ajax: "{{route('kelola-user.data')}}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'name', name: 'name', className: 'text-center'},
                {data: 'username', name: 'username', className: 'text-center'},
                {data: 'email', name: 'email', className: 'text-center'},
                {data: 'role', name: 'role', className: 'text-center'},
                {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
            ],
            "drawCallback": function( settings ) {
                feather.replace();
            },
        });
    })
</script>

@endsection
