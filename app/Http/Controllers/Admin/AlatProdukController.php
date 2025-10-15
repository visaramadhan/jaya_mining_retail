<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatProdukModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class AlatProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Alat Produk';

        return view('admin.pembelian_aset.alat_produk.index', compact('title'));
    }

    public function data()
    {
        $alat_produk = AlatProdukModel::all();
        return DataTables::of($alat_produk)
            ->addColumn('aksi', function ($alat_produk) {
                return '<button type="button" class="btn btn-sm btn-primary btn-edit" data-id="'.$alat_produk->id.'"> Edit </button>';
            })
            ->addIndexColumn()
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
            'alat' => 'required|string|max:255',
        ]);

        if  ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        // Cek Alat
        $cek_alat = AlatProdukModel::where('alat', $request->alat)->first();

        if ($cek_alat != null)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Alat sudah ada'
            ]);
        }

        DB::beginTransaction();

        try {
            $alat_produk = new AlatProdukModel;
            $alat_produk->alat = $request->alat;
            $alat_produk->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Alat Produk ID:'.$alat_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Alat Produk ID:'.$alat_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Alat Produk berhasil ditambahkan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Alat Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Alat Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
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
        $alat_produk = AlatProdukModel::find($id);

        return response()->json([
            'status' => 'success',
            'data' => $alat_produk
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'alat' => 'required|string|max:255',
        ]);

        if  ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        DB::beginTransaction();

        try {
            // Cek Alat Produk
            $cek_alat = AlatProdukModel::where('alat', $request->alat)
                ->where('id', '!=', $id)
                ->first();

            if ($cek_alat) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Alat Produk sudah ada'
                ]);
            }

            $alat_produk = AlatProdukModel::find($id);
            $alat_produk->alat = $request->alat;
            $alat_produk->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Alat Produk ID:'.$alat_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Alat Produk ID:'.$alat_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Alat Produk berhasil diubah'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Alat Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Alat Produk Gagal Diubah, Harap Hubungi Tim Kami.',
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
