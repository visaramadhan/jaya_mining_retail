<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sertifikat Kalibrasi</title>
</head>

<style>
        @page {
            margin: 0cm;
        }
        body {
            background: url('https://internal.jayasurvey.id/assets/letterhead/tes_sk.png');
            background-size: auto 100%;
            background-repeat: no-repeat;
        }
        .page-break {
            page-break-after: always;
        }
        .body {
            padding-top: 1.4cm;
            padding-right: 2.54cm ;
            /* padding-bottom: 3.67cm ; */
            padding-left: 2.54cm ;
            font-size: 13px;
            font-family: 'Open Sans', sans-serif;
        }
        .footer {
            /* padding-bottom: 3.67cm ; */
            padding-left: 1.5cm ;
            font-size: 13px;
            font-family: 'Open Sans', sans-serif;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .halaman {
            float: right;
            /* text-align: right; */
            margin-top: 50px;
            margin-bottom: 0 !important;
            clear: both;
        }
        .ttd {
            float: right;
            padding-right: 15px !important;
            /* text-align: right; */
            margin-top: 20px;
            /* margin-bottom: 0 !important; */
            clear: both;
            font-family: 'Open Sans', sans-serif;
            font-size: 13px;
        }
        .title {
            margin-top: -35px;
            clear: both;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
        }
        .nomor-sertifikat {
            text-align: center;
            margin-top: 5px;
        }
        small {
            font-size: 11px;
        }
        td {
            margin: 0;
            padding: 0;
        }
        .hasil-kalibrasi td {
            border: 1px solid black;
            padding-left : 5px;
        }
</style>

<body>
    <div class="body">
        <div class="halaman">
            <table border="0" style="border-collapse: collapse; border-spacing: 0;" cellspacing="0">
                <tr>
                    <td><b>Halaman</b></td>
                    <td><b>&nbsp;&nbsp;&nbsp;&nbsp;:</b></td>
                    <td><b>&nbsp;1 dari 2</b></td>
                </tr>
                <tr>
                    <td><small>Page</small></td>
                    <td class="text-right"></td>
                    <td class="text-center"><small>of</small></td>
                </tr>
            </table>
        </div>
        <div class="title">
            <b>SERTIFIKAT KALIBRASI</b><br>
            <b><i>Certificate of Calibration</i></b>
        </div>
        <div class="nomor-sertifikat">
            Nomor : {{$group_barang_kalibrasi->no_kalibrasi}}
        </div>
        <div class="content">
            <b><u>IDENTITAS ALAT</u></b> <br>
            <small>Instrument Identity</small>

            <table border="0" style="border-collapse: collapse; border-spacing: 0; margin-left: 30px; width: 100%;" cellspacing="0">
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Nama Alat</u></b> <br>
                        <small>Instrument Name</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>{{$group_barang_kalibrasi->kategori}}</b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Merk / Type</u></b> <br>
                        <small>Manufacturer</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>{{$group_barang_kalibrasi->brand}}</b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Model / Tipe</u></b> <br>
                        <small>Model / Tipe</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>{{$group_barang_kalibrasi->tipe}}</b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Nomor Seri</u></b> <br>
                        <small>Serial Number</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>{{$group_barang_kalibrasi->serial_number}}</b></td>
                </tr>
            </table>
        </div>
        <div class="content" style="margin-top: 3px;">
            <b><u>IDENTITAS PEMILIK</u></b> <br>
            <small>Owner Identity</small>

            <table border="0" style="border-collapse: collapse; border-spacing: 0; margin-left: 30px; width: 100%;" cellspacing="0">
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Nama Pemilik</u></b> <br>
                        <small>Owner Name</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td>
                        <b>
                            @if($group_barang_kalibrasi->nama_perusahaan != null || $group_barang_kalibrasi->nama_perusahaan != '')
                                {{$group_barang_kalibrasi->nama_perusahaan}}
                            @else
                                {{$group_barang_kalibrasi->nama_customer}}
                            @endif
                        </b>
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Alamat</u></b> <br>
                        <small>Owner Address</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>{{$group_barang_kalibrasi->alamat_customer}}</b></td>
                </tr>
            </table>
        </div>
        <div class="content" style="margin-top: 3px;">
            <b><u>IDENTITAS STANDAR</u></b> <br>
            <small>Standard Identity</small>

            <table border="0" style="border-collapse: collapse; border-spacing: 0; margin-left: 30px; width: 100%;" cellspacing="0">
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Nama</u></b> <br>
                        <small>Name</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b> - </b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Ketelusuran</u></b> <br>
                        <small>Traceability</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b> - </b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Tanggal Penerimaan</u></b> <br>
                        <small>Received Date</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>{{$group_barang_kalibrasi->tgl_masuk}}</b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Tanggal Kalibrasi</u></b> <br>
                        <small>Calibration Date</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>{{$group_barang_kalibrasi->tgl_kalibrasi}}</b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Tempat Kalibrasi</u></b> <br>
                        <small>Place of Calibration</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>Workshop Kalibrasi PT. Jaya Survei Indonesia</b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Kondisi Lingkungan</u></b> <br>
                        <small>Enviroment Condition</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>Temperatur:	25,5 Celcius</b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Metode Kalibrasi</u></b> <br>
                        <small>Calibration Method</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>Sesuai dengan intruksi kerja Jaya Survei Indonesia</b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Hasil Kalibrasi</u></b> <br>
                        <small>Calibration Result</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b>Lihat lampiran</b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Tanggal Diterbitkan</u></b> <br>
                        <small>Issued Date</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b> {{$group_barang_kalibrasi->tgl_kalibrasi}} </b></td>
                </tr>
                <tr>
                    <td style="width: 25%; vertical-align: bottom;"><b><u>Kalibrasi Ulang</u></b> <br>
                        <small>Recalibrate</small></td>
                    </td>
                    <td style="width: 5%;"><b>:</b></td>
                    <td><b> {{$group_barang_kalibrasi->kalibrasi_ulang}} </b></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="page-break"></div>
    <div class="body">
        <div class="halaman">
            <table border="0" style="border-collapse: collapse; border-spacing: 0;" cellspacing="0">
                <tr>
                    <td><b>Halaman</b></td>
                    <td><b>&nbsp;&nbsp;&nbsp;&nbsp;:</b></td>
                    <td><b>&nbsp;2 dari 2</b></td>
                </tr>
                <tr>
                    <td><small>Page</small></td>
                    <td class="text-right"></td>
                    <td class="text-center"><small>of</small></td>
                </tr>
                <tr>
                    <td><b>Nomor</b></td>
                    <td><b>&nbsp;&nbsp;&nbsp;&nbsp;:</b></td>
                    <td><b>&nbsp; {{str_pad($group_barang_kalibrasi->nomor, 3, '0', STR_PAD_LEFT)}}</b></td>
                </tr>
                <tr>
                    <td><small>Number</small></td>
                    <td class="text-right"></td>
                    <td class="text-center"><small></small></td>
                </tr>
            </table>
        </div>
        <div style="margin-top: 50px;">
            <b>Lampiran Sertifikat</b> <br>
            <small>Attachment of Certificate</small>
        </div>
        <div class="title">
            <b><u>Hasil Kalibrasi</u></b> <br>
            <b><i>Calibration Result</i></b>
        </div>
        <div class="content" style="margin-top: 10px;">
            <b>Hasil Pengecekan dan Penyetelan</b>
            <table style="border-collapse: collapse; border-spacing: 0; width: 100%; border: 1px solid black;" cellspacing="0" class="hasil-kalibrasi">
                <tr>
                    <td colspan="2">Suhu</td>
                    <td>25,5</td>
                    <td>C</td>
                </tr>
                <tr>
                    <td colspan="2">Kelembaban</td>
                    <td>68.1</td>
                    <td>%</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="2" class="text-center">
                        SPESIFIKASI STANDAR
                    </td>
                    <td colspan="2">
                        Pengecekan / Adjustment
                    </td>
                </tr>
                <tr>
                    <td>Sebelum / Before</td>
                    <td>Setelah / After</td>
                </tr>
                <tr>
                    <td style="width: 25%;">Magnification</td>
                    <td style="width: 25%;">30x</td>
                    <td style="width: 25%;">-</td>
                    <td style="width: 25%;"-</td>
                </tr>
                <tr>
                    <td>Nivo Digital</td>
                    <td>6"</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>Circular Level</td>
                    <td>10"/2mm</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Vertical Angle</td>
                    <td>10"</td>
                    <td>{{$kalibrasi_total_station->vertical_angle_before}}"</td>
                    <td>{{$kalibrasi_total_station->vertical_angle_after}}"</td>
                </tr>
                <tr>
                    <td>Horizontal Angle</td>
                    <td>10"</td>
                    <td>{{$kalibrasi_total_station->horizontal_angle_before}}"</td>
                    <td>{{$kalibrasi_total_station->horizontal_angle_after}}"</td>
                </tr>
                <tr>
                    <td>Perpendicularity of Cross hair</td>
                    <td>30"</td>
                    <td>30"</td>
                    <td>30"</td>
                </tr>
                <tr>
                    <td>Optical Plummet</td>
                    <td>1mm</td>
                    <td>1mm</td>
                    <td>1mm</td>
                </tr>
            </table>
        </div>
        {{-- <div class="content" style="margin-top: 10px;">
            <b>Hasil Kalibrasi Level</b>
            <table style="border-collapse: collapse; border-spacing: 0; width: 100%; border: 1px solid black;" cellspacing="0" class="hasil-kalibrasi">
                <tr>
                    <td style="width: 50%">Suhu</td>
                    <td>25,5</td>
                    <td>C</td>
                </tr>
                <tr>
                    <td>Kelembaban</td>
                    <td>68.1</td>
                    <td>%</td>
                </tr>
                <tr>
                    <td><b>TOTAL STATION</b></td>
                    <td colspan="2">&nbsp;</td>
                </tr>
                <tr>
                    <td>Penyimpangan Vertical Angle</td>
                    <td> {{$kalibrasi_total_station->penyimpangan_vertical}} </td>
                    <td> Detik </td>
                </tr>
                <tr>
                    <td>Ketidakpastian Vertical Angle</td>
                    <td> {{$kalibrasi_total_station->ketidakpastian_vertical}} </td>
                    <td> Detik </td>
                </tr>
                <tr>
                    <td>Penyimpangan Horizontal  Angle</td>
                    <td> {{$kalibrasi_total_station->penyimpangan_horizontal}} </td>
                    <td> Detik </td>
                </tr>
                <tr>
                    <td>Ketidakpastian Horizontal  Angle</td>
                    <td> {{$kalibrasi_total_station->ketidakpastian_horizontal}} </td>
                    <td> Detik </td>
                </tr>
                <tr>
                    <td><b>EDM</b></td>
                    <td colspan="2">&nbsp;</td>
                </tr>
                <tr>
                    <td>Penyimpangan EDM</td>
                    <td> {{$kalibrasi_total_station->penyimpangan_edm}} </td>
                    <td> Detik </td>
                </tr>
                <tr>
                    <td>Ketidakpastian EDM</td>
                    <td> {{$kalibrasi_total_station->ketidakpastian_edm}} </td>
                    <td> Detik </td>
            </table>
        </div> --}}
    </div>
    <div class="footer" style="margin-top: 10px;">
        <b>Note : </b> <br>
        <b>Ketidakpastian hasil kalibrasi dengan Tingkat Kepercayaan (CL) = 95% dan faktor cangkupan (k) = 2</b> <br>
        <small>The Uncertainty is taken a confidence level = 95% and Coverage Factor (k) = 2</small>
    </div>
    <div class="ttd">
        <table border="0">
            <tr>
                <td>
                    Disetujui oleh, <br>
                    <small>Approved by</small>
                </td>
            </tr>
            <tr>
                <td><img src="https://internal.jayasurvey.id/assets/letterhead/ttd_ilham.png" alt="" width="200"> <br></td>
            </tr>
            <tr>
                <td>Ilham Arifin <br>
                    Penanggung Jawab</td>
            </tr>
        </table>
    </div>
</body>
</html>
