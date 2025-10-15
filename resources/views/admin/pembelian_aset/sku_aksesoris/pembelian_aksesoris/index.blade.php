@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{asset('assets/vendors/select2/select2.min.css')}}">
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
                <li class="breadcrumb-item">
                    <a href="{{route('sku-aksesoris.index')}}">SKU Aksesoris</a>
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
                    + Tambah Data Pembelian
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
                                        <th>Vendor</th>
                                        <th>Tanggal Pembelian</th>
                                        <th>Harga Satuan</th>
                                        <th>Jumlah</th>
                                        <th>Ongkir</th>
                                        <th>PPn</th>
                                        <th>Total</th>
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
                <form action="{{ route('pembelian-aksesoris.store') }}" method="post" id="form-tambah" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="vendor">
                                        <h6>Vendor</h6>
                                    </label>
                                    <input type="hidden" name="aksesoris_id" id="aksesoris_id" value="{{$id}}">
                                    <input type="text" name="vendor" id="vendor" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="tgl_pembelian">
                                        <h6>Tanggal Pembelian</h6>
                                    </label>
                                    <input type="date" name="tgl_pembelian" id="tgl_pembelian" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="harga_satuan">
                                        <h6>Harga Satuan</h6>
                                    </label>
                                    <input type="text" name="harga_satuan" id="harga_satuan" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="jumlah">
                                        <h6>Jumlah</h6>
                                    </label>
                                    <input type="number" name="jumlah" id="jumlah" class="form-control" value="1" min="1" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="ongkir">
                                        <h6>Ongkir</h6>
                                    </label>
                                    <input type="text" name="ongkir" id="ongkir" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-3">
                                <div class="form-group">
                                    <label for="ppn">
                                        <h6>PPn</h6>
                                    </label>
                                    <select name="ppn" id="ppn" class="form-control select2" data-width="100%" required>
                                        <option value="" disabled selected>Pilih PPN</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="total">
                                        <h6>Total</h6>
                                    </label>
                                    <input type="text" name="total" id="total" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <hr>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="jumlah_stok_sewa">
                                        <h6>Atur Stok Sewa</h6>
                                    </label>
                                    <input type="text" name="jumlah_stok_sewa" id="jumlah_stok_sewa" value="0" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="jumlah_stok_jual">
                                        <h6>Atur Stok Jual</h6>
                                    </label>
                                    <input type="text" name="jumlah_stok_jual" id="jumlah_stok_jual" value="0" class="form-control" required>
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
<script src="{{asset('assets/vendors/select2/select2.min.js')}}"></script>
<script>
    $(document).ready(function() {
        $('#table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{route('pembelian-aksesoris.data', $id)}}"
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'vendor', name: 'vendor', className: 'text-center'},
                {data: 'tgl_pembelian', name: 'tgl_pembelian', className: 'text-center'},
                {data: 'harga_satuan', name: 'harga_satuan', className: 'text-center'},
                {data: 'jumlah', name: 'jumlah', className: 'text-center'},
                {data: 'ongkir', name: 'ongkir', className: 'text-center'},
                {data: 'ppn', name: 'ppn', className: 'text-center'},
                {data: 'total', name: 'total', className: 'text-center'},
                {data: 'aksi', name: 'aksi', className: 'text-center', orderable: false, searchable: false},
            ]
        });

        $('#ppn').select2({
            placeholder: "Pilih PPN",
            dropdownParent: $('#modalTambah'),
        });

        var harga_satuan_numeric = new AutoNumeric('#harga_satuan', {
            decimalCharacter: ',',
            digitGroupSeparator: '.',
            decimalPlaces: 0,
            minimumValue: 0,
        });

        var ongkir_numeric = new AutoNumeric('#ongkir', {
            decimalCharacter: ',',
            digitGroupSeparator: '.',
            decimalPlaces: 0,
            minimumValue: 0,
        });

        var total_numeric = new AutoNumeric('#total', {
            decimalCharacter: ',',
            digitGroupSeparator: '.',
            decimalPlaces: 0,
            minimumValue: 0,
        });

        $('#harga_satuan').keypress(function() {
            hitung_total();
        });

        $('#ongkir').keypress(function() {
            hitung_total();
        });

        $('#jumlah').change(function() {
            hitung_total();
        })

        $('#ppn').change(function() {
            hitung_total();
        })

        function hitung_total() {
            total_numeric.set(0);

            var harga_satuan = harga_satuan_numeric.getNumericString();
            var ongkir = ongkir_numeric.getNumericString();
            var jumlah = $('#jumlah').val();
            var ppn = $('#ppn').val();

            harga_satuan = harga_satuan * 1;
            var harga_total = harga_satuan * jumlah;
            ongkir = ongkir * 1;

            if (ppn == 0 || ppn == null)
            {
                ppn = 0;
            }

            if (ppn == 1)
            {
                ppn = (harga_total) * (11 / 100);
            }

            var total = harga_total + ongkir + ppn;

            total_numeric.set(total);
        }

        // Tambah Data
        $('#form-tambah').submit(function(e) {
            e.preventDefault();
            $('#btn-submit').prop('disabled', true);
            var formData = new FormData(this);
            $.ajax({
                url: "{{route('pembelian-aksesoris.store')}}",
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
                url: "{{url('pembelian-aset/sku-aksesoris/pembelian-aksesoris')}}" + '/' + id + "/edit",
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
                    swal.close();
                    $('#modal-title-edit').text('Edit Data ' + res.data.nama_aksesoris);

                    var html = '';

                    html += `
                        <div class="row">
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="vendor">
                                        <h6>Vendor</h6>
                                    </label>
                                    <input type="text" name="vendor" id="vendor_edit" class="form-control" value="${res.data.vendor}" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="tgl_pembelian">
                                        <h6>Tanggal Pembelian</h6>
                                    </label>
                                    <input type="date" name="tgl_pembelian" id="tgl_pembelian_edit" class="form-control" value="${res.data.tgl_pembelian}" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="harga_satuan">
                                        <h6>Harga Satuan</h6>
                                    </label>
                                    <input type="text" name="harga_satuan" id="harga_satuan_edit" class="form-control" value="${res.data.harga_satuan}" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="jumlah">
                                        <h6>Jumlah</h6>
                                    </label>
                                    <input type="number" name="jumlah" id="jumlah_edit" class="form-control" value="${res.data.jumlah}" min="1" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="ongkir">
                                        <h6>Ongkir</h6>
                                    </label>
                                    <input type="text" name="ongkir" id="ongkir_edit" class="form-control" value="${res.data.ongkir}" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-3">
                                <div class="form-group">
                                    <label for="ppn">
                                        <h6>PPn</h6>
                                    </label>
                                    <select name="ppn" id="ppn_edit" class="form-control select2" data-width="100%" required>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="total">
                                        <h6>Total</h6>
                                    </label>
                                    <input type="text" name="total" id="total_edit" class="form-control" value="${res.data.total}" required>
                                </div>
                            </div>
                        </div>
                    `

                    $('#modal-body-edit').html(html);

                    $('#ppn_edit').select2({
                        placeholder: 'Pilih PPn',
                        dropdownParent: $('#modalEdit'),
                    });

                    if (res.data.ppn == null || res.data.ppn == 0)
                    {
                        $('#ppn_edit').select2('trigger', 'select', {
                            data: { id: 0, text: 'Tidak' }
                        });
                    }
                    else
                    {
                        $('#ppn_edit').select2('trigger', 'select', {
                            data: { id: 1, text: 'Ya' }
                        });
                    }

                    // Hitung Total

                    var harga_satuan_numeric = new AutoNumeric('#harga_satuan_edit', {
                        decimalCharacter: ',',
                        digitGroupSeparator: '.',
                        decimalPlaces: 0,
                        minimumValue: 0,
                    });

                    var ongkir_numeric = new AutoNumeric('#ongkir_edit', {
                        decimalCharacter: ',',
                        digitGroupSeparator: '.',
                        decimalPlaces: 0,
                        minimumValue: 0,
                    });

                    var total_numeric = new AutoNumeric('#total_edit', {
                        decimalCharacter: ',',
                        digitGroupSeparator: '.',
                        decimalPlaces: 0,
                        minimumValue: 0,
                    });

                    $('#harga_satuan_edit').keypress(function() {
                        hitung_total_edit();
                    });

                    $('#ongkir_edit').keypress(function() {
                        hitung_total_edit();
                    });

                    $('#jumlah_edit').change(function() {
                        hitung_total_edit();
                    })

                    $('#ppn_edit').change(function() {
                        hitung_total_edit();
                    })

                    function hitung_total_edit() {
                        //
                        total_numeric.set(0);

                        var harga_satuan = harga_satuan_numeric.getNumericString();
                        var ongkir = ongkir_numeric.getNumericString();
                        var jumlah = $('#jumlah_edit').val();
                        var ppn = $('#ppn_edit').val();

                        harga_satuan = harga_satuan * 1;
                        var harga_total = harga_satuan * jumlah;
                        ongkir = ongkir * 1;

                        if (ppn == 0 || ppn == null)
                        {
                            ppn = 0;
                        }

                        if (ppn == 1)
                        {
                            ppn = (harga_total) * (11 / 100);
                        }

                        var total = harga_total + ongkir + ppn;

                        total_numeric.set(total);
                    }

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
                url: "{{url('pembelian-aset/sku-aksesoris/pembelian-aksesoris')}}" + '/' + id,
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
        })

        // Hapus Data
        $(document).on('click', '.btn-hapus', function(e) {
            id = $(this).data('id');
            e.preventDefault();

            // Sweet alert konfirmasi
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed == true) {
                    $.ajax({
                        url: "/pembelian-aset/sku-aksesoris/pembelian-aksesoris" + '/' + id,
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
                            if (response.status == 'success')
                            {
                                Swal.fire({
                                    title: "Sukses",
                                    text: response.message,
                                    icon: "success",
                                    button: "OK",
                                });
                                $('#table').DataTable().ajax.reload(null, false);
                            }
                            else if (response.status == 'error')
                            {
                                Swal.fire({
                                    title: "Error",
                                    text: response.message,
                                    icon: "error",
                                    button: "OK",
                                });
                                return false
                            }
                        },
                        error: function(xhr, textStatus, errorThrown) {
                            Swal.fire({
                                title: "Error",
                                text: "Data Gagal Dihapus! Harap Periksa Koneksi Internet Anda atau Hubungi Tim Kami",
                                icon: "error",
                                button: "OK",
                            });
                            return false;
                        }
                    })
                }
                else {
                    Swal.fire({
                        title: "Dibatalkan",
                        text: "Data tidak jadi dihapus",
                        icon: "info",
                        button: "OK",
                    })
                }
            })
        });
    });
</script>

@endsection
