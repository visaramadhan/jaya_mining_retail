@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
@endsection
@section('content')
    {{-- @dd($service_kalibrasi, $group_barang_kalibrasi, $group_barang_service, $catatan_service_kalibrasi, $status_pkp, $title) --}}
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
        <input type="hidden" name="status_pkp" id="status_pkp" value=" {{ $status_pkp === 'perusahaan' ? 1 : 0 }} ">
        <div class="flex-wrap d-flex justify-content-between align-items-center grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('service-kalibrasi.update', $service_kalibrasi->id) }}" id="form-update" method="POST">
            @csrf
            <div class = "row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Customer</h5>
                            <div class="col-12" id="form-customer">
                                <div class="row">
                                    <div class="my-3 col-12">
                                        <div class="form-group">
                                            <label class="form-label" for="ubah_customer">
                                                <h6>Ubah Customer?</h6>
                                            </label>
                                            <select name="ubah_customer" id="ubah_customer" class="form-control select-2">
                                                <option value="0">Tidak</option>
                                                <option value="1">Ubah</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-customer">
                                        <div class="row">
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="nama_customer">
                                                    <h6>Nama Customer*</h6>
                                                </label>
                                                <input type="text" name="nama_customer" id="nama_customer" class="form-control"
                                                    value="{{ $service_kalibrasi->nama_customer }}" required>
                                                <small class="text-danger">*Wajib diisi</small>
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="tgl_lahir">
                                                    <h6>Tanggal Lahir*</h6>
                                                </label>
                                                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control"
                                                    value="{{ $service_kalibrasi->tgl_lahir }}">
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="no_hp_customer">
                                                    <h6>Nomor HP Customer*</h6>
                                                </label>
                                                <input type="tel" name="no_hp_customer" id="no_hp_customer" class="form-control"
                                                    value="{{ $service_kalibrasi->no_hp_customer }}" required>
                                                <small class="text-danger">*Wajib diisi</small>
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="alamat_customer">
                                                    <h6>Alamat Customer*</h6>
                                                </label>
                                                <textarea class="form-control" name="alamat_customer" id="alamat_customer">{{ $service_kalibrasi->alamat_customer }} </textarea>
                                                <small class="text-danger">*Wajib diisi</small>
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="email_customer">
                                                    <h6>Email Customer</h6>
                                                </label>
                                                <input type="email" name="email_customer" id="email_customer" class="form-control"
                                                    value="{{ $service_kalibrasi->email_customer }}">
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="nama_perusahaan">
                                                    <h6>Nama Perusahaan</h6>
                                                </label>
                                                <input type="text" name="nama_perusahaan" id="nama_perusahaan"
                                                    class="form-control" value="{{ $service_kalibrasi->nama_perusahaan }}">
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="grade_customer">
                                                    <h6>Grade Customer</h6>
                                                </label>
                                                <select name="grade_customer" id="grade_customer" class="grade_customer form-control select2" required>
                                                    {{-- Array grade customer --}}
                                                    @php
                                                        $grade_customer = [
                                                            0 => [
                                                                'id' => 'A',
                                                                'nama' => 'Grade A',
                                                            ],
                                                            1 => [
                                                                'id' => 'B',
                                                                'nama' => 'Grade B',
                                                            ],
                                                            2 => [
                                                                'id' => 'C',
                                                                'nama' => 'Grade C',
                                                            ],
                                                            3 => [
                                                                'id' => 'Mitra',
                                                                'nama' => 'Grade Mitra',
                                                            ]
                                                        ]
                                                    @endphp
                                                    @foreach ($grade_customer as $grade )
                                                        <option value="{{$grade['id']}}" {{$service_kalibrasi->grade_customer == $grade['id'] ? 'selected' : ''}}> {{$grade['nama']}} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-customer-ubah">
                                        <div class="row">
                                            <div class="my-3 col-12">
                                                <div class="form-group">
                                                    <label class="form-label" for="customer_baru_lama">
                                                        <h6>Customer Baru / Lama?</h6>
                                                    </label>
                                                    <select name="customer_baru_lama" id="customer_baru_lama" class="form-control select-2">
                                                        <option selected disabled>Pilih salah satu</option>
                                                        <option value="1">Baru</option>
                                                        <option value="2">Lama</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-customer-baru-lama">

                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                            <div class="my-3 col-lg-12 col-sm-12">
                                                <label for="sales" class="form-label">
                                                    <h6>Pilih Sales</h6>
                                                </label>
                                                <select class="form-select select-2" name="sales" id="sales">
                                                    @isset($service_kalibrasi->sales)
                                                        <option value="{{ $service_kalibrasi->sales }}">
                                                            {{ $service_kalibrasi->nama_sales }}</option>
                                                    @endisset
                                                </select>
                                            </div>
                                        @endif

                                        <div class="my-3 col-12">
                                            <label for="perihal">
                                                <h6>Perihal</h6>
                                            </label>
                                            <input type="text" name="perihal" id="perihal" class="form-control"
                                                value="{{ $service_kalibrasi->perihal }}" required>
                                        </div>

                                        <div class="my-3 col-lg-6 col-md-12">
                                            <label for="purchasing_order">
                                                <h6>Purchasing Order</h6>
                                            </label>
                                            <input type="text" name="purchasing_order" id="purchasing_order" class="form-control"
                                                value="{{ $service_kalibrasi->purchasing_order }}">
                                        </div>

                                        <div class="my-3 col-lg-6 col-md-12">
                                            <label for="tgl_pengiriman">
                                                <h6>Tanggal Pengiriman</h6>
                                            </label>
                                            <input type="date" name="tgl_pengiriman" id="tgl_pengiriman" class="form-control"
                                                value="{{ $service_kalibrasi->tgl_pengiriman }}">
                                        </div>

                                        @if($service_kalibrasi->status_pkp == 0)
                                            <div class="my-3 col-lg-12">
                                                <label for="biaya_pengiriman">
                                                    <h6>Biaya Pengiriman</h6>
                                                </label>
                                                <input type="text" name="biaya_pengiriman" id="biaya_pengiriman" class="form-control harga"
                                                    value="{{ $service_kalibrasi->biaya_pengiriman }}">
                                            </div>
                                        @endif

                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="mekanisme_payment" class="form-label">
                                                <h6>Mekanisme Payment</h6>
                                            </label>
                                            <select class="form-select" name="mekanisme_payment" id="mekanisme_payment">
                                                <option selected disabled>Pilih Mekanisme Payment</option>
                                                <option value="top" {{$service_kalibrasi->mekanisme_payment == 'top' ? 'selected' : ''}}>TOP</option>
                                                <option value="cbd" {{$service_kalibrasi->mekanisme_payment == 'cbd' ? 'selected' : ''}}>CBD</option>
                                                <option value="cod" {{$service_kalibrasi->mekanisme_payment == 'cod' ? 'selected' : ''}}>COD</option>
                                            </select>
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="pihak_pengirim" class="form-label">
                                                <h6>Pihak Pengirim</h6>
                                            </label>
                                            <input type="text" name="pihak_pengirim" id="pihak_pengirim"
                                                class="form-control" value="{{$service_kalibrasi->pihak_pengirim}}">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="mekanisme_pengirim" class="form-label">
                                                <h6>Mekanisme Pengiriman</h6>
                                            </label>
                                            <input type="text" name="mekanisme_pengirim" id="mekanisme_pengirim"
                                                class="form-control" value="{{$service_kalibrasi->mekanisme_pengirim}}">
                                        </div>

                                        <input type="hidden" name="status" id="status" value="{{ $service_kalibrasi->status }}">

                                        <div class="my-3 col-6">
                                            <label for="category" class="form-label">
                                                <h6>Kategori</h6>
                                            </label>
                                            <select class="form-select" name="category" id="category">
                                                <option selected disabled>Pilih Kategori Barang</option>
                                            </select>
                                        </div>
                                        <div class="my-3 col-6">
                                            <label for="serialSelect" class="form-label">
                                                <h6>Serial Number</h6>
                                            </label>

                                            <input type="text" name="serial_number" id="serial_number"
                                                class="form-control" value="">
                                            </select>
                                        </div>

                                        <div class="my-3 col-6">
                                            <label for="type">
                                                <h6>Tipe</h6>
                                            </label>
                                            <input type="text" name="type" id="type" class="form-control"
                                                value="">
                                        </div>

                                        <div class="my-3 col-6">
                                            <label for="brand">
                                                <h6>Brand</h6>
                                            </label>
                                            <input type="text" name="brand" id="brand" class="form-control"
                                                value="">
                                        </div>

                                        <div class="text-right col-12">
                                            <button type="button" class="btn btn-primary btn-tambah-item"
                                                data-id="produk" style="float: right">Tambah Item</button>
                                        </div>

                                        <div class="my-3 col-12 form-item">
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
                                                    @if($service_kalibrasi->status == 2)
                                                        @foreach ($group_barang_kalibrasi as $barang_kalibrasi)
                                                            <li class="list-group-item">
                                                                <table class="table">
                                                                    <tr>
                                                                        <td style="width: 20%;">
                                                                            <input type="hidden" name="group_barang_kalibrasi_id[]"
                                                                                value="{{ $barang_kalibrasi->id }}" readonly>
                                                                            <input type="hidden" name="kategori[]"
                                                                                value="{{ $barang_kalibrasi->kategori }}" readonly>
                                                                            <input type="text" name="kategori_text[]"
                                                                                value="{{ $barang_kalibrasi->kategori_text }}"
                                                                                class="form-control" readonly>
                                                                        </td>
                                                                        <td style="width: 20%;">
                                                                            <input type="text" name="serial_number[]"
                                                                                value="{{ $barang_kalibrasi->serial_number }}"
                                                                                class="form-control readonly">
                                                                        </td>
                                                                        <td style="width: 20%;">
                                                                            <input type="text" name="tipe[]"
                                                                                value="{{ $barang_kalibrasi->tipe }}"
                                                                                class="form-control harga">
                                                                        </td>
                                                                        <td style="width: 20%;">
                                                                            <input type="text" name="brand[]"
                                                                                value="{{ $barang_kalibrasi->brand }}"
                                                                                class="form-control harga">
                                                                        </td>
                                                                        <td style="width: 10%;">
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm btn-hapus-item" data-id="{{ $barang_kalibrasi->id }}">Hapus</button>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </li>
                                                        @endforeach
                                                    @elseif ($service_kalibrasi->status == 1)
                                                        @foreach ($group_barang_service as $barang_service)
                                                            <li class="list-group-item">
                                                                <table class="table">
                                                                    <tr>
                                                                        <td style="width: 20%;">
                                                                            <input type="hidden" name="group_barang_service_id[]"
                                                                                value="{{ $barang_service->id }}" readonly>
                                                                            <input type="hidden" name="kategori[]"
                                                                                value="{{ $barang_service->kategori }}" readonly>
                                                                            <input type="text" name="kategori_text[]"
                                                                                value="{{ $barang_service->kategori_text }}"
                                                                                class="form-control" readonly>
                                                                        </td>
                                                                        <td style="width: 20%;">
                                                                            <input type="text" name="serial_number[]"
                                                                                value="{{ $barang_service->serial_number }}"
                                                                                class="form-control readonly">
                                                                        </td>
                                                                        <td style="width: 20%;">
                                                                            <input type="text" name="tipe[]"
                                                                                value="{{ $barang_service->tipe }}"
                                                                                class="form-control harga">
                                                                        </td>
                                                                        <td style="width: 20%;">
                                                                            <input type="text" name="brand[]"
                                                                                value="{{ $barang_service->brand }}"
                                                                                class="form-control harga">
                                                                        </td>
                                                                        <td style="width: 10%;">
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm btn-hapus-item" data-id="{{ $barang_service->id }}">Hapus</button>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </li>
                                                        @endforeach
                                                    @endif

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <label for="">Jadikan Pembayaran Sebagai Pph 23?</label>
                                                <div class="mt-3">
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input status_pph_23"
                                                            name="status_pph_23" id="status_pph_23_1" value="1" required
                                                            {{ $service_kalibrasi->pph_23 != 0 ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="status_pph_23_1">
                                                            Ya
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input status_pph_23"
                                                            name="status_pph_23" id="status_pph_23_0" value="0"
                                                            {{ $service_kalibrasi->pph_23 == 0 ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="status_pph_23_0">
                                                            Tidak
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-12" id="form-catatan">
                                            <div class="row">
                                                <div class="my-3 col-6">
                                                    <label for="catatan_input">
                                                        <h6>Catatan</h6>
                                                    </label>
                                                    <input type="text" name="catatan_input" id="catatan_input"
                                                        class="form-control" value="">
                                                </div>
                                                <div class="my-3 col-4">
                                                    <button type="button" class="btn btn-primary"
                                                        style="margin-top: 7%;" id="btn-tambah-catatan">Tambah
                                                        Catatan</button>
                                                </div>
                                            </div>
                                            <div class="col-12 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6 class="mb-3 card-title">Daftar Catatan</h6>
                                                        <ul class="list-group" id="list-catatan">
                                                            @foreach ($catatan_service_kalibrasi as $catatan)
                                                                <li class="list-group-item">
                                                                    <table class="table">
                                                                        <tr>
                                                                            <td>
                                                                                <input type="hidden" name="catatan_id[]"
                                                                                    id="catatan_id" class="form-control"
                                                                                    value="{{ $catatan->id }}">
                                                                                <input type="text" name="catatan[]"
                                                                                    id="catatan" class="form-control"
                                                                                    value="{{ $catatan->catatan }}">
                                                                            </td>
                                                                            <td>
                                                                                <button type="button"
                                                                                    class="btn btn-danger btn-sm btn-hapus-catatan">Hapus</button>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </li>
                                                            @endforeach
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
                @if($service_kalibrasi->status_pengerjaan == 1)
                <div class="my-3 col-lg-12 col-sm-12 grid-margin">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form Invoices</h5>
                                    <div class="row">
                                        @if($service_kalibrasi->nomor_invoices_id != null)
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label for="tgl_cetak_invoice" class="form-label">
                                                    <h6>Tanggal Cetak Invoice</h6>
                                                </label>
                                                <input type="date" name="tgl_cetak_invoice" id="tgl_cetak_invoice"
                                                    class="form-control" value="{{ $service_kalibrasi->tgl_cetak_invoice }}">
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label for="tgl_jatuh_tempo" class="form-label">
                                                    <h6>Tanggal Jatuh Tempo</h6>
                                                </label>
                                                <input type="date" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo"
                                                    class="form-control" value="{{ $service_kalibrasi->tgl_jatuh_tempo }}">
                                            </div>
                                        @elseif ($service_kalibrasi->nomor_invoices_id == null && $service_kalibrasi->status_pengerjaan == 1)
                                            <div class="my-3 col-12">
                                                <div class="form-group">
                                                    <label for="status_invoice" class="form-label">
                                                        <h6>Jadikan Pembayaran Sebagai Invoice?</h6>
                                                    </label>
                                                    <select name="status_invoice" id="status_invoice" class="form-control select2 status_invoice"
                                                        required>
                                                        <option value="" disabled selected>Pilih Status</option>
                                                        <option value="1">Ya</option>
                                                        <option value="0">Tidak</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label for="tgl_cetak_invoice" class="form-label">
                                                    <h6>Tanggal Cetak Invoice</h6>
                                                </label>
                                                <input type="date" name="tgl_cetak_invoice" id="tgl_cetak_invoice"
                                                    class="form-control" value="">
                                            </div>

                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label for="tgl_jatuh_tempo" class="form-label">
                                                    <h6>Tanggal Jatuh Tempo</h6>
                                                </label>
                                                <input type="date" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo"
                                                    class="form-control" value="">
                                            </div>
                                        @endif
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <div class="form-group">
                                                <label for="status_termin" class="form-label">
                                                    <h6>Jadikan Pembayaran Sebagai PPh 23?</h6>
                                                </label>
                                                <select name="status_pph_23" id="status_pph_23" class="form-control select2 status_pph_23"
                                                    required>
                                                    <option value="" disabled selected>Pilih Status</option>
                                                    <option value="1">Ya</option>
                                                    <option value="0">Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                <div class="my-3 col-lg-12 col-sm-12 grid-margin">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form Dokumen Pengiriman</h5>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <label for="nama_kurir" class="form-label">Nama Kurir</label>
                                            <input type="text" class="form-control" name="nama_kurir" id="nama_kurir"
                                                value="{{ $pengiriman_sk != null ? $pengiriman_sk->nama_kurir  : '' }}">
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <label for="nomor_resi" class="form-label">Nomor Resi</label>
                                            <input type="text" class="form-control" name="nomor_resi" id="nomor_resi"
                                                value="{{ $pengiriman_sk != null ? $pengiriman_sk->nomor_resi : '' }}">
                                        </div>
                                    </div>
                                    <div class="mt-4 row">
                                        <div class="col-lg-6 col-sm-12">
                                            <label for="nama_barang" class="form-label">Nama Barang</label>
                                            <input type="text" class="form-control" id="nama_barang" value="">
                                        </div>
                                        <div class="mt-4 col-lg-3 col-sm-12">
                                            <button type="button" class="btn btn-primary" id="btn-tambah-item-pengiriman">Tambah Barang</button>
                                        </div>

                                        <div class="mt-4 col-12 grid-margin stretch-card">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="mb-3 card-title">Daftar Barang Pengiriman</h6>
                                                    <ul class="list-group" id="list-item-pengiriman">
                                                        @if($item_pengiriman_sk != null)
                                                            @foreach($item_pengiriman_sk as $item)
                                                            <li class="list-group-item">
                                                                <table class="table">
                                                                    <tr>
                                                                        <td>
                                                                            <input type="hidden" name="item_pengiriman_sk_id[]"
                                                                                id="item_pengiriman_sk_id" class="form-control"
                                                                                value="{{ $item->id }}">
                                                                            <input type="text" name="nama_barang[]"
                                                                                id="nama_barang" class="form-control"
                                                                                value="{{$item->nama_barang}}">
                                                                        </td>
                                                                        <td>
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm btn-hapus-item-pengiriman">Hapus</button>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </li>
                                                            @endforeach
                                                        @endif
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
            <div class="text-right col-12">
                <input class="btn btn-primary" button style="float: right" type="submit" value="Update Data">
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sortablejs/Sortable.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // hide form customer ubah
            $('.form-customer-ubah').hide();

            $('#grade_customer').select2();

            $('#ubah_customer').select2({
                placeholder: 'Ubah Customer?'
            });

            $('#ubah_customer').change(function() {
                var ubah_customer = $(this).val();
                if (ubah_customer == 1) {
                    $('.form-customer-ubah').show();
                    $('.form-customer').hide();
                    // set all input at form-customer to disabled
                    $('.form-customer :input').prop('disabled', true);
                    $('.form-customer-ubah :input').prop('disabled', false);
                }
                else {
                    $('.form-customer-ubah').hide();
                    $('.form-customer').show();
                    $('.form-customer :input').prop('disabled', false);
                    $('.form-customer-ubah :input').prop('disabled', true);
                }
            });

            $('#customer_baru_lama').select2({
                placeholder: 'Pilih Status Customer',
            });

            $('#customer_baru_lama').change(function() {
                var status = $(this).val();
                if (status == 1) {
                    var html = `
                    <div class="row">
                        <div class="my-3 col-lg-6 col-sm-12">
                            <label for="nama_customer">
                                <h6>Nama Customer*</h6>
                            </label>
                            <input type="text" name="nama_customer" id="nama_customer"
                                class="form-control" value="" required>
                            <small class="text-danger">*Wajib diisi</small>
                        </div>
                        <div class="my-3 col-lg-6 col-sm-12">
                            <label for="tipe_identitas">
                                <h6>Tipe Identitas</h6>
                            </label>
                            <input type="text" name="tipe_identitas" id="tipe_identitas"
                                class="form-control" value="">
                        </div>
                        <div class="my-3 col-lg-6 col-sm-12">
                            <label for="no_identitas">
                                <h6>Nomor Identitas</h6>
                            </label>
                            <input type="text" name="no_identitas" id="no_identitas"
                                class="form-control" value="">
                        </div>
                        <div class="my-3 col-lg-6 col-sm-12">
                            <label for="tgl_lahir">
                                <h6>Tanggal Lahir</h6>
                            </label>
                            <input type="date" name="tgl_lahir" id="tgl_lahir"
                                class="form-control" value="">
                        </div>
                        <div class="my-3 col-lg-6 col-sm-12">
                            <label for="no_hp_customer">
                                <h6>Nomor HP Customer*</h6>
                            </label>
                            <input type="tel" name="no_hp_customer" id="no_hp_customer"
                                class="form-control" value="" required>
                            <small class="text-danger">*Wajib diisi</small>
                        </div>
                        <div class="my-3 col-lg-6 col-sm-12">
                            <label for="alamat_customer">
                                <h6>Alamat Customer*</h6>
                            </label>
                            <textarea class="form-control" name="alamat_customer" id="alamat_customer"> </textarea>
                            <small class="text-danger">*Wajib diisi</small>
                        </div>
                        <div class="my-3 col-lg-6 col-sm-12">
                            <label for="email_customer">
                                <h6>Email Customer</h6>
                            </label>
                            <input type="email" name="email_customer" id="email_customer"
                                class="form-control" value="">
                        </div>
                        <div class="my-3 col-lg-6 col-sm-12">
                            <label for="nama_perusahaan">
                                <h6>Nama Perusahaan</h6>
                            </label>
                            <input type="text" name="nama_perusahaan" id="nama_perusahaan"
                                class="form-control" value="">
                        </div>
                        <div class="my-3 col-lg-6 col-sm-12">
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
                    $('.form-customer-baru-lama').html(html);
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
                    $('.form-customer-baru-lama').html(html);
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

            // $("#status").select2({
            //     data: [{
            //         id: 1,
            //         text: 'Service'
            //     }, {
            //         id: 2,
            //         text: 'Kalibrasi'
            //     }]
            // })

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
                var kategori_id = $('#category').val();
                if (kategori_id == null || kategori_id == '') {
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
                            <tr>`;

                if ($('#status').val() == 1)
                {
                    html += `
                                <td style="width: 20%;">
                                    <input type="hidden" name="group_barang_service_id[]" value="" readonly>
                                    <input type="hidden" name="kategori[]" value="${kategori_id}" readonly>
                                    <input type="text" name="kategori_text[]" value="${kategori_text}" class="form-control" readonly>
                                </td>`
                }
                else if ($('#status').val() == 2)
                {
                    html += `
                                <td style="width: 20%;">
                                    <input type="hidden" name="group_barang_kalibrasi_id[]" value="" readonly>
                                    <input type="hidden" name="kategori[]" value="${kategori_id}" class="form-control" readonly>
                                    <input type="text" name="kategori_text[]" value="${kategori_text}" class="form-control" readonly>
                                </td>`
                }

                html += `
                                <td style="width: 20%;">
                                    <input type="text" name="serial_number[]" value="${serial_number}" class="form-control readonly">
                                </td>
                                <td style="width: 20%;">
                                    <input type="text" name="tipe[]" value="${tipe}" class="form-control harga">
                                </td>
                                <td style="width: 20%;">
                                    <input type="text" name="brand[]" value="${brand}" class="form-control harga">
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
                if ($('#status').val() == 1)
                {
                    var id = $(this).closest('.list-group-item').find('input[name="group_barang_service_id[]"]').val();
                }
                else if ($('#status').val() == 2)
                {
                    var id = $(this).closest('.list-group-item').find('input[name="group_barang_kalibrasi_id[]"]').val();
                }
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Anda akan menghapus Barang ini",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (id != '') {
                            if ($('#status').val() == 1) {
                                $.ajax({
                                    url: "{{url('/layanan/service-kalibrasi')}}" + '/' + id + '/destroy-item-service',
                                    type: "DELETE",
                                    beforeSend: function() {
                                        Swal.fire({
                                            title: 'Mohon Tunggu',
                                            html: 'Sedang menghapus data',
                                            didOpen: () => {
                                                Swal.showLoading()
                                            },
                                            // Disable outside click
                                            allowOutsideClick: false,
                                        })
                                    },
                                    success: function(response) {
                                        if (response.status == 'success')
                                        {
                                            Swal.fire({
                                                title: "Sukses",
                                                text: response.message,
                                                icon: "success",
                                                button: "OK",
                                            });
                                        }
                                        else if (response.status == 'error')
                                        {
                                            Swal.fire({
                                                title: "Error",
                                                text: response.message,
                                                icon: "error",
                                                button: "OK",
                                            });
                                        }
                                        else
                                        {
                                            Swal.fire({
                                                title: "Error",
                                                text: "Data gagal dihapus! Harap hubungi tim kami",
                                                icon: "error",
                                                button: "OK",
                                            });
                                        }
                                    },
                                });
                            }
                            else if ($('#status').val() == 2) {
                                $.ajax({
                                    url: "{{url('/layanan/service-kalibrasi')}}" + '/' + id + '/destroy-item-kalibrasi',
                                    type: "DELETE",
                                    beforeSend: function() {
                                        Swal.fire({
                                            title: 'Mohon Tunggu',
                                            html: 'Sedang menghapus data',
                                            didOpen: () => {
                                                Swal.showLoading()
                                            },
                                            // Disable outside click
                                            allowOutsideClick: false,
                                        })
                                    },
                                    success: function(response) {
                                        if (response.status == 'success')
                                        {
                                            Swal.fire({
                                                title: "Sukses",
                                                text: response.message,
                                                icon: "success",
                                                button: "OK",
                                            });
                                        }
                                        else if (response.status == 'error')
                                        {
                                            Swal.fire({
                                                title: "Error",
                                                text: response.message,
                                                icon: "error",
                                                button: "OK",
                                            });
                                        }
                                        else
                                        {
                                            Swal.fire({
                                                title: "Error",
                                                text: "Data gagal dihapus! Harap hubungi tim kami",
                                                icon: "error",
                                                button: "OK",
                                            });
                                        }
                                    },
                                });
                            }
                        }
                        $(this).closest('.list-group-item').remove();
                    }
                });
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
                                <input type="hidden" class="form-control" name="catatan_id[]" value="">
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
                var id = $(this).closest('.list-group-item').find('input[name="catatan_id[]"]').val();
                // console.log(id);
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Anda akan menghapus catatan ini",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $(this).closest('.list-group-item').remove();
                        if (id != '') {
                            $.ajax({
                                url: "{{ url('/layanan/service-kalibrasi') }}" + '/' + id +
                                    '/destroy-catatan',
                                type: "DELETE",
                                beforeSend: function() {
                                    Swal.fire({
                                        title: 'Mohon Tunggu',
                                        html: 'Sedang menghapus data',
                                        didOpen: () => {
                                            Swal.showLoading()
                                        },
                                        // Disable outside click
                                        allowOutsideClick: false,
                                    })
                                },
                                success: function(response) {
                                    if (response.status == 'success') {
                                        Swal.fire({
                                            title: "Sukses",
                                            text: response.message,
                                            icon: "success",
                                            button: "OK",
                                        });
                                    } else if (response.status == 'error') {
                                        Swal.fire({
                                            title: "Error",
                                            text: response.message,
                                            icon: "error",
                                            button: "OK",
                                        });
                                    }
                                },
                            });
                        }
                    }
                });
            });

            $('#btn-tambah-item-pengiriman').click(function() {
                var nama_kurir = $('#nama_kurir').val();
                if (nama_kurir == null || nama_kurir == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Harap isi nama kurir terlebih dahulu!",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var nomor_resi = $('#nomor_resi').val();
                if (nomor_resi == null || nomor_resi == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Harap isi nomor resi terlebih dahulu!",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var nama_barang = $('#nama_barang').val();
                if (nama_barang == null || nama_barang == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Nama Barang tidak boleh kosong",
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
                                    <input type="hidden" name="item_pengiriman_sk_id[]"
                                        id="item_pengiriman_sk_id" class="form-control"
                                        value="">
                                    <input type="text" name="nama_barang[]"
                                        id="nama_barang" class="form-control"
                                        value="${nama_barang}">
                                </td>
                                <td>
                                    <button type="button"
                                        class="btn btn-danger btn-sm btn-hapus-item-pengiriman">Hapus</button>
                                </td>
                            </tr>
                        </table>
                    </li>
                `;

                $('#list-item-pengiriman').append(html);
                $('#nama_barang').val('');

            });

            $(document).on('click', '.btn-hapus-item-pengiriman', function() {
                $(this).closest('.list-group-item').remove();
            })

            // Update Data
            $('#form-update').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                formData.append('_method', 'PUT');
                // var order = listItemSortable.toArray();
                // console.log(order);
                $('#btn-submit').prop('disabled', true);
                $.ajax({
                    url: $(this).attr('action'),
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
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
