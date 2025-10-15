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
        /* body {
            background: url('http://jaya-erp-v2.test/assets/letterhead/surat_tugas.png');
            background-size: auto 100%;
            background-repeat: no-repeat;
        } */

        body {
            background: url('https://internal.jayasurvey.id/assets/letterhead/surat_tugas.png');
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
        <div class="text-center tanggal">
            <b style="font-size: 14pt !important;"><u>SURAT TUGAS</u></b> <br>
            <b>No. {{$surat_tugas_jasa->no_surat}}</b>
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <p class="text-justify">
               Yang bertanda tangan dibawah ini:
            </p>
        </div>

        <div style="margin-top: 15px; margin-left: 1rem; font-size: 12pt !important;">
            <table border="0" style="width: 100%;" cellspacing="0">
                <tr>
                    <td style="width: 40%;">Nama</td>
                    <td>:</td>
                    <td style="width: 55%;"> <b>Gunawan Saputro</b> </td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>Direktur</td>
                </tr>
                <tr>
                    <td>Perusahaan</td>
                    <td>:</td>
                    <td>PT Jaya Survei Indonesia</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Alamat</td>
                    <td style="vertical-align: top;">:</td>
                    <td>SOHO Pancoran Building, Noble Tower 20th floor, Suite 2015
                        Jl. MT Haryono Kav. 2-3 Pancoran, Jakarta Selatan</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <p class="text-justify">
                Dengan ini menugaskan:
            </p>
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <table border="1" style="border-collapse: collapse; border: 1px solid; width: 100%;">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Bagian</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($group_item_surat_tugas_jasa as $item)
                        <tr>
                            <td class="text-center"> {{$i++}} </td>
                            <td class="text-center"> {{$item->nama}} </td>
                            <td class="text-center"> {{$item->jabatan}} </td>
                            <td class="text-center"> {{$item->bagian}} </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <p class="text-justify">
                {{$surat_tugas_jasa->deskripsi}}
            </p>
            <p class="text-justify">
                Demikian Surat Tugas ini diterbitkan untuk digunakan sebagaimana mestinya
            </p>
        </div>

        <div style="margin-top: 3rem !important;">
            <table border="0">
                <thead>
                    <tr>
                        <th style="font-weight: 400; text-align: left;">
                            <b>Jakarta, {{$surat_tugas_jasa->tgl_dibuat}}</b> <br>
                            <b>PT. JAYA SURVEI INDONESIA</b>
                        </th>
                    </tr>
                </thead>
                <tbody class="table-ttd">
                    <tr>
                        <td>
                            <b><u>GUNAWAN SAPUTRO</u></b> <br>
                            Direktur Utama
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
