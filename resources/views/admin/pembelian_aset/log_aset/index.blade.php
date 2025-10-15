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
                <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
            </ol>
        </nav>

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
                            <table id="table" class="table">
                                <thead>
                                    <tr>
                                        <th style="width: 3%;">No</th>
                                        <th class="text-center">Nama Produk / Aksesoris</th>
                                        <th class="text-center">Serial Number / Keterangan</th>
                                        <th class="text-center">Dari</th>
                                        <th class="text-center">Ke</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Tanggal</th>
                                        <th class="text-center">Value</th>
                                        <th class="text-center">Dipindah Oleh</th>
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
@endsection

@section('script')

<script src="{{asset('assets/vendors/select2/select2.min.js')}}"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{route('log-aset.data')}}"
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'nama_produk_aksesoris', name: 'nama_produk_aksesoris', className: 'text-center'},
                { data: 'serial_number_keterangan', name: 'serial_number_keterangan', className: 'text-center'},
                { data: 'dari', name: 'dari', className: 'text-center'},
                { data: 'ke', name: 'ke', className: 'text-center'},
                { data: 'jumlah', name: 'jumlah', className: 'text-center'},
                { data: 'tanggal', name: 'tanggal', className: 'text-center'},
                { data: 'value', name: 'value', className: 'text-center'},
                { data: 'name', name: 'name', className: 'text-center'},
            ],
            "drawCallback": function() {
                feather.replace();
                AutoNumeric.multiple('.autonumeric', {
                    decimalCharacter: ',',
                    digitGroupSeparator: '.',
                    decimalPlaces: 0,
                    minimumValue: 0,
                });
            },
        });

        // Deklarasi ID
        var id;

        $(document).on('change', '.edit-value', function(e) {
            e.preventDefault();
            id = $(this).data('id');
            var value = $(this).val();
            $.ajax({
                url: "{{url('pembelian-aset/log-aset')}}" + '/' + id,
                method: "PUT",
                data: {
                    value: value
                },
                success: function(res) {
                    // $('#edit-value').val(res.data.value);
                    // $('#edit-value').attr('data-id', id);
                    console.log(res);
                }
            });
        })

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
    });
</script>

@endsection
