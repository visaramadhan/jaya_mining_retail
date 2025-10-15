@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/image-uploader/image-uploader.css') }}">
    <style>
        table {
            /* Fixed Table */
            /* table-layout: fixed; */
        }

        td {
            /* white-space: normal !important;
                word-wrap: break-word; */
        }
    </style>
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
                    <a href="{{ route('pembayaran.index', $status_pkp) }}">Daftar Pembayaran</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        <form action="{{ route('pembayaran.update', $nomor_invoices->id) }}" id="form-update" method="POST">
            @method('PUT')
            @csrf
            <input type="hidden" name="status_pkp" id="status_pkp" value=" {{ $status_pkp === 'perusahaan' ? 1 : 0 }} ">
            <input type="hidden" name="tipe_transaksi" id="tipe_transaksi" value=" {{ $status }} ">
            <div class="row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Pembayaran</h5>
                            <div class="col-12" id="form-pembayaran">
                                <div class="row">

                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="total_pembayaran" class="form-label">
                                            <h6>Total Pembayaran</h6>
                                        </label>
                                        <input type="text" name="total_pembayaran" id="total_pembayaran" class="form-control harga"
                                            value="{{ $nomor_invoices->total_pembayaran }}" readonly>
                                    </div>

                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="tgl_pembayaran" class="form-label">
                                            <h6>Tanggal Pembayaran</h6>
                                        </label>
                                        <input type="date" name="tgl_pembayaran" id="tgl_pembayaran" class="form-control"
                                            value="{{ $nomor_invoices->tgl_pembayaran }}">
                                    </div>

                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="tgl_jatuh_tempo" class="form-label">
                                            <h6>Tanggal Jatuh Tempo</h6>
                                        </label>
                                        <input type="date" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo" class="form-control"
                                            value="{{ $nomor_invoices->tgl_jatuh_tempo }}">
                                    </div>

                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="status_pembayaran" class="form-label">
                                            <h6>Status Pembayaran</h6>
                                        </label>
                                        <select name="status_pembayaran" id="status_pembayaran" class="form-select select-2" data-width="100%">
                                            <option value="0" {{ $nomor_invoices->status_pembayaran == 0 ? 'selected' : '' }}>Belum Lunas</option>
                                            <option value="1" {{ $nomor_invoices->status_pembayaran == 1 ? 'selected' : '' }}>Lunas</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="status_invoice" class="form-label">
                                            <h6>Status Invoice</h6>
                                        </label>
                                        <select name="status_invoice" id="status_invoice" class="form-select select-2" data-width="100%">
                                            <option value="0" {{ $nomor_invoices->status_invoice == 0 ? 'selected' : '' }}>Proses</option>
                                            <option value="1" {{ $nomor_invoices->status_invoice == 1 ? 'selected' : '' }}>Selesai</option>
                                            <option value="2" {{ $nomor_invoices->status_invoice == 2 ? 'selected' : '' }}>Gagal</option>
                                        </select>
                                    </div>

                                    @if($status != 'jual' && $status != 'termin_jual')
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="pph_23" class="form-label">
                                                <h6>PPh 23</h6>
                                            </label>
                                            <input type="text" name="pph_23" id="pph_23" class="form-control harga"
                                                value="{{ $nomor_invoices->pph_23 }}">
                                        </div>
                                    @endif

                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="cashback" class="form-label">
                                            <h6>Cashback</h6>
                                        </label>
                                        <input type="text" name="cashback" id="cashback" class="form-control harga"
                                            value="{{ $nomor_invoices->cashback }}">
                                    </div>

                                    @if($status == 'sewa' || $status == 'termin_sewa'
                                        ||$status == 'jual' || $status == 'termin_jual')

                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="biaya_pengiriman" class="form-label">
                                                <h6>Biaya Pengiriman (Yang harus dibayar)</h6>
                                            </label>
                                            <input type="text" id="biaya_pengiriman" class="form-control harga"
                                                value="{{ $nomor_invoices->biaya_pengiriman }}" disabled>
                                        </div>

                                    @endif
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="tipe_pembayaran" class="form-label">
                                            <h6>Tipe Pembayaran</h6>
                                        </label>
                                        <select name="tipe_pembayaran" id="tipe_pembayaran" class="form-select select-2" data-width="100%">
                                            <option value="" {{ $nomor_invoices->tipe_pembayaran == '' ? 'selected' : '' }} disabled>Pilih Tipe Pembayaran</option>
                                            <option value="tunai" {{ $nomor_invoices->tipe_pembayaran == 'tunai' ? 'selected' : '' }}>Tunai</option>
                                            <option value="transfer_jaya" {{ $nomor_invoices->tipe_pembayaran == 'transfer_jaya' ? 'selected' : '' }}>Transfer Jaya</option>
                                            <option value="transfer_personal" {{ $nomor_invoices->tipe_pembayaran == 'transfer_personal' ? 'selected' : '' }}>Transfer Personal</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="mekanisme_payment" class="form-label">
                                            <h6>Mekanisme Payment</h6>
                                        </label>
                                        <select name="mekanisme_payment" id="mekanisme_payment" class="form-select select-2" data-width="100%">
                                            <option value="" {{ $nomor_invoices->mekanisme_payment == '' ? 'selected' : '' }} disabled>Pilih Mekanisme Payment</option>
                                            <option value="top" {{ $nomor_invoices->mekanisme_payment == 'top' ? 'selected' : '' }}>TOP</option>
                                            <option value="cbd" {{ $nomor_invoices->mekanisme_payment == 'cbd' ? 'selected' : '' }}>CBD</option>
                                            <option value="cod" {{ $nomor_invoices->mekanisme_payment == 'cod' ? 'selected' : '' }}>COD</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="no_faktur" class="form-label">
                                            <h6>Nomor Faktur</h6>
                                        </label>
                                        <input type="text" name="no_faktur" id="no_faktur" class="form-control"
                                            value="{{ $nomor_invoices->no_faktur }}">
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="tgl_faktur" class="form-label">
                                            <h6>Tanggal Faktur</h6>
                                        </label>
                                        <input type="date" name="tgl_faktur" id="tgl_faktur" class="form-control"
                                            value="{{ $nomor_invoices->tgl_faktur }}">
                                    </div>
                                    <div class="col-lg-6 col-sm-12 my-3">
                                        <label for="no_bupot" class="form-label">
                                            <h6>Nomor Bupot</h6>
                                        </label>
                                        <input type="text" name="no_bupot" id="no_bupot" class="form-control"
                                            value="{{ $nomor_invoices->no_bupot }}">
                                    </div>
                                    @if($status == 'sewa' || $status == 'termin_sewa' ||
                                        $status == 'jual' || $status == 'termin_jual' ||
                                        $status == 'service_kalibrasi')
                                        <div class="col-12 my-3">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Nama Produk / Aksesoris</th>
                                                        <th>Harga</th>

                                                        @if($status != 'service_kalibrasi')
                                                            <th>Diskon</th>
                                                        @endif

                                                        <th>Biaya Pengiriman</th>
                                                        <th>PPn</th>
                                                        <th>Jumlah Dibayar</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if($status == 'sewa' || $status == 'termin_sewa')
                                                        @foreach ($group_item_sewa as $item)
                                                            <tr>
                                                                <td>
                                                                    <input type="hidden" name="group_item_sewa_id[]" value="{{ $item->id }}">
                                                                    @if($item->produk_id != null)
                                                                        <input type="text" name="nama_produk_aksesoris[]" value="{{ $item->alat }} - {{ $item->brand }} - {{ $item->tipe }}" class="form-control" readonly>
                                                                    @elseif ($item->aksesoris_id != null)
                                                                        <input type="text" name="nama_produk_aksesoris[]" value="{{ $item->nama_aksesoris }} - {{ $item->keterangan }}" class="form-control" readonly>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if($status == 'termin_sewa')
                                                                        <input type="text" name="harga_produk_aksesoris[]" value="{{ $item->harga * $nomor_invoices->persentase / 100 }}" class="form-control harga" readonly>
                                                                    @else
                                                                        <input type="text" name="harga_produk_aksesoris[]" value="{{ $item->harga }}" class="form-control harga" readonly>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="diskon[]" value="{{ $item->diskon }}" class="form-control harga">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="biaya_pengiriman[]" value="{{ $item->biaya_pengiriman }}" class="form-control harga">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="ppn[]" value="{{ $item->ppn }}" class="form-control harga" disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="jumlah_dibayar[]" value="{{ $item->jumlah_dibayar }}" class="form-control harga">
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @elseif ($status == 'jual' || $status == 'termin_jual')
                                                        @foreach ($group_item_jual as $item)
                                                            <tr>
                                                                <td>
                                                                    <input type="hidden" name="group_item_jual_id[]" value="{{ $item->id }}">
                                                                    @if($item->produk_id != null)
                                                                        <input type="text" name="nama_produk_aksesoris[]" value="{{ $item->alat }} - {{ $item->brand }} - {{ $item->tipe }}" class="form-control" readonly>
                                                                    @elseif ($item->aksesoris_id != null)
                                                                        <input type="text" name="nama_produk_aksesoris[]" value="{{ $item->nama_aksesoris }} - {{ $item->keterangan }}" class="form-control" readonly>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if($status == 'termin_jual')
                                                                        <input type="text" name="harga_produk_aksesoris[]" value="{{ $item->harga * $nomor_invoices->persentase / 100 }}" class="form-control harga" readonly>
                                                                    @else
                                                                        <input type="text" name="harga_produk_aksesoris[]" value="{{ $item->harga }}" class="form-control harga" readonly>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="diskon[]" value="{{ $item->diskon }}" class="form-control harga">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="biaya_pengiriman[]" value="{{ $item->biaya_pengiriman }}" class="form-control harga">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="ppn[]" value="{{ $item->ppn }}" class="form-control harga" disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="jumlah_dibayar[]" value="{{ $item->jumlah_dibayar }}" class="form-control harga">
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @elseif ($status == 'service_kalibrasi')
                                                        @foreach ($group_barang_service_kalibrasi as $item)
                                                                <tr>
                                                                    <td>
                                                                        <input type="hidden" name="group_barang_service_kalibrasi_id[]" value="{{ $item->id }}">
                                                                        <input type="text" name="nama_barang_service_kalibrasi[]" value="{{ $item->kategori }} - {{ $item->brand }} - {{ $item->tipe }} - {{ $item->serial_number }}" class="form-control" readonly>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="harga_barang_service_kalibrasi[]" value="{{ $item->harga }}" class="form-control harga" readonly>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="biaya_pengiriman[]" value="{{ $item->biaya_pengiriman }}" class="form-control harga">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="ppn[]" value="{{ $item->ppn }}" class="form-control harga" disabled>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="jumlah_dibayar[]" value="{{ $item->jumlah_dibayar }}" class="form-control harga">
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="col-lg-6 col-sm-12 my-3">
                                            <label for="jumlah_dibayar" class="form-label">
                                                <h6>Jumlah Dibayar</h6>
                                            </label>
                                            <input type="text" name="jumlah_dibayar" id="jumlah_dibayar" class="form-control harga"
                                                value="{{ $nomor_invoices->jumlah_dibayar }}">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 text-right">
                    <input class="btn btn-primary" button style="float: right" type="submit" value="Update Data">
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

            // Init autonumeric buat harga
            AutoNumeric.multiple('.harga', {
                decimalCharacter: ',',
                digitGroupSeparator: '.',
                decimalPlaces: 0,
                minimumValue: 0,
            });

            // Update Data
            $('#form-update').submit(function(e) {
                e.preventDefault();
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
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            timer: 60000,
                        });
                    },
                    success: function(res) {
                        if (res.status == 'success') {
                            $('#table').DataTable().ajax.reload(null, false);
                            Swal.fire({
                                title: "Sukses",
                                text: "Data berhasil diubah",
                                icon: "success",
                            })
                        }
                        if (res.status == 'error') {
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
        });
    </script>
@endsection
