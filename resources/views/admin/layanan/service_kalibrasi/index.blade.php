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
        {{-- Deklarasi Status PKP --}}
        <input type="hidden" name="status_pkp" id="status_pkp" value=" {{ $status_pkp === 'perusahaan' ? 1 : 0 }} ">
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{$title}}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                <button class="btn btn-success mx-2" id="btn-export" href="{{route('service-kalibrasi.report_service_kalibrasi', ['id' => 'full', 'status_pkp' => $status_pkp])}}">
                    Export
                </button>
                <a class="btn btn-primary" href="{{route('service-kalibrasi.create', $status_pkp)}}" target="">
                    + Tambah {{$title}}
                </a>
            </div>
        </div>
        {{-- Filter Tanggal --}}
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
                        <h6 class="card-title">Daftar {{$title}}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table class="table" id="table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th class="text-center">
                                            Nama Customer
                                        </th>
                                        <th class="text-center">
                                            Nama Perusahaan
                                        </th>
                                        <th class="text-center"
                                            Status
                                        </th>
                                        <th class="text-center">
                                            Tanggal Masuk
                                        </th>
                                        <th class="text-center">
                                            Tanggal Selesai
                                        </th>
                                        <th>Total Pembayaran</th>
                                        <th class="text-center">
                                            Status Pengerjaan
                                        </th>
                                        <th>Dibuat Oleh</th>
                                        <th>Diupdate Oleh</th>
                                        <th>Sales</th>
                                        <th>Aksi</th>
                                    </tr>
                                    <tr class="filters">
                                        <th></th>
                                        <th>
                                            <select name="customer_filter" id="customer_filter" class="form-control select2" multiple="">

                                            </select>
                                        </th>
                                        <th>
                                            <select name="perusahaan_filter" id="perusahaan_filter" class="form-control select2" multiple="">

                                            </select>
                                        </th>
                                        <th>
                                            <select name="status" id="status_filter" class="form-control select2">
                                                <option value="" disabled selected>Pilih Status</option>
                                                <option value="1">Service</option>
                                                <option value="2">Kalibrasi</option>
                                            </select>
                                        </th>
                                        <th>
                                            <input type="month" name="tgl_masuk" id="tgl_masuk_filter" class="form-control">
                                        </th>
                                        <th>
                                            <input type="month" name="tgl_selesai" id="tgl_selesai_filter" class="form-control">
                                        </th>
                                        <th></th>
                                        <th>
                                            <select name="status_pengerjaan" id="status_pengerjaan_filter" class="form-control select2">
                                                <option value="" disabled selected>Pilih Status</option>
                                                <option value="0">Berjalan</option>
                                                <option value="1">Selesai</option>
                                                <option value="2">Gagal</option>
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

    <!-- Modal Tambah -->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalTambah">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                        {{-- <span aria-hidden="true">&times;</span> --}}
                    </button>
                </div>
                <form action="{{ route('alat-produk.store') }}" method="post" id="form-tambah">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="alat">
                                <h6>Alat</h6>
                            </label>
                            <input type="text" name="alat" id="alat"
                                class="form-control" value="" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit">Tambah Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="{{asset('assets/vendors/select2/select2.min.js')}}"></script>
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

        var status_pkp = $('#status_pkp').val();
        // Filter table service kalibrasi
        $('#customer_filter').select2({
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
        })

        $('#perusahaan_filter').select2({
            placeholder: 'Pilih Nama Perusahaan',
            // Ajax Get Data Customer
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
        })

        $('#status_filter').select2({
            placeholder: 'Pilih Status',
        });

        $('#status_pengerjaan_filter').select2({
            placeholder: 'Pilih Status Pengerjaan',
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

        var status_filter;
        $('#status_filter').change(function() {
            //
            status_filter = $(this).val();
            table.draw();
        })

        var status_pengerjaan_filter;
        $('#status_pengerjaan_filter').change(function() {
            //
            status_pengerjaan_filter = $(this).val();
            table.draw();
        })

        var tgl_masuk_filter;
        $('#tgl_masuk_filter').change(function() {
            //
            tgl_masuk_filter = $(this).val();
            table.draw();
        })

        var tgl_selesai_filter;
        $('#tgl_selesai_filter').change(function() {
            //
            tgl_selesai_filter = $(this).val();
            table.draw();
        })

        var tahun_transaksi;
        $('#tahun_transaksi').change(function() {
            //
            tahun_transaksi = $(this).val();
            table.draw();
        })
        var status_mitra = "";
        @if($status_pkp == "mitra")
            status_mitra = 1;
        @endif

        var table =
            $('#table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                // autoWidth: true,
                orderCellsTop: true,
                // fixedHeader: true,
                "order": [],
                ajax: {
                    url: "{{route('service-kalibrasi.data')}}",
                    data: function(d) {
                        d.customer_id = customer_filter;
                        d.nama_perusahaan = perusahaan_filter;
                        d.status_mitra = status_mitra;
                        d.status = status_filter;
                        d.status_pengerjaan = status_pengerjaan_filter;
                        d.tgl_masuk = tgl_masuk_filter;
                        d.tgl_selesai = tgl_selesai_filter;
                        d.status_pkp = status_pkp;
                        // d.tahun = tahun;
                        d.tgl_awal = tgl_awal;
                        d.tgl_akhir = tgl_akhir;
                    }
                },
                columns: [
                    {data: 'no_transaksi', name: 'no_transaksi', className: 'text-center'},
                    {data: 'nama_customer', name: 'nama_customer', className: 'text-center'},
                    {data: 'nama_perusahaan', name: 'nama_perusahaan', className: 'text-center'},
                    {data: null, render: function(data, type, row) {
                        if (row.status == 1) {
                            return 'Service';
                        }
                        else if (row.status == 2) {
                            return 'Kalibrasi';
                        }
                    }, className: 'text-center'},
                    {data: 'tgl_masuk', name: 'tgl_masuk', className: 'text-center'},
                    {data: 'tgl_selesai', name: 'tgl_selesai', className: 'text-center'},
                    {data: 'total_pembayaran', name: 'total_pembayaran', className: 'text-center'},

                    {data: null, render: function(data, type, row) {
                        if (row.status_pengerjaan == 0) {
                            return `
                            <div class="btn-group">
                                <button type="button" class="btn btn-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Berjalan
                                </button>
                                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="0"> Berjalan </button>
                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="1"> Selesai </button>
                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="2"> Gagal </button>
                                </div>
                            </div>
                            `
                            // return '<span class="badge badge-warning">Processing</span>';
                        }

                        if ({{auth()->user()->is_super_admin}} == 1)
                        {
                            if (row.status_pengerjaan == 1) {
                                return `
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        Selesai
                                    </button>
                                    <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                        <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="0"> Berjalan </button>
                                        <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="1"> Selesai </button>
                                        <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="2"> Gagal </button>
                                    </div>
                                </div>
                                `
                            }
                            if (row.status_pengerjaan == 2) {
                                return `
                                <div class="btn-group">
                                    <button type="button" class="btn btn-danger btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        Gagal
                                    </button>
                                    <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                        <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="0"> Berjalan </button>
                                        <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="1"> Selesai </button>
                                        <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="2"> Gagal </button>
                                    </div>
                                </div>
                                <p>Catatan: ` + row.catatan + `</p>`;
                            }
                        }

                        if ({{auth()->user()->is_super_admin}} != 1)
                        {
                            if (row.status_pengerjaan == 1) {
                                return '<button type="button" class="btn btn-success btn-sm">Selesai</button>';
                                // return '<span class="badge badge-danger">Gagal</span>';
                            }
                            if (row.status_pengerjaan == 2) {
                                return `<button type="button" class="btn btn-danger btn-sm">Gagal</button> <br>
                                <p>Catatan: ` + row.catatan + `</p>`;
                                // return '<span class="badge badge-danger">Gagal</span>';
                            }
                        }


                    }, orderable: false, className: 'text-center'},
                    {data: 'created_by', name: 'created_by', className: 'text-center'},
                    {data: 'updated_by', name: 'updated_by', className: 'text-center'},
                    {data: 'sales', name: 'sales', className: 'text-center'},
                    {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
                ],
                // Buat call icon datafeather
                "drawCallback": function( settings ) {
                    feather.replace();
                },
            })

        // Ubah Status Transaksi
        $(document).on('click', '.dropdown-status', function() {
            var id = $(this).data('id');
            var value = $(this).data('value');

            Swal.fire({
                title: "Ubah Status Service Kalibrasi",
                text: "Apakah anda yakin ingin mengubah status ini?",
                icon: "warning",
                showConfirmButton: true,
                showCancelButton: true,
                confirmButtonText: "Ya",
                cancelButtonText: "Tidak",
                confirmButtonColor: "#007bff",
                cancelButtonColor: "#dc3545",
            }).then((willUpdate) => {
                if (willUpdate.isConfirmed && value != 2)
                    {
                        if (status_pkp == 0)
                        {
                            Swal.fire({
                                title: "Masukkan Tanggal Jatuh Tempo",
                                // input: "date",
                                // inputLabel: "Tanggal Jatuh Tempo",
                                html: `
                                <input type="date" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo" class="form-control">
                                `,
                                // Cancel Button
                                showCancelButton: true,
                            }).then((tgl_jatuh_tempo) => {
                                if (tgl_jatuh_tempo.isConfirmed == false)
                                {
                                    Swal.fire({
                                        title: "Batal",
                                        text: "Data tidak jadi diubah",
                                        icon: "error",
                                    });
                                }
                                else if (tgl_jatuh_tempo.isConfirmed == true)
                                {
                                    $.ajax({
                                        url: "{{url('layanan/service-kalibrasi')}}" + '/' + id + '/update-status',
                                        type: "PUT",
                                        data: {
                                            status_pkp: status_pkp,
                                            status_pengerjaan: value,
                                            tgl_jatuh_tempo: $('#tgl_jatuh_tempo').val(),
                                            status_proforma_invoice: 2,
                                        },
                                        timeout: 60000,
                                        beforeSend: function() {
                                            Swal.fire({
                                                title: "Mohon Tunggu",
                                                text: "Sedang mengirim data",
                                                icon: "info",
                                                showConfirmButton: false,
                                                allowOutsideClick: false,
                                                allowEscapeKey: false,
                                                timer: 60000
                                            });
                                        },
                                        success: function(res) {
                                            if (res.status == 'success')
                                            {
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
                            });
                        }
                        else if (status_pkp == 1)
                        {
                            Swal.fire({
                                title: "Apakah transaksi dibuatkan Proforma / Invoice?",
                                // icon: "warning",
                                input: "select",
                                inputLabel: "Pilih Tipe Transaksi",
                                inputOptions: {
                                    1: "Proforma",
                                    2: "Invoice",
                                },
                                // showDenyButton: true,
                                showCancelButton: true,
                                confirmButtonColor: "#3085d6",
                                // denyButtonColor: "#d33",
                                cancelButtonColor: "#808080",
                                confirmButtonText: "Ya",
                                cancelButtonText: "Batal",
                                // denyButtonText: "Tidak",
                                dangerMode: true
                            }).then((willCreateInvoice) => {
                                var status_proforma_invoice = willCreateInvoice.value;
                                if (willCreateInvoice.isConfirmed) {
                                    if (status_proforma_invoice == 1) {
                                        $.ajax({
                                            url: "{{url('layanan/service-kalibrasi')}}" + '/' + id + '/update-status',
                                            type: "PUT",
                                            data: {
                                                status_pkp: status_pkp,
                                                status_pengerjaan: value,
                                                status_proforma_invoice: status_proforma_invoice,
                                            },
                                            timeout: 60000,
                                            beforeSend: function() {
                                                Swal.fire({
                                                    title: "Mohon Tunggu",
                                                    text: "Sedang mengirim data",
                                                    icon: "info",
                                                    showConfirmButton: false,
                                                    allowOutsideClick: false,
                                                    allowEscapeKey: false,
                                                    timer: 60000
                                                });
                                            },
                                            success: function(res) {
                                                if (res.status == 'success')
                                                {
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
                                    else if (status_proforma_invoice == 2)
                                    {
                                        Swal.fire({
                                            title: "Masukkan Tanggal Jatuh Tempo",
                                            // input: "date",
                                            // inputLabel: "Tanggal Jatuh Tempo",
                                            html: `
                                            <input type="date" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo" class="form-control">
                                            `,
                                            // Cancel Button
                                            showCancelButton: true,
                                        }).then((tgl_jatuh_tempo) => {
                                            if (tgl_jatuh_tempo.isConfirmed == false)
                                            {
                                                Swal.fire({
                                                    title: "Batal",
                                                    text: "Data tidak jadi diubah",
                                                    icon: "error",
                                                });
                                            }
                                            else if (tgl_jatuh_tempo.isConfirmed == true)
                                            {
                                                $.ajax({
                                                    url: "{{url('layanan/service-kalibrasi')}}" + '/' + id + '/update-status',
                                                    type: "PUT",
                                                    data: {
                                                        status_pkp: status_pkp,
                                                        status_pengerjaan: value,
                                                        tgl_jatuh_tempo: $('#tgl_jatuh_tempo').val(),
                                                        status_proforma_invoice: status_proforma_invoice,
                                                    },
                                                    timeout: 60000,
                                                    beforeSend: function() {
                                                        Swal.fire({
                                                            title: "Mohon Tunggu",
                                                            text: "Sedang mengirim data",
                                                            icon: "info",
                                                            showConfirmButton: false,
                                                            allowOutsideClick: false,
                                                            allowEscapeKey: false,
                                                            timer: 60000
                                                        });
                                                    },
                                                    success: function(res) {
                                                        if (res.status == 'success')
                                                        {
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
                                        });
                                    }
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
                        }

                    }
                else if (willUpdate && value == 2)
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
                                url: "{{url('layanan/service-kalibrasi')}}" + '/' + id + '/update-status',
                                type: "PUT",
                                data: {
                                    status_pengerjaan: value,
                                    catatan: catatan.value,
                                },
                                timeout: 60000,
                                beforeSend: function() {
                                    Swal.fire({
                                        title: "Mohon Tunggu",
                                        text: "Sedang mengirim data",
                                        icon: "info",
                                        showConfirmButton: false,
                                        allowOutsideClick: false,
                                        allowEscapeKey: false,
                                        timer: 60000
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
        })
    });
</script>

@endsection
