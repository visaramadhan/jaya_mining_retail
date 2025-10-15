<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Perusahaan</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th colspan="13"></th>
                <th colspan="2">PEMBELIAN</th>
                <th colspan="6">PENJUALAN</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>TANGGAL INVOICE</td>
                <td>NO TRANSAKSI</td>
                <td>STATUS</td>
                <td>INVOICE</td>
                <td>CUSTOMER</td>
                <td>NO. PURCHASE ORDER</td>
                <td>ITEM</td>
                <td>SN</td>
                <td>SKU</td>
                <td>ASAL STOCK</td>
                <td>GARANSI (Tahun)</td>
                <td>FREE KALIBRASI (Tahun)</td>
                <td>UNIT</td>
                <td>DPP BELI / UNIT</td>
                <td>DPP + PPn</td>
                <td>HARGA JUAL / UNIT</td>
                <td>HARGA JUAL</td>
                <td>PPn</td>
                <td>DPP + PPn</td>
                <td>ONGKIR</td>
                <td>PPh 23</td>
                <td>TOTAL</td>
            </tr>
            {{-- Store jual_id to compare --}}
            @php
                $jual_id = null;
                $nomor_invoices_id = null;
            @endphp
            @foreach ($group_item_jual as $item)
                @if(($item->jual_id != $jual_id && $jual_id != null) || ($item->nomor_invoices_id != $nomor_invoices_id && $nomor_invoices_id != null))

                <tr></tr>
                @endif
                <tr>
                    <td>
                        @if($item->status_termin == 1)
                            {{$item->tgl_invoices_termin}}
                        @else
                            {{$item->tgl_invoices}}
                        @endif
                    </td>
                    <td> {{$item->no_transaksi}} </td>
                    <td>
                        @if($item->status_transaksi == 1)
                            JALAN
                        @elseif($item->status_transaksi == 2)
                            SELESAI
                        @elseif($item->status_transaksi == 3)
                            BATAL
                        @endif
                    </td>
                    <td>
                        @if($item->status_termin == 1)
                            {{$item->nomor_invoices_termin}}
                        @else
                            {{$item->nomor_invoices}}
                        @endif
                    </td>
                    <td> {{$item->nama_customer}} - {{$item->nama_perusahaan}} </td>
                    <td> {{$item->purchasing_order}} </td>
                    <td>
                        @if($item->produk_id != null)
                            {{$item->alat}} - {{$item->brand}} - {{$item->tipe}}
                        @elseif ($item->aksesoris_id != null)
                            {{$item->nama_aksesoris}}
                        @endif
                    </td>
                    <td>
                        @if($item->produk_id != null)
                            {{$item->serial_number}}
                        @elseif ($item->aksesoris_id != null)
                            -
                        @endif
                    </td>
                    <td>
                        @if($item->produk_id != null)
                            {{$item->sku_produk}}
                        @elseif ($item->aksesoris_id != null)
                            {{$item->sku_aksesoris}}
                        @endif
                    </td>
                    <td>
                        STOCK
                    </td>
                    <td>
                        {{$item->garansi}}
                    </td>
                    <td>
                        {{$item->free_kalibrasi}}
                    </td>
                    <td>
                        @if($item->produk_id != null)
                            1
                        @elseif ($item->aksesoris_id != null)
                            {{$item->qty_aksesoris}}
                        @endif
                    </td>
                    <td> {{$item->harga_pembelian}} </td>
                    <td> {{$item->harga_pembelian + $item->harga_pembelian_ppn}} </td>
                    <td> {{$item->harga}} </td>
                    <td> {{$item->total}} </td>
                    <td>
                        @if($item->status_pkp == 1)
                            {{($item->harga * 11/100)}}
                        @else
                            0
                        @endif
                    </td>
                    <td>
                        @if($item->status_pkp == 1)
                            {{($item->total * 11/100) + $item->total}}
                        @else
                            {{$item->total}}
                        @endif
                    </td>
                    <td> {{$item->biaya_pengiriman}} </td>
                    <td> {{$item->pph_23}} </td>
                    <td> {{$item->total + $item->biaya_pengiriman + $item->ppn - $item->pph_23}} </td>
                </tr>
                @php
                    $jual_id = $item->jual_id;
                    $nomor_invoices_id = $item->nomor_invoices_id;
                @endphp
            @endforeach
        </tbody>
    </table>
</body>
</html>
