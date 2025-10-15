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
            background: url({{ 'public_path("assets/letterhead/perjanjian.png")' }});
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
            font-size: 15px;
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
            <b><u>KLAUSUL PERJANJIAN SEWA ALAT</u></b> <br>
            Nomor: {{$sewa->nomor_perjanjian}}
        </div>

        <div style="margin-top: 15px;">
            Yang bertanda tangan dibawah ini: <br> <br>
            Disebutkan sebagai Pihak Penyewa
        </div>

        <div style="margin-top: 15px;">
            <table border="0" style="width: 100%;" cellspacing="0">
                <tr>
                    <td rowspan="4" style="vertical-align: top;">I.</td>
                    <td style="width: 40%;">Nama</td>
                    <td>:</td>
                    <td style="width: 50%;"> {{$sewa->nama_customer}} </td>
                </tr>
                <tr>
                    <td>Institusi</td>
                    <td>:</td>
                    <td> {{$sewa->nama_perusahaan}} </td>
                </tr>
                <tr>
                    <td>No. Telp</td>
                    <td>:</td>
                    <td> {{$sewa->no_hp_customer}} </td>
                </tr>
                <tr>
                    <td>Alamat Project</td>
                    <td>:</td>
                    <td> {{$sewa->lokasi_sewa}} </td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 15px;">
            Selanjutnya disebutkan sebagai Pihak Penyedia
        </div>

        <div style="margin-top: 15px;">
            <table border="0" style="width: 100%;">
                <tr>
                    <td rowspan="4" style="vertical-align: top;">II.</td>
                    <td style="width: 40%;">Nama</td>
                    <td>:</td>
                    <td style="width: 50%;">Gunawan Saputro</td>
                </tr>
                <tr>
                    <td>Institusi</td>
                    <td>:</td>
                    <td>PT. Jaya Survei Indonesia</td>
                </tr>
                <tr>
                    <td>No. Telp</td>
                    <td>:</td>
                    <td>081-1970-3636</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td>Jl. Sapta no 36, Tebet, Jakarta Selatan</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 15px;">
            <p class="text-justify">
                Pada hari ini {{$tanggal_full_huruf}} <b>KEDUA BELAH PIHAK</b> telah bersepakat untuk mengikat diri dalam perjanjian sewa atas
                alat-alat survey seperti berikut:
            </p>
        </div>
        <div style="margin-top: 15px;">
            <p class="text-center" style="margin-bottom: 0 !important;"><b>PASAL 1</b></p>
            <p class="text-justify" style="margin-top: 0 !important; padding-top: 0 !important; margin-bottom: 0 !important;">
                <b>KEDUA BELAH PIHAK</b> akan menjalin kerja sama yang efektif dalam perihal persewaan alat survey.
            </p>
        </div>
        <div style="margin-top: 5px;">
            <p class="text-center" style="margin-bottom: 0 !important;"><b>PASAL 2</b></p>
            <p class="text-justify" style="margin-top: 0 !important; margin-bottom: 0 !important; padding-top: 0 !important;">
                <b>PIHAK PENYEDIA</b> bertanggung jawab untuk:
            </p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">Menyediakan alat survey yang layak dan siap untuk digunakan yang dibuktikan dengan Delivery Note dan Sertifikat Kalibrasi yang masih berlaku.</p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">Menyediakan alat survey yang lengkap sesuai dengan kebutuhan teknis yang
                        dibutuhkan oleh PENYEWA.</p>
                </li>
            </ol>
            <p class="text-justify" style="margin-top: 0 !important; margin-bottom: 0 !important; padding-top: 0 !important;">
                <b>PIHAK PENYEWA</b> bertanggung jawab penuh untuk:
            </p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">Merawat dan menjaga keutuhan dan kebaikan kondisi barang yang diterima dari
                        <b>PIHAK PENYEDIA</b> sampai barang tesebut dikembalikan ke <b>PIHAK PENYEDIA</b>.</p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">Jika ada kerusakan dan kehilangan barang diwajibkan untuk mengeluarkan biaya
                        akibat kerusakan yang timbul karena pemakaian barang, seperti: membayar
                        biaya perbaikan atau service, membayar biaya penggantian suku cadang yang
                        rusak, dan lain sebagainya.</p>
                </li>
            </ol>
        </div>
        <div style="margin-top: 0 !important;">
            <p class="text-center" style="margin-bottom: 0 !important;"><b>PASAL 3</b></p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">Perjanjian sewa menyewa ini dapat diperpanjang jangka waktunya, bila mana hendak
                        di perpanjang maka hal ini akan diberitahukan dari <b>PIHAK PENYEWA</b> ke <b>PIHAK PENYEDIA</b>
                        sekurang-kurangnya 1 (satu) hari sebelum berakhir jangka waktu sewa perjanjian yang berlaku.</p>
                </li>
            </ol>
        </div>
    </div>
    <div class="page-break"></div>
    <br>
    <br>
    <br>
    <br>
    <div class="body">
        <div style="margin-top: 5px;">
            <ol style="padding-left: 20px !important; margin-top: 0 !important;" start="2">
                {{-- <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">Perjanjian sewa menyewa ini dapat diperpanjang jangka waktunya, bila mana hendak
                        di perpanjang maka hal ini akan diberitahukan dari <b>PIHAK PENYEWA</b> ke <b>PIHAK PENYEDIA</b>
                        sekurang-kurangnya 1 (satu) hari sebelum berakhir jangka waktu sewa perjanjian yang berlaku.</p>
                </li> --}}
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;"><b>PIHAK PENYEDIA</b> menerbikan invoice baru sesuai jangka waktu yang diminta oleh
                        <b>PIHAK PENYEWA</b> bila mana ingin memperpanjang jangka waktu penyewaan barang.</p>
                </li>
            </ol>
        </div>
        <div style="margin-top: 5px;">
            <p class="text-center" style="margin-bottom: 0 !important;"><b>PASAL 4</b></p>
            <p class="text-justify" style="margin-top: 0 !important; padding-top: 0 !important; margin-bottom: 0 !important;">
                Jika terjadi pembatalan perjanjian ini sebelum jangka waktu sewa berakhir atas kehendak
                penyewa sendiri, maka penyewa tidak bisa menuntut pengembalian uang sewa atau ganti
                kerugian apapun dari <b>PIHAK PENYEDIA</b>
            </p>
        </div>
        <div style="margin-top: 5px;">
            <p class="text-center" style="margin-bottom: 0 !important;"><b>PASAL 5</b></p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Apabila terjadi keterlambatan pembayaran angsuran dari <b>PIHAK PENYEWA</b> maka
                        <b>PIHAK PENYEWA</b> harus memberikan jaminan.
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Jaminan ditentukan dari jumlah harga barang yang disewa oleh <b>PIHAK PENYEWA</b>
                        dari <b>PIHAK PENYEDIA</b>
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Dari <b>PIHAK PENYEDIA</b> akan menerbitkan surat peringatan (SP 3) sebagai pengarahan
                        untuk menyelesaikan tanggung jawab <b>PIHAK PENYEWA</b>. Jika tidak ada respon maka
                        sesuai pasal 5 ayat 2.
                    </p>
                </li>
            </ol>
        </div>
        <div style="margin-top: 5px;">
            <p class="text-center" style="margin-bottom: 0 !important;"><b>PASAL 6</b></p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        <b>KEDUA BELAH PIHAK</b> sepakat bahwa dalam hal terjadi sengketa diantara <b>KEDUA BELAH PIHAK</b>
                        dalam pelaksanaan Perjanjian ini, maka sengketa tersebut akan
                        diselesaikan melalui musyawarah untuk mufakat.
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Dalam hal penyelesaian sengketa melalui musyawarah untuk mufakat tidak dapat
                        terlaksana, maka barang dari <b>PIHAK PENYEWA</b> akan ditarik dan <b>KEDUA BELAH PIHAK</b>
                        sepakat untuk menyelesaikan sengketa melalui Pengadilan Negeri Jakarta
                        Selatan
                    </p>
                </li>
            </ol>
        </div>
        <div style="margin-top: 5px;">
            <p class="text-center" style="margin-bottom: 0 !important;"><b>PASAL 7</b></p>
            <ol style="padding-left: 20px !important; margin-top: 0 !important;">
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Surat perjanjian ini dibuat bersama kedua belah pihak dengan sebenarnya, dalam
                        keadaan sehat tanpa adanya paksaan atau tekanan dari pihak manapun juga.
                    </p>
                </li>
                <li>
                    <p class="text-justify" style="padding-left: 15px !important; margin-top: 0 !important; margin-bottom: 0 !important;">
                        Surat perjanjian ini dibuat rangkap 2 (dua) dengan dibubuhi materei secukupnya yang
                        berkekuatan hukum yang sama yang masing-masing dipegang <b>PIHAK PENYEDIA</b> dan
                        <b>PIHAK PENYEWA</b> dan mulai berlaku sejak ditandatangani kedua belah pihak.
                    </p>
                </li>
            </ol>
        </div>
        <div style="margin-top: 30px;">
            <table border="0" style="width: 100%; margin-left: auto; margin-right: auto;">
                <thead>
                    <tr>
                        <th>PIHAK PENYEWA</th>
                        <th>PIHAK PENYEDIA</th>
                    </tr>
                </thead>
                <tbody class="table-ttd">
                    <tr>
                        <td class="text-center">{{$sewa->nama_customer}}</td>
                        <td class="text-center">
                            <b><u>Gunawan Saputro</u></b> <br>
                            <i>Direktur Utama</i>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
