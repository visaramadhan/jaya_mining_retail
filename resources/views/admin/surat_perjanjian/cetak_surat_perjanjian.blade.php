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
            background: url('https://internal.jayasurvey.id/assets/letterhead/letterhead_new.png');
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
            <b style="font-size: 14pt !important;"><u>SURAT PERJANJIAN SEWA PERALATAN</u></b> <br>
            No. {{$surat_perjanjian_sewa->no_surat}}
        </div>

        <div class="text-center" style="margin-top: 1rem; font-size: 12pt !important;">
            <div>
                <b>ANTARA</b>
            </div>
            <div style="margin-top: 8px;">
                <b>PT. JAYA SURVEI INDONESIA</b>
            </div>
            <div style="margin-top: 8px;">
                <b>DAN</b>
            </div>
            <div style="margin-top: 8px;">
                <b> {{strtoupper($surat_perjanjian_sewa->nama_perusahaan_penerima)}} </b>
            </div>
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <p class="text-justify">
                Pada hari ini {{$tanggal_full_huruf}}, yang bertanda tangan dibawah ini:
            </p>
        </div>

        <div style="margin-top: 15px; margin-left: 1rem; font-size: 12pt !important;">
            <table border="0" style="width: 100%;" cellspacing="0">
                <tr>
                    <td rowspan="4" style="vertical-align: top;">I.</td>
                    <td style="width: 40%;">Nama</td>
                    <td>:</td>
                    <td style="width: 55%;"> <b>Gunawan Saputro</b> </td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td> Direktur Utama </td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Alamat</td>
                    <td style="vertical-align: top;">:</td>
                    <td>Jln. Sapta No 36 Menteng Dalam Kec. Tebet Jakarta Selatan</td>
                </tr>
                <tr>
                    <td>No Telp</td>
                    <td>:</td>
                    <td>+62 821-3839-4036 </td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 15px; margin-left: 2rem; font-size: 12pt;">
            Bertindak untuk dan atas nama <b>PT. JAYA SURVEI INDONESIA</b>, selanjutnya disebut sebagai PIHAK PERTAMA.
        </div>

        <div style="margin-top: 15px; margin-left: 1rem; font-size: 12pt !important;">
            <table border="0" style="width: 100%;" cellspacing="0">
                <tr>
                    <td rowspan="4" style="vertical-align: top;">II.</td>
                    <td style="width: 40%;">Nama</td>
                    <td>:</td>
                    <td style="width: 55%;"> <b>{{$surat_perjanjian_sewa->nama_penerima}}</b> </td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td> {{$surat_perjanjian_sewa->jabatan_penerima}} </td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Alamat</td>
                    <td style="vertical-align: top;">:</td>
                    <td>{{$surat_perjanjian_sewa->alamat_penerima}}</td>
                </tr>
                <tr>
                    <td>No Telp</td>
                    <td>:</td>
                    <td>{{$surat_perjanjian_sewa->no_telp_penerima}} </td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 15px; margin-left: 2rem; font-size: 12pt;">
            Bertindak untuk dan atas nama <b>{{strtoupper($surat_perjanjian_sewa->nama_perusahaan_penerima)}}</b>, selanjutnya disebut sebagai PIHAK KEDUA.
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <p class="text-justify">
                Kedua belah pihak sepakat untuk mengadakan Perjanjian Sewa berupa:
            </p>
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <table border="1" style="border-collapse: collapse; border: 1px solid; width: 100%;">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Peralatan</th>
                        <th>Merk</th>
                        <th>Tipe</th>
                        <th>Spesifikasi</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($item_surat_perjanjian_sewa as $item)
                        <tr>
                            <td class="text-center"> {{$i++}} </td>
                            <td class="text-center"> {{$item->peralatan}} </td>
                            <td class="text-center"> {{$item->merk}} </td>
                            <td class="text-center"> {{$item->tipe}} </td>
                            <td class="text-center"> {{$item->spesifikasi}} </td>
                            <td class="text-center"> {{$item->jumlah}} </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <p class="text-justify">
                Untuk selanjutnya disebut sebagai PERALATAN. Perjanjian Sewa antara PIHAK PERTAMA dan PIHAK KEDUA ini dilangsungkan dan diterima berdasarkan kesepakatan
                yang termuat secara tertulis dalam pasal- pasal berikut :
            </p>
        </div>
    </div>
    <div class="body">
        <div class="page-break"></div>

        <div style="margin-top: 6.5rem;">
            <p class="text-center" style="margin-bottom: 0 !important;">
                <b>PASAL 1</b> <br>
                <b>PENERIMAAN PERALATAN</b>
            </p>
            <p class="text-justify" style="margin-top: 0 !important; padding-top: 0 !important; margin-bottom: 0 !important;">
                PIHAK KEDUA akan menerima hak guna dari apa yang disewanya dari PIHAK PERTAMA dalam kondisi baik.
            </p>
        </div>
        <div>
            <p class="text-center" style="margin-bottom: 0 !important;">
                <b>PASAL 2</b> <br>
                <b>NEGOSIASI HARGA SEWA PERALATAN</b>
            </p>
            <p class="text-justify" style="margin-top: 0 !important; padding-top: 0 !important; margin-bottom: 0 !important;">
                Harga Sewa Peralatan tersebut di atas akan diperoleh dari hasil negosiasi antara kedua belah pihak yang akan disepakati bersama setelah PIHAK KEDUA dinyatakan sebagai
                Pemenang dalam Paket Pekerjaan <b> {{$surat_perjanjian_sewa->pekerjaan}} </b>
            </p>
        </div>
        <div>
            <p class="text-center" style="margin-bottom: 0 !important;">
                <b>PASAL 3</b> <br>
                <b>JANGKA WAKTU SEWA PERALATAN</b>
            </p>
            <p class="text-justify" style="margin-top: 0 !important; padding-top: 0 !important; margin-bottom: 0 !important;">
                Jangka waktu sewa antara PIHAK PERTAMA dan PIHAK KEDUA adalah selama
                berjalannya Paket Pekerjaan <b>{{$surat_perjanjian_sewa->pekerjaan}}</b>. Terhitung setelah PIHAK KEDUA dinyatakan sebagai
                pemenang dan telah keluar Surat Perintah Kerja dari Pemberi Tugas.
            </p>
        </div>
        <div>
            <p class="text-center" style="margin-bottom: 0 !important;">
                <b>PASAL 4</b> <br>
                <b>TANDA TERIMA PEMBAYARAN</b>
            </p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Setiap kali PIHAK KEDUA melakukan pembayaran biaya sewa, akan diberikan kepadanya kwitansi tanda terima dari PIHAK PERTAMA.
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Kwitansi tanda terima sebagai bukti pembayaran yang sah adalah kwitansi yang dikeluarkan oleh PIHAK PERTAMA.
                    </p>
                </li>
            </ol>
        </div>
        <div>
            <p class="text-center" style="margin-bottom: 0 !important;">
                <b>PASAL 5</b> <br>
                <b>PEMBATALAN</b>
            </p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Dengan tidak dilakukannya pembayaran biaya sewa oleh PIHAK KEDUA berturut-turut sesuai dengan pasal dalam surat perjanjian ini maka tanpa memerlukan
                        teguran terlebih dahulu dari PIHAK PERTAMA, telah cukup bukti bahwa PIHAK
                        KEDUA dalam keadaan lalai atau wanprestasi.
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Keadaan lalai atau wanprestasi tersebut mengakibatkan perjanjian sewa ini batal
                        dengan sendirinya tanpa diperlukan putusan dari pengadilan negeri yang berarti
                        kedua belah pihak telah menyetujui untuk melepaskan segala ketentuan yang telah
                        termuat dalam pasal 1266 Kitab Undang- Undang Hukum Perdata.
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Selanjutnya PIHAK KEDUA memberi kuasa penuh kepada PIHAK PERTAMA yang
                        atas kuasanya dengan hak substitusi untuk mengambil PERALATAN milik PIHAK
                        PERTAMA, baik yang berada di tempat PIHAK KEDUA atau tempat pihak lain yang
                        mendapati hak dari padanya.
                    </p>
                </li>
            </ol>
            <p class="text-justify" style="margin-top: 0 !important; padding-top: 0 !important; margin-bottom: 0 !important;">
                Perjanjian ini secara otomatis menjadi batal dan tidak berlaku lagi apabila PIHAK KEDUA tidak memenangkan pelelangan Paket Pekerjaan
                <b>{{$surat_perjanjian_sewa->pekerjaan}}</b>
            </p>
        </div>
    </div>

    <div class="page-break"></div>

    <div class="body">
        <div style="margin-top: 6.5rem;">
            <p class="text-center" style="margin-bottom: 0 !important;">
                <b>PASAL 6</b> <br>
                <b>TANGGUNG JAWAB PIHAK PERTAMA</b>
            </p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        PIHAK PERTAMA bersedia menyiapkan alat yang disewa dalam keadaan siap operasi dan akan memobilisasi ke Lokasi Pekerjaan sesuai petunjuk dari PIHAK KEDUA.
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        PIHAK PERTAMA bersedia menyiapkan operator yang berpengalaman, helper dan mekanik sesuai dengan kebutuhan.
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        PIHAK PERTAMA tanpa persetujuan tertulis dari PIHAK KEDUA tidak dibenarkan
                        memindahkan atau mengoperasikan PERALATAN tersebut di tempat lain, selain dari
                        yang tertulis dalam surat perjanjian ini kecuali dalam keadaan kabar seperti:
                        kebakaran, gempa bumi, dan lainnya.
                    </p>
                </li>
            </ol>
        </div>
        <div>
            <p class="text-center" style="margin-bottom: 0 !important;">
                <b>PASAL 6</b> <br>
                <b>TANGGUNG JAWAB PIHAK KEDUA</b>
            </p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        PIHAK KEDUA bertanggung jawab atas keamanan alat yang disewanya.
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        PIHAK KEDUA tidak dibenarkan memindahkan atau mengalihkan tanggung jawab terhadap PERALATAN kepada pihak lain dalam bentuk dan cara apapun, baik sebagian maupun seluruhnya.
                    </p>
                </li>
            </ol>
        </div>
        <div>
            <p class="text-center" style="margin-bottom: 0 !important;">
                <b>PASAL 8</b> <br>
                <b>LAIN-LAIN</b>
            </p>
            <p class="text-justify" style="margin-top: 0 !important; padding-top: 0 !important;">
                Hal-hal yang belum tercantum dalam perjanjian ini akan diselesaikan secara
                musyawarah untuk mufakat oleh kedua belah pihak. <br>
                Surat perjanjian ini dibuat rangkap 2 (dua) dengan dibubuhi materi secukupnya yang berkekuatan hukum yang sama dan mulai berlaku sejak ditandatangani oleh kedua pihak
            </p>
        </div>
        <div style="margin-top: 5rem !important;">
            <table border="0" style="width: 100%; margin-left: auto; margin-right: auto;">
                <thead>
                    <tr>
                        <th style="font-weight: 400; width: 50%;">
                            PIHAK PERTAMA,<br>
                            PT. JAYA SURVEI INDONESIA
                        </th>
                        <th style="font-weight: 400; width: 50%;">
                            PIHAK KEDUA,<br>
                            {{$surat_perjanjian_sewa->nama_perusahaan_penerima}}
                        </th>
                    </tr>
                </thead>
                <tbody class="table-ttd">
                    <tr>
                        <td class="text-center">
                            <b><u>GUNAWAN SAPUTRO</u></b> <br>
                            Direktur Utama
                        </td>
                        <td class="text-center">
                            <b><u>{{$surat_perjanjian_sewa->nama_penerima}}</u></b> <br>
                            {{$surat_perjanjian_sewa->jabatan_penerima}}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="page-break"></div>

    <div class="body">
        <div style="margin-top: 6.5rem; font-size: 14pt;" class="text-center">
            <b><u>SURAT PERNYATAAN PENGUASAAN PERALATAN</u></b>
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
                    <td style="width: 70%;"> <b>Gunawan Saputro</b> </td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td> Direktur Utama </td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Alamat</td>
                    <td style="vertical-align: top;">:</td>
                    <td>Jln. Sapta No 36 Menteng Dalam Kec. Tebet Jakarta Selatan</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <p class="text-justify">
                Dengan ini menyatakan yang sebenarnya bahwa alat berikut di bawah ini ada dalam
                penguasaan saya:
            </p>
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <table border="1" style="border-collapse: collapse; border: 1px solid; width: 100%;">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Peralatan</th>
                        <th>Merk</th>
                        <th>Tipe</th>
                        <th>Spesifikasi</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($item_surat_perjanjian_sewa as $item)
                        <tr>
                            <td class="text-center"> {{$i++}} </td>
                            <td class="text-center"> {{$item->peralatan}} </td>
                            <td class="text-center"> {{$item->merk}} </td>
                            <td class="text-center"> {{$item->tipe}} </td>
                            <td class="text-center"> {{$item->spesifikasi}} </td>
                            <td class="text-center"> {{$item->jumlah}} </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <p class="text-justify">
                Demikian surat pernyataan ini kami buat untuk digunakan sebagaimana mestinya.
            </p>
        </div>

        <div style="margin-top: 3rem !important;">
            <table border="0">
                <thead>
                    <tr>
                        <th style="font-weight: 400; text-align: left;">
                            <b>Jakarta, {{$tanggal_sekarang}}</b> <br>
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

        <div style="margin-top: 15px; font-size: 12pt; font-style: italic; font-weight: bold;">
            <p class="text-justify" style="margin-bottom: 0 !important;">
                Terlampir:
            </p>
            <ol style="padding-left: 30px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        BUKTI KEPEMILIKAN ALAT
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Hasil kalibrasi yang masih berlaku dikeluarkan oleh perusahaan PT Jaya Survei Indonesia
                    </p>
                </li>
            </ol>
        </div>
    </div>

    <div class="page-break"></div>

    <div class="body">
        <div style="margin-top: 6.5rem; font-size: 14pt;" class="text-center">
            <b><u>SURAT PERNYATAAN LAYAK PAKAI / FUNGSI</u></b>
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
                    <td style="width: 70%;"> <b>Gunawan Saputro</b> </td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td> Direktur Utama </td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Alamat</td>
                    <td style="vertical-align: top;">:</td>
                    <td>Jln. Sapta No 36 Menteng Dalam Kec. Tebet Jakarta Selatan</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <p class="text-justify">
                Dengan ini menyatakan yang sebenarnya bahwa alat berikut di bawah ini
                dalam keadaan siap pakai dan layak untuk digunakan:
            </p>
        </div>

        <div style="margin-top: 15px; font-size: 12pt;">
            <table border="1" style="border-collapse: collapse; border: 1px solid; width: 100%;">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Peralatan</th>
                        <th>Merk</th>
                        <th>Tipe</th>
                        <th>Spesifikasi</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($item_surat_perjanjian_sewa as $item)
                        <tr>
                            <td class="text-center"> {{$i++}} </td>
                            <td class="text-center"> {{$item->peralatan}} </td>
                            <td class="text-center"> {{$item->merk}} </td>
                            <td class="text-center"> {{$item->tipe}} </td>
                            <td class="text-center"> {{$item->spesifikasi}} </td>
                            <td class="text-center"> {{$item->jumlah}} </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px; font-size: 11pt;">
            <p class="text-justify">
                Demikian surat pernyataan ini kami buat untuk digunakan sebagaimana mestinya.
            </p>
        </div>

        <div style="margin-top: 3rem !important;">
            <table border="0">
                <thead>
                    <tr>
                        <th style="font-weight: 400; text-align: left;">
                            <b>Jakarta, {{$tanggal_sekarang}}</b> <br>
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
