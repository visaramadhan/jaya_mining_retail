@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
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
                <li class="breadcrumb-item active">
                    <a href="{{ route('service-kalibrasi.index', $status_pkp) }}">Daftar Transaksi Service dan Kalibrasi</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('service-kalibrasi.store') }}" id="form-tambah" method="POST">
            @csrf
            <input type="hidden" name="status_pkp" id="status_pkp" value=" {{ $status_pkp === 'perusahaan' ? 1 : 0 }} ">
            <div class = "row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Customer</h5>
                            <div class="col-12 my-3">
                                <div class="form-group">
                                    <label for="customer_baru_lama">
                                        <h6>Customer Baru / Lama?</h6>
                                    </label>
                                    <select name="customer_baru_lama" id="customer_baru_lama" class="form-control select2"
                                        required>
                                        <option value="" disabled selected>Pilih Status</option>
                                        <option value="1">Baru</option>
                                        <option value="2">Lama</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12" id="form-customer">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form Detail Service dan Kalibrasi</h5>
                                    <div class="row">
                                        @if (auth()->user()->is_super_admin == 1)
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <label for="sales" class="form-label">
                                                    <h6>Pilih Sales</h6>
                                                </label>
                                                <select class="form-select select-2" name="sales" id="sales" data-width="100%">
                                                    <option selected disabled>Pilih Sales</option>
                                                </select>
                                            </div>
                                        @endif

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="perihal" class="form-label">
                                                <h6>Perihal</h6>
                                            </label>
                                            <input type="text" name="perihal" id="perihal" class="form-control"
                                                value="" required>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="status" class="form-label">
                                                <h6>Pilih Status</h6>
                                            </label>
                                            <select class="form-select select-2" name="status" id="status" data-width="100%">
                                                <option selected disabled>Pilih Status</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="mekanisme_payment" class="form-label">
                                                <h6>Mekanisme Payment</h6>
                                            </label>
                                            <select class="form-select" name="mekanisme_payment" id="mekanisme_payment">
                                                <option selected disabled>Pilih Mekanisme Payment</option>
                                                <option value="top">TOP</option>
                                                <option value="cbd">CBD</option>
                                                <option value="cod">COD</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="pihak_pengirim" class="form-label">
                                                <h6>Pihak Pengirim</h6>
                                            </label>
                                            <input type="text" name="pihak_pengirim" id="pihak_pengirim"
                                                class="form-control" value="">
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="mekanisme_pengirim" class="form-label">
                                                <h6>Mekanisme Pengiriman</h6>
                                            </label>
                                            <input type="text" name="mekanisme_pengirim" id="mekanisme_pengirim"
                                                class="form-control" value="">
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-sm-6 my-3">
                                            <label for="category" class="form-label">
                                                <h6>Kategori</h6>
                                            </label>
                                            <select class="form-select" name="category" id="category" data-width="100%">
                                                <option selected disabled>Pilih Kategori Barang</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 my-3">
                                            <label for="serialSelect" class="form-label">
                                                <h6>Serial Number</h6>
                                            </label>

                                            <input type="text" name="serial_number" id="serial_number"
                                                class="form-control" value="">
                                            </select>
                                        </div>

                                        <div class="col-lg-3 col-sm-6 my-3">
                                            <label for="type" class="form-label">
                                                <h6>Tipe</h6>
                                            </label>
                                            <input type="text" name="type" id="type" class="form-control"
                                                value="">
                                        </div>

                                        <div class="col-lg-3 col-sm-6 my-3">
                                            <label for="brand" class="form-label">
                                                <h6>Brand</h6>
                                            </label>
                                            <input type="text" name="brand" id="brand" class="form-control"
                                                value="">
                                        </div>

                                        <div class="col-12 text-right">
                                            <button type="button" class="btn btn-primary btn-tambah-item" data-id="produk">Tambah Item</button>
                                        </div>

                                        <div class="col-12 my-3 form-item">
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr id="table-head-item">
                                                            <th style="width: 20%;">Kategori</th>
                                                            <th style="width: 20%;">Serial Number</th>
                                                            <th style="width: 20%;">Tipe Barang</th>
                                                            <th style="width: 20%;">Brand</th>
                                                            <th style="width: 10%;">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                                <ul class="list-group" id="table-item">

                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12" id="form-catatan">
                                            <div class="row">
                                                <div class="col-lg-6 col-sm-12 my-3">
                                                    <label for="catatan_input">
                                                        <h6>Catatan</h6>
                                                    </label>
                                                    <input type="text" name="catatan_input" id="catatan_input"
                                                        class="form-control" value="">
                                                </div>
                                                <div class="col-lg-6 col-sm-12 my-3">
                                                    <button type="button" class="btn btn-primary"
                                                        style="margin-top: 4%;" id="btn-tambah-catatan">Tambah
                                                        Catatan</button>
                                                </div>
                                            </div>
                                            <div class="col-12 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6 class="card-title mb-3">Daftar Catatan</h6>
                                                        <ul class="list-group" id="list-catatan">

                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 text-right">
                <input class="btn btn-primary" button style="float: right" type="submit" value="Tambah Data">
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sortablejs/Sortable.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#customer_baru_lama').select2({
                placeholder: 'Pilih Status Customer',
            });

            $('#customer_baru_lama').change(function() {
                var status = $(this).val();
                if (status == 1) {
                    var html = `
                    <div class="row">
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="nama_customer" class="form-label">
                                <h6>Nama Customer*</h6>
                            </label>
                            <input type="text" name="nama_customer" id="nama_customer"
                                class="form-control" value="" required>
                            <small class="text-danger">*Wajib diisi</small>
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="tipe_identitas" class="form-label">
                                <h6>Tipe Identitas</h6>
                            </label>
                            <input type="text" name="tipe_identitas" id="tipe_identitas"
                                class="form-control" value="">
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="no_identitas" class="form-label">
                                <h6>Nomor Identitas</h6>
                            </label>
                            <input type="text" name="no_identitas" id="no_identitas"
                                class="form-control" value="">
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="tgl_lahir" class="form-label">
                                <h6>Tanggal Lahir</h6>
                            </label>
                            <input type="date" name="tgl_lahir" id="tgl_lahir"
                                class="form-control" value="">
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="no_hp_customer" class="form-label">
                                <h6>Nomor HP Customer*</h6>
                            </label>
                            <input type="tel" name="no_hp_customer" id="no_hp_customer"
                                class="form-control" value="" required>
                            <small class="text-danger">*Wajib diisi</small>
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="alamat_customer" class="form-label">
                                <h6>Alamat Customer*</h6>
                            </label>
                            <textarea class="form-control" name="alamat_customer" id="alamat_customer"> </textarea>
                            <small class="text-danger">*Wajib diisi</small>
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="email_customer" class="form-label">
                                <h6>Email Customer</h6>
                            </label>
                            <input type="email" name="email_customer" id="email_customer"
                                class="form-control" value="">
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="nama_perusahaan" class="form-label">
                                <h6>Nama Perusahaan</h6>
                            </label>
                            <input type="text" name="nama_perusahaan" id="nama_perusahaan"
                                class="form-control" value="">
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="grade_customer" class="form-label">
                                <h6>Grade Customer</h6>
                            </label>
                            <select name="grade_customer" id="grade_customer" class="grade_customer form-control select2" required>
                                <option value="A">Grade A</option>
                                <option value="B">Grade B</option>
                                <option value="C" selected>Grade C</option>
                                <option value="Mitra">Grade Mitra</option>
                            </select>
                        </div>
                    </div>
                `
                    $('#form-customer').html(html);
                    $('.grade_customer').select2();
                } else if (status == 2) {
                    var html = `
                        <div class="form-group">
                            <label for="customer_id">
                                <h6>Pilih Customer</h6>
                            </label>
                            <select name="customer_id" id="customer_id" class="customer_id form-control select2" required>
                                <option value="" disabled selected>Pilih Customer</option>
                            </select>
                        </div>
                `
                    $('#form-customer').html(html);
                    $('.customer_id').select2({
                        placeholder: 'Pilih Customer',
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
                                            text: item.text,
                                            id: item.id
                                        }
                                    })
                                }
                            },
                        },
                        allowClear: true,
                        // dropdownParent: $('#modalTambah'),
                    });
                }
            });

            // Select 2 Init
            @if (auth()->user()->is_super_admin == 1)
                $('#sales').select2({
                    placeholder: 'Pilih Sales',
                    // Ajax Get Data Produk
                    ajax: {
                        url: "{{ route('select2.data_user') }}",
                        dataType: 'json',
                        type: 'GET',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: $.map(data, function(item) {
                                    return {
                                        text: item.name,
                                        id: item.id
                                    }
                                })
                            }
                        },
                    },
                    allowClear: true,
                    // dropdownParent: $('#modalTambah'),
                });
            @endif

            $("#status").select2({
                data: [{
                    id: 1,
                    text: 'Service'
                }, {
                    id: 2,
                    text: 'Kalibrasi'
                }]
            })

            $("#category").select2({
                data: [{
                    id: 'total_station',
                    text: 'Total Station'
                }, {
                    id: 'autolevel',
                    text: 'Autolevel'
                }, {
                    id: 'theodolite',
                    text: 'Theodolite'
                }, {
                    id: 'tribach',
                    text: 'Tribach'
                }, {
                    id: 'gnss',
                    text: 'GNSS'
                }, {
                    id: 'drone',
                    text: "Drone"
                }]
            })

            // tambah item
            // Init Sortable
            var listItem = $('#table-item')[0];

            var listItemSortable = new Sortable(listItem, {
                animation: 150,
                ghostClass: 'bg-light',
            });
            $('.btn-tambah-item').click(function() {
                var kategori_text = $('#category option:selected').text();
                var kategori = $('#category').val();
                if (kategori == null || kategori == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Category tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }
                var serial_number = $('#serial_number').val();
                if (serial_number == null || serial_number == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Serial number tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }
                var tipe = $('#type').val();
                if (tipe == null || tipe == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Tipe tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }
                var brand = $('#brand').val();
                if (brand == null || brand == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Brand tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var html = `
                    <li class="list-group-item">
                        <table class="table">
                            <tr>
                                <td style="width: 20%;">
                                    <input type="hidden" name="kategori[]" value="${kategori}" readonly>
                                    <input type="text" name="kategori_text[]" value="${kategori_text}" class="form-control" readonly>
                                </td>
                                <td style="width: 20%;">
                                    <input type="text" name="serial_number[]" value="${serial_number}" class="form-control readonly">
                                </td>
                                <td style="width: 20%;">
                                    <input type="text" name="tipe[]" value="${tipe}" class="form-control">
                                </td>
                                <td style="width: 20%;">
                                    <input type="text" name="brand[]" value="${brand}" class="form-control">
                                </td>
                                <td style="width: 10%;">
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus-item">Hapus</button>
                                </td>
                            </tr>
                        </table>
                    </li>`

                $('#table-item').append(html);

                $('#produk_id_select').val('').trigger('change');
                $('#serial_number').val('');
                $('#type').val('');
                $('#brand').val('');
            });

            $(document).on('click', '.btn-hapus-item', function() {
                $(this).closest('.list-group-item').remove();
            });

            // Untuk Catatan
            // Init Sortable
            var listCatatan = $('#list-catatan')[0];

            var listCatatanSortable = new Sortable(listCatatan, {
                animation: 150,
                ghostClass: 'bg-light',
            });

            $('#btn-tambah-catatan').click(function() {
                var catatan = $('#catatan_input').val();
                if (catatan == null || catatan == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Catatan tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var html = `
                <li class="list-group-item">
                    <table class="table">
                        <tr>
                            <td>
                                <input type="text" class="form-control" name="catatan[]" value="${catatan}">
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm btn-hapus-catatan">Hapus</button>
                            </td>
                        </tr>
                    </table>
                </li>`;
                $('#list-catatan').append(html)
                $('#catatan_input').val('');
            });

            $(document).on('click', '.btn-hapus-catatan', function() {
                $(this).closest('.list-group-item').remove();
            });

            // Tambah Data
            $('#form-tambah').submit(function(e) {
                e.preventDefault();
                var data = $(this).serializeArray();
                $('#btn-submit').prop('disabled', true);
                $.ajax({
                    url: "{{ route('service-kalibrasi.store') }}",
                    method: "POST",
                    data: $(this).serialize(),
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
                        if (res.status == 'success') {
                            Swal.fire({
                                title: "Sukses",
                                text: res.message,
                                icon: "success",
                                button: "OK",
                            }).then((value) => {
                                window.location.href = res.redirect;
                            });
                        }
                        if (res.status == 'error') {
                            Swal.fire({
                                title: "Error",
                                text: res.message,
                                icon: "error",
                                button: "OK",
                            })
                        }
                        $('#btn-submit').prop('disabled', false);
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        Swal.fire({
                            title: "Failed!",
                            text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                            icon: "error",
                            button: "OK",
                        });
                        $('#btn-submit').prop('disabled', false);
                    }
                });
            });
        });
    </script>
@endsection
