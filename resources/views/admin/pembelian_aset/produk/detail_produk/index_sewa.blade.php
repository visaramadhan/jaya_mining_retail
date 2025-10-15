@extends('admin.layouts.global')

@section('style')
    <link rel="stylesheet" href="{{asset('assets/vendors/select2/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/dropzone/dropzone.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/image-uploader/image-uploader.css')}}">
@endsection

@section('content')
    <div class = "page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{route('dashboard.index')}}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="#">Pembelian Aset</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{route('produk.index')}}">Produk</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0"> Produk</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                {{-- Riwayat --}}
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">{{ $title_2 }} Sewa</h6>
                        <p class="text-muted mb-3"></p>
                        {{-- <div class="section-title mt-0">{{ $title_2 }} Sewa</div> --}}
                        <div class="table-responsive">
                            <table class="table" id="table-riwayat">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>No Transaksi</th>
                                        <th>Nama Client</th>
                                        <th>Tanggal Mulai Sewa</th>
                                        <th>Tanggal Selesai Sewa</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Kalibrasi --}}
            @if($produk->alat == 'Total Station Laser' || $produk->alat == 'Total Station Non Laser'
            || $produk->alat == 'Theodolite'
            || $produk->alat == 'Autolevel')
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            {{-- <div class="row">
                                <div class="col-lg-6 col-sm-12">
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                </div>
                            </div> --}}
                            <h6 class="card-title">{{ $title_3 }}</h6>
                            <div class="section-title my-4">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#modalTambahKalibrasi" data-bs-backdrop="static" data-bs-keyboard="false">+
                                    Data Kalibrasi
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table" id="table-kalibrasi">
                                    <thead>
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th>No Kalibrasi</th>
                                            <th>Tanggal Kalibrasi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            {{-- Pengeluaran --}}
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">{{ $title_3 }}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="section-title my-4">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#modalTambahPengeluaran" data-bs-backdrop="static" data-bs-keyboard="false">+
                                Data Pengeluaran
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table" id="table-pengeluaran">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>Keterangan</th>
                                        <th>Tanggal Pengeluaran</th>
                                        <th>Nilai Pengeluaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Kelengkapan --}}
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">{{ $title_4 }}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="section-title my-4">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#modalTambahKelengkapan" data-bs-backdrop="static" data-bs-keyboard="false">+
                                Data Kelengkapan
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table" id="table-kelengkapan">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>Kelengkapan</th>
                                        <th>Keterangan</th>
                                        <th>Jumlah</th>
                                        <th>Aksi</th>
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
    <!-- Modal Tambah Kalibrasi -->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalTambahKalibrasi">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                        {{-- <span aria-hidden="true">&times;</span> --}}
                    </button>
                </div>
                <form action="{{ route('produk.detail-produk.store_kalibrasi', $id) }}" method="post" id="form-tambah-kalibrasi" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="tgl_kalibrasi" class="form-label">
                                        <h6>Tanggal Kalibrasi</h6>
                                    </label>
                                    <input type="date" name="tgl_kalibrasi" id="tgl_kalibrasi"
                                        class="form-control mb-3" value="" required>
                                </div>
                            </div>
                            {{-- Kalibrasi Total Station / Theodolite --}}
                            @if ($produk->alat == 'Total Station Laser' || $produk->alat == 'Total Station Non Laser' ||
                                $produk->alat == 'Theodolite')
                                <h4>Pengecekan {{ $produk->alat }}</h4>
                                <div class="col-lg-6 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="vertical_angle_before" class="form-label">
                                            <h6>Vertical Angle Sebelum</h6>
                                        </label>
                                        <input type="number" step=".01" name="vertical_angle_before" id="vertical_angle_before"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="vertical_angle_after" class="form-label">
                                            <h6>Vertical Angle Setelah</h6>
                                        </label>
                                        <input type="number" step=".01" name="vertical_angle_after" id="vertical_angle_after"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="horizontal_angle_before" class="form-label">
                                            <h6>Horizontal Angle Sebelum</h6>
                                        </label>
                                        <input type="number" step=".01" name="horizontal_angle_before" id="horizontal_angle_before"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="horizontal_angle_after" class="form-label">
                                            <h6>Horizontal Angle Setelah</h6>
                                        </label>
                                        <input type="number" step=".01" name="horizontal_angle_after" id="horizontal_angle_after"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                            @elseif ($produk->alat == 'Autolevel')
                                <h4>Pengecekan dan Penyetelan Autolevel</h4>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="circular_bubble_standard" class="form-label">
                                            <h6>Circular Bubble Manufacture Standard</h6>
                                        </label>
                                        <input type="text" name="circular_bubble_standard" id="circular_bubble_standard"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="circular_bubble_before" class="form-label">
                                            <h6>Circular Bubble Before Adjustment</h6>
                                        </label>
                                        <input type="text" name="circular_bubble_before" id="circular_bubble_before"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="circular_bubble_after" class="form-label">
                                            <h6>Circular Bubble After Adjustment</h6>
                                        </label>
                                        <input type="text" name="circular_bubble_after" id="circular_bubble_after"
                                            class="form-control" value="" required>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="collimation_horizontal_standard" class="form-label">
                                            <h6>Collimation of Horizontal LOS Manufacture Standard</h6>
                                        </label>
                                        <input type="text" name="collimation_horizontal_standard" id="collimation_horizontal_standard"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="collimation_horizontal_before" class="form-label">
                                            <h6>Collimation of Horizontal LOS Before Adjustment</h6>
                                        </label>
                                        <input type="text" name="collimation_horizontal_before" id="collimation_horizontal_before"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="collimation_horizontal_after" class="form-label">
                                            <h6>Collimation of Horizontal LOS After Adjustment</h6>
                                        </label>
                                        <input type="text" name="collimation_horizontal_after" id="collimation_horizontal_after"
                                            class="form-control" value="" required>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="compensator_standard" class="form-label">
                                            <h6>Compensator Standard</h6>
                                        </label>
                                        <input type="text" name="compensator_standard" id="compensator_standard"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="compensator_before" class="form-label">
                                            <h6>Compensator Before Adjustment</h6>
                                        </label>
                                        <input type="text" name="compensator_before" id="compensator_before"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="compensator_after" class="form-label">
                                            <h6>Compensator After Adjustment</h6>
                                        </label>
                                        <input type="text" name="compensator_after" id="compensator_after"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <h4>Kalibrasi Autolevel</h4>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="deviation_angle_standard" class="form-label">
                                            <h6>Deviation of Collimation of Angle Manufacture Standard</h6>
                                        </label>
                                        <input type="text" name="deviation_angle_standard" id="deviation_angle_standard"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="deviation_angle_before" class="form-label">
                                            <h6>Deviation of Collimation of Angle Before Adjustment</h6>
                                        </label>
                                        <input type="text" name="deviation_angle_before" id="deviation_angle_before"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="deviation_angle_after" class="form-label">
                                            <h6>Deviation of Collimation of Angle After Adjustment</h6>
                                        </label>
                                        <input type="text" name="deviation_angle_after" id="deviation_angle_after"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="uncertainty" class="form-label">Uncertainty</label>
                                        <input type="number" step=".01" name="uncertainty" id="uncertainty" class="form-control"
                                            value="" required>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit-kalibrasi">Tambah Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Edit Kalibrasi-->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalEditKalibrasi">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title-edit-kalibrasi"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="form-edit-kalibrasi" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body" id="modal-body-edit-kalibrasi">

                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit-edit-kalibrasi">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Pengeluaran -->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalTambahPengeluaran">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                        {{-- <span aria-hidden="true">&times;</span> --}}
                    </button>
                </div>
                <form action="{{ route('produk.detail-produk.store_pengeluaran', $id) }}" method="post" id="form-tambah-pengeluaran" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="keterangan">Keterangan</label>
                                    <input type="text" name="keterangan" id="keterangan" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="tgl_pengeluaran">Tanggal Pengeluaran</label>
                                    <input type="date" name="tgl_pengeluaran" id="tgl_pengeluaran" class="form-control"
                                        required>
                                </div>
                            </div>
                            <div class="col-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="nilai_pengeluaran">Nilai Pengeluaran</label>
                                    <input type="text" name="nilai_pengeluaran" id="nilai_pengeluaran"
                                        class="form-control autonumeric" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit-pengeluaran">Tambah Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Edit Pengeluaran-->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalEditPengeluaran">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title-edit-pengeluaran"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="form-edit-pengeluaran" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body" id="modal-body-edit-pengeluaran">

                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit-edit-pengeluaran">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kelengkapan -->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalTambahKelengkapan">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                        {{-- <span aria-hidden="true">&times;</span> --}}
                    </button>
                </div>
                <form action="{{ route('produk.detail-produk.store_kelengkapan', $id) }}" method="post" id="form-tambah-kelengkapan" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="produk_id" id="produk_id" value="{{$id}}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-sm-12 my-3">
                                <div class="form-group">
                                    <label for="aksesoris_id">Pilih Aksesoris</label>
                                    <select class="form-select" name="aksesoris_id"
                                        id="aksesoris_id_select">
                                        <option selected disabled>Pilih Aksesoris</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-12 my-3">
                                <div class="form-group">
                                    <label for="jumlah_stok">Jumlah Stok</label>
                                    <input type="number" name="jumlah_stok" id="jumlah_stok" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-12 my-3">
                                <div class="form-group">
                                    <label for="aksesoris_id">Update Stok</label>
                                    <select class="form-select" name="update_stok"
                                        id="update_stok">
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit-kelengkapan">Tambah Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Edit Kelengkapan-->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalEditKelengkapan">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title-edit-kelengkapan"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="form-edit-kelengkapan" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body" id="modal-body-edit-kelengkapan">

                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit-edit-kelengkapan">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')

<script src="{{asset('assets/vendors/select2/select2.min.js')}}"></script>
<script src="{{asset('assets/vendors/image-uploader/image-uploader.js')}}"></script>

<script>
    $(document).ready(function() {
        $('#table-riwayat').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: true,
            ajax: "{{route('produk.detail-produk.data_riwayat_sewa', $id)}}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'no_transaksi', name: 'no_transaksi', className: 'text-center'},
                {data: 'nama_customer', name: 'nama_customer', className: 'text-center'},
                {data: 'tgl_mulai_sewa', name: 'tgl_mulai_sewa', className: 'text-center'},
                {data: 'tgl_selesai_sewa', name: 'tgl_selesai_sewa', className: 'text-center'},
                {data: 'lokasi_sewa', name: 'lokasi_sewa', className: 'text-center'},
            ],
        });

        $('#table-kalibrasi').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: true,
            ajax: "{{route('produk.detail-produk.data_kalibrasi', $id)}}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'no_kalibrasi', name: 'no_kalibrasi', className: 'text-center'},
                {data: 'tgl_kalibrasi', name: 'tgl_kalibrasi', className: 'text-center'},
                {data: 'aksi', name: 'aksi', className: 'text-center'},
            ],
            "drawCallback": function( settings ) {
                feather.replace();
            },
        });

        $('#table-pengeluaran').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: true,
            ajax: "{{route('produk.detail-produk.data_pengeluaran', $id)}}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'keterangan', name: 'keterangan', className: 'text-center'},
                {data: 'tgl_pengeluaran', name: 'tgl_pengeluaran', className: 'text-center'},
                {data: 'nilai_pengeluaran', name: 'nilai_pengeluaran', className: 'text-center'},
                {data: 'aksi', name: 'aksi', className: 'text-center'},
            ],
            "drawCallback": function( settings ) {
                feather.replace();
            },
        });

        $('#table-kelengkapan').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: true,
            ajax: "{{route('produk.detail-produk.data_kelengkapan', $id)}}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'nama_aksesoris', name: 'nama_aksesoris', className: 'text-center'},
                {data: 'keterangan', name: 'keterangan', className: 'text-center'},
                {data: 'jumlah_stok', name: 'jumlah_stok', className: 'text-center'},
                {data: 'aksi', name: 'aksi', className: 'text-center'},
            ],
            "drawCallback": function( settings ) {
                feather.replace();
            },
        });

        // Init Autonumeric
        AutoNumeric.multiple('.autonumeric', {
            decimalCharacter: ',',
            digitGroupSeparator: '.',
            decimalPlaces: 0,
            minimumValue: 0,
        });

        // Tambah Kalibrasi
        $('#form-tambah-kalibrasi').submit(function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            var url = $(this).attr('action');
            var method = $(this).attr('method');
            $('#btn-submit-kalibrasi').prop('disabled', true);

            $.ajax({
                url: url,
                method: method,
                data: data,
                // processData: false,
                // contentType: false,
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
                    if (res.status == 'success')
                    {
                        $('#modalTambahKalibrasi').modal('hide');
                        $('#form-tambah-kalibrasi')[0].reset();
                        $('#table-kalibrasi').DataTable().ajax.reload(null, false);
                        Swal.fire({
                            title: "Sukses",
                            text: res.message,
                            icon: "success",
                        })
                    }
                    if (res.status == 'error')
                    {
                        Swal.fire({
                            title: "Gagal",
                            text: res.message,
                            icon: "error",
                            // button: "OK",
                        })
                    }
                    $('#btn-submit-kalibrasi').prop('disabled', false);
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                    $('#btn-submit-kalibrasi').prop('disabled', false);
                }
            })
        })

        var id_kalibrasi;
        // View Form Edit Kalibrasi
        $(document).on('click', '.btn-edit-kalibrasi', function(e) {
            // e.preventDefault();
            id_kalibrasi = $(this).data('id');
            $.ajax({
                url: "{{url('pembelian-aset/produk/detail-produk/edit-kalibrasi/')}}" + '/' + id_kalibrasi,
                type: "GET",
                data: {
                    'alat_produk' : $(this).data('value'),
                },
                dataType: "JSON",
                timeout: 60000,
                beforeSend: function() {
                    Swal.fire({
                        title: "Mohon Tunggu",
                        text: "Sedang mengambil data",
                        icon: "info",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        timer: 60000,
                    });
                },
                success: function(data) {
                    Swal.close();
                    var html = '';
                    html += `
                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="tgl_kalibrasi">Tanggal Kalibrasi</label>
                                    <input type="date" name="tgl_kalibrasi" id="tgl_kalibrasi" class="form-control" value="${data.kalibrasi.tgl_kalibrasi}" required>
                                </div>
                            </div>
                        </div>
                    `;
                    if (data.kalibrasi.alat_produk == 'Total Station Laser' || data.kalibrasi.alat_produk == 'Total Station Non Laser' || data.kalibrasi.alat_produk == 'Theodolite')
                    {
                        html += `
                        <h4>Pengecekan ${data.kalibrasi.alat_produk}</h4>
                        <div class="row mt-3">
                            <div class="col-lg-6 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="vertical_angle_before">Vertical Angle Sebelum</label>
                                    <input type="hidden" name="alat_produk" value="${data.kalibrasi.alat_produk}">
                                    <input type="hidden" name="produk_id" value="${data.kalibrasi.produk_id}">
                                    <input type="number" step=".01" name="vertical_angle_before" id="vertical_angle_before" class="form-control" value="${data.kalibrasi.vertical_angle_before}" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="vertical_angle_after">Vertical Angle Sesudah</label>
                                    <input type="number" step=".01" name="vertical_angle_after" id="vertical_angle_after" class="form-control" value="${data.kalibrasi.vertical_angle_after}" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="horizontal_angle_before">Horizontal Angle Before</label>
                                    <input type="number" step=".01" name="horizontal_angle_before" id="horizontal_angle_before" class="form-control" value="${data.kalibrasi.horizontal_angle_before}" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="horizontal_angle_after">Horizontal Angle After</label>
                                    <input type="number" step=".01" name="horizontal_angle_after" id="horizontal_angle_after" class="form-control" value="${data.kalibrasi.horizontal_angle_after}" required>
                                </div>
                            </div>
                        </div>
                        `
                    }

                    if (data.kalibrasi.alat_produk == 'Autolevel')
                    {
                        html += `
                        <h4>Pengecekan dan Penyetelan Autolevel</h4>
                        <div class="row">
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="circular_bubble_standard">Circular Bubble Manufacture Standard</label>
                                    <input type="hidden" name="alat_produk" value=" ${data.kalibrasi.alat_produk} ">
                                    <input type="hidden" name="produk_id" value=" ${data.kalibrasi.produk_id} ">
                                    <input type="text" name="circular_bubble_standard" id="circular_bubble_standard" class="form-control" value="${data.kalibrasi.circular_bubble_standard}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="circular_bubble_before">Circular Bubble Manufacture Before Adjustment</label>
                                    <input type="text" name="circular_bubble_before" id="circular_bubble_before" class="form-control" value="${data.kalibrasi.circular_bubble_before}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="circular_bubble_after">Circular Bubble Manufacture After Adjustment</label>
                                    <input type="text" name="circular_bubble_after" id="circular_bubble_after" class="form-control" value="${data.kalibrasi.circular_bubble_after}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="collimation_horizontal_standard">Collimation of Horizontal LOS Manufacture Standard</label>
                                    <input type="number" step=".01" name="collimation_horizontal_standard" id="collimation_horizontal_standard" class="form-control" value="${data.kalibrasi.collimation_horizontal_standard}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="collimation_horizontal_before">Collimation of Horizontal LOS Before Adjustment</label>
                                    <input type="number" step=".01" name="collimation_horizontal_before" id="collimation_horizontal_before" class="form-control" value="${data.kalibrasi.collimation_horizontal_before}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="collimation_horizontal_after">Collimation of Horizontal LOS After Adjustment</label>
                                    <input type="number" step=".01" name="collimation_horizontal_after" id="collimation_horizontal_after" class="form-control" value="${data.kalibrasi.collimation_horizontal_after}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="compensator_standard">Compensator Manufacture Standard</label>
                                    <input type="number" step=".01" name="compensator_standard" id="compensator_standard" class="form-control" value="${data.kalibrasi.compensator_standard}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="compensator_before">Compensator Before Adjustment</label>
                                    <input type="number" step=".01" name="compensator_before" id="compensator_before" class="form-control" value="${data.kalibrasi.compensator_before}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="compensator_after">Compensator After Adjustment</label>
                                    <input type="number" step=".01" name="compensator_after" id="compensator_after" class="form-control" value="${data.kalibrasi.compensator_after}" required>
                                </div>
                            </div>
                        </div>
                        <h4>Kalibrasi Autolevel</h4>
                        <div class="row mt-3">
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="deviation_angle_standard">Deviation of collimation of angle Manufacture Standard</label>
                                    <input type="number" step=".01" name="deviation_angle_standard" id="deviation_angle_standard" class="form-control" value="${data.kalibrasi.deviation_angle_standard}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="deviation_angle_before">Deviation of collimation of angle Before Adjustment</label>
                                    <input type="number" step=".01" name="deviation_angle_before" id="deviation_angle_before" class="form-control" value="${data.kalibrasi.deviation_angle_before}" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="deviation_angle_after">Deviation of collimation of angle After Adjustment</label>
                                    <input type="number" step=".01" name="deviation_angle_after" id="deviation_angle_after" class="form-control" value="${data.kalibrasi.deviation_angle_after}" required>
                                </div>
                            </div>
                            <div class="col-12 my-3">
                                <div class="form-group">
                                    <label class="form-label" for="uncertainty">Uncertainty</label>
                                    <input type="number" step=".01" name="uncertainty" id="uncertainty" class="form-control" value="${data.kalibrasi.uncertainty}" required>
                                </div>
                            </div>
                        </div>
                        `
                    }
                    $('#modal-title-edit-kalibrasi').html('Edit Data Kalibrasi ' + data.kalibrasi.no_kalibrasi);
                    $('#modal-body-edit-kalibrasi').html(html);
                    // Show Modal
                    // $('#modalEditKalibrasi').show();
                    $('#modalEditKalibrasi').modal('show');
                    // $('#modalEditKalibrasi').modal({backdrop: 'static', keyboard: false, show: true});
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Diambil! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                },
            });
        });

        // Update Kalibrasi
        $(document).on('submit', '#form-edit-kalibrasi', function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            $('#btn-submit-edit-kalibrasi').prop('disabled', true);

            $.ajax({
                url: '{{url("pembelian-aset/produk/detail-produk/update-kalibrasi/")}}' + '/' + id_kalibrasi,
                method: 'PUT',
                data: data,
                // processData: false,
                // contentType: false,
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
                    if (res.status == 'success')
                    {
                        $('#modalEditKalibrasi').modal('hide');
                        $('#form-edit-kalibrasi')[0].reset();
                        $('#table-kalibrasi').DataTable().ajax.reload(null, false);
                        Swal.fire({
                            title: "Sukses",
                            text: res.message,
                            icon: "success",
                        })
                    }
                    if (res.status == 'error')
                    {
                        Swal.fire({
                            title: "Gagal",
                            text: res.message,
                            icon: "error",
                            // button: "OK",
                        })
                    }
                    $('#btn-submit-edit-kalibrasi').prop('disabled', false);
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                    $('#btn-submit-edit-kalibrasi').prop('disabled', false);
                }
            })
        });

        // Tambah Pengeluaran
        $('#form-tambah-pengeluaran').submit(function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            var url = $(this).attr('action');
            var method = $(this).attr('method');
            $('#btn-submit-pengeluaran').prop('disabled', true);

            $.ajax({
                url: url,
                method: method,
                data: data,
                // processData: false,
                // contentType: false,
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
                    if (res.status == 'success')
                    {
                        $('#modalTambahPengeluaran').modal('hide');
                        $('#form-tambah-pengeluaran')[0].reset();
                        $('#table-pengeluaran').DataTable().ajax.reload(null, false);
                        Swal.fire({
                            title: "Sukses",
                            text: res.message,
                            icon: "success",
                        })
                    }
                    if (res.status == 'error')
                    {
                        Swal.fire({
                            title: "Gagal",
                            text: res.message,
                            icon: "error",
                            // button: "OK",
                        })
                    }
                    $('#btn-submit-pengeluaran').prop('disabled', false);
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                    $('#btn-submit-pengeluaran').prop('disabled', false);
                }
            })
        })

        // Edit and Update Pengeluaran
        var id_pengeluaran;
        $(document).on('click', '.btn-edit-pengeluaran', function(e) {
            // e.preventDefault();
            id_pengeluaran = $(this).data('id');
            $.ajax({
                url: "{{url('pembelian-aset/produk/detail-produk/edit-pengeluaran/')}}" + '/' + id_pengeluaran,
                type: "GET",
                dataType: "JSON",
                timeout: 60000,
                beforeSend: function() {
                    Swal.fire({
                        title: "Mohon Tunggu",
                        text: "Sedang mengambil data",
                        icon: "info",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        timer: 60000,
                    });
                },
                success: function(data) {
                    Swal.close();
                    var html = '';

                    html += `
                    <div class="row">
                        <div class="col-lg-6 my-3">
                            <div class="form-group">
                                <label class="form-label" for="keterangan_update">Keterangan</label>
                                <input type="text" name="keterangan" id="keterangan_update" class="form-control" value="${data.pengeluaran.keterangan}" required>
                            </div>
                        </div>
                        <div class="col-lg-6 my-3">
                            <div class="form-group">
                                <label class="form-label" for="tgl_pengeluaran_update">Tanggal Pengeluaran</label>
                                <input type="date" name="tgl_pengeluaran" id="tgl_pengeluaran_update" class="form-control" value="${data.pengeluaran.tgl_pengeluaran}" required>
                            </div>
                        </div>
                        <div class="col-12 my-3">
                            <div class="form-group">
                                <label class="form-label" for="nilai_pengeluaran_update">Nilai Pengeluaran</label>
                                <input type="text" name="nilai_pengeluaran" id="nilai_pengeluaran_update" class="form-control autonumeric" value="${data.pengeluaran.nilai_pengeluaran}" required>
                            </div>
                        </div>
                    </div>
                    `;

                    $('#modal-title-edit-pengeluaran').html('Edit Data Pengeluaran ' + data.pengeluaran.keterangan);
                    $('#modal-body-edit-pengeluaran').html(html);
                    new AutoNumeric('#nilai_pengeluaran_update', {
                        decimalCharacter: ',',
                        digitGroupSeparator: '.',
                        decimalPlaces: 0,
                        minimumValue: 0,
                    });
                    // Show Modal
                    $('#modalEditPengeluaran').modal('show');
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Diambil! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                },
            });
        });
        $(document).on('submit', '#form-edit-pengeluaran', function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            $('#btn-submit-edit-pengeluaran').prop('disabled', true);

            $.ajax({
                url: '{{url("pembelian-aset/produk/detail-produk/update-pengeluaran/")}}' + '/' + id_pengeluaran,
                method: 'PUT',
                data: data,
                // processData: false,
                // contentType: false,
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
                    if (res.status == 'success')
                    {
                        $('#modalEditPengeluaran').modal('hide');
                        $('#form-edit-pengeluaran')[0].reset();
                        $('#table-pengeluaran').DataTable().ajax.reload(null, false);
                        Swal.fire({
                            title: "Sukses",
                            text: res.message,
                            icon: "success",
                        })
                    }
                    if (res.status == 'error')
                    {
                        Swal.fire({
                            title: "Gagal",
                            text: res.message,
                            icon: "error",
                            // button: "OK",
                        })
                    }
                    $('#btn-submit-edit-pengeluaran').prop('disabled', false);
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                    $('#btn-submit-edit-pengeluaran').prop('disabled', false);
                }
            });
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
            dropdownParent: $('#modalTambahKelengkapan'),
        });

        // Tambah Kelengkapan
        $('#form-tambah-kelengkapan').submit(function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            var url = $(this).attr('action');
            var method = $(this).attr('method');
            $('#btn-submit-kelengkapan').prop('disabled', true);

            $.ajax({
                url: url,
                method: method,
                data: data,
                // processData: false,
                // contentType: false,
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
                    if (res.status == 'success')
                    {
                        $('#modalTambahKelengkapan').modal('hide');
                        $('#form-tambah-kelengkapan')[0].reset();
                        $('#table-kelengkapan').DataTable().ajax.reload(null, false);
                        Swal.fire({
                            title: "Sukses",
                            text: res.message,
                            icon: "success",
                        })
                    }
                    if (res.status == 'error')
                    {
                        Swal.fire({
                            title: "Gagal",
                            text: res.message,
                            icon: "error",
                            // button: "OK",
                        })
                    }
                    $('#btn-submit-kelengkapan').prop('disabled', false);
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                    $('#btn-submit-kelengkapan').prop('disabled', false);
                }
            })
        })

        // Edit and Update Kelengkapan
        var id_kelengkapan;
        $(document).on('click', '.btn-edit-kelengkapan', function(e) {
            id_kelengkapan = $(this).data('id');
            $.ajax({
                url: "{{url('pembelian-aset/produk/detail-produk/edit-kelengkapan/')}}" + '/' + id_kelengkapan,
                type: "GET",
                dataType: "JSON",
                timeout: 60000,
                beforeSend: function() {
                    Swal.fire({
                        title: "Mohon Tunggu",
                        text: "Sedang mengambil data",
                        icon: "info",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        timer: 60000,
                    });
                },
                success: function(data) {
                    Swal.close();
                    var html = '';

                    html += `
                    <div class="row">
                        <div class="col-lg-6 col-sm-12 my-3">
                            <div class="form-group">
                                <label for="nama_aksesoris">Aksesoris</label>
                                <input type="hidden" name="aksesoris_id" id="aksesoris_id" value="${data.kelengkapan_produk.aksesoris_id}">
                                <input type="text" name="jumlah_stok" id="nama_aksesoris" class="form-control" value="${data.kelengkapan_produk.nama_aksesoris}" disabled>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-12 my-3">
                            <div class="form-group">
                                <label for="jumlah_stok_edit">Jumlah Stok</label>
                                <input type="number" name="jumlah_stok" id="jumlah_stok_edit" class="form-control" value="${data.kelengkapan_produk.jumlah_stok}" required>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-12 my-3">
                            <div class="form-group">
                                <label for="update_stok">Update Stok</label>
                                <select class="form-select" name="update_stok"
                                    id="update_stok">
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    `;



                    $('#modal-title-edit-kelengkapan').html('Edit Data Kelengkapan ' + data.kelengkapan_produk.nama_aksesoris);
                    $('#modal-body-edit-kelengkapan').html(html);
                    // Show Modal
                    $('#modalEditKelengkapan').modal('show');
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Diambil! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                },
            });
        })
        $(document).on('submit', '#form-edit-kelengkapan', function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            $('#btn-submit-edit-kelengkapan').prop('disabled', true);

            $.ajax({
                url: '{{url("pembelian-aset/produk/detail-produk/update-kelengkapan/")}}' + '/' + id_kelengkapan,
                method: 'PUT',
                data: data,
                // processData: false,
                // contentType: false,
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
                    if (res.status == 'success')
                    {
                        $('#modalEditKelengkapan').modal('hide');
                        $('#form-edit-kelengkapan')[0].reset();
                        $('#table-kelengkapan').DataTable().ajax.reload(null, false);
                        Swal.fire({
                            title: "Sukses",
                            text: res.message,
                            icon: "success",
                        })
                    }
                    if (res.status == 'error')
                    {
                        Swal.fire({
                            title: "Gagal",
                            text: res.message,
                            icon: "error",
                            // button: "OK",
                        })
                    }
                    $('#btn-submit-edit-kelengkapan').prop('disabled', false);
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                    $('#btn-submit-edit-kelengkapan').prop('disabled', false);
                }
            });
        });

        // Delete Kelengkapan
        $(document).on('click', '.btn-delete-kelengkapan', function(e) {
            e.preventDefault();
            id_kelengkapan = $(this).data('id');
            Swal.fire({
                'title': 'Anda Yakin?',
                'text': 'Data yang dihapus tidak dapat dikembalikan!',
                'icon': 'warning',
                'showCancelButton': true,
                'confirmButtonText': 'Hapus',
                'cancelButtonText': 'Batal',
                'allowOutsideClick': false,
            }).then((willDelete) => {
                if (willDelete.isConfirmed == true) {
                    $.ajax({
                        url: '{{url("pembelian-aset/produk/detail-produk/destroy-kelengkapan/")}}' + '/' + id_kelengkapan,
                        method: 'DELETE',
                        timeout: 60000,
                        beforeSend: function() {
                            Swal.fire({
                                title: "Mohon Tunggu",
                                text: "Sedang menghapus data",
                                icon: "info",
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                allowEnterKey: false,
                                timer: 60000,
                            });
                        },
                        success: function(res) {
                            if (res.status == 'success')
                            {
                                $('#table-kelengkapan').DataTable().ajax.reload(null, false);
                                Swal.fire({
                                    title: "Sukses",
                                    text: res.message,
                                    icon: "success",
                                })
                            }
                            if (res.status == 'error')
                            {
                                Swal.fire({
                                    title: "Gagal",
                                    text: res.message,
                                    icon: "error",
                                    // button: "OK",
                                })
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            Swal.fire({
                                title: "Failed!",
                                text: "Data Gagal Dihapus! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                icon: "error",
                                // button: "OK",
                            });
                        }
                    });
                }
                else {
                    Swal.fire('Dibatalkan', 'Data tidak jadi dihapus', 'info');
                }
            })
        });

    });
</script>

@endsection
