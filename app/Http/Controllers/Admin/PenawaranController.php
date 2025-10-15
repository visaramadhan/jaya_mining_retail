<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesorisModel;
use App\Models\CustomerModel;
use App\Models\FotoAksesorisModel;
use App\Models\FotoProdukModel;
use App\Models\GroupCatatanPenawaranModel;
use App\Models\GroupDescJasaModel;
use App\Models\GroupDescJasaPenawaranModel;
use App\Models\GroupItemJualModel;
use App\Models\GroupItemPenawaranModel;
use App\Models\GroupItemPenawaranSKModel;
use App\Models\GroupItemSewaModel;
use App\Models\GroupPenawaranSewaModel;
use App\Models\JasaModel;
use App\Models\JualModel;
use App\Models\KategoriDescJasaModel;
use App\Models\NomorInvoicesModel;
use App\Models\NomorProformaModel;
use App\Models\PenawaranModel;
use App\Models\ProdukModel;
use App\Models\ServiceKalibrasiModel;
use App\Models\SewaModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use DateTime;
use Dompdf\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use NumberFormatter;
use Yajra\DataTables\DataTables;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;

class PenawaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($status_pkp)
    {
        $title = 'Penawaran ' . (ucwords($status_pkp));

        return view('admin.penawaran.index', compact('title', 'status_pkp'));
    }

    public function data(Request $request)
    {
        $penawaran = PenawaranModel::leftJoin('customer', 'penawaran.customer_id', '=', 'customer.id')
            ->leftJoin('users as users_created_by', 'penawaran.created_by', 'users_created_by.id')
            ->leftJoin('users as users_updated_by', 'penawaran.updated_by', 'users_updated_by.id')
            ->select('penawaran.*', 'customer.nama_customer',
                'users_created_by.name as created_by', 'users_updated_by.name as updated_by')
            ->where(function ($query) {
                if (request()->tgl_penawaran != null)
                {
                    $query->whereRaw('DATE_FORMAT(penawaran.tgl_penawaran, "%Y-%m") = ?', [request()->tgl_penawaran]);
                }

                if (request()->customer_id != null)
                {
                    for ($i = 0; $i < count(request()->customer_id); $i++)
                    {
                        $query->orWhere('penawaran.customer_id', '=', request()->customer_id[$i]);
                    }
                }

                if (request()->tipe_penawaran != null)
                {
                    $query->where('penawaran.tipe_penawaran', '=', request()->tipe_penawaran);
                }

                if (request()->status_penawaran != null)
                {
                    $query->where('penawaran.status_penawaran', '=', request()->status_penawaran);
                }
            })
            ->where('penawaran.status_pkp', '=', $request->status_pkp)
            ->orderBy('penawaran.id', 'desc')
            ->get();

        foreach ($penawaran as $p)
        {
            Date::setLocale('id');
            $p->tgl_penawaran = Date::parse($p->tgl_penawaran)->format('d F Y');
            if ($p->status_pkp == 1)
            {
                $p->ppn = $p->total_pembayaran * 11 / 100;
            }
            else
            {
                $p->ppn = 0;
            }

            $p->total_pembayaran = $p->total_pembayaran + $p->biaya_pengiriman + $p->ppn;
            $p->total_pembayaran = 'Rp. ' . number_format($p->total_pembayaran, 0, ',', '.');

            if ($p->status_pkp == 1)
            {
                $p->status_pkp_text = 'perusahaan';
            }
            else if ($p->status_pkp == 0)
            {
                $p->status_pkp_text = 'toko';
            }

            if ($p->status_penawaran == 2 && $p->catatan == null)
            {
                $p->catatan = '';
            }

        }

        return DataTables::of($penawaran)
        ->addIndexColumn()
        ->addColumn('Aksi', function ($penawaran){
            return '
            <a href="' . route('penawaran.edit', ['id' => $penawaran->id, 'status_pkp' => $penawaran->status_pkp_text]) . '"
                class="btn btn-sm btn-primary my-2" data-id="' . $penawaran->id . '"
                data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                <i class="link-icon" height="19" width="19" data-feather="edit"></i>
            </a>
            <a href="' . route('penawaran.cetak_penawaran', $penawaran->id) . '"
                class="btn btn-sm btn-danger my-2" data-id="' . $penawaran->id . '"
                data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak Penawaran">
                <i class="link-icon" height="19" width="19" data-feather="printer"></i>
            </a>';
        })
        ->rawColumns(['Aksi'])
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($status_pkp)
    {
        //
        $title = 'Tambah Penawaran';
        return view('admin.penawaran.create', compact('title', 'status_pkp'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dump($request->all());
        if ($request->tipe_penawaran == 1 || $request->tipe_penawaran == 2)
        {
            if ($request->nama_produk_aksesoris == null)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Produk atau Aksesoris tidak boleh kosong'
                ]);
            }
        }

        if ($request->tipe_penawaran == 3)
        {
            if ($request->deskripsi == null)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Deskripsi tidak boleh kosong'
                ]);
            }
        }

        if ($request->tipe_penawaran == 4 || $request->tipe_penawara == 5)
        {
            if ($request->deskripsi_barang == null)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Deskripsi Barang tidak boleh kosong'
                ]);
            }
        }

        $validator = Validator::make($request->all(), [
            'tipe_identitas' => 'nullable',
            'no_identitas' => 'nullable',
            'nama_customer' => 'nullable',
            'alamat_customer' => 'nullable',
            'email_customer' => 'nullable|email',
            'no_hp_customer' => 'nullable|numeric',
            'nama_perusahaan' => 'nullable',
            'tgl_penawaran' => 'date|required',
            'perihal' => 'string|required',
            'nama_barang.*' => 'string|nullable',
            'nama_aksesoris.*' => 'string|nullable',
            'tgl_mulai_sewa' => 'nullable|date',
            'tgl_selesai_sewa' => 'nullable|date',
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
            // Customer Lama
            if ($request->customer_baru_lama == 2)
            {
                $customer_id = $request->customer_id;
            }

            // Customer Baru
            if ($request->customer_baru_lama == 1)
            {
                if ($request->tipe_identitas != null && $request->no_identitas != null)
                {
                    // Cek Customer
                    $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->first();

                    if ($cek_customer != null)
                    {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Tipe dan No Identitas yang sama sudah terdaftar!',
                        ]);
                    }
                }

                $customer = new CustomerModel();
                $customer->tipe_identitas = $request->tipe_identitas;
                $customer->no_identitas = $request->no_identitas;
                $customer->nama_customer = $request->nama_customer;
                $customer->alamat_customer = $request->alamat_customer;
                $customer->email_customer = $request->email_customer;
                $customer->no_hp_customer = $request->no_hp_customer;
                $customer->nama_perusahaan = $request->nama_perusahaan;
                $customer->grade_customer = $request->grade_customer;
                $customer->save();

                $customer_id = $customer->id;
            }

            $penawaran = new PenawaranModel();
            $penawaran->mekanisme_payment = $request->mekanisme_payment;
            $penawaran->status_pkp = $request->status_pkp;
            $penawaran->customer_id = $customer_id;
            $penawaran->total_pembayaran = 0;
            $penawaran->tgl_penawaran = $request->tgl_penawaran;
            $penawaran->tgl_penawaran_expired = Date::parse($request->tgl_penawaran)->addDays(14);
            $penawaran->status_penawaran = 0;
            $penawaran->tipe_penawaran = $request->tipe_penawaran;
            if ($request->biaya_pengiriman != null || $request->biaya_pengiriman != '')
            {
                $penawaran->biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);
            }
            $penawaran->perihal = $request->perihal;

            if ($request->tipe_penawaran == 1 || $request->tipe_penawaran == 2)
            {
                $penawaran->purchasing_order = $request->purchasing_order;
            }

            if ($request->tipe_penawaran == 3)
            {
                $penawaran->nomor_kontrak = $request->nomor_kontrak;
            }

            $penawaran->created_by = auth()->user()->id;
            $penawaran->updated_by = auth()->user()->id;
            $penawaran->save();

            if ($penawaran->tipe_penawaran == 1)
            {
                $group_penawaran_sewa = new GroupPenawaranSewaModel();
                $group_penawaran_sewa->penawaran_id = $penawaran->id;
                $group_penawaran_sewa->tgl_mulai_sewa = $request->tgl_mulai_sewa;
                $group_penawaran_sewa->tgl_selesai_sewa = $request->tgl_selesai_sewa;
                $group_penawaran_sewa->status_durasi_sewa = $request->status_durasi_sewa;
                $group_penawaran_sewa->save();
            }

            if ($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
            {
                $harga_produk_aksesoris = str_replace('.', '', $request->harga_produk_aksesoris);
                if ($request->nama_produk_aksesoris != null) {
                    for ($i = 0; $i < count($request->nama_produk_aksesoris); $i++) {
                        $group_item_penawaran = new GroupItemPenawaranModel();
                        $group_item_penawaran->penawaran_id = $penawaran->id;
                        $group_item_penawaran->harga = $harga_produk_aksesoris[$i];

                        if ($request->status_tampil_foto[$i] == 'on')
                        {
                            $status_tampil_foto = 1;
                        }
                        else
                        {
                            $status_tampil_foto = 0;
                        }

                        $group_item_penawaran->status_tampil_foto = $status_tampil_foto;
                        // Cek ID Apakah Produk atau Aksesoris
                        if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                            // Produk
                            $produk_id = str_replace('_produk', '', $request->produk_aksesoris_id[$i]);
                            $group_item_penawaran->urutan = $i + 1;
                            $group_item_penawaran->produk_id = $produk_id;
                            $group_item_penawaran->total = $harga_produk_aksesoris[$i];
                            $group_item_penawaran->save();
                        }

                        if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                            // Aksesoris
                            $aksesoris_id = str_replace('_aksesoris', '', $request->produk_aksesoris_id[$i]);
                            $group_item_penawaran->urutan = $i + 1;
                            $group_item_penawaran->aksesoris_id = $aksesoris_id;
                            $group_item_penawaran->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                            $group_item_penawaran->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                            $group_item_penawaran->save();
                        }
                    }
                }

                $total_pembayaran = GroupItemPenawaranModel::where('penawaran_id', $penawaran->id)->sum('total');
            }

            if ($penawaran->tipe_penawaran == 3)
            {
                $harga_satuan = str_replace('.', '', $request->harga_satuan);
                if ($request->deskripsi != null)
                {
                    for ($i = 0; $i<count($request->deskripsi); $i++)
                    {
                        $group_desc_jasa_penawaran = new GroupDescJasaPenawaranModel();
                        $group_desc_jasa_penawaran->penawaran_id = $penawaran->id;
                        $group_desc_jasa_penawaran->urutan = $i + 1;
                        $group_desc_jasa_penawaran->kategori_desc_jasa_id = $request->kategori_desc_jasa_id[$i];
                        $group_desc_jasa_penawaran->deskripsi = $request->deskripsi[$i];
                        $group_desc_jasa_penawaran->jumlah = $request->jumlah[$i];
                        $group_desc_jasa_penawaran->jumlah_satuan = $request->jumlah_satuan[$i];
                        $group_desc_jasa_penawaran->waktu = $request->waktu[$i];
                        $group_desc_jasa_penawaran->waktu_satuan = $request->waktu_satuan[$i];
                        $group_desc_jasa_penawaran->harga_satuan = $harga_satuan[$i];

                        if ($request->waktu[$i]== 0 || $request->waktu[$i]== null || $request->waktu[$i]== '')
                        {
                            $request->waktu[$i] = 1;
                        }

                        $group_desc_jasa_penawaran->total_harga = $harga_satuan[$i] * $request->jumlah[$i] * $request->waktu[$i];
                        $group_desc_jasa_penawaran->save();
                    }
                }
                $total_pembayaran = GroupDescJasaPenawaranModel::where('penawaran_id', $penawaran->id)->sum('total_harga');

            }

            if ($penawaran->tipe_penawaran == 4 || $penawaran->tipe_penawaran == 5)
            {
                //
                $harga = str_replace('.', '', $request->harga);
                for ($i = 0; $i < count($request->kategori); $i++)
                {
                    $group_item_penawaran_sk = new GroupItemPenawaranSKModel();
                    $group_item_penawaran_sk->penawaran_id = $penawaran->id;
                    $group_item_penawaran_sk->urutan = $i + 1;
                    $group_item_penawaran_sk->kategori = $request->kategori[$i];
                    $group_item_penawaran_sk->deskripsi_barang = $request->deskripsi_barang[$i];
                    $group_item_penawaran_sk->keterangan = $request->keterangan[$i];
                    $group_item_penawaran_sk->harga = $harga[$i];
                    $group_item_penawaran_sk->save();
                }
                $total_pembayaran = GroupItemPenawaranSKModel::where('penawaran_id', $penawaran->id)->sum('harga');
            }

            $penawaran = PenawaranModel::findOrFail($penawaran->id);
            $penawaran->total_pembayaran = $total_pembayaran;
            $penawaran->save();

            if ($penawaran->status_pkp == 0)
            {
                $status_pkp_text = 'toko';
            }
            else if ($penawaran->status_pkp == 1)
            {
                $status_pkp_text = 'perusahaan';
            }

            // Catatan
            if ($request->catatan != null) {
                // $i = 0;
                foreach ($request->catatan as $key => $catatanValue) {
                    if (!empty($catatanValue)) {
                        // dd($key);
                        $catatan_penawaran = new GroupCatatanPenawaranModel();
                        $catatan_penawaran->penawaran_id = $penawaran->id;
                        $catatan_penawaran->catatan = $catatanValue;
                        $catatan_penawaran->urutan = $key + 1;
                        $catatan_penawaran->save();
                    }
                }
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Penawaran ID:'.$penawaran->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Penawaran ID:'.$penawaran->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Penawaran Berhasil Ditambah',
                'redirect' => route('penawaran.index', ['status_pkp' => $status_pkp_text]),
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Penawaran: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Penawaran Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function cetak_penawaran(string $id)
    {
        $penawaran = PenawaranModel::where('penawaran.id', $id)
            ->leftJoin('customer', 'penawaran.customer_id', '=', 'customer.id')
            ->select('penawaran.*', 'customer.nama_customer', 'customer.nama_perusahaan', 'customer.no_hp_customer')
            ->first();

        if ($penawaran->status_pkp == 1)
        {
            $penawaran->ppn = $penawaran->total_pembayaran * 11 / 100;
        }
        else
        {
            $penawaran->ppn = 0;
        }

        $penawaran->grand_total = $penawaran->total_pembayaran + $penawaran->biaya_pengiriman + $penawaran->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $penawaran->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format(round($penawaran->grand_total)));

        $group_catatan_penawaran = GroupCatatanPenawaranModel::where('penawaran_id', $id)->orderBy('urutan', 'asc')->get();

        Date::setLocale('id');
        $penawaran->tgl_penawaran = Date::parse($penawaran->tgl_penawaran)->format('d F Y');

        $title = $penawaran->no_penawaran;

        if ($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
        {
            $group_item_penawaran = GroupItemPenawaranModel::where('penawaran_id', $id)
                ->leftJoin('produk', 'group_item_penawaran.produk_id', '=', 'produk.id')
                ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
                ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
                ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
                ->leftJoin('aksesoris', 'group_item_penawaran.aksesoris_id', '=', 'aksesoris.id')
                ->select('group_item_penawaran.*', 'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'aksesoris.nama_aksesoris', 'aksesoris.keterangan', 'alat_produk.alat', 'tipe_produk.brosur')
                ->orderBy('group_item_penawaran.urutan', 'asc')
                ->get();

            $group_foto_penawaran = GroupItemPenawaranModel::where('penawaran_id', $id)
                ->leftJoin('produk', 'group_item_penawaran.produk_id', '=', 'produk.id')
                ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
                ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
                ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
                ->leftJoin('aksesoris', 'group_item_penawaran.aksesoris_id', '=', 'aksesoris.id')
                ->select('group_item_penawaran.*', 'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'aksesoris.nama_aksesoris')
                ->orderBy('group_item_penawaran.urutan', 'asc')
                ->where('group_item_penawaran.status_tampil_foto', 1)
                ->get();

            foreach ($group_foto_penawaran as $item)
            {
                if ($item->produk_id != null)
                {
                    $foto_produk = FotoProdukModel::where('produk_id', $item->produk_id)->get();
                    $item->foto_produk = $foto_produk;
                }

                if ($item->aksesoris_id != null)
                {
                    $foto_aksesoris = FotoAksesorisModel::where('aksesoris_id', $item->aksesoris_id)->get();
                    $item->foto_aksesoris = $foto_aksesoris;
                }
            }

            if ($penawaran->tipe_penawaran == 1) {
                $group_penawaran_sewa = GroupPenawaranSewaModel::where('penawaran_id', $id)
                    ->select('group_penawaran_sewa.*')
                    ->first();

                // Hitung Durasi Sewa Hari
                $tgl_mulai_sewa = new DateTime($group_penawaran_sewa->tgl_mulai_sewa);
                $tgl_selesai_sewa = new DateTime($group_penawaran_sewa->tgl_selesai_sewa);
                $interval = $tgl_mulai_sewa->diff($tgl_selesai_sewa);
                $group_penawaran_sewa->durasi_sewa = $interval->format('%r%a');

                $pdf = PDF::loadView('admin.penawaran.cetak_penawaran_sewa_jual', compact('penawaran', 'title', 'group_item_penawaran', 'group_penawaran_sewa', 'group_foto_penawaran', 'group_catatan_penawaran'));
                // save file
                $content = $pdf->output();
                Storage::put('public/penawaran/' . $penawaran->id . '.pdf', $content);
            }

            if ($penawaran->tipe_penawaran == 2) {
                $pdf = PDF::loadView('admin.penawaran.cetak_penawaran_sewa_jual', compact('penawaran', 'title', 'group_item_penawaran', 'group_foto_penawaran', 'group_catatan_penawaran'));
                // save file
                $content = $pdf->output();
                Storage::put('public/penawaran/' . $penawaran->id . '.pdf', $content);
            }

            // Verify if individual PDF is correctly generated
            $pdfPath = public_path('storage/penawaran/' . $penawaran->id . '.pdf');
            if (!file_exists($pdfPath) || filesize($pdfPath) == 0) {
                throw new Exception("PDF generation failed or resulted in an empty file.");
            }

            // Merge brosur pdf
            $pdf_merger = PDFMerger::init();
            $pdf_merger->addPDF($pdfPath);

            foreach ($group_item_penawaran as $item) {
                if ($item->brosur != null) {
                    $path_brosur = public_path('storage/brosur_produk/' . $item->brosur);

                    // Verify if brosur PDF exists and is readable
                    if (!file_exists($path_brosur) || filesize($path_brosur) == 0) {
                        throw new Exception("Brosur PDF not found or is empty: " . $path_brosur);
                    }

                    $pdf_merger->addPDF($path_brosur, 'all');
                }
            }

            // Merge the PDFs
            $pdf_merger->merge();
            Storage::delete('public/penawaran/' . $penawaran->id . '.pdf');

            // Output the final merged PDF
            $pdfFileName = 'Penawaran - ' . $penawaran->no_penawaran . '.pdf';
            $pdf_merger->setFileName($pdfFileName);

            return response($pdf_merger->stream())->header('Content-Type', 'application/pdf');

            if ($penawaran->tipe_penawaran == 2)
            {
                $pdf = PDF::loadView('admin.penawaran.cetak_penawaran_sewa_jual', compact('penawaran', 'title', 'group_item_penawaran', 'group_foto_penawaran', 'group_catatan_penawaran'));
                // save file
                $content = $pdf->output();
                Storage::put('public/penawaran/' . $penawaran->id . '.pdf', $content);
            }
            // Merge brosur pdf
            $pdf_merger = PDFMerger::init();
            // dd(public_path('storage/penawaran/' . $penawaran->id . '.pdf'));
            $pdf_merger->addPDF(public_path('storage/penawaran/' . $penawaran->id . '.pdf'));
            foreach ($group_item_penawaran as $item)
            {
                if ($item->brosur != null)
                {
                    $path_brosur = public_path('storage/brosur_produk/' . $item->brosur);
                    // dd($path_brosur);
                    $pdf_merger->addPDF($path_brosur, 'all');
                    return $pdf->output();
                }
            }
            $pdf_merger->merge();
            Storage::delete('public/penawaran/' . $penawaran->id . '.pdf');
            $pdf_merger->setFileName('Penawaran - '.$penawaran->no_penawaran . '.pdf');
            return response($pdf_merger->stream())->header('Content-Type', 'application/pdf');
            // return $pdf->stream('Penawaran - '.$penawaran->no_penawaran.'.pdf');
        }

        if ($penawaran->tipe_penawaran == 3)
        {
            $kategori_desc_jasa = GroupDescJasaPenawaranModel::where('penawaran_id', $id)
                ->leftJoin('kategori_desc_jasa', 'group_desc_jasa_penawaran.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
                ->select(DB::raw('count(kategori_desc_jasa_id) as jumlah_kategori'), 'kategori_desc_jasa_id')
                ->groupBy('kategori_desc_jasa_id')
                ->get();

            foreach ($kategori_desc_jasa as $k)
            {
                $kategori = KategoriDescJasaModel::where('id', $k->kategori_desc_jasa_id)->first();
                $k->kategori = $kategori->kategori;
                $group_desc_jasa_penawaran = GroupDescJasaPenawaranModel::where('penawaran_id', $id)
                    ->leftJoin('kategori_desc_jasa', 'group_desc_jasa_penawaran.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
                    ->where('kategori_desc_jasa_id', $k->kategori_desc_jasa_id)
                    ->select('group_desc_jasa_penawaran.*', 'kategori_desc_jasa.kategori')
                    ->orderBy('group_desc_jasa_penawaran.total_harga', 'desc')
                    ->get();

                $k->group_desc_jasa_penawaran = $group_desc_jasa_penawaran;
            }

            $pdf = PDF::loadView('admin.penawaran.cetak_penawaran_jasa', compact('penawaran', 'title', 'kategori_desc_jasa', 'group_desc_jasa_penawaran', 'group_catatan_penawaran'));
            return $pdf->stream('Penawaran - '.$penawaran->no_penawaran.'.pdf');
        }

        if ($penawaran->tipe_penawaran == 4 || $penawaran->tipe_penawaran == 5)
        {
            $group_item_penawaran_sk = GroupItemPenawaranSKModel::where('penawaran_id', $id)
                ->select('group_item_penawaran_sk.*')
                ->get();

            foreach ($group_item_penawaran_sk as $g)
            {
                $g->kategori = ucwords(str_replace('_', ' ', $g->kategori));
            }

            $pdf = PDF::loadView('admin.penawaran.cetak_penawaran_service_kalibrasi', compact('penawaran', 'title', 'group_item_penawaran_sk', 'group_catatan_penawaran'));
            return $pdf->stream('Penawaran - '.$penawaran->no_penawaran.'.pdf');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $status_pkp, $id)
    {
        //
        $penawaran = PenawaranModel::findOrFail($id);
        $customer = $penawaran->customer;
        $group_catatan_penawaran = GroupCatatanPenawaranModel::where('penawaran_id', $id)->orderBy('urutan', 'asc')->get();
        $title = 'Edit Penawaran';

        if ($penawaran->tipe_penawaran == 1)
        {
            $group_penawaran_sewa = GroupPenawaranSewaModel::where('penawaran_id', $penawaran->id)->first();
            $group_item_penawaran = GroupItemPenawaranModel::where('penawaran_id', $penawaran->id)->orderBy('urutan', 'asc')->get();
            return view ('admin.penawaran.edit', compact('title', 'penawaran', 'status_pkp', 'group_penawaran_sewa', 'group_item_penawaran', 'customer', 'group_catatan_penawaran'));
        }

        else if ($penawaran->tipe_penawaran == 2)
        {
            $group_item_penawaran = GroupItemPenawaranModel::where('penawaran_id', $penawaran->id)->orderBy('urutan', 'asc')->get();
            return view ('admin.penawaran.edit', compact('title', 'penawaran', 'status_pkp', 'group_item_penawaran', 'customer', 'group_catatan_penawaran'));
        }

        else if ($penawaran->tipe_penawaran == 3)
        {
            $group_desc_jasa_penawaran = GroupDescJasaPenawaranModel::where('penawaran_id', $penawaran->id)->orderBy('urutan', 'asc')
                ->leftJoin('kategori_desc_jasa', 'group_desc_jasa_penawaran.kategori_desc_jasa_id', 'kategori_desc_jasa.id')
                ->select('group_desc_jasa_penawaran.*', 'kategori_desc_jasa.kategori')
                ->get();
            return view ('admin.penawaran.edit', compact('title', 'penawaran', 'status_pkp', 'group_desc_jasa_penawaran', 'customer', 'group_catatan_penawaran'));
        }

        else if ($penawaran->tipe_penawaran == 4 || $penawaran->tipe_penawaran == 5)
        {
            $group_item_penawaran_sk = GroupItemPenawaranSKModel::where('penawaran_id', $penawaran->id)->orderBy('urutan', 'asc')->get();

            foreach ($group_item_penawaran_sk as $g)
            {
                $g->kategori_text = ucwords(str_replace('_', ' ', $g->kategori));
            }

            return view ('admin.penawaran.edit', compact('title', 'penawaran', 'status_pkp', 'group_item_penawaran_sk', 'customer', 'group_catatan_penawaran'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        // dd($request->all());
        $penawaran = PenawaranModel::findOrFail($id);

        if ($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
        {
            if ($request->nama_produk_aksesoris == null)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Produk atau Aksesoris tidak boleh kosong'
                ]);
            }
        }

        if ($penawaran->tipe_penawaran == 3)
        {
            if ($request->deskripsi == null)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Deskripsi tidak boleh kosong'
                ]);
            }
        }

        if ($penawaran->tipe_penawaran == 4 || $penawaran->tipe_penawara == 5)
        {
            if ($request->deskripsi_barang == null)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Deskripsi Barang tidak boleh kosong'
                ]);
            }
        }

        if ($request->ubah_customer == 0 || $request->customer_baru_lama == 1)
        {
            $validator = Validator::make($request->all(), [
                'tipe_identitas' => 'nullable',
                'no_identitas' => 'nullable',
                'nama_customer' => 'required',
                'alamat_customer' => 'required',
                'email_customer' => 'nullable|email',
                'no_hp_customer' => 'required|numeric',
                'nama_perusahaan' => 'nullable',
                'tgl_penawaran' => 'date|required',
                'perihal' => 'string|required',
                'nama_barang.*' => 'string|nullable',
                'nama_aksesoris.*' => 'string|nullable',
                'tgl_mulai_sewa' => 'nullable|date',
                'tgl_selesai_sewa' => 'nullable|date',
                'file_proposal_jasa' => 'nullable|mimes:pdf,doc,docx',
            ]);
        }

        if ($request->customer_baru_lama == 2)
        {
            $validator = Validator::make($request->all(), [
                'tipe_identitas' => 'nullable',
                'no_identitas' => 'nullable',
                'nama_customer' => 'nullable',
                'alamat_customer' => 'nullable',
                'email_customer' => 'nullable|email',
                'no_hp_customer' => 'nullable|numeric',
                'nama_perusahaan' => 'nullable',
                'tgl_penawaran' => 'date|required',
                'perihal' => 'string|required',
                'nama_barang.*' => 'string|nullable',
                'nama_aksesoris.*' => 'string|nullable',
                'tgl_mulai_sewa' => 'nullable|date',
                'tgl_selesai_sewa' => 'nullable|date',
                'file_proposal_jasa' => 'nullable|mimes:pdf,doc,docx',
            ]);
        }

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

            if ($request->ubah_customer == 0)
            {
                $customer = CustomerModel::findOrFail($penawaran->customer_id);

                if ($request->tipe_identitas != null && $request->no_identitas != null)
                {
                    if ($customer->no_identitas != $request->no_identitas)
                    {
                        $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->first();

                        if ($cek_customer != null)
                        {
                            return response()->json([
                                'status' => 'error',
                                'message' => 'Tipe dan No Identitas yang sama sudah terdaftar!',
                            ]);
                        }
                    }
                }

                $customer->tipe_identitas = $request->tipe_identitas;
                $customer->no_identitas = $request->no_identitas;
                $customer->nama_customer = $request->nama_customer;
                $customer->alamat_customer = $request->alamat_customer;
                $customer->tgl_lahir = $request->tgl_lahir;
                $customer->email_customer = $request->email_customer;
                $customer->no_hp_customer = $request->no_hp_customer;
                $customer->nama_perusahaan = $request->nama_perusahaan;
                $customer->grade_customer = $request->grade_customer;
                $customer->save();
            }

            if ($request->ubah_customer == 1)
            {
                if ($request->customer_baru_lama == 1)
                {
                    // New Customer
                    if ($request->tipe_identitas != null && $request->no_identitas != null)
                    {
                        if ($customer->no_identitas != $request->no_identitas)
                        {
                            $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->first();

                            if ($cek_customer != null)
                            {
                                return response()->json([
                                    'status' => 'error',
                                    'message' => 'Tipe dan No Identitas yang sama sudah terdaftar!',
                                ]);
                            }
                        }
                    }

                    $customer = new CustomerModel;
                    $customer->tipe_identitas = $request->tipe_identitas;
                    $customer->no_identitas = $request->no_identitas;
                    $customer->nama_customer = $request->nama_customer;
                    $customer->alamat_customer = $request->alamat_customer;
                    $customer->tgl_lahir = $request->tgl_lahir;
                    $customer->email_customer = $request->email_customer;
                    $customer->no_hp_customer = $request->no_hp_customer;
                    $customer->nama_perusahaan = $request->nama_perusahaan;
                    $customer->grade_customer = $request->grade_customer;
                    $customer->save();

                    $penawaran->customer_id = $customer->id;
                }

                if ($request->customer_baru_lama == 2)
                {
                    // Old Customer
                    $penawaran->customer_id = $request->customer_id;
                }
            }
            $penawaran->total_pembayaran = 0;
            if ($request->biaya_pengiriman != null || $request->biaya_pengiriman != '')
            {
                $penawaran->biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);
            }
            $penawaran->tgl_penawaran = $request->tgl_penawaran;

            // $penawaran->tipe_penawaran = $request->tipe_penawaran;
            $penawaran->perihal = $request->perihal;

            if ($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
            {
                $penawaran->purchasing_order = $request->purchasing_order;
            }

            if ($penawaran->tipe_penawaran == 3)
            {
                $penawaran->nomor_kontrak = $request->nomor_kontrak;

                // Save File Proposal Jasa
                if ($request->file('file_proposal_jasa') != null)
                {
                    if ($penawaran->file_proposal_jasa != null)
                    {
                        Storage::disk('file_proposal_jasa')->delete($penawaran->file_proposal_jasa);
                    }

                    $file = $request->file('file_proposal_jasa');
                    $no_penawaran = str_replace('/', '_', $penawaran->no_penawaran);
                    $file_name = $no_penawaran . '_proposal_jasa.' . $file->getClientOriginalExtension();
                    Storage::disk('file_proposal_jasa')->put($file_name, file_get_contents($file));
                    $penawaran->file_proposal_jasa = $file_name;
                }

            }

            $penawaran->updated_by = auth()->user()->id;
            $penawaran->mekanisme_payment = $request->mekanisme_payment;
            $penawaran->save();

            if ($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
            {
                $harga_produk_aksesoris = str_replace('.', '', $request->harga_produk_aksesoris);
                if ($request->nama_produk_aksesoris != null) {
                    for ($i = 0; $i < count($request->nama_produk_aksesoris); $i++) {
                        if ($request->status_tampil_foto[$i] == 'on')
                        {
                            $status_tampil_foto = 1;
                        }
                        else
                        {
                            $status_tampil_foto = 0;
                        }
                        if ($request->group_item_penawaran_id[$i] == null)
                        {
                            $group_item_penawaran = new GroupItemPenawaranModel();
                            $group_item_penawaran->penawaran_id = $penawaran->id;
                            $group_item_penawaran->harga = $harga_produk_aksesoris[$i];
                            $group_item_penawaran->urutan = $i + 1;
                            $group_item_penawaran->status_tampil_foto = $status_tampil_foto;

                            // Cek ID Apakah Produk atau Aksesoris
                            if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                                // Produk
                                $produk_id = str_replace('_produk', '', $request->produk_aksesoris_id[$i]);
                                $group_item_penawaran->produk_id = $produk_id;
                                $group_item_penawaran->total = $harga_produk_aksesoris[$i];
                                $group_item_penawaran->save();
                            }

                            if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                                // Aksesoris
                                $aksesoris_id = str_replace('_aksesoris', '', $request->produk_aksesoris_id[$i]);
                                $group_item_penawaran->aksesoris_id = $aksesoris_id;
                                $group_item_penawaran->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                                $group_item_penawaran->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                                $group_item_penawaran->save();
                            }
                        }
                        else if ($request->group_item_penawaran_id[$i] != null)
                        {
                            $group_item_penawaran = GroupItemPenawaranModel::findOrFail($request->group_item_penawaran_id[$i]);
                            $group_item_penawaran->harga = $harga_produk_aksesoris[$i];
                            $group_item_penawaran->urutan = $i + 1;
                            $group_item_penawaran->status_tampil_foto = $status_tampil_foto;
                            // Cek ID Apakah Produk atau Aksesoris
                            if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                                // Produk
                                $group_item_penawaran->total = $harga_produk_aksesoris[$i];
                                $group_item_penawaran->save();
                            }

                            if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                                // Aksesoris
                                $group_item_penawaran->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                                $group_item_penawaran->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                                $group_item_penawaran->save();
                            }
                        }
                    }
                }

                $total_pembayaran = GroupItemPenawaranModel::where('penawaran_id', $penawaran->id)->sum('total');
            }

            if ($penawaran->tipe_penawaran == 3)
            {
                $harga_satuan = str_replace('.', '', $request->harga_satuan);
                if ($request->deskripsi != null)
                {
                    for ($i=0; $i<count($request->deskripsi); $i++)
                    {
                        if ($request->group_desc_jasa_penawaran_id[$i] == null || $request->group_desc_jasa_penawaran_id[$i] == '')
                        {
                            $group_desc_jasa_penawaran = new GroupDescJasaPenawaranModel();
                            $group_desc_jasa_penawaran->penawaran_id = $penawaran->id;
                            $group_desc_jasa_penawaran->urutan = $i + 1;
                            $group_desc_jasa_penawaran->kategori_desc_jasa_id = $request->kategori_desc_jasa_id[$i];
                            $group_desc_jasa_penawaran->deskripsi = $request->deskripsi[$i];
                            $group_desc_jasa_penawaran->jumlah = $request->jumlah[$i];
                            $group_desc_jasa_penawaran->jumlah_satuan = $request->jumlah_satuan[$i];
                            $group_desc_jasa_penawaran->waktu = $request->waktu[$i];
                            $group_desc_jasa_penawaran->waktu_satuan = $request->waktu_satuan[$i];
                            $group_desc_jasa_penawaran->harga_satuan = $harga_satuan[$i];

                            if ($request->waktu[$i]== 0 || $request->waktu[$i]== null || $request->waktu[$i]== '')
                            {
                                $request->waktu[$i] = 1;
                            }

                            $group_desc_jasa_penawaran->total_harga = $harga_satuan[$i] * $request->jumlah[$i] * $request->waktu[$i];
                            $group_desc_jasa_penawaran->save();
                        }
                        else
                        {
                            $group_desc_jasa_penawaran = GroupDescJasaPenawaranModel::findOrFail($request->group_desc_jasa_penawaran_id[$i]);
                            $group_desc_jasa_penawaran->urutan = $i + 1;
                            $group_desc_jasa_penawaran->deskripsi = $request->deskripsi[$i];
                            $group_desc_jasa_penawaran->jumlah = $request->jumlah[$i];
                            $group_desc_jasa_penawaran->jumlah_satuan = $request->jumlah_satuan[$i];
                            $group_desc_jasa_penawaran->waktu = $request->waktu[$i];
                            $group_desc_jasa_penawaran->waktu_satuan = $request->waktu_satuan[$i];
                            $group_desc_jasa_penawaran->harga_satuan = $harga_satuan[$i];

                            if ($request->waktu[$i]== 0 || $request->waktu[$i]== null || $request->waktu[$i]== '')
                            {
                                $request->waktu[$i] = 1;
                            }

                            $group_desc_jasa_penawaran->total_harga = $harga_satuan[$i] * $request->jumlah[$i] * $request->waktu[$i];
                            $group_desc_jasa_penawaran->save();
                        }
                    }
                }

                $total_pembayaran = GroupDescJasaPenawaranModel::where('penawaran_id', $id)->sum('total_harga');
            }

            if ($penawaran->tipe_penawaran == 4 || $penawaran->tipe_penawaran == 5)
            {
                // dd($request->all());
                $harga = str_replace('.', '', $request->harga);
                for ($i = 0; $i < count($request->kategori); $i++)
                {
                    if ($request->group_item_penawaran_sk_id[$i] == null)
                    {
                        $group_item_penawaran_sk = new GroupItemPenawaranSKModel();
                        $group_item_penawaran_sk->penawaran_id = $id;
                        $group_item_penawaran_sk->urutan = $i + 1;
                        $group_item_penawaran_sk->kategori = $request->kategori[$i];
                        $group_item_penawaran_sk->deskripsi_barang = $request->deskripsi_barang[$i];
                        $group_item_penawaran_sk->keterangan = $request->keterangan[$i];
                        $group_item_penawaran_sk->harga = $harga[$i];
                        $group_item_penawaran_sk->save();
                    }
                    else
                    {
                        $group_item_penawaran_sk = GroupItemPenawaranSKModel::findOrFail($request->group_item_penawaran_sk_id[$i]);
                        $group_item_penawaran_sk->urutan = $i + 1;
                        $group_item_penawaran_sk->deskripsi_barang = $request->deskripsi_barang[$i];
                        $group_item_penawaran_sk->keterangan = $request->keterangan[$i];
                        $group_item_penawaran_sk->harga = $harga[$i];
                        $group_item_penawaran_sk->save();
                    }
                }
                $total_pembayaran = GroupItemPenawaranSKModel::where('penawaran_id', $id)->sum('harga');
            }

            $penawaran = PenawaranModel::findOrFail($penawaran->id);
            $penawaran->total_pembayaran = $total_pembayaran;
            $penawaran->save();

            if ($request->catatan != null)
            {
                // dd($request->catatan);
                for ($i = 0; $i < count($request->catatan); $i++) {
                    $catatan = $request->catatan[$i];
                    $catatanId = $request->catatan_id[$i];

                    if (!empty($catatan)) {

                        if ($catatanId) {
                            $catatan_penawaran = GroupCatatanPenawaranModel::findOrFail($catatanId);
                        }

                        else {
                            $catatan_penawaran = new GroupCatatanPenawaranModel();
                            $catatan_penawaran->penawaran_id = $penawaran->id;
                        }

                        $catatan_penawaran->catatan = $catatan;
                        $catatan_penawaran->urutan = $i + 1;
                        $catatan_penawaran->save();
                    }

                    elseif ($catatanId) {
                        GroupCatatanPenawaranModel::findOrFail($catatanId)->delete();
                    }
                }
            }

            if ($penawaran->status_pkp == 0)
            {
                $status_pkp_text = 'toko';
            }
            else if ($penawaran->status_pkp == 1)
            {
                $status_pkp_text = 'perusahaan';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Penawaran ID:'.$penawaran->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Penawaran ID:'.$penawaran->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Penawaran Berhasil Diubah',
                'redirect' => route('penawaran.index', ['status_pkp' => $status_pkp_text]),
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Penawaran: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Penawaran Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    public function update_status(Request $request, string $id)
    {
        //
        // dd($request->all());
        DB::beginTransaction();
        try {
            $penawaran = PenawaranModel::findOrFail($id);
            $penawaran->status_penawaran = $request->status_penawaran;
            $penawaran->save();
            if ($penawaran->status_penawaran == 2)
            {
                $penawaran->catatan = $request->catatan;
                $penawaran->save();
            }
            // Jika Penawaran Berhasil, set kode buat proforma / invoice
            if ($penawaran->status_penawaran == 1 && $request->status_transaksi == 1)
            {
                if ($penawaran->tipe_penawaran == 1)
                {
                    // Sewa
                    if ($request->status_pkp == 0)
                    {
                        if ($request->status_proforma_invoice == 2)
                        {
                            $kode = '1302';
                        }
                        else if ($request->status_proforma_invoice == 1)
                        {
                            $kode = '2102';
                        }
                    }

                    if ($request->status_pkp == 1)
                    {
                        if ($request->status_proforma_invoice == 2)
                        {
                            $kode = '1402';
                        }
                        else if ($request->status_proforma_invoice == 1)
                        {
                            $kode = '2002';
                        }
                    }
                }
                if ($penawaran->tipe_penawaran == 2)
                {
                    // Jual
                    if ($request->status_pkp == 0)
                    {
                        if ($request->status_proforma_invoice == 2)
                        {
                            $kode = '1301';
                        }
                        else if ($request->status_proforma_invoice == 1)
                        {
                            $kode = '2101';
                        }
                    }

                    if ($request->status_pkp == 1)
                    {
                        if ($request->status_proforma_invoice == 2)
                        {
                            $kode = '1401';
                        }
                        else if ($request->status_proforma_invoice == 1)
                        {
                            $kode = '2001';
                        }
                    }
                }
                if ($penawaran->tipe_penawaran == 3)
                {
                    // Jasa
                    if ($request->status_pkp == 0)
                    {
                        if ($request->status_proforma_invoice == 2)
                        {
                            $kode = '1304';
                        }
                        else if ($request->status_proforma_invoice == 1)
                        {
                            $kode = '2104';
                        }
                    }

                    if ($request->status_pkp == 1)
                    {
                        if ($request->status_proforma_invoice == 2)
                        {
                            $kode = '1404';
                        }
                        else if ($request->status_proforma_invoice == 1)
                        {
                            $kode = '2004';
                        }
                    }
                }

                if ($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2 || $penawaran->tipe_penawaran == 3)
                {
                    if ($request->status_proforma_invoice == 2)
                    {
                        $nomor_invoices = new NomorInvoicesModel();
                        $nomor_invoices->status_pkp = $request->status_pkp;
                        $nomor_invoices->kode = $kode;
                        $nomor_invoices->tgl_dibuat = Date::now();
                        $nomor_invoices->save();
                    }
                    else if ($request->status_proforma_invoice == 1)
                    {
                        $nomor_proforma = new NomorProformaModel();
                        $nomor_proforma->kode = $kode;
                        $nomor_proforma->save();
                    }
                }
                if ($penawaran->tipe_penawaran == 1 || $penawaran->tipe_penawaran == 2)
                {
                    $group_item_penawaran = GroupItemPenawaranModel::where('penawaran_id', $penawaran->id)
                    // ->where('aksesoris_id', '!=', null)
                    ->get();

                    // Sewa
                    if ($penawaran->tipe_penawaran == 1)
                    {
                        $group_penawaran_sewa = GroupPenawaranSewaModel::where('penawaran_id', $penawaran->id)->first();
                        $sewa = new SewaModel();
                        $sewa->penawaran_id = $penawaran->id;
                        $sewa->status_pkp = $request->status_pkp;
                        $sewa->customer_id = $penawaran->customer_id;

                        if ($request->status_invoice == 2 || $request->status_proforma_invoice == 2)
                        {
                            $sewa->nomor_invoices_id = $nomor_invoices->id;
                        }
                        if ($request->status_proforma_invoice == 1)
                        {
                            $sewa->nomor_proforma_id = $nomor_proforma->id;
                        }

                        $sewa->status_durasi_sewa = $group_penawaran_sewa->status_durasi_sewa;
                        $sewa->tgl_mulai_sewa = $group_penawaran_sewa->tgl_mulai_sewa;
                        $sewa->tgl_selesai_sewa = $group_penawaran_sewa->tgl_selesai_sewa;
                        $sewa->perihal = $penawaran->perihal;
                        $sewa->purchasing_order = $penawaran->purchasing_order;
                        $sewa->lokasi_sewa = '';

                        if ($penawaran->biaya_pengiriman == null)
                        {
                            $penawaran->biaya_pengiriman = 0;
                        }

                        $sewa->biaya_pengiriman = $penawaran->biaya_pengiriman;
                        $sewa->subtotal = $penawaran->total_pembayaran;
                        $sewa->created_by = Auth::user()->id;
                        $sewa->save();

                        foreach ($group_item_penawaran as $item)
                        {
                            $group_item_sewa = new GroupItemSewaModel();

                            if ($item->produk_id != null)
                            {
                                // Cek Produk
                                $cek_produk = ProdukModel::where('produk.id', $item->produk_id)
                                    ->leftJoin('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
                                    ->leftJoin('brand_produk', 'brand_produk.id', '=', 'produk.brand_produk_id')
                                    ->leftJoin('tipe_produk', 'tipe_produk.id', '=', 'produk.tipe_produk_id')
                                    ->select('alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'produk.status_barang', 'produk.status_stok', 'produk.sku')
                                    ->first();

                                if ($cek_produk->status_barang == 1)
                                {
                                    if ($cek_produk->status_stok != 1)
                                    {
                                        DB::rollBack();
                                        return response()->json([
                                            'status' => 'error',
                                            'message' => "Stok Produk {$cek_produk->sku} - {$cek_produk->brand} - {$cek_produk->alat} - {$cek_produk->tipe} tidak ada!"
                                        ]);
                                    }

                                    // Update Produk Stok to 0
                                    $produk = ProdukModel::findOrFail($item->produk_id);
                                    $produk->status_stok = 0;
                                    $produk->save();

                                    $group_item_sewa->produk_id = $item->produk_id;
                                    $group_item_sewa->harga = $item->harga;
                                    $group_item_sewa->total = $item->harga;
                                    $group_item_sewa->sewa_id = $sewa->id;
                                    $group_item_sewa->save();
                                }
                            }

                            if ($item->aksesoris_id != null)
                            {
                                $group_item_sewa->aksesoris_id = $item->aksesoris_id;
                                $group_item_sewa->qty_aksesoris = $item->qty_aksesoris;
                                $group_item_sewa->harga = $item->harga;
                                $group_item_sewa->total = $item->harga * $item->qty_aksesoris;

                                $aksesoris = AksesorisModel::findOrFail($item->aksesoris_id);

                                if ($item->qty_aksesoris > $aksesoris->jumlah_stok_sewa)
                                {
                                    DB::rollBack();
                                    return response()->json([
                                        'status' => 'error',
                                        'message' => 'Stok Aksesoris ' . $aksesoris->nama_aksesoris . ' tidak mencukupi! (Sisa stok ' . $aksesoris->jumlah_stok_sewa . ')',
                                    ]);
                                }

                                $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa - $item->qty_aksesoris;
                                $aksesoris->save();
                                $group_item_sewa->sewa_id = $sewa->id;
                                $group_item_sewa->save();
                            }

                        }

                        $log_data = [
                            'channel' => 'database',
                            'message' => 'User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id,
                            'level' => 'INFO',
                        ];

                        DB::table('logs')->insert($log_data);

                        DB::commit();

                        Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id);

                        return response()->json([
                            'tipe' => 1,
                            'status' => 'success',
                            'message' => 'Data Penawaran Berhasil Diubah'
                        ]);
                    }

                    // Jual
                    if ($penawaran->tipe_penawaran == 2)
                    {
                        $jual = new JualModel();
                        $jual->status_pkp = $request->status_pkp;
                        $jual->penawaran_id = $penawaran->id;
                        $jual->customer_id = $penawaran->customer_id;

                        if ($request->status_invoice == 2 || $request->status_proforma_invoice == 2)
                        {
                            $jual->nomor_invoices_id = $nomor_invoices->id;
                        }
                        if ($request->status_proforma_invoice == 1)
                        {
                            $jual->nomor_proforma_id = $nomor_proforma->id;
                        }

                        $jual->perihal = $penawaran->perihal;
                        $jual->purchasing_order = $penawaran->purchasing_order;
                        $jual->tgl_pembelian = Date::now();
                        if ($penawaran->biaya_pengiriman == null)
                        {
                            $penawaran->biaya_pengiriman = 0;
                        }
                        $jual->biaya_pengiriman = $penawaran->biaya_pengiriman;
                        $jual->subtotal = $penawaran->total_pembayaran;
                        $jual->created_by = Auth::user()->id;
                        $jual->save();

                        foreach ($group_item_penawaran as $item)
                        {
                            $group_item_jual = new GroupItemJualModel();

                            if ($item->produk_id != null)
                            {
                                // Cek Produk
                                $cek_produk = ProdukModel::where('produk.id', $item->produk_id)
                                    ->leftJoin('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
                                    ->leftJoin('brand_produk', 'brand_produk.id', '=', 'produk.brand_produk_id')
                                    ->leftJoin('tipe_produk', 'tipe_produk.id', '=', 'produk.tipe_produk_id')
                                    ->select('alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'produk.status_barang', 'produk.status_stok', 'produk.sku')
                                    ->first();

                                if ($cek_produk->status_barang == 2)
                                {
                                    if ($cek_produk->status_stok != 1)
                                    {
                                        DB::rollBack();
                                        return response()->json([
                                            'status' => 'error',
                                            'message' => "Stok Produk {$cek_produk->sku} - {$cek_produk->brand} - {$cek_produk->alat} - {$cek_produk->tipe} tidak ada!"
                                        ]);
                                    }

                                    // Update Produk Stok to 0
                                    $produk = ProdukModel::findOrFail($item->produk_id);
                                    $produk->status_stok = 0;
                                    $produk->save();

                                    $group_item_jual->produk_id = $item->produk_id;
                                    $group_item_jual->harga = $item->harga;
                                    $group_item_jual->total = $item->harga;
                                    $group_item_jual->jual_id = $jual->id;
                                    $group_item_jual->save();
                                }
                            }

                            if ($item->aksesoris_id != null)
                            {
                                $group_item_jual->aksesoris_id = $item->aksesoris_id;
                                $group_item_jual->qty_aksesoris = $item->qty_aksesoris;
                                $group_item_jual->harga = $item->harga;
                                $group_item_jual->total = $item->harga * $item->qty_aksesoris;

                                $aksesoris = AksesorisModel::findOrFail($item->aksesoris_id);

                                if ($item->qty_aksesoris > $aksesoris->jumlah_stok_jual)
                                {
                                    DB::rollBack();
                                    return response()->json([
                                        'status' => 'error',
                                        'message' => 'Stok Aksesoris ' . $aksesoris->nama_aksesoris . ' tidak mencukupi! (Sisa stok ' . $aksesoris->jumlah_stok_jual . ')',
                                    ]);
                                }

                                $aksesoris->jumlah_stok_jual = $aksesoris->jumlah_stok_jual - $item->qty_aksesoris;
                                $aksesoris->save();

                                $group_item_jual->jual_id = $jual->id;
                                $group_item_jual->save();
                            }
                        }

                        $log_data = [
                            'channel' => 'database',
                            'message' => 'User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id,
                            'level' => 'INFO',
                        ];

                        DB::table('logs')->insert($log_data);

                        DB::commit();

                        Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id);

                        return response()->json([
                            'tipe' => 2,
                            'status' => 'success',
                            'message' => 'Data Penawaran Berhasil Diubah'
                        ]);
                    }
                }

                if ($penawaran->tipe_penawaran == 3)
                {
                    $group_desc_jasa_penawaran = GroupDescJasaPenawaranModel::where('penawaran_id', $penawaran->id)->get();

                    // Create Transaksi Jasa

                    $jasa = new JasaModel();
                    $jasa->status_pkp = $request->status_pkp;
                    $jasa->penawaran_id = $penawaran->id;
                    $jasa->customer_id = $penawaran->customer_id;

                    if ($request->status_invoice == 2 || $request->status_proforma_invoice == 2)
                    {
                        $jasa->nomor_invoices_id = $nomor_invoices->id;
                    }
                    if ($request->status_proforma_invoice == 1)
                    {
                        $jasa->nomor_proforma_id = $nomor_proforma->id;
                    }

                    $jasa->tipe_jasa = 1;
                    $jasa->perihal = $penawaran->perihal;
                    $jasa->nomor_kontrak = $penawaran->nomor_kontrak;
                    $jasa->subtotal = $penawaran->total_pembayaran;
                    $jasa->created_by = Auth::user()->id;
                    $jasa->save();

                    foreach ($group_desc_jasa_penawaran as $g)
                    {
                        $group_desc_jasa = new GroupDescJasaModel();
                        $group_desc_jasa->jasa_id = $jasa->id;
                        $group_desc_jasa->kategori_desc_jasa_id = $g->kategori_desc_jasa_id;
                        $group_desc_jasa->deskripsi = $g->deskripsi;
                        $group_desc_jasa->jumlah = $g->jumlah;
                        $group_desc_jasa->jumlah_satuan = $g->jumlah_satuan;
                        $group_desc_jasa->waktu = $g->waktu;
                        $group_desc_jasa->waktu_satuan = $g->waktu_satuan;
                        $group_desc_jasa->harga_satuan = $g->harga_satuan;
                        $group_desc_jasa->total_harga = $g->total_harga;
                        $group_desc_jasa->save();
                    }

                    $log_data = [
                        'channel' => 'database',
                        'message' => 'User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id,
                        'level' => 'INFO',
                    ];

                    DB::table('logs')->insert($log_data);

                    DB::commit();

                    Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id);

                    return response()->json([
                        'tipe' => 3,
                        'status' => 'success',
                        'message' => 'Data Penawaran Berhasil Diubah'
                    ]);

                }
                if ($penawaran->tipe_penawaran == 4 || $penawaran->tipe_penawaran == 5)
                {
                    //
                    $service_kalibrasi = new ServiceKalibrasiModel();
                    $service_kalibrasi->penawaran_id = $penawaran->id;
                    $service_kalibrasi->status_pkp = $request->status_pkp;
                    $service_kalibrasi->customer_id = $penawaran->customer_id;
                    $service_kalibrasi->perihal = $penawaran->perihal;
                    $service_kalibrasi->tgl_masuk = Date::now();
                    // $service_kalibrasi->subtotal = $penawaran->total_pembayaran;
                    $service_kalibrasi->subtotal = 0;
                    $service_kalibrasi->created_by = Auth::user()->id;
                    // dd($penawaran->tipe_penawaran);
                    if ($penawaran->tipe_penawaran == 4)
                    {
                        $service_kalibrasi->status = 1;
                    }
                    else if ($penawaran->tipe_penawaran == 5)
                    {
                        $service_kalibrasi->status = 2;
                    }
                    // dd($service_kalibrasi->status);
                    $service_kalibrasi->save();

                    $log_data = [
                        'channel' => 'database',
                        'message' => 'User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id,
                        'level' => 'INFO',
                    ];

                    DB::table('logs')->insert($log_data);

                    DB::commit();

                    Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id);

                    return response()->json([
                        'tipe' => 3,
                        'status' => 'success',
                        'message' => 'Data Penawaran Berhasil Diubah'
                    ]);
                }
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Penawaran ID:'.$penawaran->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Penawaran Berhasil Diubah'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Penawaran: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Penawaran Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy_item(string $id)
    {
        //
        $group_item_penawaran = GroupItemPenawaranModel::findOrFail($id);

        $penawaran_id = $group_item_penawaran->penawaran_id;

        $group_item_penawaran->delete();

        $total_pembayaran = GroupItemPenawaranModel::where('penawaran_id', $penawaran_id)->sum('total');
        $penawaran = PenawaranModel::findOrFail($penawaran_id);
        $penawaran->total_pembayaran = $total_pembayaran;
        $penawaran->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Item Berhasil Dihapus',
        ]);

    }

    public function destroy_desc(string $id)
    {
        //
        $group_desc_jasa_penawaran = GroupDescJasaPenawaranModel::findOrFail($id);

        $penawaran_id = $group_desc_jasa_penawaran->penawaran_id;

        $group_desc_jasa_penawaran->delete();

        $total_pembayaran = GroupDescJasaPenawaranModel::where('penawaran_id', $penawaran_id)->sum('total_harga');
        $penawaran = PenawaranModel::findOrFail($penawaran_id);
        $penawaran->total_pembayaran = $total_pembayaran;
        $penawaran->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Deskripsi Berhasil Dihapus',
        ]);
    }

    public function destroy_item_service_kalibrasi(string $id)
    {
        //
        $group_item_penawaran_sk = GroupItemPenawaranSKModel::findOrFail($id);

        $penawaran_id = $group_item_penawaran_sk->penawaran_id;

        $group_item_penawaran_sk->delete();

        $total_pembayaran = GroupItemPenawaranSKModel::where('penawaran_id', $penawaran_id)->sum('harga');
        $penawaran = PenawaranModel::findOrFail($penawaran_id);
        $penawaran->total_pembayaran = $total_pembayaran;
        $penawaran->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Item Berhasil Dihapus',
        ]);
    }

    public function destroy_catatan(string $id)
    {
        //
        $catatan = GroupCatatanPenawaranModel::findOrFail($id);
        $catatan->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Catatan Berhasil Dihapus',
        ]);
    }

    public function destroy(string $id)
    {
        //
    }
}
