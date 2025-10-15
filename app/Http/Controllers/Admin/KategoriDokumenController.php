<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriDokumenModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class KategoriDokumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Kategori Dokumen';

        return view('admin.dokumen.kategori_dokumen.index', compact('title'));
    }

    public function data()
    {
        $kategori_dokumen = KategoriDokumenModel::get();

        return DataTables::of($kategori_dokumen)
        ->addIndexColumn()
        ->addColumn('aksi', function($kategori_dokumen) {
            return '<button type="button" class="btn btn-sm btn-primary btn-edit" data-id="'.$kategori_dokumen->id.'"> Edit </button>';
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
        $validator = Validator::make($request->all(), [
            'kategori' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->all()
            ]);
        }

        // Cek Kategori ada atau tidak
        $cek_kategori_dokumen = KategoriDokumenModel::whereRaw( 'LOWER(`kategori`) LIKE ?', [ $request->kategori ] )->first();

        if ($cek_kategori_dokumen) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori Dokumen sudah ada'
            ]);
        }

        DB::beginTransaction();

        try {
            $kategori_dokumen = new KategoriDokumenModel();
            $kategori_dokumen->kategori = $request->kategori;
            $kategori_dokumen->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Kategori Dokumen ID:'.$kategori_dokumen->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Kategori Dokumen ID:'.$kategori_dokumen->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Kategori Dokumen berhasil ditambahkan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Kategori Dokumen: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Kategori Dokumen Gagal Disimpan, Harap Hubungi Tim Kami.',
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

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $kategori_dokumen = KategoriDokumenModel::find($id);
        // dd($kategori_dokumen);

        return response()->json([
            'status' => 'success',
            'data' => $kategori_dokumen
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'kategori' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->all()
            ]);
        }

        // Cek Kategori ada atau tidak
        $cek_kategori_dokumen = KategoriDokumenModel::whereRaw( 'LOWER(`kategori`) LIKE ?', [ $request->kategori ] )
            ->where('id', '!=', $id)
            ->first();

        if ($cek_kategori_dokumen) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori Dokumen sudah ada'
            ]);
        }

        DB::beginTransaction();

        try {
            $kategori_dokumen = KategoriDokumenModel::find($id);
            $kategori_dokumen->kategori = $request->kategori;
            $kategori_dokumen->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Kategori Dokumen ID:'.$kategori_dokumen->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Kategori Dokumen ID:'.$kategori_dokumen->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Kategori Dokumen berhasil ditambahkan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Kategori Dokumen: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Kategori Dokumen Gagal Disimpan, Harap Hubungi Tim Kami.',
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
