<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerModel;
use App\Models\GroupItemJualModel;
use App\Models\JasaModel;
use App\Models\JualModel;
use App\Models\NomorInvoicesModel;
use App\Models\PenawaranModel;
use App\Models\ProdukModel;
use App\Models\ServiceKalibrasiModel;
use App\Models\SewaModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Jenssegers\Date\Date;

class StatistikController extends Controller
{
    //
    public function index()
    {
        //
        $title = 'Statistik';
        $title_2 = 'Statistik';

        return view('admin.statistik.index', compact('title', 'title_2'));
    }

    public function get_data_grafik($label)
    {
        if ($label == 'bulanan')
        {
            // $labels = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            //     'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            for ($i = 1; $i <= date('m'); $i++)
            {
                $labels[] = Date::createFromFormat('!m', $i)->format('F');
                $alat_data[] = ProdukModel::whereYear('created_at', date('Y'))
                    ->whereMonth('created_at', $i)
                    ->where('produk.status_barang', '!=', 3)
                    ->count();

                $customer_data[] = CustomerModel::whereYear('created_at', date('Y'))
                    ->whereMonth('created_at', $i)
                    ->count();

                $transaksi_data[] = NomorInvoicesModel::where('status_invoice', '!=', 2)
                    ->whereYear('created_at', date('Y'))
                    ->whereMonth('created_at', $i)
                    ->count();

                $pembayaran_data[] = NomorInvoicesModel::where('status_invoice', 1)
                    ->where('status_pembayaran', 1)
                    ->whereYear('tgl_pembayaran', date('Y'))
                    ->whereMonth('tgl_pembayaran', $i)
                    ->count();
            }
        }

        if ($label == 'tahunan')
        {
            for ($i = 2023; $i<=date('Y'); $i++)
            {
                $labels[] = $i;

                $alat_data[] = ProdukModel::whereYear('created_at', $i)
                    ->where('produk.status_barang', '!=', 3)
                    ->count();

                $customer_data[] = CustomerModel::whereYear('created_at', $i)
                    ->count();

                $transaksi_data[] = NomorInvoicesModel::where('status_invoice', '!=', 2)
                    ->whereYear('created_at', $i)
                    ->count();

                $pembayaran_data[] = NomorInvoicesModel::where('status_invoice', 1)
                    ->where('status_pembayaran', 1)
                    ->whereYear('tgl_pembayaran', $i)
                    ->count();
            }
        }

        $datasets = [
            [
                'label' => 'Alat',
                'data' => $alat_data,
                'backgroundColor' => 'blue',
                'fill' => false,
                'hidden' => false
            ],
            [
                'label' => 'Customer',
                'data' => $customer_data,
                'backgroundColor' => 'green',
                'fill' => false,
                'hidden' => false
            ],
            [
                'label' => 'Pembayaran',
                'data' => $pembayaran_data,
                'backgroundColor' => 'red',
                'fill' => false,
                'hidden' => false
            ],
            [
                'label' => 'Transaksi',
                'data' => $transaksi_data,
                'backgroundColor' => 'orange',
                'fill' => false,
                'hidden' => false
            ],
        ];

        return response()->json([
            'labels' => $labels,
            'datasets' => $datasets,
        ]);
    }

    public function get_data_alat($bulan)
    {
        $pembelian_unit = ProdukModel::whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->where('produk.status_barang', '!=', 3)
            ->count();

        $penjualan_unit = GroupItemJualModel::whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->count();

        return response()->json([
            'pembelian_unit' => $pembelian_unit,
            'penjualan_unit' => $penjualan_unit,
        ]);
    }

    public function get_data_customer($bulan)
    {
        $customer = CustomerModel::whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->count();

        $total_customer = CustomerModel::count();

        return response()->json([
            'customer' => $customer,
            'total_customer' => $total_customer,
        ]);
    }

    public function get_data_pembayaran($bulan)
    {
        $pembayaran_terbit = NomorInvoicesModel::whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->count();

        $pembayaran_berhasil = NomorInvoicesModel::where('status_invoice', 1)
            // ->where('status_pembayaran', 1)
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->count();

        $pembayaran_proses = NomorInvoicesModel::where('status_invoice', 0)
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->count();

        $pembayaran_gagal = NomorInvoicesModel::where('status_invoice', 2)
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->count();

        if ($pembayaran_terbit == 0)
        {
            $convertion_rate = 0;
        }
        else
        {
            $convertion_rate = ($pembayaran_berhasil / $pembayaran_terbit) * 100;
            $convertion_rate = number_format($convertion_rate, 1);
        }

        return response()->json([
            'pembayaran_terbit' => $pembayaran_terbit,
            'pembayaran_berhasil' => $pembayaran_berhasil,
            'pembayaran_proses' => $pembayaran_proses,
            'pembayaran_gagal' => $pembayaran_gagal,
            'convertion_rate' => $convertion_rate,
        ]);
    }

    public function get_data_transaksi($bulan)
    {
        $penawaran_terbit = PenawaranModel::whereYear('tgl_penawaran', date('Y'))
            ->whereMonth('tgl_penawaran', $bulan)
            ->count();

        $penawaran_berhasil = PenawaranModel::where('status_penawaran', 1)
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->count();

        $penawaran_proses = PenawaranModel::where('status_penawaran', 0)
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->count();

        $penawaran_gagal = PenawaranModel::where('status_penawaran', 2)
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $bulan)
            ->count();

        if ($penawaran_terbit == 0)
        {
            $convertion_rate = 0;
        }
        else
        {
            $convertion_rate = ($penawaran_berhasil / $penawaran_terbit) * 100;
            $convertion_rate = number_format($convertion_rate, 1);
        }

        // $convertion_rate = ($penawaran_terbit - $penawaran_gagal) / $penawaran_terbit * 100;

        $sewa = SewaModel::leftJoin('nomor_invoices', 'sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->where('nomor_invoices.status_invoice', '!=', 2)
            ->whereYear('sewa.created_at', date('Y'))
            ->whereMonth('sewa.created_at', $bulan)
            ->count();

        $jual = JualModel::leftJoin('nomor_invoices', 'jual.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->where('nomor_invoices.status_invoice', '!=', 2)
            ->whereYear('jual.created_at', date('Y'))
            ->whereMonth('jual.created_at', $bulan)
            ->count();

        $jasa = JasaModel::leftJoin('nomor_invoices', 'jasa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->where('nomor_invoices.status_invoice', '!=', 2)
            ->whereYear('jasa.created_at', date('Y'))
            ->whereMonth('jasa.created_at', $bulan)
            ->count();

        $service_kalibrasi = ServiceKalibrasiModel::leftJoin('nomor_invoices', 'service_kalibrasi.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->where('nomor_invoices.status_invoice', '!=', 2)
            ->whereYear('service_kalibrasi.created_at', date('Y'))
            ->whereMonth('service_kalibrasi.created_at', $bulan)
            ->count();

        return response()->json([
            'penawaran_terbit' => $penawaran_terbit,
            'penawaran_berhasil' => $penawaran_berhasil,
            'penawaran_proses' => $penawaran_proses,
            'penawaran_gagal' => $penawaran_gagal,
            'convertion_rate' => $convertion_rate,
            'sewa' => $sewa,
            'jual' => $jual,
            'jasa' => $jasa,
            'service_kalibrasi' => $service_kalibrasi,
        ]);
    }
}
