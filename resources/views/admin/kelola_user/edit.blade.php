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
                    <a href="{{route('kelola-user.index')}}">Kelola User</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page"> {{ $title }}</li>
            </ol>
        </nav>

        <div class="flex-wrap d-flex justify-content-between align-items-center grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{route('kelola-user.update', $id)}}" id="form-update" method="POST">
            @csrf
            @method('put')
            <div class="row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form User</h5>
                            <div class="my-3 col-12">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="name" class="form-label">
                                                <h6>Nama</h6>
                                            </label>
                                            <input type="text" name="name" id="name"
                                                class="form-control" value="{{$user->name}}" required>
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="username" class="form-label">
                                                <h6>Username</h6>
                                            </label>
                                            <input type="text" name="username" id="username" class="form-control"
                                                value="{{$user->username}}">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="email" class="form-label">
                                                <h6>Email</h6>
                                            </label>
                                            <input type="email" name="email" id="email" class="form-control"
                                                value="{{$user->email}}">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="jabatan" class="form-label">
                                                <h6>Jabatan</h6>
                                            </label>
                                            <input type="text" name="jabatan" id="jabatan" class="form-control"
                                                value="{{$user->jabatan}}" required>
                                        </div>
                                        <div class="my-3 col-12">
                                            <div class="form-group">
                                                <label for="role">
                                                    <h6>Role</h6>
                                                </label>
                                                <select name="role" id="role" class="form-control select2" required>
                                                    <option value="" disabled selected>Pilih Role</option>
                                                    @foreach ($roles as $role)
                                                        @if(isset($user->roleUser))
                                                            <option value="{{ $role->id }}" {{$user->roleUser->role->id == $role->id ? 'selected' : ''}}> {{$role->divisi->nama}} - {{ $role->jabatan }}</option>
                                                        @else
                                                            <option value="{{ $role->id }}"> {{$role->divisi->nama}} - {{ $role->jabatan }}</option>
                                                        @endif
                                                    @endforeach
                                                    {{-- <option value="super_admin">Super Admin</option>
                                                    <option value="finance">Finance</option>
                                                    <option value="admin">Admin</option> --}}
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12" id="form-customer">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-right col-lg-12">
                    <button class="btn btn-primary" button style="float: right" id="btn-submit" type="submit">Update Data</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#role').select2({
                placeholder: 'Pilih Role',
            });

            $('#form-update').submit(function(e) {
                e.preventDefault();
                $('#btn-submit').prop('disabled', true);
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
                            }).then(() => {
                                window.location.href = "{{ route('kelola-user.index') }}"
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
        })
    </script>
@endsection
