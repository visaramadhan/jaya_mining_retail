<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans&display=swap');

        @page {
            size: A4;
            margin: 0cm;
        }

        body {
            background: url('https://internal.jayasurvey.id/assets/letterhead/delivery_note.png');
            background-size: auto 100%;
            background-repeat: no-repeat;
            /* padding-top: 1cm; */
            padding-right: 2.54cm;
            padding-bottom: 3.67cm;
            padding-left: 2.54cm;
            margin: 0 auto;
            font-family: sans-serif;
            font-size: 13px;

        }

        .body {
            /* padding-top: 1cm; */
            position: absolute;
            z-index: 1;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .tanggal {
            /* margin-top: 2.3cm; */
            margin-right: 0.3cm;
            font-size: 15px;
        }

        .table-nomor {
            border: 0;
            /* margin-top: 25px;
            margin-bottom: 15px; */
        }

        .page-break {
            page-break-after: always;
        }

        .margin-top-page {
            margin-top: 4cm;
        }
    </style>
</head>

<body style="padding-top: 4.2cm !important;">
    <div class="text-right tanggal">
        {{-- Jakarta, {{$penawaran->tgl_penawaran}} --}}
    </div>
    <table class="table-nomor">
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{{ $service_kalibrasi->tgl_pengiriman }}</td>
        </tr>
        @if ($service_kalibrasi->nama_perusahaan != null || $service_kalibrasi->nama_perusahaan != '')
            <tr>
                <td>Kepada</td>
                <td>:</td>
                <td>{{ $service_kalibrasi->nama_perusahaan }}</td>
            </tr>
            <tr>
                <td>Up.</td>
                <td>:</td>
                <td>{{ $service_kalibrasi->nama_customer }}</td>
            </tr>
        @elseif ($service_kalibrasi->nama_perusahaan == null || $service_kalibrasi->nama_perusahaan == '')
            <tr>
                <td>Kepada</td>
                <td>:</td>
                <td>Bapak / Ibu {{ $service_kalibrasi->nama_customer }}</td>
            </tr>
        @endif
        <tr>
            <td>No. Telp</td>
            <td>:</td>
            <td>{{ $service_kalibrasi->no_hp_customer }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $service_kalibrasi->alamat_customer }}</td>
        </tr>
    </table>
    <table border="1"
        style="border-collapse: collapse; border: 1px solid; margin-top: 20px; margin-left: 3px; width: 100%;">
        <thead style="background-color: black; color: white;">
            <tr>
                <th style="width: 75%">No. Purchasing Order</th>
                <th>No. DN</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">
                    {{ $service_kalibrasi->purchasing_order != null ? $service_kalibrasi->purchasing_order : '-' }}
                </td>
                <td class="text-center"> {{ $service_kalibrasi->nomor }} </td>
            </tr>
        </tbody>
    </table>
    <div style="margin-left: 3px; margin-top: 15px;">
        Dengan hormat,
        <br>
        <br>
        Mohon diterima barang yang tercantum di bawah ini
    </div>
    <table border="1"
        style="border-collapse: collapse; border: 1px solid; margin-top: 20px; margin-left: 3px; width: 100%;">
        <thead style="background-color: black; color: white;">
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 70%;">Nama Barang</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php
                $i = 1;
            @endphp
            @if ($service_kalibrasi->status == 1)
                @foreach ($group_barang_service as $item)
                    <tr>
                        <td style="text-align: center;">{{ $i++ }}</td>
                        <td>{{ $item->kategori }} - {{ $item->brand }} - {{ $item->tipe }} -
                            {{ $item->serial_number }}</td>
                        <td style="text-align: center;">1</td>
                    </tr>
                @endforeach
            @elseif($service_kalibrasi->status == 2)
                @foreach ($group_barang_kalibrasi as $item)
                    <tr>
                        <td style="text-align: center;">{{ $i++ }}</td>
                        <td>{{ $item->kategori }} - {{ $item->brand }} - {{ $item->tipe }} -
                            {{ $item->serial_number }}</td>
                        <td style="text-align: center;">1</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
        <tfoot style="background-color: black; color: white; font-weight: bold;">
            <tr>
                <td colspan="2" style="text-align: right;">Total</td>
                <td style="text-align: center;">
                    @if ($service_kalibrasi->status == 1)
                        {{ count($group_barang_service) }}
                    @elseif($service_kalibrasi->status == 2)
                        {{ count($group_barang_kalibrasi) }}
                    @endif
                </td>
            </tr>
        </tfoot>
    </table>
    @if ($service_kalibrasi->status == 1)
        @if (count($group_barang_service) >= 24)
            <div class="page-break"></div>
            <div class="margin-top-page"></div>
        @endif
    @elseif($service_kalibrasi->status == 2)
        @if (count($group_barang_kalibrasi) >= 24)
            <div class="page-break"></div>
            <div class="margin-top-page"></div>
        @endif
    @endif
    <table style="border: 0; width: 100%; margin-top: 35px;">
        <thead>
            <tr>
                <th style="text-align: left; font-weight: 400;">Yang Menyerahkan,</th>
                <th style="text-align: right; font-weight: 400;">Yang Menerima,</th>
            </tr>
        </thead>
        {{-- <tbody style="line-height: 100px;">
                <tr>
                    <td style="text-align: left; padding-left: 9%; font-weight: 400;">Lindu Aji,</td>
                    <td style="text-align: right; padding-right: 9%; font-weight: 400;"></td>
                </tr>
            </tbody> --}}
    </table>
</body>

</html>
