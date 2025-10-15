<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ItemSuratPerjanjianSewaModel;
use App\Models\SuratPerjanjianSewaModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use NumberFormatter;
use Yajra\DataTables\DataTables;

class SuratPerjanjianSewaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $title = 'Surat Perjanjian';
        return view('admin.surat_perjanjian.index', compact('title'));
    }
    public function data()
    {
        $surat_perjanjian = SuratPerjanjianSewaModel::get();

        return DataTables::of($surat_perjanjian)
            ->addColumn('Aksi', function ($surat_perjanjian) {

                $html = '
                    <a href="' . route('surat-perjanjian.edit', ['surat_perjanjian' => $surat_perjanjian->id]) . '"
                        class="btn btn-sm btn-primary my-2" data-id="' . $surat_perjanjian->id . '"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                        <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                    </a>
                    <a href="' . route('surat-perjanjian.show', ['surat_perjanjian' => $surat_perjanjian->id]) . '"
                        class="btn btn-sm btn-danger my-2" data-id="' . $surat_perjanjian->id . '"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak Surat Perjanjian">
                        <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                    </a>
                ';

                return $html;
            })
            ->addColumn('no_transaksi', function ($surat_perjanjian) {
                $html = '<button type="button" class="btn btn-link btn-detail" data-id="' . $surat_perjanjian->id . '">' . $surat_perjanjian->no_surat . '</button>';
                return $html;
            })
            ->rawColumns(['Aksi', 'no_transaksi'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $title = 'Surat Perjanjian';
        return view('admin.surat_perjanjian.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make($request->all(), [
            'no_kontrak' => 'required',
            'pekerjaan' => 'required',
            'nama_perusahaan_penerima' => 'required',
            'nama_penerima' => 'required',
            'jabatan_penerima' => 'required',
            'alamat_penerima' => 'required',
            'no_telp_penerima' => 'required|numeric',
            'peralatan.*' => 'required',
            'merk.*' => 'required',
            'tipe.*' => 'required',
            'spesifikasi.*' => 'required',
            'tahun_pembuatan.*' => 'required|numeric',
            'jumlah.*' => 'required|numeric',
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
            $surat_perjanjian_sewa = new SuratPerjanjianSewaModel();
            $surat_perjanjian_sewa->no_kontrak = $request->no_kontrak;
            $surat_perjanjian_sewa->pekerjaan = $request->pekerjaan;
            $surat_perjanjian_sewa->nama_perusahaan_penerima = $request->nama_perusahaan_penerima;
            $surat_perjanjian_sewa->nama_penerima = $request->nama_penerima;
            $surat_perjanjian_sewa->jabatan_penerima = $request->jabatan_penerima;
            $surat_perjanjian_sewa->alamat_penerima = $request->alamat_penerima;
            $surat_perjanjian_sewa->no_telp_penerima = $request->no_telp_penerima;
            $surat_perjanjian_sewa->save();

            for ($i = 0; $i<count($request->peralatan); $i++)
            {
                $item_surat_perjanjian_sewa = new ItemSuratPerjanjianSewaModel();
                $item_surat_perjanjian_sewa->surat_perjanjian_sewa_id = $surat_perjanjian_sewa->id;
                $item_surat_perjanjian_sewa->peralatan = $request->peralatan[$i];
                $item_surat_perjanjian_sewa->merk = $request->merk[$i];
                $item_surat_perjanjian_sewa->tipe = $request->tipe[$i];
                $item_surat_perjanjian_sewa->spesifikasi = $request->spesifikasi[$i];
                $item_surat_perjanjian_sewa->tahun_pembuatan = $request->tahun_pembuatan[$i];
                $item_surat_perjanjian_sewa->jumlah = $request->jumlah[$i];
                $item_surat_perjanjian_sewa->save();
            }
            DB::commit();
        }

        catch (\Throwable $e) {
            DB::rollBack();

            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Surat Perjanjian Sewa: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Surat Perjanjian Sewa Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil ditambahkan'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $surat_perjanjian_sewa = SuratPerjanjianSewaModel::where('id', $id)->first();
        $item_surat_perjanjian_sewa = ItemSuratPerjanjianSewaModel::where('surat_perjanjian_sewa_id', $id)->get();

        Date::setLocale('id');
        $hari = Date::now()->format('l');
        $tanggal = Date::now()->format('d');
        $bulan = Date::now()->format('F');
        $tahun = Date::now()->format('Y');

        $tanggal_huruf = new NumberFormatter('id', NumberFormatter::SPELLOUT);
        $tahun_huruf = new NumberFormatter('id', NumberFormatter::SPELLOUT);

        $tanggal = ucwords($tanggal_huruf->format($tanggal));
        $tahun = ucwords($tahun_huruf->format($tahun));

        $tanggal_full_huruf = $hari . ', Tanggal ' . $tanggal . ' ' . $bulan . ' Tahun ' . $tahun;

        $tanggal_sekarang = Date::now()->format('d F Y');

        $title = str_replace('/', '_', $surat_perjanjian_sewa->no_surat);

        $pdf = PDF::loadView('admin.surat_perjanjian.cetak_surat_perjanjian', compact('title', 'tanggal_full_huruf', 'tanggal_sekarang', 'surat_perjanjian_sewa', 'item_surat_perjanjian_sewa'));

        $pdf->render();

        // dd($pdf->getCanvas()->get_page_number());
        // while ($pdf->getCanvas()->get_page_number() > 1) {
        //     // Add a top margin to the remaining pages
        //     // $pdf->getCanvas()->page_text(10, 10, ' ', null, 10, [0, 0, 0]);
        // }

        return $pdf->stream($title . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $title = 'Surat Perjanjian';
        $surat_perjanjian = SuratPerjanjianSewaModel::findOrFail($id);
        return view(
            'admin.surat_perjanjian.edit',
            compact(
                'title',
                'surat_perjanjian',
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'no_kontrak' => 'required',
            'pekerjaan' => 'required',
            'nama_perusahaan_penerima' => 'required',
            'nama_penerima' => 'required',
            'jabatan_penerima' => 'required',
            'alamat_penerima' => 'required',
            'no_telp_penerima' => 'required|numeric',
            'peralatan.*' => 'required',
            'merk.*' => 'required',
            'tipe.*' => 'required',
            'spesifikasi.*' => 'required',
            'tahun_pembuatan.*' => 'required|numeric',
            'jumlah.*' => 'required|numeric',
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

            $surat_perjanjian_sewa = SuratPerjanjianSewaModel::where('id', $id)->first();
            $surat_perjanjian_sewa->no_kontrak = $request->no_kontrak;
            $surat_perjanjian_sewa->pekerjaan = $request->pekerjaan;
            $surat_perjanjian_sewa->nama_perusahaan_penerima = $request->nama_perusahaan_penerima;
            $surat_perjanjian_sewa->nama_penerima = $request->nama_penerima;
            $surat_perjanjian_sewa->jabatan_penerima = $request->jabatan_penerima;
            $surat_perjanjian_sewa->alamat_penerima = $request->alamat_penerima;
            $surat_perjanjian_sewa->no_telp_penerima = $request->no_telp_penerima;
            $surat_perjanjian_sewa->save();

            for ($i=0; $i<count($request->peralatan); $i++)
            {
                if ($request->item_surat_perjanjian_sewa_id[$i] != null)
                {
                    $item_surat_perjanjian_sewa = ItemSuratPerjanjianSewaModel::where('id', $request->item_surat_perjanjian_sewa_id[$i])->first();
                }
                if ($request->item_surat_perjanjian_sewa_id[$i] == null)
                {
                    $item_surat_perjanjian_sewa = new ItemSuratPerjanjianSewaModel();
                    $item_surat_perjanjian_sewa->surat_perjanjian_sewa_id = $surat_perjanjian_sewa->id;
                }

                $item_surat_perjanjian_sewa->peralatan = $request->peralatan[$i];
                $item_surat_perjanjian_sewa->merk = $request->merk[$i];
                $item_surat_perjanjian_sewa->tipe = $request->tipe[$i];
                $item_surat_perjanjian_sewa->spesifikasi = $request->spesifikasi[$i];
                $item_surat_perjanjian_sewa->tahun_pembuatan = $request->tahun_pembuatan[$i];
                $item_surat_perjanjian_sewa->jumlah = $request->jumlah[$i];
                $item_surat_perjanjian_sewa->save();
            }
            DB::commit();
        }

        catch (\Throwable $e) {
            DB::rollBack();

            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Surat Perjanjian Sewa: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Surat Perjanjian Sewa Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil diubah'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy_item(string $id)
    {
        //
        $item_surat_perjanjian_sewa = ItemSuratPerjanjianSewaModel::where('id', $id)->first();
        $item_surat_perjanjian_sewa->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function destroy(string $id)
    {
        //
    }
}
