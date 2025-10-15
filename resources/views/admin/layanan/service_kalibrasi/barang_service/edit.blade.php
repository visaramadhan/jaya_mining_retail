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
                    <a href="#">Layanan</a>
                </li>
                <li class="breadcrumb-item active">
                    <a href="{{ route('service-kalibrasi.barang-service.index', $status_pkp) }}">Daftar Barang Service</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('service-kalibrasi.barang-service.update', $group_barang_service->id) }}" id="form-update" method="POST">
            @csrf
            @method('PUT')
            <div class = "row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Service {{$title}}</h5>
                            <div class="col-12" id="form-customer">
                                <div class="row">
                                    <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                        <label for="kategori">
                                            <h6>Kategori</h6>
                                        </label>
                                        <input type="text" name="kategori" id="kategori" class="form-control" disabled
                                            value="{{ $group_barang_service->kategori }}">
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                        <label for="serial_number">
                                            <h6>Serial Number</h6>
                                        </label>
                                        <input type="text" name="serial_number" id="serial_number" class="form-control"
                                            value="{{ $group_barang_service->serial_number }}" required>
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                        <label for="tipe">
                                            <h6>Tipe</h6>
                                        </label>
                                        <input type="text" name="tipe" id="tipe" class="form-control" readonly
                                            value="{{ $group_barang_service->tipe }}">
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                        <label for="brand">
                                            <h6>Brand</h6>
                                        </label>
                                        <input type="text" name="brand" id="brand" class="form-control"
                                            value="{{ $group_barang_service->brand }}" required>
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 my-3">
                                        <label for="detail_service">
                                            <h6>Detail Service</h6>
                                        </label>
                                        <input type="text" name="detail_service" id="detail_service" class="form-control"
                                            value="{{ $group_barang_service->detail_service }}" required>
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 my-3">
                                        <label for="harga">
                                            <h6>Harga</h6>
                                        </label>
                                        <input type="text" name="harga" id="harga" class="form-control"
                                            value="{{ $group_barang_service->harga }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 text-right">
                    <button class="btn btn-primary" button style="float: right" id="btn-submit" type="submit">Update
                        Data</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sortablejs/Sortable.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Update Data
            // harga autonumeric
            var harga = new AutoNumeric('#harga', {
                decimalCharacter: ',',
                digitGroupSeparator: '.',
                decimalPlaces: 0,
                minimumValue: 0,
            });
            $('#form-update').submit(function(e) {
                e.preventDefault();
                var data = $(this).serializeArray();
                // // console.log(data);
                // var order = listItemSortable.toArray();
                // console.log(order);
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
                            // timer: 60000,
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            timerProgressBar: true,
                        });
                    },
                    success: function(res) {
                        if (res.status == 'success') {
                            $('#form-update')[0].reset();
                            $('#table').DataTable().ajax.reload(null, false);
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
