<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupBarangServiceModel;
use App\Models\ServiceKalibrasiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class GroupBarangServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($status_pkp)
    {
        $title = 'Barang Service';
        return view('admin.layanan.service_kalibrasi.barang_service.index', compact('title', 'status_pkp'));
    }

    public function data(Request $request)
    {
        $group_barang_service = GroupBarangServiceModel::leftJoin('service_kalibrasi', 'group_barang_service.service_kalibrasi_id', '=', 'service_kalibrasi.id')
            ->select('group_barang_service.*', 'service_kalibrasi.no_transaksi', 'service_kalibrasi.status_pkp')
            ->where('service_kalibrasi.status_pkp', $request->status_pkp)
            ->orderBy('group_barang_service.id', 'desc')
            ->get();

        foreach ($group_barang_service as $item)
        {
            $item->kategori = str_replace('_', ' ', $item->kategori);
            $item->kategori = ucwords($item->kategori);

            if ($item->status_pkp == 1)
            {
                $item->ppn = $item->harga * 11 / 100;
                $item->harga = $item->harga + $item->ppn;
                $item->harga =  'Rp. ' . number_format($item->harga, 0, ',', '.');
                $item->status_pkp_text = 'perusahaan';
            }
            else if ($item->status_pkp == 0)
            {
                $item->harga =  'Rp. ' . number_format($item->harga, 0, ',', '.');
                $item->status_pkp_text = 'toko';
            }
        }

        return DataTables::of($group_barang_service)
        ->addIndexColumn()
        ->addColumn('Aksi', function ($group_barang_service){
            return '
            <a href="'.route('service-kalibrasi.barang-service.edit', ['id' => $group_barang_service->id, 'status_pkp' => $group_barang_service->status_pkp_text]).'"
                class="btn btn-sm btn-primary my-2" id="modal-update" data-id="' . $group_barang_service->id . '"
                data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                <i class="link-icon" height="19" width="19" data-feather="edit"></i>
            </a>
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
    public function edit(string $status_pkp, $id)
    {
        //
        $group_barang_service = GroupBarangServiceModel::find($id);
        $group_barang_service->kategori = ucwords(str_replace('_', ' ', $group_barang_service->kategori));
        $title = 'Edit Service ' . $group_barang_service->kategori . ' ' . $group_barang_service->brand . ' ' . $group_barang_service->tipe;
        return view('admin.layanan.service_kalibrasi.barang_service.edit', compact('title', 'group_barang_service', 'status_pkp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'harga' => 'nullable',
            'detail_service' => 'required',
            'brand' => 'required',
            'tipe' => 'required',
            'serial_number' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ]);
        }

        DB::beginTransaction();

        try {

            $group_barang_service = GroupBarangServiceModel::find($id);
            $group_barang_service->detail_service = $request->detail_service;
            $harga = str_replace('.', '', $request->harga);
            $group_barang_service->harga = $harga;
            $group_barang_service->save();

            $subtotal = GroupBarangServiceModel::where('service_kalibrasi_id', $group_barang_service->service_kalibrasi_id)->sum('harga');

            $service_kalibrasi = ServiceKalibrasiModel::find($group_barang_service->service_kalibrasi_id);
            $service_kalibrasi->subtotal = $subtotal;
            $service_kalibrasi->save();

            // Cek Status PKP
            if ($service_kalibrasi->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            }

            else {
                $status_pkp_text = 'toko';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Barang Service: '.$group_barang_service->id . ' ID Service Kalibrasi: ' . $group_barang_service->service_kalibrasi_id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Barang Service: '.$group_barang_service->id . ' ID Service Kalibrasi: ' . $group_barang_service->service_kalibrasi_id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan',
                'redirect' => route('service-kalibrasi.barang-service.index', $status_pkp_text)
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Barang Service: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Barang Service Gagal Diubah, Harap Hubungi Tim Kami.',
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
