@extends('admin.layouts.global')

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
@endsection

@section('content')
    <div class="page-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">Dashboard</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-xl-12 stretch-card">
                <div class="row flex-grow-1">
                    <div class="col-md-4 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline">
                                    <h6 class="card-title mb-0">Buat Penawaran</h6>
                                    <div class="dropdown mb-2">
                                        <!-- Button trigger modal -->
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                {{-- <i class="link-icon" height="19" width="19" data-feather="more-vertical"></i> --}}
                                                Tambah
                                            </button>
                                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item dropdown-penawaran" href="{{route('penawaran.create', 'perusahaan')}}" target="_blank">Perusahaan</a>
                                                <a class="dropdown-item dropdown-penawaran" href="{{route('penawaran.create', 'toko')}}" target="_blank">Toko</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 col-md-12 col-xl-10">
                                        <h3 class="mb-2"> {{$jumlah_penawaran_bulan_ini}} </h3>
                                        <div class="d-flex align-items-baseline">
                                            @if($perbandingan_jumlah_penawaran > 0)
                                                <p class="text-success">
                                                    <span>{{ $perbandingan_jumlah_penawaran }}%</span>
                                                    <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                                </p>
                                            @else
                                                <p class="text-danger">
                                                    <span>{{ $perbandingan_jumlah_penawaran }}%</span>
                                                    <i data-feather="arrow-down" class="icon-sm mb-1"></i>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline">
                                    <h6 class="card-title mb-0">Tambah Customer</h6>
                                    <div class="dropdown mb-2">
                                        <!-- Button trigger modal -->
                                        <a class="btn btn-primary" href="{{route('customer.create')}}" target="_blank">
                                            <h5>+</h5>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 col-md-12 col-xl-10">
                                        <h3 class="mb-2">{{$jumlah_customer_bulan_ini}}</h3>
                                        @if($perbandingan_jumlah_customer > 0)
                                            <p class="text-success">
                                                <span>{{ $perbandingan_jumlah_customer }}%</span>
                                                <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                            </p>
                                        @else
                                            <p class="text-danger">
                                                <span>{{ $perbandingan_jumlah_customer }}%</span>
                                                <i data-feather="arrow-down" class="icon-sm mb-1"></i>
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline">
                                    <h6 class="card-title mb-0">Tambah Produk</h6>
                                    <div class="dropdown mb-2">
                                        <!-- Button trigger modal -->
                                        <a class="btn btn-primary" href="{{route('dashboard.create_produk')}}" target="_blank">
                                            <h5>+</h5>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 col-md-12 col-xl-10">
                                        <h3 class="mb-2"> {{$jumlah_produk_bulan_ini}} </h3>
                                        <div class="d-flex align-items-baseline">
                                            @if($perbandingan_jumlah_produk > 0)
                                                <p class="text-success">
                                                    <span>{{ $perbandingan_jumlah_produk }}%</span>
                                                    <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                                </p>
                                            @else
                                                <p class="text-danger">
                                                    <span>{{ $perbandingan_jumlah_produk }}%</span>
                                                    <i data-feather="arrow-down" class="icon-sm mb-1"></i>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h6 class="card-title mb-0">Alat Sewa</h6>
                            <div class="dropdown mb-2">
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-sewa" id="Total Station Laser">Total Station Laser</button>
                                </h5>
                                <p class="stok-total-station-laser">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-sewa" id="Total Station Non Laser">Total Station Non Laser</button>
                                </h5>
                                <p class="stok-total-station-non-laser">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-sewa" id="GNSS">GNSS</button>
                                </h5>
                                <p class="stok-gnss">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-sewa" id="Theodolite">Theodolite</button>
                                </h5>
                                <p class="stok-theodolite">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-sewa" id="Autolevel">Autolevel</button>
                                </h5>
                                <p class="stok-autolevel">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-sewa" id="Drone">Drone</button>
                                </h5>
                                <p class="stok-drone">

                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h6 class="card-title mb-0">Alat Jual</h6>
                            <div class="dropdown mb-2">
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-jual" id="Total Station Laser">Total Station Laser</button>
                                </h5>
                                <p class="stok-total-station-laser-jual">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-jual" id="Total Station Non Laser">Total Station Non Laser</button>
                                </h5>
                                <p class="stok-total-station-non-laser-jual">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-jual" id="GNSS">GNSS</button>
                                </h5>
                                <p class="stok-gnss-jual">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-jual" id="Theodolite">Theodolite</button>
                                </h5>
                                <p class="stok-theodolite-jual">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-jual" id="Autolevel">Autolevel</button>
                                </h5>
                                <p class="stok-autolevel-jual">

                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h5 class="mb-2">
                                    <button type="button" class="btn btn-text btn-modal-detail" data-value="produk-jual" id="Drone">Drone</button>
                                </h5>
                                <p class="stok-drone-jual">

                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Reminder Pengembalian</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table class="table" id="table">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 4%;">No</th>
                                        <th class="text-center">
                                            Nama Customer
                                        </th>
                                        <th class="text-center">
                                            Nama Perusahaan
                                        </th>
                                        <th class="text-center">
                                            Status
                                        </th>
                                        <th class="text-center">
                                            Tanggal Mulai Sewa
                                        </th>
                                        <th class="text-center">
                                            Tanggal Selesai Sewa
                                        </th>
                                        <th class="text-center">Total Pembayaran</th>
                                        <th class="text-center">Sisa Hari</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                    <tr class="filters">
                                        <th></th>
                                        <th>
                                            <select name="customer_pengembalian_filter" id="customer_pengembalian_filter" class="form-control select2 customer_pengembalian_filter" multiple="">

                                            </select>
                                        </th>
                                        <th>
                                            <select name="perusahaan_pengembalian_filter" id="perusahaan_pengembalian_filter" class="form-control select2 perusahaan_pengembalian_filter" multiple="">

                                            </select>
                                        </th>
                                        <th></th>
                                        <th>
                                            <input type="month" name="tgl_mulai_sewa" id="tgl_mulai_sewa_filter" class="form-control">
                                        </th>
                                        <th>
                                            <input type="month" name="tgl_selesai_sewa" id="tgl_selesai_sewa_filter" class="form-control">
                                        </th>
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
    <!-- Modal -->
    <div class="modal fade" id="modal-detail-stok" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-detail-stok"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body" id="body-detail-stok">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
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

        // Buat Stok Alat
        function data_produk_sewa() {
            $.ajax({
                url: "{{route('dashboard.data_produk_sewa')}}",
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('.stok-total-station-laser').text(data.total_station_laser);
                    $('.stok-total-station-non-laser').text(data.total_station_non_laser);
                    $('.stok-gnss').text(data.gnss);
                    $('.stok-theodolite').text(data.theodolite);
                    $('.stok-autolevel').text(data.autolevel);
                    $('.stok-drone').text(data.drone);
                },
            })
        }
        function data_produk_jual() {
            $.ajax({
                url: "{{route('dashboard.data_produk_jual')}}",
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('.stok-total-station-laser-jual').text(data.total_station_laser);
                    $('.stok-total-station-non-laser-jual').text(data.total_station_non_laser);
                    $('.stok-gnss-jual').text(data.gnss);
                    $('.stok-theodolite-jual').text(data.theodolite);
                    $('.stok-autolevel-jual').text(data.autolevel);
                    $('.stok-drone-jual').text(data.drone);
                },
            })
        }

        data_produk_sewa();
        data_produk_jual();
        // data_aksesoris_sewa();

        $('.btn-modal-detail').click(function() {
            var id = $(this).attr('id');
            var value = $(this).attr('data-value');
            var title = $(this).text();
            $('#title-detail-stok').text(title);

            if ($(this).attr('data-value') == 'produk-sewa') {
                var url = "{{route('dashboard.detail_stok_produk_sewa')}}";
            }
            else if ($(this).attr('data-value') == 'produk-jual') {
                var url = "{{route('dashboard.detail_stok_produk_jual')}}";
            }

            $.ajax({
                url: url,
                type: "GET",
                data: {
                    alat_produk: id
                },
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
                success: function(data) {
                    Swal.close();
                    var html = `
                    <table class="table">
                        <thead>
                            <th>Alat</th>
                            <th>Brand</th>
                            <th>Tipe</th>
                            <th>Jumlah Stok</th>
                        </thead>
                        <tbody>
                    `;

                    for (var i = 0; i < data.produk.length; i++) {
                        html += `
                            <tr>
                                <td>${data.produk[i].alat}</td>
                                <td>${data.produk[i].brand}</td>
                                <td>${data.produk[i].tipe}</td>
                                <td>${data.produk[i].total}</td>
                            </tr>
                        `;
                    }

                    html += `
                        </tbody>
                    </table>
                    `;
                    $('#body-detail-stok').html(html);
                    $('#modal-detail-stok').modal('show');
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
        })


        // Filter table pengembalian
        $('.customer_pengembalian_filter').select2({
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

        $('.perusahaan_pengembalian_filter').select2({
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

        var customer_pengembalian_filter;
        $('.customer_pengembalian_filter').change(function() {
            //
            customer_pengembalian_filter = $(this).val();
            table_pengembalian.draw();
        })

        var perusahaan_pengembalian_filter;
        $('.perusahaan_pengembalian_filter').change(function() {
            //
            perusahaan_pengembalian_filter = $(this).val();
            table_pengembalian.draw();
        })

        var tgl_mulai_sewa_filter;
        $('#tgl_mulai_sewa_filter').change(function() {
            //
            tgl_mulai_sewa_filter = $(this).val();
            table_pengembalian.draw();
        })

        var tgl_selesai_sewa_filter;
        $('#tgl_selesai_sewa_filter').change(function() {
            //
            tgl_selesai_sewa_filter = $(this).val();
            table_pengembalian.draw();
        })

        var table_pengembalian =
            $('#table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: true,
                stateSave: true,
                orderCellsTop: true,
                fixedHeader: true,
                "order": [],
                ajax: {
                    url: "{{route('sewa.reminder-pengembalian.data')}}",
                    data: function(d) {
                        d.customer_id = customer_pengembalian_filter;
                        d.nama_perusahaan = perusahaan_pengembalian_filter;
                        d.tgl_mulai_sewa = tgl_mulai_sewa_filter;
                        d.tgl_selesai_sewa = tgl_selesai_sewa_filter;
                        d.status_pkp = null;
                    },
                },
                columns: [
                    {data: 'no_transaksi', name: 'no_transaksi', className: 'text-center'},
                    {data: 'nama_customer', name: 'nama_customer', className: 'text-center'},
                    {data: 'nama_perusahaan', name: 'nama_perusahaan', className: 'text-center'},
                    {data: 'status_pkp', render: function (data, type, row) {
                        if (row.status_pkp == 1) {
                            return '<span class="badge bg-success">Perusahaan</span>'
                        }
                        else {
                            return '<span class="badge bg-warning">Toko</span>'
                        }
                     }, className: 'text-center'},
                    {data: 'tgl_mulai_sewa', name: 'tgl_mulai_sewa', orderable: false, className: 'text-center'},
                    {data: 'tgl_selesai_sewa', name: 'tgl_selesai_sewa', orderable: false, className: 'text-center'},
                    {data: 'total_pembayaran', name: 'total_pembayaran', className: 'text-center'},
                    {data: 'sisa_hari', render: function(data, type, row) {
                        if (row.sisa_hari <= 2) {
                            return '<span class="badge bg-danger">'+ row.sisa_hari +'</span>';
                        }
                        else if (row.sisa_hari <= 6 && row.sisa_hari >= 3) {
                            return '<span class="badge" style="background: #f57842;">'+ row.sisa_hari +'</span>';
                        }
                        else if (row.sisa_hari <= 15 && row.sisa_hari >= 7) {
                            return '<span class="badge bg-warning">'+ row.sisa_hari +'</span>';
                        }
                        else if (row.sisa_hari > 15) {
                            return '<span class="badge bg-success">'+ row.sisa_hari +'</span>';
                        }
                    }, className: 'text-center'},
                    {data: 'id', name: 'id', render: function(data, type, row) {
                        return `
                        <div class="btn-group">
                            <button type="button" class="btn btn-warning btn-sm">Berjalan</button>
                            <button type="button" class="btn btn-warning btn-sm dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <div class="dropdown-divider"></div>
                                <button class="dropdown-item dropdown-status" data-pkp="`+ row.status_pkp +`" data-id="` + row.id + `" data-value="1"> Berjalan </button>
                                <button class="dropdown-item dropdown-status" data-pkp="`+ row.status_pkp +`" data-id="` + row.id + `" data-value="2"> Selesai </button>
                                <button class="dropdown-item dropdown-status" data-pkp="`+ row.status_pkp +`" data-id="` + row.id + `" data-value="4"> Perpanjang </button>
                                <button class="dropdown-item dropdown-status" data-pkp="`+ row.status_pkp +`" data-id="` + row.id + `" data-value="5"> Kendala </button>
                            </div>
                        </div>
                        `;
                    }, className: 'text-center', orderable: false, searchable: false},
                ]
            });

        $('body').on('click', '.dropdown-status', function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            var id_update = '';
            id_update = $(this).data('id');
            var value = $(this).data('value');

            if ($(this).data('pkp') == 1)
            {
                var status_pkp_text = 'perusahaan';
            }
            else
            {
                var status_pkp_text = 'toko';
            }

            Swal.fire({
                title: "Ubah Status Sewa",
                text: "Apakah anda yakin ingin mengubah status sewa ini?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                dangerMode: true
            }).then((willUpdate) => {
                if (willUpdate.isConfirmed && value == 4) {
                    window.location.href = `/layanan/sewa/${status_pkp_text}/pengembalian/${id_update}/edit`
                }
                else if (willUpdate.isConfirmed && (value == 1 || value == 2))
                {
                    $.ajax({
                        url: "{{route('sewa.pengembalian.update_status')}}",
                        type: "POST",
                        data: {
                            status_transaksi: value,
                            sewa_id: id_update,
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
                                $('#table-pengembalian').DataTable().ajax.reload(null, false);
                                $('#table-riwayat').DataTable().ajax.reload(null, false);
                                Swal.fire({
                                    title: "Sukses",
                                    text: "Data berhasil diubah",
                                    icon: "success",
                                    confirmButtonText: "OK"
                                });
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            Swal.fire({
                                title: "Failed!",
                                text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }
                    });
                }
                else if (willUpdate.isConfirmed && value == 5) {
                    Swal.fire({
                        title: "Kendala",
                        text: "Masukkan Catatan",
                        input: 'text',
                        showCancelButton: true,
                        confirmButtonText: 'Simpan',
                        cancelButtonText: 'Batal',
                        showLoaderOnConfirm: true,
                        preConfirm: (catatan) => {
                            $.ajax({
                                url: "{{route('sewa.pengembalian.update_status')}}",
                                type: "POST",
                                data: {
                                    status_transaksi: value,
                                    sewa_id: id_update,
                                    catatan: catatan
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
                                        $('#table-pengembalian').DataTable().ajax.reload(null, false);
                                        $('#table-riwayat').DataTable().ajax.reload(null, false);
                                        Swal.fire({
                                            title: "Sukses",
                                            text: "Data berhasil diubah",
                                            icon: "success",
                                            confirmButtonText: "OK"
                                        });
                                    }
                                },
                                error: function(XMLHttpRequest, textStatus, errorThrown) {
                                    Swal.fire({
                                        title: "Failed!",
                                        text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                        icon: "error",
                                        confirmButtonText: "OK"
                                    });
                                }
                            });
                        },
                        allowOutsideClick: () => !Swal.isLoading()
                    })
                }
                else {
                    Swal.fire({
                        title: "Batal",
                        text: "Data tidak jadi diubah",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                }
            })
            return false;
        })

        $(document).on('click', '.btn-detail', function(e) {
            e.preventDefault();
            var id = $(this).data('id');

            $.ajax({
                url: "{{url('layanan/sewa/')}}" + '/' + id + '/detail-item',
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
                    $('#modalDetail .modal-body table tbody').empty();
                    $('#title-detail').text('Detail Sewa ' + res.no_transaksi);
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
        })
    })
    </script>
@endsection
