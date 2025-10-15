<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAsetModel;
use Illuminate\Http\Request;
use Jenssegers\Date\Date;
use Yajra\DataTables\DataTables;

class LogAsetController extends Controller
{
    //
    public function index()
    {
        //
        $title = 'Log Aset';
        return view('admin.pembelian_aset.log_aset.index', compact('title'));
    }

    public function data()
    {
        $log_aset = LogAsetModel::leftJoin('produk', 'log_aset.produk_id', '=', 'produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->leftJoin('brand_produk', 'tipe_produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('aksesoris', 'log_aset.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('users', 'log_aset.users_id', '=', 'users.id')
            ->select('log_aset.*', 'produk.serial_number',  'tipe_produk.tipe', 'brand_produk.brand', 'alat_produk.alat',
                'aksesoris.nama_aksesoris', 'aksesoris.keterangan as keterangan_aksesoris', 'users.name')
            ->get();


        // foreach($log_aset as $aset) {
        //     dd($aset->produk);
        // }

        return DataTables::of($log_aset)
        ->addIndexColumn()
        ->addColumn('nama_produk_aksesoris', function($log_aset){
            if ($log_aset->produk_id != null) {
                return $log_aset->tipe;
            } else {
                return $log_aset->aksesoris->nama_aksesoris;
            }
        })
        ->addColumn('serial_number_keterangan', function($log_aset){
            if ($log_aset->produk_id != null) {
                return $log_aset->serial_number;
            }
            else {
                return $log_aset->keterangan_aksesoris;
            }
        })
            // ->addColumn('serial_number_keterangan', function($log_aset){
            //     if ($log_aset->produk_id != null) {
            //         return $log_aset->serial_number;
            //     }
            //     else {
            //         return $log_aset->keterangan;
            //     }
            // })
        ->addColumn('dari', function($log_aset){
            if ($log_aset->dari == 1) {
                return 'Sewa';
            }
            else if ($log_aset->dari == 2) {
                return 'Jual';
            }
        })
        ->addColumn('ke', function($log_aset){
            if ($log_aset->ke == 1) {
                return 'Sewa';
            }
            else if ($log_aset->ke == 2) {
                return 'Jual';
            }
        })
        ->addColumn('tanggal', function($log_aset){
            // Format tanggal from created_at
            Date::setLocale('id');
            // Add +7 hours to created_at
            $tanggal = Date::parse($log_aset->created_at)->addHours(7)->format('l, j F Y H:i:s');
            return $tanggal;
        })
        ->addColumn('value', function($log_aset){
            return '<input type="text" class="form-control autonumeric edit-value" data-id="'.$log_aset->id.'" name="value" value="'.$log_aset->value.'">';
        })
        ->rawColumns(['value'])
        ->make(true);
    }

    public function update(Request $request, string $id)
    {
        //
        $log_aset = LogAsetModel::findOrFail($id);
        $value = str_replace('.', '', $request->value);
        $log_aset->value = $value;

        if ($log_aset->save()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diupdate'
            ]);
        }
        else {
            return response()->json([
                'status' => 'error',
                'message' => 'Data gagal diupdate'
            ]);
        }
    }
}
