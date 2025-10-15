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
                <button class="btn btn-success mx-2" id="btn-export" href="{{route('jual.report_jual', ['id' => 'full', 'status_pkp' => $status_pkp])}}">
                    Export
                </button>
                <a class="btn btn-primary" href="{{ route('jual.create', $status_pkp) }}" target="">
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
                            <table class="table" id="table">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 5%;">No</th>
                                        {{-- <th class="text-center">Nama Client</th> --}}
                                        <th class="text-center" style="width: 15%;">
                                            Nama Customer
                                        </th>
                                        <th class="text-center" style="width: 15%;">
                                            Nama Perusahaan
                                        </th>
                                        <th class="text-center" style="width: 10%;">
                                            Tanggal Pembelian
                                        </th>
                                        <th class="text-center" style="width: 10%;">Total Pembayaran</th>
                                        <th class="text-center" style="width: 10%;">
                                            Status Transaksi
                                        </th>
                                        <th class="text-center" style="width: 10%;">Dibuat Oleh</th>
                                        <th class="text-center" style="width: 10%;">Diupdate Oleh</th>
                                        <th class="text-center" style="width: 10%;">Sales</th>
                                        <th class="text-center" style="width: 5%;">Aksi</th>
                                    </tr>
                                    <tr class="filters">
                                        <th></th>
                                        <th class="text-center">
                                            <select name="customer_filter" id="customer_filter" class="form-control select2"
                                                multiple="">

                                            </select>
                                        </th>
                                        <th class="text-center">
                                            <select name="perusahaan_filter" id="perusahaan_filter"
                                                class="form-control select2" multiple="">

                                            </select>
                                        </th>
                                        <th class="text-center">
                                            <input type="month" name="tgl_pembelian" id="tgl_pembelian_filter"
                                                class="form-control">
                                        </th>
                                        <th></th>
                                        <th class="text-center">
                                            <select name="status_transaksi" id="status_transaksi_filter" data-width="100%"
                                                class="form-control select2">
                                                <option value="" disabled selected>Pilih Status</option>
                                                <option value="1">Berjalan</option>
                                                <option value="2">Selesai</option>
                                                <option value="3">Gagal</option>
                                            </select>
                                        </th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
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

    {{-- Modal Section --}}
    <!-- Modal Detail Item -->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalDetail">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-detail"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                        {{-- <span aria-hidden="true">&times;</span> --}}
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Item</th>
                                <th>SKU</th>
                                <th>Serial Number</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
            // $('#filter_tahun').select2({
            //     placeholder: 'Pilih Tahun',
            // });

            // var tahun;
            // $('#filter_tahun').change(function() {
            //     tahun = $(this).val();
            //     table.draw();
            // });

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

            $('#customer_filter').select2({
                placeholder: 'Pilih Nama Customer',
                // Ajax Get Data Customer
                ajax: {
                    url: "{{ route('select2.data_customer') }}",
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
            })

            $('#perusahaan_filter').select2({
                placeholder: 'Pilih Nama Perusahaan',
                // Ajax Get Data Customer
                ajax: {
                    url: "{{ route('select2.data_perusahaan') }}",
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
            })

            $('#status_transaksi_filter').select2({
                placeholder: 'Pilih Status Transaksi',
            });

            var customer_filter;
            $('#customer_filter').change(function() {
                //
                customer_filter = $(this).val();
                table.draw();
            })

            var perusahaan_filter;
            $('#perusahaan_filter').change(function() {
                //
                perusahaan_filter = $(this).val();
                table.draw();
            })

            var tgl_pembelian_filter;
            $('#tgl_pembelian_filter').change(function() {
                //
                tgl_pembelian_filter = $(this).val();
                table.draw();
            })

            var status_transaksi_filter;
            $('#status_transaksi_filter').change(function() {
                //
                status_transaksi_filter = $(this).val();
                table.draw();
            })

            var status_pkp = $('#status_pkp').val();

            var status_mitra = "";
            @if($status_pkp == "mitra")
                status_mitra = 1;
            @endif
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
                        url: "{{ route('jual.data') }}",
                        data: function(d) {
                            d.customer_id = customer_filter;
                            d.status_mitra = status_mitra;
                            d.tgl_pembelian = tgl_pembelian_filter;
                            d.nama_perusahaan = perusahaan_filter;
                            d.status_transaksi = status_transaksi_filter;
                            d.status_pkp = status_pkp;
                            // d.tahun = tahun;
                            d.tgl_awal = tgl_awal;
                            d.tgl_akhir = tgl_akhir;
                        },
                    },
                    columns: [{
                            data: 'no_transaksi',
                            name: 'no_transaksi',
                            className: 'text-center'
                        },
                        {
                            data: 'nama_customer',
                            name: 'nama_customer',
                            className: 'text-center'
                        },
                        {
                            data: 'nama_perusahaan',
                            name: 'nama_perusahaan',
                            className: 'text-center'
                        },
                        {
                            data: 'tgl_pembelian',
                            name: 'tgl_pembelian',
                            orderable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'total_pembayaran',
                            name: 'total_pembayaran',
                            orderable: false,
                            className: 'text-center'
                        },
                        {
                            data: null,
                            render: function(data, type, row) {
                                if (row.status_transaksi == 1) {
                                    return `
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                Berjalan
                                            </button>
                                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                <div class="dropdown-title">Pilih Status</div>
                                                <div class="dropdown-divider"></div>
                                                <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="1"> Berjalan </button>
                                                <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="2"> Selesai </button>
                                                <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="3"> Gagal </button>
                                            </div>
                                        </div>
                                    `
                                    // return '<span class="badge badge-warning">Processing</span>';
                                }

                                if ({{ auth()->user()->is_super_admin }} == 1) {
                                    if (row.status_transaksi == 2) {
                                        return `
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Selesai
                                                </button>
                                                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                    <div class="dropdown-title">Pilih Status</div>
                                                    <div class="dropdown-divider"></div>
                                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="1"> Berjalan </button>
                                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="2"> Selesai </button>
                                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="3"> Gagal </button>
                                                </div>
                                            </div>
                                        `
                                    }
                                    if (row.status_transaksi == 3) {
                                        return `
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-danger btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Gagal
                                                </button>
                                                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                    <div class="dropdown-divider"></div>
                                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="1"> Berjalan </button>
                                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="2"> Selesai </button>
                                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="3"> Gagal </button>
                                                </div>
                                            </div>
                                            <p>Catatan: ` + row.catatan + `</p>`;
                                    }
                                }

                                if ({{ auth()->user()->is_super_admin }} != 1) {
                                    if (row.status_transaksi == 2) {
                                        return '<button type="button" class="btn btn-success btn-sm">Selesai</button>';
                                        // return '<span class="badge badge-danger">Gagal</span>';
                                    }
                                    if (row.status_transaksi == 3) {
                                        return `<button type="button" class="btn btn-danger btn-sm">Gagal</button> <br>
                                <p>Catatan: ` + row.catatan + `</p>`;
                                        // return '<span class="badge badge-danger">Gagal</span>';
                                    }
                                }
                            },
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
                            data: 'sales',
                            name: 'sales',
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
                    // Set Row Color
                    createdRow: function(row, data, dataIndex) {
                        if (data.jumlah_item == 0 && data.penawaran_id != null) {
                            $(row).addClass('bg-secondary text-dark');
                        }
                    },
                    // Buat call icon datafeather
                    "drawCallback": function( settings ) {
                        feather.replace();
                    },
                });

            // Ubah Status Transaksi
            $(document).on('click', '.dropdown-status', function() {
                var id = $(this).data('id');
                var value = $(this).data('value');

                Swal.fire({
                    title: "Ubah Status Jual",
                    text: "Apakah anda yakin ingin mengubah status ini?",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willUpdate) => {
                    if (willUpdate && value != 3)
                    {
                        $.ajax({
                            url: "{{url('layanan/jual')}}" + '/' + id + '/update-status',
                            type: "PUT",
                            data: {
                                status_transaksi: value,
                            },
                            timeout: 60000,
                            beforeSend: function() {
                                Swal.fire({
                                    title: "Mohon Tunggu",
                                    text: "Sedang mengirim data",
                                    icon: "info",
                                    buttons: false,
                                    closeOnClickOutside: false,
                                    closeOnEsc: false,
                                    timer: 60000,
                                });
                            },
                            success: function(res) {
                                if (res.status == 'success')
                                {
                                    $('#table').DataTable().ajax.reload(null, false);
                                    Swal.fire({
                                        title: "Sukses",
                                        text: "Data berhasil diubah",
                                        icon: "success",
                                        button: "OK",
                                    });
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                Swal.fire({
                                    title: "Failed!",
                                    text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                    icon: "error",
                                    button: "OK",
                                });
                            }
                        });
                    }
                    else if (willUpdate && value == 3)
                    {
                        // Isi Catatan
                        Swal.fire({
                            title: "Masukkan Catatan",
                            input: "text",
                            inputLabel: "Catatan",
                            // Cancel Button
                            showCancelButton: true,
                        }).then((catatan) => {
                            if (catatan.isConfirmed == false)
                            {
                                // console.log(catatan.value)
                                // return false;
                                Swal.fire({
                                    title: "Batal",
                                    text: "Data tidak jadi diubah",
                                    icon: "error",
                                });
                                return false;
                            }
                            else if (catatan.isConfirmed == true)
                            {
                                $.ajax({
                                    url: "{{url('layanan/jual')}}" + '/' + id + '/update-status',
                                    type: "PUT",
                                    data: {
                                        status_transaksi: value,
                                        catatan: catatan.value,
                                    },
                                    timeout: 60000,
                                    beforeSend: function() {
                                        Swal.fire({
                                            title: "Mohon Tunggu",
                                            text: "Sedang mengirim data",
                                            icon: "info",
                                            buttons: false,
                                            closeOnClickOutside: false,
                                            closeOnEsc: false,
                                            timer: 60000,
                                        });
                                    },
                                    success: function(res) {
                                        if (res.status == 'success')
                                        {
                                            $('#table').DataTable().ajax.reload(null, false);
                                            Swal.fire({
                                                title: "Sukses",
                                                text: "Data berhasil diubah",
                                                icon: "success",
                                                button: "OK",
                                            });
                                        }
                                        if (res.status == 'error')
                                        {
                                            Swal.fire({
                                                title: "Gagal",
                                                text: res.message,
                                                icon: "error",
                                                button: "OK",
                                            });
                                        }
                                    },
                                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                                        Swal.fire({
                                            title: "Failed!",
                                            text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                            icon: "error",
                                            button: "OK",
                                        });
                                    }
                                });
                            }
                        })
                    }
                    else {
                        Swal.fire({
                            title: "Batal",
                            text: "Data tidak jadi diubah",
                            icon: "error",
                            button: "OK",
                        });
                    }
                })
            });

            $(document).on('click', '.btn-detail', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                console.log(id);
                $.ajax({
                    url: "{{url('layanan/jual/')}}" + '/' + id + '/detail-item',
                    type: "GET",
                    beforeSend: function() {
                        Swal.fire({
                            title: "Mohon Tunggu",
                            text: "Sedang mengambil data",
                            icon: "info",
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            timerProgressBar: true,
                            timer: 5000,
                        });
                    },
                    success: function(res) {
                        Swal.close();
                        // Clear modal
                        $('#modalDetail .modal-body table tbody').empty();
                        $('#title-detail').text('Detail Jual ' + res.no_transaksi);
                        // $('#modalDetail .modal-body').html(res);
                        for (var i=0; i<(res.data.length); i++)
                        {
                            var no = i + 1;

                            if (res.data[i].produk_id != null)
                            {
                                var nama_item = res.data[i].alat + ' - ' + res.data[i].brand + ' - ' + res.data[i].tipe;
                                var sku = res.data[i].sku_produk;
                                var serial_number = res.data[i].serial_number;
                                var jumlah = 1;
                                var keterangan = '';
                            }
                            else if (res.data[i].aksesoris_id != null)
                            {
                                var nama_item = res.data[i].nama_aksesoris;
                                var sku = res.data[i].sku_aksesoris;
                                var serial_number = '';
                                var jumlah = res.data[i].qty_aksesoris;
                                var keterangan = res.data[i].keterangan;
                            }

                            $('#modalDetail .modal-body table tbody').append(`
                                <tr>
                                    <td>` + no + `</td>
                                    <td>` + nama_item + `</td>
                                    <td>` + sku + `</td>
                                    <td>` + serial_number + `</td>
                                    <td>` + jumlah + `</td>
                                    <td>` + keterangan + `</td>
                                </tr>
                            `);
                        }
                        $('#modalDetail').modal('show');
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        Swal.fire({
                            title: "Failed!",
                            text: "Data Gagal Diambil! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                            icon: "error",
                            button: "OK",
                        });
                    }
                })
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
