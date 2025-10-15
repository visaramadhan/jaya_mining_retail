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
                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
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

        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">{{ $title }} Sewa</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table id="table-sewa" class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>SKU</th>
                                        <th>Nama Aksesoris</th>
                                        <th>Keterangan</th>
                                        <th>Jumlah Stok Sewa</th>
                                        <th>Dibuat Oleh</th>
                                        <th>Diupdate Oleh</th>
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
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">{{ $title }} Jual</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table id="table-jual" class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>SKU</th>
                                        <th>Nama Aksesoris</th>
                                        <th>Keterangan</th>
                                        <th>Jumlah Stok Jual</th>
                                        <th>Dibuat Oleh</th>
                                        <th>Diupdate Oleh</th>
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
    <!-- Modal Edit-->
    <div class="modal fade" tabindex="-1" role="dialog" id="modalEdit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title-edit"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="form-update" method="POST">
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
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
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
                    url: "{{route('stok-aksesoris.data_sewa')}}",
                    data: function(d) {
                        d.pemilik_aset = pemilik_aset;
                    },
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                    {data: 'sku', name: 'sku', className: 'text-center'},
                    {data: 'nama_aksesoris', name: 'nama_aksesoris', className: 'text-center'},
                    {data: 'keterangan', name: 'keterangan', className: 'text-center'},
                    {data: 'jumlah_stok_sewa', name: 'jumlah_stok_sewa', className: 'text-center'},
                    {data: 'created_by', name: 'created_by', className: 'text-center'},
                    {data: 'updated_by', name: 'updated_by', className: 'text-center'},
                    {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
                ]
            });

            var table_jual = $('#table-jual').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: true,
                ajax: {
                    url: "{{route('stok-aksesoris.data_jual')}}",
                    data: function(d) {
                        d.pemilik_aset = pemilik_aset;
                    },
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                    {data: 'sku', name: 'sku', className: 'text-center'},
                    {data: 'nama_aksesoris', name: 'nama_aksesoris', className: 'text-center'},
                    {data: 'keterangan', name: 'keterangan', className: 'text-center'},
                    {data: 'jumlah_stok_jual', name: 'jumlah_stok_jual', className: 'text-center'},
                    {data: 'created_by', name: 'created_by', className: 'text-center'},
                    {data: 'updated_by', name: 'updated_by', className: 'text-center'},
                    {data: 'Aksi', name: 'Aksi', className: 'text-center', orderable: false, searchable: false},
                ]
            });

            // Deklarasi ID
            var id;

            $(document).on('click', '.btn-edit', function(e) {
                e.preventDefault();
                id = $(this).data('id');
                var value = $(this).data('value');
                $.ajax({
                    url: "{{url('pembelian-aset/stok-aksesoris')}}" + '/' + id + "/edit",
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
                        Swal.close();
                        $('#modal-title-edit').text('Edit Stok ' + res.data.nama_aksesoris + ' - ' + res.data.sku);

                        var html = '';

                            if (value == 'sewa')
                            {
                                html += `
                                <div class="row">
                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group">
                                            <label for="jumlah_stok_sewa">
                                                <h6>Jumlah Stok Sewa</h6>
                                            </label>
                                            <input type="hidden" name="status_pindah" id="status_pindah" class="form-control" value="false" required>
                                            <input type="hidden" name="status_aksesoris" id="status_aksesoris" class="form-control" value="sewa" required>
                                            <input type="number" name="jumlah_stok_sewa" id="jumlah_stok_sewa" class="form-control" value="${res.data.jumlah_stok_sewa}" required>
                                        </div>
                                    </div>
                                </div>
                                `;
                            }
                            if (value == 'jual')
                            {
                                html += `
                                <div class="row">
                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group">
                                            <label for="jumlah_stok_jual">
                                                <h6>Jumlah Stok Jual</h6>
                                            </label>
                                            <input type="hidden" name="status_pindah" id="status_pindah" class="form-control" value="false" required>
                                            <input type="hidden" name="status_aksesoris" id="status_aksesoris" class="form-control" value="jual" required>
                                            <input type="number" name="jumlah_stok_jual" id="jumlah_stok_jual" class="form-control" value="${res.data.jumlah_stok_jual}" required>
                                        </div>
                                    </div>
                                </div>
                                `;
                            }
                        $('#modal-body-edit').html(html);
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
            $(document).on('click', '.btn-pindah', function(e) {
                e.preventDefault();
                id = $(this).data('id');
                var value = $(this).data('value');
                $.ajax({
                    url: "{{url('pembelian-aset/stok-aksesoris')}}" + '/' + id + "/edit",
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
                        Swal.close();
                        $('#modal-title-edit').text('Pindah Stok ' + res.data.nama_aksesoris + ' - ' + res.data.sku);

                        var html = '';

                            if (value == 'sewa')
                            {
                                html += `
                                <div class="row">
                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group">
                                            <label for="jumlah_stok_sewa">
                                                <h6>Jumlah Stok Sewa</h6>
                                            </label>
                                            <input type="hidden" name="status_pindah" id="status_pindah" class="form-control" value="jual" required>
                                            <input type="hidden" name="status_aksesoris" id="status_aksesoris" class="form-control" value="sewa" required>
                                            <input type="number" name="jumlah_stok_sewa" id="jumlah_stok_sewa" class="form-control" value="${res.data.jumlah_stok_sewa}" required readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group">
                                            <label for="jumlah_stok_jual">
                                                <h6>Jumlah Stok ke Jual</h6>
                                            </label>
                                            <input type="number" name="jumlah_stok_jual" id="jumlah_stok_jual" class="form-control" value="" required>
                                        </div>
                                    </div>
                                </div>
                                `;
                            }
                            if (value == 'jual')
                            {
                                html += `
                                <div class="row">
                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group">
                                            <label for="jumlah_stok_jual">
                                                <h6>Jumlah Stok Jual</h6>
                                            </label>
                                            <input type="hidden" name="status_pindah" id="status_pindah" class="form-control" value="sewa" required>
                                            <input type="hidden" name="status_aksesoris" id="status_aksesoris" class="form-control" value="jual" required>
                                            <input type="number" name="jumlah_stok_jual" id="jumlah_stok_jual" class="form-control" value="${res.data.jumlah_stok_jual}" required readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group">
                                            <label for="jumlah_stok_sewa">
                                                <h6>Jumlah Stok ke Sewa</h6>
                                            </label>
                                            <input type="number" name="jumlah_stok_sewa" id="jumlah_stok_sewa" class="form-control" value="" required>
                                        </div>
                                    </div>
                                </div>
                                `;
                            }
                        $('#modal-body-edit').html(html);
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
                    url: "{{url('pembelian-aset/stok-aksesoris')}}" + '/' + id,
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
                            Swal.fire({
                                title: "Sukses",
                                text: "Data berhasil diubah",
                                icon: "success",
                            })
                            if (res.status_aksesoris == 'sewa' && res.status_pindah == 'false')
                            {
                                $('#table-sewa').DataTable().ajax.reload(null, false);
                            }

                            else if (res.status_aksesoris == 'jual' && res.status_pindah == 'false')
                            {
                                $('#table-jual').DataTable().ajax.reload(null, false);
                            }
                            else
                            {
                                $('#table-sewa').DataTable().ajax.reload(null, false);
                                $('#table-jual').DataTable().ajax.reload(null, false);
                            }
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
