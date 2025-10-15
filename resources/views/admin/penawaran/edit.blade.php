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
                <li class="breadcrumb-item active">
                    <a href="{{ route('penawaran.index', $status_pkp) }}">Daftar Transaksi Penawaran</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page"> {{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('penawaran.update', $penawaran->id) }}" id="form-update" method="POST">
            @csrf
            @method('PUT')
            {{-- Deklarasi Status PKP --}}
            <input type="hidden" name="status_pkp" id="status_pkp" value=" {{ $status_pkp === 'perusahaan' ? 1 : 0 }} ">
            <div class = "row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Customer</h5>
                            <div class="col-12" id="form-customer">
                                <div class="row">
                                    <div class="col-12 my-3">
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
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <label class="form-label" for="nama_customer">
                                                    <h6>Nama Customer*</h6>
                                                </label>
                                                <input type="text" name="nama_customer" id="nama_customer" class="form-control"
                                                    value="{{ $customer->nama_customer }}" required>
                                                <small class="text-danger">*Wajib diisi</small>
                                            </div>
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <label class="form-label" for="tgl_lahir">
                                                    <h6>Tanggal Lahir*</h6>
                                                </label>
                                                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control"
                                                    value="{{ $customer->tgl_lahir }}">
                                            </div>
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <label class="form-label" for="no_hp_customer">
                                                    <h6>Nomor HP Customer*</h6>
                                                </label>
                                                <input type="tel" name="no_hp_customer" id="no_hp_customer" class="form-control"
                                                    value="{{ $customer->no_hp_customer }}" required>
                                                <small class="text-danger">*Wajib diisi</small>
                                            </div>
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <label class="form-label" for="alamat_customer">
                                                    <h6>Alamat Customer*</h6>
                                                </label>
                                                <textarea class="form-control" name="alamat_customer" id="alamat_customer">{{ $customer->alamat_customer }} </textarea>
                                                <small class="text-danger">*Wajib diisi</small>
                                            </div>
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <label class="form-label" for="email_customer">
                                                    <h6>Email Customer</h6>
                                                </label>
                                                <input type="email" name="email_customer" id="email_customer" class="form-control"
                                                    value="{{ $customer->email_customer }}">
                                            </div>
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <label class="form-label" for="nama_perusahaan">
                                                    <h6>Nama Perusahaan</h6>
                                                </label>
                                                <input type="text" name="nama_perusahaan" id="nama_perusahaan"
                                                    class="form-control" value="{{ $customer->nama_perusahaan }}">
                                            </div>
                                            <div class="col-lg-6 col-sm-12 my-3">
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
                                                        <option value="{{$grade['id']}}" {{$customer->grade_customer == $grade['id'] ? 'selected' : ''}}> {{$grade['nama']}} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-customer-ubah">
                                        <div class="row">
                                            <div class="col-12 my-3">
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
                <div class="col-lg-12 col-sm-12 grid-margin">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form Detail Penawaran</h5>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <div class="form-group">
                                                <label for="tipe_penawaran" class="form-label">
                                                    <h6>Tipe Penawaran</h6>
                                                </label>
                                                <select name="tipe_penawaran" id="tipe_penawaran" data-width="100%" class="form-select select-2" disabled>
                                                    <option value="1" {{$penawaran->tipe_penawaran == 1 ? 'selected' : ''}}>Sewa</option>
                                                    <option value="2" {{$penawaran->tipe_penawaran == 2 ? 'selected' : ''}}>Jual</option>
                                                    <option value="3" {{$penawaran->tipe_penawaran == 3 ? 'selected' : ''}}>Jasa</option>
                                                    <option value="4" {{$penawaran->tipe_penawaran == 4 ? 'selected' : ''}}>Service</option>
                                                    <option value="5" {{$penawaran->tipe_penawaran == 5 ? 'selected' : ''}}>Kalibrasi</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <div class="form-group">
                                                <label for="tgl_penawaran" class="form-label">
                                                    <h6>Tanggal Penawaran</h6>
                                                </label>
                                                <input type="date" name="tgl_penawaran" id="tgl_penawaran" class="form-control" value="{{$penawaran->tgl_penawaran}}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <div class="form-group">
                                                <label for="perihal" class="form-label">
                                                    <h6>Perihal Penawaran</h6>
                                                </label>
                                                <input type="text" name="perihal" id="perihal" class="form-control" value="{{$penawaran->perihal}}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="mekanisme_payment" class="form-label">
                                                <h6>Mekanisme Payment</h6>
                                            </label>
                                            <select class="form-select" name="mekanisme_payment" id="mekanisme_payment">
                                                <option selected disabled>Pilih Mekanisme Payment</option>
                                                <option value="top" {{$penawaran->mekanisme_payment == 'top' ? 'selected' : ''}}>TOP</option>
                                                <option value="cbd" {{$penawaran->mekanisme_payment == 'cbd' ? 'selected' : ''}}>CBD</option>
                                                <option value="cod" {{$penawaran->mekanisme_payment == 'cod' ? 'selected' : ''}}>COD</option>
                                            </select>
                                        </div>
                                        @if($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <div class="form-group" id="form_purchasing_order">
                                                    <label for="purchasing_order" class="form-label">
                                                        <h6>Purchasing Order</h6>
                                                    </label>
                                                    <input type="text" name="purchasing_order" id="purchasing_order" class="form-control" value="{{$penawaran->purchasing_order}}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-12 my-3">
                                                <div class="form-group" id="form_purchasing_order">
                                                    <label for="biaya_pengiriman" class="form-label">
                                                        <h6>Biaya Pengiriman</h6>
                                                    </label>
                                                    <input type="text" name="biaya_pengiriman" id="biaya_pengiriman" class="harga form-control" value="{{$penawaran->biaya_pengiriman}}">
                                                </div>
                                            </div>
                                        @endif

                                        @if($penawaran->tipe_penawaran == 1)
                                            <div class="col-lg-6 col-sm-12 my-3" id="form_status_durasi_sewa">
                                                <div class="form-group">
                                                    <label for="status_durasi_sewa" class="form-label">
                                                        <h6>Durasi Sewa</h6>
                                                    </label>
                                                    <select name="status_durasi_sewa" id="status_durasi_sewa" class="form-control select2" disabled>
                                                        <option value="1" {{$group_penawaran_sewa->status_durasi_sewa == 1 ? 'selected' : ''}}>Harian</option>
                                                        <option value="2" {{$group_penawaran_sewa->status_durasi_sewa == 2 ? 'selected' : ''}}>Mingguan</option>
                                                        <option value="3" {{$group_penawaran_sewa->status_durasi_sewa == 3 ? 'selected' : ''}}>Bulanan</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12 mb-3" id="form_tgl_mulai_sewa">
                                                <label for="tgl_mulai_sewa" class="form-label">
                                                    <h6>Tanggal Mulai Sewa</h6>
                                                </label>
                                                <input type="date" name="tgl_mulai_sewa" id="tgl_mulai_sewa" class="form-control" value="{{$group_penawaran_sewa->tgl_mulai_sewa}}">
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12 mb-3" id="form_tgl_selesai_sewa">
                                                <label for="tgl_selesai_sewa" class="form-label">
                                                    <h6>Tanggal Selesai Sewa</h6>
                                                </label>
                                                <input type="date" name="tgl_selesai_sewa" id="tgl_selesai_sewa" class="form-control" value="{{$group_penawaran_sewa->tgl_selesai_sewa}}">
                                            </div>
                                        @endif

                                        @if($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
                                            <div class="col-12" id="form-produk-aksesoris">
                                                <div class="row mb-3" id="form-produk">
                                                    <div class="col-6">
                                                        <label for="produk_id_select" class="form-label">
                                                            <h6>Produk</h6>
                                                        </label>
                                                        <select name="produk_id_select" id="produk_id_select" class="form-control select2 produk_id_select">
                                                            {{-- <option value="" disabled selected>Pilih Produk</option> --}}
                                                        </select>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="harga_produk_input" class="form-label">
                                                            <h6>Harga Produk</h6>
                                                        </label>
                                                        <input type="text" name="harga_produk_input" id="harga_produk_input" class="form-control harga" value="">
                                                    </div>
                                                    <div class="col-3">
                                                        <button type="button" class="btn btn-primary btn-tambah-item" style="margin-top: 10%;" data-id="produk">Tambah Produk</button>
                                                    </div>
                                                </div>
                                                <div class="row mb-3" id="form-aksesoris">
                                                    <div class="col-4">
                                                        <label for="aksesoris_id_select" class="form-label">
                                                            <h6>Aksesoris</h6>
                                                        </label>
                                                        <select name="aksesoris_id_select" id="aksesoris_id_select" class="form-control select2 aksesoris_id_select">
                                                            <option value="" disabled selected>Pilih Aksesoris</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-2">
                                                        <label for="aksesoris_stok_input" class="form-label">
                                                            <h6>Input Stok</h6>
                                                        </label>
                                                        <input type="number" name="aksesoris_stok_input" class="form-control" id="aksesoris_stok_input" value="">
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="aksesoris_harga_input" class="form-label">
                                                            <h6>Harga Aksesoris</h6>
                                                        </label>
                                                        <input type="text" name="aksesoris_harga_input" id="aksesoris_harga_input" class="form-control harga" value="">
                                                    </div>
                                                    <div class="col-3">
                                                        <button type="button" class="btn btn-primary btn-tambah-item" style="margin-top: 10%;" data-id="aksesoris">Tambah Aksesoris</button>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($penawaran->tipe_penawaran == 3)
                                            <div class="col-12 mt-3" id="form-deskripsi-jasa">
                                                <div class="row">
                                                    <div class="col-lg-6 col-sm-12 my-3">
                                                        <div class="form-group" id="form_nomor_kontrak">
                                                            <label for="nomor_kontrak" class="form-label">
                                                                <h6>Nomor Kontrak</h6>
                                                            </label>
                                                            <input type="text" name="nomor_kontrak" id="nomor_kontrak" class="form-control" value="{{$penawaran->nomor_kontrak}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-6 my-3">
                                                        <label for="kategori_desc_select" class="form-label">
                                                            <h6>Kategori Deskripsi</h6>
                                                        </label>
                                                        <select name="kategori_desc_select" id="kategori_desc_select" class="form-control select2 kategori_desc_select">
                                                            <option value="" disabled selected>Pilih Kategori Deskripsi</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-6 my-3">
                                                        <label for="deskripsi_input" class="form-label">
                                                            <h6>Deskripsi</h6>
                                                        </label>
                                                        <input type="text" name="deskripsi_input" id="deskripsi_input" class="form-control" value="">
                                                    </div>
                                                    <div class="col-6 my-3">
                                                        <label for="jumlah_input" class="form-label">
                                                            <h6>Jumlah</h6>
                                                        </label>
                                                        <input type="number" name="jumlah_input" class="form-control" id="jumlah_input" value="">
                                                    </div>
                                                    <div class="col-6 my-3">
                                                        <label for="jumlah_satuan_input" class="form-label">
                                                            <h6>Jumlah Satuan</h6>
                                                        </label>
                                                        <input type="text" name="jumlah_satuan_input" class="form-control" id="jumlah_satuan_input" value="">
                                                    </div>
                                                    <div class="col-6 my-3">
                                                        <label for="waktu_input" class="form-label">
                                                            <h6>Waktu</h6>
                                                        </label>
                                                        <input type="number" name="waktu_input" class="form-control" id="waktu_input" value="">
                                                    </div>
                                                    <div class="col-6 my-3">
                                                        <label for="waktu_satuan_input" class="form-label">
                                                            <h6>Waktu Satuan</h6>
                                                        </label>
                                                        <input type="text" name="waktu_satuan_input" class="form-control" id="waktu_satuan_input" value="">
                                                    </div>
                                                    <div class="col-9 my-3">
                                                        <label for="deskripsi_harga_satuan_input" class="form-label">
                                                            <h6>Harga Satuan</h6>
                                                        </label>
                                                        <input type="text" name="deskripsi_harga_satuan_input" id="deskripsi_harga_satuan_input" class="form-control harga" value="">
                                                    </div>
                                                    <div class="col-3 my-3">
                                                        <button type="button" class="btn btn-primary btn-tambah-item" style="margin-top: 10%;" data-id="jasa">Tambah Deskripsi</button>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($penawaran->tipe_penawaran == 4 || $penawaran->tipe_penawaran == 5)
                                            <div class="col-12" id="form-item-service-kalibrasi">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <label for="kategori_select" class="form-label">
                                                            <h6>Kategori Barang</h6>
                                                        </label>
                                                        <select name="kategori_select" id="kategori_select" class="form-control select2 kategori_desc_select">
                                                            <option value="" disabled selected>Pilih Kategori</option>
                                                            <option value="total_station">Total Station</option>
                                                            <option value="autolevel">Autolevel</option>
                                                            <option value="theodolite">Theodolite</option>
                                                            <option value="tribach">Tribach</option>
                                                            <option value="gnss">GNSS</option>
                                                            <option value="drone">Drone</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-6">
                                                        <label for="deskripsi_barang_input" class="form-label">
                                                            <h6>Deskripsi Barang</h6>
                                                        </label>
                                                        <input type="text" name="deskripsi_barang_input" id="deskripsi_barang_input" class="form-control" value="">
                                                    </div>
                                                    <div class="col-6 my-3">
                                                        <label for="keterangan_input" class="form-label">
                                                            <h6>Keterangan</h6>
                                                        </label>
                                                        <input type="text" name="keterangan_input" id="keterangan_input" class="form-control" value="">
                                                    </div>
                                                    <div class="col-6 my-3">
                                                        <label for="harga_input" class="form-label">
                                                            <h6>Harga</h6>
                                                        </label>
                                                        <input type="text" name="harga_input" id="harga_input" class="form-control harga" value="">
                                                    </div>
                                                    <div class="col-3">
                                                        <button type="button" class="btn btn-primary btn-tambah-item" data-id="service-kalibrasi">Tambah Barang</button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="col-12 grid-margin stretch-card my-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    @if($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
                                                        <h6 class="card-title list-title mb-3">Daftar Barang</h6>
                                                        <ul class="list-group" id="list-item">
                                                            @foreach ($group_item_penawaran as $item)
                                                                <li class="list-group-item">
                                                                    <table class="table">
                                                                        <tr>
                                                                            @if($item->produk_id != null)
                                                                                <td>
                                                                                    <input type="hidden"
                                                                                        name="group_item_penawaran_id[]"
                                                                                        value=" {{ $item->id }} "
                                                                                        readonly>
                                                                                    <input type="hidden"
                                                                                        name="produk_aksesoris_id[]"
                                                                                        value="{{ $item->produk->id }}_produk"
                                                                                        readonly>
                                                                                    <input type="text"
                                                                                        name="nama_produk_aksesoris[]"
                                                                                        value="{{ $item->produk->sku . ' - ' . $item->produk->serial_number . ' - ' . $item->produk->tipe_produk->tipe . ' - ' . $item->produk->brand_produk->brand }}"
                                                                                        class="form-control" readonly>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="number"
                                                                                        name="qty_produk_aksesoris[]"
                                                                                        value="1" class="form-control"
                                                                                        readonly>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text"
                                                                                        name="harga_produk_aksesoris[]"
                                                                                        value="{{ $item->harga }}"
                                                                                        class="form-control harga" readonly>
                                                                                </td>
                                                                                <td class="d-flex gap-2">
                                                                                    <div class="btn btn-info btn-lg d-flex justify-items-center">
                                                                                        <div class="form-check form-switch m-0">
                                                                                            <input type="hidden" name="status_tampil_foto[]" value="{{ $item->status_tampil_foto == 1 ? 'on' : 'off' }}" class="status_tampil_foto">
                                                                                            <input type="checkbox" class="form-check-input status_tampil_foto_checkbox" id="status_tampil_foto_checkbox" name="status_tampil_foto_checkbox[]" {{ $item->status_tampil_foto == 1 ? 'checked' : '' }}>
                                                                                        </div>
                                                                                        <i class="link-icon h-100" height="15" width="15" data-feather="camera"></i>
                                                                                    </div>
                                                                                    <button type="button" class="btn btn-danger btn-lg btn-hapus-item" data-id="{{$item->id}}" data-value="item_sewa_jual">
                                                                                        <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                                                                    </button>
                                                                                </td>
                                                                            @elseif($item->aksesoris_id != null)
                                                                                <td>
                                                                                    <input type="hidden"
                                                                                        name="group_item_penawaran_id[]"
                                                                                        value=" {{ $item->id }} "
                                                                                        readonly>
                                                                                    <input type="hidden"
                                                                                        name="produk_aksesoris_id[]"
                                                                                        value="{{ $item->aksesoris->id }}_aksesoris"
                                                                                        readonly>
                                                                                    <input type="text"
                                                                                        name="nama_produk_aksesoris[]"
                                                                                        value="{{ $item->aksesoris->nama_aksesoris . ' - ' . $item->aksesoris->keterangan }}"
                                                                                        class="form-control" readonly>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="number"
                                                                                        name="qty_produk_aksesoris[]"
                                                                                        value="{{ $item->qty_aksesoris }}"
                                                                                        class="form-control">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text"
                                                                                        name="harga_produk_aksesoris[]"
                                                                                        value="{{ $item->harga }}"
                                                                                        class="form-control harga" readonly>
                                                                                </td>
                                                                                <td class="d-flex gap-2">
                                                                                    <div class="btn btn-info btn-lg d-flex justify-items-center">
                                                                                        <div class="form-check form-switch m-0">
                                                                                            <input type="hidden" name="status_tampil_foto[]" value="{{ $item->status_tampil_foto == 1 ? 'on' : 'off' }}" class="status_tampil_foto">
                                                                                            <input type="checkbox" class="form-check-input status_tampil_foto_checkbox" id="status_tampil_foto_checkbox" name="status_tampil_foto_checkbox[]" {{ $item->status_tampil_foto == 1 ? 'checked' : '' }}>
                                                                                        </div>
                                                                                        <i class="link-icon h-100" height="15" width="15" data-feather="camera"></i>
                                                                                    </div>
                                                                                    <button type="button" class="btn btn-danger btn-lg btn-hapus-item" data-id="{{$item->id}}" data-value="item_sewa_jual">
                                                                                        <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                                                                    </button>
                                                                                </td>
                                                                            @endif
                                                                        </tr>
                                                                    </table>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @elseif($penawaran->tipe_penawaran == 3)
                                                        <h6 class="card-title list-title mb-3">Daftar Deskripsi</h6>
                                                        <ul class="list-group" id="list-item">
                                                            @foreach ($group_desc_jasa_penawaran as $item)
                                                                <li class="list-group-item">
                                                                    <table class="table">
                                                                        <tr>
                                                                            <td>
                                                                                <input type="hidden" name="group_desc_jasa_penawaran_id[]" value="{{$item->id}}">
                                                                                <input type="hidden" name="kategori_desc_jasa_id[]" value="{{$item->kategori_desc_jasa_id}}">
                                                                                <input type="text" name="kategori_desc_jasa_text[]" value="{{$item->kategori}}" class="form-control" readonly>
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="deskripsi[]" value="{{$item->deskripsi}}" class="form-control">
                                                                            </td>
                                                                            <td>
                                                                                <input type="hidden" name="jumlah[]" value="{{$item->jumlah}}" class="form-control">
                                                                                <input type="hidden" name="jumlah_satuan[]" value="{{$item->jumlah_satuan}}" class="form-control">
                                                                                <input type="text" name="jumlah_dan_satuan[]" value="{{$item->jumlah}} - {{$item->jumlah_satuan}}" class="form-control" disabled>
                                                                            </td>
                                                                            <td>
                                                                                <input type="hidden" name="waktu[]" value="{{$item->waktu}}" class="form-control">
                                                                                <input type="hidden" name="waktu_satuan[]" value="{{$item->waktu_satuan}}" class="form-control">
                                                                                <input type="text" name="waktu_dan_satuan[]" value="{{$item->waktu}} - {{$item->waktu_satuan}}" class="form-control" disabled>
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="harga_satuan[]" value="{{$item->harga_satuan}}" class="form-control harga">
                                                                            </td>
                                                                            <td class="d-flex justify-content-center gap-2">
                                                                                <button type="button" class="btn btn-danger btn-hapus-item" data-id="{{$item->id}}" data-value="desc_jasa">
                                                                                    <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                                                                </button>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @elseif($penawaran->tipe_penawaran == 4 || $penawaran->tipe_penawaran == 5)
                                                        <h6 class="card-title list-title">Daftar Barang</h6>
                                                        <ul class="list-group" id="list-item">
                                                            @foreach ($group_item_penawaran_sk as $item)
                                                                <li class="list-group-item">
                                                                    <table class="table">
                                                                        <tr>
                                                                            <td>
                                                                                <input type="hidden" name="group_item_penawaran_sk_id[]" value="{{$item->id}}">
                                                                                <input type="hidden" name="kategori[]" value="{{$item->kategori}}">
                                                                                <input type="text" name="kategori_text[]" value="{{$item->kategori_text}}" class="form-control" readonly>
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="deskripsi_barang[]" value="{{$item->deskripsi_barang}}" class="form-control">
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="keterangan[]" value="{{$item->keterangan}}" class="form-control">
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" name="harga[]" value="{{$item->harga}}" class="form-control harga">
                                                                            </td>
                                                                            <td class="d-flex justify-content-center gap-2">
                                                                                <button type="button" class="btn btn-danger btn-hapus-item" data-id="{{$item->id}}" data-value="item_service_kalibrasi">
                                                                                    <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                                                                </button>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 my-3">
                                            <label for="catatan" class="form-label">
                                                <h6>Catatan</h6>
                                            </label>
                                            <input type="text" name="catatan" id="catatan_input"
                                                class="form-control" value="">
                                        </div>
                                        <div class="col-4 my-3">
                                            <button type="button" class="btn btn-primary" style="margin-top: 7%;"
                                                id="btn-tambah-catatan">Tambah
                                                Catatan</button>
                                        </div>
                                        <div class="col-12 grid-margin stretch-card">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title mb-3">Daftar Catatan</h6>
                                                    <ul class="list-group" id="list-catatan">
                                                        @foreach ($group_catatan_penawaran as $catatan)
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
                <div class="col-lg-12 text-right">
                    <button class="btn btn-primary" button style="float: right" id="btn-submit" type="submit">Update Data</button>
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
            // hide form customer ubah
            $('.form-customer-ubah').hide();

            $('#ubah_customer').select2({
                placeholder: 'Ubah Customer?'
            });

            $('#grade_customer').select2();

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
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="nama_customer">
                                <h6>Nama Customer*</h6>
                            </label>
                            <input type="text" name="nama_customer" id="nama_customer"
                                class="form-control" value="" required>
                            <small class="text-danger">*Wajib diisi</small>
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="tipe_identitas">
                                <h6>Tipe Identitas</h6>
                            </label>
                            <input type="text" name="tipe_identitas" id="tipe_identitas"
                                class="form-control" value="">
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="no_identitas">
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
                            <label for="no_hp_customer">
                                <h6>Nomor HP Customer*</h6>
                            </label>
                            <input type="tel" name="no_hp_customer" id="no_hp_customer"
                                class="form-control" value="" required>
                            <small class="text-danger">*Wajib diisi</small>
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="alamat_customer">
                                <h6>Alamat Customer*</h6>
                            </label>
                            <textarea class="form-control" name="alamat_customer" id="alamat_customer"> </textarea>
                            <small class="text-danger">*Wajib diisi</small>
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="email_customer">
                                <h6>Email Customer</h6>
                            </label>
                            <input type="email" name="email_customer" id="email_customer"
                                class="form-control" value="">
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="nama_perusahaan">
                                <h6>Nama Perusahaan</h6>
                            </label>
                            <input type="text" name="nama_perusahaan" id="nama_perusahaan"
                                class="form-control" value="">
                        </div>
                        <div class="col-lg-6 col-sm-12 my-3">
                            <label for="grade_customer">
                                <h6>Grade Customer</h6>
                            </label>
                            <select name="grade_customer" id="grade_customer" class="grade_customer select2" required>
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

            $('#tipe_penawaran').select2({
                placeholder: 'Pilih Tipe Penawaran',
            });

            @if ($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
                $('.produk_id_select').select2({
                    placeholder: 'Pilih Produk',
                    // Ajax Get Data Produk
                    ajax: {
                        url: "{{route('select2.data_produk_penawaran')}}",
                        dataType: 'json',
                        type: 'GET',
                        delay: 250,
                        data: function(params) {
                            return {
                                tipe_penawaran: $('#tipe_penawaran').val(),
                                q: params.term,
                            }
                        },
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
                    dropdownParent: $('#form-produk-aksesoris'),
                });

                $('.aksesoris_id_select').select2({
                    placeholder: 'Pilih Aksesoris',
                    // Ajax Get Data Produk
                    ajax: {
                        url: "{{route('select2.data_aksesoris')}}",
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
                    dropdownParent: $('#form-produk-aksesoris'),
                });
            @endif

            @if ($penawaran->tipe_penawaran == 3)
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
                    dropdownParent: $('#form-deskripsi-jasa'),
                });
            @endif

            @if ($penawaran->tipe_penawaran == 4 || $penawaran->tipe_penawaran == 5)
                $('#kategori_select').select2({
                    'placeholder' : 'Pilih Kategori Barang',
                    allowClear: true,
                    dropdownParent: $('#form-item-service-kalibrasi'),
                });
            @endif

            AutoNumeric.multiple('.harga', {
                decimalCharacter: ',',
                digitGroupSeparator: '.',
                decimalPlaces: 0,
                minimumValue: 0,
            });

            var listItem = $('#list-item')[0];
            var listItemSortable = new Sortable(listItem, {
                animation: 150,
                ghostClass: 'bg-light',
            });

            $('.btn-tambah-item').click(function() {
                if ($(this).data('id') == 'produk')
                {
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
                                    <td>
                                        <input type="hidden" name="group_item_penawaran_id[]" value="" readonly>
                                        <input type="hidden" name="produk_aksesoris_id[]" value="${data_id}_produk" readonly>
                                        <input type="text" name="nama_produk_aksesoris[]" value="${data_text}" class="form-control" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="qty_produk_aksesoris[]" value="1" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" name="harga_produk_aksesoris[]" value="${data_harga}" class="form-control harga">
                                    </td>
                                    <td class="d-flex gap-2">
                                        <div class="btn btn-info btn-lg d-flex justify-items-center">
                                            <div class="form-check form-switch m-0">
                                                <input type="hidden" name="status_tampil_foto[]" value="off" class="status_tampil_foto">
                                                <input type="checkbox" class="form-check-input status_tampil_foto_checkbox" id="status_tampil_foto_checkbox" name="status_tampil_foto_checkbox[]">
                                            </div>
                                            <i class="link-icon h-100" height="15" width="15" data-feather="camera"></i>
                                        </div>
                                        <button type="button" class="btn btn-danger btn-lg btn-hapus-item" data-id="" data-value="item_sewa_jual">
                                            <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </li>
                    `

                    $('#produk_id_select').val('').trigger('change');
                    $('#harga_produk_input').val('');
                }
                else if ($(this).data('id') == 'aksesoris')
                {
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

                    var data_harga = AutoNumeric.getAutoNumericElement('#aksesoris_harga_input').getNumber();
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
                                    <td>
                                        <input type="hidden" name="group_item_penawaran_id[]" value="" readonly>
                                        <input type="hidden" name="produk_aksesoris_id[]" value="${data_id}_aksesoris" readonly>
                                        <input type="text" name="nama_produk_aksesoris[]" value="${data_text}" class="form-control" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="qty_produk_aksesoris[]" value="${data_qty}" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" name="harga_produk_aksesoris[]" value="${data_harga}" class="form-control harga">
                                    </td>
                                    <td class="d-flex gap-2">
                                        <div class="btn btn-info btn-lg d-flex justify-items-center">
                                            <div class="form-check form-switch m-0">
                                                <input type="hidden" name="status_tampil_foto[]" value="off" class="status_tampil_foto">
                                                <input type="checkbox" class="form-check-input status_tampil_foto_checkbox" id="status_tampil_foto_checkbox" name="status_tampil_foto_checkbox[]">
                                            </div>
                                            <i class="link-icon h-100" height="15" width="15" data-feather="camera"></i>
                                        </div>
                                        <button type="button" class="btn btn-danger btn-lg btn-hapus-item" data-id="" data-value="item_sewa_jual">
                                            <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </li>
                    `;

                    $('#aksesoris_id_select').val('').trigger('change');
                    $('#aksesoris_stok_input').val('');
                    $('#harga_aksesoris_input').val('');
                }
                else if ($(this).data('id') == 'jasa')
                {
                    // Untuk Jasa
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

                    var jumlah_satuan= $('#jumlah_satuan_input').val();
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
                    var waktu_satuan= $('#waktu_satuan_input').val();

                    if (waktu_satuan == null || waktu_satuan == '') {
                        Swal.fire({
                            title: "Gagal",
                            text: "Jumlah Satuan tidak boleh kosong",
                            icon: "error",
                            button: "OK",
                        });
                        return false;
                    }

                    var harga_satuan = AutoNumeric.getAutoNumericElement('#deskripsi_harga_satuan_input').getNumber();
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
                                        <input type="hidden" name="group_desc_jasa_penawaran_id[]" value="" readonly>
                                        <input type="hidden" name="kategori_desc_jasa_id[]" value="${kategori_desc_jasa_id}">
                                        <input type="text" name="kategori_desc_jasa_text[]" value="${kategori_desc_jasa_text}" class="form-control" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="deskripsi[]" value="${deskripsi}" class="form-control">
                                    </td>
                                    <td>
                                        <input type="hidden" name="jumlah[]" value="${jumlah}" class="form-control">
                                        <input type="hidden" name="jumlah_satuan[]" value="${jumlah_satuan}" class="form-control">
                                        <input type="text" name="jumlah_dan_satuan[]" value="${jumlah} - ${jumlah_satuan}" class="form-control" disabled>
                                    </td>
                                    <td>
                                        <input type="hidden" name="waktu[]" value="${waktu}" class="form-control">
                                        <input type="hidden" name="waktu_satuan[]" value="${waktu_satuan}" class="form-control">
                                        <input type="text" name="waktu_dan_satuan[]" value="${waktu} - ${waktu_satuan}" class="form-control" disabled>
                                    </td>
                                    <td>
                                        <input type="text" name="harga_satuan[]" value="${harga_satuan}" class="form-control harga">
                                    </td>
                                    <td class="d-flex justify-content-center gap-2">
                                        <button type="button" class="btn btn-danger btn-hapus-item" data-id="" data-value="desc_jasa">
                                            <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </li>
                    `;
                }
                else if ($(this).data('id') == 'service-kalibrasi')
                {
                    // Untuk Service Kalibrasi
                    var kategori_text = $('#kategori_select option:selected').text();
                    var kategori = $('#kategori_select').val();
                    if (kategori == null || kategori == '') {
                        Swal.fire({
                            title: "Gagal",
                            text: "Kategori tidak boleh kosong",
                            icon: "error",
                            button: "OK",
                        });
                        return false;
                    }

                    var deskripsi = $('#deskripsi_barang_input').val();
                    if (deskripsi == null || deskripsi == '') {
                        Swal.fire({
                            title: "Gagal",
                            text: "Deskripsi Barang tidak boleh kosong",
                            icon: "error",
                            button: "OK",
                        });
                        return false;
                    }

                    var keterangan = $('#keterangan_input').val();
                    if (keterangan == null || keterangan == '') {
                        Swal.fire({
                            title: "Gagal",
                            text: "Keterangan tidak boleh kosong",
                            icon: "error",
                            button: "OK",
                        });
                        return false;
                    }

                    var harga = AutoNumeric.getAutoNumericElement('#harga_input').getNumber();
                    if (harga != 0 && (harga == null || harga == '')) {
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
                                    <td>
                                        <input type="hidden" name="group_item_penawaran_sk_id[]" value="" readonly>
                                        <input type="hidden" name="kategori[]" value="${kategori}">
                                        <input type="text" name="kategori_text[]" value="${kategori_text}" class="form-control" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="deskripsi_barang[]" value="${deskripsi}" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" name="keterangan[]" value="${keterangan}" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" name="harga[]" value="${harga}" class="form-control harga">
                                    </td>
                                    <td class="d-flex justify-content-center gap-2">
                                        <button type="button" class="btn btn-danger btn-hapus-item" data-id="" data-value="item_service_kalibrasi">
                                            <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </li>
                    `;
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
                feather.replace();
            });

            $(document).on('click', '.btn-hapus-item', function() {
                var id = $(this).data('id');
                var value = $(this).data('value');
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
                            if (value == 'item_sewa_jual')
                            {
                                var url = "{{url('/penawaran')}}" + '/' + id + '/destroy-item';
                            }
                            else if (value == 'desc_jasa')
                            {
                                var url = "{{url('/penawaran')}}" + '/' + id + '/destroy-desc';
                            }
                            else if (value == 'item_service_kalibrasi')
                            {
                                var url = "{{url('/penawaran')}}" + '/' + id + '/destroy-item-service-kalibrasi';
                            }
                            $.ajax({
                                url: url,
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
                                        return false
                                    }
                                },
                                error: function(xhr, textStatus, errorThrown) {
                                    Swal.fire({
                                        title: "Error",
                                        text: "Data Gagal Dihapus! Harap Periksa Koneksi Internet Anda atau Hubungi Tim Kami",
                                        icon: "error",
                                        button: "OK",
                                    });
                                    return false;
                                }
                            });
                        }
                        $(this).closest('.list-group-item').remove();
                    }
                });
            });

            $(document).on('change', '.status_tampil_foto_checkbox', function() {
                var status = $(this).prop('checked') == true ? 'on' : 'off';
                $(this).closest('tr').find('.status_tampil_foto').val(status);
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
                                url: "{{ url('/penawaran') }}" + '/' + id + '/destroy-catatan',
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
                                text: "Data berhasil ditambah, anda akan dialihkan ke halaman detail penawaran",
                                icon: "success",
                                icon: "success",
                                button: "OK",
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
