@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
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
                    <a href="{{ route('dashboard.index') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="#">Dokumen</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Daftar {{ $title }}</li>
            </ol>
        </nav>
        {{-- Deklarasi Status PKP --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                <a class="btn btn-success mx-2" href="{{ route('purchasing-order.export') }}" target="">
                    Export Excel
                </a>
                <a class="btn btn-primary" href="{{ route('purchasing-order.create') }}" target="">
                    + Tambah {{ $title }}
                </a>
            </div>
        </div>
        {{-- Filter Tahun --}}
        {{-- <div class="mb-4 w-50">
            <label class="ms-1 fw-bold" for="filter_tahun">Filter Tahun</label>
            <select name="filter_tahun" id="filter_tahun" class="form-control select2"
                required>
                <option value="" disabled selected>Pilih Tahun</option>
                @for($i=2022; $i<=date('Y'); $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div> --}}
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar {{ $title }}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table class="table" id="table" style="min-width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            Nomor PO
                                        </th>
                                        <th class="text-center">
                                            Nama Vendor
                                        </th>
                                        <th class="text-center">
                                            Tanggal PO
                                        </th>
                                        <th class="text-center">Tanggal Pengiriman</th>
                                        <th class="text-center">Status PO</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Jumlah Dibayar</th>
                                        <th class="text-center">Sisa</th>
                                        <th class="text-center">Dibuat Oleh</th>
                                        <th class="text-center">Diupdate Oleh</th>
                                        <th class="text-center">Aksi</th>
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
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Filter Table
            // Tahun

            var table =
                $('#table').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    orderCellsTop: true,
                    scrollX: true,
                    "order": [],
                    // "autoWidth": false,
                    ajax: {
                        url: "{{ route('purchasing-order.data') }}",
                    },
                    columns: [
                        {
                            data: 'no_po',
                            name: 'no_po',
                            className: 'text-center'
                        },
                        {
                            data: 'nama_vendor',
                            name: 'nama_vendor',
                            className: 'text-center'
                        },
                        {
                            data: 'tgl_po',
                            name: 'tgl_po',
                            className: 'text-center'
                        },
                        {
                            data: 'tgl_pengiriman',
                            name: 'tgl_pengiriman',
                            orderable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'status_po',
                            name: 'status_po',
                            orderable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'total',
                            name: 'total',
                            orderable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'jumlah_dibayar',
                            name: 'jumlah_dibayar',
                            orderable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'sisa',
                            name: 'sisa',
                            orderable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'created_by',
                            name: 'created_by',
                            className: 'text-center'
                        },
                        {
                            data: 'updated_by',
                            name: 'updated_by',
                            className: 'text-center'
                        },
                        {
                            data: 'Aksi',
                            name: 'Aksi',
                            className: 'text-center',
                            orderable: false,
                            searchable: false
                        },
                    ],
                    // Buat call icon datafeather
                    "drawCallback": function( settings ) {
                        feather.replace();
                    },
                });
        });
    </script>
@endsection
