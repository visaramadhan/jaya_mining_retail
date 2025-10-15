@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{asset('assets/vendors/select2/select2.min.css')}}">
@endsection
@section('content')
    <div class="page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Daftar {{$title}}</li>
            </ol>
        </nav>
        {{-- Deklarasi Status PKP --}}
        <input type="hidden" name="status_pkp" id="status_pkp" value=" {{ $status_pkp === 'perusahaan' ? 1 : 0 }} ">
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">Daftar {{$title}}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                <a class="btn btn-primary" href="{{route('penawaran.create', $status_pkp)}}" target="">
                    + Tambah {{$title}}
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar Penawaran</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table class="table" id="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">No Penawaran</th>
                                        <th class="text-center">
                                            Tanggal Penawaran
                                        </th>
                                        <th class="text-center">
                                            Nama Customer
                                        </th>
                                        <th class="text-center">
                                            Tipe Penawaran
                                        </th>
                                        <th class="text-center">Total Pembayaran</th>
                                        <th class="text-center">
                                            Status Penawaran
                                        </th>
                                        <th class="text-center">Dibuat Oleh</th>
                                        <th class="text-center">Diupdate Oleh</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                    <tr class="filters">
                                        <th></th>
                                        <th></th>
                                        <th>
                                            <input type="month" name="tgl_penawaran" id="tgl_penawaran_filter" class="form-control">
                                        </th>
                                        <th>
                                            <select name="customer_filter" id="customer_filter" class="form-control" multiple="">

                                            </select>
                                        </th>
                                        <th>
                                            <select name="tipe_penawaran" id="tipe_penawaran_filter" class="form-control select2">
                                                <option value="" disabled selected>Pilih Tipe</option>
                                                <option value="1">Sewa</option>
                                                <option value="2">Jual</option>
                                                <option value="3">Jasa</option>
                                                <option value="4">Service / Kalibrasi</option>
                                            </select>
                                        </th>
                                        <th></th>
                                        <th>
                                            <select name="status_penawaran" id="status_penawaran_filter" class="form-control select2">
                                                <option value="" disabled selected>Pilih Tipe</option>
                                                <option value="0">Proses</option>
                                                <option value="1">Berhasil</option>
                                                <option value="2">Gagal</option>
                                            </select>
                                        </th>
                                        <th></th>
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
@endsection
@section('script')
    <script src="{{asset('assets/vendors/select2/select2.min.js')}}"></script>
    <script>
        $(document).ready(function() {

        // Declare status_pkp
        var status_pkp = $('#status_pkp').val();
        $('.select2').select2();
        // Filter table penawaran
        $('#customer_filter').select2({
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
        });

        var customer_filter;
        $('#customer_filter').change(function() {
            customer_filter = $(this).val();
            table.draw();
        })

        var tgl_penawaran_filter;
        $('#tgl_penawaran_filter').change(function() {
            tgl_penawaran_filter = $(this).val();
            table.draw();
        })

        var tipe_penawaran_filter;
        $('#tipe_penawaran_filter').change(function() {
            tipe_penawaran_filter = $(this).val();
            table.draw();
        })

        var status_penawaran_filter;
        $('#status_penawaran_filter').change(function() {
            status_penawaran_filter = $(this).val();
            table.draw();
        })

        var table =
            $('#table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: true,
                stateSave: true,
                orderCellsTop: true,
                fixedHeader: true,
                ajax: {
                    url: "{{route('penawaran.data')}}",
                    data: function(d) {
                        d.customer_id = customer_filter;
                        d.tgl_penawaran = tgl_penawaran_filter;
                        d.tipe_penawaran = tipe_penawaran_filter;
                        d.status_penawaran = status_penawaran_filter;
                        d.status_pkp = status_pkp;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                    {data: 'no_penawaran', name: 'no_penawaran', className: 'text-center'},
                    {data: 'tgl_penawaran', name: 'tgl_penawaran', orderable: false, className: 'text-center'},
                    {data: 'nama_customer', name: 'nama_customer', className: 'text-center'},
                    {data: null, render: function(data, type, row) {
                        if (row.tipe_penawaran == 1) {
                            return 'Sewa';
                        }
                        else if (row.tipe_penawaran == 2) {
                            return 'Jual';
                        }
                        else if (row.tipe_penawaran == 3) {
                            return 'Jasa';
                        }
                        else if (row.tipe_penawaran == 4) {
                            return 'Service';
                        }
                        else if (row.tipe_penawaran == 5) {
                            return 'Kalibrasi';
                        }
                    }, orderable: false, className: 'text-center'},
                    {data: 'total_pembayaran', name: 'total_pembayaran', orderable: false, className: 'text-center'},
                    {data: null, render: function(data, type, row) {
                        if (row.status_penawaran == 0) {
                            return `
                            <div class="btn-group">
                                <button type="button" class="btn btn-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Processing
                                </button>
                                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(119px, 35px, 0px); top: 0px; left: 0px; will-change: transform;">
                                    <div class="dropdown-divider"></div>
                                    <button class="dropdown-item dropdown-penawaran" data-id="` + row.id + `" data-value="1"> Berhasil </button>
                                    <button class="dropdown-item dropdown-penawaran" data-id="` + row.id + `" data-value="2"> Gagal </button>
                                </div>
                            </div>
                            `
                            // return '<span class="badge badge-warning">Processing</span>';
                        }
                        else if (row.status_penawaran == 1) {
                            return '<button type="button" class="btn btn-success btn-sm">Berhasil</button>';
                            // return '<span class="badge badge-success">Berhasil</span>';
                        }
                        else if (row.status_penawaran == 2) {
                            return `<button type="button" class="btn btn-danger btn-sm">Gagal</button>
                            <p>` + row.catatan + `</p>
                            `;
                            // return '<span class="badge badge-danger">Gagal</span>';
                        }
                    }, orderable: false, className: 'text-center'},
                    {data: 'created_by', name: 'created_by', className: 'text-center'},
                    {data: 'updated_by', name: 'updated_by', className: 'text-center'},
                    {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
                ],
                // Buat call icon datafeather
                "drawCallback": function( settings ) {
                    feather.replace();
                },
            });
            // Ubah Status Penawaran
            $('body').on('click', '.dropdown-penawaran', function(e) {
                var id = $(this).data('id');
                var value = $(this).data('value');

                Swal.fire({
                    title: "Ubah Status Penawaran",
                    text: "Apakah anda yakin ingin mengubah status penawaran ini?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya",
                    cancelButtonText: "Batal",
                    dangerMode: true
                }).then((willUpdate) => {
                    if (willUpdate.isConfirmed && value == 1) {
                        Swal.fire({
                            title: "Status Transaksi",
                            text: "Apakah Penawaran dibuatkan transaksi?",
                            icon: "warning",
                            showDenyButton: true,
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            denyButtonColor: "#d33",
                            cancelButtonColor: "#808080",
                            confirmButtonText: "Ya",
                            denyButtonText: "Tidak",
                            cancelButtonText: "Batal",
                            dangerMode: true
                        }).then((status_transaksi) => {
                            if (status_transaksi.isConfirmed) {
                                var status_transaksi = 1;
                                Swal.fire({
                                    title: "Status PKP",
                                    text: "Apakah transaksi termasuk PKP?",
                                    icon: "warning",
                                    showDenyButton: true,
                                    showCancelButton: true,
                                    confirmButtonColor: "#3085d6",
                                    denyButtonColor: "#d33",
                                    cancelButtonColor: "#808080",
                                    confirmButtonText: "Ya",
                                    denyButtonText: "Tidak",
                                    cancelButtonText: "Batal",
                                    dangerMode: true
                                }).then((pkp) => {
                                    // console.log(pkp);
                                    // return false;
                                    if (pkp.isConfirmed || pkp.isDenied) {
                                        // console.log(pkp)
                                        // return false;
                                        if (pkp.isConfirmed) {
                                            var status_pkp = 1;
                                        }
                                        else {
                                            var status_pkp = 0;
                                        }
                                        Swal.fire({
                                            title: "Apakah transaksi dibuatkan Proforma / Invoice?",
                                            // icon: "warning",
                                            input: "select",
                                            inputLabel: "Pilih Tipe Transaksi",
                                            inputOptions: {
                                                // 0: "Tidak",
                                                1: "Proforma",
                                                2: "Invoice",
                                            },
                                            // showDenyButton: true,
                                            showCancelButton: true,
                                            confirmButtonColor: "#3085d6",
                                            // denyButtonColor: "#d33",
                                            cancelButtonColor: "#808080",
                                            confirmButtonText: "Ya",
                                            cancelButtonText: "Batal",
                                            // denyButtonText: "Tidak",
                                            dangerMode: true
                                        }).then((willCreateInvoice) => {
                                            // console.log(willCreateInvoice)
                                            // return false;
                                            var status_proforma_invoice = willCreateInvoice.value;
                                            if (willCreateInvoice.isConfirmed) {
                                                $.ajax({
                                                    url: "{{url('penawaran')}}" + '/' + id + '/update-status',
                                                    type: "PUT",
                                                    data: {
                                                        status_penawaran: value,
                                                        status_proforma_invoice: status_proforma_invoice,
                                                        status_pkp: status_pkp,
                                                        status_transaksi: status_transaksi,
                                                    },
                                                    timeout: 60000,
                                                    beforeSend: function() {
                                                        Swal.fire({
                                                            title: "Mohon Tunggu",
                                                            text: "Sedang mengirim data",
                                                            icon: "info",
                                                            showConfirmButton: false,
                                                            allowOutsideClick: false,
                                                            allowEscapeKey: false,
                                                            timer: 60000
                                                        });
                                                    },
                                                    success: function(res) {
                                                        if (res.status == 'success')
                                                        {
                                                            $('#table').DataTable().ajax.reload(null, false);
                                                            Swal.fire({
                                                                title: "Sukses",
                                                                text: "Status penawaran berhasil diubah! Jangan lupa tambahkan Item pada Transaksi!",
                                                                icon: "success",
                                                                confirmButtonText: "OK",
                                                            });
                                                        }
                                                        else if (res.status == 'error')
                                                        {
                                                            Swal.fire({
                                                                title: "Gagal!",
                                                                text: res.message,
                                                                icon: "error",
                                                                confirmButtonText: "OK",
                                                            });
                                                        }
                                                    },
                                                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                                                        Swal.fire({
                                                            title: "Failed!",
                                                            text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                                            icon: "error",
                                                            confirmButtonText: "OK",
                                                        });
                                                    }
                                                });
                                            }
                                            else if (willCreateInvoice.isDenied) {
                                                $.ajax({
                                                    url: "{{url('penawaran')}}" + '/' + id + '/update-status',
                                                    type: "PUT",
                                                    data: {
                                                        status_penawaran: value,
                                                        status_proforma_invoice: status_proforma_invoice,
                                                        status_pkp: status_pkp,
                                                        status_transaksi: status_transaksi,
                                                    },
                                                    timeout: 60000,
                                                    beforeSend: function() {
                                                        Swal.fire({
                                                            title: "Mohon Tunggu",
                                                            text: "Sedang mengirim data",
                                                            icon: "info",
                                                            showConfirmButton: false,
                                                            allowOutsideClick: false,
                                                            allowEscapeKey: false,
                                                            timer: 60000
                                                        });
                                                    },
                                                    success: function(res) {
                                                        if (res.status == 'success')
                                                        {
                                                            Swal.fire({
                                                                title: "Sukses",
                                                                text: "Status penawaran berhasil diubah! Jangan lupa tambahkan Item pada Transaksi!",
                                                                icon: "success",
                                                                confirmButtonText: "OK",
                                                            });
                                                        }
                                                        else if (res.status == 'error')
                                                        {
                                                            Swal.fire({
                                                                title: "Gagal!",
                                                                text: res.message,
                                                                icon: "error",
                                                                confirmButtonText: "OK",
                                                            });
                                                        }
                                                    },
                                                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                                                        Swal.fire({
                                                            title: "Failed!",
                                                            text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                                            icon: "error",
                                                            confirmButtonText: "OK",
                                                        });
                                                    }
                                                });
                                            }
                                            else {
                                                Swal.fire({
                                                    title: "Dibatalkan",
                                                    text: "Status penawaran batal diubah!",
                                                    icon: "info",
                                                    confirmButtonText: "OK",
                                                });
                                            }
                                        })
                                        // else {
                                        //     var status_pkp = 0;
                                        //     $.ajax({
                                        //         url: "{{url('penawaran')}}" + '/' + id + '/update-status',
                                        //         type: "PUT",
                                        //         data: {
                                        //             status_penawaran: value,
                                        //             status_invoice: 2,
                                        //             status_pkp: status_pkp,
                                        //             status_transaksi: status_transaksi,
                                        //         },
                                        //         timeout: 60000,
                                        //         beforeSend: function() {
                                        //             Swal.fire({
                                        //                 title: "Mohon Tunggu",
                                        //                 text: "Sedang mengirim data",
                                        //                 icon: "info",
                                        //                 showConfirmButton: false,
                                        //                 allowOutsideClick: false,
                                        //                 allowEscapeKey: false,
                                        //                 timer: 60000
                                        //             });
                                        //         },
                                        //         success: function(res) {
                                        //             if (res.status == 'success')
                                        //             {
                                        //                 $('#table').DataTable().ajax.reload(null, false);
                                        //                 Swal.fire({
                                        //                     title: "Sukses",
                                        //                     text: "Status penawaran berhasil diubah! Jangan lupa tambahkan Item pada Transaksi!",
                                        //                     icon: "success",
                                        //                     confirmButtonText: "OK",
                                        //                 });
                                        //             }
                                        //             else if (res.status == 'error')
                                        //             {
                                        //                 Swal.fire({
                                        //                     title: "Gagal!",
                                        //                     text: res.message,
                                        //                     icon: "error",
                                        //                     confirmButtonText: "OK",
                                        //                 });
                                        //             }
                                        //         },
                                        //         error: function(XMLHttpRequest, textStatus, errorThrown) {
                                        //             Swal.fire({
                                        //                 title: "Failed!",
                                        //                 text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                        //                 icon: "error",
                                        //                 confirmButtonText: "OK",
                                        //             });
                                        //         }
                                        //     });
                                        // }
                                    }
                                    else {
                                        Swal.fire({
                                            title: "Dibatalkan",
                                            text: "Status penawaran batal diubah!",
                                            icon: "info",
                                            confirmButtonText: "OK",
                                        });
                                    }
                                });
                            }
                            else if (status_transaksi.isDenied) {
                                var status_transaksi = 0;
                                $.ajax({
                                    url: "{{url('penawaran')}}" + '/' + id + '/update-status',
                                    type: "PUT",
                                    data: {
                                        status_penawaran: value,
                                        status_transaksi: status_transaksi,
                                    },
                                    timeout: 60000,
                                    beforeSend: function() {
                                        Swal.fire({
                                            title: "Mohon Tunggu",
                                            text: "Sedang mengirim data",
                                            icon: "info",
                                            showConfirmButton: false,
                                            allowOutsideClick: false,
                                            allowEscapeKey: false,
                                            timer: 60000
                                        });
                                    },
                                    success: function(res) {
                                        if (res.status == 'success')
                                        {
                                            $('#table').DataTable().ajax.reload(null, false);
                                            Swal.fire({
                                                title: "Sukses",
                                                text: "Status penawaran berhasil diubah! Jangan lupa tambahkan Item pada Transaksi!",
                                                icon: "success",
                                                confirmButtonText: "OK",
                                            });
                                        }
                                        else if (res.status == 'error')
                                        {
                                            Swal.fire({
                                                title: "Gagal!",
                                                text: res.message,
                                                icon: "error",
                                                confirmButtonText: "OK",
                                            });
                                        }
                                    },
                                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                                        Swal.fire({
                                            title: "Failed!",
                                            text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                            icon: "error",
                                            confirmButtonText: "OK",
                                        });
                                    }
                                });
                            }
                        })

                    }
                    else if (willUpdate.isConfirmed && value == 2) {
                        Swal.fire({
                            title: "Masukkan Catatan!",
                            // icon: "warning",
                            input: "text",
                            inputLabel: "Catatan",
                            // showDenyButton: true,
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            // denyButtonColor: "#d33",
                            cancelButtonColor: "#808080",
                            confirmButtonText: "Ya",
                            cancelButtonText: "Batal",
                            // denyButtonText: "Tidak",
                            dangerMode: true
                        }).then((willGagal) => {
                            if (willGagal.isConfirmed) {
                                var catatan = willGagal.value;

                                if (catatan == '') {
                                    Swal.fire({
                                        title: "Gagal!",
                                        text: "Catatan tidak boleh kosong!",
                                        icon: "error",
                                        confirmButtonText: "OK",
                                    });
                                    return false;
                                }

                                $.ajax({
                                    url: "{{url('penawaran')}}" + '/' + id + '/update-status',
                                    type: "PUT",
                                    data: {
                                        status_penawaran: value,
                                        catatan: catatan,
                                    },
                                    timeout: 60000,
                                    beforeSend: function() {
                                        Swal.fire({
                                            title: "Mohon Tunggu",
                                            text: "Sedang mengirim data",
                                            icon: "info",
                                            showConfirmButton: false,
                                            allowOutsideClick: false,
                                            allowEscapeKey: false,
                                            timer: 60000
                                        });
                                    },
                                    success: function(res) {
                                        if (res.status == 'success')
                                        {
                                            $('#table').DataTable().ajax.reload(null, false);
                                            Swal.fire({
                                                title: "Sukses",
                                                text: "Status penawaran berhasil diubah! Jangan lupa tambahkan Item pada Transaksi!",
                                                icon: "success",
                                                confirmButtonText: "OK",
                                            });
                                        }
                                        else if (res.status == 'error')
                                        {
                                            Swal.fire({
                                                title: "Gagal!",
                                                text: res.message,
                                                icon: "error",
                                                confirmButtonText: "OK",
                                            });
                                        }
                                    },
                                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                                        Swal.fire({
                                            title: "Failed!",
                                            text: "Data Gagal Dikirim! Harap Periksa Koneksi Internet anda atau Kontak Tim Kami",
                                            icon: "error",
                                            confirmButtonText: "OK",
                                        });
                                    }
                                });
                            }
                            else {
                                Swal.fire({
                                    title: "Dibatalkan",
                                    text: "Status penawaran batal diubah!",
                                    icon: "info",
                                    confirmButtonText: "OK",
                                });
                            }
                        })
                    }
                    else {
                        Swal.fire({
                            title: "Dibatalkan",
                            text: "Status penawaran batal diubah!",
                            icon: "info",
                            confirmButtonText: "OK",
                        });
                    }
                });
            });
        });

    </script>
@endsection
