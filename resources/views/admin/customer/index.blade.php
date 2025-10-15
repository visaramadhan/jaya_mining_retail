@extends('admin.layouts.global')
@section('style')
    <style>
        /* .kecil{
            max-width: 500px !important;
            white-space: normal !important;
            width: 100%;
        } */
    </style>
@endsection
@section('content')
    <div class = "page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{route('dashboard.index')}}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Daftar {{$title}}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{$title}}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                <a class="btn btn-success mx-2" href="{{route('customer.export')}}" target="_blank">
                    Export
                </a>
                <a href="{{route('customer.create')}}" class="btn btn-primary" target="_blank">
                    + Tambah {{$title}}
                </a>
            </div>
        </div>
        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar {{$title}}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table id="table" class="table" style="min-width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>Nama Customer</th>
                                        <th>Grade Customer</th>
                                        <th>Tipe Identitas</th>
                                        <th>Nomor Identitas</th>
                                        <th>Tanggal Lahir</th>
                                        <th class="text-center">Alamat</th>
                                        <th>Email</th>
                                        <th>No HP</th>
                                        <th>Asal Perusahaan</th>
                                        {{-- <th>Jumlah Pembayaran</th>
                                        <th>Sisa Hutang</th> --}}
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
@endsection

@section('script')

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            processing: true,
            serverSide: true,
            // responsive: true,
            // autoWidth: false,
            scrollX: true,
            ajax: {
                url: "{{route('customer.data')}}"
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center p-1'},
                {data: 'nama_customer', name: 'nama_customer', className: 'text-center p-2'},
                {data: 'grade_customer', name: 'grade_customer', className: 'text-center p-2'},
                {data: 'tipe_identitas', name: 'tipe_identitas', className: 'text-center p-2'},
                {data: 'no_identitas', name: 'no_identitas', className: 'text-center p-2'},
                {data: 'tgl_lahir', name: 'tgl_lahir', className: 'text-center p-2'},
                {data: 'alamat_customer', name: 'alamat_customer', width: '250px',},
                {data: 'email_customer', name: 'email_customer', className: 'text-center p-2'},
                {data: 'no_hp_customer', name: 'no_hp_customer', className: 'text-center p-2'},
                {data: 'nama_perusahaan', name: 'nama_perusahaan', className: 'text-center p-2'},
                {data: 'Aksi', name: 'Aksi', className: 'text-center p-1', orderable: false, searchable: false},
            ],
            "drawCallback": function( settings ) {
                feather.replace();
            },
        });

        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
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
                        url: "{{url('customer')}}" + '/' + id,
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
                                $('#table').DataTable().ajax.reload(null, false);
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
        });
    });
</script>

@endsection
