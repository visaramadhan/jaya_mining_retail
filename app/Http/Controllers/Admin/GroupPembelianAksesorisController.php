<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesorisModel;
use App\Models\GroupPembelianAksesorisModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use Yajra\DataTables\DataTables;

class GroupPembelianAksesorisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function data($id)
    {
        $group_pembelian_aksesoris = GroupPembelianAksesorisModel::where('aksesoris_id', $id)->get();

        Date::setLocale('id');

        foreach ($group_pembelian_aksesoris as $item)
        {
            $item->tgl_pembelian = Date::parse($item->tgl_pembelian)->format('d F Y');
            $item->harga_satuan = 'Rp. ' . number_format($item->harga_satuan, 0, ',' , '.');
            $item->ongkir = 'Rp. ' . number_format($item->ongkir, 0, ',' , '.');
            $item->ppn = 'Rp. ' . number_format($item->ppn, 0, ',' , '.');
            $item->total = 'Rp. ' . number_format($item->total, 0, ',' , '.');
        }

        return DataTables::of($group_pembelian_aksesoris)
        ->addIndexColumn()
        ->addColumn('aksi', function ($group_pembelian_aksesoris) {
            return '
            <button type="button" class="btn btn-sm btn-primary btn-edit" data-id="'.$group_pembelian_aksesoris->id.'"> Edit </button>
            <button type="button" class="btn btn-sm btn-danger btn-hapus" data-id="'.$group_pembelian_aksesoris->id.'"> Hapus </button>';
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
            'vendor' => 'required',
            'tgl_pembelian' => 'required',
            'harga_satuan' => 'required',
            'jumlah' => 'required',
            'ongkir' => 'required',
            'total' => 'required',
            'jumlah_stok_sewa' => 'required',
            'jumlah_stok_jual' => 'required',
        ]);

        if ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        if ($request->jumlah_stok_sewa == 0 && $request->jumlah_stok_jual == 0)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Jumlah Stok Sewa atau Jumlah Stok Jual Tidak Boleh 0'
            ]);
        }

        DB::beginTransaction();

        try {

            $group_pembelian_aksesoris = new GroupPembelianAksesorisModel();
            $group_pembelian_aksesoris->aksesoris_id = $request->aksesoris_id;
            $group_pembelian_aksesoris->vendor = $request->vendor;
            $group_pembelian_aksesoris->tgl_pembelian = $request->tgl_pembelian;

            if ($request->harga_satuan != null)
            {
                $group_pembelian_aksesoris->harga_satuan = str_replace('.', '', $request->harga_satuan);
            }

            $group_pembelian_aksesoris->jumlah = $request->jumlah;

            if ($request->ongkir != null)
            {
                $group_pembelian_aksesoris->ongkir = str_replace('.', '', $request->ongkir);
            }

            // dd($request->ppn);

            if ($request->ppn == 1)
            {
                $group_pembelian_aksesoris->ppn = (($group_pembelian_aksesoris->harga_satuan * $request->jumlah) * (11 / 100));
            }
            else
            {
                $group_pembelian_aksesoris->ppn = 0;
            }

            $group_pembelian_aksesoris->total = ($group_pembelian_aksesoris->harga_satuan * $request->jumlah) + $group_pembelian_aksesoris->ongkir + $group_pembelian_aksesoris->ppn;
            $group_pembelian_aksesoris->created_by = Auth::user()->id;
            $group_pembelian_aksesoris->updated_by = Auth::user()->id;
            $group_pembelian_aksesoris->save();

            $aksesoris = AksesorisModel::find($request->aksesoris_id);
            $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa + $request->jumlah_stok_sewa;
            $aksesoris->jumlah_stok_jual = $aksesoris->jumlah_stok_jual + $request->jumlah_stok_jual;
            $aksesoris->updated_by = Auth::user()->id;
            $aksesoris->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Pembelian Aksesoris ID:'.$group_pembelian_aksesoris->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Pembelian Aksesoris ID:'.$group_pembelian_aksesoris->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Pembelian Aksesoris Berhasil Ditambahkan',
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Pembelian Aksesoris: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Pembelian Aksesoris Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $aksesoris = AksesorisModel::find($id);
        $title = 'Data Pembelian ' . $aksesoris->nama_aksesoris . ' - ' . $aksesoris->sku;
        // $title_2 = 'Daftar Pembelian ' . $aksesoris->nama_aksesoris;
        return view('admin.pembelian_aset.sku_aksesoris.pembelian_aksesoris.index', compact('title', 'id'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $group_pembelian_aksesoris = GroupPembelianAksesorisModel::leftJoin('aksesoris', 'group_pembelian_aksesoris.aksesoris_id', '=', 'aksesoris.id')
        ->select('group_pembelian_aksesoris.*', 'aksesoris.nama_aksesoris')
        ->find($id);
        // dd($group_pembelian_aksesoris);
        return response()->json([
            'status' => 'success',
            'data' => $group_pembelian_aksesoris,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'vendor' => 'required',
            'tgl_pembelian' => 'required',
            'harga_satuan' => 'required',
            'jumlah' => 'required',
            'ongkir' => 'required',
            'total' => 'required',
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

            $group_pembelian_aksesoris = GroupPembelianAksesorisModel::find($id);
            $group_pembelian_aksesoris->vendor = $request->vendor;
            $group_pembelian_aksesoris->tgl_pembelian = $request->tgl_pembelian;

            if ($request->harga_satuan != null)
            {
                $group_pembelian_aksesoris->harga_satuan = str_replace('.', '', $request->harga_satuan);
            }

            $group_pembelian_aksesoris->jumlah = $request->jumlah;

            if ($request->ongkir != null)
            {
                $group_pembelian_aksesoris->ongkir = str_replace('.', '', $request->ongkir);
            }

            if ($request->ppn != null || $request->ppn != 0)
            {
                $group_pembelian_aksesoris->ppn = (($group_pembelian_aksesoris->harga_satuan * $request->jumlah) * (11 / 100));
            }

            if ($request->ppn == 0)
            {
                $group_pembelian_aksesoris->ppn = 0;
            }

            $group_pembelian_aksesoris->total = ($group_pembelian_aksesoris->harga_satuan * $request->jumlah) + $group_pembelian_aksesoris->ongkir + $group_pembelian_aksesoris->ppn;

            if ($group_pembelian_aksesoris->created_by == null)
            {
                $group_pembelian_aksesoris->created_by = Auth::user()->id;
            }

            $group_pembelian_aksesoris->updated_by = Auth::user()->id;
            $group_pembelian_aksesoris->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Pembelian Aksesoris ID:'.$group_pembelian_aksesoris->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Pembelian Aksesoris ID:'.$group_pembelian_aksesoris->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Pembelian Aksesoris Berhasil Ditambahkan',
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Pembelian Aksesoris: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Pembelian Aksesoris Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $group_pembelian_aksesoris = GroupPembelianAksesorisModel::find($id);
        $group_pembelian_aksesoris->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data Pembelian Aksesoris Berhasil Dihapus',
        ]);
    }
}
