<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesorisModel;
use App\Models\JualModel;
use App\Models\KalibrasiProdukAutolevelModel;
use App\Models\KalibrasiProdukTheodoliteModel;
use App\Models\KalibrasiProdukTotalStationModel;
use App\Models\KelengkapanProdukModel;
use App\Models\PengeluaranProdukModel;
use App\Models\ProdukModel;
use App\Models\SewaModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use Yajra\DataTables\DataTables;

class DetailProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $id)
    {
        //
        $produk = ProdukModel::where('produk.id', $id)
            ->leftJoin('alat_produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', 'tipe_produk.id')
            ->select('produk.*', 'alat_produk.alat', 'tipe_produk.tipe')
            ->first();

        $title = 'Detail Data Produk ' . $produk->alat . ' ' . $produk->tipe .  ' - ' . $produk->serial_number;
        $title_2 = 'Daftar Transaksi Produk ' . $produk->alat . ' ' . $produk->tipe .  ' - ' . $produk->serial_number;
        $title_4 = 'Kelengkapan Alat ' . $produk->alat . ' ' . $produk->tipe .  ' - ' . $produk->serial_number;
        $title_3 = 'Kalibrasi Alat ' . $produk->alat . ' ' . $produk->tipe .  ' - ' . $produk->serial_number;

        if ($produk->status_barang == 1)
        {
            return view('admin.pembelian_aset.produk.detail_produk.index_sewa', compact('title', 'title_2', 'title_3', 'title_4', 'id', 'produk'));
        }
        if ($produk->status_barang == 2)
        {
            return view('admin.pembelian_aset.produk.detail_produk.index_jual', compact('title', 'title_2', 'title_3', 'title_4', 'id', 'produk'));
        }
    }

    public function data_riwayat_sewa(string $id)
    {
        //
        $sewa = SewaModel::leftJoin('group_item_sewa', 'group_item_sewa.sewa_id', '=', 'sewa.id')
            ->leftJoin('produk', 'produk.id', '=', 'group_item_sewa.produk_id')
            ->leftJoin('customer', 'customer.id', '=', 'sewa.customer_id')
            ->where('group_item_sewa.produk_id', $id)
            ->get();

        foreach ($sewa as $s)
        {
            Date::setLocale('id');
            $s->tgl_mulai_sewa = Date::parse($s->tgl_mulai_sewa)->format('d F Y');
            $s->tgl_selesai_sewa = Date::parse($s->tgl_selesai_sewa)->format('d F Y');
        }

        return DataTables::of($sewa)
            ->addIndexColumn()
            ->make(true);
    }

    public function data_riwayat_jual(string $id)
    {
        //
        $jual = JualModel::leftJoin('group_item_jual', 'group_item_jual.jual_id', '=', 'jual.id')
            ->leftJoin('produk', 'produk.id', '=', 'group_item_jual.produk_id')
            ->leftJoin('customer', 'customer.id', '=', 'jual.customer_id')
            ->where('group_item_jual.produk_id', $id)
            ->get();

        return DataTables::of($jual)
            ->addIndexColumn()
            ->make(true);
    }

    public function data_kalibrasi(string $id)
    {
        Date::setLocale('id');
        $produk = ProdukModel::where('produk.id', $id)
            ->join('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
            ->select('produk.*', 'alat_produk.alat')
            ->first();

        if ($produk->alat == 'Total Station Laser' || $produk->alat == 'Total Station Non Laser')
        {
            $kalibrasi_produk = KalibrasiProdukTotalStationModel::where('produk_id', $id)->get();
            foreach ($kalibrasi_produk as $k)
            {
                $k->tgl_kalibrasi = Date::parse($k->tgl_kalibrasi)->format('d F Y');
                $k->alat = $produk->alat;
            }
        }

        if ($produk->alat == 'Theodolite')
        {
            $kalibrasi_produk = KalibrasiProdukTheodoliteModel::where('produk_id', $id)->get();
            foreach ($kalibrasi_produk as $k)
            {
                $k->tgl_kalibrasi = Date::parse($k->tgl_kalibrasi)->format('d F Y');
                $k->alat = $produk->alat;
            }
        }

        if ($produk->alat == 'Autolevel')
        {
            $kalibrasi_produk = KalibrasiProdukAutolevelModel::where('produk_id', $id)->get();
            foreach ($kalibrasi_produk as $k)
            {
                $k->tgl_kalibrasi = Date::parse($k->tgl_kalibrasi)->format('d F Y');
                $k->alat = $produk->alat;
            }
        }

        return DataTables::of($kalibrasi_produk)
            ->addIndexColumn()
            ->addColumn('aksi', function ($kalibrasi_produk){
                $html = '
                <button type="button" class="btn btn-sm btn-primary btn-edit-kalibrasi"
                    data-value="'.$kalibrasi_produk->alat.'" data-id="'.$kalibrasi_produk->id.'"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                    <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                </button>';

                if ($kalibrasi_produk->alat == 'Total Station Laser' || $kalibrasi_produk->alat == 'Total Station Non Laser')
                {
                    $html .= '
                    <a href="'.route('produk.detail-produk.cetak_sertifikat_total_station', $kalibrasi_produk->id).'" target="_blank"
                        class="btn btn-sm btn-danger"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                        <i class="link-icon" height="19" width="19" data-feather="printer"></i>

                    </a>';
                }
                if ($kalibrasi_produk->alat == 'Theodolite')
                {
                    $html .= '
                    <a href="'.route('produk.detail-produk.cetak_sertifikat_theodolite', $kalibrasi_produk->id).'" target="_blank"
                        class="btn btn-sm btn-danger"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                        <i class="link-icon" height="19" width="19" data-feather="printer"></i>

                    </a>';
                }
                if ($kalibrasi_produk->alat == 'Autolevel')
                {
                    $html .= '
                    <a href="'.route('produk.detail-produk.cetak_sertifikat_autolevel', $kalibrasi_produk->id).'" target="_blank"
                        class="btn btn-sm btn-danger"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                        <i class="link-icon" height="19" width="19" data-feather="printer"></i>

                    </a>';
                }

                return $html;
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function data_kelengkapan(string $id)
    {
        $kelengkapan_produk = KelengkapanProdukModel::where('produk_id', $id)->get();

        foreach ($kelengkapan_produk as $kelengkapan) {
            $kelengkapan->nama_aksesoris = $kelengkapan->aksesoris->nama_aksesoris;
            $kelengkapan->keterangan = $kelengkapan->aksesoris->keterangan;
        }

        return DataTables::of($kelengkapan_produk)
            ->addIndexColumn()
            ->addColumn('aksi', function ($kelengkapan_produk){
                return '
                <button type="button" class="btn btn-sm btn-primary
                    btn-edit-kelengkapan" data-id="'.$kelengkapan_produk->id.'"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                    <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                </button>
                <button type="hapus" class="btn btn-sm btn-danger
                    btn-delete-kelengkapan" data-id="'.$kelengkapan_produk->id.'"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus">
                    <i class="link-icon" height="19" width="19" data-feather="trash"></i>

                </button>';
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function data_pengeluaran(string $id)
    {
        $pengeluaran_produk = PengeluaranProdukModel::leftJoin('produk', 'produk.id', '=', 'pengeluaran_produk.produk_id')
            ->where('produk.id', $id)
            ->select('pengeluaran_produk.*', 'produk.nama_barang')
            ->get();

        Date::setLocale('id');
        foreach ($pengeluaran_produk as $p)
        {
            $p->tgl_pengeluaran = Date::parse($p->tgl_pengeluaran)->format('d F Y');
            $p->nilai_pengeluaran = 'Rp. ' . number_format($p->nilai_pengeluaran, 0, ',', '.');
        }

        return DataTables::of($pengeluaran_produk)
        ->addIndexColumn()
        ->addColumn('aksi', function ($pengeluaran_produk){
            return '
            <button type="button" class="btn btn-sm btn-primary
                btn-edit-pengeluaran" data-id="'.$pengeluaran_produk->id.'"
                data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                <i class="link-icon" height="19" width="19" data-feather="edit"></i>
            </button>';
        })
        ->rawColumns(['aksi'])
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

    // Store data kalibrasi
    public function store_kalibrasi(Request $request, string $id)
    {
        // Cek Kategori Produk
        $produk = ProdukModel::where('produk.id', $id)
            ->join('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
            ->select('produk.*', 'alat_produk.alat')
            ->first();
        // dd($request->all());
        if ($produk->alat == 'Total Station Laser' || $produk->alat == 'Total Station Non Laser' || $produk->alat == 'Theodolite')
        {
            $validator = Validator::make($request->all(), [
                'tgl_kalibrasi' => 'required',
                'vertical_angle_before' => 'required',
                'vertical_angle_after' => 'required',
                'horizontal_angle_before' => 'required',
                'horizontal_angle_after' => 'required',
                // 'penyimpangan_vertical' => 'required',
                // 'ketidakpastian_vertical' => 'required',
                // 'penyimpangan_horizontal' => 'required',
                // 'ketidakpastian_horizontal' => 'required',
                // 'penyimpangan_edm' => 'required',
                // 'ketidakpastian_edm' => 'required',
            ]);
        }

        if ($produk->alat == 'Autolevel')
        {
            $validator = Validator::make($request->all(), [
                'tgl_kalibrasi' => 'required',
                'circular_bubble_standard' => 'required',
                'circular_bubble_before' => 'required',
                'circular_bubble_after' => 'required',
                'collimation_horizontal_standard' => 'required',
                'collimation_horizontal_before' => 'required',
                'collimation_horizontal_after' => 'required',
                'compensator_standard' => 'required',
                'compensator_before' => 'required',
                'compensator_after' => 'required',
                'deviation_angle_standard' => 'required',
                'deviation_angle_before' => 'required',
                'deviation_angle_after' => 'required',
                'uncertainty' => 'required',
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
            if ($produk->alat == 'Total Station Laser' || $produk->alat == 'Total Station Non Laser')
            {
                // Cek Nomor Kalibrasi
                $cek_nomor = KalibrasiProdukTotalStationModel::where('produk_id', $id)->orderBy('id', 'desc')->first();
                if ($cek_nomor == null)
                {
                    $nomor = 1;
                }

                else
                {
                    $nomor = $cek_nomor->nomor + 1;
                }

                $no_kalibrasi = str_pad($nomor, 3, '0', STR_PAD_LEFT);

                $tahun = Date::now()->format('Y');
                $bulan = Date::now()->format('m');
                if ($bulan == "01") $bulan = 'I';
                if ($bulan == "02") $bulan = 'II';
                if ($bulan == "03") $bulan = 'III';
                if ($bulan == "04") $bulan = 'IV';
                if ($bulan == "05") $bulan = 'V';
                if ($bulan == "06") $bulan = 'VI';
                if ($bulan == "07") $bulan = 'VII';
                if ($bulan == "08") $bulan = 'VIII';
                if ($bulan == "09") $bulan = 'IX';
                if ($bulan == "10") $bulan = 'X';
                if ($bulan == "11") $bulan = 'XI';
                if ($bulan == "12") $bulan = 'XII';

                $no_kalibrasi = $no_kalibrasi . '/SK/JSI/' . $bulan . '/' . $tahun;

                $kalibrasi = new KalibrasiProdukTotalStationModel();
                $kalibrasi->produk_id = $id;
                $kalibrasi->nomor = $nomor;
                $kalibrasi->no_kalibrasi = $no_kalibrasi;
                $kalibrasi->vertical_angle_before = $request->vertical_angle_before;
                $kalibrasi->vertical_angle_after = $request->vertical_angle_after;
                $kalibrasi->horizontal_angle_before = $request->horizontal_angle_before;
                $kalibrasi->horizontal_angle_after = $request->horizontal_angle_after;
                // $kalibrasi->penyimpangan_vertical = $request->penyimpangan_vertical;
                // $kalibrasi->ketidakpastian_vertical = $request->ketidakpastian_vertical;
                // $kalibrasi->penyimpangan_horizontal = $request->penyimpangan_horizontal;
                // $kalibrasi->ketidakpastian_horizontal = $request->ketidakpastian_horizontal;
                // $kalibrasi->penyimpangan_edm = $request->penyimpangan_edm;
                // $kalibrasi->ketidakpastian_edm = $request->ketidakpastian_edm;
                $kalibrasi->tgl_kalibrasi = $request->tgl_kalibrasi;
                $kalibrasi->save();
            }

            if ($produk->alat == 'Theodolite')
            {
                $cek_nomor = KalibrasiProdukTheodoliteModel::where('produk_id', $id)->orderBy('id', 'desc')->first();
                if ($cek_nomor == null)
                {
                    $nomor = 1;
                }

                else
                {
                    $nomor = $cek_nomor->nomor + 1;
                }

                $no_kalibrasi = str_pad($nomor, 3, '0', STR_PAD_LEFT);

                $tahun = Date::now()->format('Y');
                $bulan = Date::now()->format('m');
                if ($bulan == "01") $bulan = 'I';
                if ($bulan == "02") $bulan = 'II';
                if ($bulan == "03") $bulan = 'III';
                if ($bulan == "04") $bulan = 'IV';
                if ($bulan == "05") $bulan = 'V';
                if ($bulan == "06") $bulan = 'VI';
                if ($bulan == "07") $bulan = 'VII';
                if ($bulan == "08") $bulan = 'VIII';
                if ($bulan == "09") $bulan = 'IX';
                if ($bulan == "10") $bulan = 'X';
                if ($bulan == "11") $bulan = 'XI';
                if ($bulan == "12") $bulan = 'XII';

                $no_kalibrasi = $no_kalibrasi . '/SK/JSI/' . $bulan . '/' . $tahun;

                $kalibrasi = new KalibrasiProdukTheodoliteModel();
                $kalibrasi->produk_id = $id;
                $kalibrasi->nomor = $nomor;
                $kalibrasi->no_kalibrasi = $no_kalibrasi;
                $kalibrasi->vertical_angle_before = $request->vertical_angle_before;
                $kalibrasi->vertical_angle_after = $request->vertical_angle_after;
                $kalibrasi->horizontal_angle_before = $request->horizontal_angle_before;
                $kalibrasi->horizontal_angle_after = $request->horizontal_angle_after;
                // $kalibrasi->penyimpangan_vertical = $request->penyimpangan_vertical;
                // $kalibrasi->ketidakpastian_vertical = $request->ketidakpastian_vertical;
                // $kalibrasi->penyimpangan_horizontal = $request->penyimpangan_horizontal;
                // $kalibrasi->ketidakpastian_horizontal = $request->ketidakpastian_horizontal;
                // $kalibrasi->penyimpangan_edm = $request->penyimpangan_edm;
                // $kalibrasi->ketidakpastian_edm = $request->ketidakpastian_edm;
                $kalibrasi->tgl_kalibrasi = $request->tgl_kalibrasi;
                $kalibrasi->save();
            }

            if ($produk->alat == 'Autolevel')
            {
                $cek_nomor = KalibrasiProdukAutolevelModel::where('produk_id', $id)->orderBy('id', 'desc')->first();
                if ($cek_nomor == null)
                {
                    $nomor = 1;
                }

                else
                {
                    $nomor = $cek_nomor->nomor + 1;
                }

                $no_kalibrasi = str_pad($nomor, 3, '0', STR_PAD_LEFT);
                $tahun = Date::now()->format('Y');
                $bulan = Date::now()->format('m');
                if ($bulan == "01") $bulan = 'I';
                if ($bulan == "02") $bulan = 'II';
                if ($bulan == "03") $bulan = 'III';
                if ($bulan == "04") $bulan = 'IV';
                if ($bulan == "05") $bulan = 'V';
                if ($bulan == "06") $bulan = 'VI';
                if ($bulan == "07") $bulan = 'VII';
                if ($bulan == "08") $bulan = 'VIII';
                if ($bulan == "09") $bulan = 'IX';
                if ($bulan == "10") $bulan = 'X';
                if ($bulan == "11") $bulan = 'XI';
                if ($bulan == "12") $bulan = 'XII';

                $no_kalibrasi = $no_kalibrasi . '/SK/JSI/' . $bulan . '/' . $tahun;

                $kalibrasi = new KalibrasiProdukAutolevelModel();
                $kalibrasi->produk_id = $id;
                $kalibrasi->nomor = $nomor;
                $kalibrasi->no_kalibrasi = $no_kalibrasi;

                $kalibrasi->circular_bubble_standard = $request->circular_bubble_standard;
                $kalibrasi->circular_bubble_before = $request->circular_bubble_before;
                $kalibrasi->circular_bubble_after = $request->circular_bubble_after;

                $kalibrasi->collimation_horizontal_standard = $request->collimation_horizontal_standard;
                $kalibrasi->collimation_horizontal_before = $request->collimation_horizontal_before;
                $kalibrasi->collimation_horizontal_after = $request->collimation_horizontal_after;

                $kalibrasi->compensator_standard = $request->compensator_standard;
                $kalibrasi->compensator_before = $request->compensator_before;
                $kalibrasi->compensator_after = $request->compensator_after;

                $kalibrasi->deviation_angle_standard = $request->deviation_angle_standard;
                $kalibrasi->deviation_angle_before = $request->deviation_angle_before;
                $kalibrasi->deviation_angle_after = $request->deviation_angle_after;

                $kalibrasi->uncertainty = $request->uncertainty;
                $kalibrasi->tgl_kalibrasi = $request->tgl_kalibrasi;
                $kalibrasi->save();
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Kalibrasi Produk, Produk ID: '.$produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Kalibrasi Produk, Produk ID: '.$produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Kalibrasi Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Kalibrasi Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    // Store data kelengkapan
    public function store_kelengkapan(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'aksesoris_id' => 'required',
            'jumlah_stok' => 'required',
            'update_stok' => 'required',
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
            $kelengkapan_produk = new KelengkapanProdukModel();
            $kelengkapan_produk->produk_id = $id;
            $kelengkapan_produk->aksesoris_id = $request->aksesoris_id;
            $kelengkapan_produk->jumlah_stok = $request->jumlah_stok;
            $kelengkapan_produk->save();

            if ($request->update_stok == 1) {
                $produk = ProdukModel::find($request->produk_id);
                $aksesoris = AksesorisModel::find($request->aksesoris_id);

                // Update Stok Sewa
                if ($produk->status_barang == 1) {
                    $aksesoris->jumlah_stok_sewa += $request->jumlah_stok;
                }
                // Jual
                else if ($produk->status_barang == 2) {
                    $aksesoris->jumlah_stok_jual += $request->jumlah_stok;
                }
                $aksesoris->save();
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Kelengkapan Produk ID:'.$kelengkapan_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Kelengkapan Produk ID:'.$kelengkapan_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil ditambahkan'
            ]);
        }

        catch (\Throwable $e) {
            dd($e);
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Kelengkapan Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Kelengkapan Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    // Store data pengeluaran
    public function store_pengeluaran(Request $request, string $id)
    {
        //
        // dump($request->all());
        $validator = Validator::make($request->all(), [
            'keterangan' => 'required',
            'tgl_pengeluaran' => 'required|date',
            'nilai_pengeluaran' => 'required',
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
            $pengeluaran_produk = new PengeluaranProdukModel();
            $pengeluaran_produk->produk_id = $id;
            $pengeluaran_produk->keterangan = $request->keterangan;
            $pengeluaran_produk->tgl_pengeluaran = $request->tgl_pengeluaran;
            $pengeluaran_produk->nilai_pengeluaran = str_replace('.', '', $request->nilai_pengeluaran);
            $pengeluaran_produk->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Pengeluaran Produk ID:'.$pengeluaran_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Pengeluaran Produk ID:'.$pengeluaran_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollback();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Pengeluaran Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Pengeluaran Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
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

    // Cetak Sertifikat Total Station
    public function cetak_sertifikat_total_station(string $id)
    {
        //
        $kalibrasi = KalibrasiProdukTotalStationModel::where('kalibrasi_produk_total_station.id', $id)
            ->leftJoin('produk', 'produk.id', '=', 'kalibrasi_produk_total_station.produk_id')
            ->leftJoin('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
            ->leftJoin('tipe_produk', 'tipe_produk.id', '=', 'produk.tipe_produk_id')
            ->leftJoin('brand_produk', 'brand_produk.id', '=', 'produk.brand_produk_id')
            ->first();

        // Add 180 days from tgl_kalibrasi
        $kalibrasi->tgl_kalibrasi_ulang = Date::parse($kalibrasi->tgl_kalibrasi)->addDays(180)->format('d F Y');
        $kalibrasi->tgl_diterbitkan = Date::now()->format('d F Y');

        $no_kalibrasi = str_replace('/', '_', $kalibrasi->no_kalibrasi);
        // $kalibrasi->no_kalibrasi = str_replace('/', '_', $kalibrasi->no_kalibrasi);

        Date::setLocale('id');
        $kalibrasi->tgl_kalibrasi = Date::parse($kalibrasi->tgl_kalibrasi)->format('d F Y');

        $pdf = PDF::loadView('admin.pembelian_aset.produk.detail_produk.sertifikat_total_station', compact('kalibrasi'));
        return $pdf->stream($kalibrasi->nama_barang . ' - ' . $no_kalibrasi . '.pdf');
    }

    // Cetak Sertifikat Theodolite
    public function cetak_sertifikat_theodolite(string $id)
    {
        //
        $kalibrasi = KalibrasiProdukTheodoliteModel::where('kalibrasi_produk_theodolite.id', $id)
            ->leftJoin('produk', 'produk.id', '=', 'kalibrasi_produk_theodolite.produk_id')
            ->leftJoin('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
            ->leftJoin('tipe_produk', 'tipe_produk.id', '=', 'produk.tipe_produk_id')
            ->leftJoin('brand_produk', 'brand_produk.id', '=', 'produk.brand_produk_id')
            ->first();

        // Add 180 days from tgl_kalibrasi
        $kalibrasi->tgl_kalibrasi_ulang = Date::parse($kalibrasi->tgl_kalibrasi)->addDays(180)->format('d F Y');
        $kalibrasi->tgl_diterbitkan = Date::now()->format('d F Y');

        $no_kalibrasi = str_replace('/', '_', $kalibrasi->no_kalibrasi);
        // $kalibrasi->no_kalibrasi = str_replace('/', '_', $kalibrasi->no_kalibrasi);

        Date::setLocale('id');
        $kalibrasi->tgl_kalibrasi = Date::parse($kalibrasi->tgl_kalibrasi)->format('d F Y');

        $pdf = PDF::loadView('admin.pembelian_aset.produk.detail_produk.sertifikat_theodolite', compact('kalibrasi'));
        return $pdf->stream($kalibrasi->nama_barang . ' - ' . $no_kalibrasi . '.pdf');
    }

    // Cetak Sertifikat Autolevel
    public function cetak_sertifikat_autolevel(string $id)
    {
        //
        $kalibrasi = KalibrasiProdukAutolevelModel::where('kalibrasi_produk_autolevel.id', $id)
        ->leftJoin('produk', 'produk.id', '=', 'kalibrasi_produk_autolevel.produk_id')
        ->leftJoin('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
        ->leftJoin('tipe_produk', 'tipe_produk.id', '=', 'produk.tipe_produk_id')
        ->leftJoin('brand_produk', 'brand_produk.id', '=', 'produk.brand_produk_id')
        ->first();

        // Add 180 days from tgl_kalibrasi
        $kalibrasi->tgl_kalibrasi_ulang = Date::parse($kalibrasi->tgl_kalibrasi)->addDays(180)->format('d F Y');
        $kalibrasi->tgl_diterbitkan = Date::now()->format('d F Y');

        $no_kalibrasi = str_replace('/', '_', $kalibrasi->no_kalibrasi);
        // $kalibrasi->no_kalibrasi = str_replace('/', '_', $kalibrasi->no_kalibrasi);

        Date::setLocale('id');
        $kalibrasi->tgl_kalibrasi = Date::parse($kalibrasi->tgl_kalibrasi)->format('d F Y');

        $pdf = PDF::loadView('admin.pembelian_aset.produk.detail_produk.sertifikat_autolevel', compact('kalibrasi'));
        return $pdf->stream($kalibrasi->nama_barang . ' - ' . $no_kalibrasi . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    public function edit_kalibrasi(Request $request, string $id)
    {
        //
        if ($request->alat_produk == 'Total Station Laser' || $request->alat_produk == 'Total Station Non Laser')
        {
            $kalibrasi = KalibrasiProdukTotalStationModel::where('id', $id)->first();
            $kalibrasi->alat_produk = $request->alat_produk;
        }
        if ($request->alat_produk == 'Theodolite')
        {
            $kalibrasi = KalibrasiProdukTheodoliteModel::where('id', $id)->first();
            $kalibrasi->alat_produk = $request->alat_produk;
        }
        if ($request->alat_produk == 'Autolevel')
        {
            $kalibrasi = KalibrasiProdukAutolevelModel::where('id', $id)->first();
            $kalibrasi->alat_produk = $request->alat_produk;
        }

        return response()->json([
            'status' => 'success',
            'kalibrasi' => $kalibrasi
        ]);
    }

    public function edit_pengeluaran(string $id)
    {
        //
        $pengeluaran_produk = PengeluaranProdukModel::where('id', $id)->first();
        return response()->json([
            'status' => 'success',
            'pengeluaran' => $pengeluaran_produk
        ]);
    }

    public function edit_kelengkapan(string $id)
    {
        //
        $kelengkapan_produk = KelengkapanProdukModel::where('id', $id)->first();
        $kelengkapan_produk->nama_aksesoris = $kelengkapan_produk->aksesoris->nama_aksesoris;
        return response()->json([
            'status' => 'success',
            'kelengkapan_produk' => $kelengkapan_produk
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    public function update_kalibrasi (Request $request, string $id)
    {
        //
        if ($request->alat_produk == 'Total Station Laser' || $request->alat_produk == 'Total Station Non Laser' || $request->alat_produk == 'Theodolite')
        {
            $validator = Validator::make($request->all(), [
                'tgl_kalibrasi' => 'required',
                'vertical_angle_before' => 'required',
                'vertical_angle_after' => 'required',
                'horizontal_angle_before' => 'required',
                'horizontal_angle_after' => 'required',
                // 'penyimpangan_vertical' => 'required',
                // 'ketidakpastian_vertical' => 'required',
                // 'penyimpangan_horizontal' => 'required',
                // 'ketidakpastian_horizontal' => 'required',
                // 'penyimpangan_edm' => 'required',
                // 'ketidakpastian_edm' => 'required',
            ]);
        }

        if ($request->alat_produk == 'Autolevel')
        {
            $validator = Validator::make($request->all(), [
                'tgl_kalibrasi' => 'required',
                'circular_bubble_standard' => 'required',
                'circular_bubble_before' => 'required',
                'circular_bubble_after' => 'required',
                'collimation_horizontal_standard' => 'required',
                'collimation_horizontal_before' => 'required',
                'collimation_horizontal_after' => 'required',
                'compensator_standard' => 'required',
                'compensator_before' => 'required',
                'compensator_after' => 'required',
                'deviation_angle_standard' => 'required',
                'deviation_angle_before' => 'required',
                'deviation_angle_after' => 'required',
                'uncertainty' => 'required',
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
            if ($request->alat_produk == 'Total Station Laser' || $request->alat_produk == 'Total Station Non Laser')
            {
                $kalibrasi = KalibrasiProdukTotalStationModel::where('id', $id)->first();
                $kalibrasi->vertical_angle_before = $request->vertical_angle_before;
                $kalibrasi->vertical_angle_after = $request->vertical_angle_after;
                $kalibrasi->horizontal_angle_before = $request->horizontal_angle_before;
                $kalibrasi->horizontal_angle_after = $request->horizontal_angle_after;
                // $kalibrasi->penyimpangan_vertical = $request->penyimpangan_vertical;
                // $kalibrasi->ketidakpastian_vertical = $request->ketidakpastian_vertical;
                // $kalibrasi->penyimpangan_horizontal = $request->penyimpangan_horizontal;
                // $kalibrasi->ketidakpastian_horizontal = $request->ketidakpastian_horizontal;
                // $kalibrasi->penyimpangan_edm = $request->penyimpangan_edm;
                // $kalibrasi->ketidakpastian_edm = $request->ketidakpastian_edm;
                $kalibrasi->tgl_kalibrasi = $request->tgl_kalibrasi;
                $kalibrasi->save();
            }

            if ($request->alat_produk == 'Theodolite')
            {
                $kalibrasi = KalibrasiProdukTheodoliteModel::where('id', $id)->first();
                $kalibrasi->vertical_angle_before = $request->vertical_angle_before;
                $kalibrasi->vertical_angle_after = $request->vertical_angle_after;
                $kalibrasi->horizontal_angle_before = $request->horizontal_angle_before;
                $kalibrasi->horizontal_angle_after = $request->horizontal_angle_after;
                // $kalibrasi->penyimpangan_vertical = $request->penyimpangan_vertical;
                // $kalibrasi->ketidakpastian_vertical = $request->ketidakpastian_vertical;
                // $kalibrasi->penyimpangan_horizontal = $request->penyimpangan_horizontal;
                // $kalibrasi->ketidakpastian_horizontal = $request->ketidakpastian_horizontal;
                // $kalibrasi->penyimpangan_edm = $request->penyimpangan_edm;
                // $kalibrasi->ketidakpastian_edm = $request->ketidakpastian_edm;
                $kalibrasi->tgl_kalibrasi = $request->tgl_kalibrasi;
                $kalibrasi->save();
            }

            if ($request->alat_produk == 'Autolevel')
            {
                $kalibrasi = KalibrasiProdukAutolevelModel::where('id', $id)->first();
                $kalibrasi->circular_bubble_standard = $request->circular_bubble_standard;
                $kalibrasi->circular_bubble_before = $request->circular_bubble_before;
                $kalibrasi->circular_bubble_after = $request->circular_bubble_after;

                $kalibrasi->collimation_horizontal_standard = $request->collimation_horizontal_standard;
                $kalibrasi->collimation_horizontal_before = $request->collimation_horizontal_before;
                $kalibrasi->collimation_horizontal_after = $request->collimation_horizontal_after;

                $kalibrasi->compensator_standard = $request->compensator_standard;
                $kalibrasi->compensator_before = $request->compensator_before;
                $kalibrasi->compensator_after = $request->compensator_after;

                $kalibrasi->deviation_angle_standard = $request->deviation_angle_standard;
                $kalibrasi->deviation_angle_before = $request->deviation_angle_before;
                $kalibrasi->deviation_angle_after = $request->deviation_angle_after;

                $kalibrasi->uncertainty = $request->uncertainty;
                $kalibrasi->tgl_kalibrasi = $request->tgl_kalibrasi;
                $kalibrasi->save();
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Kalibrasi Produk' . $request->alat_produk . ' , ID: '.$id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Kalibrasi Produk' . $request->alat_produk . ' , ID: '.$id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Kalibrasi Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Kalibrasi Produk Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    public function update_pengeluaran (Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            // 'produk_id' => 'required',
            'keterangan' => 'required',
            'tgl_pengeluaran' => 'required|date',
            'nilai_pengeluaran' => 'required|numeric',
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
            $pengeluaran_produk = PengeluaranProdukModel::findOrFail($id);
            $pengeluaran_produk->keterangan = $request->keterangan;
            $pengeluaran_produk->tgl_pengeluaran = $request->tgl_pengeluaran;
            $pengeluaran_produk->nilai_pengeluaran = str_replace('.', '', $request->nilai_pengeluaran);
            $pengeluaran_produk->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Pengeluaran Produk ID:'.$pengeluaran_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Pengeluaran Produk ID:'.$pengeluaran_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollback();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Pengeluaran Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Pengeluaran Produk Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    public function update_kelengkapan (Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'aksesoris_id' => 'required',
            'jumlah_stok' => 'required',
            'update_stok' => 'required',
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
            $kelengkapan_produk = KelengkapanProdukModel::where('id', $id)->first();
            $kelengkapan_produk->jumlah_stok = $request->jumlah_stok;
            $kelengkapan_produk->save();

            if ($request->update_stok == 1)
            {
                $produk = ProdukModel::find($kelengkapan_produk->produk_id);
                $aksesoris = AksesorisModel::find($kelengkapan_produk->aksesoris_id);

                // Update stok sewa
                if ($produk->status_barang == 1) {
                    $aksesoris->jumlah_stok_sewa += $request->jumlah_stok;
                }

                // Update stok jual
                else if ($produk->status_barang == 2) {
                    $aksesoris->jumlah_stok_jual += $request->jumlah_stok;
                }

                $aksesoris->save();
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Kelengkapan Produk ID:'.$kelengkapan_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Kelengkapan Produk ID:'.$kelengkapan_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diubah'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Kelengkapan Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Kelengkapan Produk Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy_kelengkapan(string $id)
    {
        //
        DB::beginTransaction();

        try {
            $kelengkapan_produk = KelengkapanProdukModel::findOrFail($id);
            $kelengkapan_produk->delete();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Delete Kelengkapan Produk ID:'.$kelengkapan_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Delete Kelengkapan Produk ID:'.$kelengkapan_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil dihapus'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Delete Kelengkapan Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Kelengkapan Produk Gagal Dihapus, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    public function destroy(string $id)
    {
        //
    }
}
