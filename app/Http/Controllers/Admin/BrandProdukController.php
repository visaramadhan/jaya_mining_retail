<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BrandProdukModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class BrandProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Brand Produk';

        return view('admin.pembelian_aset.brand_produk.index', compact('title'));
    }

    public function data()
    {
        $brand = BrandProdukModel::all();

        return DataTables::of($brand)
            ->addColumn('aksi', function ($brand) {
                return '<button type="button" class="btn btn-sm btn-primary btn-edit" data-id="'.$brand->id.'"> Edit </button>';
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
            'brand' => 'required|string|max:255',
        ]);

        if  ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        // Cek Brand

        $brand_code = strtolower(str_replace(' ', '_', $request->brand));

        // Cek brand ada atau tidak
        $cek_brand = BrandProdukModel::where('brand_code', $brand_code)->first();

        if ($cek_brand) {
            return response()->json([
                'status' => 'error',
                'message' => 'Brand Produk Sudah Ada'
            ]);
        }

        DB::beginTransaction();

        try {
            $brand_produk = new BrandProdukModel();
            $brand_produk->brand = $request->brand;
            $brand_produk->brand_code = $brand_code;
            $brand_produk->created_by = Auth::user()->id;
            $brand_produk->updated_by = Auth::user()->id;
            $brand_produk->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Brand Produk ID:'.$brand_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Brand Produk ID:'.$brand_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil ditambahkan'
            ]);

        }
        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Brand Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Brand Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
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
        $brand = BrandProdukModel::find($id);

        return response()->json([
            'status' => 'success',
            'data' => $brand
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        $validator = Validator::make($request->all(), [
            'brand' => 'required|string|max:255',
        ]);

        if  ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        DB::beginTransaction();
        // Cek Brand Produk
        $brand_code = strtolower(str_replace(' ', '_', $request->brand));

        // Cek brand ada atau tidak
        $cek_brand = BrandProdukModel::where('brand_code', $brand_code)
            ->where('id', '!=', $id)
            ->first();

        if ($cek_brand) {
            return response()->json([
                'status' => 'error',
                'message' => 'Brand Produk Sudah Ada'
            ]);
        }
        try {
            $brand_produk = BrandProdukModel::findOrFail($id);
            $brand_produk->brand = $request->brand;
            $brand_produk->brand_code = $brand_code;
            $brand_produk->updated_by = Auth::user()->id;
            $brand_produk->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Brand Produk ID:'.$brand_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Brand Produk ID:'.$brand_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil ditambahkan'
            ]);

        }
        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Brand Produk dengan ID '. $id . ': ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Brand Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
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
