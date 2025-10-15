<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ops Mobil</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="5"></th>
                <th colspan="2" style="text-align: center; background-color: #cfe2f3; font-weight: bold;">Pengisian</th>
                <th colspan="3"></th>
                <th colspan="2" style="text-align: center; background-color: #cfe2f3; font-weight: bold;">Yang Digunakan (Estimate)</th>
                <th colspan="2" style="text-align: center;">Rp. 123.456.789</th>
            </tr>
            <tr>
                <th style="text-align: center; width: 60px; background-color: #fef3cc; font-weight: bold;">NO</th>
                <th style="text-align: center; width: 100px; background-color: #fef3cc; font-weight: bold;">Tanggal</th>
                <th style="text-align: center; width: 245px; background-color: #fef3cc; font-weight: bold;">Nama &amp; Perusahaan</th>
                <th style="text-align: center; width: 135px; background-color: #fef3cc; font-weight: bold;">No. Invoice</th>
                <th style="text-align: center; width: 275px; background-color: #fef3cc; font-weight: bold;">Keterangan</th>
                <th style="text-align: center; width: 100px; background-color: #cfe2f3; font-weight: bold; color: red;">E-Toll</th>
                <th style="text-align: center; width: 100px; background-color: #cfe2f3; font-weight: bold; color: red;">Bensin</th>
                <th style="text-align: center; width: 100px; background-color: #fef3cc; font-weight: bold;">Dari</th>
                <th style="text-align: center; width: 100px; background-color: #fef3cc; font-weight: bold;">Kemana</th>
                <th style="text-align: center; width: 145px; background-color: #fef3cc; font-weight: bold;">Jarak G-Maps (PP)</th>
                <th style="text-align: center; width: 100px; background-color: #cfe2f3; font-weight: bold;">E-Toll</th>
                <th style="text-align: center; width: 100px; background-color: #cfe2f3; font-weight: bold;">Bensin</th>
                <th style="text-align: center; width: 100px; background-color: #fef3cc; font-weight: bold;">Nilai</th>
                <th style="text-align: center; width: 100px; background-color: #fef3cc; font-weight: bold;">Approve</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reimburses as $reimburse)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td style="text-align: center;">{{ \Carbon\Carbon::parse($reimburse->tgl_reimburse)->format('d/m/Y') }}</td>
                    <td>{{ $reimburse->nama }} - {{ $reimburse->perusahaan }}</td>
                    <td style="text-align: center;">
                        @if($reimburse->nomor_invoice_id)
                            {{ $reimburse->nomor_invoice->no_invoice }}
                        @elseif($reimburse->nomor_proforma_id)
                            {{ $reimburse->nomor_proforma->no_proforma }}
                        @else
                            -
                        @endif
                    </td>
                    <td style="text-align: center;">{{ $reimburse->deskripsi ?? '-' }}</td>
                    <td>{{ $reimburse->pengisian_e_toll ?? 0 }}</td>
                    <td>{{ $reimburse->pengisian_bensin ?? 0 }}</td>
                    <td style="text-align: center;">{{ $reimburse->dari ?? '-' }}</td>
                    <td style="text-align: center;">{{ $reimburse->ke ?? '-' }}</td>
                    <td style="text-align: center;">{{ $reimburse->jarak_g_maps ?? '-' }}</td>
                    <td>{{ $reimburse->penggunaan_e_toll ?? 0 }}</td>
                    <td>{{ $reimburse->penggunaan_bensin ?? 0 }}</td>
                    <td>{{ $reimburse->total_nominal ?? 0 }}</td>
                    <td style="text-align: center;">{{ ucwords($reimburse->status_approval ?? 'pending') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
