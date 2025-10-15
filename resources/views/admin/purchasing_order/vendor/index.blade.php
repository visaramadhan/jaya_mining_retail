@extends('admin.layouts.global')
@section('style')
    <style>
        .kecil{
            max-width: 500px !important;
            white-space: normal !important;
            width: 100%;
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
                <li class="breadcrumb-item active" aria-current="page">Daftar {{$title}}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{$title}}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                {{-- <a class="btn btn-success mx-2" href="{{route('vendor.export')}}" target="_blank">
                    Export
                </a> --}}
                <a href="{{route('vendor.create')}}" class="btn btn-primary" target="_blank">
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
                            <table id="table" class="table">
                                <thead>
                                    <tr>
                                        <th class="p-1 text-center">No</th>
                                        <th class="p-2">Kode</th>
                                        <th class="p-2">VCD</th>
                                        <th class="p-2">Nama Vendor</th>
                                        <th class="p-2">Status PPN</th>
                                        <th class="p-2">Nama</th>
                                        <th class="p-2">No Telp</th>
                                        <th class="p-2">Brand</th>
                                        <th class="p-2">Tipe Alat</th>
                                        <th class="p-1">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($vendors as $key => $vendor)
                                        <tr>
                                            <td class="text-center"> {{$key + 1}} </td>
                                            <td> {{$vendor->kode}} </td>
                                            <td> {{$vendor->vcd}} </td>
                                            <td> {{$vendor->nama_vendor}} </td>
                                            <td>
                                                @if($vendor->status_ppn == 1)
                                                    PPN
                                                @else
                                                    Non PPN
                                                @endif
                                            </td>
                                            <td> {{$vendor->nama}} </td>
                                            <td> {{$vendor->no_telp}} </td>
                                            <td>
                                                @foreach ($vendor->vendor_brands as $vendor_brand)
                                                    @if($loop->last)
                                                        {{$vendor_brand->nama_brand}}
                                                    @else
                                                        {{$vendor_brand->nama_brand}},
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach ($vendor->vendor_tipe_alats as $vendor_tipe_alat)
                                                    @if($loop->last)
                                                        {{$vendor_tipe_alat->nama_tipe_alat}}
                                                    @else
                                                        {{$vendor_tipe_alat->nama_tipe_alat}},
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                <a href="{{route('vendor.edit', $vendor->id)}}"
                                                    class="btn btn-sm btn-primary my-2" data-id=""
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                                    <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                                                </a>
                                                <a href="{{route('vendor.destroy', $vendor->id)}}"
                                                    class="btn btn-sm btn-danger my-2" data-id=""
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus">
                                                    <i class="link-icon" height="19" width="19" data-feather="trash"></i>
                                                </a>

                                            </td>
                                        </tr>
                                    @endforeach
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
            responsive: true,
            autoWidth: true,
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
