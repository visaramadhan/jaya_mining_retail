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
                <th colspan="5"></th>
                <th colspan="3">PERIODE</th>
                <th colspan="6"></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>TANGGAL</td>
                <td>INV</td>
                <td>CUSTOMER</td>
                <td>ITEM</td>
                <td>SN</td>
                <td>MULAI</td>
                <td>SELESAI</td>
                <td>STATUS</td>
                <td>JUMLAH HARI</td>
                <td>NILAI INVOICE</td>
                <td>ONGKIR</td>
                <td>PPn</td>
                <td>PPh 23</td>
                <td>TOTAL</td>
            </tr>
            {{-- Store sewa_id to compare --}}
            @php
                $sewa_id = null;
            @endphp
            @foreach ($group_item_sewa as $item)
                @if($item->sewa_id != $sewa_id && $sewa_id != null)
                <tr></tr>
                @endif
                <tr>
                    <td> {{$item->tgl_invoices}} </td>
                    <td> {{$item->nomor_invoices}} </td>
                    <td> {{$item->nama_customer}} - {{$item->nama_perusahaan}} </td>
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
                    <td> {{$item->tgl_mulai_sewa}} </td>
                    <td> {{$item->tgl_selesai_sewa}} </td>
                    <td>
                        @if($item->status_transaksi == 1)
                            JALAN
                        @elseif($item->status_transaksi == 2)
                            SELESAI
                        @elseif($item->status_transaksi == 3)
                            BATAL
                        @endif
                    </td>
                    <td> {{$item->jumlah_hari}} </td>
                    <td> {{$item->total}} </td>
                    <td> {{$item->biaya_pengiriman}} </td>
                    <td> {{$item->ppn}} </td>
                    <td> {{$item->pph_23}} </td>
                    <td> {{$item->total + $item->biaya_pengiriman + $item->ppn - $item->pph_23}} </td>
                </tr>
                @php
                    $sewa_id = $item->sewa_id;
                @endphp
            @endforeach
        </tbody>
    </table>
</body>
</html>
