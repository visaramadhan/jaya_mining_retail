@extends('admin.layouts.global')

@section('style')
    <link rel="stylesheet" href="{{asset('assets/vendors/select2/select2.min.css')}}">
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
                <li class="breadcrumb-item active" aria-current="page">Tipe Produk</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">Tipe Produk</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    + Tambah Data Tipe
                </button>
            </div>
        </div>
        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar Tipe Produk</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table id="table" class="table">
                                <thead>
                                    <tr>
                                        <th style="width: 3%;">No</th>
                                        <th class="text-center">Alat</th>
                                        <th class="text-center">Brand</th>
                                        <th class="text-center">Tipe</th>
                                        <th style="width: 10%;">Aksi</th>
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

    <!-- Modal Tambah -->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalTambah">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                        {{-- <span aria-hidden="true">&times;</span> --}}
                    </button>
                </div>
                <form action="{{ route('tipe-produk.store') }}" method="post" id="form-tambah" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="alat_produk_id">
                                <h6>Alat</h6>
                            </label>
                            <select name="alat_produk_id" id="alat_produk_id" class="form-select" data-width="100%" required>
                                <option value="" disabled selected>Pilih Alat</option>
                            </select>
                        </div>
                        <div class="form-group mt-3">
                            <label for="brand_produk_id">
                                <h6>Brand</h6>
                            </label>
                            <select name="brand_produk_id" id="brand_produk_id" class="form-select" data-width="100%" required>
                                <option value="" disabled selected>Pilih Brand</option>
                            </select>
                        </div>
                        <div class="form-group mt-3">
                            <label for="tipe">
                                <h6>Tipe</h6>
                            </label>
                            <input type="text" name="tipe" id="tipe" class="form-control" value="" required>
                        </div>
                        <div class="form-group mt-3">
                            <label for="brosur">
                                <h6>Upload Brosur</h6>
                            </label>
                            <input type="file" name="brosur" id="brosur" class="form-control" value="" accept="application/pdf">
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit">Tambah Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Edit-->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalEdit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title-edit"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="form-update" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body" id="modal-body-edit">

                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit-edit">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')

<script src="{{asset('assets/vendors/select2/select2.min.js')}}"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{route('tipe-produk.data')}}"
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'alat', name: 'alat', className: 'text-center'},
                { data: 'brand', name: 'brand', className: 'text-center'},
                { data: 'tipe', name: 'tipe', className: 'text-center'},
                { data: 'aksi', name: 'aksi' },
            ],
            "drawCallback": function() {
                feather.replace();
            },
        });

        // Init Select 2
        $('#alat_produk_id').select2({
            placeholder: 'Pilih Alat',
            // Ajax Get Data Alat Produk
            ajax: {
                url: "{{route('select2.data_alat_produk')}}",
                dataType: 'json',
                type: 'GET',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                text: item.alat,
                                id: item.id
                            }
                        })
                    }
                },
            },
            dropdownParent: $('#modalTambah')
        });

        $('#brand_produk_id').select2({
            placeholder: 'Pilih Brand',
            // Ajax Get Data Brand Produk
            ajax: {
                url: "{{route('select2.data_brand_produk')}}",
                dataType: 'json',
                type: 'GET',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                text: item.brand,
                                id: item.id
                            }
                        })
                    }
                },
            },
            dropdownParent: $('#modalTambah')
        })

        // Tambah Data
        $('#form-tambah').submit(function(e) {
            e.preventDefault();
            $('#btn-submit').prop('disabled', true);
            var formData = new FormData(this);
            $.ajax({
                url: "{{route('tipe-produk.store')}}",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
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
                        $('#modalTambah').modal('hide');
                        $('#form-tambah')[0].reset();
                        $('#table').DataTable().ajax.reload(null, false);
                        Swal.fire({
                            title: "Sukses",
                            text: "Data berhasil ditambah",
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

        // Deklarasi ID
        var id;

        $(document).on('click', '.btn-edit', function(e) {
            e.preventDefault();
            id = $(this).data('id');

            $.ajax({
                url: "{{url('pembelian-aset/tipe-produk')}}" + '/' + id + "/edit",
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
                success: function(res) {
                    Swal.close();
                    $('#modal-title-edit').text('Edit Data ' + res.data.tipe);

                    var html = `
                        <div class="form-group">
                            <label for="alat_produk_id_edit">
                                <h6>Alat</h6>
                            </label>
                            <select name="alat_produk_id" id="alat_produk_id_edit" class="form-select" data-width="100%" required>
                                <option value="" disabled selected>Pilih Alat</option>
                            </select>
                        </div>
                        <div class="form-group mt-3">
                            <label for="brand_produk_id_edit">
                                <h6>Brand</h6>
                            </label>
                            <select name="brand_produk_id" id="brand_produk_id_edit" class="form-select" data-width="100%" required>
                                <option value="" disabled selected>Pilih Brand</option>
                            </select>
                        </div>
                        <div class="form-group mt-3">
                            <label for="tipe_edit">
                                <h6>Tipe</h6>
                            </label>
                            <input type="text" name="tipe" id="tipe_edit" class="form-control" value="${res.data.tipe}" required>
                        </div>
                        <div class="form-group mt-3">
                            <label for="brosur">
                                <h6>Upload Brosur*</h6>
                            </label>
                            <input type="file" name="brosur" id="brosur" class="form-control" value="" accept="application/pdf">
                            <small class="text-danger">*Mengupload brosur yang baru akan menghapus brosur yang lama!</small>
                        </div>
                    `;

                    $('#modal-body-edit').html(html);
                    $('#modalEdit').modal('show');

                    // Init Select 2
                    $('#alat_produk_id_edit').select2({
                        placeholder: 'Pilih Alat',
                        // Ajax Get Data Alat Produk
                        ajax: {
                            url: "{{route('select2.data_alat_produk')}}",
                            dataType: 'json',
                            type: 'GET',
                            delay: 250,
                            processResults: function(data) {
                                return {
                                    results: $.map(data, function(item) {
                                        return {
                                            text: item.alat,
                                            id: item.id
                                        }
                                    })
                                }
                            },
                        },
                        dropdownParent: $('#modalEdit')
                    });

                    $('#brand_produk_id_edit').select2({
                        placeholder: 'Pilih Brand',
                        // Ajax Get Data Brand Produk
                        ajax: {
                            url: "{{route('select2.data_brand_produk')}}",
                            dataType: 'json',
                            type: 'GET',
                            delay: 250,
                            processResults: function(data) {
                                return {
                                    results: $.map(data, function(item) {
                                        return {
                                            text: item.brand,
                                            id: item.id
                                        }
                                    })
                                }
                            },
                        },
                        dropdownParent: $('#modalEdit')
                    });

                    // Set Value Select 2
                    $('#alat_produk_id_edit').select2('trigger', 'select', {
                        data: { id: res.data.alat_produk_id, text: res.data.alat }
                    });
                    $('#brand_produk_id_edit').select2('trigger', 'select', {
                        data: { id: res.data.brand_produk_id, text: res.data.brand }
                    });
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Diambil! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                }
            })
        });

        // Update Data
        $('#form-update').submit(function(e) {
            e.preventDefault();
            $('#btn-submit-edit').prop('disabled', true);
            var formData = new FormData(this);
            formData.append('_method', 'PUT');
            $.ajax({
                url: "{{url('pembelian-aset/tipe-produk')}}" + '/' + id,
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                timeout: 300000,
                beforeSend: function() {
                    Swal.fire({
                        title: "Mohon Tunggu",
                        text: "Sedang mengirim data",
                        icon: "info",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        timer: 300000,
                    });
                },
                success: function(res) {
                    if (res.status == 'success')
                    {
                        $('#modalEdit').modal('hide');
                        $('#form-update')[0].reset();
                        $('#table').DataTable().ajax.reload(null, false);
                        Swal.fire({
                            title: "Sukses",
                            text: "Data berhasil diubah",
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
                    $('#btn-submit-edit').prop('disabled', false);
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        // button: "OK",
                    });
                    $('#btn-submit-edit').prop('disabled', false);
                }
            });
        })
    });
</script>

@endsection
