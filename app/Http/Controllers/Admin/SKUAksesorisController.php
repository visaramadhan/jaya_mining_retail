<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesorisModel;
use App\Models\FotoAksesorisModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class SKUAksesorisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $title = 'SKU Aksesoris';
        return view('admin.pembelian_aset.sku_aksesoris.index', compact('title'));
    }

    public function data()
    {
        $aksesoris = AksesorisModel::leftJoin('users as users_created_by', 'aksesoris.created_by', 'users_created_by.id')
        ->leftJoin('users as users_updated_by', 'aksesoris.updated_by', 'users_updated_by.id')
        ->select('aksesoris.*', 'users_created_by.name as created_by', 'users_updated_by.name as updated_by')
        ->where('aksesoris.status_aktif', '=', 1)
        ->get();

        return DataTables::of($aksesoris)
        ->addIndexColumn()
        ->addColumn('aksi', function ($aksesoris) {
            return '
            <button type="button" class="btn btn-sm btn-primary btn-edit" data-id="'.$aksesoris->id.'"> Edit </button>
            <button type="button" class="btn btn-sm btn-danger btn-hapus" data-id="'.$aksesoris->id.'"> Hapus </button>';
        })
        ->addColumn('sku', function ($aksesoris) {
            return ' <a href="'. route('pembelian-aksesoris.show', $aksesoris->id) .'" target="_blank">'.$aksesoris->sku.'</a>';
            // return ' <a href="#" target="_blank">'.$aksesoris->nama_aksesoris.'</a>';
        })
        ->rawColumns(['aksi', 'sku'])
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
            'sku' => 'required|string|max:255',
            'nama_aksesoris' => 'required|string|max:255',
            'keterangan' => 'string|nullable',
            'images.*' => 'image|nullable|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        // Cek SKU
        $cek_sku_aksesoris = AksesorisModel::where('sku', $request->sku)->first();
        if ($cek_sku_aksesoris != null)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'SKU sudah ada'
            ]);
        }

        // Cek Aksesoris
        $cek_aksesoris = AksesorisModel::where('nama_aksesoris', $request->nama_aksesoris)->where('keterangan', $request->keterangan)->first();
        if ($cek_aksesoris != null)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Aksesoris sudah ada'
            ]);
        }

        DB::beginTransaction();

        try {
            $aksesoris = new AksesorisModel();
            $aksesoris->sku = $request->sku;
            $aksesoris->nama_aksesoris = $request->nama_aksesoris;
            $aksesoris->keterangan = $request->keterangan;
            $aksesoris->created_by = auth()->user()->id;
            $aksesoris->save();

            if ($request->images != null)
            {
                if (count($request->images) != 0)
                {
                    foreach ($request->images as $images)
                    {
                        $nomor =  FotoAksesorisModel::orderBy('nomor', 'desc')->first();
                        if ($nomor == null)
                        {
                            $nomor = 1;
                        }
                        else
                        {
                            $nomor = $nomor->nomor + 1;
                        }
                        $nama_file = $aksesoris->id . '_' . $aksesoris->sku . '_' . $nomor . '.' . $images->getClientOriginalExtension();
                        Storage::disk('foto_aksesoris')->put($nama_file, file_get_contents($images));

                        $foto_aksesoris = new FotoAksesorisModel();
                        $foto_aksesoris->aksesoris_id = $aksesoris->id;
                        $foto_aksesoris->nomor = $nomor;
                        $foto_aksesoris->nama_file = $nama_file;
                        $foto_aksesoris->save();
                    }
                }
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Create Aksesoris: ' . $aksesoris->nama_aksesoris,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Create Aksesoris ' . $aksesoris->nama_aksesoris);

            return response()->json([
                'status' => 'success',
                'message' => 'Aksesoris berhasil ditambahkan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Tipe Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Tipe Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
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
        $aksesoris = AksesorisModel::find($id);
        $foto_aksesoris = FotoAksesorisModel::where('aksesoris_id', $id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $aksesoris,
            'foto_aksesoris' => $foto_aksesoris
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'sku' => 'required|string|max:255',
            'nama_aksesoris' => 'required|string|max:255',
            'keterangan' => 'string|nullable',
            'images.*' => 'image|nullable|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        // Cek SKU
        $cek_sku_aksesoris = AksesorisModel::where('sku', $request->sku)->where('id', '!=', $id)->first();
        if ($cek_sku_aksesoris != null)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'SKU sudah ada'
            ]);
        }

        // Cek Aksesoris
        $cek_aksesoris = AksesorisModel::where('nama_aksesoris', $request->nama_aksesoris)->where('keterangan', $request->keterangan)->where('id', '!=', $id)->first();
        if ($cek_aksesoris != null)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Aksesoris sudah ada'
            ]);
        }

        DB::beginTransaction();

        try {
            $aksesoris = AksesorisModel::find($id);
            $aksesoris->sku = $request->sku;
            $aksesoris->nama_aksesoris = $request->nama_aksesoris;
            $aksesoris->keterangan = $request->keterangan;
            $aksesoris->updated_by = auth()->user()->id;
            $aksesoris->save();

            if ($request->images != null)
            {
                if (count($request->images) != 0)
                {
                    foreach ($request->images as $images)
                    {
                        $nomor =  FotoAksesorisModel::orderBy('nomor', 'desc')->first();
                        if ($nomor == null)
                        {
                            $nomor = 1;
                        }
                        else
                        {
                            $nomor = $nomor->nomor + 1;
                        }
                        $nama_file = $aksesoris->id . '_' . $aksesoris->sku . '_' . $nomor . '.' . $images->getClientOriginalExtension();
                        Storage::disk('foto_aksesoris')->put($nama_file, file_get_contents($images));

                        $foto_aksesoris = new FotoAksesorisModel();
                        $foto_aksesoris->aksesoris_id = $aksesoris->id;
                        $foto_aksesoris->nomor = $nomor;
                        $foto_aksesoris->nama_file = $nama_file;
                        $foto_aksesoris->save();
                    }
                }
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Aksesoris: ' . $aksesoris->id . ' - ' . $aksesoris->nama_aksesoris,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Aksesoris ' . $aksesoris->id . ' - ' . $aksesoris->nama_aksesoris);

            return response()->json([
                'status' => 'success',
                'message' => 'Aksesoris berhasil diupdate'
            ]);
        }

        catch (\Throwable $e)
        {
            DB::rollBack();
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Aksesoris: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Aksesoris Gagal Diupdate, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy_foto(string $id)
    {
        $foto_aksesoris = FotoAksesorisModel::where('id', $id)->first();
        $aksesoris_id = $foto_aksesoris->aksesoris_id;
        Storage::disk('foto_aksesoris')->delete($foto_aksesoris->nama_file);
        $foto_aksesoris->delete();

        $foto_aksesoris = FotoAksesorisModel::where('aksesoris_id', $aksesoris_id)->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Foto berhasil dihapus',
            'foto_aksesoris' => $foto_aksesoris,
        ]);
    }

    public function destroy(string $id)
    {
        //
    }
}
