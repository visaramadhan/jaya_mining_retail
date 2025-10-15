<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            /* font-family: 'Times new Roman' ,'Open Sans', sans-serif; */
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
            /* font-size: 15px; */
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
        <div class="text-center tanggal">
            <b><h3>SURAT PERNYATAAN <br> GARANSI UNIT</h3></b>
        </div>
        <div style="margin-top: 20px;">
            Yang bertanda tangan dibawah ini:
        </div>

        <div style="margin-top: 15px;">
            <table border="0" style="width: 100%;" cellspacing="0">
                <tr>
                    <td style="width: 40%;">Nama</td>
                    <td>:</td>
                    <td style="width: 55%;"> <b>GUNAWAN SAPUTRO</b> </td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td> Direktur Utama </td>
                </tr>
                <tr>
                    <td>Perusahaan</td>
                    <td>:</td>
                    <td> PT. Jaya Survey Indonesia </td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Alamat</td>
                    <td style="vertical-align: top;">:</td>
                    <td> Jl. Sapta No 36, Menteng Dalam. Kec. Tebet. Jakarta Selatan </td>
                </tr>
            </table>
        </div>
        <div style="margin-top: 15px;">
            <p class="text-justify">
                Dengan ini menyatakan bahwa perusahaan kami memberikan garansi terhadap unit/barang yang dibeli dengan detail sebagai berikut:
            </p>
        </div>
        <div style="margin-top: 15px;">
            <table border="0" style="width: 100%;" cellspacing="0">
                <tr>
                    <td style="width: 40%;">Perusahaan</td>
                    <td>:</td>
                    <td style="width: 55%;"> {{$jual->nama_perusahaan}} </td>
                </tr>
                <tr>
                    <td>Tanggal Pembelian</td>
                    <td>:</td>
                    <td> {{$jual->tgl_pembelian}} </td>
                </tr>
                <tr>
                    <td>Masa Berlaku Garansi</td>
                    <td>:</td>
                    <td>{{$jual->garansi}} Tahun / {{$jual->garansi * 12}} Bulan</td>
                </tr>
                <tr>
                    <td>Masa Berlaku Gratis Kalibrasi</td>
                    <td>:</td>
                    <td>{{$jual->free_kalibrasi}} Tahun / {{$jual->free_kalibrasi * 12}} Bulan</td>
                </tr>
            </table>
        </div>
        <div style="margin-top: 15px;">
            <table border="1" style="border-collapse: collapse; border: 1px solid; width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 35%">Alat</th>
                        <th style="width: 25%">Brand</th>
                        <th style="width: 35%">Type</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($group_item_jual as $item)
                        <tr>
                            <td class="text-center"> {{$i++}} </td>
                            <td class="text-center"> {{$item->alat}} </td>
                            <td class="text-center"> {{$item->brand}} </td>
                            <td class="text-center"> {{$item->tipe}} - {{$item->serial_number}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top: 15px;">
            <p class="text-justify">
                Garansi berlaku apabila terjadi malfungsi alat yang
                disebabkan oleh kesalahan manufaktur/pabrikasi dan tidak berlaku apabila didasarkan
                pada kelalaian pengguaan alat oleh user.
            </p>
        </div>
        <div style="margin-top: 15px;">
            <p class="text-justify">
                Demikian pernyataan ini kami buat untuk dipergunakan sebagaimana mestinya.
            </p>
        </div>
        <div style="float: right">
            <div style="margin-left: 3px; margin-top: 30px; text-align:center;">
                Jakarta, {{$tgl_sekarang}}
            </div>
            {{-- <img src="https://internal.jayasurvey.id/assets/ttd/ttd_pak_gunawan.png"
                style="margin-top: 15px;" alt=""> --}}
            <div style="margin-left: 3px; margin-top: 125px; text-align:center;">
                <b>Gunawan Saputro</b> <br>
                Direktur Utama
            </div>
        </div>
    </div>
</body>
</html>
