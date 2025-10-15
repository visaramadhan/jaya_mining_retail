<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesorisModel;
use App\Models\GroupCatatanSewaModel;
use App\Models\GroupItemSewaModel;
use App\Models\GroupTerminSewaModel;
use App\Models\NomorInvoicesModel;
use App\Models\NomorProformaModel;
use App\Models\ProdukModel;
use App\Models\SewaModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use Yajra\DataTables\DataTables;

class PengembalianSewaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($status_pkp)
    {
        //
        $title = 'Pengembalian Sewa';
        return view('admin.layanan.sewa.pengembalian.index', compact('title', 'status_pkp'));
    }

    public function data_pengembalian(Request $request)
    {
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('users', 'sewa.sales', '=', 'users.id')
            ->select('sewa.*', 'customer.nama_customer', 'customer.nama_perusahaan', 'users.name as nama_sales')
            ->where(function ($query){
                if (request()->customer_id != null)
                {
                    for ($i = 0; $i < count(request()->customer_id); $i++)
                    {
                        $query->orWhere('customer.id', '=', request()->customer_id[$i]);
                    }
                }
                if (request()->nama_perusahaan != null)
                {
                    for ($i = 0; $i < count(request()->nama_perusahaan); $i++)
                    {
                        $query->orWhere('customer.nama_perusahaan', '=', request()->nama_perusahaan[$i]);
                    }
                }
                if (request()->tgl_mulai_sewa != null && request()->tgl_selesai_sewa != null)
                {
                    $query->whereRaw('DATE_FORMAT(tgl_mulai_sewa, "%Y-%m") = ?', [request()->tgl_mulai_sewa])
                        ->whereRaw('DATE_FORMAT(tgl_selesai_sewa, "%Y-%m") = ?', [request()->tgl_selesai_sewa]);
                }
                if (request()->tgl_mulai_sewa != null && request()->tgl_selesai_sewa == null)
                {
                    $query->whereRaw('DATE_FORMAT(tgl_mulai_sewa, "%Y-%m") = ?', [request()->tgl_mulai_sewa]);
                }
                if (request()->tgl_mulai_sewa == null && request()->tgl_selesai_sewa != null)
                {
                    $query->whereRaw('DATE_FORMAT(tgl_selesai_sewa, "%Y-%m") = ?', [request()->tgl_selesai_sewa]);
                }
                if (request()->status_pkp != null)
                {
                    $query->where('sewa.status_pkp', '=', request()->status_pkp);
                }
            })
            ->where('sewa.status_transaksi', 1)
            ->orderBy('sewa.id', 'desc')
            ->get();

        foreach ($sewa as $s)
        {
            Date::setLocale('id');

            $s->tgl_mulai_sewa = Date::parse($s->tgl_mulai_sewa)->format('d F Y');
            $s->tgl_selesai_sewa = Date::parse($s->tgl_selesai_sewa)->format('d F Y');

            if ($s->status_pkp == 1)
            {
                $s->ppn = $s->subtotal * 11 / 100;
            }
            else
            {
                $s->ppn = 0;
            }

            $s->total_pembayaran = $s->subtotal + $s->biaya_pengiriman + $s->ppn - $s->diskon - $s->pph_23;

            $s->total_pembayaran = 'Rp. ' . number_format($s->total_pembayaran, 0, ',', '.');
        }

        return DataTables::of($sewa)
        ->addIndexColumn()
        ->addColumn('no_transaksi', function ($sewa) {
            $html = '<button type="button" class="btn btn-link btn-detail" data-id="' . $sewa->id . '">' . $sewa->no_transaksi . '</button>';
            return $html;
        })
        ->rawColumns(['dropdown_status', 'no_transaksi'])
        ->make(true);
    }

    public function data_riwayat(Request $request)
    {
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('users', 'sewa.sales', '=', 'users.id')
            ->select('sewa.*', 'customer.nama_customer', 'customer.nama_perusahaan', 'users.name as nama_sales')
            ->where(function ($query){
                if (request()->customer_id != null)
                {
                    for ($i = 0; $i < count(request()->customer_id); $i++)
                    {
                        $query->orWhere('customer.id', '=', request()->customer_id[$i]);
                    }
                }
                if (request()->nama_perusahaan != null)
                {
                    for ($i = 0; $i < count(request()->nama_perusahaan); $i++)
                    {
                        $query->orWhere('customer.nama_perusahaan', '=', request()->nama_perusahaan[$i]);
                    }
                }
                if (request()->tgl_mulai_sewa != null && request()->tgl_selesai_sewa != null)
                {
                    $query->whereRaw('DATE_FORMAT(tgl_mulai_sewa, "%Y-%m") = ?', [request()->tgl_mulai_sewa])
                        ->whereRaw('DATE_FORMAT(tgl_selesai_sewa, "%Y-%m") = ?', [request()->tgl_selesai_sewa]);
                }
                if (request()->tgl_mulai_sewa != null && request()->tgl_selesai_sewa == null)
                {
                    $query->whereRaw('DATE_FORMAT(tgl_mulai_sewa, "%Y-%m") = ?', [request()->tgl_mulai_sewa]);
                }
                if (request()->tgl_mulai_sewa == null && request()->tgl_selesai_sewa != null)
                {
                    $query->whereRaw('DATE_FORMAT(tgl_selesai_sewa, "%Y-%m") = ?', [request()->tgl_selesai_sewa]);
                }
                if (request()->status_pkp != null)
                {
                    $query->where('sewa.status_pkp', '=', request()->status_pkp);
                }
            })
            ->where('sewa.status_transaksi', 2)
            ->orderBy('sewa.id', 'desc')
            ->get();

        foreach ($sewa as $s)
        {
            Date::setLocale('id');

            $s->tgl_mulai_sewa = Date::parse($s->tgl_mulai_sewa)->format('d F Y');
            $s->tgl_selesai_sewa = Date::parse($s->tgl_selesai_sewa)->format('d F Y');

            if ($s->status_pkp == 1)
            {
                $s->ppn = $s->subtotal * 11 / 100;
            }
            else
            {
                $s->ppn = 0;
            }

            $s->total_pembayaran = $s->subtotal + $s->biaya_pengiriman + $s->ppn - $s->diskon - $s->pph_23;

            $s->total_pembayaran = 'Rp. ' . number_format($s->total_pembayaran, 0, ',', '.');
        }

        return DataTables::of($sewa)
        ->addIndexColumn()
        ->addColumn('no_transaksi', function ($sewa) {
            $html = '<button type="button" class="btn btn-link btn-detail" data-id="' . $sewa->id . '">' . $sewa->no_transaksi . '</button>';
            return $html;
        })
        ->rawColumns(['no_transaksi'])
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $status_pkp, $id)
    {
        //
        $title = 'Perpanjang Transaksi Sewa';
        $sewa = SewaModel::findOrFail($id);
        $customer = $sewa->customer;
        $group_catatan_sewa = $sewa->group_catatan_sewa;
        $invoice = $sewa->invoice;
        $group_item_sewa = $sewa->group_item_sewa;
        // BARANG sku TIPE, SERIAL NUMBER, ALAT PRODUK, BRAND
        $sales = $sewa->sales_data;
        return view(
            'admin.layanan.sewa.pengembalian.edit',
            compact(
                'title',
                'sewa',
                'group_item_sewa',
                'group_catatan_sewa',
                'status_pkp',
                'customer',
                'sales',
                'invoice'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        if ($request->nama_produk_aksesoris == null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk atau Aksesoris tidak boleh kosong'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'tipe_identitas' => 'nullable',
            'no_identitas' => 'nullable',
            'nama_customer' => 'nullable',
            'alamat_customer' => 'nullable',
            'email_customer' => 'nullable|email',
            'no_hp_customer' => 'nullable|numeric',
            'nama_perusahaan' => 'nullable',
            'nomor_perjanjian' => 'required',
            'perihal' => 'string|required',
            'nama_barang.*' => 'string|nullable',
            'nama_aksesoris.*' => 'string|nullable',
            'tgl_mulai_sewa' => 'required|date',
            'tgl_selesai_sewa' => 'required|date',
            'lokasi_sewa' => 'required|string',
            'biaya_pengiriman' => 'required',
        ]);

        if  ($validator->fails()) {
            $html = '';
            foreach ($validator->errors()->all() as $key => $failure)
            {
                if ($key == array_key_last($validator->errors()->all()))
                {
                    $html .= $failure;
                }
                else
                {
                    $html .= $failure . ', ';
                }
            }
            return response()->json([
                'status' => 'error',
                'message' => $html
            ]);
        }

        DB::beginTransaction();

        try {
            $old_sewa = SewaModel::findOrFail($id);
            $old_sewa->status_transaksi = 2;
            $old_sewa->save();
            // Untuk Tanggal Jatuh Tempo dan Tanggal Cetak Invoice, Cek Termin Terlebih dahulu
            if ($request->status_termin == 0)
            {
                if ($request->status_invoice_proforma == 1)
                {
                    // Create Proforma
                    $nomor_proforma = new NomorProformaModel();
                    $nomor_proforma->kode = '1402';
                    $nomor_proforma->save();
                }

                else if ($request->status_invoice_proforma == 2 || $request->status_pkp == 0)
                {
                    // Create Invoices
                    $nomor_invoices = new NomorInvoicesModel();
                    $nomor_invoices->status_pkp = $request->status_pkp;

                    if ($nomor_invoices->status_pkp == 0) {
                        $nomor_invoices->kode = '1302';
                    }

                    if ($nomor_invoices->status_pkp == 1) {
                        $nomor_invoices->kode = '1402';
                    }

                    $nomor_invoices->tgl_dibuat = Date::now();

                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;
                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;

                    $nomor_invoices->save();
                }
            }
            $sewa = new SewaModel();
            $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);

            if ($request->diskon != null)
            {
                $diskon = str_replace('.', '', $request->diskon);
            }
            else
            {
                $diskon = 0;
            }

            $sewa->nomor_perjanjian = $request->nomor_perjanjian;

            $sewa->status_termin = $request->status_termin;

            if ($request->status_termin == 0)
            {
                if ($request->status_invoice_proforma == 1)
                {
                    $sewa->nomor_proforma_id = $nomor_proforma->id;
                }

                else if ($request->status_invoice_proforma == 2 || $request->status_pkp == 0)
                {
                    $sewa->nomor_invoices_id = $nomor_invoices->id;
                }
            }

            $sewa->status_pkp = $request->status_pkp;
            $sewa->customer_id = $old_sewa->customer_id;
            $sewa->sales = $request->sales;
            $sewa->status_durasi_sewa = $request->status_durasi_sewa;
            $sewa->perihal = $request->perihal;
            $sewa->purchasing_order = $request->purchasing_order;
            $sewa->tgl_mulai_sewa = $request->tgl_mulai_sewa;
            $sewa->tgl_selesai_sewa = $request->tgl_selesai_sewa;
            $sewa->biaya_pengiriman = $biaya_pengiriman;
            $sewa->diskon = $diskon;
            $sewa->lokasi_sewa = $request->lokasi_sewa;
            $sewa->created_by = auth()->user()->id;
            $sewa->updated_by = auth()->user()->id;
            $sewa->subtotal = 0;
            $sewa->save();

            if ($request->catatan != null)
            {
                for ($i = 0; $i < count($request->catatan); $i++) {
                    $catatan_sewa = new GroupCatatanSewaModel();
                    $catatan_sewa->sewa_id = $sewa->id;
                    $catatan_sewa->catatan = $request->catatan[$i];
                    $catatan_sewa->urutan = $i + 1;
                    $catatan_sewa->save();
                }
            }

            $harga_produk_aksesoris = str_replace('.', '', $request->harga_produk_aksesoris);
            if ($request->nama_produk_aksesoris != null) {
                for ($i = 0; $i < count($request->nama_produk_aksesoris); $i++) {
                    $group_item_sewa = new GroupItemSewaModel();
                    $group_item_sewa->sewa_id = $sewa->id;
                    $group_item_sewa->harga = $harga_produk_aksesoris[$i];
                    $group_item_sewa->urutan = $i + 1;
                    // Cek ID Apakah Produk atau Aksesoris
                    if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                        // Produk
                        $produk_id = str_replace('_produk', '', $request->produk_aksesoris_id[$i]);

                        $group_item_sewa->produk_id = $produk_id;
                        $group_item_sewa->total = $harga_produk_aksesoris[$i];
                        $group_item_sewa->save();

                        $produk = ProdukModel::findOrFail($produk_id);
                        $produk->status_stok = 0;
                        $produk->save();
                    }

                    if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                        // Aksesoris
                        $aksesoris_id = str_replace('_aksesoris', '', $request->produk_aksesoris_id[$i]);
                        $group_item_sewa->aksesoris_id = $aksesoris_id;
                        $group_item_sewa->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                        $group_item_sewa->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                        $group_item_sewa->save();

                        if ($request->group_item_sewa_id[$i] != null)
                        {
                            $group_item_sewa = GroupItemSewaModel::findOrFail($request->group_item_sewa_id[$i]);

                            // Cek Apakah Qty Aksesoris berubah
                            if ($request->qty_produk_aksesoris[$i] > $group_item_sewa->qty_aksesoris)
                            {
                                $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                                $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa - ($request->qty_produk_aksesoris[$i] - $group_item_sewa->qty_aksesoris);
                                if ($aksesoris->jumlah_stok_sewa < 0)
                                {
                                    return response()->json([
                                        'status' => 'error',
                                        'message' => 'Stok Aksesoris ' . $aksesoris->nama_aksesoris . ' tidak mencukupi'
                                    ]);
                                }
                                $aksesoris->save();
                            }
                            else if ($request->qty_produk_aksesoris[$i] < $group_item_sewa->qty_aksesoris)
                            {
                                $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                                $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa + ($group_item_sewa->qty_aksesoris - $request->qty_produk_aksesoris[$i]);
                                $aksesoris->save();
                            }
                        }
                    }
                }
            }

            // Hitung Total Pembayaran
            $subtotal = GroupItemSewaModel::where('sewa_id', $sewa->id)->sum('total');
            //Masukin Total Pembayaran ke Sewa
            $sewa = SewaModel::findOrFail($sewa->id);
            $sewa->subtotal = $subtotal;

            if ($request->status_pph_23 == 1)
            {
                $sewa->pph_23 = ($subtotal - $sewa->diskon) * 2 / 100;
            }
            else {
                $sewa->pph_23 = 0;
            }
            $sewa->save();

            if ($request->status_termin == 1)
            {
                for ($i=0; $i<count($request->nomor); $i++)
                {
                    if ($request->termin_id[$i] == null)
                    {
                        $termin = new GroupTerminSewaModel();
                        $termin->sewa_id = $sewa->id;
                        $termin->nomor = $request->nomor[$i];
                        $termin->persentase = $request->persentase[$i];
                        $termin->status_aktif = $request->status_aktif[$i];

                        if ($request->status_aktif[$i] == 1)
                        {
                            if ($termin->nomor == 1)
                            {
                                if ($sewa->nomor_proforma_id != null)
                                {
                                    $termin->nomor_proforma_id = $sewa->nomor_proforma_id;
                                }
                                else
                                {
                                    $nomor_proforma = new NomorProformaModel();
                                    $nomor_proforma->kode = '1402';
                                    $nomor_proforma->save();
                                    $termin->nomor_proforma_id = $nomor_proforma->id;
                                }
                            }
                            else
                            {
                                $nomor_proforma = new NomorProformaModel();
                                $nomor_proforma->kode = '1402';
                                $nomor_proforma->save();
                                $termin->nomor_proforma_id = $nomor_proforma->id;
                            }
                        }

                        if ($request->status_aktif[$i] == 2)
                        {
                            if ($termin->nomor == 1)
                            {
                                if ($sewa->nomor_invoices_id != null)
                                {
                                    $termin->nomor_invoices_id = $sewa->nomor_invoices_id;
                                    $nomor_invoices = NomorInvoicesModel::findOrFail($sewa->nomor_invoices_id);
                                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];

                                    if ($request->tgl_cetak_invoice[$i] != null)
                                    {
                                        $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice[$i])->format('dmY');
                                        $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                                        $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                                    }
                                    $nomor_invoices->save();
                                }
                                else
                                {
                                    $nomor_invoices = new NomorInvoicesModel();
                                    $nomor_invoices->status_pkp = $sewa->status_pkp;
                                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                    if ($nomor_invoices->status_pkp == 0)
                                    {
                                        $nomor_invoices->kode = '1302';
                                    }

                                    if ($nomor_invoices->status_pkp == 1)
                                    {
                                        $nomor_invoices->kode = '1402';
                                    }

                                    $nomor_invoices->tgl_dibuat = Date::now();
                                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                    $nomor_invoices->save();
                                    $termin->nomor_invoices_id = $nomor_invoices->id;
                                }
                            }
                            else
                            {
                                $nomor_invoices = new NomorInvoicesModel();
                                $nomor_invoices->status_pkp = $sewa->status_pkp;
                                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                if ($nomor_invoices->status_pkp == 0)
                                {
                                    $nomor_invoices->kode = '1302';
                                }

                                if ($nomor_invoices->status_pkp == 1)
                                {
                                    $nomor_invoices->kode = '1402';
                                }

                                $nomor_invoices->tgl_dibuat = Date::now();
                                $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                $nomor_invoices->save();
                                $termin->nomor_invoices_id = $nomor_invoices->id;
                            }
                        }

                        $termin->save();
                    }
                    if ($request->termin_id[$i] != null)
                    {
                        $termin = GroupTerminSewaModel::findOrFail($request->termin_id[$i]);
                        $termin->nomor = $request->nomor[$i];
                        $termin->persentase = $request->persentase[$i];

                        if ($request->status_aktif[$i] == 1 && $termin->nomor_proforma_id == null)
                        {
                            $nomor_proforma = new NomorProformaModel();
                            $nomor_proforma->kode = '1402';
                            $nomor_proforma->save();
                            $termin->nomor_proforma_id = $nomor_proforma->id;
                        }

                        if ($request->status_aktif[$i] == 2 && $termin->nomor_invoices_id == null)
                        {
                            if ($termin->nomor == 1)
                            {
                                $termin->nomor_invoices_id = $sewa->nomor_invoices_id;
                                $nomor_invoices = NomorInvoicesModel::findOrFail($sewa->nomor_invoices_id);
                                $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                if ($request->tgl_cetak_invoice[$i] != null)
                                {
                                    $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice[$i])->format('dmY');
                                    $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                                    $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                                }
                                $nomor_invoices->save();
                            }
                            else
                            {
                                $nomor_invoices = new NomorInvoicesModel();
                                // dd($sewa->status_pkp);
                                $nomor_invoices->status_pkp = $sewa->status_pkp;
                                if ($nomor_invoices->status_pkp == 0)
                                {
                                    $nomor_invoices->kode = '1302';
                                }

                                if ($nomor_invoices->status_pkp == 1)
                                {
                                    $nomor_invoices->kode = '1402';
                                }
                                $nomor_invoices->tgl_dibuat = Date::now();
                                $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                $nomor_invoices->save();
                                $termin->nomor_invoices_id = $nomor_invoices->id;
                            }
                        }

                        if ($request->status_aktif[$i] == 2 && $termin->nomor_invoices_id != null)
                        {
                            $nomor_invoices = NomorInvoicesModel::findOrFail($termin->nomor_invoices_id);
                            $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                            $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                            if ($request->tgl_cetak_invoice[$i] != null)
                            {
                                $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice[$i])->format('dmY');
                                $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                                $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                            }
                            $nomor_invoices->save();
                        }

                        $termin->status_aktif = $request->status_aktif[$i];
                        $termin->save();
                    }
                }
            }

            // Cek status pkp
            if ($sewa->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            }

            else {
                $status_pkp_text = 'toko';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Sewa ID:'.$sewa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Pengembalian Sewa ID:'.$sewa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Sewa Berhasil Diubah',
                'redirect' => route('sewa.pengembalian.index', $status_pkp_text)
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Pengembelian Sewa : ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Sewa Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    public function update_status(Request $request)
    {
        // dd($request->all());
        if ($request->status_transaksi == 4)
        {
            $validator = Validator::make($request->all(), [
                'status_durasi_sewa' => 'required',
                'tgl_mulai_sewa' => 'required',
                'tgl_selesai_sewa' => 'required',
                'tgl_jatuh_tempo' => 'required',
                'lokasi_sewa' => 'required',
                'status_transaksi' => 'required',
                'harga_produk.*' => 'required',
            ]);
        }

        if ($request->status_transaksi != 4)
        {
            $validator = Validator::make($request->all(), [
                'status_transaksi' => 'required',
            ]);
        }

        DB::beginTransaction();

        try {
            if  ($validator->fails()) {
                $html = '';
                foreach ($validator->errors()->all() as $key => $failure)
                {
                    if ($key == array_key_last($validator->errors()->all()))
                    {
                        $html .= $failure;
                    }
                    else
                    {
                        $html .= $failure . ', ';
                    }
                }
                return response()->json([
                    'status' => 'error',
                    'message' => $html
                ]);
            }

            $sewa = SewaModel::where('id', $request->sewa_id)->first();

            if ($request->status_transaksi == 2)
            {
                $sewa->status_transaksi = 2;
                $sewa->tgl_pengembalian = Date::now();
                $group_item_sewa = GroupItemSewaModel::where('sewa_id', $request->sewa_id)->get();
                foreach ($group_item_sewa as $item)
                {
                    if ($item->produk_id != null)
                    {
                        $produk = ProdukModel::where('id', $item->produk_id)->first();
                        $produk->status_stok = 1;
                        $produk->save();
                    }
                    if ($item->aksesoris_id != null)
                    {
                        $aksesoris = AksesorisModel::where('id', $item->aksesoris_id)->first();
                        $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa + $item->qty_aksesoris;
                        $aksesoris->save();
                    }
                }
            }

            $sewa->save();

            if ($request->status_transaksi == 3)
            {
                $sewa->status_transaksi = 3;
                $sewa->save();
            }

            if ($request->status_transaksi == 5)
            {
                // dd($request->all());
                $sewa->status_transaksi = 5;
                $sewa->catatan = $request->catatan;
                $sewa->save();
            }


            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Status Sewa ID:'.$sewa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Sewa ID:'.$sewa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diupdate'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Change Status Sewa: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Sewa Gagal Diupdate, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
