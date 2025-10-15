<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ $service_kalibrasi->no_kwitansi }} - Cetak Kwitansi</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link
        href="https://www.dafontfree.net/embed/Ym9va21hbi1vbGQtc3R5bGUtcmVndWxhciZkYXRhLzQ2L2IvNTk0NjEvYm9va21hbiBvbGQgc3R5bGUudHRm"
        rel="stylesheet" type="text/css" />
    <style>
        @page {
            margin: 0cm;
        }

        .body {
            font-family: 'bookman-old-style-regular', 'Times New Roman';
            padding-top: 1cm !important;
            padding-right: 2cm !important;
            padding-bottom: 3.67cm !important;
            padding-left: 3cm !important;
            /* padding: 0; */
            font-size: 13px;
            position: absolute;
        }

        .table-kwitansi {
            border: 1px solid black;
            /* border-collapse: collapse; */
        }

        .td-kwitansi {
            height: 20px;
        }

        .content {
            vertical-align: bottom;
        }

        hr {
            width: 25%;
            margin-top: 0px;
            margin-bottom: 0px;
            margin-right: 0px;
            margin-left: 15px;
        }

        .logo-table {
            height: 90px;
            margin-bottom: 0 !important;
            margin-left: 15px !important;
            margin-right: 0 !important;
            margin-top: 25px !important;
            padding-top: 0 !important;
        }
        tbody:before {
            content:"@";
            display:block;
            line-height: 5px;
            text-indent:-99999px;
        }
        .footer:before {
            content:"@";
            display:block;
            line-height: 5px;
            text-indent:-99999px;
        }
    </style>
</head>

<body>
    <div class="body">
        <table style="border-bottom: none; margin-bottom: 0 !important;" class="table-kwitansi">
            <thead>
                <tr>
                    <th style="text-align: left; width: 25%; font-weight: normal; margin-left: 25px; padding-left: 25px; font-size: 16px !important;">
                        No. <u>{{ $service_kalibrasi->no_kwitansi }}</u>
                    </th>
                    <th colspan="2" style="width: 50%;">
                        <h1 style="margin-left: 500%;">KWITANSI</h1>
                    </th>
                    <th>
                        <img src="{{asset('assets/letterhead/JSI_Black.png')}}" alt=""
                            style="padding-top: 15px; padding-left: 400px; width: 200px; padding-right: 35px;">
                    </th>
                </tr>
            </thead>
            <tbody style="margin-top: 150px !important;">
                <tr style="margin-bottom: 15px;">
                    <td class="td-kwitansi" style="margin-left: 25px; padding-left: 25px;">
                        Telah terima dari
                    </td>
                    <td style="width: 1%;" class="td-kwitansi" style="text-align: right; padding-right: 5px;">
                        :
                    </td>
                    <td class="td-kwitansi" colspan="2" style="border-bottom: 1px solid black !important;">
                        {{ $service_kalibrasi->nama_customer }}
                    </td>
                </tr>
                <tr>
                    <td class="td-kwitansi" style="margin-left: 25px; padding-left: 25px;">
                        Uang Sejumlah
                    </td>
                    <td class="td-kwitansi" style="text-align: right; padding-right: 5px;">
                        :
                    </td>
                    <td class="td-kwitansi" colspan="2" style="border-bottom: 1px solid black !important;">
                        {{ $service_kalibrasi->total_pembayaran_huruf }} Rupiah
                    </td>

                </tr>
                <tr style="margin-bottom: 0 !important;">
                    <td class="td-kwitansi" style="margin-left: 25px; padding-left: 25px; vertical-align: top;">
                        Untuk Pembayaran
                    </td>
                    <td class="td-kwitansi" style="vertical-align: top; text-align: right; padding-right: 5px;">
                        :
                    </td>
                    <td class="td-kwitansi" colspan="2"
                        style="text-align: justify; width: 100%; border-bottom: 1px solid black !important;">
                        @if (count($group_barang_kalibrasi) > 0)
                        Kalibrasi alat
                        @foreach ($group_barang_kalibrasi as $item)
                            @if ($loop->last)
                                {{$item->brand}} {{$item->tipe}} dengan SN {{$item->serial_number}}
                            @else
                                {{$item->brand}} {{$item->tipe}} dengan SN {{$item->serial_number}},
                            @endif
                        @endforeach
                        sesuai dengan Invoice nomor {{$service_kalibrasi->nomor}}
                        @endif

                        @if (count($group_barang_service) > 0)
                        Service alat
                        @foreach ($group_barang_service as $item)
                            @if ($loop->last)
                                {{$item->brand}} {{$item->tipe}} dengan SN {{$item->serial_number}}
                            @else
                                {{$item->brand}} {{$item->tipe}} dengan SN {{$item->serial_number}},
                            @endif
                        @endforeach
                        sesuai dengan Invoice nomor {{$service_kalibrasi->nomor}}
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        <table style="width: 100%; border-top: none; margin-top: 0 !important;" class="table-kwitansi footer" border="0">
            {{-- <table style="width: 100%; margin-top: 0 !important; padding-top: 0 !important; border-collapse: collapse;" class="table-kwitansi footer" border="0"> --}}
            <thead style="margin-top: 0 !important;">
                <tr>
                    <th style="width: 75%; text-align: left; font-weight: normal; vertical-align: top;">
                        <p style="margin-left: 25px !important;">
                            @if($service_kalibrasi->tipe_kwitansi == 1)
                                Mandiri KCP JAKARTA BIDAKARA
                                <br><b style="font-size: 16px !important;">0700-0105-2206-3 </b>
                                <br>an JAYA SURVEI INDONESIA</p>
                            @elseif($service_kalibrasi->tipe_kwitansi == 2)
                                Mandiri KCP BANTUL
                                <br><b style="font-size: 16px !important;">1370-0213-4521-6 </b>
                                <br>an Asseb Zanparwita</p>
                            @elseif($service_kalibrasi->tipe_kwitansi == 3)
                                Mandiri KCP Bidakara
                                <br><b style="font-size: 16px !important;">137-00-222-176-53</b>
                                <br>an Asseb Zanparwita</p>
                            @endif
                    </th>
                    <th style="width: 25%; text-align: center; font-weight: normal; vertical-align: top;">
                        <u>Jakarta, {{ $service_kalibrasi->tgl_cetak_invoice != null ? $service_kalibrasi->tgl_cetak_invoice : $service_kalibrasi->tgl_dibuat }}</u>
                        <br>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <hr style="margin-bottom: 5px !important; margin-left: 25px; width: 25%;">
                        <h3
                            style="margin-left: 25px; font-size: 16px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                            Rp. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ number_format($service_kalibrasi->total_pembayaran, 0, '.,', '.') }}
                        </h3>
                        <hr style="margin-top: 5px !important; margin-left: 25px;">
                    </td>
                    <td>
                        <p style="font-size: 14px !important; text-align: center;"><b><u>Gunawan Saputro</u></b>
                            <br>
                            <i>Direktur Utama</i>
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
