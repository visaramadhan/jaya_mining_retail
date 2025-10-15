<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pembelian Aksesoris</title>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th colspan="15"></th>
                <th>
                    @php
                        $jumlah_dibayar = 0;
                    @endphp
                    @foreach ($purchasing_orders as $purchasing_order)
                        @foreach ($purchasing_order->group_item_purchasing_order->whereNotNull('aksesoris_id') as $item)
                            @php
                                $jumlah_dibayar += $item->jumlah_dibayar;
                            @endphp
                        @endforeach
                    @endforeach
                    {{ $jumlah_dibayar }}
                </th>
            </tr>
            <tr>
                <th colspan="14"></th>
                <th style="font-weight: bold; text-align: center; background-color: #ffcc99" colspan="3">MANDIRI</th>
                <th style="font-weight: bold; text-align: center; background-color: #a2c4c9" colspan="6">Kelengkapan
                    Dokumen</th>
            </tr>
            <tr>
                <th style="width: 75px; font-weight: bold; text-align: center; background-color: #c0c0c0">Tanggal</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #c0c0c0">Vendor</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #c0c0c0">Jatuh Tempo
                </th>
                <th style="width: 250px; font-weight: bold; text-align: center; background-color: #c0c0c0">Item</th>
                <th style="width: 75px; font-weight: bold; text-align: center; background-color: #c0c0c0">Unit</th>
                <th style="width: 125px; font-weight: bold; text-align: center; background-color: #c0c0c0">INV</th>
                <th style="width: 75px; font-weight: bold; text-align: center; background-color: #c0c0c0">SN</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ff2600">Terjual Ke
                    PKP</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Keterangan
                </th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Rebate</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #c0c0c0">Harga/Unit
                </th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #c0c0c0">DPP/Unit</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #c0c0c0">Ongkir</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #c0c0c0">Total</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Tanggal</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Bank Amount
                </th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Selisih</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #a2c4c9">Purchase
                    Order</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #a2c4c9">Invoice</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #a2c4c9">Faktur</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #a2c4c9">Delivery Note
                </th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #a2c4c9">Kwitansi</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #a2c4c9">Link Dokumen
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchasing_orders as $purchasing_order)
                @foreach ($purchasing_order->group_item_purchasing_order->whereNotNull('aksesoris_id') as $item)
                    <tr>
                        <td style="text-align: center">
                            {{ \Carbon\Carbon::parse($purchasing_order->tgl_po)->format('d/m/Y') }}
                        </td>
                        <td>
                            {{ $purchasing_order->vendor->nama_vendor }}
                        </td>
                        <td style="text-align: center">
                            {{ \Carbon\Carbon::parse($purchasing_order->tgl_jatuh_tempo)->format('d/m/Y') }}
                        </td>
                        <td style="text-align: center">
                            {{ $item->aksesoris->nama_aksesoris }}
                        </td>
                        <td style="text-align: center">
                            {{ $item->qty }}
                        </td>
                        <td style="text-align: center">
                            {{ $purchasing_order->no_invoice }}
                        </td>
                        <td style="text-align: center">
                            -
                        </td>
                        <td style="text-align: center">
                            -
                        </td>
                        <td style="text-align: center">
                            -
                        </td>
                        <td>
                            {{ $item->rebate }}
                        </td>
                        <td>
                            {{ $item->harga_satuan }}
                        </td>
                        <td>
                            {{ $item->total }}
                        </td>
                        <td>
                            {{ $item->ongkir }}
                        </td>
                        <td>
                            {{ $item->total }}
                        </td>
                        <td style="text-align: center">
                            {{ \Carbon\Carbon::parse($purchasing_order->tgl_pembayaran)->format('d/m/Y') }}
                        </td>
                        <td>
                            {{ $item->jumlah_dibayar }}
                        </td>
                        <td>
                            {{ abs($item->jumlah_dibayar - $item->total) }}
                        </td>
                        <td style="text-align: center">
                            @if ($item->dokumen_purchase_order)
                                ✓
                            @endif
                        </td>
                        <td style="text-align: center">
                            @if ($item->dokumen_invoice)
                                ✓
                            @endif
                        </td>
                        <td style="text-align: center">
                            @if ($item->dokumen_faktur)
                                ✓
                            @endif
                        </td>
                        <td style="text-align: center">
                            @if ($item->dokumen_delivery_note)
                                ✓
                            @endif
                        </td>
                        <td style="text-align: center">
                            @if ($item->dokumen_kwitansi)
                                ✓
                            @endif
                        </td>
                        <td>
                            @if ($item->link_dokumen)
                                <a href="{{ $item->link_dokumen }}">
                                    Link Dokumen
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>

</html>
