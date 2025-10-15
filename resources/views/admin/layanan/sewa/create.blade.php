@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/image-uploader/image-uploader.css') }}">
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
                    <a href="{{ route('sewa.index', $status_pkp) }}">Daftar Transaksi Sewa</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page"> {{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('sewa.store') }}" id="form-tambah" method="POST">
            @csrf
            {{-- Deklarasi Status PKP --}}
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
                                    <h5 class="mb-3">Form Detail Sewa</h5>
                                    <div class="row">
                                        @if (auth()->user()->is_super_admin == 1)
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <label for="sales" class="form-label">
                                                    <h6>Pilih Sales</h6>
                                                </label>
                                                <select class="form-select select-2" name="sales" id="sales">
                                                    <option selected disabled>Pilih Sales</option>
                                                </select>
                                            </div>
                                        @endif
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="status_durasi_sewa" class="form-label">
                                                <h6>Pilih Durasi Sewa</h6>
                                            </label>
                                            <select class="form-select" name="status_durasi_sewa" id="status_durasi_sewa">
                                                <option selected disabled>Pilih Durasi Sewa</option>
                                                <option value="1">Harian</option>
                                                <option value="2">Mingguan</option>
                                                <option value="3">Bulanan</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="nomor_perjanjian" class="form-label">
                                                <h6>Nomor Perjanjian</h6>
                                            </label>
                                            <input type="text" name="nomor_perjanjian" id="nomor_perjanjian"
                                                class="form-control" value="">
                                        </div>

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="perihal" class="form-label">
                                                <h6>Perihal Sewa</h6>
                                            </label>
                                            <input type="text" name="perihal" id="perihal" class="form-control"
                                                value="" required>
                                        </div>

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="purchasing_order" class="form-label">
                                                <h6>Purchasing Order</h6>
                                            </label>
                                            <input type="text" name="purchasing_order" id="purchasing_order"
                                                class="form-control" value="">
                                        </div>

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="tgl_mulai_sewa" class="form-label">
                                                <h6>Tanggal Mulai Sewa</h6>
                                            </label>
                                            <input type="date" name="tgl_mulai_sewa" id="tgl_mulai_sewa"
                                                class="form-control" value="" required>
                                        </div>

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="tgl_selesai_sewa" class="form-label">
                                                <h6>Tanggal Selesai Sewa</h6>
                                            </label>
                                            <input type="date" name="tgl_selesai_sewa" id="tgl_selesai_sewa"
                                                class="form-control" value="" required>
                                        </div>

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="lokasi_sewa" class="form-label">
                                                <h6>Lokasi Sewa</h6>
                                            </label>
                                            <input type="text" name="lokasi_sewa" id="lokasi_sewa"
                                                class="form-control" value="">
                                        </div>

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="biaya_pengiriman" class="form-label">
                                                <h6>Biaya Pengiriman</h6>
                                            </label>
                                            <input type="text" name="biaya_pengiriman" id="biaya_pengiriman"
                                                class="form-control autonumeric" value="">
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="diskon" class="form-label">
                                                <h6>Diskon / Potongan Harga</h6>
                                            </label>
                                            <input type="text" name="diskon" id="diskon"
                                                class="form-control autonumeric" value="">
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
                                        <div class="col-lg-4 col-sm-12 my-3">
                                            <label for="produk_id_select" class="form-label">
                                                <h6>Produk</h6>
                                            </label>
                                            <select class="form-select" name="produk_id_select" id="produk_id_select">
                                                <option selected disabled>Pilih Produk</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4 col-sm-12 my-3">
                                            <label for="harga_produk_input" class="form-label">
                                                <h6>Harga Produk</h6>
                                            </label>
                                            <input type="text" name="harga_produk_input" id="harga_produk_input"
                                                class="form-control autonumeric" value="">
                                        </div>
                                        <div class="col-lg-4 col-sm-12 my-3">
                                            <button type="button" class="btn btn-primary btn-tambah-item"
                                                data-id="produk" style="margin-top: 5%;">Tambah Produk</button>
                                        </div>

                                        <div class="col-3 my-3">
                                            <label for="aksesoris_id_select" class="form-label">
                                                <h6>Aksesoris</h6>
                                            </label>
                                            <select class="form-select" name="aksesoris_id_select"
                                                id="aksesoris_id_select">
                                                <option selected disabled>Pilih Aksesoris</option>
                                            </select>
                                        </div>
                                        <div class="col-2 my-3">
                                            <label for="aksesoris_stok_input" class="form-label">
                                                <h6>Input Stok</h6>
                                            </label>
                                            <input type="number" name="aksesoris_stok_input" class="form-control"
                                                id="aksesoris_stok_input" value="">
                                        </div>
                                        <div class="col-3 my-3">
                                            <label for="harga_aksesoris_input" class="form-label">
                                                <h6>Harga Aksesoris</h6>
                                            </label>
                                            <input type="text" name="harga_aksesoris_input" id="harga_aksesoris_input"
                                                class="form-control autonumeric" value="">
                                        </div>
                                        <div class="col-4 my-3">
                                            <button type="button" class="btn btn-primary btn-tambah-item"
                                                data-id="aksesoris" style="margin-top: 5%;">Tambah Aksesoris</button>
                                        </div>
                                        <div class="col-12 grid-margin stretch-card">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title mb-3">Daftar Barang</h6>
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr id="table-head-item">
                                                                <th style="width: 40%;" class="text-start">Nama Produk / Aksesoris</th>
                                                                <th style="width: 20%;" class="text-start">Qty</th>
                                                                <th style="width: 20%;" class="text-start">Harga</th>
                                                                <th style="width: 20%;" class="text-start ms-3">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                    <ul class="list-group" id="list-item">

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12" id="form-catatan">
                                            <div class="row">
                                                <div class="col-6 my-3">
                                                    <label for="catatan_input" class="form-label">
                                                        <h6>Catatan</h6>
                                                    </label>
                                                    <input type="text" name="catatan_input" id="catatan_input"
                                                        class="form-control" value="">
                                                </div>
                                                <div class="col-4 my-3">
                                                    <button type="button" class="btn btn-primary"
                                                        style="margin-top: 6%;" id="btn-tambah-catatan">Tambah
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
                <div class="col-lg-12 col-sm-12 grid-margin">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form Invoices</h5>
                                    <div class="row">
                                        <div class="col-12 my-3">
                                            <label for="status_invoice_proforma" class="form-label">
                                                <h6>Buat Proforma atau Invoice?</h6>
                                            </label>
                                            <select name="status_invoice_proforma" id="status_invoice_proforma" class="form-control select2 status_invoice_proforma" required>
                                                <option value="" disabled selected>Pilih Status</option>
                                                <option value="1">Proforma</option>
                                                <option value="2">Invoice</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="tgl_cetak_invoice">
                                                <h6>Tanggal Cetak Invoice</h6>
                                            </label>
                                            <input type="date" name="tgl_cetak_invoice" id="tgl_cetak_invoice"
                                                class="form-control" value="">
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="tgl_jatuh_tempo">
                                                <h6>Tanggal Jatuh Tempo</h6>
                                            </label>
                                            <input type="date" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo"
                                                class="form-control" value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="form-group">
                                                <label for="status_termin">
                                                    <h6>Jadikan Pembayaran Sebagai Termin?</h6>
                                                </label>
                                                <select name="status_termin" id="status_termin"
                                                    class="form-control select2 status_termin" required>
                                                    <option value="" disabled selected>Pilih Status</option>
                                                    <option value="1">Ya</option>
                                                    <option value="0">Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="form-group">
                                                <label for="status_termin">
                                                    <h6>Jadikan Pembayaran Sebagai PPh 23?</h6>
                                                </label>
                                                <select name="status_pph_23" id="status_pph_23"
                                                    class="form-control select2 status_pph_23" required>
                                                    <option value="" disabled selected>Pilih Status</option>
                                                    <option value="1">Ya</option>
                                                    <option value="0">Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-4 form-termin">
                                            <div class="row">
                                                <div class="col-1">
                                                    <label for="nomor_termin_input" class="form-label">Termin ke-</label>
                                                    <input type="number" name="nomor_termin_input"
                                                        id="nomor_termin_input" class="form-control" value="">
                                                </div>
                                                <div class="col-1">
                                                    <label for="persentase_input" class="form-label">Persentase</label>
                                                    <input type="number" name="persentase_input" id="persentase_input"
                                                        class="form-control" value="">
                                                </div>
                                                <div class="col-2">
                                                    <label for="tgl_cetak_invoice_input" class="form-label">Tanggal Cetak
                                                        Invoice</label>
                                                    <input type="date" name="tgl_cetak_invoice_input"
                                                        id="tgl_cetak_invoice_input" class="form-control" value="">
                                                </div>
                                                <div class="col-2">
                                                    <label for="tgl_jatuh_tempo_input" class="form-label">Tanggal Jatuh
                                                        Tempo</label>
                                                    <input type="date" name="tgl_jatuh_tempo_input"
                                                        id="tgl_jatuh_tempo_input" class="form-control" value="">
                                                </div>
                                                <div class="col-2">
                                                    <button type="button" class="btn btn-primary"
                                                        style="margin-top: 10%;" id="btn-tambah-termin">Tambah
                                                        Termin</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 my-3 form-termin">
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr id="table-head-termin">
                                                            <th style="width: 3%;">Termin Ke-</th>
                                                            <th style="width: 5%;">Persentase</th>
                                                            <th style="width: 10%;">Tanggal Cetak Invoice</th>
                                                            <th style="width: 10%;">Tanggal Jatuh Tempo</th>
                                                            <th style="width: 20%;">Status Termin</th>
                                                            <th style="width: 10%;">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="table-termin">

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 text-right">
                    <button class="btn btn-primary" button style="float: right" id="btn-submit" type="submit">Tambah
                        Data</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sortablejs/Sortable.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/image-uploader/image-uploader.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Hide Form Termin First
            $('.form-termin').hide();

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
            $('#status_durasi_sewa').select2({
                placeholder: 'Pilih Durasi',
            });

            $('#produk_id_select').select2({
                placeholder: 'Pilih Produk',
                // Ajax Get Data Produk
                ajax: {
                    url: "{{ route('select2.data_produk_sewa') }}",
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
            });

            $('#aksesoris_id_select').select2({
                placeholder: 'Pilih Aksesoris',
                // Ajax Get Data Produk
                ajax: {
                    url: "{{ route('select2.data_aksesoris') }}",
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
            });

            // Autonumeric
            AutoNumeric.multiple('.autonumeric', {
                decimalCharacter: ',',
                digitGroupSeparator: '.',
                decimalPlaces: 0,
                minimumValue: 0,
            });

            // Untuk Termin
            $('.status_termin').change(function() {
                var status = $(this).val();
                if (status == 1) {
                    $('.form-termin').show();
                    $('#tgl_cetak_invoice').attr('disabled', true);
                    $('#tgl_jatuh_tempo').attr('disabled', true);
                    $('#status_invoice_proforma').attr('disabled', true);
                } else {
                    $('.form-termin').hide();
                    $('#tgl_cetak_invoice').attr('disabled', false);
                    $('#tgl_jatuh_tempo').attr('disabled', false);
                    $('#status_invoice_proforma').attr('disabled', false);
                }
            });

            $('#btn-tambah-termin').click(function() {
                var nomor_termin_input = $('#nomor_termin_input').val();

                if (nomor_termin_input == '' || nomor_termin_input == null) {
                    swal({
                        title: "Gagal",
                        text: "Nomor Termin tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var persentase_input = $('#persentase_input').val();

                if (persentase_input == '' || persentase_input == null) {
                    swal({
                        title: "Gagal",
                        text: "Persentase tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var tgl_cetak_invoice_input = $('#tgl_cetak_invoice_input').val();
                var tgl_jatuh_tempo_input = $('#tgl_jatuh_tempo_input').val();

                var html = `
                    <tr class="list-termin">
                        <td>
                            <input type="number" name="nomor[]" class="form-control-plaintext" value="` +
                    nomor_termin_input + `">
                        </td>
                        <td>
                            <input type="number" name="persentase[]" class="form-control-plaintext" value="` +
                    persentase_input + `">
                        </td>
                        <td>
                            <input type="date" name="tgl_cetak_invoice[]" class="form-control-plaintext" value="` +
                    tgl_cetak_invoice_input + `">
                        <td>
                            <input type="date" name="tgl_jatuh_tempo[]" class="form-control-plaintext" value="` +
                    tgl_jatuh_tempo_input + `">
                        </td>
                        <td>
                            <select name="status_aktif[]" class="form-control">
                                <option value="0">Tidak Aktif</option>
                                <option value="1">Aktif (Proforma)</option>
                                <option value="2">Aktif (Invoice)</option>
                            </select>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm btn-hapus-termin">Hapus</button>
                        </td>
                    </tr>
                `;

                $('#table-termin').append(html);
                $('#nomor_termin_input').val('');
                $('#persentase_input').val('');
                $('#tgl_jatuh_tempo_input').val('');
            });

            $(document).on('click', '.btn-hapus-termin', function() {
                $(this).closest(".list-termin").remove();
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
                </li>
                `;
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
                // // console.log(data);
                // var order = listItemSortable.toArray();
                // console.log(order);
                $('#btn-submit').prop('disabled', true);
                $.ajax({
                    url: "{{ route('sewa.store') }}",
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

    {{-- untuk aksesoris dan produk --}}
    <script>
        $(document).ready(function() {
            // Init Sortable
            var listItem = $('#list-item')[0];
            var listItemSortable = new Sortable(listItem, {
                animation: 150,
                ghostClass: 'bg-light',
            });

            let jumlah_item = 0;
            $('.btn-tambah-item').click(function() {
                if ($(this).data('id') == 'produk') {
                    // Untuk Produk
                    var data_text = $('#produk_id_select option:selected').text();
                    var data_id = $('#produk_id_select').val();

                    if (data_id == null || data_id == '') {
                        Swal.fire({
                            title: "Gagal",
                            text: "Produk tidak boleh kosong",
                            icon: "error",
                            button: "OK",
                        });
                        return false;
                    }

                    // var data_harga = $('#harga_produk_input').val();
                    var data_harga = AutoNumeric.getAutoNumericElement('#harga_produk_input').getNumber();
                    if (data_harga != 0 && (data_harga == null || data_harga == '')) {
                        Swal.fire({
                            title: "Gagal",
                            text: "Harga tidak boleh kosong",
                            icon: "error",
                            button: "OK",
                        });
                        return false;
                    }

                    var html = `
                        <li class="list-group-item">
                            <table class="table">
                                <tr>
                                    <td style="width: 40%;">
                                        <input type="hidden" name="produk_aksesoris_id[]" value="${data_id}_produk" readonly>
                                        <input type="text" name="nama_produk_aksesoris[]" value="${data_text}" class="form-control" readonly>
                                    </td>
                                    <td style="width: 20%;">
                                        <input type="number" name="qty_produk_aksesoris[]" value="1" class="form-control">
                                    </td>
                                    <td style="width: 20%;">
                                        <input type="text" name="harga_produk_aksesoris[]" value="${data_harga}" class="form-control harga">
                                    </td>
                                    <td class="d-flex gap-2">
                                        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#item${jumlah_item}"
                                            aria-expanded="false" aria-controls="item${jumlah_item}">
                                            <i class="link-icon" height="15" width="15" data-feather="camera"></i>
                                        </button>

                                        <button type="button" class="btn btn-danger btn-hapus-item">
                                            <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            </table>
                            <div class="input-images collapse" id="item${jumlah_item}" data-index="${jumlah_item}"></div>
                        </li>
                    `

                    $('#produk_id_select').val('').trigger('change');
                    $('#harga_produk_input').val('');
                } else if ($(this).data('id') == 'aksesoris') {
                    // Untuk Aksesoris
                    var data_text = $('#aksesoris_id_select option:selected').text();
                    var data_id = $('#aksesoris_id_select').val();

                    if (data_id == null || data_id == '') {
                        Swal.fire({
                            title: "Gagal",
                            text: "Aksesoris tidak boleh kosong",
                            icon: "error",
                            button: "OK",
                        });
                        return false;
                    }

                    var data_qty = $('#aksesoris_stok_input').val();
                    if (data_qty == null || data_qty == '' || data_qty == 0) {
                        Swal.fire({
                            title: "Gagal",
                            text: "Stok tidak boleh kosong",
                            icon: "error",
                            button: "OK",
                        });
                        return false;
                    }

                    var data_harga = $('#harga_aksesoris_input').val();
                    if (data_harga != 0 && (data_harga == null || data_harga == '')) {
                        Swal.fire({
                            title: "Gagal",
                            text: "Harga tidak boleh kosong",
                            icon: "error",
                            button: "OK",
                        });
                        return false;
                    }

                    var html = `
                        <li class="list-group-item">
                            <table class="table">
                                <tr>
                                    <td style="width: 40%;">
                                        <input type="hidden" name="produk_aksesoris_id[]" value="${data_id}_aksesoris" readonly>
                                        <input type="text" name="nama_produk_aksesoris[]" value="${data_text}" class="form-control" readonly>
                                    </td>
                                    <td style="width: 20%;">
                                        <input type="number" name="qty_produk_aksesoris[]" value="${data_qty}" class="form-control">
                                    </td>
                                    <td style="width: 20%;">
                                        <input type="text" name="harga_produk_aksesoris[]" value="${data_harga}" class="form-control harga">
                                    </td>
                                    <td class="d-flex gap-2">
                                        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#item${jumlah_item}"
                                            aria-expanded="false" aria-controls="item${jumlah_item}">
                                            <i class="link-icon" height="15" width="15" data-feather="camera"></i>
                                        </button>

                                        <button type="button" class="btn btn-danger btn-hapus-item">
                                            <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            </table>
                            <div class="input-images collapse" id="item${jumlah_item}" data-index="${jumlah_item}"></div>
                        </li>
                    `;

                    $('#aksesoris_id_select').val('').trigger('change');
                    $('#aksesoris_stok_input').val('');
                    $('#harga_aksesoris_input').val('');
                }
                $('#list-item').append(html);
                // Init Autonumeric to harga class
                $('.harga').each(function() {
                    // Check if .harga has AutoNumeric or not
                    if (AutoNumeric.isManagedByAutoNumeric(this) == false) {
                        new AutoNumeric(this, {
                            decimalCharacter: ',',
                            digitGroupSeparator: '.',
                            decimalPlaces: 0,
                            minimumValue: 0,
                        });
                    }
                });

                feather.replace()
                const new_id = '#item' + jumlah_item
                $(new_id).imageUploader({
                    imagesInputName: 'photos_' + jumlah_item,
                });
                jumlah_item++;
            });

            $(document).on('click', '.btn-hapus-item', function() {
                $(this).closest('.list-group-item').remove();
            });
        })
    </script>
@endsection
