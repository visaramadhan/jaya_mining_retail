<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesorisModel;
use App\Models\LogAsetModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class StokAksesorisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $title = 'Stok Aksesoris';
        return view('admin.pembelian_aset.stok_aksesoris.index', compact('title'));
    }

    public function data_sewa(Request $request)
    {
        //
        $aksesoris = AksesorisModel::leftJoin('users as users_created_by', 'aksesoris.created_by', 'users_created_by.id')
            ->leftJoin('users as users_updated_by', 'aksesoris.updated_by', 'users_updated_by.id')
            ->select('aksesoris.*', 'users_created_by.name as created_by', 'users_updated_by.name as updated_by')
            ->where('aksesoris.status_aktif', '=', 1)
            ->where(function($query) use ($request) {
                if ($request->pemilik_aset == 'jaya')
                {
                    $query->where('aksesoris.sku', 'like', '%JS%');
                    // $query->where('produk.status_stok', $request->status_stok);
                }
                else if ($request->pemilik_aset == 'mitra')
                {
                    $query->where('aksesoris.sku', 'like', '%JTS%');
                }
            })
            ->get();

        return DataTables::of($aksesoris)
        ->addIndexColumn()
        ->addColumn('Aksi', function($aksesoris) {
            return '
                <button type="button" class="btn btn-sm btn-warning btn-pindah" data-value="sewa" data-id="'.$aksesoris->id.'"> Pindah Stok </button>
                <button type="button" class="btn btn-sm btn-primary btn-edit" data-value="sewa" data-id="'.$aksesoris->id.'"> Edit </button>
            ';
        })
        ->rawColumns(['Aksi'])
        ->make(true);
    }

    public function data_jual(Request $request)
    {
        //
        $aksesoris = AksesorisModel::leftJoin('users as users_created_by', 'aksesoris.created_by', 'users_created_by.id')
            ->leftJoin('users as users_updated_by', 'aksesoris.updated_by', 'users_updated_by.id')
            ->select('aksesoris.*', 'users_created_by.name as created_by', 'users_updated_by.name as updated_by')
            ->where('aksesoris.status_aktif', '=', 1)
            ->where(function($query) use ($request) {
                if ($request->pemilik_aset == 'jaya')
                {
                    $query->where('aksesoris.sku', 'like', '%JS%');
                    // $query->where('produk.status_stok', $request->status_stok);
                }
                else if ($request->pemilik_aset == 'mitra')
                {
                    $query->where('aksesoris.sku', 'like', '%JTS%');
                }
            })
            ->get();

        return DataTables::of($aksesoris)
        ->addIndexColumn()
        ->addColumn('Aksi', function($aksesoris) {
            return '
                <button type="button" class="btn btn-sm btn-warning btn-pindah" data-value="jual" data-id="'.$aksesoris->id.'"> Pindah Stok </button>
                <button type="button" class="btn btn-sm btn-primary btn-edit" data-value="jual" data-id="'.$aksesoris->id.'"> Edit </button>
            ';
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
    public function edit(string $id)
    {
        //
        $aksesoris = AksesorisModel::find($id);
        return response()->json([
            'status' => 'success',
            'data' => $aksesoris,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'jumlah_stok_sewa' => 'nullable|numeric',
            'jumlah_stok_jual' => 'nullable|numeric',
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
            $aksesoris = AksesorisModel::find($id);

            if ($request->status_pindah == 'false') {
                if ($request->status_aksesoris == 'sewa')
                {
                    $aksesoris->jumlah_stok_sewa = $request->jumlah_stok_sewa;
                }

                if ($request->status_aksesoris == 'jual')
                {
                    $aksesoris->jumlah_stok_jual = $request->jumlah_stok_jual;
                }
            }

            else {
                // Pindah Aset
                $log_aset = new LogAsetModel();
                $log_aset->aksesoris_id = $aksesoris->id;

                // Pindah stok ke sewa
                if ($request->status_pindah == 'sewa') {

                    // Kurangi stok aksesoris jual
                    $aksesoris->jumlah_stok_jual = $aksesoris->jumlah_stok_jual - $request->jumlah_stok_sewa;
                    $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa + $request->jumlah_stok_sewa;

                    // Pindah aset dari jual ke sewa
                    $log_aset->dari = 2;
                    $log_aset->ke = 1;
                    $log_aset->jumlah = $request->jumlah_stok_sewa;
                    $log_aset->value = 0;
                }

                else if ($request->status_pindah == 'jual') {

                    // Kurangi stok aksesoris sewa
                    $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa - $request->jumlah_stok_jual;
                    $aksesoris->jumlah_stok_jual = $aksesoris->jumlah_stok_jual + $request->jumlah_stok_jual;

                    // Pindah aset dari sewa ke jual
                    $log_aset->dari = 1;
                    $log_aset->ke = 2;
                    $log_aset->jumlah = $request->jumlah_stok_jual;
                    $log_aset->value = 0;
                }
            }

            $log_aset->users_id = Auth::user()->id;
            $log_aset->save();

            $aksesoris->updated_by = Auth::user()->id;
            $aksesoris->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Stok Aksesoris ID:'.$aksesoris->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Stok Aksesoris ID:'.$aksesoris->id);

            return response()->json([
                'status' => 'success',
                'status_aksesoris' => $request->status_aksesoris,
                'status_pindah' => $request->status_pindah,
                'message' => 'Data Stok Aksesoris Berhasil Diubah',
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Stok Aksesoris: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Aksesoris Gagal Diubah, Harap Hubungi Tim Kami.',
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
