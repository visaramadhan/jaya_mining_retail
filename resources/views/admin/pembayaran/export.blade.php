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
                <td>TANGGAL</td>
                <td>INVOICE</td>
                <td>COA CUSTOMER</td>
                <td>PKP/NON</td>
                <td>CLIENT</td>
                <td>NO COA</td>
                <td>TRANSAKSI</td>
                <td>PRODUCT</td>
                <td>JATUH TEMPO</td>
                <td>DPP</td>
                <td>PPN</td>
                <td>PPH 23</td>
                <td>ONGKIR</td>
                <td>TOTAL</td>
                <td>TERBAYAR</td>
                <td>PIUTANG</td>
                <td>CASH / TOP</td>
                <td>PAYMENT DATE</td>
                <td>NO SERI FAKTUR</td>
                <td>TANGGAL FAKTUR</td>
                <td>NAMA PENANDATANGAN</td>
                <td>NO BUPOT</td>
            </tr>
        </thead>
        <tbody>
            {{-- Store service_kalibrasi_id to compare --}}
            @php
                $nomor_invoices_id = null;
            @endphp
            @foreach ($report_pembayaran as $item)
                {{-- @if($item->id != $service_kalibrasi_id && $service_kalibrasi_id != null) --}}
                {{-- <tr></tr>
                @endif --}}
                <tr>
                    <td> {{$item->tgl_dibuat}} </td>
                    <td> {{$item->no_invoice}} </td>
                    <td></td>
                    <td>
                        @if($status_pkp == 1)
                            PKP
                        @elseif ($status_pkp == 0)
                            NON
                        @endif
                    </td>
                    <td> {{$item->nama_customer}} - {{$item->nama_perusahaan}} </td>
                    <td> {{$item->no_coa}} </td>
                    <td> {{$item->transaksi}}</td>
                    <td> {{$item->produk}}</td>
                    <td> {{$item->tgl_jatuh_tempo}}</td>
                    <td>
                        {{$item->dpp}}
                    </td>
                    <td>
                        {{$item->ppn}}
                    </td>
                    <td>
                        {{$item->pph_23}}
                    </td>
                    <td>
                        {{$item->biaya_pengiriman}}
                    </td>
                    <td>
                        {{$item->total}}
                    </td>
                    <td>
                        {{$item->jumlah_dibayar}}
                    </td>
                    <td>
                        {{$item->selisih}}
                    </td>
                    <td>
                        {{$item->mekanisme_payment}}
                    </td>
                    <td>
                        {{$item->tgl_pembayaran}}
                    </td>
                    <td>
                        {{$item->no_faktur}}
                    </td>
                    <td>
                        {{$item->tgL_faktur}}
                    </td>
                    <td></td>
                    <td>
                        {{$item->no_bupot}}
                    </td>

                </tr>
                {{-- @php
                    $service_kalibrasi_id = $item->id;
                @endphp --}}
            @endforeach
        </tbody>
    </table>
</body>
</html>
