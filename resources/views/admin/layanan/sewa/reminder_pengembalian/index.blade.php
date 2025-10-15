@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{asset('assets/vendors/select2/select2.min.css')}}">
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
                    <a href="{{route('dashboard.index')}}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="#">Layanan</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Daftar {{$title}}</li>
            </ol>
        </nav>
        {{-- Deklarasi Status PKP --}}
        <input type="hidden" name="status_pkp" id="status_pkp" value=" {{ $status_pkp === 'perusahaan' ? 1 : 0 }} ">
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{$title}}</h4>
            </div>
        </div>
        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar {{$title}}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table class="table" id="table">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 10%;">No</th>
                                        <th class="text-center">
                                            Nama Customer
                                        </th>
                                        <th class="text-center">
                                            Nama Perusahaan
                                        </th>
                                        <th class="text-center">
                                            Tanggal Mulai Sewa
                                        </th>
                                        <th class="text-center">
                                            Tanggal Selesai Sewa
                                        </th>
                                        <th class="text-center">Total Pembayaran</th>
                                        <th class="text-center">Sisa Hari</th>
                                    </tr>
                                    <tr class="filters">
                                        <th></th>
                                        <th>
                                            <select name="customer_pengembalian_filter" id="customer_pengembalian_filter" class="form-control select2 customer_pengembalian_filter" multiple="">

                                            </select>
                                        </th>
                                        <th>
                                            <select name="perusahaan_pengembalian_filter" id="perusahaan_pengembalian_filter" class="form-control select2 perusahaan_pengembalian_filter" multiple="">

                                            </select>
                                        </th>
                                        <th>
                                            <input type="month" name="tgl_mulai_sewa" id="tgl_mulai_sewa_filter" class="form-control">
                                        </th>
                                        <th>
                                            <input type="month" name="tgl_selesai_sewa" id="tgl_selesai_sewa_filter" class="form-control">
                                        </th>
                                        <th></th>
                                        <th></th>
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
    <!-- Modal Detail Item -->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalDetail">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-detail"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                        {{-- <span aria-hidden="true">&times;</span> --}}
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Item</th>
                                <th>SKU</th>
                                <th>Serial Number</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="{{asset('assets/vendors/select2/select2.min.js')}}"></script>
<script>
    // Filter Table
    $(document).ready(function() {
        // Filter table pengembalian
        $('.customer_pengembalian_filter').select2({
            placeholder: 'Pilih Nama Customer',
            // Ajax Get Data Customer
            ajax: {
                url: "{{route('select2.data_customer')}}",
                dataType: 'json',
                type: 'GET',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                text: item.nama_customer,
                                id: item.id
                            }
                        })
                    }
                },
            }
        })

        $('.perusahaan_pengembalian_filter').select2({
            placeholder: 'Pilih Nama Perusahaan',
            // Ajax Get Data Customer
            ajax: {
                url: "{{route('select2.data_perusahaan')}}",
                dataType: 'json',
                type: 'GET',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                text: item.nama_perusahaan,
                                id: item.nama_perusahaan
                            }
                        })
                    }
                },
            }
        })

        var customer_pengembalian_filter;
        $('.customer_pengembalian_filter').change(function() {
            //
            customer_pengembalian_filter = $(this).val();
            table_pengembalian.draw();
        })

        var perusahaan_pengembalian_filter;
        $('.perusahaan_pengembalian_filter').change(function() {
            //
            perusahaan_pengembalian_filter = $(this).val();
            table_pengembalian.draw();
        })

        var tgl_mulai_sewa_filter;
        $('#tgl_mulai_sewa_filter').change(function() {
            //
            tgl_mulai_sewa_filter = $(this).val();
            table_pengembalian.draw();
        })

        var tgl_selesai_sewa_filter;
        $('#tgl_selesai_sewa_filter').change(function() {
            //
            tgl_selesai_sewa_filter = $(this).val();
            table_pengembalian.draw();
        })

        var tipe_identitas = "";
        @if($status_pkp == "mitra")
            tipe_identitas = 'Mitra Jaya Survey Indonesia';
        @endif

        var table_pengembalian =
            $('#table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: true,
                stateSave: true,
                orderCellsTop: true,
                fixedHeader: true,
                "order": [],
                ajax: {
                    url: "{{route('sewa.reminder-pengembalian.data')}}",
                    data: function(d) {
                        d.customer_id = customer_pengembalian_filter;
                        d.nama_perusahaan = perusahaan_pengembalian_filter;
                        d.tipe_identitas = tipe_identitas;
                        d.tgl_mulai_sewa = tgl_mulai_sewa_filter;
                        d.tgl_selesai_sewa = tgl_selesai_sewa_filter;
                        d.status_pkp = $('#status_pkp').val();
                    },
                },
                columns: [
                    {data: 'no_transaksi', name: 'no_transaksi', className: 'text-center'},
                    {data: 'nama_customer', name: 'nama_customer', className: 'text-center'},
                    {data: 'nama_perusahaan', name: 'nama_perusahaan', className: 'text-center'},
                    {data: 'tgl_mulai_sewa', name: 'tgl_mulai_sewa', orderable: false, className: 'text-center'},
                    {data: 'tgl_selesai_sewa', name: 'tgl_selesai_sewa', orderable: false, className: 'text-center'},
                    {data: 'total_pembayaran', name: 'total_pembayaran', className: 'text-center'},
                    {data: 'sisa_hari', render: function(data, type, row) {
                        if (row.sisa_hari <= 2) {
                            return '<span class="badge bg-danger">'+ row.sisa_hari +'</span>';
                        }
                        else if (row.sisa_hari <= 6 && row.sisa_hari >= 3) {
                            return '<span class="badge bg-warning">'+ row.sisa_hari +'</span>';
                        }
                        else if (row.sisa_hari <= 15 && row.sisa_hari >= 7) {
                            return '<span class="badge bg-warning">'+ row.sisa_hari +'</span>';
                        }
                        else if (row.sisa_hari > 15) {
                            return '<span class="badge bg-success">'+ row.sisa_hari +'</span>';
                        }
                    }, className: 'text-center'},
                ]
            });

        $(document).on('click', '.btn-detail', function(e) {
            e.preventDefault();
            var id = $(this).data('id');

            $.ajax({
                url: "{{url('layanan/sewa/')}}" + '/' + id + '/detail-item',
                type: "GET",
                beforeSend: function() {
                    Swal.fire({
                        title: "Mohon Tunggu",
                        text: "Sedang mengambil data",
                        icon: "info",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        timerProgressBar: true,
                        timer: 5000,
                    });
                },
                success: function(res) {
                    Swal.close();
                    $('#modalDetail .modal-body table tbody').empty();
                    $('#title-detail').text('Detail Sewa ' + res.no_transaksi);
                    // $('#modalDetail .modal-body').html(res);
                    for (var i=0; i<(res.data.length); i++)
                    {
                        var no = i + 1;

                        if (res.data[i].produk_id != null)
                        {
                            var nama_item = res.data[i].alat + ' - ' + res.data[i].brand + ' - ' + res.data[i].tipe;
                            var sku = res.data[i].sku_produk;
                            var serial_number = res.data[i].serial_number;
                            var jumlah = 1;
                            var keterangan = '';
                        }
                        else if (res.data[i].aksesoris_id != null)
                        {
                            var nama_item = res.data[i].nama_aksesoris;
                            var sku = res.data[i].sku_aksesoris;
                            var serial_number = '';
                            var jumlah = res.data[i].qty_aksesoris;
                            var keterangan = res.data[i].keterangan;
                        }

                        $('#modalDetail .modal-body table tbody').append(`
                            <tr>
                                <td>` + no + `</td>
                                <td>` + nama_item + `</td>
                                <td>` + sku + `</td>
                                <td>` + serial_number + `</td>
                                <td>` + jumlah + `</td>
                                <td>` + keterangan + `</td>
                            </tr>
                        `);
                    }
                    $('#modalDetail').modal('show');
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire({
                        title: "Failed!",
                        text: "Data Gagal Diambil! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                        icon: "error",
                        button: "OK",
                    });
                }
            })
        })
    })
</script>

@endsection
