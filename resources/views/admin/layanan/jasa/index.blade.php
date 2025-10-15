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
                <a class="btn btn-primary" href="{{route('jasa.create', $status_pkp)}}" target="">
                    + Tambah {{$title}}
                </a>
            </div>
        </div>
        {{-- Filter Tahun --}}
        <div class="mb-4 w-50">
            <label class="ms-1 fw-bold" for="filter_tahun">Filter Tahun</label>
            <select name="filter_tahun" id="filter_tahun" class="form-control select2"
                required>
                <option value="" disabled selected>Pilih Tahun</option>
                @for($i=2022; $i<=date('Y'); $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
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
                                            Nama Customer
                                        </th>
                                        <th class="text-center" style="width: 15%;">
                                            Nama Perusahaan
                                        </th>
                                        <th class="text-center" style="width: 10%;">
                                            Peirhal Jasa
                                        </th>
                                        <th class="text-center" style="width: 10%;">
                                            Total Pembayaran
                                        </th>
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
                                            <select name="customer_filter" id="customer_filter" class="form-control select2" multiple="">

                                            </select>
                                        </th>
                                        <th class="text-center">
                                            <select name="perusahaan_filter" id="perusahaan_filter" class="form-control select2" multiple="">

                                            </select>
                                        </th>
                                        <th class="text-center">
                                        </th>
                                        <th class="text-center">
                                        </th>
                                        <th class="text-center">
                                            <select name="status_transaksi" id="status_transaksi_filter" data-width="100%" class="form-control select2">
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
@endsection

@section('script')
<script src="{{asset('assets/vendors/select2/select2.min.js')}}"></script>
<script>
    $(document).ready(function() {
        // Filter Table

        // Tahun
        $('#filter_tahun').select2({
            placeholder: 'Pilih Tahun',
        });

        var tahun;
        $('#filter_tahun').change(function() {
            tahun = $(this).val();
            table.draw();
        });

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
                    url: "{{route('jasa.data')}}",
                    data: function(d) {
                        d.customer_id = customer_filter;
                        d.status_mitra = status_mitra;
                        d.nama_perusahaan = perusahaan_filter;
                        d.status_transaksi = status_transaksi_filter;
                        d.status_pkp = status_pkp;
                        d.tahun = tahun;
                    },
                },
                columns: [
                    {data: 'no_transaksi', name: 'no_transaksi', className: 'text-center'},
                    {data: 'nama_customer', name: 'nama_customer', className: 'text-center'},
                    {data: 'nama_perusahaan', name: 'nama_perusahaan', className: 'text-center'},
                    {data: 'perihal', name: 'tgl_pembelian', className: 'text-center'},
                    {data: 'total_pembayaran', name: 'total_pembayaran', className: 'text-center'},
                    {data: null, render: function(data, type, row) {
                        if (row.status_transaksi == 1) {
                            return `
                            <div class="btn-group">
                                <button type="button" class="btn btn-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Berjalan
                                </button>
                                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="1"> Berjalan </button>
                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="2"> Selesai </button>
                                    <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="3"> Gagal </button>
                                </div>
                            </div>
                            `
                            // return '<span class="badge badge-warning">Processing</span>';
                        }

                        if ({{auth()->user()->is_super_admin}} == 1)
                        {
                            if (row.status_transaksi == 2) {
                                return `
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        Selesai
                                    </button>
                                    <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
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
                                        <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="1"> Berjalan </button>
                                        <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="2"> Selesai </button>
                                        <button class="dropdown-item dropdown-status" data-id="` + row.id + `" data-value="3"> Gagal </button>
                                    </div>
                                </div>
                                <p>Catatan: ` + row.catatan + `</p>`;
                            }
                        }

                        if ({{auth()->user()->is_super_admin}} != 1)
                        {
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


                    }, orderable: false, className: 'text-center'},
                    {data: 'created_by', name: 'created_by', className: 'text-center'},
                    {data: 'updated_by', name: 'updated_by', className: 'text-center'},
                    {data: 'sales', name: 'sales', className: 'text-center'},
                    {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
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
    });

    // Ubah Status Transaksi
    $(document).on('click', '.dropdown-status', function() {
        var id = $(this).data('id');
        var value = $(this).data('value');

        Swal.fire({
            title: "Ubah Status Jasa",
            text: "Apakah anda yakin ingin mengubah status ini?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willUpdate) => {
            if (willUpdate && value != 3)
            {
                $.ajax({
                    url: "{{url('layanan/jasa')}}" + '/' + id + '/update-status',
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
                            $('#table-mitra').DataTable().ajax.reload(null, false);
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
                            url: "{{url('layanan/jasa')}}" + '/' + id + '/update-status',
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
</script>

@endsection
