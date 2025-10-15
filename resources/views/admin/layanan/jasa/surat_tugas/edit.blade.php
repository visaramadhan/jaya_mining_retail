@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/image-uploader/image-uploader.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/easymde/easymde.min.css') }}">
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
                <li class="breadcrumb-item">
                    <a href="#">Jasa</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('jasa.surat-tugas.index') }}">Daftar Surat Tugas Jasa</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page"> {{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('jasa.surat-tugas.update', $id) }}" id="form-update" method="POST">
            @csrf
            <div class = "row">
                <div class="grid-margin">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form {{ $title }}</h5>
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12 my-3">
                                            <label for="nama_perusahaan">
                                                <h6>Nama Perusahaan</h6>
                                            </label>
                                            <input type="text" name="nama_perusahaan" id="nama_perusahaan" class="form-control" required
                                                value="{{ $surat_tugas_jasa->nama_perusahaan }}">
                                        </div>

                                        <div class="col-lg-12 col-sm-12 my-3">
                                            <label for="deskripsi">
                                                <h6>Deskripsi</h6>
                                            </label>
                                            <textarea class="form-control" name="deskripsi" id="deskripsi" rows="10" style="display: none;">{{ $surat_tugas_jasa->deskripsi }}</textarea>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-sm-12 my-3">
                                            <label for="nama" class="form-label">
                                                <h6>Nama</h6>
                                            </label>
                                            <input type="text" name="nama" class="form-control" id="nama"
                                                value="">
                                        </div>
                                        <div class="col-lg-3 col-sm-12 my-3">
                                            <label for="jabatan" class="form-label">
                                                <h6>Jabatan</h6>
                                            </label>
                                            <input type="text" name="jabatan" class="form-control" id="jabatan"
                                                value="">
                                        </div>
                                        <div class="col-lg-3 col-sm-12 my-3">
                                            <label for="bagian" class="form-label">
                                                <h6>Bagian</h6>
                                            </label>
                                            <input type="text" name="bagian" class="form-control" id="bagian"
                                                value="">
                                        </div>
                                        <div class="col-lg-3 col-sm-12 mt-5 mb-3">
                                            <button type="button" class="btn btn-primary" id="btn-tambah-item">Tambah
                                                Nama</button>
                                        </div>
                                        <div class="col-12 grid-margin">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title mb-3">Daftar Nama</h6>
                                                    <ul class="list-group" id="list-item">
                                                        @foreach ($group_item_surat_tugas_jasa as $item)
                                                            <li class="list-group-item">
                                                                <table class="table">
                                                                    <tr>
                                                                        <td><input type="hidden" name="group_item_surat_tugas_jasa_id[]" value="{{$item->id}}" class="form-control"></td>
                                                                        <td><input type="text" name="nama[]" value="{{$item->nama}}" class="form-control"></td>
                                                                        <td><input type="text" name="jabatan[]" value="{{$item->jabatan}}" class="form-control"></td>
                                                                        <td><input type="text" name="bagian[]" value="{{$item->bagian}}" class="form-control"></td>
                                                                        <td>
                                                                            <button type="button" class="btn btn-danger btn-hapus-item">
                                                                                <i class="link-icon" style="height: 15px !important; width: 15px !important;" data-feather="trash-2"></i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 text-right">
                    <button class="btn btn-primary" button style="float: right" id="btn-submit" type="submit">Tambah
                        Data</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sortablejs/Sortable.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/image-uploader/image-uploader.js') }}"></script>
    <script src="{{ asset('assets/vendors/easymde/easymde.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Autonumeric
            // AutoNumeric.multiple('.autonumeric', {
            //     decimalCharacter: ',',
            //     digitGroupSeparator: '.',
            //     decimalPlaces: 0,
            //     minimumValue: 0,
            // });

            // EasyMDE
            const easyMDE = new EasyMDE({element: document.getElementById('deskripsi')});

            // Tambah Data
            $('#form-update').submit(function(e) {
                e.preventDefault();
                var data = $(this).serializeArray();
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
                            buttons: false,
                            closeOnClickOutside: false,
                            closeOnEsc: false,
                            timer: 60000,
                        });
                    },
                    success: function(res) {
                        if (res.status == 'success') {
                            $('#form-update')[0].reset();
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

    {{-- untuk item --}}
    <script>
        $(document).ready(function() {
            // Init Sortable
            var listItem = $('#list-item')[0];
            var listItemSortable = new Sortable(listItem, {
                animation: 150,
                ghostClass: 'bg-light',
            });

            $('#btn-tambah-item').click(function() {
                var nama = $('#nama').val();
                if (nama == null || nama == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Nama tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var jabatan = $('#jabatan').val();
                if (jabatan == null || jabatan == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Jabatan tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var bagian = $('#bagian').val();
                if (bagian == null || bagian == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Bagian tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var html = `
                    <li class="list-group-item">
                        <table class="table">
                            <tr>
                                <td><input type="hidden" name="group_item_surat_tugas_jasa_id[]" value="" class="form-control"></td>
                                <td><input type="text" name="nama[]" value="${nama}" class="form-control"></td>
                                <td><input type="text" name="jabatan[]" value="${jabatan}" class="form-control"></td>
                                <td><input type="text" name="bagian[]" value="${bagian}" class="form-control"></td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-hapus-item">
                                        <i class="link-icon" style="height: 15px !important; width: 15px !important;" data-feather="trash-2"></i>
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </li>
                `

                $('#nama').val('');
                $('#jabatan').val('');
                $('#bagian').val('');

                $('#list-item').append(html);
                // Init Autonumeric to harga class
                feather.replace()
            });

            $(document).on('click', '.btn-hapus-item', function() {
                $(this).closest('.list-group-item').remove();
            });
        })
    </script>
@endsection
