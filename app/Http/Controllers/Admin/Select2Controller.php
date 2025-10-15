<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesorisModel;
use App\Models\AlatProdukModel;
use App\Models\BrandProdukModel;
use App\Models\CustomerModel;
use App\Models\KategoriDescJasaModel;
use App\Models\KategoriDokumenModel;
use App\Models\ProdukModel;
use App\Models\TipeProdukModel;
use App\Models\User;
use Illuminate\Http\Request;

class Select2Controller extends Controller
{
    //
    // Select 2
    public function data_customer(Request $request)
    {
        if ($request->has('q'))
        {
            $customer = CustomerModel::where('nama_customer', 'LIKE', '%'.$request->q.'%')
            ->orderBy('nama_customer', 'asc')
            ->get();

            foreach ($customer as $c)
            {
                $c->text = $c->nama_customer . ' - ' . $c->tipe_identitas . ' - ' . $c->no_identitas;
            }

            return response()->json($customer);
        }
        else
        {
            $customer = CustomerModel::orderBy('nama_customer', 'asc')
            ->get();
            foreach ($customer as $c)
            {
                $c->text = $c->nama_customer . ' - ' . $c->tipe_identitas . ' - ' . $c->no_identitas;
            }
            return response()->json($customer);
        }
    }

    public function data_perusahaan (Request $request)
    {
        if ($request->has('q'))
        {
            $perusahaan = CustomerModel::where('nama_perusahaan', 'LIKE', '%'.$request->q.'%')
                ->select('nama_perusahaan')
                ->orderBy('nama_perusahaan', 'asc')
                ->get()
                ->unique('nama_perusahaan');
        }
        else
        {
            $perusahaan = CustomerModel::select('nama_perusahaan')
                ->orderBy('nama_perusahaan', 'asc')
                ->get()
                ->unique('nama_perusahaan');
        }
        return response()->json($perusahaan);
    }

    public function data_produk_penawaran(Request $request)
    {
        if ($request->has('q'))
        {
            $produk = ProdukModel::leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->select('produk.*', 'alat_produk.alat as alat_produk', 'brand_produk.brand as brand_produk', 'tipe_produk.tipe as tipe_produk')
            ->where(function($query) use ($request) {
                if ($request->tipe_penawaran != null) {
                    $query->where('status_barang', $request->tipe_penawaran);
                }
            })
            ->where(function($query) use ($request){
                $query->where('alat_produk.alat', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('brand_produk.brand', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('tipe_produk.tipe', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('produk.sku', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('produk.serial_number', 'LIKE', '%'.$request->q.'%');
            })
            ->where('produk.status_aktif', 1)
            ->get();
        }
        else
        {
            $produk = ProdukModel::leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->select('produk.*', 'alat_produk.alat as alat_produk', 'brand_produk.brand as brand_produk', 'tipe_produk.tipe as tipe_produk')
            ->where(function($query) use ($request) {
                if ($request->tipe_penawaran != null) {
                    $query->where('status_barang', $request->tipe_penawaran);
                }
            })
            ->where('produk.status_aktif', 1)
            ->get();
        }

        foreach ($produk as $p)
        {
            $p->text = "{$p->tipe_produk} - {$p->alat_produk} - {$p->brand_produk} - {$p->serial_number}";
        }

        return response()->json($produk);
    }

    public function data_produk_sewa(Request $request)
    {
        if ($request->has('q'))
        {
            $produk = ProdukModel::leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
                ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
                ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
                ->select('produk.*', 'alat_produk.alat as alat_produk', 'brand_produk.brand as brand_produk', 'tipe_produk.tipe as tipe_produk')
                ->where('status_barang', 1)
                ->where('status_stok', 1)
                ->where(function($query) use ($request){
                    $query->where('produk.sku', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('produk.serial_number', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('alat_produk.alat', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('brand_produk.brand', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('tipe_produk.tipe', 'LIKE', '%'.$request->q.'%');
                })
                ->where('produk.status_aktif', 1)
                ->get();
        }
        else
        {
            $produk = ProdukModel::leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->select('produk.*', 'alat_produk.alat as alat_produk', 'brand_produk.brand as brand_produk', 'tipe_produk.tipe as tipe_produk')
            ->where('status_barang', 1)
            ->where('status_stok', 1)
            ->where('produk.status_aktif', 1)
            ->get();
        }

        foreach ($produk as $p)
        {
            $p->text = "{$p->sku} - {$p->tipe_produk} - {$p->serial_number} - {$p->alat_produk} - {$p->brand_produk}";
        }

        return response()->json($produk);
    }

    public function data_produk_jual(Request $request)
    {
        if ($request->has('q'))
        {
            $produk = ProdukModel::leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
                ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
                ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
                ->select('produk.*', 'alat_produk.alat as alat_produk', 'brand_produk.brand as brand_produk', 'tipe_produk.tipe as tipe_produk')
                ->where('status_barang', 2)
                ->where('status_stok', 1)
                ->where(function($query) use ($request){
                    $query->where('produk.sku', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('produk.serial_number', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('alat_produk.alat', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('brand_produk.brand', 'LIKE', '%'.$request->q.'%')
                    ->orWhere('tipe_produk.tipe', 'LIKE', '%'.$request->q.'%');
                })
                ->where('produk.status_aktif', 1)
                ->get();
        }
        else
        {
            $produk = ProdukModel::leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->select('produk.*', 'alat_produk.alat as alat_produk', 'brand_produk.brand as brand_produk', 'tipe_produk.tipe as tipe_produk')
            ->where('status_barang', 2)
            ->where('status_stok', 1)
            ->where('produk.status_aktif', 1)
            ->get();
        }

        foreach ($produk as $p)
        {
            $p->text = "{$p->sku} - {$p->tipe_produk} - {$p->serial_number} - {$p->alat_produk} - {$p->brand_produk}";
        }

        return response()->json($produk);
    }

    public function data_aksesoris(Request $request)
    {
        if ($request->has('q'))
        {
            $aksesoris = AksesorisModel::where(function($query) use ($request){
                $query->where('nama_aksesoris', 'LIKE', '%'.$request->q.'%')
                ->orWhere('keterangan', 'LIKE', '%'.$request->q.'%');
            })
            ->where('aksesoris.status_aktif', 1)
            ->get();

            foreach ($aksesoris as $a)
            {
                $a->text = $a->nama_aksesoris . ' - ' . $a->keterangan;
            }
            return response()->json($aksesoris);
        }
        else
        {
            $aksesoris = AksesorisModel::where('aksesoris.status_aktif', 1)
            ->get();

            foreach ($aksesoris as $a)
            {
                $a->text = $a->nama_aksesoris . ' - ' . $a->keterangan;
            }
            return response()->json($aksesoris);
        }
    }

    public function data_kategori_desc_jasa(Request $request)
    {
        if ($request->has('q'))
        {
            $kategori = KategoriDescJasaModel::where('kategori', 'LIKE', '%'.$request->q.'%')
            ->get();

            foreach ($kategori as $k)
            {
                $k->text = $k->kategori;
            }
            return response()->json($kategori);
        }
        else
        {
            $kategori = KategoriDescJasaModel::get();

            foreach ($kategori as $k)
            {
                $k->text = $k->kategori;
            }
            return response()->json($kategori);
        }
    }

    public function data_alat_produk(Request $request)
    {
        if ($request->has('q'))
        {
            $alat_produk = AlatProdukModel::where('alat', 'LIKE', '%'.$request->q.'%')
                ->get();
        }
        else
        {
            $alat_produk = AlatProdukModel::get();
        }
        return response()->json($alat_produk);
    }

    public function data_brand_produk(Request $request)
    {
        if ($request->has('q'))
        {
            $brand_produk = BrandProdukModel::where('brand', 'LIKE', '%'.$request->q.'%')
                ->get();
        }
        else
        {
            $brand_produk = BrandProdukModel::get();
        }
        return response()->json($brand_produk);
    }

    public function data_tipe_produk(Request $request)
    {
        //
        if ($request->has('q'))
        {
            $tipe_produk = TipeProdukModel::where('tipe', 'LIKE', '%'.$request->q.'%')
            ->when($request->alat_produk_id, function ($q) {
                $q->where('alat_produk_id', request()->alat_produk_id);
            })
            ->when($request->brand_produk_id, function ($q) {
                $q->where('brand_produk_id', request()->brand_produk_id);
            })
            ->get();
        }
        else
        {
            $tipe_produk = TipeProdukModel::when($request->alat_produk_id, function ($q) {
                $q->where('alat_produk_id', request()->alat_produk_id);
            })
            ->when($request->brand_produk_id, function ($q) {
                $q->where('brand_produk_id', request()->brand_produk_id);
            })
            ->get();
        }

        return response()->json($tipe_produk);
    }

    public function data_kategori_dokumen(Request $request)
    {
        if ($request->has('q'))
        {
            $kategori_dokumen = KategoriDokumenModel::where('kategori', 'LIKE', '%'.$request->q.'%')
                ->get();
        }
        else
        {
            $kategori_dokumen = KategoriDokumenModel::get();
        }

        return response()->json($kategori_dokumen);
    }

    public function data_user(Request $request)
    {
        if ($request->has('q'))
        {
            $user = User::where('name', 'LIKE', '%'.$request->q.'%')
                ->get();
        }
        else
        {
            $user = User::get();
        }

        return response()->json($user);
    }
}
