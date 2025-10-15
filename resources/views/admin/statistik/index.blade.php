@extends('admin.layouts.global')
@section('content')
    <div class="page-content">

        <div class=" justify-content-between align-items-center flex-wrap grid-margin">
            <div class="row">
                <div class="col-12 grid-margin">
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline mb-4 mb-md-3">
                                <h6 class="card-title mb-0">Statistik</h6>

                            </div>
                            <div class="row align-items-start">
                                <div class="col-md-7">
                                    <p class="text-muted tx-13 mb-3 mb-md-0">Statistik menampilkan data berdasarkan
                                        beberapa opsi yang dipilih diantaranya alat, customer, pembayaran, dan
                                        transaksi.</p>
                                </div>
                                <div class="col-md-5 d-flex justify-content-md-end">
                                    <div class="btn-group mb-3 mb-md-0" role="group" aria-label="Basic example">
                                        <input type="radio" class="btn-check btn-chart" name="btn-chart" id="btn-chart-bulanan" value="bulanan" autocomplete="off" checked>
                                        <label class="btn btn-outline-primary" for="btn-chart-bulanan">Bulanan</label>

                                        <input type="radio" class="btn-check btn-chart" name="btn-chart" id="btn-chart-tahunan" value="tahunan" autocomplete="off">
                                        <label class="btn btn-outline-primary" for="btn-chart-tahunan">Tahunan</label>
                                    </div>
                                </div>
                            </div>
                            <div style="height: 400px;">
                                <canvas id="barChart"></canvas>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
                                <div>

                                    <h6 class="mb-3 mb-md-0">
                                        ALAT</h6>
                                </div>
                                <div class="d-flex align-items-center flex-wrap text-nowrap">
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button"
                                            id="dropdown-menu-alat" data-bs-toggle="dropdown" aria-expanded="false">
                                            Pilih Bulan
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdown-menu-alat">
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="01" data-value="Januari">Januari</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="02" data-value="Februari">Februari</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="03" data-value="Maret">Maret</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="04" data-value="April">April</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="05" data-value="Mei">Mei</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="06" data-value="Juni">Juni</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="07" data-value="Juli">Juli</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="08" data-value="Agustus">Agustus</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="09" data-value="September">September</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="10" data-value="Oktober">Oktober</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="11" data-value="November">November</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-alat" data-id="12" data-value="Desember">Desember</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-9 mb-3">
                                        <b>Pembelian Unit</b>
                                    </div>
                                    <div class="col-3 text-end mb-3">
                                        <b class="pembelian-unit"></b>
                                    </div>
                                    <div class="col-9">
                                        <b>Penjualan Unit</b>
                                    </div>
                                    <div class="col-3 text-end">
                                        <b class="penjualan-unit"></b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
                                <div>

                                    <h6 class="mb-3 mb-md-0">
                                        CUSTOMER</h6>
                                </div>
                                <div class="d-flex align-items-center flex-wrap text-nowrap">

                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button"
                                            id="dropdown-menu-customer" data-bs-toggle="dropdown" aria-expanded="false">
                                            Pilih Bulan
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdown-menu-customer">
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="01" data-value="Januari">Januari</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="02" data-value="Februari">Februari</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="03" data-value="Maret">Maret</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="04" data-value="April">April</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="05" data-value="Mei">Mei</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="06" data-value="Juni">Juni</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="07" data-value="Juli">Juli</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="08" data-value="Agustus">Agustus</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="09" data-value="September">September</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="10" data-value="Oktober">Oktober</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="11" data-value="November">November</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-customer" data-id="12" data-value="Desember">Desember</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-9 mb-3">
                                    <b>Penambahan Pelanggan</b>
                                </div>
                                <div class="col-3 text-end mb-3">
                                    <b class="penambahan-pelanggan"></b>
                                </div>
                                <div class="col-9">
                                    <b>Total Pelanggan</b>
                                </div>
                                <div class="col-3 text-end">
                                    <b class="total-pelanggan"></b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- row -->
                <!-- row -->
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
                                <div>
                                    <h6 class="mb-3 mb-md-0">
                                        PEMBAYARAN</h6>
                                </div>
                                <div class="d-flex align-items-center flex-wrap text-nowrap">
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button"
                                            id="dropdown-menu-pembayaran" data-bs-toggle="dropdown" aria-expanded="false">
                                            Pilih Bulan
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdown-menu-pembayaran">
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="01" data-value="Januari">Januari</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="02" data-value="Februari">Februari</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="03" data-value="Maret">Maret</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="04" data-value="April">April</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="05" data-value="Mei">Mei</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="06" data-value="Juni">Juni</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="07" data-value="Juli">Juli</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="08" data-value="Agustus">Agustus</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="09" data-value="September">September</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="10" data-value="Oktober">Oktober</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="11" data-value="November">November</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-pembayaran" data-id="12" data-value="Desember">Desember</button>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-9 mb-3">
                                    <b>Terbit</b>
                                </div>
                                <div class="col-3 text-end mb-3">
                                    <b class="pembayaran-terbit"></b>
                                </div>
                                <div class="col-9 mb-3">
                                    <b>Berhasil</b>
                                </div>
                                <div class="col-3 text-end mb-3">
                                    <b class="pembayaran-berhasil"></b>
                                </div>
                                <div class="col-9 mb-3">
                                    <b>Proses</b>
                                </div>
                                <div class="col-3 text-end mb-3">
                                    <b class="pembayaran-proses"></b>
                                </div>
                                <div class="col-9 mb-3">
                                    <b>Gagal</b>
                                </div>
                                <div class="col-3 text-end mb-3">
                                    <b class="pembayaran-gagal"></b>
                                </div>
                                <div class="col-12 mb-3">
                                    <hr>
                                </div>
                                <div class="col-9 mb-3">
                                    <b>Convertion Rate</b>
                                </div>
                                <div class="col-3 text-end mb-3">
                                    <b class="pembayaran-convertion-rate"></b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
                                <div>
                                    <h6 class="mb-3 mb-md-0">
                                        TRANSAKSI</h6>
                                </div>
                                <div class="d-flex align-items-center flex-wrap text-nowrap">
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button"
                                            id="dropdown-menu-transaksi" data-bs-toggle="dropdown" aria-expanded="false">
                                            Pilih Bulan
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdown-menu-transaksi">
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="01" data-value="Januari">Januari</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="02" data-value="Februari">Februari</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="03" data-value="Maret">Maret</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="04" data-value="April">April</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="05" data-value="Mei">Mei</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="06" data-value="Juni">Juni</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="07" data-value="Juli">Juli</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="08" data-value="Agustus">Agustus</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="09" data-value="September">September</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="10" data-value="Oktober">Oktober</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="11" data-value="November">November</button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item dropdown-transaksi" data-id="12" data-value="Desember">Desember</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <ul class="nav nav-tabs nav-fill mb-3" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="penawaran-tab" data-bs-toggle="tab" href="#penawaran-statistik"
                                        role="tab" aria-controls="penawaran" aria-selected="true">Penawaran</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="transaksi-tab" data-bs-toggle="tab" href="#transaksi"
                                        role="tab" aria-controls="transaksi" aria-selected="false">Transaksi</a>
                                </li>
                            </ul>
                            <div class="tab-content border border-top-0 p-3" id="myTabContent">
                                <div class="tab-pane fade active show" id="penawaran-statistik" role="tabpanel"
                                    aria-labelledby="penawaran-tab">
                                    <div class="row">
                                        <div class="col-9 mb-3">
                                            <b>Terbit</b>
                                        </div>
                                        <div class="col-3 text-end mb-3">
                                            <b class="penawaran-terbit"></b>
                                        </div>
                                        <div class="col-9 mb-3">
                                            <b>Berhasil</b>
                                        </div>
                                        <div class="col-3 text-end mb-3">
                                            <b class="penawaran-berhasil"></b>
                                        </div>
                                        <div class="col-9 mb-3">
                                            <b>Proses</b>
                                        </div>
                                        <div class="col-3 text-end mb-3">
                                            <b class="penawaran-proses"></b>
                                        </div>
                                        <div class="col-9 mb-3">
                                            <b>Gagal</b>
                                        </div>
                                        <div class="col-3 text-end mb-3">
                                            <b class="penawaran-gagal"></b>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <hr>
                                        </div>
                                        <div class="col-9 mb-3">
                                            <b>Convertion Rate</b>
                                        </div>
                                        <div class="col-3 text-end mb-3">
                                            <b class="penawaran-convertion-rate"></b>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="transaksi" role="tabpanel"
                                    aria-labelledby="transaksi-tab">
                                    <div class="row">
                                        <div class="col-9 mb-3">
                                            <b>Sewa</b>
                                        </div>
                                        <div class="col-3 text-end mb-3">
                                            <b class="sewa"></b>
                                        </div>
                                        <div class="col-9 mb-3">
                                            <b>Jual</b>
                                        </div>
                                        <div class="col-3 text-end mb-3">
                                            <b class="jual"></b>
                                        </div>
                                        <div class="col-9 mb-3">
                                            <b>Jasa</b>
                                        </div>
                                        <div class="col-3 text-end mb-3">
                                            <b class="jasa"></b>
                                        </div>
                                        <div class="col-9 mb-3">
                                            <b>Service Kalibrasi</b>
                                        </div>
                                        <div class="col-3 text-end mb-3">
                                            <b class="service-kalibrasi"></b>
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
    <input type="hidden" name="bulan_sekarang" id="bulan_sekarang" value="{{date('m')}}">
@endsection

@section('script')
    <!-- Plugin js for this page -->
    <script src="{{ asset('/assets/vendors/chartjs/Chart.min.js') }}"></script>
    <!-- End plugin js for this page -->

    <script>
        $(document).ready(function() {
            // Bar Chart
            var bar_chart = new Chart($('#barChart'), {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [],
                },
                options: {
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                // color: colors.bodyColor,
                                font: {
                                    size: '13px',
                                    // family: fontFamily
                                }
                            }
                        },
                    },
                    scales: {
                        x: {
                            display: true,
                            grid: {
                                display: true,
                                // color: colors.gridBorder,
                                // borderColor: colors.gridBorder,
                            },
                            ticks: {
                                // color: colors.bodyColor,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        y: {
                            grid: {
                                display: true,
                                // color: colors.gridBorder,
                                // borderColor: colors.gridBorder,
                            },
                            ticks: {
                                // color: colors.bodyColor,
                                font: {
                                    size: 12
                                }
                            }
                        }
                    },
                    responsive: true,
                    maintainAspectRatio: false,
                }
            });

            $('.btn-check').change(function() {
                var label = $(this).val();
                get_data(label);
            });

            // Get Data Chart Function
            function get_data(label) {
                var label = label;
                $.ajax({
                    url: "{{ url('/dashboard/statistik/get-data-grafik/') }}" + "/" + label,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data) {
                        // chart.data.labels = data.labels;
                        // chart.data.datasets = data.datasets;
                        // chart.update();
                        bar_chart.data.labels = data.labels;
                        bar_chart.data.datasets = data.datasets;
                        bar_chart.update();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(jqXHR, textStatus, errorThrown);
                    }
                });
            }
            var label = 'bulanan';
            get_data(label);

            // Handle checkbox events
            $('.checkbox-container input[type="checkbox"]').change(function() {
                var datasetIndex;
                if ($(this).attr('name') === 'alat') {
                    datasetIndex = 0;
                }
                if ($(this).attr('name') === 'customer') {
                    datasetIndex = 1;
                }
                if ($(this).attr('name') === 'pembayaran') {
                    datasetIndex = 2;
                }
                if ($(this).attr('name') === 'transaksi') {
                    datasetIndex = 3;
                }
                chart.data.datasets[datasetIndex].hidden = !$(this).prop('checked');
                chart.update();
            });

            var bulan_sekarang = $('#bulan_sekarang').val();
            // Monitoring Angka Alat
            function get_data_alat(bulan) {
                var bulan = bulan;
                $.ajax({
                    url: "{{ url('/dashboard/statistik/get-data-alat/') }}" + "/" + bulan,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data) {
                        $('.pembelian-unit').text(data.pembelian_unit);
                        $('.penjualan-unit').text(data.penjualan_unit);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(jqXHR, textStatus, errorThrown);
                    }
                });
            }
            get_data_alat(bulan_sekarang);

            $('.dropdown-alat').click(function() {
                var bulan = $(this).data('id');
                get_data_alat(bulan);
                $('#dropdown-menu-alat').text($(this).data('value'));
            })

            // Monitoring Angka Customer
            function get_data_customer(bulan) {
                var bulan = bulan;
                $.ajax({
                    url: "{{ url('/dashboard/statistik/get-data-customer/') }}" + "/" + bulan,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data) {
                        $('.penambahan-pelanggan').text(data.customer);
                        $('.total-pelanggan').text(data.total_customer);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(jqXHR, textStatus, errorThrown);
                    }
                });
            }
            get_data_customer(bulan_sekarang);

            $('.dropdown-customer').click(function() {
                var bulan = $(this).data('id');
                get_data_customer(bulan);
                $('#dropdown-menu-customer').text($(this).data('value'));
            })

            // Monitoring Angka Pembayaran
            function get_data_pembayaran(bulan) {
                var bulan = bulan;
                $.ajax({
                    url: "{{ url('/dashboard/statistik/get-data-pembayaran/') }}" + "/" + bulan,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data) {
                        $('.pembayaran-terbit').text(data.pembayaran_terbit);
                        $('.pembayaran-berhasil').text(data.pembayaran_berhasil);
                        $('.pembayaran-proses').text(data.pembayaran_proses);
                        $('.pembayaran-gagal').text(data.pembayaran_gagal);
                        $('.pembayaran-convertion-rate').text(data.convertion_rate + '%');
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(jqXHR, textStatus, errorThrown);
                    }
                });
            }
            get_data_pembayaran(bulan_sekarang);

            $('.dropdown-pembayaran').click(function() {
                var bulan = $(this).data('id');
                get_data_pembayaran(bulan);
                $('#dropdown-menu-pembayaran').text($(this).data('value'));
            })

            // Monitoring Transaksi
            function get_data_transaksi(bulan) {
                var bulan = bulan;
                $.ajax({
                    url: "{{ url('/dashboard/statistik/get-data-transaksi/') }}" + "/" + bulan,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data) {
                        $('.penawaran-terbit').text(data.penawaran_terbit);
                        $('.penawaran-berhasil').text(data.penawaran_berhasil);
                        $('.penawaran-proses').text(data.penawaran_proses);
                        $('.penawaran-gagal').text(data.penawaran_gagal);
                        $('.penawaran-convertion-rate').text(data.convertion_rate + '%');
                        $('.sewa').text(data.sewa);
                        $('.jual').text(data.jual);
                        $('.jasa').text(data.jasa);
                        $('.service-kalibrasi').text(data.service_kalibrasi);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(jqXHR, textStatus, errorThrown);
                    }
                });
            }
            get_data_transaksi(bulan_sekarang);

            $('.dropdown-transaksi').click(function() {
                var bulan = $(this).data('id');
                get_data_transaksi(bulan);
                $('#dropdown-menu-transaksi').text($(this).data('value'));
            })
        })
    </script>

    <!-- Custom js for this page -->
    {{-- <script src="{{ asset('assets/js/apexcharts-light.js') }}"></script> --}}
    <!-- End custom js for this page -->
@endsection
