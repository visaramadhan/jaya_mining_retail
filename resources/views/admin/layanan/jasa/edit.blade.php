@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/image-uploader/image-uploader.css') }}">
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
                <li class="breadcrumb-item active">
                    <a href="{{ route('jasa.index', $status_pkp) }}">Daftar Transaksi Jasa</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="flex-wrap d-flex justify-content-between align-items-center grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('jasa.update', $jasa->id) }}" id="form-update" method="POST">
            @method('PUT')
            @csrf
            <input type="hidden" name="status_pkp" id="status_pkp" value=" {{ $status_pkp === 'perusahaan' ? 1 : 0 }} ">
            <div class="row">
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
                                                    value="{{ $jasa->nama_customer }}" required>
                                                <small class="text-danger">*Wajib diisi</small>
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="tgl_lahir">
                                                    <h6>Tanggal Lahir*</h6>
                                                </label>
                                                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control"
                                                    value="{{ $jasa->tgl_lahir }}">
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="no_hp_customer">
                                                    <h6>Nomor HP Customer*</h6>
                                                </label>
                                                <input type="tel" name="no_hp_customer" id="no_hp_customer" class="form-control"
                                                    value="{{ $jasa->no_hp_customer }}" required>
                                                <small class="text-danger">*Wajib diisi</small>
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="alamat_customer">
                                                    <h6>Alamat Customer*</h6>
                                                </label>
                                                <textarea class="form-control" name="alamat_customer" id="alamat_customer">{{ $jasa->alamat_customer }} </textarea>
                                                <small class="text-danger">*Wajib diisi</small>
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="email_customer">
                                                    <h6>Email Customer</h6>
                                                </label>
                                                <input type="email" name="email_customer" id="email_customer" class="form-control"
                                                    value="{{ $jasa->email_customer }}">
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label class="form-label" for="nama_perusahaan">
                                                    <h6>Nama Perusahaan</h6>
                                                </label>
                                                <input type="text" name="nama_perusahaan" id="nama_perusahaan"
                                                    class="form-control" value="{{ $jasa->nama_perusahaan }}">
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
                                                        <option value="{{$grade['id']}}" {{$jasa->grade_customer == $grade['id'] ? 'selected' : ''}}> {{$grade['nama']}} </option>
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
                                    <h5 class="mb-3">Form Detail Jasa</h5>
                                    <div class="row">
                                        @if (auth()->user()->is_super_admin == 1)
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <label for="sales" class="form-label">
                                                    <h6>Pilih Sales</h6>
                                                </label>
                                                <select class="form-select select-2" name="sales" id="sales">
                                                    @isset($jasa->sales)
                                                        <option value="{{ $jasa->sales }}">{{ $jasa->nama_sales }}</option>
                                                    @endisset
                                                </select>
                                            </div>
                                        @endif
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="tgl_cetak_invoice" class="form-label">
                                                <h6>Tanggal Cetak Invoice</h6>
                                            </label>
                                            <input type="date" name="tgl_cetak_invoice" id="tgl_cetak_invoice"
                                                class="form-control" value="{{ $jasa->tgl_cetak_invoice }}">
                                        </div>

                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="tgl_jatuh_tempo" class="form-label">
                                                <h6>Tanggal Jatuh Tempo</h6>
                                            </label>
                                            <input type="date" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo"
                                                class="form-control" value="{{ $jasa->tgl_jatuh_tempo }}">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="perihal" class="form-label">
                                                <h6>Perihal Jasa</h6>
                                            </label>
                                            <input type="text" name="perihal" id="perihal" class="form-control"
                                                value="{{ $jasa->perihal }}" required>
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="nomor_kontrak" class="form-label">
                                                <h6>Nomor Kontrak</h6>
                                            </label>
                                            <input type="text" name="nomor_kontrak" id="nomor_kontrak" class="form-control"
                                                value="{{ $jasa->nomor_kontrak }}" required>
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="diskon" class="form-label">
                                                <h6>Diskon / Potongan Harga</h6>
                                            </label>
                                            <input type="text" name="diskon" id="diskon" class="form-control"
                                                value="{{ $jasa->diskon }}">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="mekanisme_payment" class="form-label">
                                                <h6>Mekanisme Payment</h6>
                                            </label>
                                            <select class="form-select" name="mekanisme_payment" id="mekanisme_payment">
                                                <option selected disabled>Pilih Mekanisme Payment</option>
                                                <option value="top" {{$jasa->mekanisme_payment == 'top' ? 'selected' : ''}}>TOP</option>
                                                <option value="cbd" {{$jasa->mekanisme_payment == 'cbd' ? 'selected' : ''}}>CBD</option>
                                                <option value="cod" {{$jasa->mekanisme_payment == 'cod' ? 'selected' : ''}}>COD</option>
                                            </select>
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="pihak_pengirim" class="form-label">
                                                <h6>Pihak Pengirim</h6>
                                            </label>
                                            <input type="text" name="pihak_pengirim" id="pihak_pengirim"
                                                class="form-control" value="{{$jasa->pihak_pengirim}}">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="mekanisme_pengirim" class="form-label">
                                                <h6>Mekanisme Pengiriman</h6>
                                            </label>
                                            <input type="text" name="mekanisme_pengirim" id="mekanisme_pengirim"
                                                class="form-control" value="{{$jasa->mekanisme_pengirim}}">
                                        </div>
                                        <div class="row">
                                            <div class="my-3 col-lg-2 col-sm-6">
                                                <label for="kategori_desc_select" class="form-label">
                                                    <h6>Kategori Deskripsi</h6>
                                                </label>
                                                <select class="form-select" name="kategori_desc_select" id="kategori_desc_select">
                                                    <option value="" selected disabled>Pilih Kategori Deskripsi</option>
                                                </select>
                                            </div>
                                            <div class="my-3 col-lg-2 col-sm-6">
                                                <label for="deskripsi_input" class="form-label">
                                                    <h6>Deskripsi</h6>
                                                </label>
                                                <input type="text" name="deskripsi_input" id="deskripsi_input"
                                                    class="form-control" value="">
                                                </select>
                                            </div>

                                            <div class="my-3 col-lg-1 col-sm-6">
                                                <label for="jumlah_input" class="form-label">
                                                    <h6>Jumlah</h6>
                                                </label>
                                                <input type="number" name="jumlah_input" class="form-control"
                                                    id="jumlah_input" value="">
                                                </select>
                                            </div>

                                            <div class="my-3 col-lg-1 col-sm-6">
                                                <label for="jumlah_satuan_input" class="form-label">
                                                    <h6>Jumlah Satuan</h6>
                                                </label>

                                                <input type="text" name="jumlah_satuan_input" id="jumlah_satuan_input"
                                                    class="form-control" value="">
                                                </select>
                                            </div>

                                            <div class="my-3 col-lg-1 col-sm-6">
                                                <label for="waktu_input" class="form-label">
                                                    <h6>Waktu</h6>
                                                </label>
                                                <input type="number" name="waktu_input" class="form-control" id="waktu_input"
                                                    value="">
                                                </select>
                                            </div>

                                            <div class="my-3 col-lg-1 col-sm-6">
                                                <label for="waktu_satuan_input" class="form-label">
                                                    <h6>Waktu Satuan</h6>
                                                </label>

                                                <input type="text" name="waktu_satuan_input" id="waktu_satuan_input" class="form-control"
                                                    value="">
                                                </select>
                                            </div>

                                            <div class="my-3 col-lg-4 col-sm-6">
                                                <label for="harga_satuan_input">
                                                    <h6>Harga Satuan</h6>
                                                </label>

                                                <input type="text" name="harga_satuan_input" id="harga_satuan_input"
                                                    class="form-control autonumeric" value="">
                                                </select>
                                            </div>
                                            <div class="mb-3 col-4">
                                                <button type="button" class="btn btn-primary btn-tambah-deskripsi">Tambah Deskripsi</button>
                                            </div>
                                            <div class="col-12 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6 class="mb-3 card-title">Daftar Deskripsi</h6>
                                                        <table class="table">
                                                            <thead>
                                                                <tr id="table-head-item">
                                                                    <th class="text-start">Kategori Deskripsi</th>
                                                                    <th class="text-start">Deskripsi</th>
                                                                    <th class="text-start">Jumlah</th>
                                                                    <th class="text-center">Jumlah Satuan</th>
                                                                    <th class="text-start">Waktu</th>
                                                                    <th class="text-center">Waktu Satuan</th>
                                                                    <th class="text-center">Harga Satuan</th>
                                                                    <th class="text-center">Aksi</th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                        <ul class="list-group" id="list-item">
                                                            @foreach($group_desc_jasa as $desc)
                                                            <li class="list-group-item">
                                                                <table class="table">
                                                                    <tr>
                                                                        <td>
                                                                            <input type="hidden" name="group_desc_jasa_id[]" value="{{ $desc->id }}" readonly>
                                                                            <input type="hidden" name="kategori_desc_jasa_id[]" value="{{ $desc->kategori_desc_jasa_id }}" readonly>
                                                                            <input type="text" name="kategori_desc_jasa_text[]" value=" {{ $desc->kategori }} " class="form-control" readonly>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" name="deskripsi[]" value="{{ $desc->deskripsi }}" class="form-control">
                                                                        </td>
                                                                        <td>
                                                                            <input type="number" name="jumlah[]" value="{{ $desc->jumlah }}" class="form-control">
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" name="jumlah_satuan[]" value="{{ $desc->jumlah_satuan }}" class="form-control">
                                                                        </td>
                                                                        <td>
                                                                            <input type="number" name="waktu[]" value="{{ $desc->waktu }}" class="form-control">
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" name="waktu_satuan[]" value="{{ $desc->waktu_satuan }}" class="form-control">
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" name="harga_satuan[]" value="{{ $desc->harga_satuan }}" class="form-control harga">
                                                                        </td>
                                                                        <td class="gap-2 d-flex justify-content-center">
                                                                            <button type="button" class="btn btn-danger btn-hapus-item">
                                                                                <i class="link-icon" height="15" width="15" data-feather="trash-2" data-id="{{$desc->id}}"></i>
                                                                            </button>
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
                                    <div class="row">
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
                                                        style="margin-top: 4%;" id="btn-tambah-catatan">Tambah Catatan</button>
                                                </div>
                                            </div>
                                            <div class="col-12 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6 class="mb-3 card-title">Daftar Catatan</h6>
                                                        <ul class="list-group" id="list-catatan">
                                                            @foreach ($catatan_jasa as $catatan)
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
                <div class="my-3 col-lg-12 col-sm-12 grid-margin">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form Invoices</h5>
                                    <div class="row">
                                        @if ($jasa->status_termin == 0)
                                            @if($jasa->nomor_invoices_id != null)
                                                <div class="my-3 col-lg-6 col-sm-12">
                                                    <label for="tgl_cetak_invoice" class="form-label">
                                                        <h6>Tanggal Cetak Invoice</h6>
                                                    </label>
                                                    <input type="date" name="tgl_cetak_invoice" id="tgl_cetak_invoice"
                                                        class="form-control" value="{{ $jasa->tgl_cetak_invoice }}">
                                                </div>

                                                <div class="my-3 col-lg-6 col-sm-12">
                                                    <label for="tgl_jatuh_tempo" class="form-label">
                                                        <h6>Tanggal Jatuh Tempo</h6>
                                                    </label>
                                                    <input type="date" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo"
                                                        class="form-control" value="{{ $jasa->tgl_jatuh_tempo }}">
                                                </div>
                                            @else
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
                                                        <h6>Jadikan Pembayaran Sebagai Termin?</h6>
                                                    </label>
                                                    <select name="status_termin" id="status_termin" class="form-control select2 status_termin"
                                                        required>
                                                        <option value="" disabled selected>Pilih Status</option>
                                                        <option value="1">Ya</option>
                                                        <option value="0">Tidak</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="my-3 col-lg-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="status_termin" class="form-label">
                                                        <h6>Jadikan Pembayaran Sebagai PPh 23?</h6>
                                                    </label>
                                                    <select name="status_pph_23" id="status_pph_23" class="form-control select2 status_pph_23"
                                                        required>
                                                        <option value="" disabled selected>Pilih Status</option>
                                                        <option value="1" {{$jasa->pph_23 > 0 ? 'selected' : ''}} >Ya</option>
                                                        <option value="0" {{$jasa->pph_23 == 0 ? 'selected' : ''}}>Tidak</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mt-4 col-12 form-termin">
                                                <div class="row">
                                                    <div class="col-1">
                                                        <label for="nomor_termin_input" class="form-label">Termin ke-</label>
                                                        <input type="number" name="nomor_termin_input"
                                                            id="nomor_termin_input" class="form-control"
                                                            value="">
                                                    </div>
                                                    <div class="col-1">
                                                        <label for="persentase_input" class="form-label">Persentase</label>
                                                        <input type="number" name="persentase_input"
                                                            id="persentase_input" class="form-control"
                                                            value="">
                                                    </div>
                                                    <div class="col-2">
                                                        <label for="tgl_cetak_invoice_input" class="form-label">Tanggal Cetak
                                                            Invoice</label>
                                                        <input type="date" name="tgl_cetak_invoice_input"
                                                            id="tgl_cetak_invoice_input" class="form-control"
                                                            value="">
                                                    </div>
                                                    <div class="col-2">
                                                        <label for="tgl_jatuh_tempo_input" class="form-label">Tanggal Jatuh
                                                            Tempo</label>
                                                        <input type="date" name="tgl_jatuh_tempo_input"
                                                            id="tgl_jatuh_tempo_input" class="form-control"
                                                            value="">
                                                    </div>
                                                    <div class="col-2">
                                                        <button type="button" class="btn btn-primary"
                                                            style="margin-top: 10%;" id="btn-tambah-termin">Tambah
                                                            Termin</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="my-3 col-12 form-termin">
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
                                        @else
                                            <div class="col-12">
                                                <div class="row">
                                                    <div class="my-3 col-lg-6 col-sm-12">
                                                        <div class="form-group">
                                                            <label for="status_termin" class="form-label">
                                                                <h6>Jadikan Pembayaran Sebagai PPh 23?</h6>
                                                            </label>
                                                            <select name="status_pph_23" id="status_pph_23" class="form-control select2 status_pph_23"
                                                                required>
                                                                <option value="" disabled selected>Pilih Status</option>
                                                                <option value="1" {{$jasa->pph_23 > 0 ? 'selected' : ''}} >Ya</option>
                                                                <option value="0" {{$jasa->pph_23 == 0 ? 'selected' : ''}}>Tidak</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="my-3 col-12 form-termin">
                                                        <div class="my-3 col-12 form-termin">
                                                            <div class="row">
                                                                <div class="col-1">
                                                                    <label for="nomor_termin_input" class="form-label">Termin ke-</label>
                                                                    <input type="number" name="nomor_termin_input"
                                                                        id="nomor_termin_input" class="form-control"
                                                                        value="">
                                                                </div>
                                                                <div class="col-1">
                                                                    <label for="persentase_input" class="form-label">Persentase</label>
                                                                    <input type="number" name="persentase_input"
                                                                        id="persentase_input" class="form-control"
                                                                        value="">
                                                                </div>
                                                                <div class="col-2">
                                                                    <label for="tgl_cetak_invoice_input" class="form-label">Tanggal Cetak
                                                                        Invoice</label>
                                                                    <input type="date" name="tgl_cetak_invoice_input"
                                                                        id="tgl_cetak_invoice_input" class="form-control"
                                                                        value="">
                                                                </div>
                                                                <div class="col-2">
                                                                    <label for="tgl_jatuh_tempo_input" class="form-label">Tanggal Jatuh
                                                                        Tempo</label>
                                                                    <input type="date" name="tgl_jatuh_tempo_input"
                                                                        id="tgl_jatuh_tempo_input" class="form-control"
                                                                        value="">
                                                                </div>
                                                                <div class="col-2">
                                                                    <button type="button" class="btn btn-primary"
                                                                        style="margin-top: 10%;" id="btn-tambah-termin">Tambah
                                                                        Termin</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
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
                                                                        @foreach ($group_termin_jasa as $termin)
                                                                            <tr class="list-termin">
                                                                                <td>
                                                                                    <input type="hidden" name="termin_id[]"
                                                                                        value="{{ $termin->id }}">
                                                                                    <input type="number" name="nomor[]"
                                                                                        class="form-control"
                                                                                        value="{{ $termin->nomor }}" readonly>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="number" name="persentase[]"
                                                                                        class="form-control"
                                                                                        value="{{ $termin->persentase }}"
                                                                                        readonly>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="date" name="tgl_cetak_invoice[]"
                                                                                        class="form-control"
                                                                                        value="{{ $termin->tgl_cetak_invoice }}">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="date" name="tgl_jatuh_tempo[]"
                                                                                        class="form-control"
                                                                                        value="{{ $termin->tgl_jatuh_tempo }}">
                                                                                </td>
                                                                                <td>
                                                                                    @if($termin->status_aktif == 0)
                                                                                        <select name="status_aktif[]"
                                                                                            class="form-control">
                                                                                            <option value="0" selected>
                                                                                                Tidak Aktif
                                                                                            </option>
                                                                                            <option value="1">
                                                                                                Aktif (Proforma)
                                                                                            </option>
                                                                                            <option value="2">
                                                                                                Aktif (Invoice)
                                                                                            </option>
                                                                                        </select>
                                                                                    @elseif($termin->status_aktif == 1)
                                                                                        <select name="status_aktif[]"
                                                                                            class="form-control">
                                                                                            <option value="0">
                                                                                                Tidak Aktif
                                                                                            </option>
                                                                                            <option value="1" selected>
                                                                                                Aktif (Proforma)
                                                                                            </option>
                                                                                            <option value="2">
                                                                                                Aktif (Invoice)
                                                                                            </option>
                                                                                        </select>
                                                                                    @elseif($termin->status_aktif == 2)
                                                                                        <select name="status_aktif[]"
                                                                                            class="form-control">
                                                                                            <option value="0" disabled>
                                                                                                Tidak Aktif
                                                                                            </option>
                                                                                            <option value="1" disabled>
                                                                                                Aktif (Proforma)
                                                                                            </option>
                                                                                            <option value="2" selected>
                                                                                                Aktif (Invoice)
                                                                                            </option>
                                                                                        </select>
                                                                                    @endif
                                                                                </td>
                                                                                <td>
                                                                                    <button type="button"
                                                                                        class="btn btn-danger btn-sm btn-hapus-termin">Hapus</button>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                                                value="{{ $pengiriman_jasa != null ? $pengiriman_jasa->nama_kurir : '' }}">
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <label for="nomor_resi" class="form-label">Nomor Resi</label>
                                            <input type="text" class="form-control" name="nomor_resi" id="nomor_resi"
                                                value="{{ $pengiriman_jasa != null ? $pengiriman_jasa->nomor_resi : '' }}">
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
                                                        @if($item_pengiriman_jasa != null)
                                                            @foreach($item_pengiriman_jasa as $item)
                                                            <li class="list-group-item">
                                                                <table class="table">
                                                                    <tr>
                                                                        <td>
                                                                            <input type="hidden" name="item_pengiriman_jasa_id[]"
                                                                                id="item_pengiriman_jasa_id" class="form-control"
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
                <div class="text-right col-12">
                    <input class="btn btn-primary" button style="float: right" type="submit" value="Update Data">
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

            // Init autonumeric buat harga
            AutoNumeric.multiple('.harga', {
                decimalCharacter: ',',
                digitGroupSeparator: '.',
                decimalPlaces: 0,
                minimumValue: 0,
            });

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

            $('#kategori_desc_select').select2({
                'placeholder' : 'Pilih Kategori Deskripsi',
                ajax: {
                    url: "{{route('select2.data_kategori_desc_jasa')}}",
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

            // Init Sortable
            var listItem = $('#list-item')[0];
            var listItemSortable = new Sortable(listItem, {
                animation: 150,
                ghostClass: 'bg-light',
            });

            // let jumlah_item = 0;
            $('.btn-tambah-deskripsi').click(function() {
                // Untuk Produk
                var kategori_desc_jasa_text = $('#kategori_desc_select option:selected').text();
                var kategori_desc_jasa_id = $('#kategori_desc_select').val();

                if (kategori_desc_jasa_id == null || kategori_desc_jasa_id == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Kategori Deskripsi tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var deskripsi = $('#deskripsi_input').val();
                if (deskripsi == null || deskripsi == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Deskripsi tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var jumlah = $('#jumlah_input').val();
                if (jumlah == null || jumlah == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Jumlah tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var jumlah_satuan = $('#jumlah_satuan_input').val();
                if (jumlah_satuan == null || jumlah_satuan == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Jumlah Satuan tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var waktu = $('#waktu_input').val();
                if (waktu == null || waktu == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Waktu tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var waktu_satuan = $('#waktu_satuan_input').val();
                if (waktu_satuan == null || waktu_satuan == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Waktu Satuan tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                // var harga_satuan = $('#harga_satuan_input').val();
                var harga_satuan = AutoNumeric.getAutoNumericElement('#harga_satuan_input').getNumber();
                if (harga_satuan != 0 && (harga_satuan == null || harga_satuan == '')) {
                    Swal.fire({
                        title: "Gagal",
                        text: "Harga Satuan tidak boleh kosong",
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
                                    <input type="hidden" name="group_desc_jasa_id[]" value="" readonly>
                                    <input type="hidden" name="kategori_desc_jasa_id[]" value="${kategori_desc_jasa_id}" readonly>
                                    <input type="text" name="kategori_desc_jasa_text[]" value="${kategori_desc_jasa_text}" class="form-control" readonly>
                                </td>
                                <td>
                                    <input type="text" name="deskripsi[]" value="${deskripsi}" class="form-control">
                                </td>
                                <td>
                                    <input type="number" name="jumlah[]" value="${jumlah}" class="form-control">
                                </td>
                                <td>
                                    <input type="text" name="jumlah_satuan[]" value="${jumlah_satuan}" class="form-control">
                                </td>
                                <td>
                                    <input type="number" name="waktu[]" value="${waktu}" class="form-control">
                                </td>
                                <td>
                                    <input type="text" name="waktu_satuan[]" value="${waktu_satuan}" class="form-control">
                                </td>
                                <td>
                                    <input type="text" name="harga_satuan[]" value="${harga_satuan}" class="form-control harga">
                                </td>
                                <td class="gap-2 d-flex justify-content-center">
                                    <button type="button" class="btn btn-danger btn-hapus-item">
                                        <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </li>
                `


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
                // jumlah_item++;
            });

            // Untuk Termin
            @if ($jasa->status_termin == 0)
                // console.log('termin 0');
                $('.form-termin').hide();
            @endif

            $('.status_termin').change(function() {
                var status = $(this).val();
                if (status == 1) {
                    $('.form-termin').show();
                } else {
                    $('.form-termin').hide();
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
                            <input type="hidden" name="termin_id[]" class="form-control-plaintext" value="">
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
                        </td>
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
                var id = $(this).closest('.list-termin').find('input[name="termin_id[]"]').val();
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Anda akan menghapus Termin ini",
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
                                url: "{{ url('/layanan/jasa') }}" + '/' + id +
                                    '/destroy-termin',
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
                                url: "{{ url('/layanan/jasa') }}" + '/' + id +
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
                                    <input type="hidden" name="item_pengiriman_jasa_id[]"
                                        id="item_pengiriman_jasa_id" class="form-control"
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

            // Tambah Data
            $('#form-update').submit(function(e) {
                e.preventDefault();
                $('#btn-submit').prop('disabled', true);
                $.ajax({
                    url: $(this).attr('action'),
                    method: "POST",
                    data: $(this).serialize(),
                    timeout: 60000,
                    beforeSend: function() {
                        Swal.fire({
                            title: "Mohon Tunggu",
                            text: "Sedang mengirim data",
                            icon: "info",
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            timer: 60000,
                        });
                    },
                    success: function(res) {
                        if (res.status == 'success') {
                            Swal.fire({
                                title: "Sukses",
                                text: "Data berhasil ditambah",
                                icon: "success",
                            }).then((value) => {
                                window.location.href = res.redirect;
                            });
                        }
                        if (res.status == 'error') {
                            Swal.fire({
                                title: "Gagal",
                                text: res.message,
                                icon: "error",
                                // button: "OK",
                            })
                        }
                        $('#btn-submit').prop('disabled', false);
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        Swal.fire({
                            title: "Failed!",
                            text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                            icon: "error",
                            // button: "OK",
                        });
                        $('#btn-submit').prop('disabled', false);
                    }
                });
            })
        });
    </script>
@endsection
