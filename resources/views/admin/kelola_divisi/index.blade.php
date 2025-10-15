@extends('admin.layouts.global')
@section('style')
    <style>
        /* .kecil{
            max-width: 500px !important;
            white-space: normal !important;
            width: 100%;
        } */
    </style>
@endsection
@section('content')
    <div class = "page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{route('dashboard.index')}}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Daftar {{$title}}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{$title}}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                {{-- <a class="btn btn-success mx-2" href="{{route('customer.export')}}" target="_blank">
                    Export
                </a> --}}
                <a href="{{route('kelola-divisi.create')}}" class="btn btn-primary" target="_blank">
                    + Tambah {{$title}}
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar {{$title}}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table id="table" class="table w-100">
                                <thead>
                                    <tr>
                                        <th class="p-1 text-center">No</th>
                                        <th class="p-2 text-center">Nama Divisi</th>
                                        <th class="p-2 text-center">Kode RFP PKP</th>
                                        <th class="p-2 text-center">Kode RFP Non PKP</th>
                                        <th class="p-1 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($divisis as $key => $divisi)
                                        <tr class="text-center">
                                            <td>
                                                {{ $key + 1 }}
                                            </td>
                                            <td>
                                                {{ $divisi->nama }}
                                            </td>
                                            <td>
                                                {{ $divisi->kode_rfp_reimburse->kode_rfp_pkp ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $divisi->kode_rfp_reimburse->kode_rfp_non_pkp ?? '-' }}
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ route('kelola-divisi.edit', $divisi->id) }}"
                                                        class="btn btn-warning btn-sm mx-1" title="Edit">
                                                        <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                                                    </a>
                                                    <form action="{{ route('kelola-divisi.destroy', $divisi->id) }}"
                                                        method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm mx-1"
                                                            title="Hapus">
                                                            <i class="link-icon" height="19" width="19" data-feather="delete"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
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
            scrollX: true,
        });
    });
</script>

@endsection
