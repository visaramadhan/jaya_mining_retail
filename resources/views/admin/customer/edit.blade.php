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
                <li class="breadcrumb-item active">
                    <a href="{{ route('customer.index') }}">Daftar Customer</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('customer.update', $customer->id) }}" id="form-update" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Customer</h5>
                            <div class="col-12" id="form-customer">
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="nama_customer">
                                            <h6>Nama Customer*</h6>
                                        </label>
                                        <input type="text" name="nama_customer" id="nama_customer"
                                            class="form-control" value="{{ $customer->nama_customer }}" required>
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="tipe_identitas">
                                            <h6>Tipe Identitas</h6>
                                        </label>
                                        <input type="text" name="tipe_identitas" id="tipe_identitas"
                                            class="form-control" value="{{ $customer->tipe_identitas }}">
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="no_identitas">
                                            <h6>Nomor Identitas</h6>
                                        </label>
                                        <input type="text" name="no_identitas" id="no_identitas"
                                            class="form-control" value="{{ $customer->no_identitas }}">
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="tgl_lahir">
                                            <h6>Tanggal Lahir</h6>
                                        </label>
                                        <input type="date" name="tgl_lahir" id="tgl_lahir"
                                            class="form-control" value="{{ $customer->tgl_lahir }}" required>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="no_hp_customer">
                                            <h6>Nomor HP Customer*</h6>
                                        </label>
                                        <input type="tel" name="no_hp_customer" id="no_hp_customer"
                                            class="form-control" value="{{ $customer->no_hp_customer }}" required>
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="alamat_customer">
                                            <h6>Alamat Customer*</h6>
                                        </label>
                                        <textarea class="form-control" name="alamat_customer" id="alamat_customer">{{ $customer->alamat_customer }}</textarea>
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="email_customer">
                                            <h6>Email Customer</h6>
                                        </label>
                                        <input type="email" name="email_customer" id="email_customer"
                                            class="form-control" value="{{ $customer->email_customer }}">
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="nama_perusahaan">
                                            <h6>Nama Perusahaan</h6>
                                        </label>
                                        <input type="text" name="nama_perusahaan" id="nama_perusahaan"
                                            class="form-control" value=" {{$customer->nama_perusahaan}} ">
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="grade_customer">
                                            <h6>Grade Customer</h6>
                                        </label>
                                        <select name="grade_customer" id="grade_customer" class="form-control select2">
                                            <option value="" disabled selected>Pilih Grade Customer</option>
                                            <option value="A" {{$customer->grade_customer == 'A' ? 'selected' : ''}} >Grade A</option>
                                            <option value="B" {{$customer->grade_customer == 'B' ? 'selected' : ''}} >Grade B</option>
                                            <option value="C" {{$customer->grade_customer == 'C' ? 'selected' : ''}} >Grade C</option>
                                            <option value="Mitra" {{$customer->grade_customer == 'Mitra' ? 'selected' : ''}} >Grade Mitra</option>
                                        </select>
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
        </form>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sortablejs/Sortable.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/image-uploader/image-uploader.js') }}"></script>
    <script>
        $(document).ready(function() {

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
                            })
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
