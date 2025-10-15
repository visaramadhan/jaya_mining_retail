<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Supply Chain Management</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th style="text-align: center; width: 60px; background-color: #d9d9d9; font-weight: bold;">NO</th>
                <th style="text-align: center; width: 100px; background-color: #d9d9d9; font-weight: bold;">Tanggal</th>
                <th style="text-align: center; width: 200px; background-color: #d9d9d9; font-weight: bold;">Nama dan Perusahaan</th>
                <th style="text-align: center; width: 100px; background-color: #d9d9d9; font-weight: bold;">RFP</th>
                <th style="text-align: center; width: 155px; background-color: #d9d9d9; font-weight: bold;">Nomor RFP</th>
                <th style="text-align: center; width: 155px; background-color: #d9d9d9; font-weight: bold;">Nomor Invoice</th>
                <th style="text-align: center; width: 255px; background-color: #d9d9d9; font-weight: bold;">Deskripsi</th>
                <th style="text-align: center; width: 200px; background-color: #d9d9d9; font-weight: bold;">Payment Type</th>
                <th style="text-align: center; width: 155px; background-color: #d9d9d9; font-weight: bold;">Total Nominal</th>
                <th style="text-align: center; width: 225px; background-color: #d9d9d9; font-weight: bold;">VA / Rekening</th>
                <th style="text-align: center; width: 150px; background-color: #d9d9d9; font-weight: bold;">Bank</th>
                <th style="text-align: center; width: 200px; background-color: #d9d9d9; font-weight: bold;">Pemilik Rekening</th>
                <th style="text-align: center; width: 200px; background-color: #d9d9d9; font-weight: bold;">Approved</th>
                <th style="text-align: center; width: 170px; background-color: #d9d9d9; font-weight: bold;">Upload Bukti</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reimburses as $reimburse)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td style="text-align: center;">{{ \Carbon\Carbon::parse($reimburse->tgl_reimburse)->format('d/m/Y') }}</td>
                    <td>{{ $reimburse->nama }} - {{ $reimburse->perusahaan }}</td>
                    @if($reimburse->status_pkp == 1)
                        <td style="text-align: center; background-color: green; color: black;">
                            {{$reimburse->kodeRfpReimburse->kode_rfp_pkp}}
                        </td>
                    @else
                        <td style="text-align: center; background-color: red; color: white;">
                            {{$reimburse->kodeRfpReimburse->kode_rfp_non_pkp}}
                        </td>
                    @endif
                    <td>
                        {{$reimburse->no_reimburse}}
                    </td>
                    <td>
                        @if($reimburse->purchasing_order_id)
                            {{$reimburse->purchasing_order->no_invoice}}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        {{$reimburse->deskripsi}}
                    </td>
                    @if($reimburse->payment_type == 'transfer')
                        <td style="text-align: center; background-color: green; color: black;">
                            {{ ucwords($reimburse->payment_type) }}
                        </td>
                    @else
                        <td style="text-align: center; background-color: red; color: white;">
                            {{ ucwords($reimburse->payment_type) }}
                        </td>
                    @endif
                    <td style="text-align: center;">{{ $reimburse->total_nominal }}</td>
                    <td style="text-align: center;">
                        @if($reimburse->nomor_va)
                            {{$reimburse->nomor_va}}
                        @else
                            {{$reimburse->nomor_rekening}}
                        @endif
                    </td>
                    <td style="text-align: center;">
                        {{$reimburse->bank}}
                    </td>
                    <td style="text-align: center;">
                        {{$reimburse->nama_penerima}}
                    </td>
                    <td style="text-align: center;">{{ ucwords($reimburse->status_approval ?? 'pending') }}</td>
                    <td style="text-align: center;">Upload Bukti</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
