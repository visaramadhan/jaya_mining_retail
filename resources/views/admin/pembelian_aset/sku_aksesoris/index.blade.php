@extends('admin.layouts.global')
@section('style')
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
                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    + Tambah Data {{ $title }}
                </button>
            </div>
        </div>
        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">{{ $title }}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table id="table" class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>SKU</th>
                                        <th>Nama Aksesoris</th>
                                        <th>Keterangan</th>
                                        <th>Dibuat Oleh</th>
                                        <th>Diupdate Oleh</th>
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

    <!-- Modal Tambah -->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalTambah">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                        {{-- <span aria-hidden="true">&times;</span> --}}
                    </button>
                </div>
                <form action="{{ route('sku-aksesoris.store') }}" method="post" id="form-tambah" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="sku">
                                        <h6>SKU</h6>
                                    </label>
                                    <input type="text" name="sku" id="sku"
                                        class="form-control" value="" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="nama_aksesoris">
                                        <h6>Aksesoris</h6>
                                    </label>
                                    <input type="text" name="nama_aksesoris" id="nama_aksesoris"
                                        class="form-control" value="" required>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <div class="form-group">
                                    <label for="keterangan">
                                        <h6>Keterangan</h6>
                                    </label>
                                    <input type="text" name="keterangan" id="keterangan"
                                        class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <div class="form-group">
                                    <label for="upload_foto_aksesoris">
                                        <h6>Upload Foto Aksesoris</h6>
                                    </label>
                                    <div id="upload_foto_aksesoris" style="padding-top: .5rem;"></div>
                                    {{-- <input type="file" name="upload_foto_produk" id="upload_foto_produk" class="form-control" required multiple  accept="image/png, image/jpeg"> --}}
                                </div>
                            </div>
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
        <div class="modal-dialog modal-xl" role="document">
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
<script src="{{asset('assets/vendors/image-uploader/image-uploader.js')}}"></script>
<script>
    $(document).ready(function() {
        $('#table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{route('sku-aksesoris.data')}}"
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'sku', name: 'sku', className: 'text-center'},
                {data: 'nama_aksesoris', name: 'nama_aksesoris', className: 'text-center'},
                {data: 'keterangan', name: 'keterangan', className: 'text-center'},
                {data: 'created_by', name: 'created_by', className: 'text-center'},
                {data: 'updated_by', name: 'updated_by', className: 'text-center'},
                {data: 'aksi', name: 'aksi', className: 'text-center', orderable: false, searchable: false},
            ]
        });
        $('#upload_foto_aksesoris').imageUploader();
        // Tambah Data
        $('#form-tambah').submit(function(e) {
            e.preventDefault();
            $('#btn-submit').prop('disabled', true);
            var formData = new FormData(this);
            $.ajax({
                url: "{{route('sku-aksesoris.store')}}",
                method: "POST",
                data: formData,
                timeout: 60000,
                processData: false,
                contentType: false,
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
                url: "{{url('pembelian-aset/sku-aksesoris')}}" + '/' + id + "/edit",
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
                    $('#modal-title-edit').text('Edit Data ' + res.data.nama_aksesoris);

                    var html = `
                        <div class="row">
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="sku_edit">
                                        <h6>SKU</h6>
                                    </label>
                                    <input type="text" name="sku" id="sku_edit"
                                        class="form-control" value="${res.data.sku}" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="nama_aksesoris">
                                        <h6>Aksesoris</h6>
                                    </label>
                                    <input type="text" name="nama_aksesoris" id="nama_aksesoris"_edit
                                        class="form-control" value="${res.data.nama_aksesoris}" required>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <div class="form-group">
                                    <label for="keterangan_edit">
                                        <h6>Keterangan</h6>
                                    </label>
                                    <input type="text" name="keterangan" id="keterangan_edit"
                                        class="form-control" value="${res.data.keterangan}">
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <div class="form-group">
                                    <label for="upload_foto_aksesoris">
                                        <h6>Upload Foto Aksesoris</h6>
                                    </label>
                                    <div id="upload_foto_aksesoris_edit" style="padding-top: .5rem;"></div>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <h5>Daftar Foto</h5>
                                <div class="row" id="image-preview">
                                    `;

                    // Buat Foto
                    for (let i=0; i<res.foto_aksesoris.length; i++)
                    {
                        html += `
                                    <div class="col-lg-3">
                                        <div class="my-3 daftar-foto">
                                                <img src="{{asset('storage/foto_aksesoris')}}` + '/' + res.foto_aksesoris[i].nama_file + `" alt="image" class="img-fluid" style="width: 300px;"> <br>
                                                <button type="button" class="btn btn-danger btn-sm btn-block btn-hapus-foto mt-2" data-id="` + res.foto_aksesoris[i].id + `"><i class="fas fa-trash"></i> Hapus Foto</button>
                                        </div>
                                    </div>`;
                        $('#image-preview').append(html);
                    }

                    html += `
                                </div>
                            </div>
                        </div>
                    `;

                    $('#modal-body-edit').html(html);
                    $('#upload_foto_aksesoris_edit').imageUploader();
                    $('#modalEdit').modal('show');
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
            let formData = new FormData(this);
            formData.append('_method', 'PUT');
            $.ajax({
                url: "{{url('pembelian-aset/sku-aksesoris')}}" + '/' + id,
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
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

        $(document).on('click', '.btn-hapus-foto', function() {
            var id_foto = $(this).data('id');
            Swal.fire({
                title: "Hapus Foto",
                text: "Apakah foto ini akan dihapus?",
                icon: "warning",
                'title': 'Anda Yakin?',
                'text': 'Data yang dihapus tidak dapat dikembalikan!',
                'icon': 'warning',
                'showCancelButton': true,
                'confirmButtonText': 'Hapus',
                'cancelButtonText': 'Batal',
                'allowOutsideClick': false,
            }).then((willDelete) => {
                if (willDelete) {
                    $(this).closest('.daftar-foto').remove();
                    $.ajax({
                        url: "{{url('pembelian-aset/sku-aksesoris')}}" + '/' + id_foto + "/destroy-foto",
                        type: "DELETE",
                        dataType: "JSON",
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
                        timeout: 60000,
                        success: function(res) {
                            if (res.status == 'success')
                            {
                                Swal.fire({
                                    title: "Sukses",
                                    text: res.message,
                                    icon: "success",
                                    // button: "OK",
                                })
                                var html = '';
                                $('#image-preview').html(html);
                                if (res.foto_aksesoris != null)
                                {
                                    var i;
                                    for (i = 0; i < res.foto_aksesoris.length; i++)
                                    {
                                        var html = `
                                                <div class="col-lg-3">
                                                    <div class="my-3 daftar-foto">
                                                            <img src="{{asset('storage/foto_aksesoris')}}` + '/' + res.foto_aksesoris[i].nama_file + `" alt="image" class="img-fluid" style="width: 300px;"> <br>
                                                            <button type="button" class="btn btn-danger btn-sm btn-block btn-hapus-foto mt-2" data-id="` + res.foto_aksesoris[i].id + `"><i class="fas fa-trash"></i> Hapus Foto</button>
                                                    </div>
                                                </div>`;
                                        $('#image-preview').append(html);
                                    }
                                }
                                // $('.btn-update').click();
                            }
                            if (data.status == 'error')
                            {
                                Swal.fire({
                                    title: "Error",
                                    text: data.message,
                                    icon: "error",
                                    // button: "OK",
                                })
                            }
                        }
                    })
                }
                else {
                    swal({
                        title: "Foto tidak dihapus",
                        icon: "info",
                        button: "OK",
                    })
                }
            });
        })
    });
</script>

@endsection
