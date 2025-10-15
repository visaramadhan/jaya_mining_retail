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
                <td colspan="18"></td>
            </tr>
        </thead>
        <tbody>
            <tr>
                {{-- Warna Abu --}}
                <td>TANGGAL</td>
                <td>JENIS TRANSAKSI</td>
                <td>NO TRANSAKSI</td>
                <td>INV</td>
                <td>CUSTOMER</td>
                <td>NO PURCHASE ORDER</td>
                <td>TANGGAL MASUK</td>
                <td>TANGGAL KELUAR</td>
                <td>KATEGORI</td>
                <td>SN</td>
                <td>TIPE</td>
                <td>BRAND</td>
                <td>UNIT</td>
                {{-- Warna Orange --}}
                <td>HARGA</td>
                <td>PPn</td>
                <td>PPh 23</td>
                <td>ONGKIR</td>
                <td>TOTAL</td>
            </tr>
            {{-- Store service_kalibrasi_id to compare --}}
            @php
                $service_kalibrasi_id = null;
            @endphp
            @foreach ($report_service_kalibrasi as $item)
                @if($item->id != $service_kalibrasi_id && $service_kalibrasi_id != null)
                <tr></tr>
                @endif
                <tr>
                    <td> {{$item->tgl_invoices}} </td>
                    <td>
                        @if($item->status == 1)
                            Service
                        @elseif ($item->status == 2)
                            Kalibrasi
                        @endif
                    </td>
                    <td> {{$item->no_transaksi}} </td>
                    <td> {{$item->no_invoice}} </td>
                    <td> {{$item->nama_customer}} - {{$item->nama_perusahaan}} </td>
                    <td> {{$item->purchasing_order}}</td>
                    <td> {{$item->tgl_masuk}}</td>
                    <td> {{$item->tgl_keluar}}</td>
                    <td>
                        @if($item->status == 1)
                            {{$item->kategori_service}}
                        @elseif($item->status == 2)
                            {{$item->kategori_kalibrasi}}
                        @endif
                    </td>
                    <td>
                        @if($item->status == 1)
                            {{$item->serial_number_service}}
                        @elseif($item->status == 2)
                            {{$item->serial_number_kalibrasi}}
                        @endif
                    </td>
                    <td>
                        @if($item->status == 1)
                            {{$item->tipe_service}}
                        @elseif($item->status == 2)
                            {{$item->tipe_kalibrasi}}
                        @endif
                    </td>
                    <td>
                        @if($item->status == 1)
                            {{$item->brand_service}}
                        @elseif($item->status == 2)
                            {{$item->brand_kalibrasi}}
                        @endif
                    </td>
                    <td>
                        1
                    </td>

                    <td>
                        @if($item->status == 1)
                            {{$item->harga_service}}
                        @elseif($item->status == 2)
                            {{$item->harga_kalibrasi}}
                        @endif
                    </td>
                    <td> {{$item->biaya_pengiriman}} </td>
                    <td> {{$item->ppn}} </td>
                    <td> {{$item->pph_23}} </td>
                    <td>
                        @if($item->status == 1)
                            {{$item->harga_service + $item->biaya_pengiriman + $item->ppn - $item->pph_23}}
                        @elseif($item->status == 2)
                            {{$item->harga_kalibrasi + $item->biaya_pengiriman + $item->ppn - $item->pph_23}}
                        @endif
                    </td>
                </tr>
                @php
                    $service_kalibrasi_id = $item->id;
                @endphp
            @endforeach
        </tbody>
    </table>
</body>
</html>
