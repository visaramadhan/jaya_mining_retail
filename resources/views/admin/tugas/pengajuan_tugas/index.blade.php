@extends('admin.layouts.global')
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
                <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{$title}}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">

                {{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    + Tambah {{$title}}
                </button> --}}
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    {{-- <div class="card-body">
                        <h6 class="card-title">Daftar Kategori Dokumen</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table id="table" class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kategori Dokumen</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div> --}}
                    <div class="card-body">
                        <h2>Coming Soon</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('kategori-dokumen.store') }}" method="post" id="form-tambah">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="kategori">
                                <h6>Kategori Dokumen</h6>
                            </label>
                            <input type="text" name="kategori" id="kategori"
                                class="form-control" value="" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
                <form id="form-update" method="POST">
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

<script>
     $(document).ready(function() {
        $('#table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: true,
            ajax: "{{route('kategori-dokumen.data')}}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'kategori', name: 'kategori', className: 'text-center'},
                {data: 'aksi', name: 'aksi', className: 'text-center', orderable: false, searchable: false},
            ]
        });

        // Tambah Data
        $('#form-tambah').submit(function(e) {
            e.preventDefault();
            $('#btn-submit').prop('disabled', true);
            $.ajax({
                url: "{{route('kategori-dokumen.store')}}",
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
                    swal({
                        title: "Failed!",
                        text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        button: "OK",
                    });
                    $('#btn-submit').prop('disabled', false);
                }
            });
        });

        // Deklarasi ID
        var id;

        $(document).on('click', '.btn-edit', function(e) {
            e.preventDefault();
            id = $(this).data('id');

            $.ajax({
                url: "{{url('dokumen/kategori-dokumen')}}" + '/' + id + "/edit",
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
                    $('#modal-title-edit').text('Edit Kategori Dokumen ' + res.data.kategori);

                    var html = `
                        <div class="form-group">
                            <label for="kategori_edit">
                                <h6>Kategori Dokumen</h6>
                            </label>
                            <input type="text" name="kategori" id="kategori_edit" class="form-control" value="${res.data.kategori}" required>
                        </div>
                    `;

                    $('#modal-body-edit').html(html);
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
            $.ajax({
                url: "{{url('dokumen/kategori-dokumen')}}" + '/' + id,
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
        });
     })
</script>

@endsection
