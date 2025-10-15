<html>
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <style>
            /* Include only the Tailwind classes you need */
            @page {
                size: A4;
                margin: 0;
            }

            body {
                background: url('{{ public_path('assets/letterhead/new-letterhead.png') }}');
                background-size: cover;
                background-repeat: no-repeat;
                /* background-color: black; */
                margin: 0 auto;
                position: relative;
                box-sizing: border-box;
                font-family: sans-serif;
                font-size: 12px !important;
                padding-top: 1cm;
                padding-right: 2.54cm;
                padding-bottom: 2.5cm;
                padding-left: 2.54cm;
            }

            * {
                position: relative;
                z-index: 10;
            }

            .w-full { width: 100%; }
            .w-0 { width: 0; }
            .w-32 { width: 8rem; }
            .w-36 { width: 9rem; }
            .w-40 { width: 10rem; }

            .pt-24 { padding-top: 6rem; }
            .px-1 { padding-left: 0.25rem; padding-right: 0.25rem; }
            .p-2 { padding: 0.25rem; }
            .p-0\.5 { padding: 0.125rem; }
            .ps-4 { padding-left: 1rem; }
            .ps-5 { padding-left: 1.25rem; }
            .mt-4 { margin-top: 1rem; }

            .text-start { text-align: left; }
            .text-end { text-align: right; }
            .text-white { color: white; }
            .font-semibold { font-weight: 600; }
            .font-bold { font-weight: 700; }
            .italic { font-style: italic; }
            .capitalize { text-transform: capitalize; }
            .underline { text-decoration: underline; }

            .bg-table {
                background-color: black;
            }

            .border { border-width: 1px; border-style: solid; border-color: black; }
            .border-s-3 { border-left-width: 3px; }
            .border-e-3 { border-right-width: 3px; }
            .border-t-3 { border-top-width: 3px; }
            .border-b-3 { border-bottom-width: 3px; }
            .border-3 { border-width: 3px; }
            .border-b { border-bottom-width: 1px; }
            .border-e-2 { border-right-width: 2px; }
            .border-black { border-color: black; }
            .border-dashed { border-style: dashed; }

            .align-top { vertical-align: top; }

            .h-36 { height: 9rem; }

            .list-decimal { list-style-type: decimal; }

            table {
                border-collapse: collapse;
            }

            .text-right { text-align: right; }
            .text-center { text-align: center; }

            .!z-0 { z-index: 0 !important; }
            .!absolute { position: absolute !important; }

            .no-wrap {
                white-space: nowrap;
            }

            .page-break {
                page-break-after: always;
            }
            .margin-top-page {
                margin-top: 3cm;
            }
            .image-container {
                text-align: center;
            }

            .image-lampiran {
                display: inline-block;
                margin-left: 3px;
                margin-right: 3px;
                margin-bottom: 15px;
                width: 25%;
            }

        </style>
    </head>

    <body>
        <div style="padding-top: 3cm;">
        </div>
        <table class="w-full">
            <tr>
                <td style="width: 50%;" class="align-top">
                    <table>
                        <tr>
                            <th class="text-start p-2">Kepada Yth.</th>
                        </tr>
                        @if($penawaran->nama_perusahaan)
                            <tr>
                                <th class="text-start p-2">{{ $penawaran->nama_perusahaan }}</th>
                            </tr>
                        @endif
                        <tr>
                            <td class="p-2">Up. Bapak/Ibu {{ $penawaran->nama_customer }}</td>
                        </tr>
                        <tr>
                            <td class="p-2">Telp. {{ $penawaran->no_hp_customer }}</td>
                        </tr>
                    </table>
                </td>
                <td style="width: 50%;" class="align-top">
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th class="p-2 text-start border border-black">QUOTATION</th>
                                <th class="p-2 text-end border border-black">{{ $penawaran->no_penawaran }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th class="p-2 text-start border border-black">Tanggal</th>
                                <td class="p-2 text-end border border-black">{{ $penawaran->tgl_penawaran }}</td>
                            </tr>
                            <tr>
                                <th class="p-2 text-start border border-black">Durasi Penawaran</th>
                                <td class="p-2 text-end border border-black">14 Hari</td>
                            </tr>
                            <tr>
                                <th class="p-2 text-start border border-black">Jenis Penawaran</th>
                                <td class="p-2 text-end border border-black">
                                    @if($penawaran->status_pkp == 1)
                                        Perusahaan
                                    @else
                                        Toko
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>

        <h4>Detail Transaksi:</h4>

        <p>
            {{$penawaran->perihal}}
        </p>

        <table class="w-full border-black" style="margin-top: 10px;">
            <thead>
                <tr class="bg-table text-white">
                    <th class="border-black w-0 px-1">No</th>
                    <th class="" style="width: 25% !important;">Detail Deskripsi</th>
                    <th class="">Jumlah</th>
                    <th class="">Satuan</th>
                    <th class="">Waktu</th>
                    <th class="">Satuan</th>
                    <th class="">Harga</th>
                    <th class="">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategori_desc_jasa as $key => $k)
                    <tr>
                        <td class="text-center border p-0.5"> {{ $key+1 }} </td>
                        <td class="border p-0.5"> {{$k->kategori}} </td>
                        <td class="border p-0.5"></td>
                        <td class="border p-0.5"></td>
                        <td class="border p-0.5"></td>
                        <td class="border p-0.5"></td>
                        <td class="border p-0.5"></td>
                        <td class="border p-0.5"></td>
                    </tr>

                    @foreach ($k->group_desc_jasa_penawaran as $item)
                        <tr>
                            <td class="border p-0.5"></td>
                            <td class="border p-0.5"> {{$item->deskripsi}} </td>
                            <td class="text-center border p-0.5"> {{$item->jumlah}} </td>
                            <td class="text-center border p-0.5"> {{$item->jumlah_satuan}} </td>
                            <td class="text-center border p-0.5"> {{$item->waktu}} </td>
                            <td class="text-center border p-0.5"> {{$item->waktu_satuan}} </td>
                            <td class="border px-1 text-right">
                               <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td align="left" valign="middle">Rp.</td>
                                        <td align="right" valign="middle">
                                            @if($item->harga_satuan != 0)
                                                {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td class="border px-1 text-right">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td align="left" valign="middle">Rp.</td>
                                        <td align="right" valign="middle">
                                            @if($item->total_harga != 0)
                                                {{ number_format($item->total_harga, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach

                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td class="border-black" colspan="6">Terbilang : </td>
                    <td class="border border-black px-1">Total</td>
                    <td class="border border-black px-1 text-right">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td align="left" valign="middle">Rp.</td>
                                <td align="right" valign="middle">
                                    {{ number_format($penawaran->total_pembayaran, 0, ',', '.') }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="capitalize align-top" rowspan="3" colspan="6"> {{ucwords($penawaran->total_pembayaran_huruf)}} Rupiah</td>
                    <td class="border border-black px-1">PPn</td>
                    <td class="border border-black px-1 text-right">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td align="left" valign="middle">Rp.</td>
                                <td align="right" valign="middle">
                                    @if($penawaran->status_pkp == 1)
                                        {{ number_format($penawaran->total_pembayaran * 11/100, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="border border-black px-1">Biaya Pengiriman</td>
                    <td class="border border-black px-1 text-right">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td align="left" valign="middle">Rp.</td>
                                <td align="right" valign="middle">
                                    @if($penawaran->biaya_pengiriman != 0)
                                        {{ number_format($penawaran->biaya_pengiriman, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="border border-black font-bold px-1">Total Pembayaran</td>
                    <td class="border border-black px-1 text-right">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td align="left" valign="middle">Rp.</td>
                                <td align="right" valign="middle">
                                    {{ number_format($penawaran->grand_total, 0, ',', '.') }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tfoot>
        </table>


        <h4 style="margin-bottom: 0 !important;">Catatan:</h4>
        <table border="0">
            <ol class="list-decimal">
                <li>Mekanisme pembayaran dari kedua belah pihak dapat disepakati bersama.</li>
                <li>Harga penawaran dapat disesuaikan apabila terdapat perubahan luasan area atau kondisi medan di lapangan.</li>
                <li>Semua kegiatan pelaksanaan akan mengacu pada kesepakatan kontrak kerja antara kedua belah pihak.</li>
                <li>Data hasil pemetaan akan diserahkan dalam bentuk digital (softcopy) dan cetak (hardcopy) sesuai permintaan.</li>
                <li>Waktu pelaksanaan dapat berubah tergantung pada kondisi cuaca dan aksesibilitas lokasi.</li>
                @if($group_catatan_penawaran != null)
                    @foreach ($group_catatan_penawaran as $catatan)
                        <li> {{$catatan->catatan}} </li>
                    @endforeach
                @endif
            </ol>
        </table>
        <table border="0" style="margin-top: 50px;">
            <tr>
                <td class="align-bottom ps-4">
                    Hormat Kami,
                    <div style="">
                        <img src="{{public_path('assets/ttd/ttd_amel.png')}}" style="width: 40%;" alt="">
                    </div>
                    <div class="underline font-bold italic">Siti Amaliatul A.</div>
                    Technical Manager
                </td>
            </tr>
        </table>

        <div class="!z-0 !absolute top-0 left-0 w-full h-full" id="bg">
        </div>
    </body>
    </html>
