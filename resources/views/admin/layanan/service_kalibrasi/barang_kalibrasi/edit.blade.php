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
                    <a href="{{ route('service-kalibrasi.barang-kalibrasi.index', $status_pkp) }}">Daftar Barang Kalibrasi</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('service-kalibrasi.barang-kalibrasi.update', $group_barang_kalibrasi->id) }}" id="form-update" method="POST">
            @csrf
            @method('PUT')
            <div class = "row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Service {{$title}}</h5>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                        <label for="kategori">
                                            <h6>Kategori</h6>
                                        </label>
                                        <input type="text" name="kategori" id="kategori" class="form-control" disabled
                                            value="{{ $group_barang_kalibrasi->kategori_text }}">
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                        <label for="serial_number">
                                            <h6>Serial Number</h6>
                                        </label>
                                        <input type="text" name="serial_number" id="serial_number" class="form-control"
                                            value="{{ $group_barang_kalibrasi->serial_number }}" required>
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                        <label for="tipe">
                                            <h6>Tipe</h6>
                                        </label>
                                        <input type="text" name="tipe" id="tipe" class="form-control" readonly
                                            value="{{ $group_barang_kalibrasi->tipe }}">
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                        <label for="brand">
                                            <h6>Brand</h6>
                                        </label>
                                        <input type="text" name="brand" id="brand" class="form-control"
                                            value="{{ $group_barang_kalibrasi->brand }}" required>
                                        <small class="text-danger">*Wajib diisi</small>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 my-3">
                                        <label for="harga">
                                            <h6>Harga</h6>
                                        </label>
                                        <input type="text" name="harga" id="harga" class="form-control"
                                            value="{{ $group_barang_kalibrasi->harga }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if($group_barang_kalibrasi->kategori == 'autolevel' || $group_barang_kalibrasi->kategori == 'theodolite' || $group_barang_kalibrasi->kategori == 'total_station')
                    <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                @if($group_barang_kalibrasi->kategori == 'total_station' || $group_barang_kalibrasi->kategori == 'theodolite')
                                    <h5 class="mb-3">Pengecekan {{$group_barang_kalibrasi->kategori_text}}</h5>
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                                <label for="vertical_angle_before">Vertical Angle Sebelum</label>
                                                <input type="number" step=".01" name="vertical_angle_before"
                                                    id="vertical_angle_before" class="form-control"
                                                    value="{{ $kalibrasi != null ? $kalibrasi->vertical_angle_before : '' }}" required>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                                <label for="vertical_angle_after">Vertical Angle Sesudah</label>
                                                <input type="number" step=".01" name="vertical_angle_after"
                                                    id="vertical_angle_after" class="form-control"
                                                    value="{{ $kalibrasi != null ? $kalibrasi->vertical_angle_after : '' }}" required>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                                <label for="horizontal_angle_before">Horizontal Angle Sebelum</label>
                                                <input type="number" step=".01" name="horizontal_angle_before"
                                                    id="horizontal_angle_before" class="form-control"
                                                    value="{{ $kalibrasi != null ? $kalibrasi->horizontal_angle_before : ''}}" required>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12 my-3">
                                                <label for="horizontal_angle_after">Horizontal Angle Sesudah</label>
                                                <input type="number" step=".01" name="horizontal_angle_after"
                                                    id="horizontal_angle_after" class="form-control"
                                                    value="{{ $kalibrasi != null ? $kalibrasi->horizontal_angle_after : ''}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    @elseif($group_barang_kalibrasi->kategori == 'autolevel')
                                        <h5 class="mb-3">Pengecekan dan Penyetelan {{$group_barang_kalibrasi->kategori_text}}</h5>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="circular_bubble_standard">Circular Bubble Manufacture Standard</label>
                                                    <input type="text" step=".01" name="circular_bubble_standard"
                                                        id="circular_bubble_standard" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->circular_bubble_standard : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="circular_bubble_before">Circular Bubble Manufacture Before Adjustment</label>
                                                    <input type="text" step=".01" name="circular_bubble_before"
                                                        id="circular_bubble_before" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->circular_bubble_before : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="circular_bubble_after">Circular Bubble Manufacture After Adjustment</label>
                                                    <input type="text" step=".01" name="circular_bubble_after"
                                                        id="circular_bubble_after" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->circular_bubble_after : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="collimation_horizontal_standard">Collimation of Horizontal LOS Standard</label>
                                                    <input type="number" step=".01" name="collimation_horizontal_standard"
                                                        id="collimation_horizontal_standard" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->collimation_horizontal_standard : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="collimation_horizontal_before">Collimation of Horizontal LOS Before Adjustment</label>
                                                    <input type="number" step=".01" name="collimation_horizontal_before"
                                                        id="collimation_horizontal_before" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->collimation_horizontal_before : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="collimation_horizontal_after">Collimation of Horizontal LOS After Adjustment</label>
                                                    <input type="number" step=".01" name="collimation_horizontal_after"
                                                        id="collimation_horizontal_after" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->collimation_horizontal_after : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="compensator_standard">Compensator Standard</label>
                                                    <input type="number" step=".01" name="compensator_standard"
                                                        id="compensator_standard" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->compensator_standard : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="compensator_before">Compensator Before Adjustment</label>
                                                    <input type="number" step=".01" name="compensator_before"
                                                        id="compensator_before" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->compensator_before : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="compensator_after">Compensator After Adjustment</label>
                                                    <input type="number" step=".01" name="compensator_after"
                                                        id="compensator_after" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->compensator_after : '' }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <h5 class="my-3">Kalibrasi {{$group_barang_kalibrasi->kategori_text}}</h5>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="deviation_angle_standard">Deviation of collimation of angle Manufacture Standard</label>
                                                    <input type="number" step=".01" name="deviation_angle_standard"
                                                        id="deviation_angle_standard" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->deviation_angle_standard : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="deviation_angle_before">Deviation of collimation of angle Manufacture Before Adjustment</label>
                                                    <input type="number" step=".01" name="deviation_angle_before"
                                                        id="deviation_angle_before" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->deviation_angle_before : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="deviation_angle_after">Deviation of collimation of angle Manufacture After Adjustment</label>
                                                    <input type="number" step=".01" name="deviation_angle_after"
                                                        id="deviation_angle_after" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->deviation_angle_after : '' }}" required>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 my-3">
                                                    <label for="uncertainty">Uncertainty</label>
                                                    <input type="number" step=".01" name="uncertainty"
                                                        id="uncertainty" class="form-control"
                                                        value="{{ $kalibrasi != null ? $kalibrasi->uncertainty : '' }}" required>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                            </div>
                        </div>
                    </div>
                @endif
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
                            // timer: 60000,
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            timerProgressBar: true,
                        });
                    },
                    success: function(res) {
                        if (res.status == 'success') {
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
