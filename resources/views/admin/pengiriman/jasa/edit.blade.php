@extends('admin.layouts.global')

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
@endsection

@section('content')
<div class="page-content">
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pengiriman.jasa.index') }}">Pengiriman</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Pengiriman Jasa</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('pengiriman.jasa.update', $pengirimanJasa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="jual_id" class="form-label">ID Jual</label>
                        <input type="text" class="form-control" id="jual_id" name="jual_id" value="{{ old('jual_id', $pengirimanJasa->jual_id) }}" readonly>
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="nama_kurir" class="form-label">Nama Kurir</label>
                        <input type="text" class="form-control" id="nama_kurir" name="nama_kurir" value="{{ old('nama_kurir', $pengirimanJasa->nama_kurir) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="nomor_resi" class="form-label">Nomor Resi</label>
                        <input type="text" class="form-control" id="nomor_resi" name="nomor_resi" value="{{ old('nomor_resi', $pengirimanJasa->nomor_resi) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="tanggal_pengiriman" class="form-label">Tanggal Pengiriman</label>
                        <input type="date" class="form-control" id="tanggal_pengiriman" name="tanggal_pengiriman" value="{{ old('tanggal_pengiriman', $pengirimanJasa->tanggal_pengiriman) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="berat" class="form-label">Berat (KG)</label>
                        <input type="number" class="form-control" id="berat" name="berat" value="{{ old('berat', $pengirimanJasa->berat) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="jumlah_koli" class="form-label">Jumlah Koli</label>
                        <input type="number" class="form-control" id="jumlah_koli" name="jumlah_koli" value="{{ old('jumlah_koli', $pengirimanJasa->jumlah_koli) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="estimasi_perkiraan" class="form-label">Estimasi Perkiraan (Hari)</label>
                        <input type="number" class="form-control" id="estimasi_perkiraan" name="estimasi_perkiraan" value="{{ old('estimasi_perkiraan', $pengirimanJasa->estimasi_perkiraan) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga', $pengirimanJasa->harga) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="jumlah_hari" class="form-label">Jumlah Hari</label>
                        <input type="number" class="form-control" id="jumlah_hari" name="jumlah_hari" value="{{ old('jumlah_hari', $pengirimanJasa->jumlah_hari) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="lokasi_tujuan" class="form-label">Lokasi Tujuan</label>
                        <input type="text" class="form-control" id="lokasi_tujuan" name="lokasi_tujuan" value="{{ old('lokasi_tujuan', $pengirimanJasa->lokasi_tujuan) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="provinsi_tujuan" class="form-label">Provinsi Tujuan</label>
                        <input type="text" class="form-control" id="provinsi_tujuan" name="provinsi_tujuan" value="{{ old('provinsi_tujuan', $pengirimanJasa->provinsi_tujuan) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" value="{{ old('keterangan', $pengirimanJasa->keterangan) }}">
                    </div>

                    <div class="col-lg-6 col-sm-12  mb-3">
                        <label for="status_pengiriman" class="form-label">Status Pengiriman</label>
                        <select name="status_pengiriman" id="status_pengiriman" class="form-select select2">
                            <option value="0" {{ old('status_pengiriman', $pengirimanJasa->status_pengiriman) == 0 ? 'selected' : '' }}>Diproses</option>
                            <option value="1" {{ old('status_pengiriman', $pengirimanJasa->status_pengiriman) == 1 ? 'selected' : '' }}>Dikemas</option>
                            <option value="2" {{ old('status_pengiriman', $pengirimanJasa->status_pengiriman) == 2 ? 'selected' : '' }}>Diserahkan ke Kurir</option>
                            <option value="3" {{ old('status_pengiriman', $pengirimanJasa->status_pengiriman) == 3 ? 'selected' : '' }}>Dalam Perjalanan</option>
                            <option value="4" {{ old('status_pengiriman', $pengirimanJasa->status_pengiriman) == 4 ? 'selected' : '' }}>Diterima</option>
                            <option value="5" {{ old('status_pengiriman', $pengirimanJasa->status_pengiriman) == 5 ? 'selected' : '' }}>Cancel</option>
                            <option value="6" {{ old('status_pengiriman', $pengirimanJasa->status_pengiriman) == 6 ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="7" {{ old('status_pengiriman', $pengirimanJasa->status_pengiriman) == 7 ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('pengiriman.jasa.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
<script>
    $(document).ready(function () {
        $('.select2').select2();
    });
</script>
@endsection
