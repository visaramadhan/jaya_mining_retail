<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 0cm;
            /* Keep this at 0 to preserve the background image layout */
        }

        body {
            /* Local */
            /* background: url('http://jaya-erp-v2.test/assets/letterhead/purchasing-order.png'); */
            /* Prod */
            background: url('https://internal.jayasurvey.id/assets/letterhead/purchasing-order.png');
            background-size: auto 100%;
            background-repeat: no-repeat;
        }

        .body {
            font-size: 12px !important;
            font-family: sans-serif;
            padding-top: 3.5cm;
            /* Top padding to accommodate the header */
            padding-bottom: 2.5cm;
            /* Bottom padding */
        }

        .container {
            width: 90%;
            margin: 0 auto;
        }

        .column {
            float: left;
            width: 48%;
            padding-left: 10px;
            padding-right: 10px;
        }

        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        .full-width {
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            vertical-align: top;
        }

        .border-outside {
            border: 1px solid black;
            border-collapse: collapse;
        }

        .border,
        .border th,
        .border td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .list-item .row {
            margin-top: 20px;
        }

        .footer {
            margin-top: 50px;
        }

        .footer .row {
            justify-content: space-between;
        }

        .signature {
            text-align: center;
            margin-top: 50px;
        }

        .text-center {
            text-align: center;
        }

        .bg-gray {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <div class="container body">
        <h3 class="text-center">PURCHASE ORDER</h3>
        <div class="row">
            <div class="column">
                <table class="border-outside">
                    <thead>
                        <th class="bg-gray">
                            <strong>SUPPLIER:</strong>
                        </th>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                {{ $purchasing_order->vendor->nama_vendor }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                {{ $purchasing_order->vendor->alamat }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="column">
                <table>
                    <tbody>
                        <tr>
                            <td>
                                <strong>NOMOR PO</strong>
                            </td>
                            <td>:</td>
                            <td>
                                {{ $purchasing_order->no_po }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>TANGGAL PO</strong>
                            </td>
                            <td>:</td>
                            <td>
                                {{ $purchasing_order->tgl_po }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>REFERENSI</strong>
                            </td>
                            <td>:</td>
                            <td>
                                {{ $purchasing_order->referensi }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>BATAS WAKTU PENGIRIMAN</strong>
                            </td>
                            <td>:</td>
                            <td>
                                {{ Carbon\Carbon::parse($purchasing_order->tgl_pengiriman)->translatedFormat('d F Y') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="column">
                <table class="border-outside">
                    <thead>
                        <th class="bg-gray">
                            <strong>ALAMAT PENGIRIMAN</strong>
                        </th>
                    </thead>
                    <tbody style="">
                        <tr>
                            <td>
                                PT. JAYA SURVEI INDONESIA
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Jl. Komp. Bier No.18E, RT.4/RW.1, Menteng Dalam, Tebet, Jakarta Selatan
                                DKI Jakarta 12870 <br>
                                Up. Rizkyandi Nugraha
                                0881-0101-07768

                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="column">
                <table class="border-outside">
                    <thead>
                        <th class="bg-gray">
                            <strong>NOTE</strong>
                        </th>
                    </thead>
                    <tbody style="">
                        @forelse($group_catatan_purchasing_order as $catatan_po)
                            <tr>
                                <td>
                                    {{ $catatan_po->catatan }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td>
                                    -
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="list-item full-width">
            <div class="row">
                <table class="border">
                    <thead>
                        <tr>
                            <th>NO.</th>
                            <th>NAMA BARANG</th>
                            <th>UNIT</th>
                            <th>QTY</th>
                            <th>HARGA SATUAN</th>
                            <th>JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($group_item_purchasing_order as $item)
                            <tr>
                                <td> {{ $i++ }} </td>
                                <td>
                                    @if ($item->produk_id != null)
                                        {{ $item->produk->alat_produk->alat }} -
                                        {{ $item->produk->brand_produk->brand }}
                                    @else
                                        {{ $item->aksesoris->nama_aksesoris }}
                                    @endif
                                </td>
                                <td>
                                    @if ($item->produk_id != null)
                                        {{ $item->produk->tipe_produk->tipe }}
                                    @else
                                        {{ $item->aksesoris->keterangan }}
                                    @endif
                                </td>
                                <td> {{ $item->qty }} </td>
                                <td>
                                    @if ($item->harga_satuan == 0)
                                        -
                                    @else
                                        {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td>
                                    @if ($item->total == 0)
                                        -
                                    @else
                                        {{ number_format($item->total, 0, ',', '.') }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <!-- Add other rows as needed -->
                        <tr>
                            <td colspan="5">Sub Total</td>
                            <td>{{ number_format($purchasing_order->total, 0, ',', '.') }}</td>
                        </tr>
                        @if ($purchasing_order->vendor->status_ppn == 1)
                            @php
                                $ppn = ($purchasing_order->total * 11) / 100;
                            @endphp
                            <tr>
                                <td colspan="5">PPn 11%</td>
                                <td>{{ number_format($ppn, 0, ',', '.') }}</td>
                            </tr>
                        @else
                            @php
                                $ppn = 0;
                            @endphp
                        @endif

                        @php
                            $ongkir = $purchasing_order->group_item_purchasing_order->sum('ongkir');
                            $rebate = $purchasing_order->group_item_purchasing_order->sum('rebate');
                        @endphp

                        @if ($ongkir > 0)
                            <tr>
                                <td colspan="5">Biaya Pengiriman</td>
                                <td>{{ number_format($ongkir, 0, ',', '.') }}</td>
                            </tr>
                        @endif

                        @if ($rebate > 0)
                            <tr>
                                <td colspan="5">Diskon</td>
                                <td>{{ number_format($rebate, 0, ',', '.') }}</td>
                            </tr>
                        @endif

                        <tr>
                            <td colspan="5"><strong>TOTAL</strong></td>
                            <td><strong>
                                    {{ number_format($purchasing_order->total + $ppn - $rebate + $ongkir, 0, ',', '.') }}
                                </strong>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="footer">
            {{-- <div class="row">
            <div class="column">
                <strong>KETENTUAN :</strong><br>
                <ol>
                    @forelse($group_ketentuan_purchasing_order as $ketentuan_po)
                        <li>
                            {{$ketentuan_po->ketentuan}}
                        </li>
                    @empty
                        -
                    @endforelse
                </ol>
            </div>
        </div> --}}
            <div class="signature row">
                <div class="column">
                    <p>DISETUJUI OLEH: </p>
                    <p style="margin-top: 125px;"><strong>Nurdiansyah</strong><br>General Manager</p>
                </div>
                <div class="column">
                    <p>DIKETAHUI OLEH: </p>
                    <p style="margin-top: 125px;"><strong>Gunawan Saputro</strong><br>Direktur Utama</p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
