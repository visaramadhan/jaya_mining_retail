<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FotoProdukModel;
use App\Models\LogAsetModel;
use App\Models\ProdukModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use Yajra\DataTables\DataTables;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Produk';

        return view('admin.pembelian_aset.produk.index', compact('title'));
    }

    public function data_sewa(Request $request)
    {
        $produk = ProdukModel::leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', 'tipe_produk.id')
            ->leftJoin('users as created_by', 'produk.created_by', '=', 'created_by.id')
            ->leftJoin('users as updated_by', 'produk.updated_by', '=', 'updated_by.id')
            ->select('produk.*', 'alat_produk.alat as alat', 'brand_produk.brand as brand_produk', 'tipe_produk.tipe as tipe_produk', 'created_by.name as created_by', 'updated_by.name as updated_by')
            ->where('produk.status_aktif', 1)
            ->where('produk.status_barang', '=', 1)
            ->where(function($query) use ($request) {
                if ($request->pemilik_aset == 'jaya')
                {
                    $query->where('produk.sku', 'like', '%JS%');
                    // $query->where('produk.status_stok', $request->status_stok);
                }
                else if ($request->pemilik_aset == 'mitra')
                {
                    $query->where('produk.sku', 'like', '%JTS%');
                }
            })
            ->get();

        foreach ($produk as $p)
        {
            if ($p->tgl_pembelian != null)
            {
                $p->tgl_pembelian = Date::parse($p->tgl_pembelian)->format('d F Y');
            }

            if ($p->tgl_pembelian == null)
            {
                $p->tgl_pembelian = '-';
            }
        }

        return DataTables::of($produk)
        ->addIndexColumn()
        ->addColumn('Aksi', function ($produk){
            return '
            <button type="button" class="btn btn-sm btn-primary btn-edit" data-id="'.$produk->id.'"> Edit </button>
            <button type="button" class="btn btn-sm btn-danger btn-hapus" data-id="'.$produk->id.'"> Hapus </button>';
        })
        ->addColumn('sku', function($produk) {
            return '<a href="'.route('produk.detail-produk.index', $produk->id).'" target="_blank">'.$produk->sku.'</a>';
        })
        ->addColumn('checkbox', function ($produk) {
            return
            '<input type="checkbox" name="produk_checkbox[]" class="produk_checkbox" value="'.$produk->id.'" />';
        })
        ->rawColumns(['Aksi', 'sku', 'checkbox'])
        ->make(true);
    }

    public function data_jual(Request $request)
    {
        $produk = ProdukModel::leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', 'tipe_produk.id')
            ->leftJoin('users as created_by', 'produk.created_by', '=', 'created_by.id')
            ->leftJoin('users as updated_by', 'produk.updated_by', '=', 'updated_by.id')
            ->select('produk.*', 'alat_produk.alat as alat', 'brand_produk.brand as brand_produk', 'tipe_produk.tipe as tipe_produk', 'created_by.name as created_by', 'updated_by.name as updated_by')
            ->where('produk.status_aktif', 1)
            ->where('produk.status_barang', '=', 2)
            ->where(function($query) use ($request) {
                if ($request->pemilik_aset == 'jaya')
                {
                    $query->where('produk.sku', 'like', '%JS%');
                    // $query->where('produk.status_stok', $request->status_stok);
                }
                else if ($request->pemilik_aset == 'mitra')
                {
                    $query->where('produk.sku', 'like', '%JTS%');
                }
            })
            ->get();

        foreach ($produk as $p)
        {
            if ($p->tgl_pembelian != null)
            {
                $p->tgl_pembelian = Date::parse($p->tgl_pembelian)->format('d F Y');
            }

            if ($p->tgl_pembelian == null)
            {
                $p->tgl_pembelian = '-';
            }
        }

        return DataTables::of($produk)
        ->addIndexColumn()
        ->addColumn('Aksi', function ($produk){
            return '
            <button type="button" class="btn btn-sm btn-primary btn-edit" data-id="'.$produk->id.'"> Edit </button>
            <button type="button" class="btn btn-sm btn-danger btn-hapus" data-id="'.$produk->id.'"> Hapus </button>';
        })
        ->addColumn('sku', function($produk) {
            return '<a href="'.route('produk.detail-produk.index', $produk->id).'" target="_blank">'.$produk->sku.'</a>';
        })
        ->addColumn('checkbox', function ($produk) {
            return
            '<input type="checkbox" name="produk_checkbox[]" class="produk_checkbox" value="'.$produk->id.'" />';
        })
        ->rawColumns(['Aksi', 'sku', 'checkbox'])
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
        if ($request->status_barang == 1 || $request->status_barang == 2)
        {
            $validator = Validator::make($request->all(), [
                'alat_produk_id' => 'required',
                'brand_produk_id' => 'required',
                'tipe_produk_id' => 'required',
                'sku' => 'nullable|string|max:255',
                'serial_number' => 'nullable|string|max:255',
                'kondisi_barang' => 'required|string|max:255',
                'pemilik_barang' => 'required|string|max:255',
                'status_barang' => 'required',
                'tgl_pembelian' => 'required|date',
                'vendor' => 'nullable|string',
                'harga_pembelian' => 'nullable',
                'ongkir' => 'nullable',
                'ppn' => 'nullable',
                'total' => 'nullable',
                'images.*' => 'image|nullable|mimes:jpg,png,jpeg|max:2048',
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

        // Cek SKU dan SN sama atau tidak

        if ($request->status_barang != 3 && ($request->sku != null || $request->serial_number != null))

        {

            $cek_sku = ProdukModel::where('sku', $request->sku)->where('status_barang', '!=', 3)->first();
            $cek_sn = ProdukModel::where('serial_number', $request->serial_number)->where('status_barang', '!=', 3)->first();

            if ($cek_sku != null || $cek_sn != null)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'SKU atau Serial Number produk sudah ada!',
                ]);
            }
        }

        DB::beginTransaction();

        try {
            $produk = new ProdukModel();
            $produk->alat_produk_id = $request->alat_produk_id;
            $produk->brand_produk_id = $request->brand_produk_id;
            $produk->tipe_produk_id = $request->tipe_produk_id;
            $produk->sku = $request->sku;
            $produk->serial_number = $request->serial_number;
            $produk->kondisi_barang = $request->kondisi_barang;
            $produk->pemilik_barang = $request->pemilik_barang;
            $produk->tgl_pembelian = $request->tgl_pembelian;
            $produk->vendor = $request->vendor;

            if ($request->harga_pembelian != null)
            {
                $produk->harga_pembelian = str_replace('.', '', $request->harga_pembelian);
            }

            if ($request->ongkir != null)
            {
                $produk->ongkir = str_replace('.', '', $request->ongkir);
            }

            if ($request->ppn != null || $request->ppn != 0)
            {
                $produk->ppn = ($produk->harga_pembelian * (11 / 100));
            }

            $produk->total = $produk->harga_pembelian + $produk->ongkir + $produk->ppn;
            $produk->lokasi_barang = '';
            $produk->status_barang = $request->status_barang;
            $produk->status_stok = 1;
            $produk->created_by = auth()->user()->id;
            $produk->updated_by = auth()->user()->id;
            $produk->save();

            // Upload Gambar

            if ($request->images != null)
            {
                // $i = 1;
                foreach ($request->images as $images)
                {
                    // dump($images->getClientOriginalExtension());
                    $nomor =  FotoProdukModel::orderBy('nomor', 'desc')->first();
                    if ($nomor == null)
                    {
                        $nomor = 1;
                    }
                    else
                    {
                        $nomor = $nomor->nomor + 1;
                    }
                    $nama_file = $produk->id . '_' . $produk->tipe_produk_id . '_' . $nomor . '.' . $images->getClientOriginalExtension();
                    Storage::disk('foto_produk')->put($nama_file, file_get_contents($images));

                    $foto_produk = new FotoProdukModel();
                    $foto_produk->produk_id = $produk->id;
                    $foto_produk->nomor = $nomor;
                    $foto_produk->nama_file = $nama_file;
                    $foto_produk->save();
                }
            }
            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Produk ID:'.$produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Produk ID:'.$produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Produk berhasil ditambahkan',
                'status_barang' => $request->status_barang
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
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
        $produk = ProdukModel::leftJoin('alat_produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', 'tipe_produk.id')
            ->select('produk.*', 'alat_produk.alat as alat', 'brand_produk.brand as brand', 'tipe_produk.tipe as tipe')
            ->where('produk.id', $id)
            ->first();
        $foto_produk = FotoProdukModel::where('produk_id', $id)->get();

        return response()->json([
            'status' => 'success',
            'produk' => $produk,
            'foto_produk' => $foto_produk
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        // dd($request->all());
        if ($request->status_barang == 1 || $request->status_barang == 2)
        {
            $validator = Validator::make($request->all(), [
                'alat_produk_id' => 'required',
                'brand_produk_id' => 'required',
                'tipe_produk_id' => 'required',
                'sku' => 'nullable|string|max:255',
                'serial_number' => 'nullable|string|max:255',
                'kondisi_barang' => 'required|string|max:255',
                'pemilik_barang' => 'required|string|max:255',
                'tgl_pembelian' => 'required|date',
                'status_barang' => 'required',
                'images.*' => 'image|nullable|mimes:jpg,png,jpeg|max:2048',
            ]);
        }

        // if ($request->status_barang == 3)
        // {
        //     $validator = Validator::make($request->all(), [
        //         'alat_produk_id' => 'required',
        //         'brand_produk_id' => 'required',
        //         'tipe_produk_id' => 'required',
        //         'status_barang' => 'required',
        //         'images.*' => 'image|nullable|mimes:jpg,png,jpeg|max:2048',
        //     ]);
        // }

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

        if ($request->status_barang != 3 && ($request->sku != null || $request->serial_number != null))
        {
            $cek_sku = ProdukModel::where('sku', $request->sku)->where('status_aktif', 1)->where('id', '!=', $id)->where('status_barang', '!=', 3)->first();
            $cek_sn = ProdukModel::where('serial_number', $request->serial_number)->where('status_aktif', 1)->where('id', '!=', $id)->where('status_barang', '!=', 3)->first();

            if ($cek_sku != null || $cek_sn != null)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'SKU atau Serial Number produk sudah ada!',
                ]);
            }
        }

        DB::beginTransaction();

        try {
            $produk = ProdukModel::findOrFail($id);
            $produk->alat_produk_id = $request->alat_produk_id;
            $produk->brand_produk_id = $request->brand_produk_id;
            $produk->tipe_produk_id = $request->tipe_produk_id;
            $produk->sku = $request->sku;
            $produk->serial_number = $request->serial_number;
            $produk->kondisi_barang = $request->kondisi_barang;
            $produk->pemilik_barang = $request->pemilik_barang;
            $produk->tgl_pembelian = $request->tgl_pembelian;
            $produk->vendor = $request->vendor;

            if ($request->harga_pembelian != null)
            {
                $produk->harga_pembelian = str_replace('.', '', $request->harga_pembelian);
            }

            if ($request->ongkir != null)
            {
                $produk->ongkir = str_replace('.', '', $request->ongkir);
            }

            // dd($request->ppn);
            if ($request->ppn == 1)
            {
                $produk->ppn = ($produk->harga_pembelian * (11 / 100));
            }
            else
            {
                $produk->ppn = 0;
            }

            $produk->total = $produk->harga_pembelian + $produk->ongkir + $produk->ppn;

            $produk->lokasi_barang = '';

            if (($produk->status_barang != $request->status_barang) && $request->status_barang != 3)
            {
                // Create Log Aset
                $log_aset = new LogAsetModel();
                $log_aset->produk_id = $produk->id;
                $log_aset->users_id = auth()->user()->id;
                $log_aset->dari = $produk->status_barang;
                $log_aset->ke = $request->status_barang;
                $log_aset->jumlah = 1;
                $log_aset->value = 0;
                $log_aset->save();
            }

            $produk->status_barang = $request->status_barang;

            if ($produk->status_barang != 3)
            {
                $produk->status_stok = $request->status_stok;
            }

            $produk->updated_by = auth()->user()->id;
            $produk->save();

            if ($request->images != null)
            {
                if (count($request->images) != 0)
                {
                    // $i = 1;
                    foreach ($request->images as $images)
                    {
                        // dump($images->getClientOriginalExtension());
                        $nomor =  FotoProdukModel::orderBy('nomor', 'desc')->first();
                        if ($nomor == null)
                        {
                            $nomor = 1;
                        }
                        else
                        {
                            $nomor = $nomor->nomor + 1;
                        }
                        $nama_file = $produk->id . '_' . $produk->tipe_produk_id . '_' . $nomor . '.' . $images->getClientOriginalExtension();
                        Storage::disk('foto_produk')->put($nama_file, file_get_contents($images));

                        $foto_produk = new FotoProdukModel();
                        $foto_produk->produk_id = $produk->id;
                        $foto_produk->nomor = $nomor;
                        $foto_produk->nama_file = $nama_file;
                        $foto_produk->save();
                    }
                }
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Produk ID:'.$produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Produk ID:'.$produk->id);

            return response()->json([
                'status' => 'success',
                'status_barang' => $produk->status_barang,
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Produk Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy_foto($id)
    {
        $foto_produk = FotoProdukModel::where('id', $id)->first();
        $produk_id = $foto_produk->produk_id;
        Storage::disk('foto_produk')->delete($foto_produk->nama_file);
        $foto_produk->delete();

        $foto_produk = FotoProdukModel::where('produk_id', $produk_id)->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Foto berhasil dihapus',
            'foto_produk' => $foto_produk,
        ]);
    }

    public function destroy_bulk (Request $request)
    {
        //
        $produk = ProdukModel::whereIn('id', $request->id)->get();

        foreach ($produk as $p)
        {
            $p->status_aktif = 0;
            $p->save();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus',
        ]);
    }

    public function destroy(string $id)
    {
        //
        $produk = ProdukModel::findOrFail($id);
        $produk->status_aktif = 0;
        $produk->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus',
        ]);
    }
}
