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
        <div class="row">
            <div class="col-lg-7 col-sm-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('profile.update', auth()->user()->id) }}" id="form-update" method="POST">
                            @csrf
                            <h5 class="mb-3">Edit Profil</h5>
                            <div class="col-12" id="form-edit-profil">
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="name">
                                            <h6>Nama</h6>
                                        </label>
                                        <input type="text" name="name" id="name"
                                            class="form-control" value="{{ auth()->user()->name }}" required>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="username">
                                            <h6>Username</h6>
                                        </label>
                                        <input type="text" name="username" id="username"
                                            class="form-control" value="{{ auth()->user()->username }}" required>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="email">
                                            <h6>Email</h6>
                                        </label>
                                        <input type="email" name="email" id="email"
                                            class="form-control" value="{{ auth()->user()->email }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 text-right">
                                <input class="btn btn-primary" id="btn-update-profile" style="float: right" type="submit" value="Update Profile">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-sm-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('profile.update-password', auth()->user()->id) }}" id="form-update-password" method="POST">
                            @csrf
                            <h5 class="mb-3">Ubah Password</h5>
                            <div class="col-12" id="form-edit-profil">
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="password_lama">
                                            <h6>Password Lama</h6>
                                        </label>
                                        <input type="password" name="password_lama" id="password_lama"
                                            class="form-control" value="" required>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="password_baru">
                                            <h6>Password Baru</h6>
                                        </label>
                                        <input type="password" name="password_baru" id="password_baru"
                                            class="form-control" value="" required>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="konfirmasi_password_baru">
                                            <h6>Konfirmasi Password Baru</h6>
                                        </label>
                                        <input type="password" name="konfirmasi_password_baru" id="konfirmasi_password_baru"
                                            class="form-control" value="" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 text-right">
                                <input class="btn btn-primary" id="btn-update-password" style="float: right" type="submit" value="Update Password">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sortablejs/Sortable.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/image-uploader/image-uploader.js') }}"></script>
    <script>
        $(document).ready(function() {

            // Update Profile
            $('#form-update').submit(function(e) {
                e.preventDefault();
                $('#btn-update-profile').prop('disabled', true);
                $.ajax({
                    url: $(this).attr('action'),
                    method: "PUT",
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
                                text: res.message,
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
                        $('#btn-update-profile').prop('disabled', false);
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        Swal.fire({
                            title: "Failed!",
                            text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                            icon: "error",
                            // button: "OK",
                        });
                        $('#btn-update-profile').prop('disabled', false);
                    }
                });
            })

            // Update Password
            $('#form-update-password').submit(function(e) {
                e.preventDefault();
                $('#btn-update-password').prop('disabled', true);
                $.ajax({
                    url: $(this).attr('action'),
                    method: "PUT",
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
                                text: res.message,
                                icon: "success",
                            })
                            // Logout
                            setTimeout(function() {
                                window.location.href = "{{ route('logout') }}";
                            }, 1500);
                        }
                        if (res.status == 'error') {
                            Swal.fire({
                                title: "Gagal",
                                text: res.message,
                                icon: "error",
                                // button: "OK",
                            })
                        }
                        $('#btn-update-password').prop('disabled', false);
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        Swal.fire({
                            title: "Failed!",
                            text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                            icon: "error",
                            // button: "OK",
                        });
                        $('#btn-update-password').prop('disabled', false);
                    }
                });
            })
        });
    </script>
@endsection
