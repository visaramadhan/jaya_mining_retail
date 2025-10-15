<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupItemSuratTugasJasaModel;
use App\Models\SuratTugasJasaModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use Yajra\DataTables\DataTables;

class SuratTugasJasaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $title = 'Surat Tugas Jasa';
        return view('admin.layanan.jasa.surat_tugas.index', compact('title'));
    }

    public function data()
    {
        $surat_tugas_jasa = SuratTugasJasaModel::get();
        return DataTables::of($surat_tugas_jasa)
            ->addColumn('Aksi', function($surat_tugas_jasa) {
                //
                $html = '
                    <a href="' . route('jasa.surat-tugas.edit', $surat_tugas_jasa->id) . '"
                        class="btn btn-sm btn-primary my-2" data-id="' . $surat_tugas_jasa->id . '"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                        <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                    </a>
                    <a href="' . route('jasa.surat-tugas.show', $surat_tugas_jasa->id) . '"
                        class="btn btn-sm btn-danger my-2" data-id="' . $surat_tugas_jasa->id . '"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak Surat Perjanjian">
                        <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                    </a>
                ';

                return $html;
            })
            ->rawColumns(['Aksi'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $title = 'Tambah Surat Tugas Jasa';
        return view('admin.layanan.jasa.surat_tugas.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make($request->all(), [
            'nama_perusahaan' => 'required',
            'deskripsi' => 'required',
            'nama.*' => 'required',
            'jabatan.*' => 'required',
            'bagian.*' => 'required',
        ]);

        if ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        DB::beginTransaction();

        try {

            $surat_tugas_jasa = new SuratTugasJasaModel();
            $surat_tugas_jasa->nama_perusahaan = $request->nama_perusahaan;
            $surat_tugas_jasa->deskripsi = $request->deskripsi;
            $surat_tugas_jasa->save();

            for ($i = 0; $i < count($request->nama); $i++) {
                $group_item_surat_tugas_jasa = new GroupItemSuratTugasJasaModel();
                $group_item_surat_tugas_jasa->surat_tugas_jasa_id = $surat_tugas_jasa->id;
                $group_item_surat_tugas_jasa->urutan = $i+1;
                $group_item_surat_tugas_jasa->nama = $request->nama[$i];
                $group_item_surat_tugas_jasa->jabatan = $request->jabatan[$i];
                $group_item_surat_tugas_jasa->bagian = $request->bagian[$i];
                $group_item_surat_tugas_jasa->save();
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Surat Tugas Jasa ID:' . $surat_tugas_jasa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Surat Tugas Jasa ID:' . $surat_tugas_jasa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Surat Tugas Berhasil Ditambah',
                'redirect' => route('jasa.surat-tugas.index'),
            ]);
        }

        catch (\Throwable $e) {
            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Surat Tugas : ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Surat Tugas Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $surat_tugas_jasa = SuratTugasJasaModel::find($id);
        $group_item_surat_tugas_jasa = GroupItemSuratTugasJasaModel::where('surat_tugas_jasa_id', $id)->orderBy('urutan', 'asc')->get();

        Date::setLocale('id');
        $surat_tugas_jasa->tgl_dibuat = Date::parse($surat_tugas_jasa->created_at)->format('d F Y');
        $title = $surat_tugas_jasa->no_surat;

        $pdf = PDF::loadView('admin.layanan.jasa.surat_tugas.cetak_surat_tugas', compact('title', 'surat_tugas_jasa', 'group_item_surat_tugas_jasa'));
        // dd($pdf);
        return $pdf->stream($title . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $title = 'Edit Surat Tugas Jasa';
        $surat_tugas_jasa = SuratTugasJasaModel::find($id);
        $group_item_surat_tugas_jasa = GroupItemSuratTugasJasaModel::where('surat_tugas_jasa_id', $id)->get();

        return view('admin.layanan.jasa.surat_tugas.edit', compact('id', 'title', 'surat_tugas_jasa', 'group_item_surat_tugas_jasa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'nama_perusahaan' => 'required',
            'deskripsi' => 'required',
            'nama.*' => 'required',
            'jabatan.*' => 'required',
            'bagian.*' => 'required',
        ]);

        if ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        DB::beginTransaction();

        try {

            $surat_tugas_jasa = SuratTugasJasaModel::find($id);
            $surat_tugas_jasa->nama_perusahaan = $request->nama_perusahaan;
            $surat_tugas_jasa->deskripsi = $request->deskripsi;
            $surat_tugas_jasa->save();

            // Compare item surat tugas jasa
            $group_item_surat_tugas_jasa_old = GroupItemSuratTugasJasaModel::where('surat_tugas_jasa_id', $id)->get()->pluck('id');
            $group_item_surat_tugas_jasa = collect($request->group_item_surat_tugas_jasa_id);
            $delete_item = $group_item_surat_tugas_jasa_old->diff($group_item_surat_tugas_jasa);
            if ($delete_item->count() > 0) {
                GroupItemSuratTugasJasaModel::whereIn('id', $delete_item)->delete();
            }

            // dd($request->all());
            for ($i = 0; $i < count($request->nama); $i++) {

                if ($request->group_item_surat_tugas_jasa_id[$i] == null)
                {
                    $group_item_surat_tugas_jasa = new GroupItemSuratTugasJasaModel();
                    $group_item_surat_tugas_jasa->surat_tugas_jasa_id = $surat_tugas_jasa->id;
                }
                else
                {
                    $group_item_surat_tugas_jasa = GroupItemSuratTugasJasaModel::where('id', $request->group_item_surat_tugas_jasa_id[$i])->first();
                    // dd($group_item_surat_tugas_jasa);
                }
                $group_item_surat_tugas_jasa->urutan = $i+1;
                $group_item_surat_tugas_jasa->nama = $request->nama[$i];
                $group_item_surat_tugas_jasa->jabatan = $request->jabatan[$i];
                $group_item_surat_tugas_jasa->bagian = $request->bagian[$i];
                $group_item_surat_tugas_jasa->save();
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Surat Tugas Jasa ID:' . $surat_tugas_jasa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Surat Tugas Jasa ID:' . $surat_tugas_jasa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Surat Tugas Berhasil Diubah',
                'redirect' => route('jasa.surat-tugas.index'),
            ]);
        }

        catch (\Throwable $e) {
            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Surat Tugas : ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Surat Tugas Gagal Diubah, Harap Hubungi Tim Kami.',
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
