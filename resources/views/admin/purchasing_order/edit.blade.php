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
                    <a href="#">Dokumen</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('purchasing-order.index') }}">Daftar Purchasing Order</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        @livewire('form.purchasing-order-form', [
            'id' => $id,
        ])
        {{-- <form action="{{ route('purchasing-order.update', $id) }}" id="form-update" method="POST">
            @csrf
            @method('PUT')
            <div class = "row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Supplier</h5>
                            <div class="row">
                                <div class="col-lg-6 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="supplier" class="form-label">
                                            <h6>Supplier</h6>
                                        </label>
                                        <input type="text" name="supplier" id="supplier" class="form-control"
                                            value="{{ $purchasing_order->supplier }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12 my-3">
                                    <div class="form-group">
                                        <label for="alamat_supplier" class="form-label">
                                            <h6>Alamat Supplier</h6>
                                        </label>
                                        <input type="text" name="alamat_supplier" id="alamat_supplier" class="form-control"
                                                value="{{ $purchasing_order->alamat_supplier }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-sm-12 grid-margin">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form Detail Purchasing Order</h5>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="tgl_po" class="form-label">
                                                <h6>Tanggal Purchasing Order</h6>
                                            </label>
                                            <input type="date" name="tgl_po" id="tgl_po"
                                            class="form-control" value="{{ $purchasing_order->tgl_po }}" required>
                                        </div>

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="batas_waktu_pengiriman" class="form-label">
                                                <h6>Batas Waktu Pengiriman</h6>
                                            </label>
                                            <input type="date" name="batas_waktu_pengiriman" id="batas_waktu_pengiriman"
                                            class="form-control" value="{{ $purchasing_order->batas_waktu_pengiriman }}" required>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="referensi" class="form-label">
                                                <h6>Referensi</h6>
                                            </label>
                                            <input type="text" name="referensi" id="referensi" class="form-control"
                                                value="{{ $purchasing_order->referensi }}">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-sm-12 my-3">
                                            <label for="nama_barang_jasa_input" class="form-label">
                                                <h6>Nama Barang / Jasa</h6>
                                            </label>
                                            <input type="text" name="nama_barang_jasa_input" id="nama_barang_jasa_input"
                                                class="form-control" value="">
                                        </div>
                                        <div class="col-lg-2 col-sm-12 my-3">
                                            <label for="unit_input" class="form-label">
                                                <h6>Unit</h6>
                                            </label>
                                            <input type="text" name="unit_input" id="unit_input"
                                                class="form-control" value="">
                                        </div>
                                        <div class="col-lg-1 col-sm-12 my-3">
                                            <label for="qty_input" class="form-label">
                                                <h6>Quantity</h6>
                                            </label>
                                            <input type="number" name="qty_input" id="qty_input"
                                                class="form-control" value="">
                                        </div>
                                        <div class="col-lg-3 col-sm-12 my-3">
                                            <label for="harga_satuan_input" class="form-label">
                                                <h6>Harga Satuan</h6>
                                            </label>
                                            <input type="text" name="harga_satuan_input" id="harga_satuan_input"
                                                class="form-control autonumeric" value="">
                                        </div>
                                        <div class="col-lg-3 col-sm-12 my-3">
                                            <button type="button" class="btn btn-primary btn-tambah-item" style="margin-top: 5%;">Tambah Item</button>
                                        </div>
                                        <div class="col-12 grid-margin stretch-card">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title mb-3">Daftar Item</h6>
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr id="table-head-item">
                                                                <th style="width: 20%;" class="text-start">Nama Barang / Jasa</th>
                                                                <th style="width: 20%;" class="text-start">Unit</th>
                                                                <th style="width: 15%;" class="text-start">Qty</th>
                                                                <th style="width: 20%;" class="text-start">Harga</th>
                                                                <th style="width: 20%;" class="text-start ms-3">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                    <ul class="list-group" id="list-item">
                                                        @foreach($group_item_purchasing_order as $item)
                                                            <li class="list-group-item">
                                                                <table class="table">
                                                                    <tr>
                                                                        <td style="width: 25%;">
                                                                            <input type="hidden" name="group_item_purchasing_order_id[]" value="{{$item->id}}" class="form-control">
                                                                            <input type="text" name="nama_barang_jasa[]" value="{{ $item->nama_barang_jasa }}" class="form-control">
                                                                        </td>
                                                                        <td style="width: 20%;">
                                                                            <input type="text" name="unit[]" value="{{ $item->unit }}" class="form-control">
                                                                        </td>
                                                                        <td style="width: 15%;">
                                                                            <input type="number" name="qty[]" value="{{ $item->qty }}" class="form-control">
                                                                        </td>
                                                                        <td style="width: 20%;">
                                                                            <input type="text" name="harga_satuan[]" value="{{ $item->harga_satuan }}" class="form-control harga">
                                                                        </td>
                                                                        <td style="width: 20%;" class="d-flex gap-2">
                                                                            <button type="button" class="btn btn-danger btn-hapus-item">
                                                                                <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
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
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12" id="form-catatan">
                                            <div class="row">
                                                <div class="col-6 my-3">
                                                    <label for="catatan_input">
                                                        <h6>Catatan</h6>
                                                    </label>
                                                    <input type="text" name="catatan_input" id="catatan_input"
                                                        class="form-control" value="">
                                                </div>
                                                <div class="col-4 my-3">
                                                    <button type="button" class="btn btn-primary" style="margin-top: 7%;"
                                                        id="btn-tambah-catatan">Tambah
                                                        Catatan</button>
                                                </div>
                                            </div>
                                            <div class="col-12 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6 class="card-title mb-3">Daftar Catatan</h6>
                                                        <ul class="list-group" id="list-catatan">
                                                            @forelse ($group_catatan_purchasing_order as $catatan)
                                                                <li class="list-group-item">
                                                                    <table class="table">
                                                                        <tr>
                                                                            <td>
                                                                                <input type="hidden" class="form-control" name="group_catatan_purchasing_order_id[]" value="{{ $catatan->id }}">
                                                                                <input type="text" class="form-control" name="catatan[]" value="{{$catatan->catatan}}">
                                                                            </td>
                                                                            <td>
                                                                                <button type="button" class="btn btn-danger btn-sm btn-hapus-catatan">Hapus</button>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </li>
                                                            @empty

                                                            @endforelse
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12" id="form-ketentuan">
                                            <div class="row">
                                                <div class="col-6 my-3">
                                                    <label for="ketentuan_input">
                                                        <h6>Ketentuan</h6>
                                                    </label>
                                                    <input type="text" name="ketentuan_input" id="ketentuan_input"
                                                        class="form-control" value="">
                                                </div>
                                                <div class="col-4 my-3">
                                                    <button type="button" class="btn btn-primary" style="margin-top: 7%;"
                                                        id="btn-tambah-ketentuan">Tambah
                                                        Ketentuan</button>
                                                </div>
                                            </div>
                                            <div class="col-12 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6 class="card-title mb-3">Daftar Ketentuan</h6>
                                                        <ul class="list-group" id="list-ketentuan">
                                                            @forelse ($group_ketentuan_purchasing_order as $ketentuan)
                                                                <li class="list-group-item">
                                                                    <table class="table">
                                                                        <tr>
                                                                            <td>
                                                                                <input type="hidden" class="form-control" name="group_ketentuan_purchasing_order_id[]" value="{{$ketentuan->id}}">
                                                                                <input type="text" class="form-control" name="ketentuan[]" value="{{$ketentuan->ketentuan}}">
                                                                            </td>
                                                                            <td>
                                                                                <button type="button" class="btn btn-danger btn-sm btn-hapus-ketentuan">Hapus</button>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </li>
                                                            @empty

                                                            @endforelse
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
                </div>
                <div class="col-12 text-right">
                    <input class="btn btn-primary" button style="float: right" type="submit" value="Tambah Data">
                </div>
            </div>
        </form> --}}
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sortablejs/Sortable.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/image-uploader/image-uploader.js') }}"></script>
    {{-- <script>
        $(document).ready(function() {
            // Autonumeric
            AutoNumeric.multiple('.autonumeric', {
                decimalCharacter: ',',
                digitGroupSeparator: '.',
                decimalPlaces: 0,
                minimumValue: 0,
            });

            // Untuk Item PO
            // Init Sortable
            var listItem = $('#list-item')[0];
            var listItemSortable = new Sortable(listItem, {
                animation: 150,
                ghostClass: 'bg-light',
            });

            // let jumlah_item = 0;
            $('.btn-tambah-item').click(function() {
                // Untuk Produk
                var nama_barang_jasa = $('#nama_barang_jasa_input').val();
                if (nama_barang_jasa == null || nama_barang_jasa == '')
                {
                    Swal.fire({
                        title: "Gagal",
                        text: "Nama Barang / Jasa tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var unit = $('#unit_input').val();
                if (unit == null || unit == '')
                {
                    Swal.fire({
                        title: "Gagal",
                        text: "Unit tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var qty = $('#qty_input').val();
                if (qty == null || qty == '')
                {
                    Swal.fire({
                        title: "Gagal",
                        text: "Quantity tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }

                var harga_satuan = AutoNumeric.getAutoNumericElement('#harga_satuan_input').getNumber();
                if ((harga_satuan == null || harga_satuan == '') && harga_satuan != 0)
                {
                    Swal.fire({
                        title: "Gagal",
                        text: "Harga Satuan tidak boleh kosong",
                        icon: "error",
                        button: "OK",
                    });
                    return false;
                }


                var html = `
                    <li class="list-group-item">
                        <table class="table">
                            <tr>
                                <td style="width: 25%;">
                                    <input type="hidden" name="group_item_purchasing_order_id[]" value="" class="form-control">
                                    <input type="text" name="nama_barang_jasa[]" value="${nama_barang_jasa}" class="form-control">
                                </td>
                                <td style="width: 20%;">
                                    <input type="text" name="unit[]" value="${unit}" class="form-control">
                                </td>
                                <td style="width: 15%;">
                                    <input type="number" name="qty[]" value="${qty}" class="form-control">
                                </td>
                                <td style="width: 20%;">
                                    <input type="text" name="harga_satuan[]" value="${harga_satuan}" class="form-control harga">
                                </td>
                                <td style="width: 20%;" class="d-flex gap-2">
                                    <button type="button" class="btn btn-danger btn-hapus-item">
                                        <i class="link-icon" height="15" width="15" data-feather="trash-2"></i>
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </li>
                `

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
                $(this).closest('.list-group-item').remove();
            });

            // Untuk Catatan
            // Init Sortable
            var listCatatan = $('#list-catatan')[0];
            var listCatatanSortable = new Sortable(listCatatan, {
                animation: 150,
                ghostClass: 'bg-light',
            });

            $('#btn-tambah-catatan').click(function() {
                var catatan = $('#catatan_input').val();
                if (catatan == null || catatan == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Catatan tidak boleh kosong",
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
                                <input type="hidden" class="form-control" name="group_catatan_purchasing_order_id[]" value="">
                                <input type="text" class="form-control" name="catatan[]" value="${catatan}">
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm btn-hapus-catatan">Hapus</button>
                            </td>
                        </tr>
                    </table>
                </li>
                `;
                $('#list-catatan').append(html)
                $('#catatan_input').val('');
            });

            $(document).on('click', '.btn-hapus-catatan', function() {
                $(this).closest('.list-group-item').remove();
            });

            // Untuk Ketentuan
            // Init Sortable
            var listKetentuan = $('#list-ketentuan')[0];
            var listKetentuanSortable = new Sortable(listKetentuan, {
                animation: 150,
                ghostClass: 'bg-light',
            });

            $('#btn-tambah-ketentuan').click(function() {
                var ketentuan = $('#ketentuan_input').val();
                if (ketentuan == null || ketentuan == '') {
                    Swal.fire({
                        title: "Gagal",
                        text: "Ketentuan tidak boleh kosong",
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
                                <input type="hidden" class="form-control" name="group_ketentuan_purchasing_order_id[]" value="">
                                <input type="text" class="form-control" name="ketentuan[]" value="${ketentuan}">
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm btn-hapus-ketentuan">Hapus</button>
                            </td>
                        </tr>
                    </table>
                </li>
                `;
                $('#list-ketentuan').append(html)
                $('#ketentuan_input').val('');
            });

            $(document).on('click', '.btn-hapus-ketentuan', function() {
                $(this).closest('.list-group-item').remove();
            });

            // Tambah Data
            $('#form-update').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                formData.append('_method', 'PUT');
                $('#btn-submit').prop('disabled', true);
                $.ajax({
                    url: $(this).attr('action'),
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
    </script> --}}
@endsection
