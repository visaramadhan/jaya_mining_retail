<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pengiriman Sewa</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th style="background-color: #00ffff; text-align: center; width: 50px;">No</th>
                <th style="background-color: #00ffff; text-align: center; width: 175px;">Tanggal Pengiriman</th>
                <th style="background-color: #00ffff; text-align: center; width: 120px;">Nomor Resi</th>
                <th style="background-color: #00ffff; text-align: center; width: 175px;">Nama Client</th>
                <th style="background-color: #00ffff; text-align: center; width: 175px;">Perusahaan</th>
                <th style="background-color: #00ffff; text-align: center; width: 100px;">Ekspedisi</th>
                <th style="background-color: #00ffff; text-align: center; width: 100px;">Berat (KG)</th>
                <th style="background-color: #00ffff; text-align: center; width: 100px;">Jumlah Koli</th>
                <th style="background-color: #00ffff; text-align: center; width: 100px;">Harga</th>
                <th style="background-color: #00ffff; text-align: center; width: 100px;">Status</th>
                <th style="background-color: #00ffff; text-align: center; width: 100px;">Estimasi Perkiraan</th>
                <th style="background-color: #00ffff; text-align: center; width: 175px;">Tanggal Pembaharuan</th>
                <th style="background-color: #00ffff; text-align: center; width: 100px;">Jumlah Hari</th>
                <th style="background-color: #00ffff; text-align: center; width: 120px;">Lokasi Tujuan</th>
                <th style="background-color: #00ffff; text-align: center; width: 120px;">Provinsi Tujuan</th>
                <th style="background-color: #00ffff; text-align: center; width: 120px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pengiriman as $index => $item)
                <tr>
                    <td style="text-align: center;"> {{$loop->iteration}} </td>
                    <td style="text-align: center;"> {{ \Carbon\Carbon::parse($item->tanggal_pengiriman)->translatedFormat('d/m/Y') }} </td>
                    <td style="text-align: center;">{{ "'".$item->nomor_resi }}</td>
                    @php
                        $customer = $item->sewa->customer ??
                                    $item->jual->customer ??
                                    $item->jasa->customer ??
                                    $item->service_kalibrasi->customer ?? null;
                    @endphp

                    <td style="text-align: center;">{{ $customer->nama_customer ?? '' }}</td>
                    <td style="text-align: center;">{{ $customer->nama_perusahaan ?? '' }}</td>
                    <td style="text-align: center;">{{ $item->nama_kurir }}</td>
                    <td style="text-align: center;">{{ $item->berat }}</td>
                    <td style="text-align: center;">{{ $item->jumlah_koli }}</td>
                    <td>{{ $item->harga }}</td>
                    <td style="text-align: center;">{{ ucwords($item->status_pengiriman) }}</td>
                    <td style="text-align: center;">{{ $item->estimasi_perkiraan }} Hari</td>
                    <td style="text-align: center;"> {{ \Carbon\Carbon::parse($item->updated_at)->translatedFormat('d/m/Y') }} </td>
                    <td style="text-align: center;">{{ $item->jumlah_hari }}</td>
                    <td style="text-align: center;">{{ $item->lokasi_tujuan }}</td>
                    <td style="text-align: center;">{{ $item->provinsi_tujuan }}</td>
                    <td style="text-align: center;">{{ $item->keterangan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
