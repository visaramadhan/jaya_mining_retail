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
                    <a href="#">Layanan</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Daftar {{ $title }}</li>
            </ol>
        </nav>
        {{-- Deklarasi Status PKP --}}
        <input type="hidden" name="status_pkp" id="status_pkp" value=" {{ $status_pkp === 'perusahaan' ? 1 : 0 }} ">
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
            </div>
        </div>
        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar {{ $title }}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table class="table" id="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>No Transaksi</th>
                                        <th>Kategori</th>
                                        <th>Serial Number</th>
                                        <th>Tipe</th>
                                        <th>Brand</th>
                                        <th>Harga</th>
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
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            var status_pkp = $('#status_pkp').val();
            var tipe_identitas = "";
            @if($status_pkp == "mitra")
                tipe_identitas = 'Mitra Jaya Survey Indonesia';
            @endif
            $('#table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: true,
                "order": [],
                ajax: {
                    url: "{{route('service-kalibrasi.barang-kalibrasi.data')}}",
                    data: function(d) {
                      d.status_pkp = status_pkp;
                      d.tipe_identitas = tipe_identitas;
                    },
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                    {data: 'no_transaksi', name: 'no_transaksi', className: 'text-center'},
                    {data: 'kategori', name: 'kategori', className: 'text-center'},
                    {data: 'serial_number', name: 'serial_number', className: 'text-center'},
                    {data: 'tipe', name: 'tipe', className: 'text-center'},
                    {data: 'brand', name: 'brand', className: 'text-center'},
                    {data: 'harga', name: 'harga', className: 'text-center'},
                    {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
                ],
                // Buat call icon datafeather
                "drawCallback": function( settings ) {
                    feather.replace();
                },
            });
        });
    </script>
@endsection
