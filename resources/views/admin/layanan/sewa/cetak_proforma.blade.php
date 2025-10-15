
<html>
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title> {{$title}} </title>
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
            }

            .page {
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
            .text-justify {  text-align: justify; }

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

        </style>
    </head>

    <body style="padding-top: 3.2cm !important;">
        <div class="page">
            {{-- <div style="padding-top: 3cm;">
            </div> --}}
            <table class="w-full">
                <tr>
                    <td style="width: 50%;" class="align-top">
                        <table>
                            <tr>
                                <th class="p-2 text-start">Kepada Yth.</th>
                            </tr>
                            @if($sewa->nama_perusahaan)
                                <tr>
                                    <th class="p-2 text-start">{{ $sewa->nama_perusahaan }}</th>
                                </tr>
                            @endif
                            <tr>
                                <td class="p-2">Up. Bapak/Ibu {{ $sewa->nama_customer }}</td>
                            </tr>
                            <tr>
                                <td class="p-2">Telp. {{ $sewa->no_hp_customer }}</td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 50%;" class="align-top">
                        <table class="w-full">
                            <thead>
                                <tr>
                                    <th class="p-2 border border-black text-start">PRF. INVOICE</th>
                                    <th class="p-2 border border-black text-end">{{ $sewa->no_proforma }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th class="p-2 border border-black text-start">Tanggal</th>
                                    <td class="p-2 border border-black text-end">{{ $sewa->tgl_dibuat }}</td>
                                </tr>
                                <tr>
                                    <th class="p-2 border border-black text-start">Jatuh Tempo</th>
                                    <td class="p-2 border border-black text-end">
                                        @if($sewa->tgl_jatuh_tempo)
                                            {{ Carbon\Carbon::parse($sewa->tgl_jatuh_tempo)->translatedFormat('d F Y') }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="p-2 border border-black text-start">Purchase Order</th>
                                    <td class="p-2 border border-black text-end"> {{$sewa->purchasing_order}} </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>

            <h4>Detail Transaksi:</h4>

            <p>
                {{$sewa->perihal}}
            </p>

            <table class="w-full border-black" style="margin-top: 10px;">
                <thead>
                    <tr class="text-white bg-table">
                        <th class="w-0 px-1 text-center border-black">No</th>
                        <th class="" style="width: 40% !important;">Detail Deskripsi</th>
                        <th class="text-center">Keterangan</th>
                        <th class="px-1">Jumlah</th>
                        <th class="">Harga</th>
                        <th class="">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($group_item_sewa as $key => $item)
                        <tr>
                            <td class="border p-0.5 border-black"> {{$key + 1}} </td>
                            <td class="border p-0.5">
                                @if ($item->produk_id != null)
                                    {{ $item->alat }} - {{ $item->brand }} - {{$item->tipe}}
                                @elseif ($item->aksesoris_id != null)
                                    {{ $item->nama_aksesoris }} - {{ $item->keterangan_aksesoris }}
                                @endif
                            </td>
                            @if($loop->first)
                                <td class="border p-0.5 text-center" rowspan="{{count($group_item_sewa)}}">
                                    {{ $sewa->tgl_mulai_sewa }}
                                    <br>
                                     -
                                    <br>
                                     {{ $sewa->tgl_selesai_sewa }}
                                </td>
                            @endif
                            <td class="border p-0.5 text-center">
                                {{ $item->jumlah }}
                            </td>
                            <td class="px-1 text-right border">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td align="left" valign="middle">Rp.</td>
                                        <td align="right" valign="middle">
                                            @if($item->harga > 0)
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
                                            @if($item->total > 0)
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
                                    <td align="right" valign="middle">{{ number_format($sewa->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @php
                        $rowspan = 3;
                        if ($sewa->pph_23 > 0 ) {
                            $rowspan = 4;
                        }
                    @endphp
                    <tr>
                        <td class="capitalize align-top" rowspan="{{$rowspan}}" colspan="4"> {{ucwords($sewa->total_pembayaran_huruf)}} Rupiah</td>
                        <td class="px-1 border border-black">PPn</td>
                        <td class="px-1 text-right border border-black">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" valign="middle">Rp.</td>
                                    <td align="right" valign="middle">
                                        @if($sewa->status_pkp == 1)
                                        {{ number_format($sewa->subtotal * 11/100, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @if($sewa->pph_23 > 0)
                        <tr>
                            <td class="px-1 border border-black">PPh</td>
                            <td class="px-1 text-right border border-black">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td align="left" valign="middle">Rp.</td>
                                        <td align="right" valign="middle">{{ number_format($sewa->pph_23, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td class="px-1 border border-black">Biaya Pengiriman</td>
                        <td class="px-1 text-right border border-black">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" valign="middle">Rp.</td>
                                    <td align="right" valign="middle">
                                        @if($sewa->biaya_pengiriman != 0)
                                            {{ number_format($sewa->biaya_pengiriman, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-1 font-bold border border-black">Total Pembayaran</td>
                        <td class="px-1 text-right border border-black">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" valign="middle">Rp.</td>
                                    <td align="right" valign="middle">{{ number_format($sewa->total_pembayaran, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </tfoot>
            </table>

            {{-- @if(count($group_item_sewa) >= 15)
                <div style="page-break-before: always;"></div>
                <div style="padding-top: 3.2cm;"></div>
            @endif --}}
            <h4 style="font-weight: normal !important;">Mekanisme pembayaran dapat ditujukkan dengan ketentuan sebagai berikut:</h4>
            <table border="0" style="margin-left: 50px;">
                <tr style="font-weight: bold !important;">
                    <td>
                        <i>Nama Bank</i>
                    </td>
                    <td>
                        <i>:</i>
                    </td>
                    <td>
                        <i>
                            Mandiri KCP JAKARTA BIDAKARA
                        </i>
                    </td>
                </tr>
                <tr style="font-weight: bold !important;">
                    <td>
                        <i>Nama Rekening</i>
                    </td>
                    <td>
                        <i>:</i>
                    </td>
                    <td>
                        <i>
                            @if($sewa->status_pkp == 1)
                                PT. JAYA SURVEI INDONESIA
                            @else
                                KRESEN SIANA BUULOLO
                            @endif
                        </i>
                    </td>
                </tr>
                <tr style="font-weight: bold !important;">
                    <td>
                        <i>Nomor Rekening</i>
                    </td>
                    <td>
                        <i>:</i>
                    </td>
                    <td>
                        <i>
                            @if($sewa->status_pkp == 1)
                                0700-0105-2206-3
                            @else
                                7000-1184-5166
                            @endif
                        </i>
                    </td>
                </tr>
            </table>

            {{-- @if(count($group_item_sewa) >= 10 && count($group_item_sewa) < 15)
                <div style="page-break-before: always;"></div>
                <div style="padding-top: 3.2cm;"></div>
            @endif --}}
            <h4 style="margin-bottom: 0 !important;">Catatan:</h4>
            <table border="0">
                <ol class="list-decimal">
                    <li>Alat yang dikirim telah dikalibrasi dan melewati proses QC oleh Tim Jaya Survey Indonesia.</li>
                    <li>Setiap kerusakan, kelalaian yang disebabkan oleh USER maka sepenuhnya menjadi tanggung jawab pihak tersebut.</li>
                    <li>Biaya Administrasi Bank merupakan tanggung jawab CLIENT.</li>
                    <li>Jika Anda memiliki kendala, pertanyaan atau memerlukan bantuan lebih lanjut, silahkan email kepada kami di <b>sewakalibrasijayasurvey@gmail.com</b></li>
                    @if($catatan_sewa != null)
                        @foreach ($catatan_sewa as $catatan)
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
                            <img src="{{public_path('assets/ttd/ttd_pak_gunawan.png')}}" style="width: 40%;" alt="">
                        </div>
                        <div class="italic font-bold underline">Gunawan Saputro</div>
                        Direktur Utama
                    </td>
                </tr>
            </table>

            <div class="!z-0 !absolute top-0 left-0 w-full h-full" id="bg">
            </div>
        </div>
    </body>
</html>
