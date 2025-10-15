@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/image-uploader/image-uploader.css') }}">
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
                    <a href="{{ route('surat-perjanjian.index') }}">Daftar Transaksi Sewa</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page"> {{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('surat-perjanjian.update', $surat_perjanjian->id) }}" id="form-update" method="POST">
            @csrf
            @method('PUT')
            <div class = "row">
                <div class="grid-margin stretch-card">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form Detail {{ $title }}</h5>
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12 my-3">
                                            <label for="no_kontrak">
                                                <h6>Nomor Kontrak</h6>
                                            </label>
                                            <input type="text" name="no_kontrak" id="no_kontrak" class="form-control"
                                                value="{{ $surat_perjanjian->no_kontrak }}">
                                        </div>

                                        <div class="col-lg-12 col-sm-12 my-3">
                                            <label for="pekerjaan">
                                                <h6>pekerjaan</h6>
                                            </label>
                                            <input type="text" name="pekerjaan" id="pekerjaan" class="form-control"
                                                value="{{ $surat_perjanjian->pekerjaan }}" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6 col-sm-6 my-3">
                                            <label for="nama_perusahaan_penerima">
                                                <h6>Perusahaan</h6>
                                            </label>
                                            <input type="text" name="nama_perusahaan_penerima"
                                                id="nama_perusahaan_penerima" class="form-control"
                                                value="{{ $surat_perjanjian->nama_perusahaan_penerima }}">
                                        </div>

                                        <div class="col-lg-6 col-sm-6 my-3">
                                            <label for="nama_penerima">
                                                <h6>Nama Penerima</h6>
                                            </label>
                                            <input type="text" name="nama_penerima" id="nama_penerima"
                                                class="form-control" value="{{ $surat_perjanjian->nama_penerima }}">
                                        </div>

                                        <div class="col-lg-6 col-sm-6 my-3">
                                            <label for="jabatan_penerima">
                                                <h6>Jabatan</h6>
                                            </label>
                                            <input type="text" name="jabatan_penerima" id="jabatan_penerima"
                                                class="form-control"
                                                value="{{ $surat_perjanjian->jabatan_penerima }}">
                                        </div>

                                        <div class="col-lg-6 col-sm-6 my-3">
                                            <label for="alamat_penerima">
                                                <h6>Alamat</h6>
                                            </label>
                                            <input type="text" name="alamat_penerima" id="alamat_penerima"
                                                class="form-control"
                                                value="{{ $surat_perjanjian->alamat_penerima }}">
                                        </div>

                                        <div class="col-lg-6 col-sm-6 my-3">
                                            <label for="no_telp_penerima">
                                                <h6>Nomor Telepon</h6>
                                            </label>
                                            <input type="text" name="no_telp_penerima" id="no_telp_penerima"
                                                class="form-control"
                                                value="{{ $surat_perjanjian->no_telp_penerima }}">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-4 my-3">
                                            <label for="peralatan" class="form-label">
                                                <h6>Peralatan</h6>
                                            </label>
                                            <input type="text" name="peralatan" class="form-control" id="peralatan"
                                                value="">
                                        </div>
                                        <div class="col-4 my-3">
                                            <label for="merk" class="form-label">
                                                <h6>Merk</h6>
                                            </label>
                                            <input type="text" name="merk" class="form-control" id="merk"
                                                value="">
                                        </div>
                                        <div class="col-4 my-3">
                                            <label for="tipe" class="form-label">
                                                <h6>Tipe</h6>
                                            </label>
                                            <input type="text" name="tipe" class="form-control" id="tipe"
                                                value="">
                                        </div>
                                        <div class="col-4 my-3">
                                            <label for="spesifikasi" class="form-label">
                                                <h6>Spesifikasi</h6>
                                            </label>
                                            <input type="text" name="spesifikasi" class="form-control"
                                                id="spesifikasi" value="">
                                        </div>
                                        <div class="col-4 my-3">
                                            <label for="tahun_pembuatan" class="form-label">
                                                <h6>Tahun Pembuatan</h6>
                                            </label>
                                            <input type="number" name="tahun_pembuatan" class="form-control"
                                                id="tahun_pembuatan" value="">
                                        </div>
                                        <div class="col-4 my-3">
                                            <label for="jumlah" class="form-label">
                                                <h6>Jumlah</h6>
                                            </label>
                                            <input type="number" name="jumlah" class="form-control" id="jumlah"
                                                value="">
                                        </div>
                                        <div class="col-4 my-3">
                                            <button type="button" class="btn btn-primary" id="btn-tambah-item">Tambah
                                                Item</button>
                                        </div>
                                        <div class="col-12 grid-margin stretch-card">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title mb-3">Daftar Item</h6>
                                                    <ul class="list-group" id="list-item">
                                                        @foreach ($surat_perjanjian->items as $item)
                                                            <li class="list-group-item">
                                                                <table class="table">
                                                                    <tr>
                                                                        <td>
                                                                            <input type="hidden" name="item_surat_perjanjian_sewa_id[]"
                                                                                value="{{ $item->id }}">
                                                                            <input type="text" name="peralatan[]"
                                                                                value="{{ $item->peralatan }}"
                                                                                class="form-control">
                                                                        </td>
                                                                        <td><input type="text" name="merk[]"
                                                                                value="{{ $item->merk }}"
                                                                                class="form-control"></td>
                                                                        <td><input type="text" name="tipe[]"
                                                                                value="{{ $item->tipe }}"
                                                                                class="form-control"></td>
                                                                        <td><input type="text"
                                                                                name="spesifikasi[]"
                                                                                value="{{ $item->spesifikasi }}"
                                                                                class="form-control"></td>
                                                                        <td><input type="text"
                                                                                name="tahun_pembuatan[]"
                                                                                value="{{ $item->tahun_pembuatan }}"
                                                                                class="form-control"></td>
                                                                        <td><input type="text" name="jumlah[]"
                                                                                value="{{ $item->jumlah }}"
                                                                                class="form-control"></td>
                                                                        <td>
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-hapus-item">
                                                                                <i class="link-icon"
                                                                                    style="height: 15px !important; width: 15px !important;"
                                                                                    data-feather="trash-2"></i>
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
                    <button class="btn btn-primary" button style="float: right" id="btn-submit" type="submit">
                        Update Data</button>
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
            // Autonumeric
            // AutoNumeric.multiple('.autonumeric', {
            //     decimalCharacter: ',',
            //     digitGroupSeparator: '.',
            //     decimalPlaces: 0,
            //     minimumValue: 0,
            // });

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
                var peralatan = $('#peralatan').val();
                if (peralatan == null || peralatan == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Peralatan tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var merk = $('#merk').val();
                if (merk == null || merk == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Merk tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var tipe = $('#tipe').val();
                if (tipe == null || tipe == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Tipe tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var spesifikasi = $('#spesifikasi').val();
                if (spesifikasi == null || spesifikasi == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Spesifikasi tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var tahun_pembuatan = $('#tahun_pembuatan').val();
                if (tahun_pembuatan == null || tahun_pembuatan == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Tahun Pembuatan tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var jumlah = $('#jumlah').val();
                if (jumlah == null || jumlah == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Jumlah tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var html = `
                    <li class="list-group-item">
                        <table class="table">
                            <tr>
                                <td>
                                    <input type="hidden" name="item_surat_perjanjian_sewa_id[]" value="">
                                    <input type="text" name="peralatan[]" value="${peralatan}" class="form-control" readonly>
                                </td>
                                <td><input type="text" name="merk[]" value="${merk}" class="form-control" readonly></td>
                                <td><input type="text" name="tipe[]" value="${tipe}" class="form-control"></td>
                                <td><input type="text" name="spesifikasi[]" value="${spesifikasi}" class="form-control"></td>
                                <td><input type="text" name="tahun_pembuatan[]" value="${tahun_pembuatan}" class="form-control"></td>
                                <td><input type="text" name="jumlah[]" value="${jumlah}" class="form-control"></td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-hapus-item">
                                        <i class="link-icon" style="height: 15px !important; width: 15px !important;" data-feather="trash-2"></i>
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </li>
                `

                $('#peralatan').val('');
                $('#merk').val('');
                $('#tipe').val('');
                $('#spesifikasi').val('');
                $('#tahun_pembuatan').val('');
                $('#jumlah').val('');

                $('#list-item').append(html);
                // Init Autonumeric to harga class
                $('.harga').each(function() {
                    // Check if .harga has AutoNumeric or not
                    if (AutoNumeric.isManagedByAutoNumeric(this) == false) {
                        new AutoNumeric(this, {
                            decimalCharacter: ',',
                            digitGroupSeparator: '.',
                            decimalPlaces: 0,
                            minimumValue: 0,
                        });
                    }
                });

                feather.replace()
            });

            $(document).on('click', '.btn-hapus-item', function() {
                var id = $(this).closest('.list-group-item').find('input[name="item_surat_perjanjian_sewa_id[]"]').val();
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Anda akan menghapus item ini",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $(this).closest('.list-group-item').remove();
                        if (id != '') {
                            $.ajax({
                                url: "{{ url('/surat-perjanjian') }}" + '/' + id +
                                    '/destroy-item',
                                type: "DELETE",
                                beforeSend: function() {
                                    Swal.fire({
                                        title: 'Mohon Tunggu',
                                        html: 'Sedang menghapus data',
                                        didOpen: () => {
                                            Swal.showLoading()
                                        },
                                        // Disable outside click
                                        allowOutsideClick: false,
                                    })
                                },
                                success: function(response) {
                                    if (response.status == 'success') {
                                        Swal.fire({
                                            title: "Sukses",
                                            text: response.message,
                                            icon: "success",
                                            button: "OK",
                                        });
                                    } else if (response.status == 'error') {
                                        Swal.fire({
                                            title: "Error",
                                            text: response.message,
                                            icon: "error",
                                            button: "OK",
                                        });
                                    }
                                },
                            });
                        }
                    }
                });
            });
        })
    </script>
@endsection
