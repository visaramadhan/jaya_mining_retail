<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesorisModel;
use App\Models\AlatProdukModel;
use App\Models\CustomerModel;
use App\Models\NomorInvoicesModel;
use App\Models\PenawaranModel;
use App\Models\ProdukModel;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Jenssegers\Date\Date;
use Yajra\DataTables\DataTables;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $jumlah_penawaran_bulan_ini = PenawaranModel::whereMonth('tgl_penawaran', date('m'))
            ->whereYear('created_at', date('Y'))
            ->count();

        $jumlah_penawaran_bulan_lalu = PenawaranModel::whereMonth('tgl_penawaran', date('m', strtotime('-1 month')))
            ->whereYear('created_at', date('Y'))
            ->count();

        if ($jumlah_penawaran_bulan_lalu == 0)
        {
            $jumlah_penawaran_bulan_lalu = 1;
        }

        // dd($jumlah_penawaran_bulan_ini, $jumlah_penawaran_bulan_lalu);
        $perbandingan_jumlah_penawaran = ($jumlah_penawaran_bulan_ini - $jumlah_penawaran_bulan_lalu) / $jumlah_penawaran_bulan_lalu * 100;
        $perbandingan_jumlah_penawaran = number_format(($perbandingan_jumlah_penawaran), 2, ',', '.');

        $jumlah_customer_bulan_ini = CustomerModel::whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->count();

        $jumlah_customer_bulan_lalu = CustomerModel::whereMonth('created_at', date('m', strtotime('-1 month')))
            ->whereYear('created_at', date('Y'))
            ->count();

        if ($jumlah_customer_bulan_lalu == 0)
        {
            $jumlah_customer_bulan_lalu = 1;
        }

        $perbandingan_jumlah_customer = ($jumlah_customer_bulan_ini - $jumlah_customer_bulan_lalu) / $jumlah_customer_bulan_lalu * 100;
        $perbandingan_jumlah_customer = number_format(($perbandingan_jumlah_customer), 2, ',', '.');

        $jumlah_produk_bulan_ini = ProdukModel::whereMonth('tgl_pembelian', date('m'))
            ->whereYear('tgl_pembelian', date('Y'))
            ->count();

        $jumlah_produk_bulan_lalu = ProdukModel::whereMonth('tgl_pembelian', date('m', strtotime('-1 month')))
            ->whereYear('tgl_pembelian', date('Y'))
            ->count();

        if ($jumlah_produk_bulan_lalu == 0)
        {
            $jumlah_produk_bulan_lalu = 1;
        }

        $perbandingan_jumlah_produk = ($jumlah_produk_bulan_ini - $jumlah_produk_bulan_lalu) / $jumlah_produk_bulan_lalu * 100;
        $perbandingan_jumlah_produk = number_format(($perbandingan_jumlah_produk), 2, ',', '.');

        $title = 'Dashboard';
        return view('admin.index', compact(
            'title',
            'jumlah_penawaran_bulan_ini',
            'perbandingan_jumlah_penawaran',
            'jumlah_customer_bulan_ini',
            'perbandingan_jumlah_customer',
            'jumlah_produk_bulan_ini',
            'perbandingan_jumlah_produk'
        ));
    }

    // Get Data Produk Sewa
    public function data_produk_sewa()
    {
        $total_station_laser = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 1)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Total Station Laser')
            ->select('produk.*')
            ->get()
            ->count();

        $total_station_non_laser = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 1)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Total Station Non Laser')
            ->select('produk.*')
            ->get()
            ->count();

        $gnss = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 1)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'GNSS')
            ->select('produk.*')
            ->get()
            ->count();

        $theodolite = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 1)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Theodolite')
            ->select('produk.*')
            ->get()
            ->count();

        $autolevel = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 1)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Autolevel')
            ->select('produk.*')
            ->get()
            ->count();

        $drone = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 1)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Drone')
            ->select('produk.*', 'alat_produk.id')
            ->get()
            ->count();

        return response()->json([
            //
            'total_station_laser' => $total_station_laser,
            'total_station_non_laser' => $total_station_non_laser,
            'gnss' => $gnss,
            'theodolite' => $theodolite,
            'autolevel' => $autolevel,
            'drone' => $drone,
        ]);
    }
    // Get Data Produk Jual
    public function data_produk_jual()
    {
        $total_station_laser = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 2)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Total Station Laser')
            ->select('produk.*')
            ->get()
            ->count();

        $total_station_non_laser = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 2)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Total Station Non Laser')
            ->select('produk.*')
            ->get()
            ->count();

        $gnss = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 2)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'GNSS')
            ->select('produk.*')
            ->get()
            ->count();

        $theodolite = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 2)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Theodolite')
            ->select('produk.*')
            ->get()
            ->count();

        $autolevel = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 2)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Autolevel')
            ->select('produk.*')
            ->get()
            ->count();

        $drone = AlatProdukModel::leftJoin('produk', 'produk.alat_produk_id', 'alat_produk.id')
            ->where('produk.status_barang', '=', 2)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', '=', 'Drone')
            ->select('produk.*', 'alat_produk.id')
            ->get()
            ->count();

        return response()->json([
            //
            'total_station_laser' => $total_station_laser,
            'total_station_non_laser' => $total_station_non_laser,
            'gnss' => $gnss,
            'theodolite' => $theodolite,
            'autolevel' => $autolevel,
            'drone' => $drone,
        ]);
    }

    public function data_aksesoris_sewa()
    {
        $tripod = AksesorisModel::where('nama_aksesoris', '=', 'Tripod Single Lock')
            ->orWhere('nama_aksesoris', '=', 'Tripod Double Lock')
            ->sum('jumlah_stok_sewa');

        $stick_pole = AksesorisModel::where('nama_aksesoris', '=', 'Stick Pole')
            ->sum('jumlah_stok_sewa');

        $prisma_polygon = AksesorisModel::where('nama_aksesoris', '=', 'Prisma Polygon')
            ->sum('jumlah_stok_sewa');

        $prisma_detail = AksesorisModel::where('nama_aksesoris', '=', 'Prisma Detail')
            ->sum('jumlah_stok_sewa');

        $carbon_pole = AksesorisModel::where('nama_aksesoris', '=', 'Carbon Pole')
            ->sum('jumlah_stok_sewa');

        return response()->json([
            'tripod' => $tripod,
            'stick_pole' => $stick_pole,
            'prisma_polygon' => $prisma_polygon,
            'prisma_detail' => $prisma_detail,
            'carbon_pole' => $carbon_pole,
        ]);
    }

    public function detail_stok_produk_sewa(Request $request)
    {
        // Get Data Produk
        $produk = AlatProdukModel::leftJoin('produk', 'alat_produk.id', 'produk.alat_produk_id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', 'tipe_produk.id')
            ->groupBy('produk.tipe_produk_id')
            ->select('alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', DB::raw('COUNT(CASE WHEN status_aktif = 1 THEN 1 ELSE NULL END) as total'))
            ->where('produk.status_barang', '=', 1)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', $request->alat_produk)
            ->groupBy('alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe')
            ->get();

        return response()->json([
            'produk' => $produk,
        ]);
    }

    public function detail_stok_produk_jual(Request $request)
    {
        // Get Data Produk
        // dd($request->all());
        $produk = AlatProdukModel::leftJoin('produk', 'alat_produk.id', 'produk.alat_produk_id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', 'tipe_produk.id')
            ->groupBy('produk.tipe_produk_id')
            ->select('alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', DB::raw('COUNT(CASE WHEN status_aktif = 1 THEN 1 ELSE NULL END) as total'))
            ->where('produk.status_barang', '=', 2)
            ->where('produk.status_stok', '=', 1)
            ->where('produk.status_aktif', '=', 1)
            ->where('alat_produk.alat', $request->alat_produk)
            ->groupBy('alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe')
            ->get();

        // dd($produk);
        // Get Data Produk

        return response()->json([
            'produk' => $produk,
        ]);
    }

    public function detail_stok_aksesoris_sewa(Request $request)
    {
        //
        if ($request->aksesoris == 'Tripod')
        {
            $aksesoris = AksesorisModel::where('nama_aksesoris', '=', 'Tripod Single Lock')
                ->orWhere('nama_aksesoris', '=', 'Tripod Double Lock')
                ->select('aksesoris.*')
                ->get();
        }

        else
        {
            $aksesoris = AksesorisModel::where('nama_aksesoris', '=', $request->aksesoris)
                ->select('aksesoris.*')
                ->get();
        }

        return response()->json([
            'aksesoris' => $aksesoris
        ]);
    }

    public function create_produk()
    {
        //
        return redirect()->route('produk.index')->with('tambah', 'Tambah Produk');
    }
}
