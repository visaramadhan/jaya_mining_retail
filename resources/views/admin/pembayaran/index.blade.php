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
                <button class="btn btn-success mx-2" id="btn-export" href="{{route('pembayaran.report_pembayaran', $status_pkp)}}">
                    Export
                </button>
            </div>
        </div>
        {{-- Filter Tahun --}}
        <div class="mb-4 w-50">
            <div class="row">
                <div class="col-lg-6 col-sm-12">
                    <label class="ms-1 fw-bold" for="tgl_awal">Pilih Tanggal Awal</label>
                    <input type="date" name="tgl_awal" id="tgl_awal" class="form-control">
                </div>
                <div class="col-lg-6 col-sm-12">
                    <label class="ms-1 fw-bold" for="tgl_akhir">Pilih Tanggal Akhir</label>
                    <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control">
                </div>
            </div>
        </div>
        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar {{ $title }}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-pembayaran">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">No Invoices</th>
                                        <th class="text-center">
                                            Nama Customer
                                        </th>
                                        <th class="text-center">
                                            Nama Perusahaan
                                        </th>
                                        <th class="text-center">
                                            Tanggal Pembayaran
                                        </th>
                                        <th class="text-center">
                                            Tanggal Jatuh Tempo

                                        </th>
                                        <th class="text-center">Total Pembayaran</th>
                                        <th class="text-center">Sisa Hari</th>
                                        <th class="text-center">
                                            Status Pembayaran
                                        </th>
                                        <th class="text-center">
                                            Status Invoices
                                        </th>
                                        @if (auth()->user()->is_finance == 1 || auth()->user()->is_super_admin == 1)
                                        <th class="text-center">Aksi</th>
                                        @endif
                                    </tr>
                                    <tr class="filters">
                                        <th></th>
                                        <th></th>
                                        <th>
                                            <select name="customer_pembayaran_filter" id="customer_pembayaran_filter" class="form-control select2 customer_pembayaran_filter" multiple="">

                                            </select>
                                        </th>
                                        <th>
                                            <select name="perusahaan_pembayaran_filter" id="perusahaan_pembayaran_filter" class="form-control select2 perusahaan_pembayaran_filter" multiple="">

                                            </select>
                                        </th>
                                        <th>
                                            <input type="month" name="tgl_pembayaran_filter" id="tgl_pembayaran_filter" class="form-control">
                                        </th>
                                        <th>
                                            <input type="month" name="tgl_jatuh_tempo_filter" id="tgl_jatuh_tempo_filter" class="form-control">
                                        </th>
                                        <th></th>
                                        <th></th>
                                        <th>
                                            <select name="status_pembayaran" id="status_pembayaran_filter" class="form-control select2">
                                                <option value="" disabled selected>Pilih Status</option>
                                                <option value="0">Belum Lunas</option>
                                                <option value="1">Lunas</option>
                                            </select>
                                        </th>
                                        <th>
                                            <select name="status_invoice" id="status_invoice_filter" class="form-control select2">
                                                <option value="" disabled selected>Pilih Status</option>
                                                <option value="0">Proses</option>
                                                <option value="1">Selesai</option>
                                                <option value="2">Gagal</option>
                                            </select>
                                        </th>
                                        @if (auth()->user()->is_finance == 1 || auth()->user()->is_super_admin == 1)
                                        <th></th>
                                        @endif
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
            // Filter Tahun
            $('#filter_tahun').select2({
                placeholder: 'Pilih Tahun',
            });

            var tahun;
            $('#filter_tahun').change(function() {
                tahun = $(this).val();
                table_pembayaran.draw();
            });

             // Tanggal Awal
            var tgl_awal;
            $('#tgl_awal').change(function() {
                tgl_awal = $(this).val();
                table.draw();
            });

            // Tanggal Akhir
            var tgl_akhir;
            $('#tgl_akhir').change(function() {
                tgl_akhir = $(this).val();
                table.draw();
            });

            // Filter Table
            var status_pkp = $('#status_pkp').val();

            // Filter table pembayaran
            $('#customer_pembayaran_filter').select2({
                placeholder: 'Pilih Nama Customer',
                // Ajax Get Data Customer
                ajax: {
                    url: "{{route('select2.data_customer')}}",
                    dataType: 'json',
                    type: 'GET',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    text: item.nama_customer,
                                    id: item.id
                                }
                            })
                        }
                    },
                }
            });

            $('#perusahaan_pembayaran_filter').select2({
                placeholder: 'Pilih Nama Perusahaan',
                // Ajax Get Data perusahaan
                ajax: {
                    url: "{{route('select2.data_perusahaan')}}",
                    dataType: 'json',
                    type: 'GET',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    text: item.nama_perusahaan,
                                    id: item.nama_perusahaan
                                }
                            })
                        }
                    },
                }
            });

            var customer_pembayaran_filter;
            $('#customer_pembayaran_filter').change(function() {
                //
                customer_pembayaran_filter = $(this).val();
                table_pembayaran.draw();
            })

            var perusahaan_pembayaran_filter;
            $('#perusahaan_pembayaran_filter').change(function() {
                //
                perusahaan_pembayaran_filter = $(this).val();
                table_pembayaran.draw();
            })

            var tgl_pembayaran_filter;
            $('#tgl_pembayaran_filter').change(function() {
                //
                tgl_pembayaran_filter = $(this).val();
                table_pembayaran.draw();
            })

            var tgl_jatuh_tempo_filter;
            $('#tgl_jatuh_tempo_filter').change(function() {
                //
                tgl_jatuh_tempo_filter = $(this).val();
                table_pembayaran.draw();
            })

            var status_pembayaran_filter;
            $('#status_pembayaran_filter').change(function() {
                //
                status_pembayaran_filter = $(this).val();
                table_pembayaran.draw();
            })

            var status_invoice_filter;
            $('#status_invoice_filter').change(function() {
                //
                status_invoice_filter = $(this).val();
                table_pembayaran.draw();
            })

            var table_pembayaran =
            $('#table-pembayaran').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: true,
                orderCellsTop: true,
                fixedHeader: true,
                ajax: {
                    url: "{{route('pembayaran.data')}}",
                    data: function(d) {
                        d.customer_id = customer_pembayaran_filter;
                        d.nama_perusahaan = perusahaan_pembayaran_filter;
                        d.tgl_pembayaran = tgl_pembayaran_filter;
                        d.tgl_jatuh_tempo = tgl_jatuh_tempo_filter;
                        d.status_pembayaran = status_pembayaran_filter;
                        d.status_invoice = status_invoice_filter;
                        d.status_pkp = status_pkp;
                        d.tahun = tahun;
                        d.tgl_awal = tgl_awal;
                        d.tgl_akhir = tgl_akhir;
                    },
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                    {data: 'no_invoice', name: 'no_invoice', className: 'text-center'},
                    {data: 'nama_customer', name: 'nama_customer', className: 'text-center'},
                    {data: 'nama_perusahaan', name: 'nama_perusahaan', className: 'text-center'},
                    {data: 'tgl_pembayaran', name: 'tgl_pembayaran', orderable: false, className: 'text-center'},
                    {data: 'tgl_jatuh_tempo', name: 'tgl_jatuh_tempo', orderable: false, className: 'text-center'},
                    {data: 'total_pembayaran', name: 'total_pembayaran', orderable: false, className: 'text-center'},
                    {data: null, render: function(data, type, row) {
                        if (row.status_pembayaran == 1 || row.status_invoice == 1 || row.status_invoice == 2) {
                            return '<span class="badge bg-success">-</span>';
                        }
                        if (row.status_pembayaran == 0 && row.status_invoice == 0) {
                            if (row.sisa_hari <= 0) {
                                return '<span class="badge bg-danger">'+ row.sisa_hari +'</span>';
                            } else if (row.sisa_hari <= 30) {
                                return '<span class="badge bg-warning">'+ row.sisa_hari +'</span>';
                            } else if (row.sisa_hari > 30) {
                                return '<span class="badge bg-primary">'+ row.sisa_hari +'</span>';
                            }
                        }
                    }, className: 'text-center'},
                    {data: null, render: function(data, type, row) {
                        if (row.status_pembayaran == 0) {
                            return '<span class="badge bg-danger">Belum Lunas</span>';
                        } else if (row.status_pembayaran == 1) {
                            return '<span class="badge bg-success">Lunas</span>';
                        }
                    }, orderable: false, className: 'text-center'},
                    {data: null, render: function(data, type, row) {
                        if (row.status_invoice == 0) {
                            return '<span class="badge bg-warning">Proses</span>';
                        } else if (row.status_invoice == 1) {
                            return '<span class="badge bg-success">Selesai</span>';
                        } else if (row.status_invoice == 2) {
                            return '<span class="badge bg-danger">Gagal</span>';
                        }
                    }, orderable: false, className: 'text-center'},
                    @if (auth()->user()->is_finance == 1 || auth()->user()->is_super_admin == 1)
                    {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
                    @endif
                ],
                "drawCallback": function( settings ) {
                    feather.replace();
                },
            });

            $(document).on('click', '#btn-export', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        tgl_awal: tgl_awal,
                        tgl_akhir: tgl_akhir,
                        _token: "{{ csrf_token() }}"
                    },
                    xhrFields: {
                        responseType: 'blob',
                    },
                    success: function(response, status, xhr) {
                            // Extract filename from Content-Disposition header
                            var disposition = xhr.getResponseHeader('Content-Disposition');
                            var filename = "report.xlsx"; // Default filename

                            if (disposition && disposition.indexOf('filename=') !== -1) {
                                var filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
                                var matches = filenameRegex.exec(disposition);
                                if (matches != null && matches[1]) {
                                    filename = matches[1].replace(/['"]/g, '');
                                }
                            }

                            // Create a download link
                            var blob = new Blob([response]);
                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = filename;  // Use dynamic filename
                            link.click();
                        },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: "Error",
                            text: "Error generate report!: " + error,
                            icon: "error",
                            button: "OK",
                        });
                        // alert('Error generating report: ' + error);
                    }
                })
            });
        });
    </script>
@endsection
