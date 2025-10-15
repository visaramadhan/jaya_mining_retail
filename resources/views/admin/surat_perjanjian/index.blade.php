@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{asset('assets/vendors/select2/select2.min.css')}}">
    <style>
        table {
            /* Fixed Table */
            /* table-layout: fixed; */
        }
        td {
            /* white-space: normal !important;
            word-wrap: break-word; */
        }
    </style>
@endsection
@section('content')
    <div class = "page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{route('dashboard.index')}}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="#">Layanan</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Daftar {{$title}}</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{$title}}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                <a class="btn btn-primary" href="{{route('surat-perjanjian.create')}}" target="">
                    + Tambah {{$title}}
                </a>
            </div>
        </div>
        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar {{$title}}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table class="table" id="table">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 5%;">No</th>
                                        {{-- <th class="text-center">Nama Client</th> --}}
                                        <th class="text-center" style="width: 15%;">
                                            Nomor Surat
                                        </th>
                                        <th class="text-center" style="width: 15%;">
                                            Nomor Kontak
                                        </th>
                                        <th class="text-center" style="width: 10%;">
                                            Nama Penerima
                                        </th>
                                        <th class="text-center" style="width: 10%;">
                                            Perusahaan
                                        </th>
                                        <th class="text-center" style="width: 10%;">Pekerjaan</th>
                                        <th class="text-center" style="width: 5%;">Aksi</th>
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
<script src="{{asset('assets/vendors/select2/select2.min.js')}}"></script>
<script>
    $(document).ready(function() {
        var table =
        $('#table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: true,
            orderCellsTop: true,
            fixedHeader: true,
            "order": [],
            ajax: {
                url: "{{route('surat-perjanjian.data')}}",
            },
            columns: [
                {data: 'nomor', name: 'nomor', className: 'text-center'},
                {data: 'no_surat', name: 'no_surat', className: 'text-center'},
                {data: 'no_kontrak', name: 'no_kontrak', className: 'text-center'},
                {data: 'nama_penerima', name: 'nama_penerima', orderable:true, className: 'text-center'},
                {data: 'nama_perusahaan_penerima', name: 'nama_perusahaan_penerima', orderable:true, className: 'text-center'},
                {data: 'pekerjaan', name: 'pekerjaan', orderable:true, className: 'text-center'},
                {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
            ],
            // Set Row Color
            createdRow: function(row, data, dataIndex) {
                if (data.jumlah_item == 0 && data.penawaran_id != null) {
                    $(row).addClass('bg-secondary text-dark');
                }
            },
            "drawCallback": function( settings ) {
                feather.replace();
            },
        });
    });
</script>

@endsection
