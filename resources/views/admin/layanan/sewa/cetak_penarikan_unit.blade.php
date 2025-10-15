<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$title}}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans&display=swap');
        @page {
            margin: 0cm;
        }
        body {
            background: url('{{asset("assets/letterhead/letterhead.png")}}');
            background-size: auto 100%;
            background-repeat: no-repeat;
        }
        .body {
            padding-top: 1cm;
            padding-right: 2.54cm ;
            /* padding-bottom: 3.67cm ; */
            padding-left: 2.54cm ;
            font-size: 15px;
            font-family: 'Tahoma', sans-serif;
            /* position: absolute;
            z-index: 1; */
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .text-justify {
            text-align: justify;
        }
        .tanggal {
            margin-top: 2.3cm;
            margin-right: 0.3cm;
            font-size: 12pt;
        }
        .table-nomor {
            border: 0;
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .page-break {
            page-break-after: always;
        }
        .table-ttd:before {
            content:"@";
            display:block;
            line-height:100px;
            text-indent:-99999px;
        }
    </style>
</head>

<body>
    <div class="body">
        <div style="margin-top: 6.5rem; font-size: 14pt;" class="text-center">
            <b>SURAT PENARIKAN BARANG</b>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <p class="text-justify">
                Kepada: <br>
                Bapak / Ibu {{$sewa->nama_customer}} <br>
                @if($sewa->nama_perusahaan != null)
                    {{$sewa->nama_perusahaan}} <br>
                @endif
                di Tempat.
            </p>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <p class="text-justify">
               Yang bertanda tangan dibawah ini:
            </p>
        </div>

        <div style="margin-top: 15px; margin-left: 1rem; font-size: 11pt !important;">
            <table border="0" style="width: 100%;" cellspacing="0">
                <tr>
                    <td style="width: 25%;">Nama</td>
                    <td>:</td>
                    <td style="width: 70%;"> <b>{{$user->nama}}</b> </td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td> {{$user->jabatan}} </td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Alamat</td>
                    <td style="vertical-align: top;">:</td>
                    <td>Jl. Sapta no.36, Menteng Dalam, Tebet, Jakarta Selatan, DKI Jakarta - 12870</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <p class="text-justify">
                Yang bertindak untuk dan atas nama PT. Jaya Survei Indonesia, selanjutnya akan melakukan penarikan unit barang dengan detail sebagai berikut:
            </p>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <table border="1" style="border-collapse: collapse; border: 1px solid; width: 100%;">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Detail Barang</th>
                        <th>Keterangan</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($group_item_sewa as $item)
                        <tr>
                            <td class="text-center"> {{ $i++ }} </td>
                            <td class="text-center">

                                @if($item->produk_id != null)
                                    {{ $item->alat }} - {{$item->brand}} - {{$item->tipe}}
                                @elseif ($item->aksesoris_id != null)
                                    {{ $item->nama_aksesoris }}
                                @endif

                            </td>
                            <td class="text-center">

                                @if($item->produk_id != null)
                                    -
                                @elseif ($item->aksesoris_id != null)
                                    {{$item->keterangan_aksesoris}}
                                @endif

                            </td>
                            <td class="text-center">

                                @if($item->produk_id != null)
                                    1
                                @elseif ($item->aksesoris_id != null)
                                    {{ $item->qty_aksesoris }}
                                @endif

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <p class="text-justify">
                Dikarenakan yang bersangkutan belum memenuhi kewajibannya dan tidak ada transaksi sejak bulan {{$sewa->tgl_mulai_sewa}}.
                Maka dari itu, kami akan melakukan penarikan unit barang secara sepihak berdasarkan informasi yang disebutkan.
            </p>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <p class="text-justify">
                Demikian surat pemberitahuan ini kami buat. Atas perhatian dan kerjasamanya, kami mengucapkan terimakasih.
            </p>
        </div>

        <div style="margin-top: 3rem !important;">
            <table border="0">
                <thead>
                    <tr>
                        <th style="font-weight: 400; text-align: left;">
                            Jakarta, {{ $sewa->tgl_sekarang }} <br>
                        </th>
                    </tr>
                </thead>
                <tbody class="table-ttd">
                    <tr>
                        <td>
                            <b>Nurdiansyah</b> <br>
                            Direktur Operasional
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
