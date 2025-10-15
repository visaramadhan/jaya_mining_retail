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
                    <a href="#">Dokumen</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('purchasing-order.index') }}">Daftar Purchasing Order</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        @livewire('form.purchasing-order-form', [
            'id' => null,
        ])
        {{-- <form action="{{ route('purchasing-order.store') }}" id="form-tambah" method="POST">
            @csrf
            <div class = "row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Supplier</h5>
                            <div class="row">
                                <div class="col-lg-6 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="supplier" class="form-label">
                                            <h6>Supplier</h6>
                                        </label>
                                        <input type="text" name="supplier" id="supplier" class="form-control"
                                            value="">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="alamat_supplier" class="form-label">
                                            <h6>Alamat Supplier</h6>
                                        </label>
                                        <input type="text" name="alamat_supplier" id="alamat_supplier" class="form-control"
                                                value="">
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
                                    <h5 class="mb-3">Form Detail Purchasing Order</h5>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="tgl_po" class="form-label">
                                                <h6>Tanggal Purchasing Order</h6>
                                            </label>
                                            <input type="date" name="tgl_po" id="tgl_po"
                                            class="form-control" value="" required>
                                        </div>

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="batas_waktu_pengiriman" class="form-label">
                                                <h6>Batas Waktu Pengiriman</h6>
                                            </label>
                                            <input type="date" name="batas_waktu_pengiriman" id="batas_waktu_pengiriman"
                                            class="form-control" value="" required>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="referensi" class="form-label">
                                                <h6>Referensi</h6>
                                            </label>
                                            <input type="text" name="referensi" id="referensi" class="form-control"
                                                value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-sm-12 my-3">
                                            <label for="nama_barang_jasa_input" class="form-label">
                                                <h6>Nama Barang / Jasa</h6>
                                            </label>
                                            <input type="text" name="nama_barang_jasa_input" id="nama_barang_jasa_input"
                                                class="form-control" value="">
                                        </div>
                                        <div class="col-lg-2 col-sm-12 my-3">
                                            <label for="unit_input" class="form-label">
                                                <h6>Unit</h6>
                                            </label>
                                            <input type="text" name="unit_input" id="unit_input"
                                                class="form-control" value="">
                                        </div>
                                        <div class="col-lg-1 col-sm-12 my-3">
                                            <label for="qty_input" class="form-label">
                                                <h6>Quantity</h6>
                                            </label>
                                            <input type="number" name="qty_input" id="qty_input"
                                                class="form-control" value="">
                                        </div>
                                        <div class="col-lg-3 col-sm-12 my-3">
                                            <label for="harga_satuan_input" class="form-label">
                                                <h6>Harga Satuan</h6>
                                            </label>
                                            <input type="text" name="harga_satuan_input" id="harga_satuan_input"
                                                class="form-control autonumeric" value="">
                                        </div>
                                        <div class="col-lg-3 col-sm-12 my-3">
                                            <button type="button" class="btn btn-primary btn-tambah-item" style="margin-top: 5%;">Tambah Item</button>
                                        </div>
                                        <div class="col-12 grid-margin stretch-card">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title mb-3">Daftar Item</h6>
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr id="table-head-item">
                                                                <th style="width: 20%;" class="text-start">Nama Barang / Jasa</th>
                                                                <th style="width: 20%;" class="text-start">Unit</th>
                                                                <th style="width: 15%;" class="text-start">Qty</th>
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
                                                    <label for="catatan_input">
                                                        <h6>Catatan</h6>
                                                    </label>
                                                    <input type="text" name="catatan_input" id="catatan_input"
                                                        class="form-control" value="">
                                                </div>
                                                <div class="col-4 my-3">
                                                    <button type="button" class="btn btn-primary" style="margin-top: 7%;"
                                                        id="btn-tambah-catatan">Tambah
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
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12" id="form-ketentuan">
                                            <div class="row">
                                                <div class="col-6 my-3">
                                                    <label for="ketentuan_input">
                                                        <h6>Ketentuan</h6>
                                                    </label>
                                                    <input type="text" name="ketentuan_input" id="ketentuan_input"
                                                        class="form-control" value="">
                                                </div>
                                                <div class="col-4 my-3">
                                                    <button type="button" class="btn btn-primary" style="margin-top: 7%;"
                                                        id="btn-tambah-ketentuan">Tambah
                                                        Ketentuan</button>
                                                </div>
                                            </div>
                                            <div class="col-12 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6 class="card-title mb-3">Daftar Ketentuan</h6>
                                                        <ul class="list-group" id="list-ketentuan">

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
                <div class="col-12 text-right">
                    <input class="btn btn-primary" button style="float: right" type="submit" value="Tambah Data">
                </div>
            </div>
        </form> --}}
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sortablejs/Sortable.min.js') }}"></script>

@endsection
