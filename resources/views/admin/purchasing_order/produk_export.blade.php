<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pembelian Produk</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="17"></th>
                <th>
                    @php
                        $ppn = 0;
                    @endphp
                    @foreach ($purchasing_orders as $purchasing_order)
                        @foreach ($purchasing_order->group_item_purchasing_order->whereNotNull('produk_id') as $item)
                            @php
                                $ppn += $item->ppn;
                            @endphp
                        @endforeach
                    @endforeach
                    {{ $ppn }}
                </th>
                <th>
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($purchasing_orders as $purchasing_order)
                        @foreach ($purchasing_order->group_item_purchasing_order->whereNotNull('produk_id') as $item)
                            @php
                                $total += $item->ppn + $item->total;
                            @endphp
                        @endforeach
                    @endforeach
                    {{ $total }}
                </th>
                <th colspan="2"></th>
                <th>
                    @php
                        $jumlah_dibayar = 0;
                    @endphp
                    @foreach ($purchasing_orders as $purchasing_order)
                        @foreach ($purchasing_order->group_item_purchasing_order->whereNotNull('produk_id') as $item)
                            @php
                                $jumlah_dibayar += $item->jumlah_dibayar;
                            @endphp
                        @endforeach
                    @endforeach
                    {{ $jumlah_dibayar }}
                </th>
                <th colspan="2"></th>
                <th style="font-weight: bold; text-align: center; background-color: #ffcc99" colspan="6">Kelengkapan Dokumen</th>
            </tr>
            <tr>
                <th style="width: 75px; font-weight: bold; text-align: center; background-color: #ffcc99">Tanggal PO</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Purchase Order</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">CODE</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Vendor</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Tanggal INV</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Keterangan</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Jatuh Tempo</th>
                <th style="width: 125px; font-weight: bold; text-align: center; background-color: #ffcc99">Invoice</th>
                <th style="width: 125px; font-weight: bold; text-align: center; background-color: #ffcc99">Tanggal Delivery</th>
                <th style="width: 125px; font-weight: bold; text-align: center; background-color: #ffcc99">No Seri Faktur</th>
                <th style="width: 125px; font-weight: bold; text-align: center; background-color: #ffcc99">Unit Produk</th>
                <th style="width: 125px; font-weight: bold; text-align: center; background-color: #ffcc99">Terjual Ke</th>
                <th style="width: 125px; font-weight: bold; text-align: center; background-color: #ffcc99">Status Barang</th>
                <th style="width: 125px; font-weight: bold; text-align: center; background-color: #ffcc99">Serial Number</th>
                <th style="width: 75px; font-weight: bold; text-align: center; background-color: #ffcc99">QTY</th> <!-- O -->
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">DPP/Unit</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Ongkir</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">PPN</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Total</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Status Pengiriman</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Tanggal Payment</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Bank Amount</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Selisih</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Dll</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Purchase Order</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Invoice</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Faktur</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Delivery Note</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Kwitansi</th>
                <th style="width: 150px; font-weight: bold; text-align: center; background-color: #ffcc99">Link Dokumen</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchasing_orders as $purchasing_order)
                @foreach ($purchasing_order->group_item_purchasing_order->whereNotNull('produk_id') as $item)
                    <tr>
                        <td style="text-align: center">
                            {{ \Carbon\Carbon::parse($purchasing_order->tgl_po)->format('d/m/Y') }}
                        </td>
                        <td style="text-align: center">
                            {{ $purchasing_order->no_po }}
                        </td>
                        <td style="text-align: center">
                            {{ $purchasing_order->vendor->kode }}
                        </td>
                        <td>
                            {{ $purchasing_order->vendor->nama_vendor }}
                        </td>
                        <td style="text-align: center">
                            {{ \Carbon\Carbon::parse($purchasing_order->tgl_po)->format('d/m/Y') }}
                        </td>
                        {{-- Keterangan --}}
                        <td style="text-align: center">
                            {{ strtoupper($purchasing_order->jenis_pembayaran) }}
                        </td>
                        <td style="text-align: center">
                            {{ \Carbon\Carbon::parse($purchasing_order->tgl_jatuh_tempo)->format('d/m/Y') }}
                        </td>
                        <td style="text-align: center">
                            {{ $purchasing_order->no_invoice }}
                        </td>
                        <td style="text-align: center">
                            {{ \Carbon\Carbon::parse($purchasing_order->tgl_pengiriman)->format('d/m/Y') }}
                        </td>
                        <td style="text-align: center">
                            @if($purchasing_order->vendor->status_ppn == 1)
                            {{ $purchasing_order->no_seri_faktur }}
                            @else
                            NON PKP
                            @endif
                        </td>
                        <td style="text-align: center">
                            {{ $item->produk->alat_produk->alat }}
                            {{ $item->produk->brand_produk->brand }}
                            {{ $item->produk->tipe_produk->tipe }}
                        </td>
                        <td style="text-align: center">
                            TERJUAL KE
                        </td>
                        <td style="text-align: center">
                            @if($item->produk->status_barang == 1)
                            Asset
                            @elseif($item->produk->status_barang == 2)
                            Stok
                            @else
                            Dipinjam
                            @endif
                        </td>
                        <td style="text-align: center">
                            {{ $item->produk->serial_number }}
                        </td>
                        <td style="text-align: center">
                            1
                        </td>
                        <td>
                            {{ $item->harga_satuan }}
                        </td>
                        <td>
                            {{ $item->ongkir }}
                        </td>
                        <td>
                            {{ $item->ppn }}
                        </td>
                        <td>
                            {{ $item->total + $item->ppn }}
                        </td>
                        <td style="text-align: center">
                            {{ ucwords($item->status_pengiriman) }}
                        </td>
                        <td style="text-align: center">
                            {{ \Carbon\Carbon::parse($purchasing_order->tgl_pembayaran)->format('d/m/Y') }}
                        </td>
                        <td>
                            {{ $item->jumlah_dibayar }}
                        </td>
                        <td>
                            {{ abs($item->jumlah_dibayar - ($item->total + $item->ppn)) }}
                        </td>
                        <td style="text-align: center">
                            -
                        </td>
                        <td style="text-align: center">
                            @if($item->dokumen_purchase_order)
                                ✓
                            @endif
                        </td>
                        <td style="text-align: center">
                            @if($item->dokumen_invoice)
                                ✓
                            @endif
                        </td>
                        <td style="text-align: center">
                            @if($item->dokumen_faktur)
                                ✓
                            @endif
                        </td>
                        <td style="text-align: center">
                            @if($item->dokumen_delivery_note)
                                ✓
                            @endif
                        </td>
                        <td style="text-align: center">
                            @if($item->dokumen_kwitansi)
                                ✓
                            @endif
                        </td>
                        <td>
                            @if($item->link_dokumen)
                                <a href="{{$item->link_dokumen}}">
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
