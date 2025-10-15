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
                            <th class="p-2 text-start">Kepada Yth.</th>
                        </tr>
                        @if($penawaran->nama_perusahaan)
                            <tr>
                                <th class="p-2 text-start">{{ $penawaran->nama_perusahaan }}</th>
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
                                <th class="p-2 border border-black text-start">QUOTATION</th>
                                <th class="p-2 border border-black text-end">{{ $penawaran->no_penawaran }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th class="p-2 border border-black text-start">Tanggal</th>
                                <td class="p-2 border border-black text-end">{{ $penawaran->tgl_penawaran }}</td>
                            </tr>
                            <tr>
                                <th class="p-2 border border-black text-start">Durasi Penawaran</th>
                                <td class="p-2 border border-black text-end">14 Hari</td>
                            </tr>
                            <tr>
                                <th class="p-2 border border-black text-start">Jenis Penawaran</th>
                                <td class="p-2 border border-black text-end">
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
                <tr class="text-white bg-table">
                    <th class="w-0 px-1 border-black">No</th>
                    <th class="">Detail Unit</th>
                    <th class="">Keterangan</th>
                    <th class="px-1">Jumlah</th>
                    <th class="">Harga</th>
                    <th class="">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($group_item_penawaran as $key => $item)
                    <tr>
                        <td class="border p-0.5 border-black"> {{$key + 1}} </td>
                        <td class="border p-0.5 text-center">
                            @if ($item->produk_id != null)
                                {{ $item->alat }}
                            @elseif ($item->aksesoris_id != null)
                                {{ $item->nama_aksesoris }}
                            @endif
                        </td>
                        <td class="border p-0.5 text-center">
                            @if ($item->produk_id != null)
                                {{$item->brand}} - {{ $item->tipe }}
                            @elseif ($item->aksesoris_id != null)
                            {{$item->keterangan != null ? $item->keterangan : '-'}}
                            @endif
                        </td>
                        <td class="border p-0.5 text-center">
                            @if ($item->produk_id != null)
                                1
                            @elseif ($item->aksesoris_id != null)
                                {{ $item->qty_aksesoris }}
                            @endif
                        </td>
                        <td class="px-1 text-right border">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" valign="middle">Rp.</td>
                                    <td align="right" valign="middle">
                                        @if($item->harga != 0)
                                            {{ number_format($item->harga, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td class="px-1 text-right border">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" valign="middle">Rp.</td>
                                    <td align="right" valign="middle">
                                        @if($item->total != 0)
                                            {{ number_format($item->total, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td class="border-black" colspan="4">Terbilang : </td>
                    <td class="px-1 border border-black">Total</td>
                    <td class="px-1 text-right border border-black">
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
                    <td class="capitalize align-top" rowspan="3" colspan="4"> {{ucwords($penawaran->total_pembayaran_huruf)}} </td>
                    <td class="px-1 border border-black">VAT / PPN</td>
                    <td class="px-1 text-right border border-black">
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
                    <td class="px-1 border border-black">Biaya Pengiriman</td>
                    <td class="px-1 text-right border border-black">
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
                    <td class="px-1 font-bold border border-black">GRAND TOTAL</td>
                    <td class="px-1 text-right border border-black">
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
                @if($penawaran->tipe_penawaran == 1)
                    <li>Client bertanggung jawab penuh untuk peralatan sewa dari resiko kerusakan dan kehilangan.</li>
                    <li><b>Wajib</b> melampirkan Purchase Order untuk Perusahaan.</li>
                    <li><b>Wajib</b> melampirkan Identitas (KTP/SIM/KK/Akta) untuk Individu / Perseorangan.</li>

                @elseif($penawaran->tipe_penawaran == 2)
                    <li><b>Wajib</b> melampirkan Purchase Order untuk Perusahaan.</li>
                    <li>Garansi alat dapat di claim apabila kerusakan disebabkan oleh pabrikasi dan bukan disebabkan oleh <b>HUMAN EROR</b>.</li>
                @endif

                <li>Mekanisme pembayaran dari kedua belah pihak dapat disepakati bersama.</li>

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
                    @if($penawaran->tipe_penawaran == 1)
                        <div style="">
                            <img src="{{public_path('assets/ttd/ttd_ana.png')}}" style="width: 40%;" alt="">
                        </div>
                        <div class="italic font-bold underline">Kresen Siana B.</div>
                        Rental Manager
                    @elseif($penawaran->tipe_penawaran == 2)
                        <div style="">
                            <img src="{{public_path('assets/ttd/ttd_harry.png')}}" style="width: 40%;" alt="">
                        </div>
                        <div class="italic font-bold underline">Harry Hidayat</div>
                        Manajer Penjualan
                    @endif
                </td>
            </tr>
        </table>

        <div class="!z-0 !absolute top-0 left-0 w-full h-full" id="bg">
        </div>

        @foreach ($group_foto_penawaran as $item)
            @if($item->produk_id != null)
                @if($item->status_tampil_foto == 1)
                    @if($loop->first)
                        {{-- <div class="page-break"></div> --}}
                        <div class="margin-top-page" style="padding-top: 3cm;"></div>
                        <div style="margin-left: 3px; margin-top: 15px;">
                            <i>Lampiran</i>
                            {{-- Untuk Foto --}}
                            <div class="image-container">
                                <div>
                                    <h3>{{ $item->alat }} - {{ $item->brand }} - {{$item->tipe}}</h3>
                                </div>
                                <div style="margin-top: 3.5rem;">
                                    @if(count($item->foto_produk) > 0)
                                        @foreach ($item->foto_produk as $foto)
                                            <img src="{{public_path('storage/foto_produk/' . $foto->nama_file)}}" class="image-lampiran" alt="">
                                        @endforeach
                                    @else
                                        <h4>Tidak ada foto!</h4>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="image-container">
                            <div>
                                <h3>{{ $item->alat }} - {{ $item->brand }} - {{$item->tipe}}</h3>
                            </div>
                            <div style="margin-top: 3.5rem;">
                                @if(count($item->foto_produk) > 0)
                                    @foreach ($item->foto_produk as $foto)
                                        <img src="{{public_path('storage/foto_produk/' . $foto->nama_file)}}" class="image-lampiran" alt="">
                                    @endforeach
                                @else
                                    <h4>Tidak ada foto!</h4>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($loop->last != 1)
                        <div class="page-break"></div>
                        <div class="margin-top-page"></div>
                    @endif
                @endif

            @elseif ($item->aksesoris_id != null)
                @if($item->status_tampil_foto == 1)
                    @if($loop->first)
                        <div class="page-break"></div>
                        <div class="margin-top-page"></div>

                        <div style="margin-left: 3px; margin-top: 15px;">
                            <i>Lampiran</i>
                            {{-- Untuk Foto --}}
                            <div class="image-container">
                                <div>
                                    <h3>{{ $item->nama_aksesoris }}</h3>
                                </div>
                                <div style="margin-top: 3.5rem;">
                                    @if(count($item->foto_aksesoris) > 0)
                                        @foreach ($item->foto_aksesoris as $foto)
                                            <img src="{{public_path('storage/foto_aksesoris/' . $foto->nama_file)}}" class="image-lampiran" alt="">
                                        @endforeach
                                    @else
                                        <h4>Tidak ada foto!</h4>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="image-container">
                            <div>
                                <h3>{{ $item->nama_aksesoris }}</h3>
                            </div>
                            <div style="margin-top: 3.5rem;">
                                @if(count($item->foto_aksesoris) > 0)
                                    @foreach ($item->foto_aksesoris as $foto)
                                        <img src="{{public_path('storage/foto_aksesoris/' . $foto->nama_file)}}" class="image-lampiran" alt="">
                                    @endforeach
                                @else
                                    <h4>Tidak ada foto!</h4>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($loop->last != 1)
                        <div class="page-break"></div>
                        <div class="margin-top-page"></div>
                    @endif
                @endif
            @endif
        @endforeach
    </body>
    </html>
