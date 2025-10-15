@extends('admin.layouts.global')

@section('style')
    <link rel="stylesheet" href="{{asset('assets/vendors/select2/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/dropzone/dropzone.min.css')}}">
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
                <li class="breadcrumb-item active" aria-current="page"> Produk</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0"> Produk</h4>
            </div>
            <div class="d-flex flex-column gap-2 align-items-center flex-wrap text-nowrap">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    + Tambah Data Produk
                </button>
            </div>
        </div>

        {{-- Filter Aset --}}
        <div class="mb-4 w-50">
            <label class="ms-1 fw-bold" for="filter_aset">Filter Aset</label>
            <select name="filter_aset" id="filter_aset" class="form-control select2"
                required>
                <option value="semua" selected>Semua</option>
                <option value="jaya">Jaya</option>
                <option value="mitra">Mitra</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar Produk Sewa</h6>
                        <p class="text-muted mb-3"></p>
                        {{-- <div class="section-title mt-0">{{ $title_2 }} Sewa</div> --}}
                        <div class="table-responsive">
                            <table class="table" id="table-sewa">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>SKU</th>
                                        <th>Tipe</th>
                                        <th>Alat</th>
                                        <th>Brand</th>
                                        <th>Serial Number</th>
                                        <th>Tanggal Pembelian</th>
                                        <th>Status Barang</th>
                                        <th>Status Stok</th>
                                        <th>Dibuat Oleh</th>
                                        <th>Diupdate Oleh</th>
                                        <th>Aksi</th>
                                        <th><button type="button" name="bulk_delete_produk" id="bulk_delete_produk" class="btn btn-danger btn-xs">Hapus</button></th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar Produk Jual</h6>
                        <p class="text-muted mb-3"></p>
                        {{-- <div class="section-title mt-0">{{ $title_2 }} Sewa</div> --}}
                        <div class="table-responsive">
                            <table class="table" id="table-jual">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>SKU</th>
                                        <th>Tipe</th>
                                        <th>Alat</th>
                                        <th>Brand</th>
                                        <th>Serial Number</th>
                                        <th>Tanggal Pembelian</th>
                                        <th>Status Barang</th>
                                        <th>Status Stok</th>
                                        <th>Dibuat Oleh</th>
                                        <th>Diupdate Oleh</th>
                                        <th>Aksi</th>
                                        <th><button type="button" name="bulk_delete_produk" id="bulk_delete_produk" class="btn btn-danger btn-xs">Hapus</button></th>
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
                <form action="{{ route('produk.store') }}" method="post" id="form-tambah" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="status_barang">
                                        <h6>Status Barang</h6>
                                    </label>
                                    <select name="status_barang" id="status_barang"
                                        class="select2 form-control" data-width="100%">
                                        <option value="" disabled selected>Pilih Status
                                            Barang</option>
                                        <option value="1">Sewa</option>
                                        <option value="2">Jual</option>
                                        {{-- <option value="3">Penawaran</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-3">
                                <div class="form-group">
                                    <label for="alat_produk_id">
                                        <h6>Alat</h6>
                                    </label>
                                    <select name="alat_produk_id" id="alat_produk_id" class="form-select" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Alat</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-3">
                                <div class="form-group">
                                    <label for="brand_produk_id">
                                        <h6>Brand</h6>
                                    </label>
                                    <select name="brand_produk_id" id="brand_produk_id" class="form-select" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Brand</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-3">
                                <div class="form-group">
                                    <label for="tipe_produk_id">
                                        <h6>Tipe</h6>
                                    </label>
                                    <select name="tipe_produk_id" id="tipe_produk_id" class="form-select" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Tipe</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 sku_input mt-3">
                                <div class="form-group">
                                    <label for="sku">
                                        <h6>SKU</h6>
                                    </label>
                                    <input type="text" name="sku" id="sku"
                                        class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 serial_number_input mt-3">
                                <div class="form-group">
                                    <label for="serial_number">
                                        <h6>Serial Number</h6>
                                    </label>
                                    <input type="text" name="serial_number" id="serial_number"
                                        class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 kondisi_barang_input mt-3">
                                <div class="form-group">
                                    <label for="kondisi_barang">
                                        <h6>Kondisi Barang</h6>
                                    </label>
                                    <select name="kondisi_barang" id="kondisi_barang"
                                        class="select2 form-control" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Kondisi
                                            Barang
                                        </option>
                                        <option value="Baru">Baru</option>
                                        <option value="Bekas">Bekas</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 pemilik_barang_input mt-3">
                                <div class="form-group">
                                    <label for="pemilik_barang">
                                        <h6>Pemilik Barang</h6>
                                    </label>
                                    <input type="text" name="pemilik_barang"
                                        id="pemilik_barang" class="form-control" value=""
                                        required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 tgl_pembelian_input mt-3">
                                <div class="form-group">
                                    <label for="tgl_pembelian">
                                        <h6>Tanggal Pembelian</h6>
                                    </label>
                                    <input type="date" name="tgl_pembelian" id="tgl_pembelian"
                                        class="form-control" value="" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 vendor_input mt-3">
                                <div class="form-group">
                                    <label for="vendor">
                                        <h6>Vendor</h6>
                                    </label>
                                    <input type="text" name="vendor" id="vendor"
                                        class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 harga_pembelian_input mt-3">
                                <div class="form-group">
                                    <label for="harga_pembelian">
                                        <h6>Harga Pembelian</h6>
                                    </label>
                                    <input type="text" name="harga_pembelian" id="harga_pembelian"
                                        class="form-control auto_numeric" value="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 ongkir_input mt-3">
                                <div class="form-group">
                                    <label for="ongkir">
                                        <h6>Ongkir</h6>
                                    </label>
                                    <input type="text" name="ongkir" id="ongkir"
                                        class="form-control auto_numeric" value="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 ppn_input mt-3">
                                <div class="form-group">
                                    <label for="ppn">
                                        <h6>PPn</h6>
                                    </label>
                                    <select name="ppn" id="ppn" class="form-control select2" required data-width="100%">
                                        <option value="" disabled selected>Pilih PPN</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 total_input mt-3">
                                <div class="form-group">
                                    <label for="total">
                                        <h6>Total</h6>
                                    </label>
                                    <input type="text" name="total" id="total"
                                        class="form-control auto_numeric" value="">
                                </div>
                            </div>
                            <div class="col-12 upload_foto_produk_input mt-3">
                                <div class="form-group">
                                    <label for="upload_foto_produk">
                                        <h6>Upload Foto Produk</h6>
                                    </label>
                                    <div id="upload_foto_produk" style="padding-top: .5rem;"></div>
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
<script src="{{asset('assets/vendors/image-uploader/image-uploader.js')}}"></script>

<script>
    $(document).ready(function() {
        $('#filter_aset').select2({
            placeholder: 'Pilih Status Customer',
        });

        var pemilik_aset = "";
        $("#filter_aset").change(function(){
            pemilik_aset = $(this).val()
            table_sewa.draw();
            table_jual.draw();
        })

        var table_sewa = $('#table-sewa').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: true,
            ajax : {
                url: "{{route('produk.data_sewa')}}",
                data: function(d) {
                    d.pemilik_aset = pemilik_aset;
                },
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'sku', render: function(data, type, row) {
                    return `<a href="{{url('/pembelian-aset/produk/show/')}} `+ row.id +`" target="_blank">`+ row.sku +`</a>`;
                }},
                {data: 'tipe_produk', name: 'tipe_produk', className: 'text-center'},
                {data: 'alat', name: 'alat', className: 'text-center'},
                {data: 'brand_produk', name: 'brand_produk', className: 'text-center'},
                {data: 'serial_number', name: 'serial_number', className: 'text-center'},
                {data: 'tgl_pembelian', name: 'tgl_pembelian', className: 'text-center'},
                {data: null, render: function (data, type, row) {
                    if (row.status_barang == 1) {
                        return '<span class="badge bg-primary">Sewa</span>';
                    }
                    else if (row.status_barang == 2) {
                        return '<span class="badge bg-success">Jual</span>';
                    }
                    else if (row.status_barang == 3) {
                        return '<span class="badge bg-dark">Penawaran</span>';
                    }
                }, className: 'text-center'},
                {data: null, render: function (data, type, row) {
                    if (row.status_stok == 1) {
                        return '<span class="badge bg-primary">Aktif</span>';
                    }
                    else if (row.status_stok == 0) {
                        return '<span class="badge bg-danger">Tidak Aktif</span>';
                    }
                }, className: 'text-center'},
                {data: 'created_by', name: 'created_by', className: 'text-center'},
                {data: 'updated_by', name: 'updated_by', className: 'text-center'},
                {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
                {data: 'checkbox', name: 'checkbox', className: 'text-center', orderable:false, searchable:false},
            ]
        });

        var table_jual = $('#table-jual').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: true,
            ajax : {
                url: "{{route('produk.data_jual')}}",
                data: function(d) {
                    d.pemilik_aset = pemilik_aset;
                },
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                {data: 'sku', render: function(data, type, row) {
                    return `<a href="{{url('/pembelian-aset/produk/show/')}} `+ row.id +`" target="_blank">`+ row.sku +`</a>`;
                }},
                {data: 'tipe_produk', name: 'tipe_produk', className: 'text-center'},
                {data: 'alat', name: 'alat', className: 'text-center'},
                {data: 'brand_produk', name: 'brand_produk', className: 'text-center'},
                {data: 'serial_number', name: 'serial_number', className: 'text-center'},
                {data: 'tgl_pembelian', name: 'tgl_pembelian', className: 'text-center'},
                {data: null, render: function (data, type, row) {
                    if (row.status_barang == 1) {
                        return '<span class="badge bg-primary">Sewa</span>';
                    }
                    else if (row.status_barang == 2) {
                        return '<span class="badge bg-success">Jual</span>';
                    }
                    else if (row.status_barang == 3) {
                        return '<span class="badge bg-dark">Penawaran</span>';
                    }
                }, className: 'text-center'},
                {data: null, render: function (data, type, row) {
                    if (row.status_stok == 1) {
                        return '<span class="badge bg-primary">Aktif</span>';
                    }
                    else if (row.status_stok == 0) {
                        return '<span class="badge bg-danger">Tidak Aktif</span>';
                    }
                }, className: 'text-center'},
                {data: 'created_by', name: 'created_by', className: 'text-center'},
                {data: 'updated_by', name: 'updated_by', className: 'text-center'},
                {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
                {data: 'checkbox', name: 'checkbox', className: 'text-center', orderable:false, searchable:false},
            ]
        })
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

        $('#tipe_produk_id').select2({
            placeholder: 'Pilih Tipe',
            // Ajax Get Data Tipe Produk
            ajax: {
                url: "{{route('select2.data_tipe_produk')}}",
                dataType: 'json',
                type: 'GET',
                delay: 250,
                data: function(params) {
                    return {
                        alat_produk_id: $('#alat_produk_id').val(),
                        brand_produk_id: $('#brand_produk_id').val(),
                    }
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                text: item.tipe,
                                id: item.id
                            }
                        })
                    }
                },
            },
            dropdownParent: $('#modalTambah')
        });

        $('#kondisi_barang').select2({
            placeholder: 'Pilih Kondisi Barang',
            allowClear: true,
            dropdownParent: $('#modalTambah')
        });

        $('#status_barang').select2({
            placeholder: 'Pilih Status Barang',
            allowClear: true,
            dropdownParent: $('#modalTambah')
        });

        var harga_pembelian_numeric = new AutoNumeric('#harga_pembelian', {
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

        $('#harga_pembelian').keypress(function() {

            total_numeric.set(0);

            var harga_pembelian = harga_pembelian_numeric.getNumericString();
            var ongkir = ongkir_numeric.getNumericString();
            var ppn = $('#ppn').val();

            harga_pembelian = harga_pembelian * 1;
            ongkir = ongkir * 1;

            if (ppn == 0 || ppn == null)
            {
                ppn = 0;
            }

            if (ppn == 1)
            {
                ppn = (harga_pembelian) * (11 / 100);
            }

            var total = harga_pembelian + ongkir + ppn;

            total_numeric.set(total);

        });

        $('#ongkir').keypress(function() {
            total_numeric.set(0);

            var harga_pembelian = harga_pembelian_numeric.getNumericString();
            var ongkir = ongkir_numeric.getNumericString();
            var ppn = $('#ppn').val();

            harga_pembelian = harga_pembelian * 1;
            ongkir = ongkir * 1;

            if (ppn == 0 || ppn == null)
            {
                ppn = 0;
            }

            if (ppn == 1)
            {
                ppn = (harga_pembelian) * (11 / 100);
            }

            var total = harga_pembelian + ongkir + ppn;

            total_numeric.set(total);

        });

        $('#ppn').change(function() {
            total_numeric.set(0);

            var harga_pembelian = harga_pembelian_numeric.getNumericString();
            var ongkir = ongkir_numeric.getNumericString();
            var ppn = $('#ppn').val();

            harga_pembelian = harga_pembelian * 1;
            ongkir = ongkir * 1;

            if (ppn == 0 || ppn == null)
            {
                ppn = 0;
            }

            if (ppn == 1)
            {
                ppn = (harga_pembelian) * (11 / 100);
            }

            var total = harga_pembelian + ongkir + ppn;

            total_numeric.set(total);
        })

        $('#upload_foto_produk').imageUploader();

        // Tambah Data
        $('#form-tambah').submit(function(e) {
            e.preventDefault();
            $('#btn-submit').prop('disabled', true);
            let formData = new FormData(this);
            $.ajax({
                url: "{{route('produk.store')}}",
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
                url: "{{url('pembelian-aset/produk')}}" + '/' + id + "/edit",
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
                    $.each(res.produk, function(key, value) {
                        if (value === null) {
                            res.produk[key] = ''; // Set the property to an empty string
                        }
                    });
                    Swal.close();
                    $('#modal-title-edit').text('Edit Data Produk');
                    $('#modal-title-edit').text('Edit Data ' + res.produk.sku);

                    var html = `
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="status_barang_edit">
                                        <h6>Status Barang</h6>
                                    </label>
                                    <select name="status_barang" id="status_barang_edit"
                                        class="select2 form-control" data-width="100%">
                                        <option value="" disabled selected>Pilih Status
                                            Barang</option>
                                        <option value="1">Sewa</option>
                                        <option value="2">Jual</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-3">
                                <div class="form-group">
                                    <label for="alat_produk_id_edit">
                                        <h6>Alat</h6>
                                    </label>
                                    <select name="alat_produk_id" id="alat_produk_id_edit" class="form-select" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Alat</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-3">
                                <div class="form-group">
                                    <label for="brand_produk_id_edit">
                                        <h6>Brand</h6>
                                    </label>
                                    <select name="brand_produk_id" id="brand_produk_id_edit" class="form-select" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Brand</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-3">
                                <div class="form-group">
                                    <label for="tipe_produk_id_edit">
                                        <h6>Tipe</h6>
                                    </label>
                                    <select name="tipe_produk_id" id="tipe_produk_id_edit" class="form-select" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Tipe</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 sku_input mt-3">
                                <div class="form-group">
                                    <label for="sku_edit">
                                        <h6>SKU</h6>
                                    </label>
                                    <input type="text" name="sku" id="sku_edit"
                                        class="form-control" value="${res.produk.sku}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 serial_number_input mt-3">
                                <div class="form-group">
                                    <label for="serial_number">
                                        <h6>Serial Number</h6>
                                    </label>
                                    <input type="text" name="serial_number" id="serial_number"
                                        class="form-control" value="${res.produk.serial_number}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 kondisi_barang_input mt-3">
                                <div class="form-group">
                                    <label for="kondisi_barang_edit">
                                        <h6>Kondisi Barang</h6>
                                    </label>
                                    <select name="kondisi_barang" id="kondisi_barang_edit"
                                        class="select2 form-control" required data-width="100%">
                                        <option value="" disabled selected>Pilih Kondisi
                                            Barang
                                        </option>
                                        <option value="Baru">Baru</option>
                                        <option value="Bekas">Bekas</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 pemilik_barang_input mt-3">
                                <div class="form-group">
                                    <label for="pemilik_barang">
                                        <h6>Pemilik Barang</h6>
                                    </label>
                                    <input type="text" name="pemilik_barang"
                                        id="pemilik_barang" class="form-control" value="${res.produk.pemilik_barang}"
                                        required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 tgl_pembelian_input mt-3">
                                <div class="form-group">
                                    <label for="tgl_pembelian">
                                        <h6>Tanggal Pembelian</h6>
                                    </label>
                                    <input type="date" name="tgl_pembelian" id="tgl_pembelian"
                                        class="form-control" value="${res.produk.tgl_pembelian}" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 vendor_input mt-3">
                                <div class="form-group">
                                    <label for="vendor">
                                        <h6>Vendor</h6>
                                    </label>
                                    <input type="text" name="vendor" id="vendor"
                                        class="form-control" value="${res.produk.vendor}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 harga_pembelian_input mt-3">
                                <div class="form-group">
                                    <label for="harga_pembelian_edit">
                                        <h6>Harga Pembelian</h6>
                                    </label>
                                    <input type="text" name="harga_pembelian" id="harga_pembelian_edit"
                                        class="form-control auto_numeric" value="${res.produk.harga_pembelian}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 ongkir_input mt-3">
                                <div class="form-group">
                                    <label for="ongkir_edit">
                                        <h6>Ongkir</h6>
                                    </label>
                                    <input type="text" name="ongkir" id="ongkir_edit"
                                        class="form-control auto_numeric" value="${res.produk.ongkir}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 ppn_input mt-3">
                                <div class="form-group">
                                    <label for="ppn_edit">
                                        <h6>PPn</h6>
                                    </label>
                                    <select name="ppn" id="ppn_edit" class="form-control select2" required data-width="100%">
                                        <option value="" disabled selected>Pilih PPN</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 total_input mt-3">
                                <div class="form-group">
                                    <label for="total_edit">
                                        <h6>Total</h6>
                                    </label>
                                    <input type="text" name="total" id="total_edit"
                                        class="form-control auto_numeric" value="${res.produk.total}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-3">
                                <div class="form-group">
                                    <label for="status_stok_edit">
                                        <h6>Status Stok</h6>
                                    </label>
                                    <select name="status_stok" id="status_stok_edit"
                                        class="select2 form-control" data-width="100%">
                                        <option value="" disabled selected>Pilih Status Stok</option>
                                        <option value="1">Aktif</option>
                                        <option value="0">Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 upload_foto_produk_input mt-3">
                                <div class="form-group">
                                    <label for="upload_foto_produk">
                                        <h6>Upload Foto Produk</h6>
                                    </label>
                                    <div id="upload_foto_produk_edit" style="padding-top: .5rem;"></div>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <h5>Daftar Foto</h5>
                                <div class="row" id="image-preview">

                                </div>
                            </div>
                        </div>
                    `;

                    $('#modal-body-edit').html(html);
                    $('#modalEdit').modal('show');

                    // List Foto
                    var html_img = '';
                    $('#image-preview').html(html_img);

                    for (i = 0; i < res.foto_produk.length; i++)
                    {
                        var html_img = `
                                <div class="col-lg-3">
                                    <div class="my-3 daftar-foto">
                                            <img src="{{asset('storage/foto_produk')}}` + '/' + res.foto_produk[i].nama_file + `" alt="image" class="img-fluid" style="width: 300px;"> <br>
                                            <button type="button" class="btn btn-danger btn-sm btn-block btn-hapus-foto mt-2" data-id="` + res.foto_produk[i].id + `"><i class="fas fa-trash"></i> Hapus Foto</button>
                                    </div>
                                </div>`;
                        $('#image-preview').append(html_img);
                    }

                    $('#status_barang_edit').select2({
                        placeholder: 'Pilih Status Barang',
                        dropdownParent: $('#modalEdit'),
                    });
                    var status_barang_text = '';
                    if (res.produk.status_barang == 1)
                    {
                        status_barang_text = 'Sewa';
                    }
                    if (res.produk.status_barang == 2)
                    {
                        status_barang_text = 'Jual';
                    }
                    $('#status_barang_edit').select2('trigger', 'select', {
                        data: { id: res.produk.status_barang, text: status_barang_text }
                    });

                    $('#status_stok_edit').select2({
                        placeholder: 'Pilih Stok',
                        dropdownParent: $('#modalEdit'),
                    });
                    var status_stok_text = '';
                    if (res.produk.status_stok == 1)
                    {
                        status_stok_text = 'Aktif';
                    }
                    if (res.produk.status_stok == 0)
                    {
                        status_stok_text = 'Tidak Aktif';
                    }
                    $('#status_stok_edit').select2('trigger', 'select', {
                        data: { id: res.produk.status_stok, text: status_stok_text }
                    });

                    $('#kondisi_barang_edit').select2({
                        placeholder: 'Pilih Kondisi Barang',
                        dropdownParent: $('#modalEdit'),
                    })
                    $('#kondisi_barang_edit').select2('trigger', 'select', {
                        data: { id: res.produk.kondisi_barang, text: res.produk.kondisi_barang }
                    })

                    $('#ppn_edit').select2({
                        placeholder: 'Pilih PPn',
                        dropdownParent: $('#modalEdit'),
                    });

                    if (res.produk.ppn == null || res.produk.ppn == 0)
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

                    // Kalkulasi Total
                    var harga_pembelian_numeric = new AutoNumeric('#harga_pembelian_edit', {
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

                    $('#harga_pembelian_edit').keypress(function() {

                        total_numeric.set(0);

                        var harga_pembelian = harga_pembelian_numeric.getNumericString();
                        var ongkir = ongkir_numeric.getNumericString();
                        var ppn = $('#ppn').val();

                        harga_pembelian = harga_pembelian * 1;
                        ongkir = ongkir * 1;

                        if (ppn == 0 || ppn == null)
                        {
                            ppn = 0;
                        }

                        if (ppn == 1)
                        {
                            ppn = (harga_pembelian) * (11 / 100);
                        }

                        var total = harga_pembelian + ongkir + ppn;

                        total_numeric.set(total);

                    });

                    $('#ongkir_edit').keypress(function() {
                        total_numeric.set(0);

                        var harga_pembelian = harga_pembelian_numeric.getNumericString();
                        var ongkir = ongkir_numeric.getNumericString();
                        var ppn = $('#ppn').val();

                        harga_pembelian = harga_pembelian * 1;
                        ongkir = ongkir * 1;

                        if (ppn == 0 || ppn == null)
                        {
                            ppn = 0;
                        }

                        if (ppn == 1)
                        {
                            ppn = (harga_pembelian) * (11 / 100);
                        }

                        var total = harga_pembelian + ongkir + ppn;

                        total_numeric.set(total);

                    });

                    $('#ppn_edit').change(function() {
                        total_numeric.set(0);

                        var harga_pembelian = harga_pembelian_numeric.getNumericString();
                        var ongkir = ongkir_numeric.getNumericString();
                        var ppn = $('#ppn_edit').val();

                        harga_pembelian = harga_pembelian * 1;
                        ongkir = ongkir * 1;

                        if (ppn == 0 || ppn == null)
                        {
                            ppn = 0;
                        }

                        if (ppn == 1)
                        {
                            ppn = (harga_pembelian) * (11 / 100);
                        }

                        var total = harga_pembelian + ongkir + ppn;

                        total_numeric.set(total);
                    });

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
                        data: { id: res.produk.alat_produk_id, text: res.produk.alat }
                    });
                    $('#brand_produk_id_edit').select2('trigger', 'select', {
                        data: { id: res.produk.brand_produk_id, text: res.produk.brand }
                    });

                    $('#tipe_produk_id_edit').select2({
                        placeholder: 'Pilih Tipe',
                        // Ajax Get Data Tipe Produk
                        ajax: {
                            url: "{{route('select2.data_tipe_produk')}}",
                            dataType: 'json',
                            type: 'GET',
                            delay: 250,
                            data: function(params) {
                                return {
                                    alat_produk_id: $('#alat_produk_id_edit').val(),
                                    brand_produk_id: $('#brand_produk_id_edit').val(),
                                }
                            },
                            processResults: function(data) {
                                return {
                                    results: $.map(data, function(item) {
                                        return {
                                            text: item.tipe,
                                            id: item.id
                                        }
                                    })
                                }
                            },
                        },
                        dropdownParent: $('#modalEdit')
                    });
                    $('#tipe_produk_id_edit').select2('trigger', 'select', {
                        data: { id: res.produk.tipe_produk_id, text: res.produk.tipe }
                    });

                    // Init Image Uploader
                    $('#upload_foto_produk_edit').imageUploader();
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
                        url: "{{url('pembelian-aset/produk')}}" + '/' + id_foto + "/destroy-foto",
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
                                if (res.foto_produk != null)
                                {
                                    var i;
                                    for (i = 0; i < res.foto_produk.length; i++)
                                    {
                                        var html = `
                                                <div class="col-lg-3">
                                                    <div class="my-3 daftar-foto">
                                                            <img src="{{asset('storage/foto_produk')}}` + '/' + res.foto_produk[i].nama_file + `" alt="image" class="img-fluid" style="width: 300px;"> <br>
                                                            <button type="button" class="btn btn-danger btn-sm btn-block btn-hapus-foto mt-2" data-id="` + res.foto_produk[i].id + `"><i class="fas fa-trash"></i> Hapus Foto</button>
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

        // Update Data
        $('#form-update').submit(function(e) {
            e.preventDefault();
            $('#btn-submit-edit').prop('disabled', true);
            let formData = new FormData(this);
            formData.append('_method', 'PUT');
            $.ajax({
                url: "{{url('pembelian-aset/produk')}}" + '/' + id,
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

                        if (res.status_barang == 1)
                        {
                            $('#table-sewa').DataTable().ajax.reload(null, false);
                        }
                        if (res.status_barang == 2)
                        {
                            $('#table-jual').DataTable().ajax.reload(null, false);
                        }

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

        // Delete
        $(document).on('click', '#bulk_delete_produk', function(){
            var id = [];
            Swal.fire({
                title: "Apakah anda yakin?",
                text: "Data yang dipilih akan dihapus!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal',
                allowOutsideClick: false,
            }).then((willDelete) => {
                if (willDelete)
                {
                    $('.produk_checkbox:checked').each(function(){
                        id.push($(this).val());
                    });

                    if(id.length > 0)
                    {
                        $.ajax({
                            url:"{{ route('produk.destroy_bulk')}}",
                            method:"POST",
                            data:{
                                id:id
                            },
                            beforeSend: function() {
                                Swal.fire({
                                    title: "Mohon Tunggu",
                                    text: "Sedang mengirim data",
                                    icon: "info",
                                    showConfirmButton: false,
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    allowEnterKey: false,
                                });
                            },
                            success: function(data)
                            {
                                Swal.fire({
                                    title: "Sukses",
                                    text: "Data berhasil dihapus",
                                    icon: "success",
                                    // button: "OK",
                                });
                                $('#table-sewa').DataTable().ajax.reload(null, false);
                                $('#table-jual').DataTable().ajax.reload(null, false);
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                Swal.fire({
                                    title: "Failed!",
                                    text: "Data Gagal Dihapus! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                    icon: "error",
                                    // button: "OK",
                                });
                            }
                        });
                    }
                    else
                    {
                        Swal.fire({
                            title: "Error",
                            text: "Tidak ada data yang dipilih!",
                            icon: "error",
                            // button: "OK",
                        });
                    }
                }
            })
        });

        $(document).on('click', '.btn-hapus', function() {
            id = $(this).data('id');
            Swal.fire({
                'title': 'Anda Yakin?',
                'text': 'Data yang dihapus tidak dapat dikembalikan!',
                'icon': 'warning',
                'showCancelButton': true,
                'confirmButtonText': 'Hapus',
                'cancelButtonText': 'Batal',
                'allowOutsideClick': false,
            }).then((willDelete) => {
                if (willDelete.value) {
                    $.ajax({
                        url: "{{url('pembelian-aset/produk')}}" + '/' + id,
                        method: 'DELETE',
                        beforeSend: function() {
                            Swal.fire({
                                title: "Mohon Tunggu",
                                text: "Sedang menghapus data",
                                icon: "info",
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                allowEnterKey: false,
                            });
                        },
                        success: function(res) {
                            if (res.status == 'success')
                            {
                                $('#table-sewa').DataTable().ajax.reload(null, false);
                                $('#table-jual').DataTable().ajax.reload(null, false);
                                Swal.fire({
                                    title: "Sukses",
                                    text: res.message,
                                    icon: "success",
                                    button: "OK",
                                })
                            }
                            else
                            {
                                Swal.fire({
                                    title: "Gagal",
                                    text: res.message,
                                    icon: "error",
                                    button: "OK",
                                })
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            Swal.fire({
                                title: "Failed!",
                                text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                icon: "error",
                                button: "OK",
                            });
                        }
                    })
                };
            })
        })
    });
</script>

@if (session('tambah'))
<script>
    $(document).ready(function(){
        $('#modalTambah').modal('show');
    })
</script>
@endif

@endsection
